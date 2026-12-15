<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\MaintenanceInspection;
use App\Models\WorkOrder;
use Carbon\Carbon;
use Illuminate\Http\Request;

/**
 * Rekap perbaikan, biaya, dan kerusakan berdasarkan Work Order yang SELESAI.
 * Periode dihitung dari waktu selesai pengerjaan (actual_end).
 */
class MaintenanceRecapController extends Controller
{
    private const MONTHS = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
    ];

    private const TYPES = [
        'CORRECTIVE'  => 'Korektif',
        'PREVENTIVE'  => 'Preventif',
        'INSPECTION'  => 'Inspeksi',
    ];

    public function index(Request $request)
    {
        $p      = $this->period($request);
        $orders = $this->orders($request, $p['from'], $p['to']);

        if ($request->query('export') === 'csv') {
            return $this->exportCsv($orders);
        }

        $levels = MaintenanceInspection::DAMAGE_LEVELS;

        $rows = $orders->map(function (WorkOrder $wo) {
            return [
                'wo'        => $wo,
                'costs'     => $this->costs($wo),
                'level'     => (string) ($wo->inspection?->damage_level ?? ''),
                'spareparts' => $this->sparepartText($wo),
            ];
        });

        $sum = fn ($key) => $rows->sum(fn ($r) => $r['costs'][$key]);
        $estimate = $orders->sum(fn ($wo) => (float) $wo->approved_estimate);

        $byEquipment = $rows->groupBy(fn ($r) => $r['wo']->equipment_id)->map(function ($g) {
            $eq = $g->first()['wo']->equipment;

            return [
                'code'  => $eq?->equipment_code ?? '-',
                'name'  => $eq?->name ?? '(equipment dihapus)',
                'count' => $g->count(),
                'labor' => $g->sum(fn ($r) => $r['costs']['labor']),
                'parts' => $g->sum(fn ($r) => $r['costs']['parts']),
                'other' => $g->sum(fn ($r) => $r['costs']['other']),
                'total' => $g->sum(fn ($r) => $r['costs']['total']),
            ];
        })->sortByDesc(fn ($r) => [$r['count'], $r['total']])->values();

        $byLevel = collect($levels + ['' => 'Belum diklasifikasi'])->map(function ($label, $key) use ($rows) {
            $g = $rows->filter(fn ($r) => $r['level'] === (string) $key);

            return ['label' => $label, 'count' => $g->count(), 'total' => $g->sum(fn ($r) => $r['costs']['total'])];
        });

        $byType = collect(self::TYPES)->map(function ($label, $key) use ($rows) {
            $g = $rows->filter(fn ($r) => $r['wo']->maintenance_type === $key);

            return ['label' => $label, 'count' => $g->count(), 'total' => $g->sum(fn ($r) => $r['costs']['total'])];
        });

        $byMonth = $rows->groupBy(fn ($r) => (int) $r['wo']->actual_end->format('n'))
            ->map(fn ($g) => ['count' => $g->count(), 'total' => $g->sum(fn ($r) => $r['costs']['total'])])
            ->sortKeys();

        // Jenis kerusakan: dikelompokkan dari teks "komponen rusak" pada inspeksi (huruf besar/kecil diabaikan).
        $components = $orders
            ->map(fn ($wo) => mb_strtolower(trim((string) $wo->inspection?->damaged_components)))
            ->filter()
            ->countBy()
            ->sortDesc()
            ->take(10);

        // Riwayat penggantian sparepart (pemakaian aktual pada Work Order).
        $spareparts = $orders->flatMap->sparepartUsages
            ->groupBy('sparepart_id')
            ->map(fn ($g) => [
                'code'  => $g->first()->sparepart?->code ?? '-',
                'name'  => $g->first()->sparepart?->name ?? 'Sparepart #' . $g->first()->sparepart_id,
                'qty'   => $g->sum('quantity'),
                'orders' => $g->pluck('work_order_id')->unique()->count(),
            ])
            ->sortByDesc('qty')
            ->take(15)
            ->values();

        return view('history.recap', [
            'p'           => $p,
            'monthNames'  => self::MONTHS,
            'types'       => self::TYPES,
            'levels'      => $levels,
            'equipments'  => Equipment::orderBy('name')->get(['id', 'equipment_code', 'name']),
            'count'       => $rows->count(),
            'labor'       => $sum('labor'),
            'parts'       => $sum('parts'),
            'other'       => $sum('other'),
            'total'       => $sum('total'),
            'estimate'    => $estimate,
            'byEquipment' => $byEquipment,
            'byLevel'     => $byLevel,
            'byType'      => $byType,
            'byMonth'     => $byMonth,
            'components'  => $components,
            'spareparts'  => $spareparts,
            'list'        => $rows->take(100),
            'listTotal'   => $rows->count(),
        ]);
    }

    private function period(Request $request): array
    {
        $period   = in_array($request->period, ['monthly', 'semester', 'yearly'], true) ? $request->period : 'monthly';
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

        return compact('period', 'year', 'month', 'semester', 'from', 'to', 'label');
    }

    private function orders(Request $request, Carbon $from, Carbon $to)
    {
        return WorkOrder::query()
            ->with([
                'equipment:id,equipment_code,name',
                'inspection:id,damage_level,damaged_components',
                'sparepartUsages.sparepart:id,code,name',
            ])
            ->where('status', 'COMPLETED')
            ->whereBetween('actual_end', [$from, $to])
            ->when($request->filled('equipment_id'), fn ($q) => $q->where('equipment_id', $request->equipment_id))
            ->when(
                $request->filled('maintenance_type') && isset(self::TYPES[$request->maintenance_type]),
                fn ($q) => $q->where('maintenance_type', $request->maintenance_type)
            )
            ->when(
                $request->filled('damage_level') && isset(MaintenanceInspection::DAMAGE_LEVELS[$request->damage_level]),
                fn ($q) => $q->whereHas('inspection', fn ($i) => $i->where('damage_level', $request->damage_level))
            )
            ->orderByDesc('actual_end')
            ->get();
    }

    private function costs(WorkOrder $wo): array
    {
        $labor = (float) $wo->actual_labor_cost;
        $parts = (float) $wo->actual_parts_cost;
        $other = (float) $wo->actual_other_cost;
        $total = $wo->actual_total_cost !== null ? (float) $wo->actual_total_cost : $labor + $parts + $other;

        return compact('labor', 'parts', 'other', 'total');
    }

    private function sparepartText(WorkOrder $wo): string
    {
        return $wo->sparepartUsages
            ->map(fn ($u) => ($u->sparepart?->name ?? 'Sparepart #' . $u->sparepart_id) . ' x' . $u->quantity)
            ->implode(', ');
    }

    /**
     * Ekspor CSV (pemisah titik koma, cocok untuk Excel Indonesia) sebagai bahan pivot.
     */
    private function exportCsv($orders)
    {
        return response()->streamDownload(function () use ($orders) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, [
                'No WO', 'Selesai', 'Kode Equipment', 'Equipment', 'Jenis', 'Tingkat Kerusakan',
                'Komponen Rusak', 'Biaya Jasa', 'Biaya Sparepart', 'Biaya Tambahan', 'Total Biaya', 'Sparepart Digunakan',
            ], ';');

            foreach ($orders as $wo) {
                $c = $this->costs($wo);
                $level = MaintenanceInspection::DAMAGE_LEVELS[$wo->inspection?->damage_level] ?? '';

                fputcsv($out, [
                    $wo->wo_number,
                    $wo->actual_end?->format('Y-m-d H:i'),
                    $wo->equipment?->equipment_code,
                    $wo->equipment?->name,
                    self::TYPES[$wo->maintenance_type] ?? $wo->maintenance_type,
                    $level,
                    $wo->inspection?->damaged_components,
                    $c['labor'], $c['parts'], $c['other'], $c['total'],
                    $this->sparepartText($wo),
                ], ';');
            }

            fclose($out);
        }, 'rekap-perbaikan-' . now()->format('Ymd-His') . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
