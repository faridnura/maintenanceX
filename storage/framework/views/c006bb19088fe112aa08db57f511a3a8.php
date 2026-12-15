<?php $__env->startSection('title', 'Dashboard Operator'); ?>
<?php $__env->startSection('page_title', 'Dashboard Operator'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">
    <div class="bg-teal-700 text-white rounded-2xl p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <span class="inline-block text-[10px] font-bold uppercase tracking-widest bg-white/15 px-2.5 py-1 rounded-full">Operator</span>
            <h2 class="text-xl sm:text-2xl font-bold mt-2">Laporan Kerusakan Peralatan</h2>
            <p class="text-sm text-white/80 mt-1">Laporkan peralatan yang bermasalah dan pantau penanganannya.</p>
        </div>
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('createReport', \App\Models\MaintenanceRequest::class)): ?>
            <a href="<?php echo e(route('reports.create')); ?>" class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 bg-white text-slate-800 hover:bg-slate-100 text-sm font-semibold rounded-xl transition">
                + Buat Laporan
            </a>
        <?php endif; ?>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
        <?php $__currentLoopData = [
            ['Total Laporan', $total, 'text-slate-900'],
            ['Perlu Info Anda', $needInfo, 'text-orange-600'],
            ['Sedang Diproses', $inProcess, 'text-blue-600'],
            ['Selesai', $completed, 'text-emerald-600'],
            ['Ditolak', $rejected, 'text-rose-600'],
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$label, $value, $color]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-sm">
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block"><?php echo e($label); ?></span>
                <div class="text-3xl font-extrabold mt-2 <?php echo e($color); ?>"><?php echo e($value); ?></div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-bold text-slate-800">Laporan Terbaru</h3>
            <a href="<?php echo e(route('reports.index')); ?>" class="text-xs font-semibold text-blue-600 hover:underline">Lihat semua</a>
        </div>
        <ul class="divide-y divide-slate-100">
            <?php $__empty_1 = true; $__currentLoopData = $latest; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <li>
                    <a href="<?php echo e(route('reports.show', $r)); ?>" class="flex flex-wrap items-center justify-between gap-2 px-5 py-3 hover:bg-slate-50">
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-slate-800"><?php echo e($r->report_number); ?> &middot; <?php echo e($r->equipment->name ?? '-'); ?></p>
                            <p class="text-xs text-slate-400"><?php echo e($r->created_at->format('d/m/Y H:i')); ?></p>
                        </div>
                        <?php echo $__env->make('partials.mr-badge', ['status' => $r->status], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    </a>
                </li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <li class="px-5 py-8 text-center text-sm text-slate-400">Belum ada laporan. Klik “Buat Laporan” untuk melaporkan kerusakan.</li>
            <?php endif; ?>
        </ul>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/shuawddh/Maintenance-X/resources/views/dashboard/operator.blade.php ENDPATH**/ ?>