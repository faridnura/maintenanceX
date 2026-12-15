<?php

namespace Tests\Feature;

use App\Models\FcmToken;
use App\Models\User;
use App\Services\FirebasePushService;
use App\Services\NotificationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Kreait\Firebase\Contract\Messaging;
use Kreait\Firebase\Exception\Messaging\NotFound;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\MessageTarget;
use Kreait\Firebase\Messaging\MulticastSendReport;
use Kreait\Firebase\Messaging\SendReport;
use Mockery;
use Mockery\MockInterface;
use RuntimeException;
use Tests\TestCase;

/**
 * Push notification (FCM) end-to-end di sisi server, TANPA menghubungi Google:
 * Messaging (Firebase Admin SDK) di-mock, sedangkan Laravel Notification, channel FCM,
 * job, service, token, role, dan database memakai kode asli.
 *
 * Yang TIDAK bisa diuji otomatis (butuh browser/HP asli): izin notifikasi, pembuatan FCM token
 * oleh browser, tampilnya notifikasi di OS. Itu ada di checklist manual (lihat laporan).
 */
class FcmPushTest extends TestCase
{
    use RefreshDatabase;

    private int $seq = 0;

    protected function setUp(): void
    {
        parent::setUp();

        // phpunit.xml mematikan push secara default; test ini mengaktifkannya dengan
        // kredensial palsu (JSON inline) karena Messaging di-mock dan tidak pernah memakainya.
        config([
            'firebase-web.push_enabled'         => true,
            'firebase.projects.app.credentials' => '{"type":"service_account"}',
        ]);
    }

    /* ---------------------------- helpers ---------------------------- */

    private function user(string $role, array $perms = ['dashboard']): User
    {
        $this->seq++;

        return User::create([
            'username'    => strtolower($role) . $this->seq,
            'email'       => strtolower($role) . $this->seq . '@example.test',
            'password'    => bcrypt('secret'),
            'role'        => $role,
            'permissions' => $perms,
        ]);
    }

    private function giveToken(User $user, string $token): FcmToken
    {
        return FcmToken::create([
            'user_id'     => $user->id,
            'token'       => $token,
            'token_hash'  => hash('sha256', $token),
            'device_name' => 'PHPUnit',
        ]);
    }

    private function messaging(): MockInterface
    {
        $mock = Mockery::mock(Messaging::class);
        $this->app->instance(Messaging::class, $mock);

        return $mock;
    }

    private function okReport(string ...$tokens): MulticastSendReport
    {
        return MulticastSendReport::withItems(array_map(
            static fn (string $t) => SendReport::success(
                MessageTarget::with(MessageTarget::TOKEN, $t),
                ['name' => 'projects/test/messages/1']
            ),
            $tokens
        ));
    }

    /* ============ 1-3. Aktivasi & penyimpanan token ============ */

    public function test_guest_cannot_register_a_token(): void
    {
        $this->postJson(route('fcm.token.store'), ['token' => 'abc'])->assertUnauthorized();

        $this->assertDatabaseCount('fcm_tokens', 0);
    }

    public function test_token_is_validated(): void
    {
        $user = $this->user('OPERATOR');

        $this->actingAs($user)->postJson(route('fcm.token.store'), [])
            ->assertStatus(422)->assertJsonValidationErrors('token');
    }

    public function test_token_is_stored_hashed_and_bound_to_the_logged_in_user(): void
    {
        $user = $this->user('OPERATOR');

        $this->actingAs($user)
            ->postJson(route('fcm.token.store'), ['token' => 'tok-A', 'device_name' => str_repeat('x', 600)])
            ->assertOk()
            ->assertJson(['success' => true])
            ->assertSessionHas('fcm_token_hash', hash('sha256', 'tok-A'));

        $this->assertDatabaseHas('fcm_tokens', [
            'user_id'    => $user->id,
            'token'      => 'tok-A',
            'token_hash' => hash('sha256', 'tok-A'),
        ]);

        // device_name panjang (User-Agent) dipotong, bukan membuat request gagal.
        $this->assertLessThanOrEqual(255, strlen(FcmToken::first()->device_name));
    }

