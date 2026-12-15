<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    /**
     * Menampilkan halaman Login
     */
    public function showLogin()
    {
        // no-store: halaman login (berisi token CSRF) tidak boleh dipakai ulang dari cache browser,
        // mis. saat dibuka lagi dari riwayat atau lewat klik notifikasi. Halaman basi = 419.
        return response()
            ->view('auth.login')
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    }

    /**
     * Menampilkan halaman Register
     */
    public function showRegister()
    {
        return view('auth.register');
    }

    /**
     * Proses Register
     */
    public function register(Request $request)
    {
        $data = $request->validate([
            'username' => [
                'required',
                'string',
                'max:100',
                'unique:users,username'
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email'
            ],

            'password' => [
                'required',
                'string',
                'min:6',
                'confirmed'
            ],

        ]);

        $user = User::create([
            'username'    => $data['username'],
            'email'       => $data['email'],
            'password'    => Hash::make($data['password']),
            // Registrasi publik SELALU menghasilkan OPERATOR dengan hak minimum.
            // Role/permission dari input diabaikan (mencegah eskalasi hak akses);
            // peran lain hanya diberikan lewat User Management oleh yang berwenang.
            'role'        => 'OPERATOR',
            'permissions' => ['dashboard', 'reports'],
        ]);

        Auth::login($user);

        $request->session()->regenerate();

        return redirect()
            ->route('dashboard')
            ->with('success', 'Registrasi berhasil.');
    }

    /**
     * Proses Login
     *
     * Login dapat menggunakan:
     * - Username
     * - Email
     */
    public function login(Request $request)
    {
        // Validasi input dari form login
        $request->validate([
            'login' => [
                'required',
                'string'
            ],

            'password' => [
                'required',
                'string'
            ],
        ]);

        // Ambil input username/email
        $loginInput = trim($request->input('login'));

        // Tentukan apakah input berupa email atau username
        $fieldType = filter_var(
            $loginInput,
            FILTER_VALIDATE_EMAIL
        ) ? 'email' : 'username';

        // Buat credentials untuk Auth::attempt()
        $credentials = [
            $fieldType => $loginInput,
            'password' => $request->input('password'),
        ];

        // Batasi percobaan login (anti brute force): 5x per menit per login+IP.
        $throttleKey = Str::lower($loginInput) . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            return back()
                ->withErrors([
                    'login' => "Terlalu banyak percobaan login. Coba lagi dalam {$seconds} detik."
                ])
                ->withInput($request->only('login'));
        }

        // Proses autentikasi
        if (!Auth::attempt(
            $credentials,
            $request->boolean('remember')
        )) {

            RateLimiter::hit($throttleKey, 60);

            return back()
                ->withErrors([
                    'login' => 'Username/Email atau password salah.'
                ])
                ->withInput(
                    $request->only('login')
                );
        }

        RateLimiter::clear($throttleKey);

        // Regenerate session setelah login berhasil
        $request->session()->regenerate();

        // Ambil data user yang sedang login
        $user = Auth::user();

        /*
        |--------------------------------------------------------------------------
        | SUPERADMIN
        |--------------------------------------------------------------------------
        |
        | Superadmin diarahkan ke halaman pemilihan role.
        |
        */

        if (strtoupper($user->role) === 'SUPERADMIN') {

            return redirect()->route('select-role');
        }

        /*
        |--------------------------------------------------------------------------
        | USER BIASA
        |--------------------------------------------------------------------------
        |
        | User selain SUPERADMIN langsung diarahkan ke dashboard.
        |
        */

        return redirect()->intended(
            route('dashboard')
        );
    }

    /**
     * Halaman Pemilihan Role
     */
    public function selectRole()
    {
        // Pastikan user sudah login
        // dan memiliki role SUPERADMIN
        if (
            !Auth::check() ||
            strtoupper(Auth::user()->role) !== 'SUPERADMIN'
        ) {
            return redirect()->route('dashboard');
        }

        return view('auth.select-role');
    }

    /**
     * Logout
     */
    public function logout(Request $request)
    {
        // Lepas token push perangkat ini dari akun yang logout, supaya notifikasi akun ini
        // tidak lagi muncul di browser/HP ini (penting untuk perangkat yang dipakai bergantian).
        // Bisa dimatikan lewat FIREBASE_KEEP_TOKEN_ON_LOGOUT=true agar push tetap masuk setelah logout.
        if (! config('firebase-web.keep_token_on_logout') && $hash = $request->session()->get('fcm_token_hash')) {
            \App\Models\FcmToken::where('user_id', Auth::id())
                ->where('token_hash', $hash)
                ->delete();
        }

        Auth::logout();

        // Hapus session
        $request->session()->invalidate();

        // Generate CSRF token baru
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    /**
     * Dashboard
     */
    public function dashboard(Request $request)
    {
        // Pastikan user sudah login
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // Ambil role aktif
        $activeRole = $request->query(
            'switch_role',
            $user->role
        );

        return view('dashboard.index', [
            'user'       => $user,
            'activeRole' => strtoupper($activeRole)
        ]);
    }
}