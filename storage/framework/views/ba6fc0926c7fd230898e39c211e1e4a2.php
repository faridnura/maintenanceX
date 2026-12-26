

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

                    <tr
                        class="equipment-hover-row hover:bg-blue-50/60 transition cursor-pointer"
                        onclick="if (!event.target.closest('a,button,form,input,select')) openEquipmentDetail(this)"
                        data-href="<?php echo e(route('equipment.show', $e)); ?>"
                        data-code="<?php echo e($e->equipment_code); ?>"
                        data-name="<?php echo e($e->name); ?>"
                        data-location="<?php echo e($e->full_location ?: '-'); ?>"
                        data-year="<?php echo e($e->year_acquired ?: '-'); ?>"
                        data-condition="<?php echo e($e->condition_rate !== null ? number_format((float) $e->condition_rate * 100, 0) . '%' : '-'); ?>"
                        data-quantity="<?php echo e($e->quantity ?? '-'); ?>"
                        data-value="<?php echo e($e->estimated_value !== null ? 'Rp ' . number_format((float) $e->estimated_value, 0, ',', '.') : '-'); ?>"
                        data-description="<?php echo e($e->description ?: '-'); ?>"
                        data-status="<?php echo e(\App\Support\Label::text($e->status)); ?>"
                        data-group="<?php echo e($e->asset_group ?: '-'); ?>"
                        data-category="<?php echo e($e->category ? ($e->category === 'UTILITY' ? 'Utility' : 'Non-Utility') : '-'); ?>"
                        data-specification="<?php echo e($e->specification ?: '-'); ?>"
                        data-serial="<?php echo e($e->serial_number ?? ($e->serial_no ?? ($e->asset_no ?? '-'))); ?>"
                        data-person="<?php echo e($e->responsible_person ?? ($e->person_in_charge ?? ($e->pic ?? '-'))); ?>"
                        data-photo="<?php echo e(!empty($e->photo_path) ? (\Illuminate\Support\Str::startsWith($e->photo_path, ['http://', 'https://']) ? $e->photo_path : asset('storage/' . ltrim($e->photo_path, '/'))) : ''); ?>"
                        data-detail-url="<?php echo e(route('equipment.show', $e)); ?>"
                        data-qr-url="<?php echo e(route('equipment.qr', $e)); ?>"
                        title="Arahkan kursor untuk melihat ringkasan peralatan">

                        
                        <td class="py-4 px-5 font-mono font-bold text-slate-900">
                            <?php echo e($e->equipment_code); ?>

                        </td>

                        
                        <td class="py-4 px-5 font-semibold text-slate-800">
                            <button type="button" onclick="openEquipmentDetail(this.closest('tr'))"
                               class="text-left text-slate-800 hover:text-blue-700 hover:underline underline-offset-4 transition"
                               title="Lihat detail <?php echo e($e->name); ?>">
                                <?php echo e($e->name); ?>

                            </button>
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

                                
                                <button type="button" onclick="openEquipmentDetail(this.closest('tr'))"
                                    class="px-3 py-1.5 bg-slate-50 hover:bg-slate-100 text-slate-700 border border-slate-200 text-xs font-semibold rounded-lg transition">
                                    Detail
                                </button>

                                
                                <a
                                    href="<?php echo e(route('equipment.edit', $e)); ?>"
                                    class="px-3 py-1.5 bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-200 text-xs font-semibold rounded-lg transition"
                                >
                                    Ubah
                                </a>

                                
                                <button type="button" onclick="openEquipmentQr(this.closest('tr'))"
                                    class="px-3 py-1.5 bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 text-xs font-semibold rounded-lg transition">
                                    Kode QR
                                </button>

                                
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
                            colspan="10"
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


