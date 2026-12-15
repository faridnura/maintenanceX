<?php

namespace App\Http\Controllers;

use App\Exceptions\InvalidWorkflowTransition;
use App\Models\MaintenanceCostAudit;
use App\Models\MaintenanceInspection;
use App\Models\MaintenanceRequest;
use App\Models\Sparepart;
use App\Services\MaintenanceWorkflow;
use App\Services\NotificationService;
use App\Support\Money;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

/**
 * Validasi estimasi biaya oleh Admin.
 *
 * - Admin memeriksa harga terhadap data sparepart, mengoreksi (nilai sebelum &
 *   sesudah disimpan), meminta revisi teknisi, atau memvalidasi lalu meneruskan
 *   ke approval Supervisor.
 * - Setelah divalidasi, inspeksi TERKUNCI. Perubahan material hanya dimungkinkan
 *   lewat pengajuan ulang (reopen) yang mengulang validasi dan approval.
 */
class CostValidationController extends Controller
{
    public function __construct(private MaintenanceWorkflow $workflow)
    {
    }

    public function index(Request $request)
    {
        Gate::authorize('reviewAny', MaintenanceRequest::class);

        $query = MaintenanceRequest::with(['equipment', 'assignedTechnician:id,username', 'inspection'])
            ->where('source', MaintenanceRequest::SOURCE_OPERATOR)
            ->where('status', 'PENDING_COST_VALIDATION')
            ->oldest();

        return view('cost-validation.index', ['reports' => $query->paginate(10)]);
    }

    public function show(MaintenanceRequest $maintenanceRequest)
    {
        Gate::authorize('review', $maintenanceRequest);

        $maintenanceRequest->load([
            'equipment', 'reporter:id,username', 'assignedTechnician:id,username', 'attachments',
            'inspection.items.sparepart', 'inspection.attachments', 'inspection.validator:id,username',
            'inspection.audits.user:id,username', 'statusHistories.user:id,username',
        ]);

        abort_if($maintenanceRequest->inspection === null, 404);

        return view('cost-validation.show', [
            'report'     => $maintenanceRequest,
            'inspection' => $maintenanceRequest->inspection,
            'spareparts' => Sparepart::orderBy('name')->get(['id', 'code', 'name', 'price', 'unit']),
            'canAct'     => Gate::allows('validateCost', $maintenanceRequest)
                && $maintenanceRequest->status === 'PENDING_COST_VALIDATION',
        ]);
    }

