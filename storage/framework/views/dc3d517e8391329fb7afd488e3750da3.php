
<?php if($paginator->hasPages()): ?>
    <nav class="flex flex-col sm:flex-row items-center justify-between gap-3 px-1 py-3" aria-label="Pagination">
        <p class="text-xs text-slate-500">
            Menampilkan <?php echo e($paginator->firstItem()); ?>–<?php echo e($paginator->lastItem()); ?> dari <?php echo e($paginator->total()); ?>

        </p>

        <div class="inline-flex items-stretch rounded-xl border border-slate-200 overflow-hidden bg-white">
            <?php if($paginator->onFirstPage()): ?>
                <span class="min-w-[42px] px-3 py-2 text-sm text-slate-300 border-r border-slate-200 text-center">‹</span>
            <?php else: ?>
                <a href="<?php echo e($paginator->previousPageUrl()); ?>" aria-label="Sebelumnya"
                   class="min-w-[42px] px-3 py-2 text-sm text-slate-600 hover:bg-slate-50 border-r border-slate-200 text-center">‹</a>
            <?php endif; ?>

            <?php $__currentLoopData = $paginator->getUrlRange(max(1, $paginator->currentPage() - 2), min($paginator->lastPage(), $paginator->currentPage() + 2)); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if($page == $paginator->currentPage()): ?>
                    <span class="min-w-[42px] px-3 py-2 text-sm font-semibold text-slate-800 bg-slate-100 border-r border-slate-200 text-center"><?php echo e($page); ?></span>
                <?php else: ?>
                    <a href="<?php echo e($url); ?>" class="min-w-[42px] px-3 py-2 text-sm text-slate-600 hover:bg-slate-50 border-r border-slate-200 text-center"><?php echo e($page); ?></a>
                <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            <?php if($paginator->hasMorePages()): ?>
                <a href="<?php echo e($paginator->nextPageUrl()); ?>" aria-label="Berikutnya"
                   class="min-w-[42px] px-3 py-2 text-sm text-slate-600 hover:bg-slate-50 text-center">›</a>
            <?php else: ?>
                <span class="min-w-[42px] px-3 py-2 text-sm text-slate-300 text-center">›</span>
            <?php endif; ?>
        </div>
    </nav>
<?php endif; ?>
<?php /**PATH /home/shuawddh/Maintenance-X/resources/views/partials/pagination.blade.php ENDPATH**/ ?>