    public function test_registering_the_same_token_twice_does_not_duplicate_it(): void
    {
        $user = $this->user('OPERATOR');

        $this->actingAs($user)->postJson(route('fcm.token.store'), ['token' => 'tok-A'])->assertOk();
        $this->actingAs($user)->postJson(route('fcm.token.store'), ['token' => 'tok-A'])->assertOk();

        $this->assertDatabaseCount('fcm_tokens', 1);
    }

    /* ====== 8. Role/akses: token milik perangkat, dipindah ke akun yang login ====== */

    public function test_a_shared_device_token_moves_to_the_account_that_enables_push(): void
    {
        $alice = $this->user('OPERATOR');
        $bob   = $this->user('ADMIN');

        $this->actingAs($alice)->postJson(route('fcm.token.store'), ['token' => 'shared'])->assertOk();
        $this->actingAs($bob)->postJson(route('fcm.token.store'), ['token' => 'shared'])->assertOk();

        $this->assertDatabaseCount('fcm_tokens', 1);
        $this->assertSame($bob->id, FcmToken::first()->user_id);
    }

    public function test_user_can_only_remove_their_own_token(): void
    {
        $alice = $this->user('OPERATOR');
        $bob   = $this->user('ADMIN');
        $this->giveToken($alice, 'tok-alice');
        $this->giveToken($bob, 'tok-bob');

        // Alice mencoba menghapus token milik Bob -> tidak berefek.
        $this->actingAs($alice)->deleteJson(route('fcm.token.destroy'), ['token' => 'tok-bob'])->assertOk();
        $this->assertDatabaseHas('fcm_tokens', ['token' => 'tok-bob']);

        // Menghapus token sendiri berhasil.
        $this->actingAs($alice)->deleteJson(route('fcm.token.destroy'), ['token' => 'tok-alice'])->assertOk();
        $this->assertDatabaseMissing('fcm_tokens', ['token' => 'tok-alice']);
    }

    public function test_logout_detaches_the_device_token_of_the_logged_out_account(): void
    {
        $user = $this->user('OPERATOR');
        $this->giveToken($user, 'tok-A');

        $this->actingAs($user)
            ->withSession(['fcm_token_hash' => hash('sha256', 'tok-A')])
            ->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertDatabaseMissing('fcm_tokens', ['token' => 'tok-A']);
    }

    public function test_logout_can_keep_the_device_token_when_configured(): void
    {
        config(['firebase-web.keep_token_on_logout' => true]);

        $user = $this->user('OPERATOR');
        $this->giveToken($user, 'tok-A');

        $this->actingAs($user)
            ->withSession(['fcm_token_hash' => hash('sha256', 'tok-A')])
            ->post(route('logout'))
            ->assertRedirect(route('login'));

        // Token tetap ada -> push tetap masuk setelah logout.
        $this->assertDatabaseHas('fcm_tokens', ['token' => 'tok-A', 'user_id' => $user->id]);
    }

    /* ============ 4. Laravel mengirim push (+ 8. hanya ke role yang dituju) ============ */

    public function test_role_notification_creates_database_rows_and_pushes_only_to_that_role(): void
    {
        $admin    = $this->user('ADMIN');
        $operator = $this->user('OPERATOR');
        $this->giveToken($admin, 'tok-admin');
        $this->giveToken($operator, 'tok-operator');

        $this->messaging()
            ->shouldReceive('sendMulticast')
            ->once()
            ->withArgs(function ($message, $tokens) {
                $json = $message->jsonSerialize();

                return $tokens === ['tok-admin']                           // HANYA token ADMIN
                    && $message instanceof CloudMessage
                    && $json['data']['title'] === 'Stok sparepart habis'
                    && $json['data']['body'] === 'Bearing 6204 tersisa 0 pcs'
                    && $json['data']['url'] === '/spareparts?x=1'           // URL absolut -> relatif
                    && $json['data']['type'] === 'danger'
                    && ! array_key_exists('notification', $json)            // data-only: tidak ganda
                    && ($json['webpush']['headers']['Urgency'] ?? null) === 'high';
            })
            ->andReturn($this->okReport('tok-admin'));

        NotificationService::roles(
            ['ADMIN'],
            'Stok sparepart habis',
            'Bearing 6204 tersisa 0 pcs',
            'danger',
            'https://maintenance.example.com/spareparts?x=1'
        );

        // Notifikasi database (fitur lama) tetap bekerja & hanya untuk role yang dituju.
        $this->assertSame(1, $admin->notifications()->count());
        $this->assertSame(0, $operator->notifications()->count());
    }

