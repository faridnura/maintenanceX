<?php

namespace Tests\Feature;

use App\Exceptions\InvalidWorkflowTransition;
use App\Models\Equipment;
use App\Models\EquipmentDowntime;
use App\Models\MaintenanceCostAudit;
use App\Models\MaintenanceRequest;
use App\Models\Sparepart;
use App\Models\User;
use App\Models\WorkOrder;
use App\Services\MaintenanceWorkflow;
use App\Support\Money;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Alur: Operator -> Admin -> Teknisi -> Admin (biaya) -> Supervisor -> Manager -> Work Order.
 * Memakai database SQLite in-memory (lihat phpunit.xml); data development tidak tersentuh.
 */
class OperatorReportWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private int $seq = 0;
    private Equipment $equipment;
    private Sparepart $sparepart;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');

        $this->equipment = Equipment::create([
            'equipment_code' => 'EQ-T1', 'name' => 'Pompa Uji', 'location' => 'Lab', 'status' => 'ACTIVE',
        ]);
        $this->sparepart = Sparepart::create([
            'code' => 'SP-T1', 'name' => 'Bearing 6204', 'stock' => 10, 'min_stock' => 1, 'unit' => 'pcs', 'price' => '250000.00',
        ]);
    }

    /* ---------------------------- helpers ---------------------------- */

    private function user(string $role, array $perms): User
    {
        $this->seq++;

        return User::create([
            'username' => strtolower($role) . $this->seq,
            'email'    => strtolower($role) . $this->seq . '@example.test',
            'password' => bcrypt('secret'),
            'role'     => $role,
            'permissions' => $perms,
        ]);
    }

    private function operator(): User { return $this->user('OPERATOR', ['dashboard', 'reports']); }
    private function admin(): User { return $this->user('ADMIN', ['dashboard', 'maintenance']); }
    private function tech(): User { return $this->user('ENGINEER', ['dashboard', 'maintenance']); }
    private function supervisor(): User { return $this->user('SUPERVISOR', ['dashboard', 'maintenance']); }
    private function manager(): User { return $this->user('MANAGER', ['dashboard', 'maintenance']); }

    private function report(User $operator, string $condition = 'RUNNING'): MaintenanceRequest
    {
        $this->actingAs($operator)->post(route('reports.store'), [
            'equipment_id'        => $this->equipment->id,
            'incident_at'         => now()->subHour()->format('Y-m-d H:i'),
            'description'         => 'Pompa bergetar dan mengeluarkan bunyi kasar.',
            'priority'            => 'HIGH',
            'equipment_condition' => $condition,
        ])->assertSessionHasNoErrors();

        return MaintenanceRequest::latest('id')->firstOrFail();
    }

    private function assign(User $admin, MaintenanceRequest $mr, User $tech): void
    {
        $this->actingAs($admin)->post(route('report-queue.assign', $mr), [
            'technician_id' => $tech->id, 'verified' => '1',
        ])->assertSessionHasNoErrors();
    }

    private function inspectionPayload(array $override = []): array
    {
        return array_merge([
            'symptoms'            => 'Bearing aus',
            'root_cause'          => 'Pelumasan kurang',
            'damage_level'        => 'MODERATE',
            'recommended_action'  => 'Ganti bearing',
            'recommendation_type' => 'REPLACE_COMPONENT',
            'labor_cost'          => '150000.50',
            'other_cost'          => '0',
            'items'               => [['sparepart_id' => $this->sparepart->id, 'quantity' => 2, 'unit_price' => '250000']],
        ], $override);
    }

    private function toPendingCostValidation(MaintenanceRequest $mr, User $admin, User $tech): void
    {
        $this->assign($admin, $mr, $tech);
        $this->actingAs($tech)->post(route('inspections.accept', $mr))->assertSessionHasNoErrors();
        $this->actingAs($tech)->post(route('inspections.submit', $mr), $this->inspectionPayload())
            ->assertSessionHasNoErrors();
    }

    private function toPendingSupervisor(MaintenanceRequest $mr, User $admin, User $tech): void
    {
        $this->toPendingCostValidation($mr, $admin, $tech);
        $this->actingAs($admin)->post(route('cost-validation.validate', $mr), ['confirmed' => '1'])
            ->assertSessionHasNoErrors();
    }

    private function toApproved(MaintenanceRequest $mr, User $admin, User $tech): void
    {
        $this->toPendingSupervisor($mr, $admin, $tech);
        $this->actingAs($this->supervisor())->post(route('maintenance.approve', $mr));
        $this->actingAs($this->manager())->post(route('maintenance.approve', $mr));
    }

    /* ------------------------------ tests ----------------------------- */

    public function test_01_operator_creates_report_and_admin_is_notified(): void
    {
        $admin = $this->admin();
        $op    = $this->operator();

        $mr = $this->report($op);

        $this->assertSame('PENDING_ADMIN_REVIEW', $mr->status);
        $this->assertSame('OPERATOR_REPORT', $mr->source);
        $this->assertMatchesRegularExpression('/^LK-\d{8}-0001$/', $mr->report_number);
        $this->assertSame($op->id, (int) $mr->engineer_id);
        $this->assertSame(1, $admin->notifications()->count());
        $this->assertDatabaseHas('maintenance_status_histories', ['maintenance_request_id' => $mr->id, 'event' => 'submitted']);
        $this->assertDatabaseHas('activity_log', ['log_name' => 'maintenance_request', 'event' => 'submitted']);
    }

    public function test_01b_report_requires_valid_input_and_photo_is_private(): void
    {
        $op = $this->operator();

        $this->actingAs($op)->post(route('reports.store'), ['description' => 'x'])
            ->assertSessionHasErrors(['equipment_id', 'incident_at', 'description', 'priority', 'equipment_condition']);

        $this->actingAs($op)->post(route('reports.store'), [
            'equipment_id' => $this->equipment->id, 'incident_at' => now()->subHour()->format('Y-m-d H:i'),
            'description' => 'Ada kebocoran oli di sambungan.', 'priority' => 'LOW', 'equipment_condition' => 'RUNNING',
            'photos' => [UploadedFile::fake()->image('bukti.jpg')],
        ])->assertSessionHasNoErrors();

        $mr  = MaintenanceRequest::latest('id')->first();
        $att = $mr->attachments()->first();
        $this->assertNotNull($att);

        $this->actingAs($op)->get(route('attachments.show', $att))->assertOk();
        $this->actingAs($this->operator())->get(route('attachments.show', $att))->assertForbidden();
    }

    public function test_02_operator_cannot_access_admin_technician_or_approval_functions(): void
    {
        $op = $this->operator();
        $mr = $this->report($op);

        $this->actingAs($op);
        $this->get(route('report-queue.index'))->assertForbidden();
        $this->get(route('cost-validation.index'))->assertForbidden();
        $this->get(route('inspections.index'))->assertForbidden();
        $this->get(route('maintenance.index'))->assertForbidden();
        $this->get(route('users.index'))->assertForbidden();
        $this->post(route('maintenance.approve', $mr))->assertForbidden();
        $this->post(route('report-queue.assign', $mr), ['technician_id' => 1, 'verified' => '1'])->assertForbidden();

        $this->assertSame('PENDING_ADMIN_REVIEW', $mr->fresh()->status);
    }

    public function test_02b_operator_sees_only_own_reports(): void
    {
        $a = $this->operator();
        $b = $this->operator();
        $mr = $this->report($a);

        $this->actingAs($b)->get(route('reports.show', $mr))->assertForbidden();
        $this->actingAs($a)->get(route('reports.show', $mr))->assertOk();
        $this->actingAs($b)->get(route('reports.index'))->assertDontSee($mr->report_number);
    }

    public function test_03_admin_assigns_technician_and_downtime_is_recorded_for_stopped_equipment(): void
    {
        $admin = $this->admin();
        $tech  = $this->tech();
        $mr    = $this->report($this->operator(), 'STOPPED');

        $this->actingAs($admin)->post(route('report-queue.assign', $mr), ['technician_id' => $tech->id])
            ->assertSessionHasErrors('verified');

        $this->assign($admin, $mr, $tech);

        $mr->refresh();
        $this->assertSame('PENDING_TECHNICIAN_INSPECTION', $mr->status);
        $this->assertSame($tech->id, (int) $mr->assigned_technician_id);
        $this->assertDatabaseHas('maintenance_inspections', ['maintenance_request_id' => $mr->id, 'technician_id' => $tech->id, 'status' => 'ASSIGNED']);
        $this->assertSame(1, $tech->notifications()->count());
        $this->assertSame(1, EquipmentDowntime::where('maintenance_request_id', $mr->id)->where('status', 'ONGOING')->count());
    }

    public function test_03b_admin_can_request_more_info_and_operator_responds(): void
    {
        $admin = $this->admin();
        $op    = $this->operator();
        $mr    = $this->report($op);

        $this->actingAs($admin)->post(route('report-queue.request-info', $mr), ['note' => ''])->assertSessionHasErrors('note');
        $this->actingAs($admin)->post(route('report-queue.request-info', $mr), ['note' => 'Sebutkan nomor seri pompa.']);
        $this->assertSame('INFO_REQUIRED', $mr->fresh()->status);
        $this->assertSame(1, $op->notifications()->count());

        $this->actingAs($op)->post(route('reports.respond', $mr), ['additional_info' => 'Nomor seri SN-123'])
            ->assertSessionHasNoErrors();

        $mr->refresh();
        $this->assertSame('PENDING_ADMIN_REVIEW', $mr->status);
        $this->assertStringContainsString('SN-123', $mr->description);
    }

    public function test_04_assigned_technician_fills_and_submits_inspection_with_server_side_totals(): void
    {
        $admin = $this->admin();
        $tech  = $this->tech();
        $mr    = $this->report($this->operator());

        $this->toPendingCostValidation($mr, $admin, $tech);

        $mr->refresh();
        $in = $mr->inspection;

        $this->assertSame('PENDING_COST_VALIDATION', $mr->status);
        $this->assertSame('SUBMITTED', $in->status);
        $this->assertSame('500000.00', $in->parts_total);
        $this->assertSame('650000.50', $in->total_estimate);
        $this->assertTrue((bool) $in->items->first()->price_verified);
        $this->assertGreaterThanOrEqual(1, $admin->notifications()->where('data', 'like', '%validasi%')->count());
}

    public function test_05_unassigned_technician_cannot_modify_inspection(): void
    {
        $admin = $this->admin();
        $tech  = $this->tech();
        $other = $this->tech();
        $mr    = $this->report($this->operator());
        $this->assign($admin, $mr, $tech);

        $this->actingAs($other);
        $this->get(route('inspections.show', $mr))->assertForbidden();
        $this->post(route('inspections.accept', $mr))->assertForbidden();
        $this->put(route('inspections.save', $mr), $this->inspectionPayload())->assertForbidden();
        $this->post(route('inspections.submit', $mr), $this->inspectionPayload())->assertForbidden();

        $this->assertSame('ASSIGNED', $mr->fresh()->inspection->status);
    }

    public function test_06_submitted_inspection_enters_cost_validation_queue(): void
    {
        $admin = $this->admin();
        $mr    = $this->report($this->operator());
        $this->toPendingCostValidation($mr, $admin, $this->tech());

        $this->actingAs($admin)->get(route('cost-validation.index'))->assertOk()->assertSee($mr->report_number);
        $this->actingAs($admin)->get(route('cost-validation.show', $mr))->assertOk()->assertSee('650.000,50');
    }

    public function test_07_admin_corrects_with_audit_trail_requests_revision_and_technician_resubmits(): void
    {
        $admin = $this->admin();
        $tech  = $this->tech();
        $mr    = $this->report($this->operator());
        $this->toPendingCostValidation($mr, $admin, $tech);

        $item = $mr->fresh()->inspection->items->first();

        $this->actingAs($admin)->put(route('cost-validation.correct', $mr), [
            'labor_cost' => '100000', 'other_cost' => '0',
            'items' => [['id' => $item->id, 'quantity' => 1, 'unit_price' => '240000']],
            'note' => 'Harga mengikuti kontrak vendor',
        ])->assertSessionHasNoErrors();

        $audit = MaintenanceCostAudit::where('action', 'ADMIN_CORRECTION')->firstOrFail();
        $this->assertSame('650000.50', $audit->before['total_estimate']);
        $this->assertSame('340000.00', $audit->after['total_estimate']);
        $this->assertFalse((bool) $mr->fresh()->inspection->items->first()->price_verified);

        $this->actingAs($admin)->post(route('cost-validation.revision', $mr), ['note' => ''])->assertSessionHasErrors('note');
        $this->actingAs($admin)->post(route('cost-validation.revision', $mr), ['note' => 'Tambahkan biaya seal'])
            ->assertSessionHasNoErrors();
        $this->assertSame('COST_REVISION_REQUIRED', $mr->fresh()->status);
        $this->assertSame(1, $tech->notifications()->where('data', 'like', '%Revisi%')->count());

        $this->actingAs($tech)->post(route('inspections.submit', $mr), $this->inspectionPayload(['other_cost' => '50000', 'other_cost_note' => 'Seal']))
            ->assertSessionHasNoErrors();

        $mr->refresh();
        $this->assertSame('PENDING_COST_VALIDATION', $mr->status);
        $this->assertSame('700000.50', $mr->inspection->total_estimate);
        $this->assertSame(1, $mr->inspection->revision_no);
    }

    public function test_08_approval_is_blocked_before_cost_validation(): void
    {
        $admin = $this->admin();
        $mr    = $this->report($this->operator());
        $this->toPendingCostValidation($mr, $admin, $this->tech());

        $sup = $this->supervisor();
        $this->actingAs($sup)->post(route('maintenance.approve', $mr))->assertForbidden();
        $this->assertSame('PENDING_COST_VALIDATION', $mr->fresh()->status);

        // Status dipaksa ke PENDING_SUPERVISOR tanpa validasi: backend tetap menolak.
        $mr->forceFill(['status' => 'PENDING_SUPERVISOR'])->saveQuietly();
        $this->actingAs($sup)->post(route('maintenance.approve', $mr))->assertSessionHas('error');
        $this->assertSame('PENDING_SUPERVISOR', $mr->fresh()->status);
        $this->assertSame(0, $mr->approvals()->count());
    }

    public function test_08b_admin_cannot_validate_own_inspection_or_own_report(): void
    {
        $admin = $this->admin();
        $mr    = $this->report($this->operator());
        // Pemisahan tugas: admin yang kebetulan tercatat sebagai teknisi inspeksi tidak boleh memvalidasi.
        $mr->forceFill(['assigned_technician_id' => $admin->id])->saveQuietly();
        $mr->refresh();
$this->assertFalse(Gate::forUser($admin)->allows('validateCost', $mr));
        $this->assertTrue(Gate::forUser($this->admin())->allows('validateCost', $mr));
    }

    public function test_09_unvalidated_price_requires_validation_note(): void
    {
        $admin = $this->admin();
        $tech  = $this->tech();
        $mr    = $this->report($this->operator());
        $this->assign($admin, $mr, $tech);
        $this->actingAs($tech)->post(route('inspections.accept', $mr));
        $this->actingAs($tech)->post(route('inspections.submit', $mr), $this->inspectionPayload([
            'items' => [['sparepart_id' => '', 'name' => 'Seal custom', 'quantity' => 1, 'unit_price' => '75000']],
        ]))->assertSessionHasNoErrors();

        $this->actingAs($admin)->post(route('cost-validation.validate', $mr), ['confirmed' => '1'])->assertSessionHas('error');
        $this->assertSame('PENDING_COST_VALIDATION', $mr->fresh()->status);

        $this->actingAs($admin)->post(route('cost-validation.validate', $mr), ['confirmed' => '1', 'note' => 'Harga dari penawaran vendor'])
            ->assertSessionHasNoErrors();
        $this->assertSame('PENDING_SUPERVISOR', $mr->fresh()->status);
    }

    public function test_10_rejection_requires_reason_and_does_not_create_work_order(): void
    {
        $admin = $this->admin();
        $op    = $this->operator();
        $mr    = $this->report($op);
        $this->toPendingSupervisor($mr, $admin, $this->tech());

        $sup = $this->supervisor();
        $this->actingAs($sup)->post(route('maintenance.reject', $mr), ['note' => ''])->assertSessionHasErrors('note');
        $this->actingAs($sup)->post(route('maintenance.reject', $mr), ['note' => 'Anggaran belum tersedia']);

        $mr->refresh();
        $this->assertSame('REJECTED', $mr->status);
        $this->assertDatabaseHas('approval_history', ['maintenance_id' => $mr->id, 'action' => 'REJECT', 'note' => 'Anggaran belum tersedia']);
        $this->assertSame(1, $op->notifications()->where('data', 'like', '%ditolak%')->count());

        $this->actingAs($admin)->post(route('work-orders.store'), [
            'maintenance_request_id' => $mr->id, 'maintenance_type' => 'CORRECTIVE', 'priority' => 'HIGH',
        ])->assertSessionHas('warning');
        $this->assertSame(0, WorkOrder::count());
    }

    public function test_10b_rejected_request_can_be_reopened_and_history_is_kept(): void
    {
        $admin = $this->admin();
        $mr    = $this->report($this->operator());
        $this->toPendingSupervisor($mr, $admin, $this->tech());
        $this->actingAs($this->supervisor())->post(route('maintenance.reject', $mr), ['note' => 'Terlalu mahal']);

        $this->actingAs($admin)->post(route('report-queue.reopen', $mr), ['note' => 'Cari alternatif komponen'])
            ->assertSessionHasNoErrors();

        $mr->refresh();
        $this->assertSame('COST_REVISION_REQUIRED', $mr->status);
        $this->assertSame('REVISION_REQUIRED', $mr->inspection->status);
        $this->assertNull($mr->inspection->validated_by);
        $this->assertSame(1, $mr->approvals()->count());
    }

    public function test_11_full_approval_allows_work_order_and_prevents_duplicates(): void
    {
        $admin = $this->admin();
        $tech  = $this->tech();
        $mr    = $this->report($this->operator());
        $this->toApproved($mr, $admin, $tech);

        $mr->refresh();
        $this->assertSame('APPROVED', $mr->status);

        $payload = ['maintenance_request_id' => $mr->id, 'maintenance_type' => 'CORRECTIVE', 'priority' => 'HIGH', 'technician_id' => $tech->id];
        $this->actingAs($admin)->post(route('work-orders.store'), $payload)->assertSessionHasNoErrors();
        $this->actingAs($admin)->post(route('work-orders.store'), $payload);

        $this->assertSame(1, WorkOrder::where('maintenance_request_id', $mr->id)->count());

        $wo = WorkOrder::firstOrFail();
        $this->assertMatchesRegularExpression('/^WO-\d{8}-0001$/', $wo->wo_number);
        $this->assertSame($mr->inspection->id, (int) $wo->inspection_id);
        $this->assertSame('650000.50', $wo->approved_estimate);
        $this->assertNull($wo->actual_total_cost);
        $this->assertSame('ASSIGNED', $wo->status);
    }

    public function test_12_estimate_and_actual_cost_are_recorded_separately(): void
    {
        $admin = $this->admin();
        $tech  = $this->tech();
        $op    = $this->operator();
        $mr    = $this->report($op);
        $this->toApproved($mr, $admin, $tech);

        $this->actingAs($admin)->post(route('work-orders.store'), [
            'maintenance_request_id' => $mr->id, 'maintenance_type' => 'CORRECTIVE', 'priority' => 'HIGH', 'technician_id' => $tech->id,
        ]);
        $wo = WorkOrder::firstOrFail();

        $this->actingAs($tech)->post(route('work-orders.start', $wo));
        $this->assertSame('IN_PROGRESS', $mr->fresh()->status);
        $this->assertSame('MAINTENANCE', $this->equipment->fresh()->status);

        $this->actingAs($tech)->post(route('work-orders.complete', $wo), [
            'completion_notes' => 'Bearing diganti, getaran normal.', 'actual_labor_cost' => '175000', 'actual_other_cost' => '10000.25',
            'test_result' => 'Uji jalan 30 menit normal',
        ])->assertSessionHasNoErrors();

        $wo->refresh();
        $this->assertSame('650000.50', $wo->approved_estimate);          // tidak berubah
        $this->assertSame('185000.25', Money::fromCents(Money::toCents($wo->actual_labor_cost) + Money::toCents($wo->actual_other_cost)));
        $this->assertSame('185000.25', $wo->actual_total_cost);          // tanpa pemakaian sparepart tercatat
        $this->assertSame('COMPLETED', $mr->fresh()->status);
        $this->assertSame('ACTIVE', $this->equipment->fresh()->status);
        $this->assertSame(1, $op->notifications()->where('data', 'like', '%selesai%')->count());
    }

    public function test_13_invalid_status_transitions_are_rejected_by_backend(): void
    {
        $mr = $this->report($this->operator());
        $wf = app(MaintenanceWorkflow::class);

        foreach (['APPROVED', 'COMPLETED', 'PENDING_SUPERVISOR', 'PENDING_COST_VALIDATION'] as $to) {
            try {
                $wf->transition($mr, $to, null, 'hack');
                $this->fail("Transisi ke {$to} seharusnya ditolak");
            } catch (InvalidWorkflowTransition $e) {
                $this->assertSame('PENDING_ADMIN_REVIEW', $mr->fresh()->status);
            }
        }

        // Aksi di luar tahap yang benar ditolak di level HTTP.
        $admin = $this->admin();
        $this->actingAs($admin)->post(route('cost-validation.validate', $mr), ['confirmed' => '1'])->assertSessionHas('error');
        $this->actingAs($admin)->post(route('report-queue.reopen', $mr), ['note' => 'paksa'])->assertSessionHas('error');
        $this->assertSame('PENDING_ADMIN_REVIEW', $mr->fresh()->status);
    }

    public function test_14_work_order_cannot_be_created_from_unapproved_report(): void
    {
        $admin = $this->admin();
        $mr    = $this->report($this->operator());
        $this->toPendingSupervisor($mr, $admin, $this->tech());

        $this->actingAs($admin)->post(route('work-orders.store'), [
            'maintenance_request_id' => $mr->id, 'maintenance_type' => 'CORRECTIVE', 'priority' => 'HIGH',
        ])->assertSessionHas('warning');
        $this->assertSame(0, WorkOrder::count());
    }

    public function test_15_activity_log_and_notifications_cover_key_events(): void
    {
        $admin = $this->admin();
        $tech  = $this->tech();
        $op    = $this->operator();
        $mr    = $this->report($op);
        $this->toApproved($mr, $admin, $tech);

        foreach (['submitted', 'technician_assigned', 'inspection_started', 'inspection_submitted', 'cost_validated', 'approved_supervisor', 'approved'] as $event) {
            $this->assertDatabaseHas('maintenance_status_histories', ['maintenance_request_id' => $mr->id, 'event' => $event]);
        }
        $this->assertDatabaseHas('activity_log', ['log_name' => 'maintenance_request', 'event' => 'cost_validated']);
        $this->assertGreaterThanOrEqual(3, $op->notifications()->count());
        $this->assertGreaterThanOrEqual(1, $tech->notifications()->count());
        $logged = \Spatie\Activitylog\Models\Activity::all()->map(fn ($a) => json_encode($a->properties))->implode('');
        $this->assertStringNotContainsString('password', $logged);
    }

    public function test_16_legacy_direct_request_flow_still_works_and_can_be_disabled(): void
    {
        $eng = $this->tech();
        $this->actingAs($eng)->post(route('maintenance.store'), [
            'equipment_id' => $this->equipment->id, 'priority' => 'LOW', 'description' => 'Permintaan lama tanpa laporan operator',
        ])->assertSessionHasNoErrors();

        $legacy = MaintenanceRequest::latest('id')->first();
        $this->assertSame('LEGACY', $legacy->source);
        $this->assertSame('PENDING_SUPERVISOR', $legacy->status);

        $this->actingAs($this->supervisor())->post(route('maintenance.approve', $legacy));
        $this->actingAs($this->manager())->post(route('maintenance.approve', $legacy));
        $this->assertSame('APPROVED', $legacy->fresh()->status);

        config(['maintenance.allow_direct_request' => false]);
        $this->actingAs($eng)->post(route('maintenance.store'), [
            'equipment_id' => $this->equipment->id, 'priority' => 'LOW', 'description' => 'Permintaan lama kedua',
        ])->assertForbidden();
    }

    public function test_17_public_registration_cannot_escalate_privileges(): void
    {
        $this->post(route('register.store'), [
            'username' => 'hacker', 'email' => 'h@example.test', 'password' => 'secret1', 'password_confirmation' => 'secret1',
            'role' => 'SUPERADMIN', 'permissions' => ['users', 'maintenance'],
        ]);

        $u = User::where('username', 'hacker')->firstOrFail();
        $this->assertSame('OPERATOR', $u->role);
        $this->assertSame(['dashboard', 'reports'], $u->permissions);
    }

    public function test_18_operator_dashboard_and_money_helper(): void
    {
        $op = $this->operator();
        $this->report($op);

        $this->actingAs($op)->get(route('dashboard'))->assertOk()->assertSee('Laporan Kerusakan Peralatan');

        $this->assertSame(100050, Money::toCents('1000.5'));
        $this->assertSame('0.30', Money::fromCents(Money::toCents('0.1') + Money::toCents('0.2')));
        $this->assertSame('250000.00', Money::multiply(1, '250000'));
        $this->assertSame('0.00', Money::fromCents(Money::toCents(null)));
    }

    public function test_19_work_order_completion_is_atomic_when_a_side_effect_fails(): void
    {
        $admin = $this->admin();
        $tech  = $this->tech();
        $mr    = $this->report($this->operator(), 'STOPPED');
        $this->toApproved($mr, $admin, $tech);

        $this->actingAs($admin)->post(route('work-orders.store'), [
            'maintenance_request_id' => $mr->id, 'maintenance_type' => 'CORRECTIVE', 'priority' => 'HIGH', 'technician_id' => $tech->id,
        ]);
        $wo = WorkOrder::firstOrFail();
        $this->actingAs($tech)->post(route('work-orders.start', $wo));

        $ongoing = fn () => EquipmentDowntime::where('maintenance_request_id', $mr->id)->where('status', 'ONGOING')->count();
        $this->assertSame(1, $ongoing());

        // Simulasikan kegagalan pada langkah terakhir (penutupan downtime).
        \Spatie\Activitylog\Models\Activity::creating(function ($activity) {
            if (str_contains((string) $activity->description, 'Downtime')) {
                throw new \RuntimeException('simulasi kegagalan');
            }
        });

        $this->actingAs($tech)->post(route('work-orders.complete', $wo), [
            'completion_notes' => 'Perbaikan selesai dilakukan.',
        ]);

        // Semua efek harus dibatalkan: tidak ada data parsial.
        $this->assertSame('IN_PROGRESS', $wo->fresh()->status);
        $this->assertSame('IN_PROGRESS', $mr->fresh()->status);
        $this->assertSame('MAINTENANCE', $this->equipment->fresh()->status);
        $this->assertSame(1, $ongoing());
    }

    public function test_21_cancelled_work_order_can_be_replaced_while_only_one_stays_active(): void
    {
        $admin = $this->admin();
        $tech  = $this->tech();
        $mr    = $this->report($this->operator());
        $this->toApproved($mr, $admin, $tech);

        $payload = ['maintenance_request_id' => $mr->id, 'maintenance_type' => 'CORRECTIVE', 'priority' => 'HIGH', 'technician_id' => $tech->id];

        $this->actingAs($admin)->post(route('work-orders.store'), $payload)->assertSessionHasNoErrors();
        $first = WorkOrder::firstOrFail();

        $this->actingAs($admin)->post(route('work-orders.cancel', $first), ['reason' => 'Salah penugasan']);
        $this->assertSame('CANCELLED', $first->fresh()->status);
        $this->assertSame('APPROVED', $mr->fresh()->status);

        // WO pengganti boleh dibuat, tetapi tidak boleh ada dua WO aktif.
        $this->actingAs($admin)->post(route('work-orders.store'), $payload);
        $this->actingAs($admin)->post(route('work-orders.store'), $payload);

        $this->assertSame(2, WorkOrder::where('maintenance_request_id', $mr->id)->count());
        $this->assertSame(1, WorkOrder::where('maintenance_request_id', $mr->id)->where('status', '!=', 'CANCELLED')->count());
        $this->assertEquals($mr->id, WorkOrder::where('status', 'ASSIGNED')->firstOrFail()->maintenance_request_id);
    }

    public function test_22_cancelling_a_started_work_order_returns_request_to_approved(): void
    {
        $admin = $this->admin();
        $tech  = $this->tech();
        $mr    = $this->report($this->operator());
        $this->toApproved($mr, $admin, $tech);

        $payload = ['maintenance_request_id' => $mr->id, 'maintenance_type' => 'CORRECTIVE', 'priority' => 'HIGH', 'technician_id' => $tech->id];
        $this->actingAs($admin)->post(route('work-orders.store'), $payload);
        $wo = WorkOrder::firstOrFail();

        $this->actingAs($tech)->post(route('work-orders.start', $wo));
        $this->actingAs($tech)->post(route('work-orders.hold', $wo), ['reason' => 'Menunggu part']);
        $this->assertSame('ON_HOLD', $wo->fresh()->status);
        $this->assertSame('IN_PROGRESS', $mr->fresh()->status);

        $this->actingAs($admin)->post(route('work-orders.cancel', $wo), ['reason' => 'Dibatalkan']);

        $this->assertSame('CANCELLED', $wo->fresh()->status);
        $this->assertSame('APPROVED', $mr->fresh()->status);
        $this->assertSame('ACTIVE', $this->equipment->fresh()->status);

        $this->actingAs($admin)->post(route('work-orders.store'), $payload)->assertSessionHasNoErrors();
        $this->assertSame(1, WorkOrder::where('maintenance_request_id', $mr->id)->where('status', '!=', 'CANCELLED')->count());
    }

    public function test_23_cancelling_a_work_order_returns_used_sparepart_stock_once(): void
    {
        $admin = $this->admin();
        $tech  = $this->tech();
        $mr    = $this->report($this->operator());
        $this->toApproved($mr, $admin, $tech);

        $this->actingAs($admin)->post(route('work-orders.store'), [
            'maintenance_request_id' => $mr->id, 'maintenance_type' => 'CORRECTIVE', 'priority' => 'HIGH', 'technician_id' => $tech->id,
        ]);
        $wo = WorkOrder::firstOrFail();

        $sp = \App\Models\Sparepart::create([
            'code' => 'SP-RET', 'name' => 'Seal', 'stock' => 7, 'min_stock' => 1, 'unit' => 'pcs', 'price' => 500,
        ]);
        \App\Models\SparepartUsage::create([
            'sparepart_id' => $sp->id, 'user_id' => $admin->id, 'work_order_id' => $wo->id,
            'quantity' => 3, 'used_at' => now(),
        ]);

        $this->actingAs($admin)->post(route('work-orders.cancel', $wo), ['reason' => 'Dibatalkan']);

        $this->assertSame('CANCELLED', $wo->fresh()->status);
        $this->assertSame(10, (int) $sp->fresh()->stock);
        $this->assertDatabaseHas('sparepart_stock_adjustments', [
            'sparepart_id' => $sp->id, 'work_order_id' => $wo->id, 'type' => 'RETURN_FROM_WO', 'quantity_change' => 3,
        ]);

        // Idempotent: pemanggilan ulang tidak menambah stok lagi.
        app(\App\Services\StockAdjustmentService::class)->returnForWorkOrder($wo->fresh(), $admin);
        $this->assertSame(10, (int) $sp->fresh()->stock);
    }

    private function makePreventive(User $tech): \App\Models\PreventiveMaintenance
    {
        return \App\Models\PreventiveMaintenance::create([
            'equipment_id' => $this->equipment->id, 'title' => 'Servis rutin pompa', 'frequency' => 'monthly',
            'next_maintenance_date' => now()->toDateString(), 'assigned_to' => $tech->id,
        ]);
    }

    public function test_24_preventive_schedule_generates_only_one_open_work_order(): void
    {
        $admin = $this->admin();
        $tech  = $this->tech();
        $pm    = $this->makePreventive($tech);
        $svc   = app(\App\Services\PreventiveMaintenanceService::class);

        [$wo, $error] = $svc->generateWorkOrder($pm, $admin);

        $this->assertNull($error);
        $this->assertSame('PREVENTIVE', $wo->maintenance_type);
        $this->assertEquals($tech->id, $wo->technician_id);
        $this->assertSame('in_progress', $pm->fresh()->status);

        [$second, $error2] = $svc->generateWorkOrder($pm->fresh(), $admin);

        $this->assertNull($second);
        $this->assertNotNull($error2);
        $this->assertSame(1, WorkOrder::where('preventive_maintenance_id', $pm->id)->count());
    }

    public function test_25_completing_a_preventive_work_order_reschedules_and_logs(): void
    {
        $admin = $this->admin();
        $tech  = $this->tech();
        $pm    = $this->makePreventive($tech);

        [$wo] = app(\App\Services\PreventiveMaintenanceService::class)->generateWorkOrder($pm, $admin);

        $this->actingAs($tech)->post(route('work-orders.start', $wo));
        $this->assertSame('MAINTENANCE', $this->equipment->fresh()->status);

        $this->actingAs($tech)->post(route('work-orders.complete', $wo), [
            'completion_notes' => 'Pelumasan dan pengecekan selesai.',
        ]);

        $this->assertSame('COMPLETED', $wo->fresh()->status);
        $this->assertSame('ACTIVE', $this->equipment->fresh()->status);

        $fresh = $pm->fresh();
        $this->assertSame('scheduled', $fresh->status);
        $this->assertSame(now()->toDateString(), $fresh->last_maintenance_date->toDateString());
        $this->assertSame(\Carbon\Carbon::today()->addMonth()->toDateString(), $fresh->next_maintenance_date->toDateString());
        $this->assertSame(1, \App\Models\PreventiveMaintenanceLog::where('preventive_maintenance_id', $pm->id)->count());
    }

    public function test_26_cancelling_a_preventive_work_order_releases_the_schedule(): void
    {
        $admin = $this->admin();
        $tech  = $this->tech();
        $pm    = $this->makePreventive($tech);
        $svc   = app(\App\Services\PreventiveMaintenanceService::class);

        [$wo] = $svc->generateWorkOrder($pm, $admin);
        $this->actingAs($admin)->post(route('work-orders.cancel', $wo), ['reason' => 'Dijadwalkan ulang']);

        $this->assertSame('CANCELLED', $wo->fresh()->status);
        $this->assertSame('scheduled', $pm->fresh()->status);

        [$again, $error] = $svc->generateWorkOrder($pm->fresh(), $admin);
        $this->assertNull($error);
        $this->assertNotNull($again);
    }

    public function test_27_preventive_work_order_is_blocked_for_inactive_equipment(): void
    {
        $admin = $this->admin();
        $pm    = $this->makePreventive($this->tech());
        $this->equipment->update(['status' => 'INACTIVE']);

        [$wo, $error] = app(\App\Services\PreventiveMaintenanceService::class)->generateWorkOrder($pm, $admin);

        $this->assertNull($wo);
        $this->assertNotNull($error);
        $this->assertSame(0, WorkOrder::where('preventive_maintenance_id', $pm->id)->count());
    }

    public function test_28_sparepart_usage_never_makes_stock_negative(): void
    {
        $user = $this->user('ENGINEER', ['dashboard', 'spareparts']);
        $post = fn (int $qty) => $this->actingAs($user)->post(route('sparepart-usages.store'), [
            'sparepart_id' => $this->sparepart->id, 'quantity' => $qty,
        ]);

        $post(7);
        $this->assertSame(3, (int) $this->sparepart->fresh()->stock);

        $post(5)->assertSessionHasErrors('quantity');
        $this->assertSame(3, (int) $this->sparepart->fresh()->stock);

        $post(3);
        $this->assertSame(0, (int) $this->sparepart->fresh()->stock);

        $post(1)->assertSessionHasErrors('quantity');
        $this->assertSame(0, (int) $this->sparepart->fresh()->stock);
        $this->assertSame(2, \App\Models\SparepartUsage::where('sparepart_id', $this->sparepart->id)->count());
    }

    public function test_20_work_order_cannot_be_completed_before_it_is_started(): void
    {
        $admin = $this->admin();
        $tech  = $this->tech();
        $mr    = $this->report($this->operator());
        $this->toApproved($mr, $admin, $tech);

        $this->actingAs($admin)->post(route('work-orders.store'), [
            'maintenance_request_id' => $mr->id, 'maintenance_type' => 'CORRECTIVE', 'priority' => 'HIGH', 'technician_id' => $tech->id,
        ]);
        $wo = WorkOrder::firstOrFail();

        $this->actingAs($tech)->post(route('work-orders.complete', $wo), [
            'completion_notes' => 'Belum dimulai tetapi dicoba diselesaikan.',
        ]);

        $this->assertSame('ASSIGNED', $wo->fresh()->status);
        $this->assertSame('APPROVED', $mr->fresh()->status);
        $this->assertSame('ACTIVE', $this->equipment->fresh()->status);
    }
}