    /** Koreksi harga/jumlah/biaya. Nilai sebelum & sesudah disimpan. */
    public function correct(Request $request, MaintenanceRequest $maintenanceRequest): RedirectResponse
    {
        Gate::authorize('validateCost', $maintenanceRequest);

        $money = ['nullable', 'regex:' . Money::REGEX];

        $data = $request->validate([
            'labor_cost'          => $money,
            'other_cost'          => $money,
            'other_cost_note'     => ['nullable', 'string', 'max:255'],
            'items'               => ['nullable', 'array', 'max:50'],
            'items.*.id'          => ['required', 'integer'],
            'items.*.quantity'    => ['required', 'integer', 'min:1', 'max:100000'],
            'items.*.unit_price'  => ['required', 'regex:' . Money::REGEX],
            'note'                => ['required', 'string', 'min:5', 'max:1000'],
        ], [
            'note.required' => 'Alasan koreksi wajib diisi.',
        ]);

        if (Money::toCents($data['other_cost'] ?? 0) > 0 && blank($data['other_cost_note'] ?? null)) {
            return back()->withInput()->with('error', 'Keterangan biaya lain wajib diisi.');
        }

        try {
            DB::transaction(function () use ($maintenanceRequest, $data, $request) {
                $mr = $this->lockPending($maintenanceRequest);
                $inspection = MaintenanceInspection::where('maintenance_request_id', $mr->id)->lockForUpdate()->first();

                if (! $inspection) {
                    throw new InvalidWorkflowTransition('Laporan ini belum memiliki hasil inspeksi.');
                }

                $inspection->load('items');

                $before = $inspection->costSnapshot();

                $inspection->forceFill([
                    'labor_cost'      => Money::fromCents(Money::toCents($data['labor_cost'] ?? 0)),
                    'other_cost'      => Money::fromCents(Money::toCents($data['other_cost'] ?? 0)),
                    'other_cost_note' => $data['other_cost_note'] ?? null,
                ])->save();

                foreach ($data['items'] ?? [] as $row) {
                    $item = $inspection->items->firstWhere('id', (int) $row['id']);
                    if (! $item) {
                        throw new InvalidWorkflowTransition('Item sparepart tidak ditemukan pada inspeksi ini.');
                    }

                    $priceCents   = Money::toCents($row['unit_price']);
                    $catalogCents = $item->sparepart_id ? Money::toCents(optional(Sparepart::find($item->sparepart_id))->price) : 0;

                    $item->forceFill([
                        'quantity'       => (int) $row['quantity'],
                        'unit_price'     => Money::fromCents($priceCents),
                        'price_verified' => $item->sparepart_id !== null && $catalogCents > 0 && $priceCents === $catalogCents,
                    ])->save();
                }

                $inspection->recalculate();

                MaintenanceCostAudit::create([
                    'inspection_id' => $inspection->id,
                    'user_id'       => $request->user()->id,
                    'action'        => 'ADMIN_CORRECTION',
                    'before'        => $before,
                    'after'         => $inspection->fresh()->costSnapshot(),
                    'note'          => trim($data['note']),
                ]);

                $this->workflow->logEvent($mr, $request->user(), 'cost_corrected', trim($data['note']));
            });
        } catch (InvalidWorkflowTransition $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Koreksi estimasi disimpan. Nilai sebelum dan sesudah tercatat di riwayat.');
    }

    /** Minta teknisi merevisi estimasi. */
    public function requestRevision(Request $request, MaintenanceRequest $maintenanceRequest): RedirectResponse
    {
        Gate::authorize('validateCost', $maintenanceRequest);

        $data = $request->validate(['note' => ['required', 'string', 'min:5', 'max:1000']], [
            'note.required' => 'Alasan revisi wajib diisi.',
        ]);

        try {
            DB::transaction(function () use ($maintenanceRequest, $request, $data) {
                $inspection = MaintenanceInspection::where('maintenance_request_id', $maintenanceRequest->id)
                    ->lockForUpdate()->first();

                if (! $inspection) {
                    throw new InvalidWorkflowTransition('Laporan ini belum memiliki hasil inspeksi.');
                }

                $this->workflow->transition(
                    $maintenanceRequest,
                    'COST_REVISION_REQUIRED',
                    $request->user(),
                    'cost_revision_requested',
                    trim($data['note']),
                    [],
                    ['PENDING_COST_VALIDATION']
                );

                $before = $inspection->costSnapshot();

                $inspection->forceFill([
                    'status'        => 'REVISION_REQUIRED',
                    'return_reason' => trim($data['note']),
                    'revision_no'   => $inspection->revision_no + 1,
                ])->save();

                MaintenanceCostAudit::create([
                    'inspection_id' => $inspection->id,
                    'user_id'       => $request->user()->id,
                    'action'        => 'REVISION_REQUESTED',
                    'before'        => $before,
                    'after'         => null,
                    'note'          => trim($data['note']),
                ]);
            });
        } catch (InvalidWorkflowTransition $e) {
            return back()->with('error', $e->getMessage());
        }

        NotificationService::user(
            $maintenanceRequest->assignedTechnician,
            'Revisi estimasi diminta',
            "{$maintenanceRequest->report_number}: " . trim($data['note']),
            'warning',
            route('inspections.show', $maintenanceRequest)
        );

        return back()->with('success', 'Permintaan revisi dikirim kepada teknisi.');
    }

    /** Validasi biaya -> teruskan ke approval Supervisor. */
    public function validateCost(Request $request, MaintenanceRequest $maintenanceRequest): RedirectResponse
    {
        Gate::authorize('validateCost', $maintenanceRequest);

        $data = $request->validate([
            'note'      => ['nullable', 'string', 'max:1000'],
            'confirmed' => ['accepted'],
        ], [
            'confirmed.accepted' => 'Konfirmasi pemeriksaan harga & kuantitas wajib dicentang.',
        ]);

        $autoApproved = false;

        try {
            DB::transaction(function () use ($maintenanceRequest, $request, $data, &$autoApproved) {
                $inspection = MaintenanceInspection::where('maintenance_request_id', $maintenanceRequest->id)
                    ->lockForUpdate()->first();

                if (! $inspection) {
                    throw new InvalidWorkflowTransition('Laporan ini belum memiliki hasil inspeksi.');
                }

                $inspection->load('items');

                if ($inspection->status !== 'SUBMITTED') {
                    throw new InvalidWorkflowTransition('Hasil inspeksi belum dikirim teknisi.');
                }

                // Harga yang belum cocok dengan data sparepart harus dijelaskan Admin.
                if ($inspection->hasUnverifiedPrices() && mb_strlen(trim((string) ($data['note'] ?? ''))) < 5) {
                    throw new InvalidWorkflowTransition(
                        'Terdapat harga yang belum terverifikasi. Isi catatan validasi (min. 5 karakter) yang menjelaskan dasar harga.'
                    );
                }

                $this->workflow->transition(
                    $maintenanceRequest,
                    'PENDING_SUPERVISOR',
                    $request->user(),
                    'cost_validated',
                    $data['note'] ?? null,
                    [],
                    ['PENDING_COST_VALIDATION']
                );

                $inspection->forceFill([
                    'status'          => 'VALIDATED',
                    'validated_by'    => $request->user()->id,
                    'validated_at'    => now(),
                    'validation_note' => $data['note'] ?? null,
                ])->save();

                MaintenanceCostAudit::create([
                    'inspection_id' => $inspection->id,
                    'user_id'       => $request->user()->id,
                    'action'        => 'ADMIN_VALIDATE',
                    'before'        => null,
                    'after'         => $inspection->costSnapshot(),
                    'note'          => $data['note'] ?? null,
                ]);

                // Jalur cepat (Pengaturan Alur): kerusakan Ringan dengan estimasi di bawah batas
                // disetujui otomatis. Seluruh langkah tetap tercatat di riwayat status.
                if (\App\Services\ApprovalRoute::levelFor($maintenanceRequest) === \App\Services\ApprovalRoute::FAST) {
                    $this->workflow->transition(
                        $maintenanceRequest,
                        'APPROVED',
                        $request->user(),
                        'auto_approved_fast_track',
                        'Jalur cepat: kerusakan ringan dengan estimasi di bawah batas biaya.',
                        [],
                        ['PENDING_SUPERVISOR']
                    );

                    \App\Models\ApprovalHistory::create([
                        'maintenance_id' => $maintenanceRequest->id,
                        'user_id'        => $request->user()->id,
                        'role'           => 'SYSTEM',
                        'action'         => 'APPROVE',
                        'note'           => 'Disetujui otomatis (jalur cepat)',
                        'created_at'     => now(),
                    ]);

                    $autoApproved = true;
                }
            });
        } catch (InvalidWorkflowTransition $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        if ($autoApproved) {
            NotificationService::roles(
                ['SUPERVISOR', 'MANAGER', 'ADMIN'],
                'Disetujui otomatis (jalur cepat)',
                "{$maintenanceRequest->report_number}: kerusakan ringan di bawah batas biaya. Work Order dapat dibuat.",
                'info',
                route('maintenance.show', $maintenanceRequest)
            );
        } else {
            NotificationService::roles(
                ['SUPERVISOR'],
                'Menunggu persetujuan Supervisor',
                "{$maintenanceRequest->report_number}: estimasi biaya telah divalidasi Admin.",
                'approval',
                route('maintenance.show', $maintenanceRequest)
            );
        }

        NotificationService::user(
            $maintenanceRequest->reporter,
            'Laporan diteruskan ke approval',
            "{$maintenanceRequest->report_number} telah diperiksa dan diajukan untuk persetujuan.",
            'info',
            route('reports.show', $maintenanceRequest)
        );

        return redirect()
            ->route('cost-validation.show', $maintenanceRequest)
            ->with('success', $autoApproved
                ? 'Estimasi biaya divalidasi. Laporan disetujui otomatis (jalur cepat), Work Order dapat dibuat.'
                : 'Estimasi biaya divalidasi dan diteruskan ke Supervisor.');
    }

    private function lockPending(MaintenanceRequest $mr): MaintenanceRequest
    {
        $fresh = MaintenanceRequest::lockForUpdate()->findOrFail($mr->id);

        if ($fresh->status !== 'PENDING_COST_VALIDATION') {
            throw new InvalidWorkflowTransition('Estimasi hanya dapat dikoreksi saat menunggu validasi biaya.');
        }

        return $fresh;
    }
}
