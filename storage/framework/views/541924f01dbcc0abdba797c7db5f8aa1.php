<?php if(isset($d['kpi'])): ?>
    <div class="grid grid-cols-2 <?php echo e(count($d['kpi']) >= 4 ? 'xl:grid-cols-4' : 'xl:grid-cols-' . max(2, count($d['kpi']))); ?> gap-3 sm:gap-5">
        <?php $__currentLoopData = $d['kpi']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php $tag = !empty($k['href']) ? 'a' : 'div'; ?>
            <<?php echo e($tag); ?> <?php if(!empty($k['href'])): ?> href="<?php echo e($k['href']); ?>" <?php endif; ?>
                class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-4 sm:p-5 block <?php echo e(!empty($k['href']) ? 'hover:border-slate-300 transition' : ''); ?>">
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block"><?php echo e($k['label']); ?></span>
                <p class="text-2xl sm:text-3xl font-extrabold <?php echo e($k['color']); ?> mt-1 break-words"><?php echo e($k['value']); ?></p>
                <p class="text-xs text-slate-400 mt-1"><?php echo e($k['hint']); ?></p>
            </<?php echo e($tag); ?>>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
<?php endif; ?>
<?php /**PATH C:\Users\nurar\OneDrive\Dokumen\project\maintenanceX\resources\views/dashboard/widgets/kpi.blade.php ENDPATH**/ ?>