    public function test_every_device_of_a_user_receives_the_push(): void
    {
        $admin = $this->user('ADMIN');
        $this->giveToken($admin, 'tok-laptop');
        $this->giveToken($admin, 'tok-phone');

        $this->messaging()
            ->shouldReceive('sendMulticast')
            ->once()
            ->withArgs(fn ($message, $tokens) => $tokens === ['tok-laptop', 'tok-phone'])
            ->andReturn($this->okReport('tok-laptop', 'tok-phone'));

        NotificationService::user($admin, 'Judul', 'Isi');

        $this->assertSame(1, $admin->notifications()->count());
    }

    public function test_users_without_tokens_never_call_firebase(): void
    {
        $user = $this->user('ADMIN');

        $this->messaging()->shouldNotReceive('sendMulticast');

        NotificationService::user($user, 'Judul', 'Isi');

        $this->assertSame(1, $user->notifications()->count());
    }

    public function test_logged_out_device_no_longer_receives_the_previous_accounts_notifications(): void
    {
        $user = $this->user('ADMIN');
        $this->giveToken($user, 'tok-A');

        $this->actingAs($user)
            ->withSession(['fcm_token_hash' => hash('sha256', 'tok-A')])
            ->post(route('logout'));

        $this->messaging()->shouldNotReceive('sendMulticast');

        NotificationService::user($user, 'Rahasia akun lama', 'Tidak boleh muncul di perangkat ini');
    }

    public function test_push_can_be_switched_off_by_config(): void
    {
        config(['firebase-web.push_enabled' => false]);

        $user = $this->user('ADMIN');
        $this->giveToken($user, 'tok-A');

        $this->messaging()->shouldNotReceive('sendMulticast');

        NotificationService::user($user, 'Judul', 'Isi');

        $this->assertSame(1, $user->notifications()->count());
    }

    /* ============ Ketahanan: Firebase bermasalah tidak boleh merusak aplikasi ============ */

    public function test_dead_tokens_are_pruned_after_sending(): void
    {
        $user = $this->user('ADMIN');
        $this->giveToken($user, 'tok-good');
        $this->giveToken($user, 'tok-dead');

        $report = MulticastSendReport::withItems([
            SendReport::success(MessageTarget::with(MessageTarget::TOKEN, 'tok-good'), []),
            SendReport::failure(
                MessageTarget::with(MessageTarget::TOKEN, 'tok-dead'),
                NotFound::becauseTokenNotFound('tok-dead')
            ),
        ]);

        $this->messaging()->shouldReceive('sendMulticast')->once()->andReturn($report);

        NotificationService::user($user, 'Judul', 'Isi');

        $this->assertDatabaseHas('fcm_tokens', ['token' => 'tok-good']);
        $this->assertDatabaseMissing('fcm_tokens', ['token' => 'tok-dead']);
    }

    public function test_a_firebase_outage_does_not_break_the_main_flow(): void
    {
        $user = $this->user('ADMIN');
        $this->giveToken($user, 'tok-A');

        $this->messaging()->shouldReceive('sendMulticast')->andThrow(new RuntimeException('network down'));

        NotificationService::user($user, 'Judul', 'Isi'); // tidak boleh melempar exception

        $this->assertSame(1, $user->notifications()->count());
        $this->assertDatabaseHas('fcm_tokens', ['token' => 'tok-A']); // error jaringan != token mati
    }

