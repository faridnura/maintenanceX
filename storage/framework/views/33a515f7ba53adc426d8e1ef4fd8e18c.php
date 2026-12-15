<?php if(isset($d['lowStock'])): ?>
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5">
    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
        <h3 class="font-bold text-slate-800">Stok Menipis</h3>
        <a href="<?php echo e(route('spareparts.index')); ?>" class="text-xs font-semibold text-blue-600 hover:underline">Sparepart</a>
    </div>
    <?php $__empty_1 = true; $__currentLoopData = $d['lowStock']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="flex items-center justify-between gap-3 py-2.5 border-b border-slate-50 last:border-0 text-sm">
            <span class="font-medium text-slate-700 truncate"><?php echo e($sp->name); ?></span>
            <span class="font-bold <?php echo e($sp->stock <= 0 ? 'text-rose-600' : 'text-orange-600'); ?> whitespace-nowrap"><?php echo e($sp->stock); ?> <span class="text-xs font-normal text-slate-400">/ min <?php echo e($sp->min_stock); ?></span></span>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p class="text-sm text-slate-400 text-center py-8">Semua stok aman.</p>
    <?php endif; ?>
</div>
<?php endif; ?>
<?php /**PATH C:\Users\nurar\OneDrive\Dokumen\project\maintenanceX\resources\views/dashboard/widgets/low-stock.blade.php ENDPATH**/ ?>