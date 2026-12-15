<?php $__env->startSection('title', 'Antrean Laporan Kerusakan'); ?>
<?php $__env->startSection('page_title', 'Antrean Laporan Kerusakan'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-sm">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Laporan Masuk dari Operator</h2>
            <p class="text-xs text-slate-500 mt-0.5">Alur: Operator → <b>Admin</b> → Teknisi → Admin (validasi biaya) → Supervisor/Manager → Work Order.</p>
        </div>
        <div class="flex gap-2">
            <span class="px-3 py-2 rounded-xl bg-sky-50 text-sky-700 text-xs font-semibold"><?php echo e($pendingReview); ?> menunggu tinjauan</span>
            <a href="<?php echo e(route('cost-validation.index')); ?>" class="px-3 py-2 rounded-xl bg-violet-50 hover:bg-violet-100 text-violet-700 text-xs font-semibold">Validasi Biaya</a>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <form method="GET" class="p-4 sm:p-5 border-b border-slate-100 bg-slate-50/50 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-2">
            <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="No. laporan / alat..." class="lg:col-span-2 px-3.5 py-2 rounded-xl border border-slate-300 text-sm">
            <select name="status" class="px-3.5 py-2 rounded-xl border border-slate-300 text-sm">
                <option value="">Semua status</option>
                <?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($key); ?>" <?php if(request('status') === $key): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <select name="priority" class="px-3.5 py-2 rounded-xl border border-slate-300 text-sm">
                <option value="">Semua prioritas</option>
                <?php $__currentLoopData = ['LOW', 'MEDIUM', 'HIGH', 'CRITICAL']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($p); ?>" <?php if(request('priority') === $p): echo 'selected'; endif; ?>><?php echo e($p); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <input type="date" name="date_from" value="<?php echo e(request('date_from')); ?>" class="px-3.5 py-2 rounded-xl border border-slate-300 text-sm" aria-label="Dari tanggal">
            <input type="date" name="date_to" value="<?php echo e(request('date_to')); ?>" class="px-3.5 py-2 rounded-xl border border-slate-300 text-sm" aria-label="Sampai tanggal">
            <button class="sm:col-span-2 lg:col-span-6 lg:justify-self-end px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white text-sm font-semibold rounded-xl">Terapkan filter</button>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 text-xs text-slate-400 uppercase font-semibold border-b border-slate-100">
                    <tr>
                        <th class="py-3.5 px-5">No. Laporan</th><th class="py-3.5 px-5">Peralatan</th><th class="py-3.5 px-5">Pelapor</th>
                        <th class="py-3.5 px-5">Prioritas</th><th class="py-3.5 px-5">Status</th><th class="py-3.5 px-5">Teknisi</th><th class="py-3.5 px-5">Dikirim</th><th class="py-3.5 px-5"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php $__empty_1 = true; $__currentLoopData = $reports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-slate-50/80">
                            <td class="py-3.5 px-5 font-mono text-xs font-semibold text-slate-800"><?php echo e($r->report_number); ?></td>
                            <td class="py-3.5 px-5"><?php echo e($r->equipment->name ?? '-'); ?></td>
                            <td class="py-3.5 px-5"><?php echo e($r->reporter->username ?? '-'); ?></td>
                            <td class="py-3.5 px-5"><?php echo $__env->make('partials.wo-badge', ['priority' => $r->priority], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></td>
                            <td class="py-3.5 px-5"><?php echo $__env->make('partials.mr-badge', ['status' => $r->status], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></td>
                            <td class="py-3.5 px-5"><?php echo e($r->assignedTechnician->username ?? '-'); ?></td>
                            <td class="py-3.5 px-5 text-xs text-slate-400"><?php echo e($r->created_at->format('d/m/Y H:i')); ?></td>
                            <td class="py-3.5 px-5 text-right"><a href="<?php echo e(route('report-queue.show', $r)); ?>" class="text-blue-600 font-semibold hover:underline text-xs">Buka</a></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="8" class="py-10 text-center text-sm text-slate-400">Tidak ada laporan yang cocok.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <div class="p-4"><?php echo e($reports->links()); ?></div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/shuawddh/Maintenance-X/resources/views/report-queue/index.blade.php ENDPATH**/ ?>