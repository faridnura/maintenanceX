<?php $h = $d['header']; ?>
<div class="<?php echo e($h['bg']); ?> text-white rounded-2xl p-5 sm:p-6 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
    <div class="min-w-0">
        <span class="inline-block text-[10px] font-bold uppercase tracking-widest bg-white/15 px-2.5 py-1 rounded-full"><?php echo e($h['role_label']); ?></span>
        <h2 class="text-xl sm:text-2xl font-bold mt-2"><?php echo e($h['title']); ?></h2>
        <p class="text-sm text-white/80 mt-1"><?php echo e($h['subtitle']); ?></p>
        <p class="text-[11px] text-white/60 mt-2 break-words">Hak akses Anda: <?php echo e($h['modules']); ?> &middot; <?php echo e(now()->translatedFormat('d F Y, H:i')); ?></p>
    </div>

    <?php if(!empty($h['actions'])): ?>
        <div class="flex flex-wrap gap-2 shrink-0">
            <?php $__currentLoopData = $h['actions']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $action): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e($action['href']); ?>"
                   class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 bg-white text-slate-800 hover:bg-slate-100 text-sm font-semibold rounded-xl transition">
                    <?php echo e($action['label']); ?>

                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>
</div>
<?php /**PATH C:\Users\nurar\OneDrive\Dokumen\project\maintenanceX\resources\views/dashboard/widgets/header.blade.php ENDPATH**/ ?>