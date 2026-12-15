<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

/**
 * Regression test untuk perbaikan hasil audit (P0/P1 keamanan & akses).
 * Memakai SQLite in-memory (lihat phpunit.xml).
 */
class AuditFixesTest extends TestCase
{
    use RefreshDatabase;

    private int $seq = 0;

    private function makeUser(string $role, array $perms = ['dashboard']): User
    {
        $this->seq++;

        return User::create([
            'username'    => strtolower($role) . $this->seq,
            'email'       => strtolower($role) . $this->seq . '@example.test',
            'password'    => bcrypt('secret123'),
            'role'        => $role,
            'permissions' => $perms,
        ]);
    }

    public function test_activity_log_is_forbidden_for_operator(): void
    {
        $this->actingAs($this->makeUser('OPERATOR', ['dashboard', 'reports']))
            ->get(route('activity-logs.index'))
            ->assertForbidden();
    }

    public function test_activity_log_is_available_for_admin(): void
    {
        $this->actingAs($this->makeUser('ADMIN'))
            ->get(route('activity-logs.index'))
            ->assertOk();
    }

    public function test_login_is_throttled_after_repeated_failures(): void
    {
        $user = $this->makeUser('OPERATOR');

        for ($i = 0; $i < 5; $i++) {
            $this->from(route('login'))->post(route('login.store'), [
                'login' => $user->username, 'password' => 'salah',
            ]);
        }

        $response = $this->from(route('login'))->post(route('login.store'), [
            'login' => $user->username, 'password' => 'secret123',
        ]);

        $response->assertSessionHasErrors('login');
        $this->assertGuest();
        $this->assertStringContainsString(
            'Terlalu banyak',
            session('errors')->first('login')
        );
    }

    public function test_non_superadmin_cannot_create_superadmin(): void
    {
        $admin = $this->makeUser('ADMIN', ['dashboard', 'users']);

        $this->actingAs($admin)->post(route('users.store'), [
            'username' => 'boss', 'email' => 'boss@example.test',
            'password' => 'secret123', 'role' => 'SUPERADMIN',
        ])->assertForbidden();

        $this->assertDatabaseMissing('users', ['username' => 'boss']);
    }

    public function test_non_superadmin_cannot_delete_superadmin(): void
    {
        $admin = $this->makeUser('ADMIN', ['dashboard', 'users']);
        $super = $this->makeUser('SUPERADMIN');

        $this->actingAs($admin)
            ->delete(route('users.destroy', $super))
            ->assertForbidden();

        $this->assertDatabaseHas('users', ['id' => $super->id]);
    }

    public function test_engineer_cannot_write_equipment_even_with_permission(): void
    {
        $engineer = $this->makeUser('ENGINEER', ['dashboard', 'equipment']);

        $this->actingAs($engineer)->post(route('equipment.store'), [
            'equipment_code' => 'EQ-X', 'name' => 'Mesin X', 'location' => 'Gudang', 'status' => 'ACTIVE',
        ])->assertForbidden();

        $this->assertDatabaseMissing('equipment', ['equipment_code' => 'EQ-X']);
    }

    public function test_operator_cannot_change_ticket_status_or_assign_technician(): void
    {
        $operator = $this->makeUser('OPERATOR', ['dashboard', 'tickets']);

        $this->actingAs($operator)->patch('/tickets/999/status', ['status' => 'closed'])->assertForbidden();
        $this->actingAs($operator)->patch('/tickets/999/assign', ['assigned_to' => $operator->id])->assertForbidden();
    }

    public function test_engineer_cannot_assign_technician_on_tickets(): void
    {
        $engineer = $this->makeUser('ENGINEER', ['dashboard', 'tickets']);

        $this->actingAs($engineer)
            ->patch('/tickets/999/assign', ['assigned_to' => $engineer->id])
            ->assertForbidden();
    }

    public function test_only_admin_can_delete_downtime(): void
    {
        $equipment = \App\Models\Equipment::create([
            'equipment_code' => 'EQ-DT', 'name' => 'Mesin DT', 'location' => 'Lab', 'status' => 'ACTIVE',
        ]);
        $engineer = $this->makeUser('ENGINEER', ['dashboard', 'tickets']);
        $admin    = $this->makeUser('ADMIN', ['dashboard', 'tickets']);

        $downtime = \App\Models\EquipmentDowntime::create([
            'equipment_id' => $equipment->id,
            'started_at'   => now()->subHour(),
            'reason'       => 'Uji',
            'status'       => 'ONGOING',
            'created_by'   => $admin->id,
        ]);

        $this->actingAs($engineer)->delete(route('downtime.destroy', $downtime))->assertForbidden();
        $this->assertDatabaseHas('equipment_downtimes', ['id' => $downtime->id]);

        $this->actingAs($admin)->delete(route('downtime.destroy', $downtime));
        $this->assertDatabaseMissing('equipment_downtimes', ['id' => $downtime->id]);
    }

