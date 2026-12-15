<?php $__env->startSection('title', 'Tugas Inspeksi'); ?>
<?php $__env->startSection('page_title', 'Tugas Inspeksi'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">
    <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-sm">
        <h2 class="text-xl font-bold text-slate-900">Tugas Inspeksi Saya</h2>
        <p class="text-xs text-slate-500 mt-0.5">Laporan kerusakan yang ditugaskan Admin kepada Anda.</p>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <form method="GET" class="p-4 border-b border-slate-100 bg-slate-50/50 flex gap-2">
            <select name="status" class="px-3.5 py-2 rounded-xl border border-slate-300 text-sm">
                <option value="">Semua status inspeksi</option>
                <?php $__currentLoopData = ['ASSIGNED' => 'Ditugaskan', 'IN_PROGRESS' => 'Berjalan', 'SUBMITTED' => 'Terkirim', 'REVISION_REQUIRED' => 'Perlu revisi', 'VALIDATED' => 'Tervalidasi']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($k); ?>" <?php if(request('status') === $k): echo 'selected'; endif; ?>><?php echo e($v); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <button class="px-4 py-2 bg-slate-800 text-white text-sm font-semibold rounded-xl">Filter</button>
        </form>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 text-xs text-slate-400 uppercase font-semibold border-b border-slate-100">
                    <tr><th class="py-3.5 px-5">No. Laporan</th><th class="py-3.5 px-5">Peralatan</th><th class="py-3.5 px-5">Prioritas</th><th class="py-3.5 px-5">Status Laporan</th><th class="py-3.5 px-5">Inspeksi</th><th class="py-3.5 px-5"></th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php $__empty_1 = true; $__currentLoopData = $inspections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $in): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php $r = $in->maintenanceRequest; ?>
                        <tr class="hover:bg-slate-50/80">
                            <td class="py-3.5 px-5 font-mono text-xs font-semibold"><?php echo e($r->report_number); ?></td>
                            <td class="py-3.5 px-5"><?php echo e($r->equipment->name ?? '-'); ?></td>
                            <td class="py-3.5 px-5"><?php echo $__env->make('partials.wo-badge', ['priority' => $r->priority], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></td>
                            <td class="py-3.5 px-5"><?php echo $__env->make('partials.mr-badge', ['status' => $r->status], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></td>
                            <td class="py-3.5 px-5 text-xs"><?php echo e(str_replace('_', ' ', $in->status)); ?></td>
                            <td class="py-3.5 px-5 text-right"><a href="<?php echo e(route('inspections.show', $r)); ?>" class="text-blue-600 font-semibold hover:underline text-xs">Buka</a></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="6" class="py-10 text-center text-sm text-slate-400">Belum ada tugas inspeksi.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <div class="p-4"><?php echo e($inspections->links()); ?></div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/shuawddh/Maintenance-X/resources/views/inspections/index.blade.php ENDPATH**/ ?>