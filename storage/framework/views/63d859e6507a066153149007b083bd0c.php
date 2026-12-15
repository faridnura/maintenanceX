<?php $__env->startSection('title', 'Laporan Kerusakan Saya'); ?>
<?php $__env->startSection('page_title', 'Laporan Kerusakan'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-sm">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Laporan Kerusakan Saya</h2>
            <p class="text-xs text-slate-500 mt-0.5">Pantau status laporan yang Anda kirim.</p>
        </div>
        <a href="<?php echo e(route('reports.create')); ?>" class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl transition">+ Buat Laporan</a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <form method="GET" class="p-4 sm:p-5 border-b border-slate-100 bg-slate-50/50 flex flex-col sm:flex-row gap-2">
            <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="Cari nomor laporan / peralatan..."
                   class="flex-1 px-3.5 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600">
            <select name="status" class="px-3.5 py-2 rounded-xl border border-slate-300 text-sm">
                <option value="">Semua status</option>
                <?php $__currentLoopData = \App\Services\MaintenanceWorkflow::LABELS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($key); ?>" <?php if(request('status') === $key): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <button class="px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white text-sm font-semibold rounded-xl">Filter</button>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 text-xs text-slate-400 uppercase font-semibold border-b border-slate-100">
                    <tr>
                        <th class="py-3.5 px-5">No. Laporan</th>
                        <th class="py-3.5 px-5">Peralatan</th>
                        <th class="py-3.5 px-5">Prioritas</th>
                        <th class="py-3.5 px-5">Status</th>
                        <th class="py-3.5 px-5">Dikirim</th>
                        <th class="py-3.5 px-5"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php $__empty_1 = true; $__currentLoopData = $reports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-slate-50/80">
                            <td class="py-3.5 px-5 font-mono text-xs font-semibold text-slate-800"><?php echo e($r->report_number); ?></td>
                            <td class="py-3.5 px-5"><?php echo e($r->equipment->name ?? '-'); ?></td>
                            <td class="py-3.5 px-5"><?php echo $__env->make('partials.wo-badge', ['priority' => $r->priority], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></td>
                            <td class="py-3.5 px-5"><?php echo $__env->make('partials.mr-badge', ['status' => $r->status], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></td>
                            <td class="py-3.5 px-5 text-xs text-slate-400"><?php echo e($r->created_at->format('d/m/Y H:i')); ?></td>
                            <td class="py-3.5 px-5 text-right"><a href="<?php echo e(route('reports.show', $r)); ?>" class="text-blue-600 font-semibold hover:underline text-xs">Detail</a></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="6" class="py-10 text-center text-sm text-slate-400">Belum ada laporan.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <div class="p-4"><?php echo e($reports->links()); ?></div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/shuawddh/Maintenance-X/resources/views/reports/index.blade.php ENDPATH**/ ?>