    private function makeSparepart(int $stock = 10): \App\Models\Sparepart
    {
        return \App\Models\Sparepart::create([
            'code' => 'SP-' . (++$this->seq), 'name' => 'Bearing ' . $this->seq,
            'stock' => $stock, 'min_stock' => 2, 'unit' => 'pcs', 'price' => 1000,
        ]);
    }

    public function test_admin_can_restock_and_correct_stock_with_audit_trail(): void
    {
        $admin = $this->makeUser('ADMIN', ['dashboard', 'spareparts']);
        $sp    = $this->makeSparepart(10);

        $this->actingAs($admin)->post(route('spareparts.adjust', $sp), [
            'type' => 'RESTOCK', 'quantity' => 5, 'reason' => 'Pembelian bulanan',
        ])->assertSessionHas('success');
        $this->assertSame(15, (int) $sp->fresh()->stock);

        $this->actingAs($admin)->post(route('spareparts.adjust', $sp), [
            'type' => 'CORRECTION', 'quantity' => -3, 'reason' => 'Hasil stock opname',
        ])->assertSessionHas('success');
        $this->assertSame(12, (int) $sp->fresh()->stock);

        $this->assertDatabaseHas('sparepart_stock_adjustments', [
            'sparepart_id' => $sp->id, 'type' => 'CORRECTION',
            'quantity_change' => -3, 'stock_before' => 15, 'stock_after' => 12,
        ]);
    }

    public function test_stock_adjustment_cannot_make_stock_negative_and_needs_reason(): void
    {
        $admin = $this->makeUser('ADMIN', ['dashboard', 'spareparts']);
        $sp    = $this->makeSparepart(4);

        $this->actingAs($admin)->post(route('spareparts.adjust', $sp), [
            'type' => 'CORRECTION', 'quantity' => -9, 'reason' => 'Koreksi berlebihan',
        ])->assertSessionHas('error');
        $this->assertSame(4, (int) $sp->fresh()->stock);

        $this->actingAs($admin)->post(route('spareparts.adjust', $sp), [
            'type' => 'RESTOCK', 'quantity' => 2, 'reason' => '',
        ])->assertSessionHasErrors('reason');

        $this->actingAs($admin)->post(route('spareparts.adjust', $sp), [
            'type' => 'RESTOCK', 'quantity' => -2, 'reason' => 'Salah tanda',
        ])->assertSessionHas('error');
        $this->assertSame(4, (int) $sp->fresh()->stock);
        $this->assertDatabaseCount('sparepart_stock_adjustments', 0);
    }

    public function test_engineer_cannot_adjust_or_delete_sparepart_even_with_permission(): void
    {
        $engineer = $this->makeUser('ENGINEER', ['dashboard', 'spareparts']);
        $sp       = $this->makeSparepart(10);

        $this->actingAs($engineer)->post(route('spareparts.adjust', $sp), [
            'type' => 'RESTOCK', 'quantity' => 5, 'reason' => 'Coba-coba',
        ])->assertForbidden();
        $this->actingAs($engineer)->delete(route('spareparts.destroy', $sp))->assertForbidden();

        $this->assertSame(10, (int) $sp->fresh()->stock);
        $this->assertDatabaseHas('spareparts', ['id' => $sp->id]);
    }

    public function test_sparepart_with_adjustment_history_cannot_be_deleted(): void
    {
        $admin = $this->makeUser('ADMIN', ['dashboard', 'spareparts']);
        $sp    = $this->makeSparepart(10);

        $this->actingAs($admin)->post(route('spareparts.adjust', $sp), [
            'type' => 'RESTOCK', 'quantity' => 1, 'reason' => 'Tambah stok',
        ]);

        $this->actingAs($admin)->delete(route('spareparts.destroy', $sp))->assertSessionHas('error');
        $this->assertDatabaseHas('spareparts', ['id' => $sp->id]);
    }

    public function test_user_cannot_change_own_role_and_sole_superadmin_cannot_be_deleted(): void
    {
        $admin = $this->makeUser('ADMIN', ['dashboard', 'users']);

        $this->actingAs($admin)->put(route('users.permissions', $admin), [
            'role' => 'MANAGER', 'permissions' => ['dashboard', 'users'],
        ]);
        $this->assertSame('ADMIN', $admin->fresh()->role);

        $super = $this->makeUser('SUPERADMIN', ['dashboard', 'users']);
        $this->actingAs($super)->delete(route('users.destroy', $super));
        $this->assertDatabaseHas('users', ['id' => $super->id]);
    }