    public function test_broken_admin_credentials_do_not_break_the_main_flow(): void
    {
        $user = $this->user('ADMIN');
        $this->giveToken($user, 'tok-A');

        // Meniru FIREBASE_CREDENTIALS salah: Messaging gagal dibuat oleh container.
        $this->app->bind(Messaging::class, static function () {
            throw new RuntimeException('credentials file not found');
        });

        NotificationService::user($user, 'Judul', 'Isi');

        $this->assertSame(1, $user->notifications()->count());
    }

    /* ============ Endpoint tes (dipakai di HP) ============ */

    public function test_test_endpoint_pushes_only_to_the_callers_own_devices(): void
    {
        $alice = $this->user('OPERATOR');
        $bob   = $this->user('ADMIN');
        $this->giveToken($alice, 'tok-alice');
        $this->giveToken($bob, 'tok-bob');

        $this->messaging()
            ->shouldReceive('sendMulticast')
            ->once()
            ->withArgs(fn ($message, $tokens) => $tokens === ['tok-alice'])
            ->andReturn($this->okReport('tok-alice'));

        $this->actingAs($alice)->postJson(route('fcm.test'))
            ->assertOk()
            ->assertJson(['success' => true, 'devices' => 1]);

        $this->assertSame(1, $alice->notifications()->count());
        $this->assertSame(0, $bob->notifications()->count());
    }

    public function test_test_endpoint_explains_when_the_device_is_not_registered(): void
    {
        $user = $this->user('OPERATOR');

        $this->actingAs($user)->postJson(route('fcm.test'))
            ->assertStatus(422)->assertJson(['success' => false]);
    }

    /* ============ Service: URL & konfigurasi ============ */

    public function test_urls_are_converted_to_host_independent_paths(): void
    {
        $this->assertSame('/work-orders/5?tab=a#x', FirebasePushService::relativeUrl('http://192.168.1.5:8000/work-orders/5?tab=a#x'));
        $this->assertSame('/dashboard', FirebasePushService::relativeUrl('https://maintenance.example.com/dashboard'));
        $this->assertSame('/x', FirebasePushService::relativeUrl('x'));
        $this->assertSame('/', FirebasePushService::relativeUrl(null));
        $this->assertSame('/', FirebasePushService::relativeUrl(''));
    }

    public function test_push_is_not_configured_without_credentials_or_with_a_wrong_path(): void
    {
        config(['firebase.projects.app.credentials' => null]);
        $this->assertFalse(FirebasePushService::isConfigured());

        // Persis kesalahan di .env sebelum perbaikan: path ganda.
        config(['firebase.projects.app.credentials' => 'storage/app/firebase/storage/app/firebase/x.json']);
        $this->assertFalse(FirebasePushService::isConfigured());

        config(['firebase.projects.app.credentials' => '{"type":"service_account"}']);
        $this->assertTrue(FirebasePushService::isConfigured());
    }

    /* ============ Aset sisi browser (service worker, config, PWA) ============ */

    public function test_service_worker_config_endpoint_is_public_and_exposes_only_web_config(): void
    {
        config([
            'firebase-web.api_key'             => 'web-api-key',
            'firebase-web.project_id'          => 'demo-project',
            'firebase-web.messaging_sender_id' => '12345',
            'firebase-web.app_id'              => '1:12345:web:abc',
            'firebase-web.sdk_version'         => '13.0.0',
        ]);

        $response = $this->get(route('firebase.messaging-config')); // tanpa login

        $response->assertOk();
        $this->assertStringContainsString('javascript', $response->headers->get('Content-Type'));
        $this->assertStringContainsString('no-cache', $response->headers->get('Cache-Control'));

        $body = $response->getContent();
        $this->assertStringContainsString('"projectId":"demo-project"', $body);
        $this->assertStringContainsString('"messagingSenderId":"12345"', $body);
        $this->assertStringNotContainsString('private_key', $body);
        $this->assertStringNotContainsString('client_email', $body);
    }

