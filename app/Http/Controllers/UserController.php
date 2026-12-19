<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::latest()->paginate(10);
        
        // List daftar fitur/modul yang ada di aplikasi
        $availablePermissions = [
            'dashboard'   => 'Dashboard Overview',
            'tickets'     => 'Kelola Ticket',
            'downtime'    => 'Downtime (Lapor & Kerjakan)',
            'director'    => 'Dashboard Direktur',
            'maintenance' => 'Kelola Maintenance Request',
            'history'     => 'Lihat Maintenance History',
            'equipment'   => 'Kelola Equipment',
            'spareparts'  => 'Kelola Sparepart',
            'users'       => 'User Management & Hak Akses',
            'reports'     => 'Laporan Kerusakan (Operator)',
        ];

        return view('users.index', compact('users', 'availablePermissions'));
    }

    /**
     * Hanya SUPERADMIN yang boleh memberi/menyentuh role SUPERADMIN.
     */
    private function isSuperadmin(): bool
    {
        return auth()->user()?->role === 'SUPERADMIN';
    }

    public function store(Request $request)
    {
        if ($request->input('role') === 'SUPERADMIN' && ! $this->isSuperadmin()) {
            abort(403, 'Hanya SUPERADMIN yang dapat membuat akun SUPERADMIN.');
        }

        $request->validate([
            'username'    => 'required|string|unique:users',
            'email'       => 'required|email|unique:users',
            'password'    => 'required|min:6',
            'role'        => 'required|in:SUPERADMIN,ADMIN,ENGINEER,SUPERVISOR,MANAGER,DIRECTOR,OPERATOR',
            'permissions' => 'nullable|array',
        ]);

        User::create([
            'name'        => $request->username,
            'username'    => $request->username,
            'email'       => $request->email,
            'password'    => Hash::make($request->password),
            'role'        => $request->role,
            'permissions' => $request->permissions ?? [],
        ]);

        return redirect()->back()->with('success', 'User berhasil ditambahkan!');
    }

    public function updatePermissions(Request $request, User $user)
    {
        $request->validate([
            'role'          => 'required|in:SUPERADMIN,ADMIN,ENGINEER,SUPERVISOR,MANAGER,DIRECTOR,OPERATOR',
            'permissions'   => 'nullable|array',
            'permissions.*' => 'string|max:50',
        ]);

        // Non-SUPERADMIN tidak boleh mengubah akun SUPERADMIN atau mengangkat role SUPERADMIN.
        if (! $this->isSuperadmin() && ($user->role === 'SUPERADMIN' || $request->role === 'SUPERADMIN')) {
            abort(403, 'Hanya SUPERADMIN yang dapat mengubah akses SUPERADMIN.');
        }

        // Cegah terkunci: role akun sendiri tidak boleh diubah lewat form ini.
        if ($user->id === auth()->id() && $request->role !== $user->role) {
            return redirect()->back()->with('error', 'Kamu tidak bisa mengubah role akun sendiri.');
        }

        $before = [$user->role, collect($user->permissions ?? [])->sort()->values()->all()];

        $user->update([
            'role'        => $request->role,
            'permissions' => $request->permissions ?? [],
        ]);

        $after = [$user->role, collect($user->permissions ?? [])->sort()->values()->all()];

        if ($before !== $after && $user->id !== auth()->id()) {
            \App\Services\NotificationService::user(
                $user,
                'Hak akses Anda diperbarui',
                "Role Anda sekarang {$user->role}. Menu yang tersedia dapat berubah.",
                'info',
                route('dashboard')
            );
        }

        return redirect()->back()->with('success', 'Hak akses user berhasil diperbarui!');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return redirect()->back()->with('error', 'Kamu tidak bisa menghapus akun sendiri!');
        }

        if ($user->role === 'SUPERADMIN') {
            if (! $this->isSuperadmin()) {
                abort(403, 'Hanya SUPERADMIN yang dapat menghapus akun SUPERADMIN.');
            }

            if (User::where('role', 'SUPERADMIN')->count() <= 1) {
                return redirect()->back()->with('error', 'SUPERADMIN terakhir tidak boleh dihapus.');
            }
        }

        try {
            $user->delete();
        } catch (\Illuminate\Database\QueryException $e) {
            report($e);

            return redirect()->back()->with('error', 'User tidak dapat dihapus karena masih memiliki data terkait.');
        }

        return redirect()->back()->with('success', 'User berhasil dihapus.');
    }

    /**
     * Buat password baru acak. Password lama tidak dapat dibaca karena disimpan sebagai hash.
     * Password baru hanya ditampilkan sekali melalui flash session.
     */
    public function resetPassword(User $user)
    {
        if ($user->id === auth()->id()) {
            return redirect()->back()->with('error', 'Gunakan fitur ubah password akun sendiri untuk akun yang sedang digunakan.');
        }

        if ($user->role === 'SUPERADMIN' && ! $this->isSuperadmin()) {
            abort(403, 'Hanya SUPERADMIN yang dapat mereset password akun SUPERADMIN.');
        }

        $newPassword = \Illuminate\Support\Str::random(14);
        $user->forceFill(['password' => Hash::make($newPassword)])->save();

        return redirect()->route('users.index')
            ->with('success', 'Password pengguna berhasil direset.')
            ->with('generated_username', $user->username)
            ->with('generated_user_password', $newPassword);
    }


    /** Administrator mengganti password pengguna dengan password yang ditentukan sendiri. */
    public function changePassword(Request $request, User $user)
    {
        if ($user->role === 'SUPERADMIN' && ! $this->isSuperadmin()) {
            abort(403, 'Hanya SUPERADMIN yang dapat mengubah password akun SUPERADMIN.');
        }

        $validated = $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
        ]);

        $user->forceFill(['password' => Hash::make($validated['password'])])->save();

        return redirect()->route('users.index')->with('success', 'Password untuk pengguna ' . $user->username . ' berhasil diubah.');
    }
}