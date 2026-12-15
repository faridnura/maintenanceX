

<?php $__env->startSection('title', 'Manajemen Sparepart'); ?>

<?php $__env->startSection('content'); ?>
<div class="p-4 sm:p-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Manajemen Sparepart & Suku Cadang</h1>
            <p class="text-gray-500 text-sm">Kelola ketersediaan stok komponen perbaikan.</p>
        </div>
        <button onclick="document.getElementById('addSparepartModal').classList.remove('hidden')" class="bg-blue-600 text-white px-4 py-2.5 rounded-lg hover:bg-blue-700 font-medium text-sm transition">
            + Tambah Sparepart
        </button>
    </div>

    <!-- Alert Notifikasi -->
    <?php if(session('success')): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-4 text-sm">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <!-- Pencarian & Filter -->
    <form method="GET" action="<?php echo e(route('spareparts.index')); ?>" class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm flex flex-col sm:flex-row gap-3 mb-4">
        <input type="text" name="q" value="<?php echo e(request('q')); ?>" placeholder="Cari kode atau nama sparepart..." class="flex-1 border rounded-lg px-3 py-2 text-sm focus:ring-blue-500">
        <select name="criticality" class="border rounded-lg px-3 py-2 text-sm">
            <option value="">Semua tingkat</option>
            <?php $__currentLoopData = ['CRITICAL' => 'Critical', 'MAJOR' => 'Major', 'MINOR' => 'Minor']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val => $lab): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($val); ?>" <?php if(request('criticality') === $val): echo 'selected'; endif; ?>><?php echo e($lab); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded-lg text-sm font-medium">Cari</button>
        <?php if(request('q') || request('criticality')): ?>
            <a href="<?php echo e(route('spareparts.index')); ?>" class="px-3 py-2 text-sm text-gray-500 hover:text-gray-800 text-center">Reset</a>
        <?php endif; ?>
    </form>

    <!-- Tabel Data Sparepart -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm text-left whitespace-nowrap">
                <thead class="bg-gray-50 text-gray-600 font-semibold uppercase text-xs">
                    <tr>
                        <th class="px-6 py-3">Kode</th>
                        <th class="px-6 py-3">Nama Sparepart</th>
                        <th class="px-6 py-3">Kategori</th>
                        <th class="px-6 py-3">Tingkat</th>
                        <th class="px-6 py-3">Stok</th>
                        <th class="px-6 py-3">Harga Satuan</th>
                        <th class="px-6 py-3">Status Stok</th>
                        <th class="px-6 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php $__empty_1 = true; $__currentLoopData = $spareparts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 font-mono text-blue-600 font-semibold"><?php echo e($item->code); ?></td>
                        <td class="px-6 py-4 font-medium text-gray-900"><?php echo e($item->name); ?></td>
                        <td class="px-6 py-4 text-gray-500"><?php echo e($item->category ?? '-'); ?></td>
                        <td class="px-6 py-4">
                            <?php
                                $crit = [
                                    'CRITICAL' => ['Critical', 'bg-red-100 text-red-700'],
                                    'MAJOR'    => ['Major', 'bg-amber-100 text-amber-700'],
                                    'MINOR'    => ['Minor', 'bg-sky-100 text-sky-700'],
                                ][$item->criticality] ?? null;
                            ?>
                            <?php if($crit): ?>
                                <span class="<?php echo e($crit[1]); ?> text-xs px-2.5 py-1 rounded-full font-medium"><?php echo e($crit[0]); ?></span>
                            <?php else: ?>
                                <span class="text-gray-400">-</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4 font-bold text-gray-800"><?php echo e($item->stock); ?> <?php echo e($item->unit); ?></td>
                        <td class="px-6 py-4">Rp <?php echo e(number_format($item->price, 0, ',', '.')); ?></td>
                        <td class="px-6 py-4">
                            <?php if($item->isLowStock()): ?>
                                <span class="bg-red-100 text-red-700 text-xs px-2.5 py-1 rounded-full font-medium">Stok Menipis</span>
                            <?php else: ?>
                                <span class="bg-green-100 text-green-700 text-xs px-2.5 py-1 rounded-full font-medium">Aman</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4 text-right space-x-2">
                            <?php if(in_array(auth()->user()?->role, ['SUPERADMIN', 'ADMIN'], true)): ?>
                                <details class="inline-block text-left align-top">
                                    <summary class="cursor-pointer text-blue-600 hover:underline text-sm">Stok</summary>
                                    <form action="<?php echo e(route('spareparts.adjust', $item->id)); ?>" method="POST" class="mt-2 space-y-2 rounded-lg border p-3 bg-white shadow-sm">
                                        <?php echo csrf_field(); ?>
                                        <select name="type" class="w-full border rounded px-2 py-1 text-sm">
                                            <option value="RESTOCK">Restock (+)</option>
                                            <option value="CORRECTION">Koreksi (+/-)</option>
                                        </select>
                                        <input type="number" name="quantity" required step="1" placeholder="Jumlah" class="w-full border rounded px-2 py-1 text-sm">
                                        <input type="text" name="reason" required minlength="5" maxlength="500" placeholder="Alasan" class="w-full border rounded px-2 py-1 text-sm">
                                        <button type="submit" class="w-full rounded bg-blue-600 px-3 py-1 text-sm text-white">Simpan</button>
                                    </form>
                                </details>
                            <?php endif; ?>
                            <form action="<?php echo e(route('spareparts.destroy', $item->id)); ?>" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus sparepart ini?')">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="text-red-600 hover:text-red-900 font-medium px-2 py-2">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="8" class="text-center py-6 text-gray-400">Belum ada data sparepart.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="p-4">
            <?php echo e($spareparts->links()); ?>

        </div>
    </div>
