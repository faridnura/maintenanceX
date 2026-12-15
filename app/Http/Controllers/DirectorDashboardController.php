<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\EquipmentDowntime;
use App\Models\MaintenanceRequest;
use App\Models\PreventiveMaintenance;
use App\Models\WorkOrder;
use Carbon\Carbon;
use Illuminate\Http\Request;

/**
 * Dashboard Direktur: ringkasan kondisi maintenance perusahaan.
 * Periode default: tahun berjalan.
 */
class DirectorDashboardController extends Controller
{
    private const MONTHS = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
    ];

    private const MONTH_SHORT = [
        1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des',
    ];

    public function index(Request $request)
    {
        [$p, $from, $to] = $this->period($request);
        $monthly = $p['period'] === 'monthly';

        // Kelompok sumbu grafik: minggu (bulanan) atau bulan (semesteran/tahunan).
        $bucket = fn (Carbon $d) => $monthly ? (int) ceil($d->day / 7) : (int) $d->format('n');
        $labels = $monthly
            ? [1 => 'Mgg 1', 2 => 'Mgg 2', 3 => 'Mgg 3', 4 => 'Mgg 4', 5 => 'Mgg 5']
            : collect(range($from->month, $to->month))->mapWithKeys(fn ($m) => [$m => self::MONTH_SHORT[$m]])->all();
        $blank = array_fill_keys(array_keys($labels), 0);

        // ---- Mesin ---------------------------------------------------------
        $totalEquipment = Equipment::count();
        $inactive       = Equipment::where('status', 'INACTIVE')->count();
        $brokenIds      = EquipmentDowntime::where('status', 'ONGOING')->pluck('equipment_id')
            ->merge(Equipment::where('status', 'MAINTENANCE')->pluck('id'))
            ->unique();
        $broken = Equipment::whereIn('id', $brokenIds)->where('status', '!=', 'INACTIVE')->count();
        $normal = max(0, $totalEquipment - $inactive - $broken);

        // ---- Laporan kerusakan --------------------------------------------
        $reportCount = MaintenanceRequest::whereBetween('created_at', [$from, $to])->count();

        // ---- Downtime ------------------------------------------------------
        $downtimes = EquipmentDowntime::with('equipment:id,equipment_code,name')
            ->whereBetween('started_at', [$from, $to])
            ->get();

        $downtimeSeconds = $downtimes->sum(fn ($d) => $d->duration_seconds);

        $downtimeSeries = $blank;
        foreach ($downtimes->groupBy(fn ($d) => $bucket($d->started_at)) as $k => $g) {
            $downtimeSeries[$k] = round($g->sum(fn ($d) => $d->duration_seconds) / 3600, 1);
        }

        $bySeverity = collect(EquipmentDowntime::SEVERITIES + ['' => 'Belum diklasifikasi'])
            ->map(fn ($label, $key) => [
                'label' => $label,
                'count' => $downtimes->filter(fn ($d) => (string) $d->severity === (string) $key)->count(),
            ]);

        $topEquipment = $downtimes->groupBy('equipment_id')->map(fn ($g) => [
            'name'    => $g->first()->equipment?->name ?? '(equipment dihapus)',
            'code'    => $g->first()->equipment?->equipment_code ?? '-',
            'count'   => $g->count(),
            'seconds' => $g->sum(fn ($d) => $d->duration_seconds),
        ])->sortByDesc(fn ($r) => [$r['count'], $r['seconds']])->take(5)->values();

        // ---- Biaya (Work Order selesai) -----------------------------------
        $orders = WorkOrder::where('status', 'COMPLETED')
            ->whereBetween('actual_end', [$from, $to])
            ->get(['id', 'actual_end', 'actual_labor_cost', 'actual_parts_cost', 'actual_other_cost', 'actual_total_cost']);

        $cost = ['labor' => 0.0, 'parts' => 0.0, 'other' => 0.0, 'total' => 0.0];
        $costSeries = $blank;

        foreach ($orders as $wo) {
            $labor = (float) $wo->actual_labor_cost;
            $parts = (float) $wo->actual_parts_cost;
            $other = (float) $wo->actual_other_cost;
            $total = $wo->actual_total_cost !== null ? (float) $wo->actual_total_cost : $labor + $parts + $other;

            $cost['labor'] += $labor;
            $cost['parts'] += $parts;
            $cost['other'] += $other;
            $cost['total'] += $total;

            $k = $bucket($wo->actual_end);
            $costSeries[$k] = ($costSeries[$k] ?? 0) + $total;
        }

        // ---- Preventive Maintenance ---------------------------------------
        $today = now()->startOfDay();
        $soon  = $today->copy()->addDays(PreventiveMaintenance::DUE_SOON_DAYS);

        $schedules = PreventiveMaintenance::with('equipment:id,equipment_code,name')
            ->whereNotNull('next_maintenance_date')
            ->get()
            ->reject(fn ($m) => strtolower((string) $m->status) === 'completed');

        $inProgress = $schedules->filter(fn ($m) => strtolower((string) $m->status) === 'in_progress');
        $waiting    = $schedules->diff($inProgress);

        $overdue  = $waiting->filter(fn ($m) => $m->next_maintenance_date->lt($today))
            ->sortBy('next_maintenance_date')->values();
        $dueSoon  = $waiting->filter(fn ($m) => $m->next_maintenance_date->between($today, $soon));
        $upcoming = $waiting->count() - $overdue->count() - $dueSoon->count();

        return view('director.dashboard', [
            'p'               => $p,
            'monthNames'      => self::MONTHS,
            'labels'          => $labels,
            'totalEquipment'  => $totalEquipment,
            'normal'          => $normal,
            'broken'          => $broken,
            'inactive'        => $inactive,
            'reportCount'     => $reportCount,
            'downtimeCount'   => $downtimes->count(),
            'downtimeSeconds' => $downtimeSeconds,
            'downtimeSeries'  => $downtimeSeries,
            'bySeverity'      => $bySeverity,
            'topEquipment'    => $topEquipment,
            'cost'            => $cost,
            'costSeries'      => $costSeries,
            'orderCount'      => $orders->count(),
            'pmOverdue'       => $overdue,
            'pmDueSoon'       => $dueSoon->count(),
            'pmUpcoming'      => max(0, $upcoming),
            'pmInProgress'    => $inProgress->count(),
        ]);
    }

    private function period(Request $request): array
    {
        $period   = in_array($request->period, ['monthly', 'semester', 'yearly'], true) ? $request->period : 'yearly';
        $year     = (int) ($request->year ?: now()->year);
        $month    = min(12, max(1, (int) ($request->month ?: now()->month)));
        $semester = in_array((int) $request->semester, [1, 2], true) ? (int) $request->semester : (now()->month <= 6 ? 1 : 2);

        if ($period === 'monthly') {
            $from  = Carbon::create($year, $month, 1)->startOfMonth();
            $to    = (clone $from)->endOfMonth();
            $label = self::MONTHS[$month] . ' ' . $year;
        } elseif ($period === 'semester') {
            $from  = Carbon::create($year, $semester === 1 ? 1 : 7, 1)->startOfMonth();
            $to    = Carbon::create($year, $semester === 1 ? 6 : 12, 1)->endOfMonth();
            $label = "Semester {$semester} {$year}";
        } else {
            $from  = Carbon::create($year, 1, 1)->startOfYear();
            $to    = Carbon::create($year, 12, 31)->endOfYear();
            $label = "Tahun {$year}";
        }

        return [compact('period', 'year', 'month', 'semester', 'label'), $from, $to];
    }
}
