<?php if(isset($d['chart'])): ?>
<?php $chart = $d['chart']; ?>
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5">
    <h3 class="font-bold text-slate-800 mb-4">Status Work Order</h3>
    <div class="flex flex-col items-center gap-5">
        <div class="relative w-40 h-40 rounded-full shrink-0" style="background: <?php echo e($chart['gradient']); ?>" role="img"
             aria-label="Grafik status Work Order, total <?php echo e($chart['total']); ?>">
            <div class="absolute inset-[22px] rounded-full bg-white flex flex-col items-center justify-center">
                <span class="text-3xl font-extrabold text-slate-800 leading-none"><?php echo e($chart['total']); ?></span>
                <span class="text-[11px] text-slate-400 mt-1">Work Order</span>
            </div>
        </div>
        <ul class="w-full space-y-2">
            <?php $__currentLoopData = $chart['segments']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $seg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li class="flex items-center justify-between gap-3 text-sm">
                    <span class="flex items-center gap-2 text-slate-600 min-w-0">
                        <span class="w-2.5 h-2.5 rounded-full shrink-0" style="background: <?php echo e($seg['color']); ?>"></span>
                        <span class="truncate"><?php echo e($seg['label']); ?></span>
                    </span>
                    <span class="font-semibold text-slate-800 whitespace-nowrap"><?php echo e($seg['count']); ?> <span class="text-xs font-normal text-slate-400">(<?php echo e($seg['percent']); ?>%)</span></span>
                </li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    </div>
</div>
<?php endif; ?>
<?php /**PATH C:\Users\nurar\OneDrive\Dokumen\project\maintenanceX\resources\views/dashboard/widgets/wo-chart.blade.php ENDPATH**/ ?>