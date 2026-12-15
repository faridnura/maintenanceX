<?php $__env->startSection('title', 'Rekap Downtime'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $fmt = fn ($s) => \App\Models\EquipmentDowntime::formatSeconds((int) $s);
    $card = 'padding:16px 18px;border:1px solid rgba(148,163,184,.4);border-radius:12px;';
?>

<div class="downtime-page">

    <nav class="downtime-breadcrumb" aria-label="Breadcrumb">
        <a href="<?php echo e(route('downtime.index')); ?>">Downtime Equipment</a>
        <span>/</span>
        <span class="current">Rekap</span>
    </nav>

    <header class="downtime-header">
        <div class="downtime-header-left">
            <div class="downtime-heading-text">
                <h1>Rekap Downtime — <?php echo e($label); ?></h1>
                <p>Dihitung berdasarkan waktu mulai downtime. Downtime yang masih berjalan dihitung sampai sekarang.</p>
            </div>
        </div>
    </header>

    
    <form method="GET" action="<?php echo e(route('downtime.recap')); ?>"
          style="display:flex;gap:10px;flex-wrap:wrap;align-items:flex-end;margin:16px 0 24px;">
        <div>
            <label style="display:block;font-size:12px;">Periode</label>
            <select name="period" class="form-control" id="periodSelect">
                <option value="monthly" <?php if($period === 'monthly'): echo 'selected'; endif; ?>>Bulanan</option>
                <option value="semester" <?php if($period === 'semester'): echo 'selected'; endif; ?>>Semesteran</option>
                <option value="yearly" <?php if($period === 'yearly'): echo 'selected'; endif; ?>>Tahunan</option>
            </select>
        </div>
        <div>
            <label style="display:block;font-size:12px;">Tahun</label>
            <input type="number" name="year" value="<?php echo e($year); ?>" min="2020" max="2100" class="form-control" style="width:100px;">
        </div>
        <div>
            <label style="display:block;font-size:12px;">Bulan (bulanan)</label>
            <select name="month" class="form-control">
                <?php $__currentLoopData = $monthNames; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $n => $name): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($n); ?>" <?php if($month === $n): echo 'selected'; endif; ?>><?php echo e($name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div>
            <label style="display:block;font-size:12px;">Semester (semesteran)</label>
            <select name="semester" class="form-control">
                <option value="1" <?php if($semester === 1): echo 'selected'; endif; ?>>Semester 1 (Jan–Jun)</option>
                <option value="2" <?php if($semester === 2): echo 'selected'; endif; ?>>Semester 2 (Jul–Des)</option>
            </select>
        </div>
        <div>
            <label style="display:block;font-size:12px;">Tingkat</label>
            <select name="severity" class="form-control">
                <option value="">Semua</option>
                <?php $__currentLoopData = \App\Models\EquipmentDowntime::SEVERITIES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $lab): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($key); ?>" <?php if(request('severity') === $key): echo 'selected'; endif; ?>><?php echo e($lab); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div>
            <label style="display:block;font-size:12px;">Equipment</label>
            <select name="equipment_id" class="form-control" style="max-width:220px;">
                <option value="">Semua</option>
                <?php $__currentLoopData = $equipments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $eq): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($eq->id); ?>" <?php if((string) request('equipment_id') === (string) $eq->id): echo 'selected'; endif; ?>><?php echo e($eq->equipment_code); ?> — <?php echo e($eq->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <button type="submit" class="btn-primary">Tampilkan</button>
    </form>

    
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:14px;margin-bottom:28px;">
        <div style="<?php echo e($card); ?>"><div style="font-size:12px;opacity:.65;">Jumlah kejadian</div><div style="font-size:26px;font-weight:700;"><?php echo e($totalCount); ?></div></div>
        <div style="<?php echo e($card); ?>"><div style="font-size:12px;opacity:.65;">Masih berjalan</div><div style="font-size:26px;font-weight:700;"><?php echo e($ongoing); ?></div></div>
        <div style="<?php echo e($card); ?>"><div style="font-size:12px;opacity:.65;">Total downtime</div><div style="font-size:18px;font-weight:700;"><?php echo e($fmt($totalSeconds)); ?></div></div>
        <div style="<?php echo e($card); ?>"><div style="font-size:12px;opacity:.65;">Rata-rata per kejadian</div><div style="font-size:18px;font-weight:700;"><?php echo e($fmt($avgSeconds)); ?></div></div>
    </div>

    
    <h3 style="margin:0 0 10px;">Berdasarkan Tingkat Kerusakan</h3>
    <div style="overflow-x:auto;margin-bottom:28px;">
        <table class="dt-data-table">
            <thead><tr><th>Tingkat</th><th>Kejadian</th><th>Total Downtime</th></tr></thead>
            <tbody>
                <?php $__currentLoopData = $bySeverity; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr><td><?php echo e($row['label']); ?></td><td><?php echo e($row['count']); ?></td><td><?php echo e($fmt($row['seconds'])); ?></td></tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>

    
    <?php if($period !== 'monthly'): ?>
        <h3 style="margin:0 0 10px;">Berdasarkan Bulan</h3>
        <div style="overflow-x:auto;margin-bottom:28px;">
            <table class="dt-data-table">
                <thead><tr><th>Bulan</th><th>Kejadian</th><th>Total Downtime</th></tr></thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $byMonth; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr><td><?php echo e($monthNames[$m]); ?></td><td><?php echo e($row['count']); ?></td><td><?php echo e($fmt($row['seconds'])); ?></td></tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="3">Tidak ada data pada periode ini.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    
    <h3 style="margin:0 0 10px;">Berdasarkan Mesin (urut downtime terlama)</h3>
    <div style="overflow-x:auto;">
        <table class="dt-data-table">
            <thead><tr><th>Kode</th><th>Equipment</th><th>Kejadian</th><th>Total Downtime</th></tr></thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $byEquipment; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr><td><?php echo e($row['code']); ?></td><td><?php echo e($row['name']); ?></td><td><?php echo e($row['count']); ?></td><td><?php echo e($fmt($row['seconds'])); ?></td></tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="4">Tidak ada data pada periode ini.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('css/downtime.css')); ?>">
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/shuawddh/Maintenance-X/resources/views/downtime/recap.blade.php ENDPATH**/ ?>