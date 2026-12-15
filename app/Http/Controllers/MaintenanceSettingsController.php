<?php

namespace App\Http\Controllers;

use App\Models\MaintenanceInspection;
use App\Models\MaintenanceRequest;
use App\Models\MaintenanceSetting;
use App\Models\MaintenanceStatusHistory;
use Illuminate\Http\Request;

/**
 * Pengaturan Alur: batas biaya yang menentukan jalur persetujuan laporan Operator.
 * Dikosongkan = alur lengkap seperti biasa (Supervisor lalu Manager).
 */
class MaintenanceSettingsController extends Controller
{
    private const EDIT_ROLES = ['SUPERADMIN', 'ADMIN', 'MANAGER'];
    private const VIEW_ROLES = ['SUPERADMIN', 'ADMIN', 'MANAGER', 'SUPERVISOR', 'DIRECTOR'];

    private const EVENTS = [
        'auto_approved_fast_track'  => 'Disetujui otomatis (jalur cepat)',
        'approved_supervisor_final' => 'Disetujui Supervisor saja',
    ];

    private function role(): string
    {
        return strtoupper((string) auth()->user()?->role);
    }

    public function index()
    {
        abort_unless(in_array($this->role(), self::VIEW_ROLES, true), 403);

        $monthStart = now()->startOfMonth();

        $monthCounts = [];
        foreach (array_keys(self::EVENTS) as $event) {
            $monthCounts[$event] = MaintenanceStatusHistory::where('event', $event)
                ->where('created_at', '>=', $monthStart)
                ->count();
        }

        // Pengawasan: laporan yang lolos tanpa persetujuan Manager.
        $recent = MaintenanceStatusHistory::whereIn('event', array_keys(self::EVENTS))
            ->latest()
            ->limit(15)
            ->get();

        $ids = $recent->pluck('maintenance_request_id')->unique();

        return view('settings.maintenance', [
            'canEdit'    => in_array($this->role(), self::EDIT_ROLES, true),
            'fast'       => (float) MaintenanceSetting::get(MaintenanceSetting::FAST_TRACK_MAX_COST, 0),
            'supervisor' => (float) MaintenanceSetting::get(MaintenanceSetting::SUPERVISOR_ONLY_MAX_COST, 0),
            'events'     => self::EVENTS,
            'monthCounts' => $monthCounts,
            'recent'     => $recent,
            'requests'   => MaintenanceRequest::with('equipment:id,equipment_code,name')->whereIn('id', $ids)->get()->keyBy('id'),
            'costs'      => MaintenanceInspection::whereIn('maintenance_request_id', $ids)->pluck('total_estimate', 'maintenance_request_id'),
        ]);
    }

    public function update(Request $request)
    {
        abort_unless(in_array($this->role(), self::EDIT_ROLES, true), 403, 'Hanya Superadmin, Admin, atau Manager yang dapat mengubah pengaturan ini.');

        $data = $request->validate([
            'fast_track_max_cost'      => ['nullable', 'numeric', 'min:0', 'max:100000000000'],
            'supervisor_only_max_cost' => ['nullable', 'numeric', 'min:0', 'max:100000000000'],
        ]);

        $fast       = (float) ($data['fast_track_max_cost'] ?? 0);
        $supervisor = (float) ($data['supervisor_only_max_cost'] ?? 0);

        if ($fast > 0 && $supervisor > 0 && $supervisor < $fast) {
            return back()->withInput()->withErrors([
                'supervisor_only_max_cost' => 'Batas Supervisor harus sama atau lebih besar dari batas jalur cepat.',
            ]);
        }

        $before = [
            'fast_track_max_cost'      => (float) MaintenanceSetting::get(MaintenanceSetting::FAST_TRACK_MAX_COST, 0),
            'supervisor_only_max_cost' => (float) MaintenanceSetting::get(MaintenanceSetting::SUPERVISOR_ONLY_MAX_COST, 0),
        ];

        $userId = $request->user()->id;

        MaintenanceSetting::set(MaintenanceSetting::FAST_TRACK_MAX_COST, $fast, $userId);
        MaintenanceSetting::set(MaintenanceSetting::SUPERVISOR_ONLY_MAX_COST, $supervisor, $userId);

        activity('maintenance_settings')
            ->causedBy($request->user())
            ->withProperties([
                'old' => $before,
                'new' => ['fast_track_max_cost' => $fast, 'supervisor_only_max_cost' => $supervisor],
            ])
            ->log('Batas biaya alur persetujuan diubah');

        return back()->with('success', 'Pengaturan alur disimpan.');
    }
}