<div id="equipmentHoverCard" class="equipment-hover-card" aria-hidden="true">
    <div class="equipment-hover-head">
        <div class="equipment-hover-photo-wrap">
            <img data-popup id="equipmentHoverPhoto" src="" alt="Foto peralatan" class="equipment-hover-photo" style="display:none">
            <div id="equipmentHoverPhotoFallback" class="equipment-hover-photo-fallback">Foto belum tersedia</div>
        </div>
        <div class="equipment-hover-title-wrap">
            <div class="equipment-hover-code" id="equipmentHoverCode"></div>
            <div class="equipment-hover-title" id="equipmentHoverName"></div>
            <span class="equipment-hover-status" id="equipmentHoverStatus"></span>
        </div>
    </div>
    <div class="equipment-hover-grid">
        <div><small>Lokasi</small><strong id="equipmentHoverLocation"></strong></div>
        <div><small>Tahun</small><strong id="equipmentHoverYear"></strong></div>
        <div><small>Kondisi</small><strong id="equipmentHoverCondition"></strong></div>
        <div><small>Jumlah</small><strong id="equipmentHoverQuantity"></strong></div>
        <div><small>Nomor Seri / No. Aset</small><strong id="equipmentHoverSerial"></strong></div>
        <div><small>Penanggung Jawab</small><strong id="equipmentHoverPerson"></strong></div>
        <div><small>Kelompok / Kategori</small><strong id="equipmentHoverGroup"></strong></div>
        <div><small>Nilai Taksiran</small><strong id="equipmentHoverValue"></strong></div>
        <div class="equipment-hover-wide"><small>Spesifikasi</small><strong id="equipmentHoverSpecification"></strong></div>
        <div class="equipment-hover-wide"><small>Deskripsi</small><strong id="equipmentHoverDescription"></strong></div>
    </div>
    <div class="equipment-hover-actions">
        <button type="button" id="equipmentHoverDetail" class="equipment-hover-detail-btn">Lihat Detail</button>
        <button type="button" id="equipmentHoverQr" class="equipment-hover-qr-btn">Kode QR</button>
    </div>
</div>

