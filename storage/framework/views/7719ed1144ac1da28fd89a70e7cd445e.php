<?php $__env->startSection('title', 'Atur Sesi Preventive - Maintenance X'); ?>

<?php $__env->startSection('page_title', 'Atur Sesi Preventive'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $box   = 'bg-white rounded-2xl border border-slate-200/80 shadow-sm';
    $in    = 'w-full px-3 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600';
    $th    = 'px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500';
    $techs = collect(old('technicians', $input['technicians']))->map(fn ($v) => (int) $v)->all();
?>

<div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Atur Sesi Preventive</h1>
            <p class="text-sm text-slate-500 mt-1">Bagi mesin yang jatuh tempo pada tanggal yang sama ke beberapa sesi sesuai teknisi yang tersedia.</p>
        </div>
        <a href="<?php echo e(route('maintenance.preventive.index')); ?>" class="inline-flex items-center justify-center px-4 py-2.5 bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 text-sm font-semibold rounded-xl">Kembali ke Jadwal</a>
    </div>

    <?php $__currentLoopData = ['success' => 'emerald', 'warning' => 'amber', 'error' => 'rose']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $color): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php if(session($key)): ?>
            <div class="bg-<?php echo e($color); ?>-50 border border-<?php echo e($color); ?>-200 text-<?php echo e($color); ?>-700 rounded-xl px-4 py-3 text-sm"><?php echo e(session($key)); ?></div>
        <?php endif; ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    <?php if($errors->any()): ?>
        <div class="bg-rose-50 border border-rose-200 text-rose-700 rounded-xl px-4 py-3 text-sm">
            <ul class="list-disc pl-5 space-y-0.5"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($e); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul>
        </div>
    <?php endif; ?>

    
    <form method="POST" action="<?php echo e(route('maintenance.preventive.sessions.store')); ?>" class="<?php echo e($box); ?> p-5 space-y-5">
        <?php echo csrf_field(); ?>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div>
                <label class="block text-xs text-slate-500 mb-1">Tanggal jadwal</label>
                <input type="date" name="date" value="<?php echo e(old('date', $input['date'])); ?>" required class="<?php echo e($in); ?>">
            </div>
            <div>
                <label class="block text-xs text-slate-500 mb-1">Kapasitas per teknisi per sesi (mesin)</label>
                <input type="number" name="capacity" min="1" max="20" value="<?php echo e(old('capacity', $input['capacity'])); ?>" required class="<?php echo e($in); ?>">
            </div>
            <div>
                <label class="block text-xs text-slate-500 mb-1">Sesi pertama mulai</label>
                <input type="time" name="start_time" value="<?php echo e(old('start_time', $input['start_time'])); ?>" required class="<?php echo e($in); ?>">
            </div>
            <div>
                <label class="block text-xs text-slate-500 mb-1">Lama tiap sesi (menit)</label>
                <input type="number" name="session_minutes" min="15" max="600" value="<?php echo e(old('session_minutes', $input['session_minutes'])); ?>" required class="<?php echo e($in); ?>">
            </div>
        </div>

        <div>
            <div class="text-xs text-slate-500 mb-2">Teknisi yang tersedia pada tanggal ini</div>
            <div class="flex flex-wrap gap-2">
                <?php $__empty_1 = true; $__currentLoopData = $technicians; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tech): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <label class="inline-flex items-center gap-2 px-3 py-2 rounded-xl border border-slate-200 text-sm cursor-pointer hover:bg-slate-50">
                        <input type="checkbox" name="technicians[]" value="<?php echo e($tech->id); ?>" <?php if(in_array($tech->id, $techs, true)): echo 'checked'; endif; ?>>
                        <?php echo e($tech->username); ?>

                    </label>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <span class="text-sm text-slate-400">Belum ada user dengan role Engineer / Technician.</span>
                <?php endif; ?>
            </div>
        </div>

        <label class="inline-flex items-center gap-2 text-sm text-slate-600">
            <input type="checkbox" name="include_overdue" value="1" <?php if(old('include_overdue', $input['include_overdue'])): echo 'checked'; endif; ?>>
            Sertakan jadwal yang sudah terlambat (jatuh tempo sebelum tanggal ini)
        </label>

        <div class="flex flex-wrap items-center gap-3">
            <button type="submit" name="action" value="preview" class="px-4 py-2.5 bg-slate-800 hover:bg-slate-900 text-white text-sm font-semibold rounded-xl">Hitung Usulan</button>
            <?php if($plan && $plan->isNotEmpty()): ?>
                <button type="submit" name="action" value="save" class="px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-xl"
                        onclick="return confirm('Simpan pembagian sesi ini? Teknisi akan menerima notifikasi.')">Simpan Jadwal Sesi</button>
            <?php endif; ?>
            <span class="text-sm text-slate-500"><?php echo e($candidateCount); ?> jadwal dapat dibagi pada pengaturan ini.</span>
        </div>
    </form>

    
    <?php if($plan): ?>
        <div class="<?php echo e($box); ?> overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100">
                <h2 class="font-bold text-slate-800">Usulan Pembagian</h2>
                <?php if($plan->isEmpty()): ?>
                    <p class="text-sm text-slate-400 mt-1">Tidak ada jadwal yang jatuh tempo pada tanggal ini.</p>
                <?php else: ?>
                    <p class="text-xs text-slate-400 mt-1"><?php echo e($plan->count()); ?> mesin dibagi ke <?php echo e($plan->max('session')); ?> sesi. "Simpan Jadwal Sesi" memakai pengaturan di atas.</p>
                <?php endif; ?>
            </div>

            <?php $__currentLoopData = $plan->groupBy('session'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $session => $rows): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="px-5 py-3 bg-slate-50 text-sm font-semibold text-slate-700 border-y border-slate-100">
                    Sesi <?php echo e($session); ?> · <?php echo e($rows->first()['time']); ?>–<?php echo e($rows->first()['end']); ?>

                </div>
                <table class="w-full text-sm">
                    <tbody class="divide-y divide-slate-100">
                        <?php $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td class="px-5 py-3 w-40 font-medium text-slate-700"><?php echo e($r['tech']->username); ?></td>
                                <td class="px-4 py-3"><?php echo e($r['pm']->equipment?->name ?? '-'); ?> <span class="text-xs text-slate-400 font-mono"><?php echo e($r['pm']->equipment?->equipment_code); ?></span></td>
                                <td class="px-4 py-3 text-slate-500"><?php echo e($r['pm']->title); ?></td>
                                <td class="px-4 py-3 text-xs text-slate-400 whitespace-nowrap"><?php echo e($r['pm']->next_maintenance_date->format('d M Y')); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            <?php if($plan->isNotEmpty() && $plan->max('session') > 6): ?>
                <p class="px-5 py-3 text-xs text-amber-600">Sesi cukup banyak. Tambah teknisi atau naikkan kapasitas bila perlu.</p>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    
    <div class="<?php echo e($box); ?> overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100"><h2 class="font-bold text-slate-800">Sesi Tersimpan pada Tanggal Ini</h2></div>
        <table class="w-full text-sm">
            <thead class="bg-slate-50"><tr><th class="<?php echo e($th); ?>">Sesi</th><th class="<?php echo e($th); ?>">Teknisi</th><th class="<?php echo e($th); ?>">Equipment</th><th class="<?php echo e($th); ?>">Pekerjaan</th></tr></thead>
            <tbody class="divide-y divide-slate-100">
                <?php $__empty_1 = true; $__currentLoopData = $saved; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pm): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="px-4 py-3 whitespace-nowrap"><?php echo e($pm->session_label); ?></td>
                        <td class="px-4 py-3"><?php echo e($pm->sessionTechnician?->username ?? '-'); ?></td>
                        <td class="px-4 py-3"><?php echo e($pm->equipment?->name ?? '-'); ?></td>
                        <td class="px-4 py-3 text-slate-500"><?php echo e($pm->title); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="4" class="px-4 py-8 text-center text-slate-400">Belum ada pembagian sesi tersimpan.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/shuawddh/Maintenance-X/resources/views/preventive/sessions.blade.php ENDPATH**/ ?>