<?php $__env->startSection('title', 'Peralatan - Maintenance X'); ?>

<?php $__env->startSection('page_title', 'Peralatan'); ?>

<?php $__env->startSection('content'); ?>

<div class="space-y-6">



<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">

    <div>
        <h2 class="text-xl font-bold text-slate-900">
            Daftar Peralatan
        </h2>

        <p class="text-xs text-slate-500 mt-0.5">
            Kelola daftar peralatan dan perangkat yang digunakan dalam maintenance.
        </p>
    </div>

    <div class="flex flex-wrap items-center gap-2 shrink-0">
    <a href="<?php echo e(route('equipment.export.pdf', request()->query())); ?>" class="px-4 py-2.5 bg-rose-600 hover:bg-rose-700 text-white text-sm font-semibold rounded-xl transition">Export PDF</a>
    <a href="<?php echo e(route('equipment.locations')); ?>" class="px-4 py-2.5 bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 text-sm font-semibold rounded-xl transition flex items-center justify-center">Lokasi Peralatan</a>
    <button
        type="button"
        onclick="document.getElementById('equipmentModal').classList.remove('hidden'); document.getElementById('equipmentModal').classList.add('flex');"
        class="px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl shadow-md shadow-blue-500/20 transition flex items-center justify-center gap-2 shrink-0"
    >
        <span class="text-lg leading-none">+</span>
        Tambah Peralatan
    </button>
    </div>

</div>


<form method="GET" action="<?php echo e(route('equipment.index')); ?>" class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col sm:flex-row gap-3">
    <input type="text" name="q" value="<?php echo e(request('q')); ?>" placeholder="Cari kode, nama, spesifikasi, atau lokasi..."
           class="flex-1 px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
    <select name="group" class="px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
        <option value="">Semua kelompok</option>
        <?php $__currentLoopData = ['PRODUKSI', 'KANTOR', 'KENDARAAN']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($g); ?>" <?php if(request('group') === $g): echo 'selected'; endif; ?>><?php echo e($g); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
    <select name="category" class="px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
        <option value="">Semua kategori</option>
        <option value="UTILITY" <?php if(request('category') === 'UTILITY'): echo 'selected'; endif; ?>>Utility</option>
        <option value="NON_UTILITY" <?php if(request('category') === 'NON_UTILITY'): echo 'selected'; endif; ?>>Non-Utility</option>
    </select>
    <select name="division" class="px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
        <option value="">Semua divisi</option>
        <?php $__currentLoopData = $divisions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($d); ?>" <?php if(request('division') === $d): echo 'selected'; endif; ?>><?php echo e($d); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
    <select name="floor" class="px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
        <option value="">Semua lantai</option>
        <?php $__currentLoopData = $floors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($f); ?>" <?php if(request('floor') === $f): echo 'selected'; endif; ?>><?php echo e($f); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
    <button type="submit" class="px-4 py-2.5 bg-slate-800 hover:bg-slate-900 text-white text-sm font-semibold rounded-xl transition">Cari</button>
    <?php if(request('q') || request('group') || request('category') || request('division') || request('floor')): ?>
        <a href="<?php echo e(route('equipment.index')); ?>" class="px-4 py-2.5 text-sm font-semibold text-slate-500 hover:text-slate-800 flex items-center justify-center">Reset</a>
    <?php endif; ?>
</form>


