<?php

namespace App\Policies;

use App\Models\MaintenanceRequest;
use App\Models\User;

/**
 * Siapa boleh melakukan apa pada Maintenance Request / Laporan Kerusakan.
 *
 * Policy hanya menjawab "siapa" (dan relasinya dengan record). Validasi
 * "kondisi/status" dilakukan di controller / MaintenanceWorkflow (dengan row
 * lock) supaya user mendapat pesan yang jelas dan tidak ada race condition.
 */
class MaintenanceRequestPolicy
{
    private const TECHNICIAN_ROLES = ['ENGINEER', 'TECHNICIAN'];
    private const ADMIN_ROLES      = ['SUPERADMIN', 'ADMIN'];

    private function role(User $user): string
    {
        return strtoupper((string) $user->role);
    }

    /* ------------------------------------------------------------------ */
    /* Alur lama (Maintenance Request)                                     */
    /* ------------------------------------------------------------------ */

    public function viewAny(User $user): bool
    {
        return $user->hasPermission('maintenance');
    }

    public function view(User $user, MaintenanceRequest $request): bool
    {
        if (! $user->hasPermission('maintenance')) {
            return false;
        }

        // Engineer/Teknisi hanya melihat request miliknya atau yang ditugaskan kepadanya.
        if (in_array($this->role($user), self::TECHNICIAN_ROLES, true)) {
            return (int) $request->engineer_id === (int) $user->id
                || (int) $request->assigned_technician_id === (int) $user->id;
        }

        return true;
    }

    public function create(User $user): bool
    {
        // Request langsung (tanpa inspeksi) bisa dimatikan lewat config.
        return config('maintenance.allow_direct_request', true)
            && $user->hasPermission('maintenance')
            && in_array($this->role($user), ['SUPERADMIN', 'ADMIN', 'ENGINEER'], true);
    }

    /**
     * Approve mengikuti tahap yang sedang berjalan:
     * PENDING_SUPERVISOR -> Supervisor, PENDING_MANAGER -> Manager.
     *
     * Untuk laporan Operator: pelapor, teknisi inspeksi, dan Admin yang
     * memvalidasi biaya tidak boleh menjadi approver (pemisahan tugas).
     */
    public function approve(User $user, MaintenanceRequest $request): bool
    {
        if (! $user->hasPermission('maintenance')) {
            return false;
        }

        if ($request->isOperatorReport()) {
            $uid = (int) $user->id;

            if ($uid === (int) $request->engineer_id
                || $uid === (int) $request->assigned_technician_id
                || $uid === (int) optional($request->inspection)->validated_by) {
                return false;
            }
        }

        return match ($request->status) {
            'PENDING_SUPERVISOR' => in_array($this->role($user), ['SUPERADMIN', 'SUPERVISOR'], true),
            'PENDING_MANAGER'    => in_array($this->role($user), ['SUPERADMIN', 'MANAGER'], true),
            default              => false,
        };
    }

    public function reject(User $user, MaintenanceRequest $request): bool
    {
        return $this->approve($user, $request);
    }

    /* ------------------------------------------------------------------ */
    /* Operator                                                            */
    /* ------------------------------------------------------------------ */

    public function createReport(User $user): bool
    {
        return $user->hasPermission('reports')
            && in_array($this->role($user), ['OPERATOR', 'SUPERADMIN'], true);
    }

    public function viewReport(User $user, MaintenanceRequest $request): bool
    {
        return $user->hasPermission('reports')
            && $request->isOperatorReport()
            && (int) $request->engineer_id === (int) $user->id;
    }

    public function respondInfo(User $user, MaintenanceRequest $request): bool
    {
        return $this->viewReport($user, $request);
    }

    /* ------------------------------------------------------------------ */
    /* Admin: antrean laporan & validasi biaya                             */
    /* ------------------------------------------------------------------ */

    public function reviewAny(User $user): bool
    {
        return $user->hasPermission('maintenance')
            && in_array($this->role($user), self::ADMIN_ROLES, true);
    }

    public function review(User $user, MaintenanceRequest $request): bool
    {
        return $this->reviewAny($user) && $request->isOperatorReport();
    }

    /**
     * Memvalidasi biaya: Admin yang BUKAN pelapor dan BUKAN teknisi inspeksi
     * (teknisi tidak boleh memvalidasi estimasinya sendiri).
     */
    public function validateCost(User $user, MaintenanceRequest $request): bool
    {
        return $this->review($user, $request)
            && (int) $user->id !== (int) $request->assigned_technician_id
            && (int) $user->id !== (int) $request->engineer_id;
    }

    /* ------------------------------------------------------------------ */
    /* Teknisi: inspeksi                                                   */
    /* ------------------------------------------------------------------ */

    public function inspectAny(User $user): bool
    {
        return $user->hasPermission('maintenance')
            && in_array($this->role($user), self::TECHNICIAN_ROLES, true);
    }

    /** Hanya teknisi yang ditugaskan pada laporan tersebut. */
    public function inspect(User $user, MaintenanceRequest $request): bool
    {
        return $this->inspectAny($user)
            && $request->isOperatorReport()
            && $request->assigned_technician_id !== null
            && (int) $request->assigned_technician_id === (int) $user->id;
    }

    /** Melihat detail laporan + inspeksi (read-only) untuk peran proses. */
    public function viewProcess(User $user, MaintenanceRequest $request): bool
    {
        if (! $user->hasPermission('maintenance') || ! $request->isOperatorReport()) {
            return false;
        }

        if (in_array($this->role($user), self::TECHNICIAN_ROLES, true)) {
            return (int) $request->assigned_technician_id === (int) $user->id;
        }

        return in_array($this->role($user), ['SUPERADMIN', 'ADMIN', 'SUPERVISOR', 'MANAGER'], true);
    }
}
