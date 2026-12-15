<?php $__env->startSection('title', 'Rekap Biaya & Perbaikan'); ?>

<?php $__env->startSection('page_title', 'Rekap Biaya & Perbaikan'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $rp  = fn ($v) => 'Rp ' . number_format((float) $v, 0, ',', '.');
    $box = 'bg-white rounded-2xl border border-slate-200/80 shadow-sm';
    $th  = 'px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500';
    $thr = 'px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500';
    $in  = 'w-full px-3 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600';
    $diff = $estimate > 0 ? $total - $estimate : null;
?>

<div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Rekap Biaya &amp; Perbaikan</h1>
            <p class="text-sm text-slate-500 mt-1"><?php echo e($p['label']); ?> · hanya Work Order berstatus selesai, dihitung dari waktu selesai pengerjaan.</p>
        </div>
        <a href="<?php echo e(request()->fullUrlWithQuery(['export' => 'csv'])); ?>"
           class="inline-flex items-center justify-center px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-xl transition">
            Unduh CSV (untuk pivot Excel)
        </a>
    </div>

    
    <form method="GET" action="<?php echo e(route('history.recap')); ?>" class="<?php echo e($box); ?> p-4 grid grid-cols-2 md:grid-cols-4 lg:grid-cols-8 gap-3 items-end">
        <div>
            <label class="block text-xs text-slate-500 mb-1">Periode</label>
            <select name="period" class="<?php echo e($in); ?>">
                <option value="monthly" <?php if($p['period'] === 'monthly'): echo 'selected'; endif; ?>>Bulanan</option>
                <option value="semester" <?php if($p['period'] === 'semester'): echo 'selected'; endif; ?>>Semesteran</option>
                <option value="yearly" <?php if($p['period'] === 'yearly'): echo 'selected'; endif; ?>>Tahunan</option>
            </select>
        </div>
        <div>
            <label class="block text-xs text-slate-500 mb-1">Tahun</label>
            <input type="number" name="year" value="<?php echo e($p['year']); ?>" min="2020" max="2100" class="<?php echo e($in); ?>">
        </div>
        <div>
            <label class="block text-xs text-slate-500 mb-1">Bulan</label>
            <select name="month" class="<?php echo e($in); ?>">
                <?php $__currentLoopData = $monthNames; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $n => $name): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($n); ?>" <?php if($p['month'] === $n): echo 'selected'; endif; ?>><?php echo e($name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div>
            <label class="block text-xs text-slate-500 mb-1">Semester</label>
            <select name="semester" class="<?php echo e($in); ?>">
                <option value="1" <?php if($p['semester'] === 1): echo 'selected'; endif; ?>>1 (Jan–Jun)</option>
                <option value="2" <?php if($p['semester'] === 2): echo 'selected'; endif; ?>>2 (Jul–Des)</option>
            </select>
        </div>
        <div>
            <label class="block text-xs text-slate-500 mb-1">Jenis</label>
            <select name="maintenance_type" class="<?php echo e($in); ?>">
                <option value="">Semua</option>
                <?php $__currentLoopData = $types; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $lab): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($k); ?>" <?php if(request('maintenance_type') === $k): echo 'selected'; endif; ?>><?php echo e($lab); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div>
            <label class="block text-xs text-slate-500 mb-1">Tingkat kerusakan</label>
            <select name="damage_level" class="<?php echo e($in); ?>">
                <option value="">Semua</option>
                <?php $__currentLoopData = $levels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $lab): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($k); ?>" <?php if(request('damage_level') === $k): echo 'selected'; endif; ?>><?php echo e($lab); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div>
            <label class="block text-xs text-slate-500 mb-1">Peralatan</label>
            <select name="equipment_id" class="<?php echo e($in); ?>">
                <option value="">Semua</option>
                <?php $__currentLoopData = $equipments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $eq): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($eq->id); ?>" <?php if((string) request('equipment_id') === (string) $eq->id): echo 'selected'; endif; ?>><?php echo e($eq->equipment_code); ?> — <?php echo e($eq->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <button type="submit" class="px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white text-sm font-semibold rounded-xl">Tampilkan</button>
    </form>

    
    <div class="grid grid-cols-2 lg:grid-cols-6 gap-3">
        <?php $__currentLoopData = [
            ['Jumlah perbaikan', $count],
            ['Total biaya aktual', $rp($total)],
            ['Biaya jasa teknisi', $rp($labor)],
            ['Biaya sparepart', $rp($parts)],
            ['Biaya tambahan', $rp($other)],
            ['Selisih vs estimasi', $diff === null ? '-' : (($diff > 0 ? '+' : '') . $rp($diff))],
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$lab, $val]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="<?php echo e($box); ?> p-4">
                <div class="text-xs text-slate-500"><?php echo e($lab); ?></div>
                <div class="mt-1 text-lg font-bold text-slate-800 break-words"><?php echo e($val); ?></div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    
    <div class="<?php echo e($box); ?> overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100"><h2 class="font-bold text-slate-800">Berdasarkan Mesin <span class="font-normal text-slate-400">(urut jumlah perbaikan)</span></h2></div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50"><tr>
                    <th class="<?php echo e($th); ?>">Kode</th><th class="<?php echo e($th); ?>">Peralatan</th><th class="<?php echo e($thr); ?>">Perbaikan</th>
                    <th class="<?php echo e($thr); ?>">Jasa</th><th class="<?php echo e($thr); ?>">Sparepart</th><th class="<?php echo e($thr); ?>">Tambahan</th><th class="<?php echo e($thr); ?>">Total</th>
                </tr></thead>
                <tbody class="divide-y divide-slate-100">
                    <?php $__empty_1 = true; $__currentLoopData = $byEquipment; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td class="px-4 py-3 font-mono text-xs"><?php echo e($r['code']); ?></td>
                            <td class="px-4 py-3 font-medium text-slate-700"><?php echo e($r['name']); ?></td>
                            <td class="px-4 py-3 text-right"><?php echo e($r['count']); ?></td>
                            <td class="px-4 py-3 text-right whitespace-nowrap"><?php echo e($rp($r['labor'])); ?></td>
                            <td class="px-4 py-3 text-right whitespace-nowrap"><?php echo e($rp($r['parts'])); ?></td>
                            <td class="px-4 py-3 text-right whitespace-nowrap"><?php echo e($rp($r['other'])); ?></td>
                            <td class="px-4 py-3 text-right font-semibold whitespace-nowrap"><?php echo e($rp($r['total'])); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="7" class="px-4 py-8 text-center text-slate-400">Belum ada Work Order selesai pada periode ini.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <?php $__currentLoopData = [['Berdasarkan Tingkat Kerusakan', $byLevel], ['Berdasarkan Jenis Maintenance', $byType]]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$title, $data]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="<?php echo e($box); ?> overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-100"><h2 class="font-bold text-slate-800"><?php echo e($title); ?></h2></div>
                <table class="w-full text-sm">
                    <thead class="bg-slate-50"><tr><th class="<?php echo e($th); ?>">Kategori</th><th class="<?php echo e($thr); ?>">Perbaikan</th><th class="<?php echo e($thr); ?>">Total Biaya</th></tr></thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr><td class="px-4 py-3"><?php echo e($r['label']); ?></td><td class="px-4 py-3 text-right"><?php echo e($r['count']); ?></td><td class="px-4 py-3 text-right whitespace-nowrap"><?php echo e($rp($r['total'])); ?></td></tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    
    <?php if($p['period'] !== 'monthly'): ?>
        <div class="<?php echo e($box); ?> overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100"><h2 class="font-bold text-slate-800">Berdasarkan Bulan</h2></div>
            <table class="w-full text-sm">
                <thead class="bg-slate-50"><tr><th class="<?php echo e($th); ?>">Bulan</th><th class="<?php echo e($thr); ?>">Perbaikan</th><th class="<?php echo e($thr); ?>">Total Biaya</th></tr></thead>
                <tbody class="divide-y divide-slate-100">
                    <?php $__empty_1 = true; $__currentLoopData = $byMonth; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m => $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr><td class="px-4 py-3"><?php echo e($monthNames[$m]); ?></td><td class="px-4 py-3 text-right"><?php echo e($r['count']); ?></td><td class="px-4 py-3 text-right whitespace-nowrap"><?php echo e($rp($r['total'])); ?></td></tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="3" class="px-4 py-6 text-center text-slate-400">Tidak ada data.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="<?php echo e($box); ?> overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100">
                <h2 class="font-bold text-slate-800">Kerusakan Paling Sering</h2>
                <p class="text-xs text-slate-400 mt-0.5">Dikelompokkan dari isian "komponen rusak" pada inspeksi. Penulisan yang sama dihitung satu.</p>
            </div>
            <table class="w-full text-sm">
                <thead class="bg-slate-50"><tr><th class="<?php echo e($th); ?>">Komponen / jenis</th><th class="<?php echo e($thr); ?>">Kejadian</th></tr></thead>
                <tbody class="divide-y divide-slate-100">
                    <?php $__empty_1 = true; $__currentLoopData = $components; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $name => $n): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr><td class="px-4 py-3"><?php echo e(ucfirst($name)); ?></td><td class="px-4 py-3 text-right"><?php echo e($n); ?></td></tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="2" class="px-4 py-6 text-center text-slate-400">Tidak ada data.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="<?php echo e($box); ?> overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100">
                <h2 class="font-bold text-slate-800">Penggunaan Sparepart</h2>
                <p class="text-xs text-slate-400 mt-0.5">Pemakaian aktual pada Work Order selesai (15 teratas).</p>
            </div>
            <table class="w-full text-sm">
                <thead class="bg-slate-50"><tr><th class="<?php echo e($th); ?>">Sparepart</th><th class="<?php echo e($thr); ?>">Jumlah</th><th class="<?php echo e($thr); ?>">Di WO</th></tr></thead>
                <tbody class="divide-y divide-slate-100">
                    <?php $__empty_1 = true; $__currentLoopData = $spareparts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr><td class="px-4 py-3"><?php echo e($s['name']); ?> <span class="text-xs text-slate-400"><?php echo e($s['code']); ?></span></td><td class="px-4 py-3 text-right"><?php echo e($s['qty']); ?></td><td class="px-4 py-3 text-right"><?php echo e($s['orders']); ?></td></tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="3" class="px-4 py-6 text-center text-slate-400">Tidak ada pemakaian sparepart.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    
    <div class="<?php echo e($box); ?> overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100">
            <h2 class="font-bold text-slate-800">Daftar Perbaikan</h2>
            <?php if($listTotal > 100): ?>
                <p class="text-xs text-slate-400 mt-0.5">Menampilkan 100 dari <?php echo e($listTotal); ?>. Unduh CSV untuk daftar lengkap.</p>
            <?php endif; ?>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50"><tr>
                    <th class="<?php echo e($th); ?>">No WO</th><th class="<?php echo e($th); ?>">Selesai</th><th class="<?php echo e($th); ?>">Peralatan</th>
                    <th class="<?php echo e($th); ?>">Jenis</th><th class="<?php echo e($th); ?>">Tingkat</th><th class="<?php echo e($th); ?>">Sparepart</th><th class="<?php echo e($thr); ?>">Total</th>
                </tr></thead>
                <tbody class="divide-y divide-slate-100">
                    <?php $__empty_1 = true; $__currentLoopData = $list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td class="px-4 py-3 font-mono text-xs whitespace-nowrap"><?php echo e($r['wo']->wo_number); ?></td>
                            <td class="px-4 py-3 whitespace-nowrap"><?php echo e($r['wo']->actual_end?->format('d M Y H:i')); ?></td>
                            <td class="px-4 py-3"><?php echo e($r['wo']->equipment?->name ?? '-'); ?></td>
                            <td class="px-4 py-3"><?php echo e($types[$r['wo']->maintenance_type] ?? $r['wo']->maintenance_type); ?></td>
                            <td class="px-4 py-3"><?php echo e($levels[$r['level']] ?? '-'); ?></td>
                            <td class="px-4 py-3 text-slate-500"><?php echo e($r['spareparts'] ?: '-'); ?></td>
                            <td class="px-4 py-3 text-right font-semibold whitespace-nowrap"><?php echo e($rp($r['costs']['total'])); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="7" class="px-4 py-8 text-center text-slate-400">Belum ada data.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/shuawddh/Maintenance-X/resources/views/history/recap.blade.php ENDPATH**/ ?>