<div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">

    <div class="overflow-x-auto">

        <table class="w-full text-left text-sm text-slate-600">

            <thead class="bg-slate-50 text-xs text-slate-400 uppercase font-semibold border-b border-slate-100">

                <tr>

                    <th class="py-3.5 px-5">
                        Kode
                    </th>

                    <th class="py-3.5 px-5">
                        Nama
                    </th>

                    <th class="py-3.5 px-5">
                        Penanggung Jawab
                    </th>

                    <th class="py-3.5 px-5">
                        Lokasi
                    </th>

                    <th class="py-3.5 px-5 ">
                        Tahun
                    </th>

                    <th class="py-3.5 px-5 ">
                        Kondisi
                    </th>

                    <th class="py-3.5 px-5 ">
                        Jumlah
                    </th>

                    <th class="py-3.5 px-5 whitespace-nowrap">
                        Nilai Taksiran
                    </th>

                    <th class="py-3.5 px-5 max-w-xs">
                        Deskripsi
                    </th>

                    <th class="py-3.5 px-5">
                        Status
                    </th>

                    <th class="py-3.5 px-5 text-right">
                        Aksi
                    </th>

                </tr>

            </thead>

            <tbody class="divide-y divide-slate-100">

                <?php $__empty_1 = true; $__currentLoopData = $equipment; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

                    <?php

                        $statusStyle = [
                            'ACTIVE' => 'bg-emerald-50 text-emerald-700 border-emerald-200',

                            'MAINTENANCE' => 'bg-amber-50 text-amber-700 border-amber-200',

                            'INACTIVE' => 'bg-slate-100 text-slate-600 border-slate-200',

                        ][strtoupper($e->status)] ?? 'bg-slate-50 text-slate-700 border-slate-200';

                    ?>

                    <tr class="hover:bg-blue-50/60 transition cursor-pointer" onclick="if (!event.target.closest('a,button,form,input,select')) window.location.href = this.dataset.href" data-href="<?php echo e(route('equipment.show', $e)); ?>" title="Klik untuk melihat detail peralatan">

                        
                        <td class="py-4 px-5 font-mono font-bold text-slate-900">
                            <?php echo e($e->equipment_code); ?>

                        </td>

                        
                        <td class="py-4 px-5 font-semibold text-slate-800">
                            <div class="relative inline-flex items-center gap-3 equipment-preview-trigger"
                                 data-name="<?php echo e($e->name); ?>" data-code="<?php echo e($e->equipment_code); ?>"
                                 data-location="<?php echo e($e->full_location ?: '-'); ?>"
<<<<<<< HEAD
                                 data-responsible="<?php echo e($e->responsible_person ?: 'Belum ditentukan'); ?>"
                                 data-specification="<?php echo e($e->specification ?: '-'); ?>"
=======
>>>>>>> origin/main
                                 data-photo="<?php echo e($e->photo_path ? asset('storage/' . $e->photo_path) : ''); ?>"
                                 data-qr="<?php echo e(route('equipment.qr', $e)); ?>">
                            <?php if($e->photo_path): ?>
                                <img src="<?php echo e(asset('storage/' . $e->photo_path)); ?>" alt="Foto <?php echo e($e->name); ?>" class="w-12 h-12 rounded-xl object-cover border border-slate-200">
                            <?php else: ?>
                                <div class="w-12 h-12 rounded-xl bg-slate-100 text-slate-400 flex items-center justify-center text-xs font-bold">IMG</div>
                            <?php endif; ?>
                            <div>
                            <a href="<?php echo e(route('equipment.show', $e)); ?>"
                               class="text-slate-800 hover:text-blue-700 hover:underline underline-offset-4 transition"
                               title="Lihat detail <?php echo e($e->name); ?>">
                                <?php echo e($e->name); ?>

                            </a>
                            <?php if($e->asset_group || $e->category || $e->specification): ?>
                                <div class="mt-1 flex flex-wrap items-center gap-1.5">
                                    <?php if($e->asset_group): ?>
                                        <span class="px-1.5 py-0.5 text-[10px] font-semibold rounded bg-slate-100 text-slate-500 uppercase"><?php echo e($e->asset_group); ?></span>
                                    <?php endif; ?>
                                    <?php if($e->category): ?>
                                        <span class="px-1.5 py-0.5 text-[10px] font-semibold rounded uppercase <?php echo e($e->category === 'UTILITY' ? 'bg-amber-100 text-amber-700' : 'bg-sky-100 text-sky-700'); ?>"><?php echo e($e->category === 'UTILITY' ? 'Utility' : 'Non-Utility'); ?></span>
                                    <?php endif; ?>
                                    <?php if($e->specification): ?>
                                        <span class="text-xs font-normal text-slate-400"><?php echo e($e->specification); ?></span>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                            </div>
                            </div>
