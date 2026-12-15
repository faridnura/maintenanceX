<?php if(isset($d['unassignedWo'])): ?>
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5">
    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
        <h3 class="font-bold text-slate-800">Work Order Belum Ditugaskan</h3>
        <span class="text-xs font-bold px-2.5 py-1 rounded-full <?php echo e($d['unassignedWo']->count() ? 'bg-amber-50 text-amber-700' : 'bg-slate-100 text-slate-400'); ?>"><?php echo e($d['unassignedWo']->count()); ?></span>
    </div>
    <?php $__empty_1 = true; $__currentLoopData = $d['unassignedWo']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $wo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="flex flex-wrap items-center justify-between gap-2 py-3 border-b border-slate-50 last:border-0">
            <div class="min-w-0">
                <p class="text-sm font-semibold text-slate-800"><?php echo e($wo->wo_number); ?></p>
                <p class="text-xs text-slate-400 truncate"><?php echo e($wo->equipment->name ?? '-'); ?> &middot; <?php echo e($wo->created_at->diffForHumans()); ?></p>
            </div>
            <div class="flex items-center gap-2">
                <?php echo $__env->make('partials.wo-badge', ['priority' => $wo->priority], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('assign', $wo)): ?>
                    <a href="<?php echo e(route('work-orders.show', $wo)); ?>" class="inline-flex items-center min-h-[36px] px-3 py-1 bg-slate-800 hover:bg-slate-900 text-white text-xs font-semibold rounded-lg whitespace-nowrap">Tugaskan</a>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p class="text-sm text-slate-400 text-center py-10">Semua Work Order sudah memiliki teknisi.</p>
    <?php endif; ?>
</div>
<?php endif; ?>
<?php /**PATH /home/shuawddh/Maintenance-X/resources/views/dashboard/widgets/unassigned-wo.blade.php ENDPATH**/ ?>