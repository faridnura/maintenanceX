<?php

namespace App\Http\Controllers;

use App\Models\PreventiveMaintenance;
use App\Models\User;
use App\Services\NotificationService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

/**
 * Membagi jadwal Preventive Maintenance yang jatuh tempo pada tanggal yang sama
 * ke beberapa sesi, sesuai teknisi yang tersedia dan kapasitas tiap teknisi per sesi.
 *
 * Pembagian berurutan: tiap sesi diisi semua teknisi secara bergantian,
 * masing-masing sebanyak "kapasitas" mesin, lalu lanjut ke sesi berikutnya.
 */
class PreventiveSessionController extends Controller
{
    private const TECHNICIAN_ROLES = ['ENGINEER', 'TECHNICIAN'];

    public function index(Request $request)
    {
        Gate::authorize('create', PreventiveMaintenance::class);

        $input = [
            'date'            => $request->query('date', today()->toDateString()),
            'include_overdue' => $request->boolean('include_overdue'),
            'technicians'     => [],
            'capacity'        => 3,
            'start_time'      => '08:00',
            'session_minutes' => 120,
        ];

        return $this->render($input, null);
    }

    public function store(Request $request)
    {
        Gate::authorize('create', PreventiveMaintenance::class);

        $input = $request->validate([
            'date'            => ['required', 'date'],
            'include_overdue' => ['nullable', 'boolean'],
            'technicians'     => ['required', 'array', 'min:1'],
            'technicians.*'   => [Rule::exists('users', 'id')->whereIn('role', self::TECHNICIAN_ROLES)],
            'capacity'        => ['required', 'integer', 'min:1', 'max:20'],
            'start_time'      => ['required', 'date_format:H:i'],
            'session_minutes' => ['required', 'integer', 'min:15', 'max:600'],
        ], [
            'technicians.required' => 'Pilih minimal satu teknisi yang tersedia.',
        ]);

        $input['include_overdue'] = $request->boolean('include_overdue');

        $plan = $this->plan($input);

        if ($request->input('action') !== 'save') {
            return $this->render($input, $plan);
        }

        if ($plan->isEmpty()) {
            return back()->withInput()->with('warning', 'Tidak ada jadwal yang dapat dibagi pada tanggal ini.');
        }

        DB::transaction(function () use ($plan) {
            foreach ($plan as $row) {
                $row['pm']->update([
                    'session_no'            => $row['session'],
                    'session_time'          => $row['time'],
                    'session_technician_id' => $row['tech']->id,
                ]);
            }
        });

        // Satu notifikasi per teknisi.
        foreach ($plan->groupBy(fn ($r) => $r['tech']->id) as $rows) {
            NotificationService::user(
                $rows->first()['tech'],
                'Jadwal Preventive Maintenance',
                $rows->count() . ' mesin dijadwalkan untuk Anda pada ' . Carbon::parse($input['date'])->format('d M Y')
                    . ', mulai sesi ' . $rows->min('session') . '.',
                'maintenance',
                route('maintenance.preventive.index')
            );
        }

        return redirect()
            ->route('maintenance.preventive.sessions', ['date' => $input['date']])
            ->with('success', $plan->count() . ' jadwal dibagi ke ' . $plan->max('session') . ' sesi.');
    }

    /** Jadwal yang dapat dibagi (belum berjalan sebagai Work Order). */
    private function candidates(array $input)
    {
        $date = Carbon::parse($input['date'])->startOfDay();

        return PreventiveMaintenance::with('equipment:id,equipment_code,name')
            ->where('status', '!=', 'in_progress')
            ->where(function ($q) use ($date, $input) {
                $input['include_overdue']
                    ? $q->whereDate('next_maintenance_date', '<=', $date)
                    : $q->whereDate('next_maintenance_date', $date);
            })
            ->get()
            ->sortBy(fn ($m) => $m->next_maintenance_date->format('Y-m-d') . '|' . ($m->equipment?->name ?? ''))
            ->values();
    }

    private function plan(array $input)
    {
        $techs = User::whereIn('id', $input['technicians'])->orderBy('username')->get()->values();
        $capacity = (int) $input['capacity'];
        $perSession = max(1, $techs->count() * $capacity);

        return $this->candidates($input)->map(function ($pm, $i) use ($techs, $capacity, $perSession, $input) {
            $session = intdiv($i, $perSession) + 1;
            $start = Carbon::createFromFormat('H:i', $input['start_time'])
                ->addMinutes(($session - 1) * (int) $input['session_minutes']);

            return [
                'pm'      => $pm,
                'session' => $session,
                'tech'    => $techs[intdiv($i % $perSession, $capacity)],
                'time'    => $start->format('H:i'),
                'end'     => $start->copy()->addMinutes((int) $input['session_minutes'])->format('H:i'),
            ];
        });
    }

    private function render(array $input, $plan)
    {
        $date = Carbon::parse($input['date'])->startOfDay();

        return view('preventive.sessions', [
            'input'       => $input,
            'technicians' => User::whereIn('role', self::TECHNICIAN_ROLES)->orderBy('username')->get(),
            'candidateCount' => $this->candidates($input)->count(),
            'plan'        => $plan,
            'saved'       => PreventiveMaintenance::with(['equipment:id,equipment_code,name', 'sessionTechnician:id,username'])
                ->whereNotNull('session_no')
                ->whereDate('next_maintenance_date', $date)
                ->orderBy('session_no')
                ->get(),
        ]);
    }
}