<<<<<<< HEAD
                        </td>

                        
                        <td class="py-4 px-5 text-slate-600 whitespace-nowrap">
                            <?php echo e($e->responsible_person ?: '-'); ?>

=======
>>>>>>> origin/main
                        </td>

                        
                        <td class="py-4 px-5 text-slate-600">
                            <?php echo e($e->full_location ?: '-'); ?>

                        </td>

                        
                        <td class="py-4 px-5 text-slate-600">
                            <?php echo e($e->year_acquired ?: '-'); ?>

                        </td>

                        
                        <td class="py-4 px-5 text-slate-600">
                            <?php echo e($e->condition_rate !== null ? number_format((float) $e->condition_rate * 100, 0) . '%' : '-'); ?>

                        </td>

                        
                        <td class="py-4 px-5 text-slate-600">
                            <?php echo e($e->quantity ?? '-'); ?>

                        </td>

                        
                        <td class="py-4 px-5 text-slate-600 whitespace-nowrap">
                            <?php echo e($e->estimated_value !== null ? 'Rp ' . number_format((float) $e->estimated_value, 0, ',', '.') : '-'); ?>

                        </td>

                        
                        <td
                            class="py-4 px-5 text-slate-500 max-w-xs truncate"
                            title="<?php echo e($e->description); ?>"
                        >
                            <?php echo e($e->description ?: '-'); ?>

                        </td>

                        
                        <td class="py-4 px-5">

                            <span class="inline-block px-2.5 py-1 text-[11px] font-semibold rounded-full border <?php echo e($statusStyle); ?>">
                                <?php echo e(\App\Support\Label::text($e->status)); ?>

                            </span>

                        </td>

                        
                        <td class="py-4 px-5">

                            <div class="flex items-center justify-end gap-2">

                                
                                <a
                                    href="<?php echo e(route('equipment.show', $e)); ?>"
                                    class="px-3 py-1.5 bg-slate-50 hover:bg-slate-100 text-slate-700 border border-slate-200 text-xs font-semibold rounded-lg transition"
                                >
                                    Detail
                                </a>

                                
                                <a
                                    href="<?php echo e(route('equipment.edit', $e)); ?>"
                                    class="px-3 py-1.5 bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-200 text-xs font-semibold rounded-lg transition"
                                >
                                    Ubah
                                </a>

                                
                                <a
                                    href="<?php echo e(route('equipment.qr', $e)); ?>"
                                    target="_blank"
                                    class="px-3 py-1.5 bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 text-xs font-semibold rounded-lg transition"
                                >
                                    Kode QR
                                </a>

                                
                                <form
                                    method="POST"
                                    action="<?php echo e(route('equipment.destroy', $e)); ?>"
                                    onsubmit="return confirm('Hapus peralatan ini?')"
                                    class="inline-block"
                                >
                                    <?php echo csrf_field(); ?>

                                    <?php echo method_field('DELETE'); ?>

                                    <button
                                        type="submit"
                                        class="px-3 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200 text-xs font-semibold rounded-lg transition"
                                    >
                                        Hapus
                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                    <tr>

                        <td
                            colspan="11"
                            class="py-12 text-center text-slate-400 text-sm font-medium"
                        >
                            Belum ada peralatan terdaftar.
                        </td>

                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

    
    <?php if($equipment->hasPages()): ?>

        <div class="p-4 border-t border-slate-100">
            <?php echo e($equipment->links()); ?>

        </div>

    <?php endif; ?>

</div>

</div>

