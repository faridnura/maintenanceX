<?php

namespace App\Http\Controllers;

use App\Exceptions\InvalidWorkflowTransition;
use App\Models\MaintenanceCostAudit;
use App\Models\MaintenanceInspection;
use App\Models\MaintenanceRequest;
use App\Models\Sparepart;
use App\Services\AttachmentService;
use App\Services\MaintenanceWorkflow;
use App\Services\NotificationService;
use App\Support\Money;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

/**
 * Inspeksi oleh Teknisi.
 *
 * Teknisi hanya memberi REKOMENDASI dan ESTIMASI biaya. Validasi harga final
 * adalah kewenangan Admin (CostValidationController). Hanya teknisi yang
 * ditugaskan pada laporan tersebut yang dapat membuka/mengubah inspeksinya.
 */
class InspectionController extends Controller
{
    public function __construct(private MaintenanceWorkflow $workflow)
    {
    }

    public function index(Request $request)
    {
        Gate::authorize('inspectAny', MaintenanceRequest::class);

        $query = MaintenanceInspection::with(['maintenanceRequest.equipment'])
            ->where('technician_id', $request->user()->id)
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', strtoupper($request->input('status')));
        }

        return view('inspections.index', [
            'inspections' => $query->paginate(10)->withQueryString(),
        ]);
    }

    public function show(MaintenanceRequest $maintenanceRequest)
    {
        Gate::authorize('inspect', $maintenanceRequest);

        $maintenanceRequest->load([
            'equipment', 'reporter:id,username', 'attachments',
            'inspection.items.sparepart', 'inspection.attachments', 'inspection.audits.user:id,username',
            'statusHistories.user:id,username',
        ]);

        return view('inspections.show', [
            'report'     => $maintenanceRequest,
            'inspection' => $maintenanceRequest->inspection,
            'spareparts' => Sparepart::orderBy('name')->get(['id', 'code', 'name', 'price', 'unit']),
            'damageLevels'    => MaintenanceInspection::DAMAGE_LEVELS,
            'recommendations' => MaintenanceInspection::RECOMMENDATIONS,
        ]);
    }

    /** Teknisi menerima tugas -> inspeksi dimulai. */
    public function accept(Request $request, MaintenanceRequest $maintenanceRequest): RedirectResponse
    {
        Gate::authorize('inspect', $maintenanceRequest);

        try {
            DB::transaction(function () use ($maintenanceRequest, $request) {
                $inspection = MaintenanceInspection::where('maintenance_request_id', $maintenanceRequest->id)
                    ->lockForUpdate()->firstOrFail();

                if ($inspection->status !== 'ASSIGNED') {
                    throw new InvalidWorkflowTransition('Tugas inspeksi ini sudah diterima sebelumnya.');
                }

                $this->workflow->transition(
                    $maintenanceRequest,
                    'INSPECTION_IN_PROGRESS',
                    $request->user(),
                    'inspection_started',
                    null,
                    [],
                    ['PENDING_TECHNICIAN_INSPECTION']
                );

                $inspection->forceFill(['status' => 'IN_PROGRESS', 'accepted_at' => now()])->save();
            });
        } catch (InvalidWorkflowTransition $e) {
            return back()->with('error', $e->getMessage());
        }

        NotificationService::user(
            $maintenanceRequest->reporter,
            'Inspeksi dimulai',
            "{$maintenanceRequest->report_number}: teknisi mulai memeriksa peralatan.",
            'info',
            route('reports.show', $maintenanceRequest)
        );

        return back()->with('success', 'Tugas inspeksi diterima. Silakan isi hasil pemeriksaan.');
    }

    /** Simpan draft. */
    public function save(Request $request, MaintenanceRequest $maintenanceRequest): RedirectResponse
    {
        Gate::authorize('inspect', $maintenanceRequest);

        $data = $this->validated($request, false);

        try {
            DB::transaction(function () use ($maintenanceRequest, $request, $data) {
                $inspection = $this->lockEditable($maintenanceRequest);
                $this->persist($inspection, $maintenanceRequest, $data, $request);

                activity('inspection')
                    ->performedOn($inspection)
                    ->causedBy($request->user())
                    ->event('draft_saved')
                    ->log("Draft inspeksi {$maintenanceRequest->report_number} disimpan");
            });
        } catch (InvalidWorkflowTransition $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Draft inspeksi disimpan.');
    }

    /** Kirim hasil inspeksi ke Admin (atau kirim ulang setelah revisi). */
    public function submit(Request $request, MaintenanceRequest $maintenanceRequest): RedirectResponse
    {
        Gate::authorize('inspect', $maintenanceRequest);

        $data = $this->validated($request, true);

        try {
            $resubmit = DB::transaction(function () use ($maintenanceRequest, $request, $data) {
                $inspection = $this->lockEditable($maintenanceRequest);
                $resubmit   = $inspection->status === 'REVISION_REQUIRED';

                $before = $inspection->costSnapshot();

                $this->persist($inspection, $maintenanceRequest, $data, $request);

                $inspection->forceFill([
                    'status'        => 'SUBMITTED',
                    'submitted_at'  => now(),
                    'return_reason' => null,
                ])->save();

                MaintenanceCostAudit::create([
                    'inspection_id' => $inspection->id,
                    'user_id'       => $request->user()->id,
                    'action'        => 'TECHNICIAN_SUBMIT',
                    'before'        => $resubmit ? $before : null,
                    'after'         => $inspection->fresh()->costSnapshot(),
                    'note'          => $resubmit ? 'Revisi dikirim ulang' : 'Hasil inspeksi dikirim',
                ]);

                $this->workflow->transition(
                    $maintenanceRequest,
                    'PENDING_COST_VALIDATION',
                    $request->user(),
                    $resubmit ? 'inspection_resubmitted' : 'inspection_submitted',
                    null,
                    [],
                    ['INSPECTION_IN_PROGRESS', 'COST_REVISION_REQUIRED']
                );

                return $resubmit;
            });
        } catch (InvalidWorkflowTransition $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        NotificationService::roles(
            ['ADMIN'],
            $resubmit ? 'Revisi estimasi diterima' : 'Hasil inspeksi menunggu validasi biaya',
            "{$maintenanceRequest->report_number}: hasil inspeksi dan estimasi biaya perlu divalidasi.",
            'maintenance',
            route('cost-validation.show', $maintenanceRequest)
        );

        return redirect()
            ->route('inspections.show', $maintenanceRequest)
            ->with('success', 'Hasil inspeksi dikirim ke Admin untuk validasi biaya.');
    }

    /* ------------------------------------------------------------------ */

    private function lockEditable(MaintenanceRequest $mr): MaintenanceInspection
    {
        $freshMr = MaintenanceRequest::lockForUpdate()->findOrFail($mr->id);

        if (! in_array($freshMr->status, ['INSPECTION_IN_PROGRESS', 'COST_REVISION_REQUIRED'], true)) {
            throw new InvalidWorkflowTransition(
                'Inspeksi tidak dapat diubah pada status ' . MaintenanceWorkflow::label($freshMr->status) . '.'
            );
        }

        $inspection = MaintenanceInspection::where('maintenance_request_id', $mr->id)->lockForUpdate()->firstOrFail();

        if (! $inspection->isEditable() || $inspection->status === 'ASSIGNED') {
            throw new InvalidWorkflowTransition('Terima tugas inspeksi terlebih dahulu sebelum mengisi hasil.');
        }

        return $inspection;
    }

    private function validated(Request $request, bool $strict): array
    {
        // Baris sparepart yang kosong sama sekali diabaikan.
        $items = array_values(array_filter(
            (array) $request->input('items', []),
            fn ($row) => is_array($row) && (filled($row['name'] ?? null) || filled($row['sparepart_id'] ?? null))
        ));
        $request->merge(['items' => $items]);

        $req  = $strict ? 'required' : 'nullable';
        $money = ['nullable', 'regex:' . Money::REGEX];

        $data = $request->validate([
            'symptoms'            => [$req, 'string', 'max:5000'],
            'root_cause'          => [$req, 'string', 'max:5000'],
            'damage_level'        => [$req, 'in:' . implode(',', array_keys(MaintenanceInspection::DAMAGE_LEVELS))],
            'damaged_components'  => ['nullable', 'string', 'max:5000'],
            'recommended_action'  => [$req, 'string', 'max:5000'],
            'recommendation_type' => [$req, 'in:' . implode(',', array_keys(MaintenanceInspection::RECOMMENDATIONS))],
            'labor_cost'          => $money,
            'other_cost'          => $money,
            'other_cost_note'     => ['nullable', 'string', 'max:255'],
            'items'               => ['nullable', 'array', 'max:50'],
            'items.*.sparepart_id' => ['nullable', 'integer', 'exists:spareparts,id'],
            'items.*.name'        => ['required_without:items.*.sparepart_id', 'nullable', 'string', 'max:255'],
            'items.*.quantity'    => ['required', 'integer', 'min:1', 'max:100000'],
            'items.*.unit_price'  => $money,
            'photos'              => AttachmentService::RULES,
            'photos.*'            => AttachmentService::FILE_RULES,
        ], [
            'items.*.quantity.required' => 'Jumlah sparepart wajib diisi.',
            'items.*.unit_price.regex'  => 'Harga satuan harus angka dengan maksimal 2 desimal.',
            'labor_cost.regex'          => 'Biaya jasa harus angka dengan maksimal 2 desimal.',
            'other_cost.regex'          => 'Biaya lain harus angka dengan maksimal 2 desimal.',
        ]);

        if (Money::toCents($data['other_cost'] ?? 0) > 0 && blank($data['other_cost_note'] ?? null)) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'other_cost_note' => 'Jelaskan keterangan biaya lain.',
            ]);
        }

        if ($strict
            && ($data['recommendation_type'] ?? null) === 'REPLACE_COMPONENT'
            && empty($data['items'])) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'items' => 'Penggantian komponen memerlukan minimal satu item sparepart.',
            ]);
        }

        return $data;
    }

    /** Simpan isi inspeksi; semua angka dihitung ulang di server. */
    private function persist(MaintenanceInspection $inspection, MaintenanceRequest $mr, array $data, Request $request): void
    {
        $inspection->forceFill([
            'symptoms'            => $data['symptoms'] ?? null,
            'root_cause'          => $data['root_cause'] ?? null,
            'damage_level'        => $data['damage_level'] ?? null,
            'damaged_components'  => $data['damaged_components'] ?? null,
            'recommended_action'  => $data['recommended_action'] ?? null,
            'recommendation_type' => $data['recommendation_type'] ?? null,
            'labor_cost'          => Money::fromCents(Money::toCents($data['labor_cost'] ?? 0)),
            'other_cost'          => Money::fromCents(Money::toCents($data['other_cost'] ?? 0)),
            'other_cost_note'     => $data['other_cost_note'] ?? null,
        ])->save();

        $inspection->items()->delete();

        foreach ($data['items'] ?? [] as $row) {
            $sparepart = ! empty($row['sparepart_id']) ? Sparepart::find($row['sparepart_id']) : null;

            $catalogCents = $sparepart ? Money::toCents($sparepart->price) : 0;
            $priceCents   = filled($row['unit_price'] ?? null)
                ? Money::toCents($row['unit_price'])
                : $catalogCents;

            // Terverifikasi hanya bila cocok dengan harga katalog yang tersedia (> 0).
            $verified = $sparepart !== null && $catalogCents > 0 && $priceCents === $catalogCents;

            $inspection->items()->create([
                'sparepart_id'   => $sparepart?->id,
                'name'           => filled($row['name'] ?? null) ? $row['name'] : $sparepart->name,
                'quantity'       => (int) $row['quantity'],
                'unit_price'     => Money::fromCents($priceCents),
                'subtotal'       => Money::fromCents($priceCents * (int) $row['quantity']),
                'price_verified' => $verified,
            ]);
        }

        $inspection->recalculate();

        AttachmentService::store($request->file('photos'), $mr, $request->user(), 'INSPECTION', $inspection->id);
    }
}
