<?php if(isset($d['activities'])): ?>
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5">
    <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-1">
        <h3 class="font-bold text-slate-800"><?php echo e($d['activityTitle'] ?? 'Aktivitas Terbaru'); ?></h3>
        <?php if(auth()->user()->hasPermission('activity_logs')): ?>
            <a href="<?php echo e(route('activity-logs.index')); ?>" class="text-xs font-semibold text-blue-600 hover:underline">Lihat semua</a>
        <?php endif; ?>
    </div>
    <?php $__empty_1 = true; $__currentLoopData = $d['activities']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $act): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="flex items-start gap-3 py-3 border-b border-slate-50 last:border-0">
            <span class="mt-1.5 w-2 h-2 rounded-full bg-blue-400 shrink-0"></span>
            <div class="min-w-0 flex-1">
                <p class="text-sm text-slate-700 break-words"><span class="font-semibold text-slate-900"><?php echo e($act->causer->username ?? 'Sistem'); ?></span> &middot; <?php echo e($act->description); ?></p>
                <p class="text-xs text-slate-400 mt-0.5"><?php echo e(str_replace('_', ' ', $act->log_name ?? 'system')); ?><?php if($act->event): ?> &middot; <?php echo e($act->event); ?><?php endif; ?> &middot; <?php echo e($act->created_at->diffForHumans()); ?></p>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p class="text-sm text-slate-400 text-center py-10">Belum ada aktivitas tercatat.</p>
    <?php endif; ?>
</div>
<?php endif; ?>
<?php /**PATH C:\Users\nurar\OneDrive\Dokumen\project\maintenanceX\resources\views/dashboard/widgets/activity.blade.php ENDPATH**/ ?>