<<<<<<< HEAD
<div id="equipmentHoverPreview" class="hidden fixed z-[100] w-[340px] bg-white border border-slate-200 rounded-2xl shadow-2xl p-4 pointer-events-none">
    <div class="flex items-start gap-3">
        <img id="equipmentPreviewPhoto" class="hidden w-20 h-20 rounded-xl object-cover border border-slate-200 shrink-0" alt="Foto peralatan">
        <div id="equipmentPreviewPhotoPlaceholder" class="w-20 h-20 rounded-xl bg-slate-100 text-slate-400 flex items-center justify-center text-xs font-semibold shrink-0">TANPA FOTO</div>
        <div class="min-w-0 flex-1">
            <p id="equipmentPreviewName" class="font-bold text-slate-900 text-sm leading-snug"></p>
            <p id="equipmentPreviewCode" class="text-xs text-slate-500 font-mono mt-1"></p>
            <p id="equipmentPreviewLocation" class="text-xs text-slate-500 mt-2"></p>
        </div>
    </div>
    <div class="mt-3 rounded-xl bg-blue-50 border border-blue-100 px-3 py-2">
        <p class="text-[10px] uppercase tracking-wide font-bold text-blue-600">Penanggung Jawab</p>
        <p id="equipmentPreviewResponsible" class="text-sm font-semibold text-slate-800 mt-0.5"></p>
    </div>
    <div class="flex items-center justify-between gap-3 mt-3 pt-3 border-t border-slate-100">
        <div class="min-w-0">
            <p class="text-xs font-semibold text-slate-700">QR Code Peralatan</p>
            <p class="text-[10px] text-slate-400 mt-1">Scan untuk membuka halaman detail</p>
            <p id="equipmentPreviewSpecification" class="text-[11px] text-slate-500 mt-2"></p>
        </div>
        <img id="equipmentPreviewQr" class="w-24 h-24 shrink-0" alt="QR Code peralatan">
=======
<div id="equipmentHoverPreview" class="hidden fixed z-[100] w-80 bg-white border border-slate-200 rounded-2xl shadow-2xl p-4 pointer-events-none">
    <div class="flex gap-3 items-center">
        <img id="equipmentPreviewPhoto" class="hidden w-16 h-16 rounded-xl object-cover border border-slate-100" alt="Foto peralatan">
        <div class="min-w-0"><p id="equipmentPreviewName" class="font-bold text-slate-900"></p><p id="equipmentPreviewCode" class="text-xs text-slate-500 font-mono"></p><p id="equipmentPreviewLocation" class="text-xs text-slate-500 mt-1"></p></div>
    </div>
    <div class="flex items-center justify-between gap-3 mt-3 pt-3 border-t border-slate-100">
        <div><p class="text-xs font-semibold text-slate-700">QR Code Peralatan</p><p class="text-[10px] text-slate-400">Scan untuk membuka detail</p></div>
        <img id="equipmentPreviewQr" class="w-20 h-20" alt="QR Code peralatan">
>>>>>>> origin/main
    </div>
