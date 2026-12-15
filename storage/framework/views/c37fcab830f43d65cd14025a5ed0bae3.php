<?php $__env->startSection('title', 'Downtime Details'); ?>

<?php $__env->startSection('content'); ?>

<div class="downtime-page">

    
    <div class="downtime-header">

        <div class="downtime-header-left">

            <a
                href="<?php echo e(route('downtime.index')); ?>"
                class="btn-back"
            >
                <span class="back-icon">←</span>
                <span>Back</span>
            </a>

            <div>
                <h1>Downtime Details</h1>

                <p>
                    View detailed information about this downtime record.
                </p>
            </div>

        </div>

        <a
            href="<?php echo e(route('downtime.edit', $downtime->id)); ?>"
            class="btn-primary"
        >
            Edit Downtime
        </a>

    </div>


    
    <?php if(session('success')): ?>
        <div class="alert alert-success">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>


    
    <?php if(session('error')): ?>
        <div class="alert alert-danger">
            <?php echo e(session('error')); ?>

        </div>
    <?php endif; ?>


    
    <div class="downtime-detail-card">

        <div class="downtime-detail-header">

            <div>
                <h2>Downtime Information</h2>

                <p>
                    Detailed equipment downtime information.
                </p>
            </div>

            <span
                class="status-badge status-<?php echo e(strtolower($downtime->status)); ?>"
            >
                <?php echo e($downtime->status); ?>

            </span>

        </div>


        <div class="downtime-detail-body">

            
            <div class="detail-section">

                <h3>Equipment Information</h3>

                <div class="detail-grid">

                    <div class="detail-item">

                        <span class="detail-label">
                            Equipment Code
                        </span>

                        <strong class="detail-value">
                            <?php echo e($downtime->equipment->equipment_code ?? '-'); ?>

                        </strong>

                    </div>


                    <div class="detail-item">

                        <span class="detail-label">
                            Equipment Name
                        </span>

                        <strong class="detail-value">
                            <?php echo e($downtime->equipment->name ?? '-'); ?>

                        </strong>

                    </div>


                    <div class="detail-item">

                        <span class="detail-label">
                            Location
                        </span>

                        <strong class="detail-value">
                            <?php echo e($downtime->equipment->location ?? '-'); ?>

                        </strong>

                    </div>


                    <div class="detail-item">

                        <span class="detail-label">
                            Equipment Status
                        </span>

                        <strong class="detail-value">
                            <?php echo e($downtime->equipment->status ?? '-'); ?>

                        </strong>

                    </div>

                </div>

            </div>


            
            <div class="detail-section">

                <h3>Downtime Information</h3>

                <div class="detail-grid">

                    
                    <div class="detail-item">

                        <span class="detail-label">
                            Start Downtime
                        </span>

                        <strong class="detail-value">

                            <?php if($downtime->started_at): ?>

                                <?php echo e(\Carbon\Carbon::parse(
                                    $downtime->started_at
                                )->format('d M Y, H:i')); ?>


                            <?php else: ?>

                                -

                            <?php endif; ?>

                        </strong>

                    </div>


                    
                    <div class="detail-item">

                        <span class="detail-label">
                            End Downtime
                        </span>

                        <strong class="detail-value">

                            <?php if($downtime->ended_at): ?>

                                <?php echo e(\Carbon\Carbon::parse(
                                    $downtime->ended_at
                                )->format('d M Y, H:i')); ?>


                            <?php else: ?>

                                Still Down

                            <?php endif; ?>

                        </strong>

                    </div>


                    
                    <div class="detail-item">

                        <span class="detail-label">
                            Duration
                        </span>

                        <strong class="detail-value">

                            <?php if($downtime->started_at): ?>

                                <?php if($downtime->ended_at): ?>

                                    <?php echo e(\Carbon\Carbon::parse(
                                        $downtime->started_at
                                    )->diffForHumans(
                                        \Carbon\Carbon::parse(
                                            $downtime->ended_at
                                        ),
                                        true
                                    )); ?>


                                <?php else: ?>

                                    <?php echo e(\Carbon\Carbon::parse(
                                        $downtime->started_at
                                    )->diffForHumans(now(), true)); ?>


                                <?php endif; ?>

                            <?php else: ?>

                                -

                            <?php endif; ?>

                        </strong>

                    </div>


                    
                    <div class="detail-item">

                        <span class="detail-label">
                            Reason
                        </span>

                        <strong class="detail-value">
                            <?php echo e($downtime->reason ?? '-'); ?>

                        </strong>

                    </div>

                </div>

            </div>


            
            <div class="detail-section">

                <h3>Description</h3>

                <div class="description-box">

                    <?php echo e($downtime->description ?: 'No description provided.'); ?>


                </div>

            </div>


            
            <div class="detail-section">

                <h3>Record Information</h3>

                <div class="detail-grid">

                    <div class="detail-item">

                        <span class="detail-label">
                            Created By
                        </span>

                        <strong class="detail-value">
                            <?php echo e($downtime->creator->username ?? '-'); ?>

                        </strong>

                    </div>


                    <div class="detail-item">

                        <span class="detail-label">
                            Created At
                        </span>

                        <strong class="detail-value">

                            <?php if($downtime->created_at): ?>

                                <?php echo e($downtime->created_at->format(
                                    'd M Y, H:i'
                                )); ?>


                            <?php else: ?>

                                -

                            <?php endif; ?>

                        </strong>

                    </div>


                    <div class="detail-item">

                        <span class="detail-label">
                            Updated At
                        </span>

                        <strong class="detail-value">

                            <?php if($downtime->updated_at): ?>

                                <?php echo e($downtime->updated_at->format(
                                    'd M Y, H:i'
                                )); ?>


                            <?php else: ?>

                                -

                            <?php endif; ?>

                        </strong>

                    </div>

                </div>

            </div>


            
            <div class="detail-section">

                <h3>Penanganan Maintenance</h3>

                <div class="detail-grid">

                    <div class="detail-item">
                        <span class="detail-label">Maintenance Request</span>
                        <strong class="detail-value">
                            <?php if($downtime->maintenanceRequest): ?>
                                <a href="<?php echo e(route('maintenance.show', $downtime->maintenanceRequest)); ?>">
                                    Request #<?php echo e($downtime->maintenanceRequest->id); ?>

                                    (<?php echo e(str_replace('_', ' ', $downtime->maintenanceRequest->status)); ?>)
                                </a>
                            <?php elseif($downtime->status === 'ONGOING'): ?>
                                Belum ada.
                                <a href="<?php echo e(route('maintenance.index', ['equipment_id' => $downtime->equipment_id, 'open' => 1])); ?>">
                                    Ajukan Maintenance Request
                                </a>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </strong>
                    </div>

                    <div class="detail-item">
                        <span class="detail-label">Work Order</span>
                        <strong class="detail-value">
                            <?php if($downtime->maintenanceRequest && $downtime->maintenanceRequest->workOrder): ?>
                                <a href="<?php echo e(route('work-orders.show', $downtime->maintenanceRequest->workOrder)); ?>">
                                    <?php echo e($downtime->maintenanceRequest->workOrder->wo_number); ?>

                                    (<?php echo e(str_replace('_', ' ', $downtime->maintenanceRequest->workOrder->status)); ?>)
                                </a>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </strong>
                    </div>

                </div>

                <?php if($downtime->status === 'ONGOING' && $downtime->maintenanceRequest): ?>
                    <p class="detail-label" style="margin-top: 10px;">
                        Downtime akan selesai otomatis ketika Work Order berstatus COMPLETED.
                    </p>
                <?php endif; ?>

            </div>


            
            <div class="detail-section">
                <h3>Penugasan &amp; Pengerjaan</h3>

                <div class="detail-grid">
                    <?php $__currentLoopData = [
                        'Tahap'              => \App\Models\EquipmentDowntime::STAGE_LABELS[$downtime->stage] ?? '-',
                        'Tingkat kerusakan'  => \App\Models\EquipmentDowntime::SEVERITIES[$downtime->severity] ?? 'Belum diklasifikasi',
                        'Teknisi'            => $downtime->assignee?->username ?? 'Belum ditugaskan',
                        'Ditugaskan pada'    => $downtime->assigned_at?->format('d M Y H:i:s') ?? '-',
                        'Mulai dikerjakan'   => $downtime->work_started_at?->format('d M Y H:i:s') ?? '-',
                        'Durasi downtime'    => $downtime->duration,
                        'Durasi pengerjaan'  => $downtime->repair_duration ?? '-',
                    ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $label => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="detail-item">
                            <span class="detail-label"><?php echo e($label); ?></span>
                            <strong class="detail-value"><?php echo e($value); ?></strong>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                <?php if($canAssign): ?>
                    <form action="<?php echo e(route('downtime.assign', $downtime)); ?>" method="POST"
                          style="margin-top:18px;display:flex;gap:10px;flex-wrap:wrap;align-items:center;">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PATCH'); ?>
                        <select name="assigned_to" required class="form-control" style="max-width:260px;">
                            <option value="">-- Pilih teknisi --</option>
                            <?php $__currentLoopData = $technicians; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tech): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($tech->id); ?>" <?php if((int) $downtime->assigned_to === (int) $tech->id): echo 'selected'; endif; ?>><?php echo e($tech->username); ?> (<?php echo e($tech->role); ?>)</option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <select name="severity" class="form-control" style="max-width:200px;">
                            <option value="">Tingkat: tetap</option>
                            <?php $__currentLoopData = \App\Models\EquipmentDowntime::SEVERITIES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $lab): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($key); ?>" <?php if($downtime->severity === $key): echo 'selected'; endif; ?>><?php echo e($lab); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <button type="submit" class="btn-primary"><?php echo e($downtime->assigned_to ? 'Ganti Teknisi' : 'Tugaskan'); ?></button>
                    </form>
                <?php endif; ?>

                <?php if($canStart): ?>
                    <form action="<?php echo e(route('downtime.start', $downtime)); ?>" method="POST" style="margin-top:14px;">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PATCH'); ?>
                        <button type="submit" class="btn-success"
                                onclick="return confirm('Mulai pengerjaan sekarang? Waktu mulai akan tercatat otomatis.')">
                            Mulai Pengerjaan
                        </button>
                    </form>
                <?php endif; ?>
            </div>


            
            <div class="detail-actions">

                <a
                    href="<?php echo e(route('downtime.index')); ?>"
                    class="btn-secondary"
                >
                    Back to Downtime
                </a>


                
                <a
                    href="<?php echo e(route('downtime.edit', $downtime)); ?>"
                    class="btn-primary"
                >
                    Edit Downtime
                </a>


                
                <?php if($downtime->status === 'ONGOING'): ?>

                    <form
                        action="<?php echo e(route('downtime.complete', $downtime)); ?>"
                        method="POST"
                        style="display: inline;"
                    >

                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PATCH'); ?>

                        <button
                            type="submit"
                            class="btn-success"
                            onclick="return confirm('Apakah kamu yakin ingin menyelesaikan downtime ini?')"
                        >
                            Complete Downtime
                        </button>

                    </form>

                <?php endif; ?>


                
                <form
                    action="<?php echo e(route('downtime.destroy', $downtime)); ?>"
                    method="POST"
                    style="display: inline;"
                >

                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>

                    <button
                        type="submit"
                        class="btn-danger"
                        onclick="return confirm('Apakah kamu yakin ingin menghapus downtime ini?')"
                    >
                        Delete
                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

