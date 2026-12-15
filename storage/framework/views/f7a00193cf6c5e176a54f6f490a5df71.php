<?php $__env->startSection('title', 'Pengaturan Alur - Maintenance X'); ?>

<?php $__env->startSection('page_title', 'Pengaturan Alur'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $rp  = fn ($v) => 'Rp ' . number_format((float) $v, 0, ',', '.');
    $box = 'bg-white rounded-2xl border border-slate-200/80 shadow-sm';
    $in  = 'w-full px-3 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600 disabled:bg-slate-50 disabled:text-slate-400';
    $active = $fast > 0 || $supervisor > 0;
?>

<div class="space-y-6 max-w-4xl">

    <div>
        <h1 class="text-2xl font-bold text-slate-800">Pengaturan Alur Persetujuan</h1>
        <p class="text-sm text-slate-500 mt-1">Batas biaya yang menentukan siapa yang perlu menyetujui laporan kerusakan dari Operator.</p>
    </div>

    <?php $__currentLoopData = ['success' => 'emerald', 'error' => 'rose']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $color): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php if(session($key)): ?>
            <div class="bg-<?php echo e($color); ?>-50 border border-<?php echo e($color); ?>-200 text-<?php echo e($color); ?>-700 rounded-xl px-4 py-3 text-sm"><?php echo e(session($key)); ?></div>
        <?php endif; ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    
    <div class="<?php echo e($box); ?> p-5">
        <div class="flex items-center gap-2 mb-3">
            <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold <?php echo e($active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600'); ?>">
                <?php echo e($active ? 'Aktif' : 'Belum aktif'); ?>

            </span>
            <h2 class="font-bold text-slate-800">Aturan yang berlaku sekarang</h2>
        </div>

        <?php if(! $active): ?>
            <p class="text-sm text-slate-600">Batas biaya belum diisi, jadi semua laporan memakai alur lengkap: Supervisor lalu Manager.</p>
        <?php else: ?>
            <ul class="text-sm text-slate-600 space-y-2 list-disc pl-5">
                <?php if($fast > 0): ?>
                    <li><strong>Jalur cepat:</strong> kerusakan <strong>Ringan</strong> dengan estimasi sampai <strong><?php echo e($rp($fast)); ?></strong> disetujui otomatis setelah validasi biaya Admin.</li>
                <?php endif; ?>
                <?php if($supervisor > 0): ?>
                    <li><strong>Cukup Supervisor:</strong> estimasi sampai <strong><?php echo e($rp($supervisor)); ?></strong> (bukan kerusakan Berat) disetujui Supervisor tanpa Manager.</li>
                <?php endif; ?>
                <li>Di atas batas itu, kerusakan <strong>Berat</strong>, dan laporan tanpa inspeksi tetap memakai alur lengkap.</li>
            </ul>
        <?php endif; ?>
    </div>

    
    <form method="POST" action="<?php echo e(route('settings.maintenance.update')); ?>" class="<?php echo e($box); ?> p-5 space-y-5">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1" for="fast">Batas jalur cepat (Rp)</label>
                <input id="fast" type="number" name="fast_track_max_cost" min="0" step="any" value="<?php echo e(old('fast_track_max_cost', $fast > 0 ? $fast : '')); ?>" placeholder="kosong = nonaktif" <?php if(! $canEdit): echo 'disabled'; endif; ?> class="<?php echo e($in); ?>">
                <p class="text-xs text-slate-400 mt-1">Kerusakan Ringan di bawah angka ini disetujui otomatis.</p>
                <?php $__errorArgs = ['fast_track_max_cost'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-xs text-rose-600 mt-1"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1" for="sup">Batas persetujuan Supervisor (Rp)</label>
                <input id="sup" type="number" name="supervisor_only_max_cost" min="0" step="any" value="<?php echo e(old('supervisor_only_max_cost', $supervisor > 0 ? $supervisor : '')); ?>" placeholder="kosong = nonaktif" <?php if(! $canEdit): echo 'disabled'; endif; ?> class="<?php echo e($in); ?>">
                <p class="text-xs text-slate-400 mt-1">Di bawah angka ini cukup Supervisor. Harus sama atau lebih besar dari batas jalur cepat.</p>
                <?php $__errorArgs = ['supervisor_only_max_cost'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-xs text-rose-600 mt-1"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
        </div>

        <?php if($canEdit): ?>
            <button type="submit" class="px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl">Simpan Pengaturan</button>
        <?php else: ?>
            <p class="text-sm text-slate-400">Anda hanya dapat melihat pengaturan ini. Perubahan dilakukan oleh Superadmin, Admin, atau Manager.</p>
        <?php endif; ?>
    </form>

    
    <div class="<?php echo e($box); ?> overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100">
            <h2 class="font-bold text-slate-800">Pengawasan: persetujuan tanpa Manager</h2>
            <p class="text-xs text-slate-400 mt-0.5">
                Bulan ini:
                <?php $__currentLoopData = $events; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php echo e($label); ?> <strong><?php echo e($monthCounts[$key] ?? 0); ?></strong><?php echo e(! $loop->last ? ' · ' : ''); ?>

                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </p>
        </div>
        <table class="w-full text-sm">
            <thead class="bg-slate-50"><tr>
                <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Waktu</th>
                <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Laporan</th>
                <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Peralatan</th>
                <th class="px-4 py-3 text-right text-xs font-semibold uppercase text-slate-500">Estimasi</th>
                <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Jalur</th>
            </tr></thead>
            <tbody class="divide-y divide-slate-100">
                <?php $__empty_1 = true; $__currentLoopData = $recent; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $h): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php $mr = $requests[$h->maintenance_request_id] ?? null; ?>
                    <tr>
                        <td class="px-4 py-3 whitespace-nowrap text-slate-500"><?php echo e($h->created_at?->format('d M Y H:i')); ?></td>
                        <td class="px-4 py-3 font-mono text-xs"><?php echo e($mr?->report_number ?? '#' . $h->maintenance_request_id); ?></td>
                        <td class="px-4 py-3"><?php echo e($mr?->equipment?->name ?? '-'); ?></td>
                        <td class="px-4 py-3 text-right whitespace-nowrap"><?php echo e(isset($costs[$h->maintenance_request_id]) ? $rp($costs[$h->maintenance_request_id]) : '-'); ?></td>
                        <td class="px-4 py-3"><?php echo e($events[$h->event] ?? $h->event); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="5" class="px-4 py-8 text-center text-slate-400">Belum ada laporan yang disetujui lewat jalur ini.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\nurar\OneDrive\Dokumen\project\maintenanceX\resources\views/settings/maintenance.blade.php ENDPATH**/ ?>