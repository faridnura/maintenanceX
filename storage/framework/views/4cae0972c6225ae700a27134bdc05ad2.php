
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Equipment - Maintenance X</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9px;
            color: #1e293b;
        }

        h2 {
            margin: 0 0 5px;
            font-size: 18px;
            color: #0f172a;
        }

        .subtitle {
            color: #64748b;
            margin-bottom: 15px;
        }

        .info {
            margin-bottom: 12px;
            line-height: 1.6;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #e2e8f0;
            color: #0f172a;
            font-weight: bold;
            text-align: left;
        }

        th, td {
            border: 1px solid #cbd5e1;
            padding: 6px;
            vertical-align: top;
        }

        tr:nth-child(even) {
            background: #f8fafc;
        }

        .footer {
            margin-top: 15px;
            color: #64748b;
            font-size: 8px;
        }

        .text-center {
            text-align: center;
        }

        .nowrap {
            white-space: nowrap;
        }
    </style>
</head>
<body>

    <h2>Daftar Equipment</h2>
    <div class="subtitle">Maintenance X - Equipment Management System</div>

    <div class="info">
        <strong>Tanggal Export:</strong>
        <?php echo e($printedAt->format('d-m-Y H:i')); ?><br>

        <strong>Pencarian:</strong>
        <?php echo e($search ?: 'Semua data'); ?><br>

        <strong>Kelompok:</strong>
        <?php echo e($group ?: 'Semua kelompok'); ?><br>

        <strong>Total Equipment:</strong>
        <?php echo e($equipment->count()); ?>

    </div>

    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Kode</th>
                <th>Nama Equipment</th>
                <th>Kelompok</th>
                <th>Spesifikasi</th>
                <th>Lokasi</th>
                <th>Tahun</th>
                <th>Kondisi</th>
                <th>Qty</th>
                <th>Estimasi Nilai</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $equipment; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td class="text-center"><?php echo e($index + 1); ?></td>
                    <td class="nowrap"><?php echo e($e->equipment_code); ?></td>
                    <td><?php echo e($e->name); ?></td>
                    <td><?php echo e($e->asset_group ?: '-'); ?></td>
                    <td><?php echo e($e->specification ?: '-'); ?></td>
                    <td><?php echo e($e->location ?: '-'); ?></td>
                    <td class="text-center"><?php echo e($e->year_acquired ?: '-'); ?></td>
                    <td class="text-center">
                        <?php echo e($e->condition_rate !== null
                            ? number_format((float) $e->condition_rate * 100, 0) . '%'
                            : '-'); ?>

                    </td>
                    <td class="text-center"><?php echo e($e->quantity ?? '-'); ?></td>
                    <td class="nowrap">
                        <?php echo e($e->estimated_value !== null
                            ? 'Rp ' . number_format((float) $e->estimated_value, 0, ',', '.')
                            : '-'); ?>

                    </td>
                    <td><?php echo e($e->status); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="11" class="text-center">
                        Tidak ada data equipment.
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="footer">
        Dokumen ini dibuat secara otomatis oleh Maintenance X.
    </div>

</body>
</html>
<?php /**PATH /home/shuawddh/Maintenance-X/resources/views/equipment/pdf.blade.php ENDPATH**/ ?>