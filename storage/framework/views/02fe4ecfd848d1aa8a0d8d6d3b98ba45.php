
<?php if(isset($d['usersByRole'])): ?>
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5">
    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
        <h3 class="font-bold text-slate-800">Pengguna</h3>
        <span class="text-xs font-bold text-slate-500"><?php echo e($d['usersByRole']->sum()); ?> total</span>
    </div>
    <dl class="mt-3 space-y-2 text-sm">
        <?php $__currentLoopData = $d['usersByRole']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $roleName => $total): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="flex items-center justify-between"><dt class="text-slate-500"><?php echo e($roleName); ?></dt><dd class="font-bold text-slate-800"><?php echo e($total); ?></dd></div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </dl>
    <a href="<?php echo e(route('users.index')); ?>" class="block mt-3 text-xs font-semibold text-blue-600 hover:underline">Kelola user &rarr;</a>
</div>
<?php endif; ?>

<?php if(isset($d['equipmentSummary'])): ?>
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5">
    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
        <h3 class="font-bold text-slate-800">Kondisi Peralatan</h3>
        <a href="<?php echo e(route('equipment.index')); ?>" class="text-xs font-semibold text-blue-600 hover:underline">Buka</a>
    </div>
    <dl class="mt-3 space-y-2 text-sm">
        <?php $__currentLoopData = ['ACTIVE' => 'text-emerald-600', 'MAINTENANCE' => 'text-amber-600', 'INACTIVE' => 'text-slate-500']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $st => $color): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="flex items-center justify-between"><dt class="text-slate-500"><?php echo e($st); ?></dt><dd class="font-bold <?php echo e($color); ?>"><?php echo e((int) ($d['equipmentSummary'][$st] ?? 0)); ?></dd></div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </dl>
</div>
<?php endif; ?>

<?php if(isset($d['ticketSummary'])): ?>
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5">
    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
        <h3 class="font-bold text-slate-800">Tiket (Kejadian)</h3>
        <a href="<?php echo e(route('tickets.index')); ?>" class="text-xs font-semibold text-blue-600 hover:underline">Buka</a>
    </div>
    <dl class="mt-3 space-y-2 text-sm">
        <div class="flex items-center justify-between"><dt class="text-slate-500">Baru</dt><dd class="font-bold text-slate-800"><?php echo e($d['ticketSummary']['open']); ?></dd></div>
        <div class="flex items-center justify-between"><dt class="text-slate-500">Ditangani</dt><dd class="font-bold text-indigo-600"><?php echo e($d['ticketSummary']['active']); ?></dd></div>
        <div class="flex items-center justify-between"><dt class="text-slate-500">Selesai</dt><dd class="font-bold text-emerald-600"><?php echo e($d['ticketSummary']['done']); ?></dd></div>
    </dl>
</div>
<?php endif; ?>
<?php /**PATH C:\Users\nurar\OneDrive\Dokumen\project\maintenanceX\resources\views/dashboard/widgets/summary.blade.php ENDPATH**/ ?>