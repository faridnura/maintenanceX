<?php $__env->startSection('title', 'Dashboard Direktur - Maintenance X'); ?>

<?php $__env->startSection('page_title', 'Dashboard Direktur'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $rp    = fn ($v) => 'Rp ' . number_format((float) $v, 0, ',', '.');
    $short = fn ($v) => $v >= 1e9 ? round($v / 1e9, 1) . ' M' : ($v >= 1e6 ? round($v / 1e6, 1) . ' jt' : ($v >= 1e3 ? round($v / 1e3) . ' rb' : (string) round($v)));
    $hours = fn ($s) => number_format($s / 3600, 1, ',', '.');
    $box   = 'bg-white rounded-2xl border border-slate-200/80 shadow-sm';
    $in    = 'w-full px-3 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600';

    $kpis = [
        ['Total Mesin & Peralatan', number_format($totalEquipment), 'text-slate-800'],
        ['Kondisi Normal', number_format($normal), 'text-emerald-600'],
        ['Sedang Rusak / Perawatan', number_format($broken), 'text-rose-600'],
        ['Laporan Kerusakan', number_format($reportCount), 'text-slate-800'],
        ['Kejadian Downtime', number_format($downtimeCount), 'text-slate-800'],
        ['Total Downtime', $hours($downtimeSeconds) . ' jam', 'text-amber-600'],
        ['Total Biaya Perbaikan', $rp($cost['total']), 'text-slate-800'],
        ['Preventive Terlambat', number_format($pmOverdue->count()), $pmOverdue->count() ? 'text-rose-600' : 'text-emerald-600'],
    ];

    $columnCharts = [
        ['Downtime per ' . ($p['period'] === 'monthly' ? 'Minggu' : 'Bulan') . ' (jam)', $downtimeSeries, 'bg-amber-500', fn ($v) => $v > 0 ? number_format($v, 1, ',', '.') : ''],
        ['Biaya Perbaikan per ' . ($p['period'] === 'monthly' ? 'Minggu' : 'Bulan'), $costSeries, 'bg-blue-500', fn ($v) => $v > 0 ? $short($v) : ''],
    ];

    $severityColors = ['bg-sky-500', 'bg-amber-500', 'bg-rose-500', 'bg-slate-400'];
?>

<div class="space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-slate-800">Dashboard Direktur</h1>
        <p class="text-sm text-slate-500 mt-1">Kondisi maintenance perusahaan · <?php echo e($p['label']); ?></p>
    </div>

    
    <form method="GET" action="<?php echo e(route('director.dashboard')); ?>" class="<?php echo e($box); ?> p-4 grid grid-cols-2 md:grid-cols-5 gap-3 items-end">
        <div>
            <label class="block text-xs text-slate-500 mb-1">Periode</label>
            <select name="period" class="<?php echo e($in); ?>">
                <option value="yearly" <?php if($p['period'] === 'yearly'): echo 'selected'; endif; ?>>Tahunan</option>
                <option value="semester" <?php if($p['period'] === 'semester'): echo 'selected'; endif; ?>>Semesteran</option>
                <option value="monthly" <?php if($p['period'] === 'monthly'): echo 'selected'; endif; ?>>Bulanan</option>
            </select>
        </div>
        <div>
            <label class="block text-xs text-slate-500 mb-1">Tahun</label>
            <input type="number" name="year" value="<?php echo e($p['year']); ?>" min="2020" max="2100" class="<?php echo e($in); ?>">
        </div>
        <div>
            <label class="block text-xs text-slate-500 mb-1">Semester</label>
            <select name="semester" class="<?php echo e($in); ?>">
                <option value="1" <?php if($p['semester'] === 1): echo 'selected'; endif; ?>>1 (Jan–Jun)</option>
                <option value="2" <?php if($p['semester'] === 2): echo 'selected'; endif; ?>>2 (Jul–Des)</option>
            </select>
        </div>
        <div>
            <label class="block text-xs text-slate-500 mb-1">Bulan</label>
            <select name="month" class="<?php echo e($in); ?>">
                <?php $__currentLoopData = $monthNames; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $n => $name): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($n); ?>" <?php if($p['month'] === $n): echo 'selected'; endif; ?>><?php echo e($name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <button type="submit" class="px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white text-sm font-semibold rounded-xl">Tampilkan</button>
    </form>

    
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
        <?php $__currentLoopData = $kpis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$label, $value, $color]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="<?php echo e($box); ?> p-4">
                <div class="text-xs text-slate-500"><?php echo e($label); ?></div>
                <div class="mt-1 text-xl font-bold <?php echo e($color); ?> break-words"><?php echo e($value); ?></div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <?php if($inactive > 0): ?>
        <p class="text-xs text-slate-400 -mt-3"><?php echo e($inactive); ?> mesin berstatus nonaktif tidak dihitung sebagai normal maupun rusak.</p>
    <?php endif; ?>

    
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <?php $__currentLoopData = $columnCharts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$title, $series, $color, $fmt]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php $max = max($series ?: [0]); ?>
            <div class="<?php echo e($box); ?> p-5">
                <h2 class="font-bold text-slate-800 mb-4"><?php echo e($title); ?></h2>
                <div class="flex items-end gap-2 h-44">
                    <?php $__currentLoopData = $series; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="flex-1 min-w-0 h-full flex flex-col items-center justify-end">
                            <span class="text-[10px] text-slate-500 mb-1 whitespace-nowrap"><?php echo e($fmt($v)); ?></span>
                            <div class="w-full rounded-t-md <?php echo e($color); ?>" style="height: <?php echo e($max > 0 ? max($v > 0 ? 3 : 0, round($v / $max * 80)) : 0); ?>%"></div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <div class="flex gap-2 mt-2 border-t border-slate-100 pt-2">
                    <?php $__currentLoopData = $labels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <span class="flex-1 text-center text-[10px] text-slate-400"><?php echo e($label); ?></span>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        
        <div class="<?php echo e($box); ?> p-5">
            <h2 class="font-bold text-slate-800">Kerusakan per Kategori</h2>
            <p class="text-xs text-slate-400 mb-4">Berdasarkan tingkat kerusakan pada laporan downtime.</p>
            <?php $sevMax = max($bySeverity->max('count'), 1); ?>
            <div class="space-y-3">
                <?php $__currentLoopData = $bySeverity->values(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div>
                        <div class="flex justify-between text-sm"><span><?php echo e($row['label']); ?></span><span class="font-semibold"><?php echo e($row['count']); ?></span></div>
                        <div class="h-2.5 bg-slate-100 rounded-full mt-1 overflow-hidden">
                            <div class="h-full rounded-full <?php echo e($severityColors[$i] ?? 'bg-slate-400'); ?>" style="width: <?php echo e(round($row['count'] / $sevMax * 100)); ?>%"></div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>

        
        <div class="<?php echo e($box); ?> p-5">
            <h2 class="font-bold text-slate-800">Rekap Biaya Perbaikan</h2>
            <p class="text-xs text-slate-400 mb-4"><?php echo e($orderCount); ?> Work Order selesai.</p>
            <?php $costMax = max($cost['labor'], $cost['parts'], $cost['other'], 1); ?>
            <div class="space-y-3">
                <?php $__currentLoopData = [['Jasa teknisi', 'labor', 'bg-indigo-500'], ['Sparepart', 'parts', 'bg-emerald-500'], ['Biaya tambahan', 'other', 'bg-violet-500']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$lab, $key, $col]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div>
                        <div class="flex justify-between text-sm"><span><?php echo e($lab); ?></span><span class="font-semibold"><?php echo e($rp($cost[$key])); ?></span></div>
                        <div class="h-2.5 bg-slate-100 rounded-full mt-1 overflow-hidden">
                            <div class="h-full rounded-full <?php echo e($col); ?>" style="width: <?php echo e(round($cost[$key] / $costMax * 100)); ?>%"></div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <div class="flex justify-between text-sm pt-3 border-t border-slate-100"><span class="font-semibold">Total</span><span class="font-bold"><?php echo e($rp($cost['total'])); ?></span></div>
            </div>
        </div>

        
        <div class="<?php echo e($box); ?> p-5">
            <h2 class="font-bold text-slate-800">Status Preventive Maintenance</h2>
            <p class="text-xs text-slate-400 mb-4">Jadwal yang masih aktif.</p>
            <div class="grid grid-cols-2 gap-3">
                <?php $__currentLoopData = [
                    ['Terlambat', $pmOverdue->count(), 'bg-rose-50 text-rose-700'],
                    ['Segera (≤ 7 hari)', $pmDueSoon, 'bg-amber-50 text-amber-700'],
                    ['Terjadwal', $pmUpcoming, 'bg-emerald-50 text-emerald-700'],
                    ['Sedang dikerjakan', $pmInProgress, 'bg-blue-50 text-blue-700'],
                ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$lab, $n, $cls]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="rounded-xl p-3 <?php echo e($cls); ?>">
                        <div class="text-2xl font-bold"><?php echo e($n); ?></div>
                        <div class="text-xs"><?php echo e($lab); ?></div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <?php if($pmOverdue->isNotEmpty()): ?>
                <div class="mt-4 text-xs text-slate-500 space-y-1">
                    <div class="font-semibold text-slate-600">Paling terlambat:</div>
                    <?php $__currentLoopData = $pmOverdue->take(3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div><?php echo e($m->equipment?->name ?? '-'); ?> · <?php echo e($m->next_maintenance_date->format('d M Y')); ?></div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    
    <div class="<?php echo e($box); ?> overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100">
            <h2 class="font-bold text-slate-800">Mesin dengan Frekuensi Kerusakan Tertinggi</h2>
            <p class="text-xs text-slate-400 mt-0.5">Berdasarkan jumlah kejadian downtime pada periode ini.</p>
        </div>
        <table class="w-full text-sm">
            <thead class="bg-slate-50"><tr>
                <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Kode</th>
                <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Peralatan</th>
                <th class="px-4 py-3 text-right text-xs font-semibold uppercase text-slate-500">Kejadian</th>
                <th class="px-4 py-3 text-right text-xs font-semibold uppercase text-slate-500">Total Downtime</th>
            </tr></thead>
            <tbody class="divide-y divide-slate-100">
                <?php $__empty_1 = true; $__currentLoopData = $topEquipment; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="px-4 py-3 font-mono text-xs"><?php echo e($r['code']); ?></td>
                        <td class="px-4 py-3 font-medium text-slate-700"><?php echo e($r['name']); ?></td>
                        <td class="px-4 py-3 text-right"><?php echo e($r['count']); ?></td>
                        <td class="px-4 py-3 text-right whitespace-nowrap"><?php echo e($hours($r['seconds'])); ?> jam</td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="4" class="px-4 py-8 text-center text-slate-400">Belum ada downtime pada periode ini.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/shuawddh/Maintenance-X/resources/views/director/dashboard.blade.php ENDPATH**/ ?>