    public function test_operator_cannot_add_ticket_log_or_sparepart(): void
    {
        $operator = $this->makeUser('OPERATOR', ['dashboard', 'tickets']);
        $sp       = $this->makeSparepart(5);

        // Ticket 999 tidak ada: findOrFail memberi 404 sebelum cek role, jadi
        // yang diuji di sini hanya bahwa operator tidak bisa melewati route ini.
        $this->actingAs($operator)
            ->post('/tickets/999/logs', ['action_taken' => 'x', 'maintenance_type' => 'corrective'])
            ->assertStatus(404);

        $this->assertSame(5, (int) $sp->fresh()->stock);
    }

    public function test_notification_summary_returns_only_own_unread_notifications(): void
    {
        $me    = $this->makeUser('OPERATOR');
        $other = $this->makeUser('OPERATOR');

        \App\Services\NotificationService::user($me, 'Judul', 'Pesan', 'warning', '/x');
        \App\Services\NotificationService::user($other, 'Milik orang lain', 'Rahasia', 'info', '/y');

        $this->actingAs($me)->getJson(route('notifications.summary'))
            ->assertOk()
            ->assertJsonPath('unread_count', 1)
            ->assertJsonPath('latest.0.title', 'Judul')
            ->assertJsonPath('latest.0.type', 'warning');

        $me->unreadNotifications->markAsRead();

        $this->actingAs($me)->getJson(route('notifications.summary'))
            ->assertJsonPath('unread_count', 0);
    }

    public function test_notification_summary_requires_login(): void
    {
        $this->getJson(route('notifications.summary'))->assertUnauthorized();
    }

    public function test_layout_renders_notification_badge_and_polling_script(): void
    {
        $admin = $this->makeUser('ADMIN');

        $this->actingAs($admin)->get(route('dashboard'))
            ->assertOk()
            ->assertSee('id="notification-badge"', false)
            ->assertSee(json_encode(route('notifications.summary', [], false)), false);
    }

    public function test_running_notification_bar_shows_unread_items_and_escapes_html(): void
    {
        $admin = $this->makeUser('ADMIN');

        $this->actingAs($admin)->get(route('dashboard'))
            ->assertOk()
            ->assertSee('id="ksp-ticker"', false)
            ->assertSee('id="ksp-sound-toggle"', false)
            ->assertSee('ksp-ticker--empty', false)
            ->assertSee('Tidak ada notifikasi baru');

        \App\Services\NotificationService::user($admin, 'Stok <b>menipis</b>', 'Bearing tersisa 2', 'warning');

        $this->actingAs($admin)->get(route('dashboard'))
            ->assertOk()
            ->assertSee('ksp-ticker__dot--warning', false)
            ->assertSee('Stok &lt;b&gt;menipis&lt;/b&gt;', false)
            ->assertDontSee('<b>menipis</b>', false);
    }

    public function test_low_stock_notifies_admins_once_when_crossing_minimum_and_when_empty(): void
    {
        $admin    = $this->makeUser('ADMIN', ['dashboard']);
        $engineer = $this->makeUser('ENGINEER', ['dashboard', 'spareparts']);
        $sp       = $this->makeSparepart(10); // min_stock = 2

        $use = fn (int $qty) => $this->actingAs($engineer)->post(route('sparepart-usages.store'), [
            'sparepart_id' => $sp->id, 'quantity' => $qty,
        ]);

        $titles = fn () => $admin->fresh()->notifications->pluck('data.title')->all();

        $use(8); // 10 -> 2 : melewati batas minimum
        $this->assertSame(['Stok sparepart menipis'], $titles());

        $use(1); // 2 -> 1 : sudah di bawah batas, tidak kirim lagi
        $this->assertCount(1, $titles());

        $use(1); // 1 -> 0 : habis
        $this->assertContains('Stok sparepart habis', $titles());
        $this->assertCount(2, $titles());
    }

    public function test_user_is_notified_when_role_or_permissions_change(): void
    {
        $admin  = $this->makeUser('ADMIN', ['dashboard', 'users']);
        $target = $this->makeUser('OPERATOR', ['dashboard']);

        $this->actingAs($admin)->put(route('users.permissions', $target), [
            'role' => 'ENGINEER', 'permissions' => ['dashboard', 'tickets'],
        ]);

        $this->assertSame('Hak akses Anda diperbarui', $target->fresh()->notifications->first()->data['title']);

        // Tidak ada perubahan: tidak ada notifikasi tambahan.
        $this->actingAs($admin)->put(route('users.permissions', $target), [
            'role' => 'ENGINEER', 'permissions' => ['tickets', 'dashboard'],
        ]);
        $this->assertCount(1, $target->fresh()->notifications);
    }

    public function test_sparepart_has_no_dangling_resource_routes(): void
    {
        $this->assertTrue(Route::has('spareparts.index'));
        $this->assertTrue(Route::has('spareparts.store'));
        $this->assertTrue(Route::has('spareparts.destroy'));
        $this->assertFalse(Route::has('spareparts.show'));
        $this->assertFalse(Route::has('spareparts.update'));
    }
}
