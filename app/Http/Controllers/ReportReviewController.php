<?php

namespace App\Http\Controllers;

use App\Exceptions\InvalidWorkflowTransition;
use App\Models\EquipmentDowntime;
use App\Models\MaintenanceInspection;
use App\Models\MaintenanceRequest;
use App\Models\User;
use App\Services\MaintenanceWorkflow;
use App\Services\NotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

/**
 * Antrean laporan kerusakan untuk Admin:
 * review kelengkapan -> tugaskan teknisi / minta info / tolak.
 */
class ReportReviewController extends Controller
{
    private const TECHNICIAN_ROLES = ['ENGINEER', 'TECHNICIAN'];

    public function __construct(private MaintenanceWorkflow $workflow)
    {
    }

    public function index(Request $request)
    {
        Gate::authorize('reviewAny', MaintenanceRequest::class);

        $query = MaintenanceRequest::with(['equipment', 'reporter:id,username', 'assignedTechnician:id,username'])
            ->where('source', MaintenanceRequest::SOURCE_OPERATOR)
            ->latest();

        if ($request->filled('search')) {
            $s = trim($request->input('search'));
            $query->where(function ($q) use ($s) {
                $q->where('report_number', 'like', "%{$s}%")
                    ->orWhere('description', 'like', "%{$s}%")
                    ->orWhereHas('equipment', fn ($e) => $e->where('name', 'like', "%{$s}%")
                        ->orWhere('equipment_code', 'like', "%{$s}%"));
            });
        }
        if ($request->filled('status')) {
            $query->where('status', strtoupper($request->input('status')));
        }
        if ($request->filled('priority')) {
            $query->where('priority', strtoupper($request->input('priority')));
        }
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->input('date_from'));
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->input('date_to'));
        }

        $reports = $query->paginate(10)->withQueryString();

        $pendingReview = MaintenanceRequest::where('source', MaintenanceRequest::SOURCE_OPERATOR)
            ->where('status', 'PENDING_ADMIN_REVIEW')->count();

        return view('report-queue.index', [
            'reports'       => $reports,
            'pendingReview' => $pendingReview,
            'statuses'      => MaintenanceWorkflow::LABELS,
        ]);
    }

    public function show(MaintenanceRequest $maintenanceRequest)
    {
        Gate::authorize('review', $maintenanceRequest);

        $maintenanceRequest->load([
            'equipment', 'reporter:id,username,email', 'assignedTechnician:id,username',
            'attachments', 'inspection', 'statusHistories.user:id,username',
            'workOrder:id,maintenance_request_id,wo_number,status',
        ]);

        return view('report-queue.show', [
            'report'      => $maintenanceRequest,
            'technicians' => User::whereIn('role', self::TECHNICIAN_ROLES)->orderBy('username')->get(['id', 'username']),
        ]);
    }

    /** Verifikasi kelengkapan + tugaskan (atau ganti) teknisi inspeksi. */
    public function assign(Request $request, MaintenanceRequest $maintenanceRequest): RedirectResponse
    {
        Gate::authorize('review', $maintenanceRequest);

        $data = $request->validate([
            'technician_id' => ['required', 'integer', 'exists:users,id'],
            'verified'      => ['accepted'],
            'note'          => ['nullable', 'string', 'max:1000'],
        ], [
            'verified.accepted' => 'Konfirmasi verifikasi kelengkapan laporan wajib dicentang.',
        ]);

        $technician = User::whereIn('role', self::TECHNICIAN_ROLES)->find($data['technician_id']);
        if (! $technician) {
            return back()->withInput()->with('error', 'User yang dipilih bukan Teknisi/Engineer.');
        }

        $user = $request->user();

        try {
            $reassign = DB::transaction(function () use ($maintenanceRequest, $technician, $user, $data) {
                $fresh = MaintenanceRequest::lockForUpdate()->findOrFail($maintenanceRequest->id);

                if ($fresh->status === 'PENDING_TECHNICIAN_INSPECTION') {
                    // Ganti teknisi selama inspeksi belum diterima.
                    $inspection = MaintenanceInspection::where('maintenance_request_id', $fresh->id)->lockForUpdate()->first();
                    if ($inspection && $inspection->status !== 'ASSIGNED') {
                        throw new InvalidWorkflowTransition('Inspeksi sudah berjalan, teknisi tidak dapat diganti.');
                    }
                    $fresh->forceFill(['assigned_technician_id' => $technician->id])->saveQuietly();
                    $inspection?->forceFill(['technician_id' => $technician->id])->save();
                    $this->workflow->logEvent($fresh, $user, 'technician_reassigned', "Teknisi: {$technician->username}");

                    return true;
                }

                $this->workflow->transition(
                    $fresh,
                    'PENDING_TECHNICIAN_INSPECTION',
                    $user,
                    'technician_assigned',
                    trim((string) ($data['note'] ?? '')) ?: "Teknisi: {$technician->username}",
                    [
                        'assigned_technician_id' => $technician->id,
                        'admin_reviewed_by'      => $user->id,
                        'admin_reviewed_at'      => now(),
                        'info_request_note'      => null,
                    ],
                    ['PENDING_ADMIN_REVIEW']
                );

                MaintenanceInspection::updateOrCreate(
                    ['maintenance_request_id' => $fresh->id],
                    ['technician_id' => $technician->id, 'status' => 'ASSIGNED']
                );

                $this->startDowntimeIfStopped($fresh, $user);

                return false;
            });
        } catch (InvalidWorkflowTransition $e) {
            return back()->with('error', $e->getMessage());
        }

        $mr = $maintenanceRequest->refresh();

        NotificationService::user(
            $technician,
            'Penugasan inspeksi',
            "{$mr->report_number}: Anda ditugaskan melakukan inspeksi.",
            'maintenance',
            route('inspections.show', $mr)
        );

        if (! $reassign) {
            NotificationService::user(
                $mr->reporter,
                'Laporan sedang diproses',
                "{$mr->report_number} telah diverifikasi dan ditugaskan ke teknisi untuk inspeksi.",
                'info',
                route('reports.show', $mr)
            );
        }

        return back()->with('success', "Inspeksi ditugaskan kepada {$technician->username}.");
    }

    public function requestInfo(Request $request, MaintenanceRequest $maintenanceRequest): RedirectResponse
    {
        Gate::authorize('review', $maintenanceRequest);

        $data = $request->validate(['note' => ['required', 'string', 'min:5', 'max:1000']], [
            'note.required' => 'Jelaskan informasi apa yang perlu dilengkapi.',
        ]);

        try {
            $this->workflow->transition(
                $maintenanceRequest,
                'INFO_REQUIRED',
                $request->user(),
                'review_info_requested',
                trim($data['note']),
                ['info_request_note' => trim($data['note'])],
                ['PENDING_ADMIN_REVIEW']
            );
        } catch (InvalidWorkflowTransition $e) {
            return back()->with('error', $e->getMessage());
        }

        NotificationService::user(
            $maintenanceRequest->reporter,
            'Diperlukan informasi tambahan',
            "{$maintenanceRequest->report_number}: " . trim($data['note']),
            'warning',
            route('reports.show', $maintenanceRequest)
        );

        return back()->with('success', 'Permintaan informasi tambahan dikirim kepada Operator.');
    }

    public function reject(Request $request, MaintenanceRequest $maintenanceRequest): RedirectResponse
    {
        Gate::authorize('review', $maintenanceRequest);

        $data = $request->validate(['note' => ['required', 'string', 'min:5', 'max:1000']], [
            'note.required' => 'Alasan penolakan wajib diisi.',
        ]);

        try {
            $this->workflow->transition(
                $maintenanceRequest,
                'REJECTED',
                $request->user(),
                'review_rejected',
                trim($data['note']),
                ['admin_reviewed_by' => $request->user()->id, 'admin_reviewed_at' => now()],
                ['PENDING_ADMIN_REVIEW']
            );
        } catch (InvalidWorkflowTransition $e) {
            return back()->with('error', $e->getMessage());
        }

        NotificationService::user(
            $maintenanceRequest->reporter,
            'Laporan ditolak Admin',
            "{$maintenanceRequest->report_number} ditolak: " . trim($data['note']),
            'warning',
            route('reports.show', $maintenanceRequest)
        );

        return back()->with('success', 'Laporan ditolak dan Operator diberi tahu.');
    }

    /**
     * Pengajuan ulang setelah ditolak approver: laporan dikembalikan ke teknisi
     * untuk revisi estimasi. Riwayat keputusan sebelumnya tetap tersimpan.
     */
    public function reopen(Request $request, MaintenanceRequest $maintenanceRequest): RedirectResponse
    {
        Gate::authorize('review', $maintenanceRequest);

        $data = $request->validate(['note' => ['required', 'string', 'min:5', 'max:1000']], [
            'note.required' => 'Catatan pengajuan ulang wajib diisi.',
        ]);

        try {
            DB::transaction(function () use ($maintenanceRequest, $request, $data) {
                $inspection = MaintenanceInspection::where('maintenance_request_id', $maintenanceRequest->id)
                    ->lockForUpdate()->first();

                if (! $inspection || $inspection->status !== 'VALIDATED') {
                    throw new InvalidWorkflowTransition(
                        'Hanya laporan yang sudah melalui validasi biaya dan ditolak approver yang dapat diajukan ulang.'
                    );
                }

                $this->workflow->transition(
                    $maintenanceRequest,
                    'COST_REVISION_REQUIRED',
                    $request->user(),
                    'reopened_for_revision',
                    trim($data['note']),
                    [],
                    ['REJECTED']
                );

                $inspection->forceFill([
                    'status'          => 'REVISION_REQUIRED',
                    'return_reason'   => trim($data['note']),
                    'validated_by'    => null,
                    'validated_at'    => null,
                    'validation_note' => null,
                    'revision_no'     => $inspection->revision_no + 1,
                ])->save();
            });
        } catch (InvalidWorkflowTransition $e) {
            return back()->with('error', $e->getMessage());
        }

        if ($maintenanceRequest->assignedTechnician) {
            NotificationService::user(
                $maintenanceRequest->assignedTechnician,
                'Revisi estimasi diminta',
                "{$maintenanceRequest->report_number} diajukan ulang setelah penolakan.",
                'warning',
                route('inspections.show', $maintenanceRequest)
            );
        }

        return back()->with('success', 'Laporan dikembalikan ke teknisi untuk revisi estimasi.');
    }

    /**
     * Mesin berhenti -> catat downtime (modul Downtime yang sudah ada), dikaitkan
     * ke request sehingga otomatis selesai ketika Work Order selesai.
     * Tidak membuat downtime ganda bila sudah ada yang berjalan.
     */
    private function startDowntimeIfStopped(MaintenanceRequest $mr, User $user): void
    {
        if ($mr->equipment_condition !== 'STOPPED') {
            return;
        }

        $ongoing = EquipmentDowntime::where('equipment_id', $mr->equipment_id)
            ->where('status', 'ONGOING')
            ->lockForUpdate()
            ->first();

        if ($ongoing) {
            if ($ongoing->maintenance_request_id === null) {
                $ongoing->forceFill(['maintenance_request_id' => $mr->id])->saveQuietly();
            }

            return;
        }

        EquipmentDowntime::create([
            'equipment_id'           => $mr->equipment_id,
            'maintenance_request_id' => $mr->id,
            'started_at'             => $mr->incident_at ?? now(),
            'reason'                 => "Laporan kerusakan {$mr->report_number}",
            'description'            => 'Dicatat otomatis dari laporan Operator (alat berhenti).',
            'status'                 => 'ONGOING',
            'created_by'             => $user->id,
        ]);
    }
}
