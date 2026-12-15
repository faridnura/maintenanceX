<?php if(isset($d['readyForWo'])): ?>
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5">
    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
        <h3 class="font-bold text-slate-800">Permintaan Siap Dibuat Work Order</h3>
        <span class="text-xs font-bold px-2.5 py-1 rounded-full <?php echo e($d['readyForWo']->count() ? 'bg-blue-50 text-blue-700' : 'bg-slate-100 text-slate-400'); ?>"><?php echo e($d['readyForWo']->count()); ?></span>
    </div>
    <?php $__empty_1 = true; $__currentLoopData = $d['readyForWo']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mr): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="flex flex-wrap items-center justify-between gap-2 py-3 border-b border-slate-50 last:border-0">
            <div class="min-w-0">
                <p class="text-sm font-semibold text-slate-800">#<?php echo e($mr->id); ?> &middot; <?php echo e($mr->equipment->name ?? '-'); ?></p>
                <p class="text-xs text-slate-400 truncate"><?php echo e($mr->engineer->username ?? '-'); ?> &middot; disetujui <?php echo e($mr->updated_at->diffForHumans()); ?></p>
            </div>
            <div class="flex items-center gap-2">
                <?php echo $__env->make('partials.wo-badge', ['priority' => $mr->priority], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create', \App\Models\WorkOrder::class)): ?>
                    <a href="<?php echo e(route('work-orders.create', ['maintenance_request_id' => $mr->id])); ?>" class="inline-flex items-center min-h-[36px] px-3 py-1 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-lg whitespace-nowrap">Buat WO</a>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p class="text-sm text-slate-400 text-center py-10">Semua permintaan yang disetujui sudah memiliki Work Order.</p>
    <?php endif; ?>
</div>
<?php endif; ?>
<?php /**PATH /home/shuawddh/Maintenance-X/resources/views/dashboard/widgets/ready-for-wo.blade.php ENDPATH**/ ?>