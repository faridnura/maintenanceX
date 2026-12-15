<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\EquipmentDowntime;
use App\Models\User;
use App\Services\NotificationService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class EquipmentDowntimeController extends Controller
{
    /** Role yang boleh menugaskan teknisi dan melihat rekap. */
    private const MANAGER_ROLES = ['SUPERADMIN', 'ADMIN', 'SUPERVISOR', 'MANAGER'];

    /** Role yang dapat menerima penugasan. */
    private const TECHNICIAN_ROLES = ['ENGINEER', 'TECHNICIAN'];

    private function role(): string
    {
        return strtoupper((string) Auth::user()?->role);
    }

    private function isManager(): bool
    {
        return in_array($this->role(), self::MANAGER_ROLES, true);
    }

    /**
     * Direktur hanya melihat: tidak boleh membuat, mengubah, atau menyelesaikan downtime.
     */
    private function denyViewer(): void
    {
        abort_if($this->role() === 'DIRECTOR', 403, 'Direktur hanya dapat melihat data downtime.');
    }

    private function isOperator(): bool
    {
        return $this->role() === 'OPERATOR';
    }

    /**
     * Operator hanya boleh mengakses downtime yang ia laporkan sendiri.
     */
    private function authorizeAccess(EquipmentDowntime $downtime): void
    {
        abort_if(
            $this->isOperator() && (int) $downtime->created_by !== (int) Auth::id(),
            403,
            'Anda hanya dapat mengakses downtime yang Anda laporkan sendiri.'
        );
    }

    private function technicians()
    {
        return User::whereIn('role', self::TECHNICIAN_ROLES)->orderBy('username')->get();
    }

    private function scoped()
    {
        return EquipmentDowntime::query()
            ->when($this->isOperator(), fn ($q) => $q->where('created_by', Auth::id()));
    }

    /**
     * Menampilkan daftar downtime equipment.
     */
    public function index()
    {
        $downtimes = $this->scoped()
            ->with(['equipment', 'creator', 'assignee'])
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('downtime.index', [
            'downtimes'         => $downtimes,
            'totalDowntime'     => $this->scoped()->count(),
            'ongoingDowntime'   => $this->scoped()->where('status', 'ONGOING')->count(),
            'completedDowntime' => $this->scoped()->where('status', 'COMPLETED')->count(),
        ]);
    }

    /**
     * Menampilkan form lapor downtime.
     */
    public function create()
    {
        $this->denyViewer();

        return view('downtime.create', [
            'equipments'  => Equipment::orderBy('name')->get(),
            'technicians' => $this->technicians(),
        ]);
    }

    /**
     * Menyimpan laporan downtime baru (operator dapat langsung menugaskan teknisi).
     */
    public function store(Request $request)
    {
        $this->denyViewer();

        $validated = $request->validate([
            'equipment_id' => ['required', 'exists:equipment,id'],
            'started_at'   => ['required', 'date'],
            'reason'       => ['required', 'string', 'max:255'],
            'description'  => ['nullable', 'string'],
            'severity'     => ['required', Rule::in(array_keys(EquipmentDowntime::SEVERITIES))],
            'assigned_to'  => [
                'nullable',
                Rule::exists('users', 'id')->where(fn ($q) => $q->whereIn('role', self::TECHNICIAN_ROLES)),
            ],
        ]);

        // Satu equipment hanya boleh punya satu downtime yang sedang berjalan.
        $hasOngoing = EquipmentDowntime::where('equipment_id', $validated['equipment_id'])
            ->where('status', 'ONGOING')
            ->exists();

        if ($hasOngoing) {
            return back()->withInput()->withErrors([
                'equipment_id' => 'Equipment tersebut masih memiliki downtime yang sedang berjalan.',
            ]);
        }

        $assigneeId = $validated['assigned_to'] ?? null;

        $downtime = EquipmentDowntime::create([
            'equipment_id' => $validated['equipment_id'],
            'started_at'   => $validated['started_at'],
            'reason'       => $validated['reason'],
            'description'  => $validated['description'] ?? null,
            'severity'     => $validated['severity'],
            'assigned_to'  => $assigneeId,
            'assigned_at'  => $assigneeId ? now() : null,
            'status'       => 'ONGOING',
            'created_by'   => Auth::id(),
        ]);

        $equipment = Equipment::find($validated['equipment_id']);
        $label = EquipmentDowntime::SEVERITIES[$validated['severity']];
        $url = route('downtime.show', $downtime);

        NotificationService::roles(
            ['SUPERVISOR', 'MANAGER', 'ADMIN'],
            'Equipment downtime',
            ($equipment->name ?? 'Equipment') . " mengalami downtime ({$label}): " . $validated['reason'],
            'warning',
            $url
        );

        if ($assigneeId) {
            NotificationService::user(
                User::find($assigneeId),
                'Penugasan downtime',
                'Anda ditugaskan menangani ' . ($equipment->name ?? 'equipment') . " ({$label}): " . $validated['reason'],
                'warning',
                $url
            );
        }

        return redirect()
            ->route('downtime.index')
            ->with('success', $assigneeId
                ? 'Downtime dilaporkan dan teknisi sudah ditugaskan.'
                : 'Downtime dilaporkan. Menunggu penugasan teknisi.');
    }

    /**
     * Menampilkan detail downtime.
     */
    public function show(EquipmentDowntime $downtime)
    {
        $this->authorizeAccess($downtime);

        $downtime->load(['equipment', 'creator', 'assignee', 'maintenanceRequest.workOrder']);

        $user = Auth::user();
        $isTechnician = in_array($this->role(), self::TECHNICIAN_ROLES, true);
        $open = $downtime->status !== 'COMPLETED' && ! $downtime->work_started_at;

        return view('downtime.show', [
            'downtime'    => $downtime,
            'technicians' => $this->isManager() ? $this->technicians() : collect(),
            'canAssign'   => $this->isManager() && $downtime->status !== 'COMPLETED',
            'canStart'    => $open && (
                $this->isManager()
                || (int) $downtime->assigned_to === (int) $user->id
                || (! $downtime->assigned_to && $isTechnician)
            ),
        ]);
    }

    /**
     * Menampilkan form edit downtime.
     */
    public function edit(EquipmentDowntime $downtime)
    {
        $this->denyViewer();
        $this->authorizeAccess($downtime);

        $downtime->load(['equipment', 'creator']);

        return view('downtime.edit', [
            'downtime'  => $downtime,
            'equipment' => Equipment::orderBy('name')->get(),
        ]);
    }

    /**
     * Memperbarui data downtime.
     */
    public function update(Request $request, EquipmentDowntime $downtime)
    {
        $this->denyViewer();
        $this->authorizeAccess($downtime);

        $validated = $request->validate([
            'equipment_id' => ['required', 'exists:equipment,id'],
            'started_at'   => ['required', 'date'],
            'reason'       => ['required', 'string', 'max:255'],
            'description'  => ['nullable', 'string'],
            'severity'     => ['nullable', Rule::in(array_keys(EquipmentDowntime::SEVERITIES))],
        ]);

        // Jika equipment diganti, pastikan equipment baru tidak punya downtime aktif.
        if ((int) $validated['equipment_id'] !== (int) $downtime->equipment_id) {
            $hasOngoing = EquipmentDowntime::where('equipment_id', $validated['equipment_id'])
                ->where('status', 'ONGOING')
                ->where('id', '!=', $downtime->id)
                ->exists();

            if ($hasOngoing) {
                return back()->withInput()->withErrors([
                    'equipment_id' => 'Equipment tersebut masih memiliki downtime yang sedang berjalan.',
                ]);
            }
        }

        $data = [
            'equipment_id' => $validated['equipment_id'],
            'started_at'   => $validated['started_at'],
            'reason'       => $validated['reason'],
            'description'  => $validated['description'] ?? null,
        ];

        // Form edit lama tidak mengirim severity: jangan hapus nilai yang sudah ada.
        if (! empty($validated['severity'])) {
            $data['severity'] = $validated['severity'];
        }

        $downtime->update($data);

        return redirect()
            ->route('downtime.show', $downtime)
            ->with('success', 'Downtime equipment berhasil diperbarui.');
    }

    /**
     * Menugaskan (atau mengganti) teknisi dan menetapkan tingkat kerusakan.
     */
    public function assign(Request $request, EquipmentDowntime $downtime)
    {
        abort_unless($this->isManager(), 403, 'Hanya Admin, Supervisor, atau Manager yang dapat menugaskan teknisi.');

        if ($downtime->status === 'COMPLETED') {
            return back()->with('error', 'Downtime ini sudah selesai.');
        }

        $data = $request->validate([
            'assigned_to' => [
                'required',
                Rule::exists('users', 'id')->where(fn ($q) => $q->whereIn('role', self::TECHNICIAN_ROLES)),
            ],
            'severity' => ['nullable', Rule::in(array_keys(EquipmentDowntime::SEVERITIES))],
        ]);

        $payload = [
            'assigned_to' => $data['assigned_to'],
            'assigned_at' => now(),
        ];

        if (! empty($data['severity'])) {
            $payload['severity'] = $data['severity'];
        }

        $downtime->update($payload);

        NotificationService::user(
            User::find($data['assigned_to']),
            'Penugasan downtime',
            'Anda ditugaskan menangani ' . ($downtime->equipment->name ?? 'equipment') . ': ' . $downtime->reason,
            'warning',
            route('downtime.show', $downtime)
        );

        return back()->with('success', 'Teknisi berhasil ditugaskan.');
    }

    /**
     * Teknisi mulai mengerjakan: waktu mulai tercatat otomatis.
     */
    public function start(EquipmentDowntime $downtime)
    {
        $user = Auth::user();
        $isTechnician = in_array($this->role(), self::TECHNICIAN_ROLES, true);

        abort_unless(
            $this->isManager()
                || (int) $downtime->assigned_to === (int) $user->id
                || (! $downtime->assigned_to && $isTechnician),
            403,
            'Anda tidak berwenang memulai pengerjaan downtime ini.'
        );

        $result = DB::transaction(function () use ($downtime, $user) {
            $fresh = EquipmentDowntime::lockForUpdate()->findOrFail($downtime->id);

            if ($fresh->status === 'COMPLETED') {
                return 'Downtime ini sudah selesai.';
            }

            if ($fresh->work_started_at) {
                return 'Pengerjaan sudah dimulai sebelumnya.';
            }

            $fresh->forceFill([
                'work_started_at' => now(),
                'assigned_to'     => $fresh->assigned_to ?: $user->id,
                'assigned_at'     => $fresh->assigned_at ?: now(),
            ])->saveQuietly();

            activity('downtime')
                ->performedOn($fresh)
                ->causedBy($user)
                ->event('start')
                ->log("Pengerjaan downtime #{$fresh->id} dimulai");

            return null;
        });

        return $result
            ? back()->with('error', $result)
            : back()->with('success', 'Pengerjaan dimulai. Waktu tercatat otomatis.');
    }

    /**
     * Menyelesaikan downtime (mesin kembali beroperasi).
     */
    public function complete(EquipmentDowntime $downtime)
    {
        $this->denyViewer();
        $this->authorizeAccess($downtime);

        $done = DB::transaction(function () use ($downtime) {
            $fresh = EquipmentDowntime::lockForUpdate()->findOrFail($downtime->id);

            if ($fresh->status === 'COMPLETED') {
                return false;
            }

            $fresh->forceFill([
                'ended_at' => now(),
                'status'   => 'COMPLETED',
            ])->saveQuietly();

            activity('downtime')
                ->performedOn($fresh)
                ->causedBy(Auth::user())
                ->event('complete')
                ->log("Downtime #{$fresh->id} diselesaikan");

            return true;
        });

        if (! $done) {
            return back()->with('error', 'Downtime ini sudah selesai.');
        }

        return back()->with('success', 'Downtime berhasil diselesaikan.');
    }

    /**
     * Rekapitulasi downtime per mesin, tingkat kerusakan, dan periode.
     */
    public function recap(Request $request)
    {
        abort_if($this->isOperator(), 403, 'Rekap downtime hanya untuk pengawas dan manajemen.');

        $period   = in_array($request->period, ['monthly', 'semester', 'yearly'], true) ? $request->period : 'monthly';
        $year     = (int) ($request->year ?: now()->year);
        $month    = min(12, max(1, (int) ($request->month ?: now()->month)));
        $semester = in_array((int) $request->semester, [1, 2], true) ? (int) $request->semester : (now()->month <= 6 ? 1 : 2);

        $monthNames = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

        if ($period === 'monthly') {
            $from  = Carbon::create($year, $month, 1)->startOfMonth();
            $to    = (clone $from)->endOfMonth();
            $label = $monthNames[$month] . ' ' . $year;
        } elseif ($period === 'semester') {
            $from  = Carbon::create($year, $semester === 1 ? 1 : 7, 1)->startOfMonth();
            $to    = Carbon::create($year, $semester === 1 ? 6 : 12, 1)->endOfMonth();
            $label = "Semester {$semester} {$year}";
        } else {
            $from  = Carbon::create($year, 1, 1)->startOfYear();
            $to    = Carbon::create($year, 12, 31)->endOfYear();
            $label = "Tahun {$year}";
        }

        $rows = EquipmentDowntime::with('equipment')
            ->whereBetween('started_at', [$from, $to])
            ->when($request->filled('severity'), fn ($q) => $q->where('severity', $request->severity))
            ->when($request->filled('equipment_id'), fn ($q) => $q->where('equipment_id', $request->equipment_id))
            ->get();

        $totalSeconds = $rows->sum(fn ($r) => $r->duration_seconds);

        $byEquipment = $rows->groupBy('equipment_id')->map(fn ($g) => [
            'code'    => $g->first()->equipment?->equipment_code ?? '-',
            'name'    => $g->first()->equipment?->name ?? '(equipment dihapus)',
            'count'   => $g->count(),
            'seconds' => $g->sum(fn ($r) => $r->duration_seconds),
        ])->sortByDesc('seconds')->values();

        $bySeverity = collect(EquipmentDowntime::SEVERITIES + ['' => 'Belum diklasifikasi'])
            ->map(function ($label, $key) use ($rows) {
                $g = $rows->filter(fn ($r) => (string) $r->severity === (string) $key);

                return ['label' => $label, 'count' => $g->count(), 'seconds' => $g->sum(fn ($r) => $r->duration_seconds)];
            });

        $byMonth = $rows->groupBy(fn ($r) => (int) $r->started_at->format('n'))
            ->map(fn ($g) => ['count' => $g->count(), 'seconds' => $g->sum(fn ($r) => $r->duration_seconds)])
            ->sortKeys();

        return view('downtime.recap', [
            'period'       => $period,
            'year'         => $year,
            'month'        => $month,
            'semester'     => $semester,
            'label'        => $label,
            'monthNames'   => $monthNames,
            'equipments'   => Equipment::orderBy('name')->get(['id', 'equipment_code', 'name']),
            'totalCount'   => $rows->count(),
            'ongoing'      => $rows->where('status', 'ONGOING')->count(),
            'totalSeconds' => $totalSeconds,
            'avgSeconds'   => $rows->count() ? intdiv($totalSeconds, $rows->count()) : 0,
            'byEquipment'  => $byEquipment,
            'bySeverity'   => $bySeverity,
            'byMonth'      => $byMonth,
        ]);
    }

    /**
     * Menghapus data downtime.
     */
    public function destroy(EquipmentDowntime $downtime)
    {
        abort_unless(
            in_array(auth()->user()?->role, ['SUPERADMIN', 'ADMIN'], true),
            403,
            'Anda tidak berwenang menghapus data downtime.'
        );

        if ($downtime->maintenance_request_id) {
            return back()->with('error', 'Downtime terhubung ke Maintenance Request dan tidak dapat dihapus.');
        }

        $downtime->delete();

        return redirect()
            ->route('downtime.index')
            ->with('success', 'Downtime equipment berhasil dihapus.');
    }
}
