
<?php if($items->isEmpty()): ?>
    <p class="text-xs text-slate-400">Tidak ada foto.</p>
<?php else: ?>
    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
        <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $att): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e($att->url()); ?>" target="_blank" rel="noopener" class="block group">
                <img data-popup src="<?php echo e($att->url()); ?>" alt="<?php echo e($att->original_name); ?>" loading="lazy"
                     class="w-full h-28 object-cover rounded-xl border border-slate-200 group-hover:opacity-90">
                <span class="block text-[10px] text-slate-400 mt-1 truncate"><?php echo e($att->original_name); ?></span>
            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
<?php endif; ?>
<?php /**PATH C:\laragon\www\ksp04\resources\views/partials/report-attachments.blade.php ENDPATH**/ ?>