<style>
.equipment-hover-card{position:fixed;display:none;width:min(430px,calc(100vw - 24px));max-height:min(78vh,620px);overflow:auto;background:#fff;border:1px solid #dbe4f0;border-radius:16px;box-shadow:0 18px 55px rgba(15,23,42,.22);padding:15px;z-index:99999;pointer-events:auto;color:#334155}
.equipment-hover-card.is-visible{display:block}
.equipment-hover-head{display:flex;gap:13px;align-items:center;padding-bottom:13px;border-bottom:1px solid #e8edf4}
.equipment-hover-photo-wrap{width:112px;height:88px;flex:0 0 112px;border-radius:11px;overflow:hidden;background:#f1f5f9}
.equipment-hover-photo{width:100%;height:100%;object-fit:cover}
.equipment-hover-photo-fallback{height:100%;display:flex;align-items:center;justify-content:center;text-align:center;padding:8px;color:#94a3b8;font-size:11px}
.equipment-hover-title-wrap{min-width:0;display:flex;flex-direction:column;align-items:flex-start;gap:5px}
.equipment-hover-code{font:700 11px ui-monospace,monospace;color:#2563eb;background:#eff6ff;padding:4px 7px;border-radius:6px}
.equipment-hover-title{font-size:16px;font-weight:800;line-height:1.3;color:#0f172a;overflow-wrap:anywhere}
.equipment-hover-status{font-size:10px;font-weight:700;padding:4px 9px;border-radius:999px;background:#dcfce7;color:#166534}
.equipment-hover-status.is-maintenance{background:#fef3c7;color:#92400e}.equipment-hover-status.is-inactive{background:#f1f5f9;color:#475569}
.equipment-hover-grid{display:grid;grid-template-columns:1fr 1fr;gap:12px 16px;padding:14px 1px}
.equipment-hover-grid>div{min-width:0}.equipment-hover-grid small{display:block;font-size:10px;color:#94a3b8;margin-bottom:3px}.equipment-hover-grid strong{display:block;font-size:12px;line-height:1.45;color:#334155;overflow-wrap:anywhere;font-weight:650}
.equipment-hover-wide{grid-column:1/-1}
.equipment-hover-actions{display:flex;gap:8px;border-top:1px solid #e8edf4;padding-top:12px}
.equipment-hover-actions a,.equipment-hover-actions button{display:inline-flex;cursor:pointer;border:0;align-items:center;justify-content:center;padding:8px 12px;border-radius:9px;font-size:11px;font-weight:700;text-decoration:none}
.equipment-hover-detail-btn{background:#eff6ff;color:#1d4ed8}.equipment-hover-qr-btn{background:#f8fafc;color:#334155;border:1px solid #e2e8f0}
@media(max-width:520px){.equipment-hover-card{width:calc(100vw - 20px);padding:12px}.equipment-hover-photo-wrap{width:88px;height:76px;flex-basis:88px}.equipment-hover-grid{gap:10px}.equipment-hover-title{font-size:14px}}
</style>

<script>
(function () {
    const card = document.getElementById('equipmentHoverCard');
    if (!card || card.dataset.initialized === '1') return;
    card.dataset.initialized = '1';
    let activeRow = null;
    let hideTimer = null;
    const $ = (id) => document.getElementById(id);
    const fields = {
        equipmentHoverCode:'code', equipmentHoverName:'name', equipmentHoverLocation:'location',
        equipmentHoverYear:'year', equipmentHoverCondition:'condition', equipmentHoverQuantity:'quantity',
        equipmentHoverSerial:'serial', equipmentHoverPerson:'person', equipmentHoverValue:'value',
        equipmentHoverSpecification:'specification', equipmentHoverDescription:'description'
    };
    function setText(id, value) { $(id).textContent = value && value.trim() ? value : '-'; }
    function positionCard(row) {
        const rect = row.getBoundingClientRect();
        const width = Math.min(430, window.innerWidth - 24);
        const height = Math.min(card.offsetHeight || 420, window.innerHeight - 24);
        let left = rect.right + 12;
        if (left + width > window.innerWidth - 12) left = rect.left - width - 12;
        if (left < 12) left = Math.max(12, Math.min(rect.left, window.innerWidth - width - 12));
        let top = rect.top + Math.min(12, rect.height / 2);
        top = Math.max(12, Math.min(top, window.innerHeight - height - 12));
        card.style.left = left + 'px';
        card.style.top = top + 'px';
    }
    function show(row) {
        clearTimeout(hideTimer);
        activeRow = row;
        Object.entries(fields).forEach(([id, key]) => setText(id, row.dataset[key] || '-'));
        setText('equipmentHoverGroup', [row.dataset.group, row.dataset.category].filter(v => v && v !== '-').join(' / ') || '-');
        const status = $('equipmentHoverStatus');
        status.textContent = row.dataset.status || '-';
        status.className = 'equipment-hover-status';
        if ((row.dataset.status || '').toLowerCase().includes('perawatan')) status.classList.add('is-maintenance');
        if ((row.dataset.status || '').toLowerCase().includes('tidak') || (row.dataset.status || '').toLowerCase().includes('nonaktif')) status.classList.add('is-inactive');
        const photo = $('equipmentHoverPhoto');
        const fallback = $('equipmentHoverPhotoFallback');
        if (row.dataset.photo) {
            photo.src = row.dataset.photo;
            photo.style.display = 'block';
            fallback.style.display = 'none';
            photo.onerror = () => { photo.style.display = 'none'; fallback.style.display = 'flex'; };
        } else {
            photo.removeAttribute('src'); photo.style.display = 'none'; fallback.style.display = 'flex';
        }
        $('equipmentHoverDetail').onclick = () => openEquipmentDetail(row);
        $('equipmentHoverQr').onclick = () => openEquipmentQr(row);
        card.classList.add('is-visible');
        card.setAttribute('aria-hidden', 'false');
        positionCard(row);
    }
    function scheduleHide() {
        hideTimer = setTimeout(() => {
            if (document.querySelector('.pp')) return; // popup foto masih terbuka
            card.classList.remove('is-visible');
            card.setAttribute('aria-hidden', 'true');
            activeRow = null;
        }, 180);
    }
    document.querySelectorAll('tr.equipment-hover-row').forEach(row => {
        row.addEventListener('mouseenter', () => show(row));
        row.addEventListener('mouseleave', scheduleHide);
    });
    card.addEventListener('mouseenter', () => clearTimeout(hideTimer));
    card.addEventListener('mouseleave', scheduleHide);
    window.addEventListener('pp:close', () => { if (!card.matches(':hover')) scheduleHide(); });
    window.addEventListener('scroll', () => { if (activeRow && card.classList.contains('is-visible')) positionCard(activeRow); }, true);
    window.addEventListener('resize', () => { if (activeRow && card.classList.contains('is-visible')) positionCard(activeRow); });
})();
</script>


<div id="equipmentDetailModal" class="fixed inset-0 z-[10000] hidden items-center justify-center bg-slate-950/60 backdrop-blur-sm p-3 sm:p-6" onclick="if(event.target===this) closeEquipmentModal('equipmentDetailModal')" aria-hidden="true">
  <section class="w-full max-w-4xl max-h-[92vh] overflow-hidden rounded-2xl bg-white shadow-2xl flex flex-col" role="dialog" aria-modal="true" aria-labelledby="equipmentDetailTitle">
    <header class="flex items-center justify-between gap-3 border-b border-slate-200 px-5 py-4 sm:px-6">
      <div><p class="text-xs font-semibold uppercase tracking-wider text-blue-600">Maintenance X</p><h2 id="equipmentDetailTitle" class="text-lg sm:text-xl font-bold text-slate-900">Detail Peralatan</h2></div>
      <button type="button" onclick="closeEquipmentModal('equipmentDetailModal')" class="rounded-xl p-2 text-slate-500 hover:bg-slate-100" aria-label="Tutup">✕</button>
    </header>
    <div class="overflow-y-auto p-5 sm:p-6">
      <div class="flex flex-col sm:flex-row gap-5 items-start">
        <div class="w-full sm:w-52 h-44 sm:h-40 shrink-0 overflow-hidden rounded-xl bg-slate-100 flex items-center justify-center"><img data-popup tabindex="0" id="equipmentDetailPhoto" src="" alt="Foto peralatan" class="hidden h-full w-full object-cover"><span id="equipmentDetailPhotoFallback" class="text-sm text-slate-400">Foto belum tersedia</span></div>
        <div class="min-w-0 flex-1"><span id="equipmentDetailCode" class="inline-flex rounded-lg bg-blue-50 px-2.5 py-1 font-mono text-xs font-bold text-blue-700"></span><h3 id="equipmentDetailName" class="mt-2 text-2xl font-bold text-slate-900 break-words"></h3><span id="equipmentDetailStatus" class="mt-3 inline-flex rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700"></span></div>
      </div>
      <div class="mt-6"><h3 class="mb-3 text-sm font-bold uppercase tracking-wide text-slate-500">Informasi Umum</h3><div class="grid grid-cols-1 sm:grid-cols-2 gap-3" id="equipmentDetailFields"></div></div>
      <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-3"><div class="rounded-xl bg-slate-50 p-4"><p class="text-xs font-semibold text-slate-400">SPESIFIKASI</p><p id="equipmentDetailSpecification" class="mt-1 text-sm font-semibold text-slate-800 whitespace-pre-wrap"></p></div><div class="rounded-xl bg-slate-50 p-4"><p class="text-xs font-semibold text-slate-400">DESKRIPSI</p><p id="equipmentDetailDescription" class="mt-1 text-sm text-slate-700 whitespace-pre-wrap"></p></div></div>
    </div>
    <footer class="flex justify-end gap-2 border-t border-slate-200 px-5 py-4"><button type="button" onclick="closeEquipmentModal('equipmentDetailModal')" class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Tutup</button></footer>
  </section>
</div>


<div id="equipmentQrModal" class="fixed inset-0 z-[10001] hidden items-center justify-center bg-slate-950/60 backdrop-blur-sm p-3" onclick="if(event.target===this) closeEquipmentModal('equipmentQrModal')" aria-hidden="true">
  <section class="w-full max-w-md overflow-hidden rounded-2xl bg-white shadow-2xl" role="dialog" aria-modal="true" aria-labelledby="equipmentQrTitle">
    <header class="flex items-center justify-between border-b border-slate-200 px-5 py-4"><h2 id="equipmentQrTitle" class="text-lg font-bold text-slate-900">QR Code Peralatan</h2><button type="button" onclick="closeEquipmentModal('equipmentQrModal')" class="rounded-xl p-2 text-slate-500 hover:bg-slate-100" aria-label="Tutup">✕</button></header>
    <div class="p-6 text-center"><div class="mx-auto flex h-64 w-64 max-w-full items-center justify-center rounded-xl border border-slate-100 bg-white p-3"><img id="equipmentQrImage" src="" alt="QR Code peralatan" class="max-h-full max-w-full"></div><p id="equipmentQrCode" class="mt-4 font-mono text-sm font-bold text-slate-800"></p><p id="equipmentQrName" class="mt-1 text-sm text-slate-500"></p></div>
    <footer class="flex flex-wrap justify-center gap-2 border-t border-slate-200 px-5 py-4"><a id="equipmentQrDownload" href="#" download class="rounded-xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Unduh QR</a><button type="button" onclick="printEquipmentQr()" class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Cetak QR</button><button type="button" onclick="closeEquipmentModal('equipmentQrModal')" class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Tutup</button></footer>
  </section>
</div>

<script>
function openEquipmentDetail(row) {
  if (!row) return;
  const d = row.dataset;
  const put = (id, value) => { const el=document.getElementById(id); if(el) el.textContent=(value && String(value).trim()) ? value : '-'; };
  put('equipmentDetailCode',d.code); put('equipmentDetailName',d.name); put('equipmentDetailStatus',d.status);
  put('equipmentDetailSpecification',d.specification); put('equipmentDetailDescription',d.description);
  const photo=document.getElementById('equipmentDetailPhoto'), fallback=document.getElementById('equipmentDetailPhotoFallback');
  if(d.photo){ photo.src=d.photo; photo.classList.remove('hidden'); fallback.classList.add('hidden'); photo.onerror=()=>{photo.classList.add('hidden');fallback.classList.remove('hidden');}; }
  else {photo.removeAttribute('src');photo.classList.add('hidden');fallback.classList.remove('hidden');}
  const fields=[['Lokasi',d.location],['Tahun',d.year],['Kondisi',d.condition],['Jumlah',d.quantity],['Nomor Seri / No. Aset',d.serial],['Penanggung Jawab',d.person],['Kelompok',d.group],['Kategori',d.category],['Nilai Taksiran',d.value]];
  document.getElementById('equipmentDetailFields').innerHTML=fields.map(([label,value])=>`<div class="rounded-xl border border-slate-200 p-3"><p class="text-xs text-slate-400">${escapeEquipmentText(label)}</p><p class="mt-1 text-sm font-semibold text-slate-800 break-words">${escapeEquipmentText(value || '-')}</p></div>`).join('');
  showEquipmentModal('equipmentDetailModal');
}
function openEquipmentQr(row) {
  if (!row) return; const d=row.dataset; const url=d.qrUrl;
  document.getElementById('equipmentQrImage').src=url;
  document.getElementById('equipmentQrDownload').href=url;
  document.getElementById('equipmentQrCode').textContent=d.code || '';
  document.getElementById('equipmentQrName').textContent=d.name || '';
  showEquipmentModal('equipmentQrModal');
}
function escapeEquipmentText(value){return String(value ?? '-').replace(/[&<>"']/g, c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));}
function showEquipmentModal(id){const el=document.getElementById(id);el.classList.remove('hidden');el.classList.add('flex');el.setAttribute('aria-hidden','false');document.body.classList.add('overflow-hidden');}
function closeEquipmentModal(id){const el=document.getElementById(id);if(!el)return;el.classList.add('hidden');el.classList.remove('flex');el.setAttribute('aria-hidden','true');if(!document.querySelector('#equipmentDetailModal.flex, #equipmentQrModal.flex'))document.body.classList.remove('overflow-hidden');}
function printEquipmentQr(){const img=document.getElementById('equipmentQrImage');const code=document.getElementById('equipmentQrCode').textContent;const name=document.getElementById('equipmentQrName').textContent;const w=window.open('','_blank','width=600,height=700');if(!w)return;w.document.write(`<html><head><title>QR ${escapeEquipmentText(code)}</title><style>body{font-family:Arial;text-align:center;padding:40px}img{width:280px;height:280px;object-fit:contain}</style></head><body><h2>${escapeEquipmentText(code)}</h2><p>${escapeEquipmentText(name)}</p><img src="${img.src}" onload="window.print()"></body></html>`);w.document.close();}
document.addEventListener('keydown',e=>{if(e.key==='Escape'){closeEquipmentModal('equipmentDetailModal');closeEquipmentModal('equipmentQrModal');}});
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