    public function test_service_worker_file_is_static_without_placeholders_and_data_only(): void
    {
        $sw = file_get_contents(public_path('firebase-messaging-sw.js'));

        $this->assertStringNotContainsString('ISI_', $sw);                                   // bug asli: placeholder
        $this->assertStringContainsString("importScripts('/firebase-messaging-config.js')", $sw);
        $this->assertStringContainsString('onBackgroundMessage', $sw);
        $this->assertStringContainsString('notificationclick', $sw);
    }

    public function test_page_script_never_uses_the_illegal_notification_constructor(): void
    {
        $js = file_get_contents(public_path('js/firebase-push.js'));

        // new Notification() melempar "Illegal constructor" di Android Chrome & tidak ada di iOS.
        $this->assertStringNotContainsString('new Notification(', $js);
        $this->assertStringContainsString('registration.showNotification', $js);
    }

    public function test_pwa_manifest_and_icons_are_installable(): void
    {
        $manifest = json_decode(file_get_contents(public_path('manifest.webmanifest')), true);

        $this->assertSame('standalone', $manifest['display']);
        $this->assertSame('/', $manifest['start_url']);
        $this->assertNotEmpty($manifest['name']);

        $sizes = [];
        foreach ($manifest['icons'] as $icon) {
            $file = public_path(ltrim($icon['src'], '/'));
            $this->assertFileExists($file);
            [$w, $h] = getimagesize($file);
            $this->assertSame($icon['sizes'], "{$w}x{$h}");
            $sizes[] = $w;
        }
        $this->assertContains(192, $sizes);
        $this->assertContains(512, $sizes);

        foreach (['favicon.ico', 'icons/apple-touch-icon.png', 'icons/badge-96.png'] as $asset) {
            $this->assertFileExists(public_path($asset));
        }
    }

    /* ============ Halaman: tombol push & meta PWA ============ */

    public function test_notification_center_has_exactly_one_push_control_even_without_notifications(): void
    {
        $user = $this->user('OPERATOR');

        $html = $this->actingAs($user)->get(route('notifications.index'))->assertOk()->getContent();

        // Bug asli: tombol ada DI DALAM @forelse -> hilang jika belum ada notifikasi.
        $this->assertSame(1, substr_count($html, 'id="enablePushNotification"'));
        $this->assertSame(1, substr_count($html, 'id="pushNotificationStatus"'));
        $this->assertStringContainsString('rel="manifest"', $html);
        $this->assertStringContainsString('name="csrf-token"', $html);
        $this->assertStringContainsString('window.kspPush', $html);
    }

    public function test_push_control_is_not_duplicated_per_notification(): void
    {
        $user = $this->user('OPERATOR');
        NotificationService::user($user, 'A', 'a');
        NotificationService::user($user, 'B', 'b');
        NotificationService::user($user, 'C', 'c');

        $html = $this->actingAs($user)->get(route('notifications.index'))->assertOk()->getContent();

        $this->assertSame(1, substr_count($html, 'id="enablePushNotification"'));
    }

    public function test_push_banner_shows_on_app_pages_but_not_on_the_notification_center(): void
    {
        $user = $this->user('OPERATOR');

        $dashboard = $this->actingAs($user)->get(route('dashboard'))->assertOk()->getContent();
        $this->assertSame(1, substr_count($dashboard, 'id="pushBanner"'));
        $this->assertStringContainsString('id="pushBannerEnable"', $dashboard);

        $notifications = $this->actingAs($user)->get(route('notifications.index'))->assertOk()->getContent();
        $this->assertStringNotContainsString('id="pushBanner"', $notifications);
    }

    public function test_login_page_is_never_served_from_cache(): void
    {
        $response = $this->get(route('login'))->assertOk();

        $this->assertStringContainsString('no-store', $response->headers->get('Cache-Control'));
    }

    public function test_login_page_is_installable_as_a_pwa(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('rel="manifest"', false)
            ->assertSee('apple-touch-icon', false)
            ->assertSee('name="theme-color"', false);
    }
}
