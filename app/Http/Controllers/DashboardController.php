<?php

namespace App\Http\Controllers;

use App\Models\MaintenanceTicket;
use App\Models\User;
use App\Services\DashboardService;

/**
 * Dashboard berbasis peran.
 *
 *  Setiap peran punya view sendiri dengan fokus berbeda:
 *    SUPERADMIN -> dashboard.superadmin  (kendali sistem & audit)
 *    ADMIN      -> dashboard.admin       (antrean operasional)
 *    SUPERVISOR -> dashboard.supervisor  (approval tahap 1 & beban tim)
 *    MANAGER    -> dashboard.manager     (kinerja & approval tahap akhir)
 *    ENGINEER   -> dashboard.engineer    (pekerjaan milik sendiri)
 *    lainnya    -> dashboard.user        (ringkasan ticket pribadi)
 *
 *  Widget di dalam tiap view hanya tampil bila user berhak (lihat DashboardService).
 */
class DashboardController extends Controller
{
    private const MANAGEMENT_ROLES = ['SUPERADMIN', 'ADMIN', 'SUPERVISOR', 'MANAGER'];

    private const TECHNICIAN_ROLES = ['ENGINEER', 'TEKNISI', 'TECHNICIAN'];

    public function __construct(private DashboardService $dashboard)
    {
    }

    public function index()
    {
        $user = auth()->user();
        $role = $this->resolveRole($user);

        if ($role === 'DIRECTOR') {
            return redirect()->route('director.dashboard');
        }

        if (in_array($role, self::MANAGEMENT_ROLES, true)) {
            return view('dashboard.' . strtolower($role), [
                'role' => $role,
                'd'    => $this->dashboard->forRole($user, $role),
            ]);
        }

        if ($role === 'OPERATOR') {
            return $this->operatorDashboard($user);
        }

        if (in_array($role, self::TECHNICIAN_ROLES, true)) {
            return view('dashboard.engineer', $this->dashboard->engineer($user));
        }

        return $this->userDashboard($user);
    }

    /**
     * Peran yang dipakai untuk memilih tampilan.
     * (Titik penyambung untuk simulasi peran Superadmin pada Fase 5.)
     */
    private function resolveRole(User $user): string
    {
        return strtoupper((string) $user->role);
    }

    /** Dashboard Operator: hanya data laporan miliknya sendiri. */
    private function operatorDashboard(User $user)
    {
        $own = \App\Models\MaintenanceRequest::where('source', 'OPERATOR_REPORT')
            ->where('engineer_id', $user->id);

        $total     = (clone $own)->count();
        $needInfo  = (clone $own)->where('status', 'INFO_REQUIRED')->count();
        $completed = (clone $own)->where('status', 'COMPLETED')->count();
        $rejected  = (clone $own)->where('status', 'REJECTED')->count();
        $inProcess = max(0, $total - $needInfo - $completed - $rejected);

        $latest = (clone $own)->with('equipment')->latest()->limit(5)->get();

        return view('dashboard.operator', compact('total', 'needInfo', 'inProcess', 'completed', 'rejected', 'latest'));
    }

    private function userDashboard(User $user)
    {
        $myReportedCount = MaintenanceTicket::where(
            'reported_by',
            $user->id
        )->count();

        $myActiveCount = MaintenanceTicket::where(
            'reported_by',
            $user->id
        )
            ->whereIn('status', [
                'open',
                'in_progress',
                'pending_sparepart'
            ])
            ->count();

        $myCompletedCount = MaintenanceTicket::where(
            'reported_by',
            $user->id
        )
            ->whereIn('status', [
                'resolved',
                'closed'
            ])
            ->count();

        return view('dashboard.user', compact(
            'myReportedCount',
            'myActiveCount',
            'myCompletedCount'
        ));
    }
}