</div>

<!-- Modal Tambah Sparepart -->
<div id="addSparepartModal" class="fixed inset-0 bg-black/50 hidden flex justify-center items-center z-50 p-4">
    <div class="bg-white rounded-xl p-6 w-full max-w-md max-h-[90vh] overflow-y-auto shadow-xl">
        <h2 class="text-lg font-bold text-gray-800 mb-4">Tambah Sparepart Baru</h2>
        <form action="<?php echo e(route('spareparts.store')); ?>" method="POST" class="space-y-3">
            <?php echo csrf_field(); ?>
            <div>
                <label class="text-xs font-semibold text-gray-600">Kode Barang</label>
                <input type="text" name="code" required placeholder="SP-001" class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-blue-500">
            </div>
            <div>
                <label class="text-xs font-semibold text-gray-600">Nama Sparepart</label>
                <input type="text" name="name" required placeholder="Filter Oli" class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-blue-500">
            </div>
            <div class="grid grid-cols-2 gap-2">
                <div>
                    <label class="text-xs font-semibold text-gray-600">Stok Awal</label>
                    <input type="number" name="stock" required min="0" value="0" class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-blue-500">
                </div>
                <div>
                    <label class="text-xs font-semibold text-gray-600">Batas Min. Stok</label>
                    <input type="number" name="min_stock" required min="0" value="2" class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-blue-500">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-2">
                <div>
                    <label class="text-xs font-semibold text-gray-600">Satuan</label>
                    <input type="text" name="unit" required placeholder="pcs / liter" class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-blue-500">
                </div>
                <div>
                    <label class="text-xs font-semibold text-gray-600">Harga Satuan (Rp)</label>
                    <input type="number" name="price" required min="0" value="0" class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-blue-500">
                </div>
            </div>
            <div>
                <label class="text-xs font-semibold text-gray-600">Tingkat Kepentingan</label>
                <select name="criticality" class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-blue-500">
                    <option value="">-</option>
                    <option value="CRITICAL">Critical - sangat berdampak bila tidak tersedia</option>
                    <option value="MAJOR">Major - berpengaruh pada kinerja mesin</option>
                    <option value="MINOR">Minor - pendukung</option>
                </select>
            </div>
            <div class="flex justify-end gap-2 mt-4">
                <button type="button" onclick="document.getElementById('addSparepartModal').classList.add('hidden')" class="px-4 py-2 border rounded-lg text-sm text-gray-600 hover:bg-gray-50">Batal</button>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm hover:bg-blue-700">Simpan Data</button>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/shuawddh/Maintenance-X/resources/views/spareparts/index.blade.php ENDPATH**/ ?>