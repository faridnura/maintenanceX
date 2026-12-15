
<?php
    $steps = [
        'Dilaporkan'      => ['PENDING_ADMIN_REVIEW', 'INFO_REQUIRED'],
        'Inspeksi'        => ['PENDING_TECHNICIAN_INSPECTION', 'INSPECTION_IN_PROGRESS'],
        'Validasi Biaya'  => ['PENDING_COST_VALIDATION', 'COST_REVISION_REQUIRED'],
        'Approval'        => ['PENDING_SUPERVISOR', 'PENDING_MANAGER', 'APPROVED'],
        'Perbaikan'       => ['IN_PROGRESS'],
        'Selesai'         => ['COMPLETED'],
    ];
    $current = null;
    foreach (array_keys($steps) as $i => $label) {
        if (in_array($status, $steps[$label], true)) { $current = $i; }
    }
?>
<?php if($status === 'REJECTED'): ?>
    <p class="text-xs font-semibold text-rose-600">Laporan ditolak</p>
<?php else: ?>
    <ol class="flex flex-wrap items-center gap-x-2 gap-y-1 text-[11px] font-semibold">
        <?php $__currentLoopData = array_keys($steps); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <li class="flex items-center gap-2">
                <span class="px-2 py-1 rounded-full <?php echo e($current !== null && $i < $current ? 'bg-emerald-100 text-emerald-700' : ($current === $i ? 'bg-blue-600 text-white' : 'bg-slate-100 text-slate-400')); ?>"><?php echo e($label); ?></span>
                <?php if(! $loop->last): ?><span class="text-slate-300">&rsaquo;</span><?php endif; ?>
            </li>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </ol>
<?php endif; ?>
<?php /**PATH /home/shuawddh/Maintenance-X/resources/views/partials/report-flow.blade.php ENDPATH**/ ?>