<?php

namespace App\Http\Controllers;

use App\Exceptions\InvalidWorkflowTransition;
use App\Models\Equipment;
use App\Models\MaintenanceRequest;
use App\Services\AttachmentService;
use App\Services\MaintenanceWorkflow;
use App\Services\NotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

/**
 * Laporan kerusakan oleh Operator.
 *
 * Operator hanya dapat membuat laporan dan melihat laporan MILIKNYA SENDIRI.
 * Estimasi biaya dan catatan internal tidak ditampilkan kepada Operator.
 */
class OperatorReportController extends Controller
{
    /** Peristiwa yang catatannya boleh dilihat Operator. */
    public const NOTE_VISIBLE_EVENTS = [
        'submitted', 'review_info_requested', 'info_provided', 'review_rejected',
        'rejected', 'work_order_completed',
    ];

    public function __construct(private MaintenanceWorkflow $workflow)
    {
    }

    public function index(Request $request)
    {
        Gate::authorize('createReport', MaintenanceRequest::class);

        $query = MaintenanceRequest::with('equipment')
            ->where('source', MaintenanceRequest::SOURCE_OPERATOR)
            ->where('engineer_id', $request->user()->id)
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', strtoupper($request->input('status')));
        }

        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('report_number', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhereHas('equipment', fn ($e) => $e->where('name', 'like', "%{$search}%")
                        ->orWhere('equipment_code', 'like', "%{$search}%"));
            });
        }

        $reports = $query->paginate(10)->withQueryString();

        return view('reports.index', compact('reports'));
    }

    public function create()
    {
        Gate::authorize('createReport', MaintenanceRequest::class);

        $equipment = Equipment::where('status', '<>', 'INACTIVE')->orderBy('name')->get();

        return view('reports.create', compact('equipment'));
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('createReport', MaintenanceRequest::class);

        $data = $request->validate([
            'equipment_id'        => ['required', 'integer', 'exists:equipment,id'],
            'incident_at'         => ['required', 'date', 'before_or_equal:now'],
            'description'         => ['required', 'string', 'min:10', 'max:5000'],
            'priority'            => ['required', 'in:LOW,MEDIUM,HIGH,CRITICAL'],
            'equipment_condition' => ['required', 'in:RUNNING,STOPPED'],
            'photos'              => AttachmentService::RULES,
            'photos.*'            => AttachmentService::FILE_RULES,
        ]);

        $equipment = Equipment::findOrFail($data['equipment_id']);

        if ($equipment->status === 'INACTIVE') {
            return back()->withInput()->with('error', 'Peralatan berstatus INACTIVE tidak dapat dilaporkan.');
        }

        $user = $request->user();

        $mr = DB::transaction(function () use ($data, $equipment, $user, $request) {
            $mr = MaintenanceRequest::create([
                'report_number'       => MaintenanceRequest::generateReportNumber(),
                'source'              => MaintenanceRequest::SOURCE_OPERATOR,
                'equipment_id'        => $equipment->id,
                'engineer_id'         => $user->id,     // pelapor
                'incident_at'         => $data['incident_at'],
                'description'         => $data['description'],
                'priority'            => $data['priority'],
                'equipment_condition' => $data['equipment_condition'],
                'status'              => 'PENDING_ADMIN_REVIEW',
            ]);

            AttachmentService::store($request->file('photos'), $mr, $user, 'REPORT');
            $this->workflow->recordCreated($mr, $user, 'Laporan dikirim oleh Operator');

            return $mr;
        });

        NotificationService::roles(
            ['ADMIN'],
            'Laporan kerusakan baru',
            "{$mr->report_number}: {$equipment->name} dilaporkan rusak oleh {$user->username}.",
            'maintenance',
            route('report-queue.show', $mr)
        );

        return redirect()
            ->route('reports.show', $mr)
            ->with('success', "Laporan {$mr->report_number} berhasil dikirim kepada Admin.");
    }

    public function show(MaintenanceRequest $maintenanceRequest)
    {
        Gate::authorize('viewReport', $maintenanceRequest);

        $maintenanceRequest->load([
            'equipment', 'attachments', 'workOrder:id,maintenance_request_id,wo_number,status',
            'statusHistories.user:id,username',
        ]);

        return view('reports.show', [
            'report'         => $maintenanceRequest,
            'noteVisible'    => self::NOTE_VISIBLE_EVENTS,
        ]);
    }

    /** Operator melengkapi informasi yang diminta Admin. */
    public function respond(Request $request, MaintenanceRequest $maintenanceRequest): RedirectResponse
    {
        Gate::authorize('respondInfo', $maintenanceRequest);

        $data = $request->validate([
            'additional_info' => ['required', 'string', 'min:5', 'max:3000'],
            'photos'          => AttachmentService::RULES,
            'photos.*'        => AttachmentService::FILE_RULES,
        ], [
            'additional_info.required' => 'Informasi tambahan wajib diisi.',
        ]);

        $user = $request->user();

        try {
            DB::transaction(function () use ($maintenanceRequest, $data, $user, $request) {
                $fresh = MaintenanceRequest::lockForUpdate()->findOrFail($maintenanceRequest->id);

                $addition = "\n\n[Tambahan dari pelapor " . now()->format('d/m/Y H:i') . "]\n" . trim($data['additional_info']);

                $this->workflow->transition(
                    $fresh,
                    'PENDING_ADMIN_REVIEW',
                    $user,
                    'info_provided',
                    trim($data['additional_info']),
                    ['description' => $fresh->description . $addition, 'info_request_note' => null],
                    ['INFO_REQUIRED']
                );

                AttachmentService::store($request->file('photos'), $fresh, $user, 'REPORT');
            });
        } catch (InvalidWorkflowTransition $e) {
            return back()->with('error', $e->getMessage());
        }

        NotificationService::roles(
            ['ADMIN'],
            'Informasi tambahan diterima',
            "{$maintenanceRequest->report_number}: Operator telah melengkapi informasi.",
            'maintenance',
            route('report-queue.show', $maintenanceRequest)
        );

        return back()->with('success', 'Informasi tambahan terkirim. Laporan kembali ke Admin.');
    }
}