</div>
<script>
(() => {
    const preview = document.getElementById('equipmentHoverPreview');
    if (!preview) return;
    const photo = document.getElementById('equipmentPreviewPhoto');
<<<<<<< HEAD
    const photoPlaceholder = document.getElementById('equipmentPreviewPhotoPlaceholder');
    const qr = document.getElementById('equipmentPreviewQr');
    const setText = (id, value) => { document.getElementById(id).textContent = value || '-'; };
    const hide = () => preview.classList.add('hidden');

    document.querySelectorAll('.equipment-preview-trigger').forEach((trigger) => {
        trigger.addEventListener('mouseenter', (event) => {
            setText('equipmentPreviewName', trigger.dataset.name);
            setText('equipmentPreviewCode', trigger.dataset.code);
            setText('equipmentPreviewLocation', trigger.dataset.location);
            setText('equipmentPreviewResponsible', trigger.dataset.responsible);
            setText('equipmentPreviewSpecification', 'Spesifikasi: ' + (trigger.dataset.specification || '-'));
            if (trigger.dataset.photo) {
                photo.src = trigger.dataset.photo;
                photo.classList.remove('hidden');
                photoPlaceholder.classList.add('hidden');
            } else {
                photo.removeAttribute('src');
                photo.classList.add('hidden');
                photoPlaceholder.classList.remove('hidden');
            }
            qr.src = trigger.dataset.qr;
            preview.classList.remove('hidden');
            position(event);
        });
        trigger.addEventListener('mousemove', position);
        trigger.addEventListener('mouseleave', hide);
    });

    function position(event) {
        const left = Math.min(event.clientX + 18, window.innerWidth - 356);
        const top = Math.min(event.clientY + 18, window.innerHeight - 330);
        preview.style.left = Math.max(8, left) + 'px';
        preview.style.top = Math.max(8, top) + 'px';
    }
=======
    const qr = document.getElementById('equipmentPreviewQr');
    let active = null;
    const hide = () => { preview.classList.add('hidden'); active = null; };
    document.querySelectorAll('.equipment-preview-trigger').forEach((trigger) => {
        trigger.addEventListener('mouseenter', () => {
            active = trigger;
            document.getElementById('equipmentPreviewName').textContent = trigger.dataset.name || '';
            document.getElementById('equipmentPreviewCode').textContent = trigger.dataset.code || '';
            document.getElementById('equipmentPreviewLocation').textContent = trigger.dataset.location || '-';
            if (trigger.dataset.photo) { photo.src = trigger.dataset.photo; photo.classList.remove('hidden'); }
            else { photo.removeAttribute('src'); photo.classList.add('hidden'); }
            qr.src = trigger.dataset.qr;
            preview.classList.remove('hidden');
        });
        trigger.addEventListener('mouseleave', hide);
        trigger.addEventListener('mousemove', (event) => {
            const left = Math.min(event.clientX + 18, window.innerWidth - 340);
            const top = Math.min(event.clientY + 18, window.innerHeight - 230);
            preview.style.left = Math.max(8, left) + 'px';
            preview.style.top = Math.max(8, top) + 'px';
        });
    });
    preview.addEventListener('mouseleave', hide);
>>>>>>> origin/main
})();
</script>



<div
    id="equipmentModal"
    class="fixed inset-0 z-50 bg-slate-900/40 backdrop-blur-sm hidden items-center justify-center p-4"
>


