<?php if(isset($d['attention'])): ?>
    <div class="grid grid-cols-2 xl:grid-cols-4 gap-3 sm:gap-5">
        <?php $__currentLoopData = $d['attention']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$label, $value, $color, $href]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php $tag = $href ? 'a' : 'div'; ?>
            <<?php echo e($tag); ?> <?php if($href): ?> href="<?php echo e($href); ?>" <?php endif; ?>
                class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-4 flex items-center justify-between gap-2 <?php echo e($href ? 'hover:border-slate-300 transition' : ''); ?>">
                <span class="text-xs font-semibold text-slate-500"><?php echo e($label); ?></span>
                <span class="text-2xl font-bold <?php echo e($value > 0 ? $color : 'text-slate-300'); ?>"><?php echo e($value); ?></span>
            </<?php echo e($tag); ?>>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
<?php endif; ?>
<?php /**PATH C:\Users\nurar\OneDrive\Dokumen\project\maintenanceX\resources\views/dashboard/widgets/attention.blade.php ENDPATH**/ ?>