<?php $__env->stopSection(); ?>


<?php $__env->startPush('styles'); ?>

<link
    rel="stylesheet"
    href="<?php echo e(asset('css/downtime.css')); ?>"
>

<style>

    /* ===== Kartu detail ===== */
    .downtime-detail-card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.06);
        overflow: hidden;
    }

    .downtime-detail-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        padding: 20px 24px;
        background: #f8fafc;
        border-bottom: 1px solid #e5e7eb;
    }

    .downtime-detail-header h2 {
        margin: 0;
        font-size: 18px;
        font-weight: 700;
        color: #0f172a;
    }

    .downtime-detail-header p {
        margin: 4px 0 0;
        font-size: 13px;
        color: #64748b;
    }

    .downtime-detail-body {
        padding: 4px 24px 24px;
    }

    .detail-section {
        padding: 20px 0;
        border-bottom: 1px solid #eef2f7;
    }

    .detail-section h3 {
        margin: 0 0 14px;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: #64748b;
    }

    .detail-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px 24px;
    }

    .detail-item {
        display: flex;
        flex-direction: column;
        gap: 4px;
        min-width: 0;
    }

    .detail-label {
        font-size: 12px;
        color: #94a3b8;
    }

    .detail-value {
        font-size: 14px;
        font-weight: 600;
        color: #0f172a;
        overflow-wrap: anywhere;
    }

    .description-box {
        padding: 12px 14px;
        background: #f8fafc;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        font-size: 14px;
        color: #334155;
        white-space: pre-line;
        overflow-wrap: anywhere;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        padding: 6px 12px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
    }

    .status-ongoing {
        background: #fef3c7;
        color: #92400e;
    }

    .status-completed {
        background: #dcfce7;
        color: #166534;
    }

    .alert {
        margin-bottom: 20px;
        padding: 14px 16px;
        border-radius: 10px;
    }

    .alert-success {
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
        color: #065f46;
    }

    .alert-danger {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #991b1b;
    }

    .btn-success,
    .btn-danger {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: none;
        border-radius: 10px;
        padding: 11px 18px;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: 0.2s;
    }

    .btn-success {
        background: #16a34a;
        color: #ffffff;
    }

    .btn-success:hover {
        background: #15803d;
    }

    .btn-danger {
        background: #dc2626;
        color: #ffffff;
    }

    .btn-danger:hover {
        background: #b91c1c;
    }

    .detail-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 30px;
        padding-top: 20px;
        border-top: 1px solid #e5e7eb;
    }

    .detail-actions form {
        margin: 0;
    }

    @media (max-width: 768px) {

        .detail-actions {
            flex-direction: column;
            align-items: stretch;
        }

        .detail-actions a,
        .detail-actions button {
            width: 100%;
            box-sizing: border-box;
        }

    }

</style>

<?php $__env->stopPush(); ?>


<?php $__env->startPush('scripts'); ?>

<script
    src="<?php echo e(asset('js/downtime.js')); ?>"
></script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/shuawddh/Maintenance-X/resources/views/downtime/show.blade.php ENDPATH**/ ?>