<div class="bg-white w-full max-w-2xl rounded-2xl shadow-xl border border-slate-200 overflow-y-auto max-h-[90vh] relative animate-in fade-in zoom-in-95 duration-150">

    
    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">

        <div>

            <h3 class="font-bold text-slate-900 text-lg">
                Tambah Peralatan
            </h3>

            <p class="text-xs text-slate-500">
                Tambahkan data peralatan baru ke dalam sistem.
            </p>

        </div>

        <button
            type="button"
            onclick="document.getElementById('equipmentModal').classList.remove('flex'); document.getElementById('equipmentModal').classList.add('hidden');"
            class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-slate-600 hover:bg-slate-200/60 transition"
        >
            ✕
        </button>

    </div>

    
    <form
        method="POST"
        action="<?php echo e(route('equipment.store')); ?>"
        class="p-6 space-y-4"
    >

        <?php echo csrf_field(); ?>

        
        <div>

            <label class="block text-sm font-semibold text-slate-700 mb-1">
                Kode Peralatan
            </label>

            <input
                type="text"
                name="equipment_code"
                placeholder="PRD-00105"
                required
                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm"
            >

        </div>

        
        <div>

            <label class="block text-sm font-semibold text-slate-700 mb-1">
                Nama
            </label>

            <input
                type="text"
                name="name"
                placeholder="Mesin Produksi 01"
                required
                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm"
            >

        </div>

        
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1" for="responsible_person_new">Penanggung Jawab</label>
            <input id="responsible_person_new" type="text" name="responsible_person" maxlength="150"
                   placeholder="Nama orang yang bertanggung jawab atas peralatan"
                   value="<?php echo e(old('responsible_person')); ?>"
                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
            <?php $__errorArgs = ['responsible_person'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-xs text-rose-600 mt-1"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        
        <div>

            <label class="block text-sm font-semibold text-slate-700 mb-1">
                Lokasi
            </label>

            <input
                type="text"
                name="location"
                placeholder="Area Produksi (opsional)"
                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm"
            >

        </div>

        
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Divisi</label>
                <input type="text" name="division" list="modal-list-divisi" maxlength="100" placeholder="mis. Produksi" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
                <datalist id="modal-list-divisi"><?php $__currentLoopData = $divisions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($d); ?>"><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></datalist>
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Lantai</label>
                <input type="text" name="floor" list="modal-list-lantai" maxlength="30" placeholder="mis. 1 atau Basement" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
                <datalist id="modal-list-lantai"><?php $__currentLoopData = $floors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($f); ?>"><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></datalist>
            </div>
        </div>

        
        <div>

            <label class="block text-sm font-semibold text-slate-700 mb-1">
                Deskripsi
            </label>

            <textarea
                name="description"
                rows="3"
                placeholder="Keterangan peralatan (opsional)..."
                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm"
            ></textarea>

        </div>

        
        <div>

            <label class="block text-sm font-semibold text-slate-700 mb-1">
                Status
            </label>

            <select
                name="status"
                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm"
            >
                <option value="ACTIVE" selected>
                    ACTIVE
                </option>

                <option value="MAINTENANCE">
                    DALAM PERAWATAN
                </option>

                <option value="INACTIVE">
                    INACTIVE
                </option>
            </select>

        </div>

        <div class="pt-2 border-t border-slate-100">
            <p class="text-sm font-bold text-slate-800 mb-3">Data Aset <span class="font-normal text-slate-400">(opsional)</span></p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1" for="category_f">Kategori Mesin</label>
                    <select id="category_f" name="category" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
                        <option value="">-</option>
                        <option value="UTILITY" <?php if(old('category') === 'UTILITY'): echo 'selected'; endif; ?>>Utility</option>
                        <option value="NON_UTILITY" <?php if(old('category') === 'NON_UTILITY'): echo 'selected'; endif; ?>>Non-Utility</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1" for="asset_group_f">Kelompok</label>
                    <select id="asset_group_f" name="asset_group" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
                        <option value="">-</option>
                        <?php $__currentLoopData = ['PRODUKSI', 'KANTOR', 'KENDARAAN']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($g); ?>" <?php if(old('asset_group') === $g): echo 'selected'; endif; ?>><?php echo e($g); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1" for="specification_f">Spesifikasi</label>
                    <input id="specification_f" name="specification" type="text" maxlength="150" value="<?php echo e(old('specification')); ?>" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1" for="year_acquired_f">Tahun</label>
                    <input id="year_acquired_f" name="year_acquired" type="number" min="1900" max="2100" step="1" value="<?php echo e(old('year_acquired')); ?>" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1" for="condition_percent_f">Kondisi (%)</label>
                    <input id="condition_percent_f" name="condition_percent" type="number" min="0" max="100" step="any" value="<?php echo e(old('condition_percent')); ?>" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1" for="quantity_f">Jumlah</label>
                    <input id="quantity_f" name="quantity" type="number" min="0" step="1" value="<?php echo e(old('quantity')); ?>" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1" for="unit_price_f">Harga Satuan (Rp)</label>
                    <input id="unit_price_f" name="unit_price" type="number" min="0" step="any" value="<?php echo e(old('unit_price')); ?>" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1" for="total_value_f">Jumlah (Rp)</label>
                    <input id="total_value_f" name="total_value" type="number" min="0" step="any" value="<?php echo e(old('total_value')); ?>" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1" for="estimated_value_f">Harga Taksiran (Rp)</label>
                    <input id="estimated_value_f" name="estimated_value" type="number" min="0" step="any" value="<?php echo e(old('estimated_value')); ?>" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
                </div>
            </div>
        </div>

        
        <div class="pt-2">

            <button
                type="submit"
                class="w-full py-2.5 px-4 bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm rounded-xl shadow-md transition"
            >
                Simpan Peralatan
            </button>

        </div>

    </form>

</div>


</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\ksp04\resources\views/equipment/index.blade.php ENDPATH**/ ?>