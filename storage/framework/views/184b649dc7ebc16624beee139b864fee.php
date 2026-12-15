
<ol class="space-y-4">
    <?php $__empty_1 = true; $__currentLoopData = $histories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $h): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <li class="flex gap-3">
            <span class="mt-1.5 w-2.5 h-2.5 rounded-full bg-blue-500 shrink-0"></span>
            <div class="text-sm min-w-0">
                <p class="font-semibold text-slate-800"><?php echo e(\App\Services\MaintenanceWorkflow::label($h->to_status)); ?>

                    <span class="text-[11px] font-normal text-slate-400">&middot; <?php echo e(str_replace('_', ' ', $h->event)); ?></span>
                </p>
                <p class="text-xs text-slate-400"><?php echo e($h->user->username ?? 'Sistem'); ?> &middot; <?php echo e(optional($h->created_at)->format('d/m/Y H:i')); ?></p>
                <?php if($h->note && ($noteVisible === null || in_array($h->event, $noteVisible, true))): ?>
                    <p class="mt-1 text-slate-600 bg-slate-50 border border-slate-100 rounded-lg px-3 py-2 break-words whitespace-pre-line"><?php echo e($h->note); ?></p>
                <?php endif; ?>
            </div>
        </li>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <li class="text-xs text-slate-400">Belum ada riwayat.</li>
    <?php endif; ?>
</ol>
<?php /**PATH /home/shuawddh/Maintenance-X/resources/views/partials/report-timeline.blade.php ENDPATH**/ ?>