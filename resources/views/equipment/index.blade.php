@extends('layouts.app')

@section('title', 'Peralatan - Maintenance X')

@section('page_title', 'Peralatan')

@section('content')

<div class="space-y-6">


{{-- Header Section & Actions --}}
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
    <a href="{{ route('equipment.export.pdf', request()->query()) }}" class="px-4 py-2.5 bg-rose-600 hover:bg-rose-700 text-white text-sm font-semibold rounded-xl transition">Export PDF</a>
    <a href="{{ route('equipment.locations') }}" class="px-4 py-2.5 bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 text-sm font-semibold rounded-xl transition flex items-center justify-center">Lokasi Peralatan</a>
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

{{-- Pencarian & Filter --}}
<form method="GET" action="{{ route('equipment.index') }}" class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col sm:flex-row gap-3">
    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari kode, nama, spesifikasi, atau lokasi..."
           class="flex-1 px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
    <select name="group" class="px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
        <option value="">Semua kelompok</option>
        @foreach(['PRODUKSI', 'KANTOR', 'KENDARAAN'] as $g)
            <option value="{{ $g }}" @selected(request('group') === $g)>{{ $g }}</option>
        @endforeach
    </select>
    <select name="category" class="px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
        <option value="">Semua kategori</option>
        <option value="UTILITY" @selected(request('category') === 'UTILITY')>Utility</option>
        <option value="NON_UTILITY" @selected(request('category') === 'NON_UTILITY')>Non-Utility</option>
    </select>
    <select name="division" class="px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
        <option value="">Semua divisi</option>
        @foreach($divisions as $d)
            <option value="{{ $d }}" @selected(request('division') === $d)>{{ $d }}</option>
        @endforeach
    </select>
    <select name="floor" class="px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
        <option value="">Semua lantai</option>
        @foreach($floors as $f)
            <option value="{{ $f }}" @selected(request('floor') === $f)>{{ $f }}</option>
        @endforeach
    </select>
    <button type="submit" class="px-4 py-2.5 bg-slate-800 hover:bg-slate-900 text-white text-sm font-semibold rounded-xl transition">Cari</button>
    @if(request('q') || request('group') || request('category') || request('division') || request('floor'))
        <a href="{{ route('equipment.index') }}" class="px-4 py-2.5 text-sm font-semibold text-slate-500 hover:text-slate-800 flex items-center justify-center">Reset</a>
    @endif
</form>

{{-- Main Card & Data Table --}}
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

                @forelse($equipment as $e)

                    @php

                        $statusStyle = [
                            'ACTIVE' => 'bg-emerald-50 text-emerald-700 border-emerald-200',

                            'MAINTENANCE' => 'bg-amber-50 text-amber-700 border-amber-200',

                            'INACTIVE' => 'bg-slate-100 text-slate-600 border-slate-200',

                        ][strtoupper($e->status)] ?? 'bg-slate-50 text-slate-700 border-slate-200';

                    @endphp

                    <tr class="hover:bg-blue-50/60 transition cursor-pointer" onclick="if (!event.target.closest('a,button,form,input,select')) window.location.href = this.dataset.href" data-href="{{ route('equipment.show', $e) }}" title="Klik untuk melihat detail peralatan">

                        {{-- Equipment Code --}}
                        <td class="py-4 px-5 font-mono font-bold text-slate-900">
                            {{ $e->equipment_code }}
                        </td>

                        {{-- Equipment Name --}}
                        <td class="py-4 px-5 font-semibold text-slate-800">
                            <div class="relative inline-flex items-center gap-3 equipment-preview-trigger"
                                 data-name="{{ $e->name }}" data-code="{{ $e->equipment_code }}"
                                 data-location="{{ $e->full_location ?: '-' }}"
                                 data-responsible="{{ $e->responsible_person ?: 'Belum ditentukan' }}"
                                 data-specification="{{ $e->specification ?: '-' }}"
                                 data-photo="{{ $e->photo_path ? asset('storage/' . $e->photo_path) : '' }}"
                                 data-qr="{{ route('equipment.qr', $e) }}">
                            @if($e->photo_path)
                                <img src="{{ asset('storage/' . $e->photo_path) }}" alt="Foto {{ $e->name }}" class="w-12 h-12 rounded-xl object-cover border border-slate-200">
                            @else
                                <div class="w-12 h-12 rounded-xl bg-slate-100 text-slate-400 flex items-center justify-center text-xs font-bold">IMG</div>
                            @endif
                            <div>
                            <a href="{{ route('equipment.show', $e) }}"
                               class="text-slate-800 hover:text-blue-700 hover:underline underline-offset-4 transition"
                               title="Lihat detail {{ $e->name }}">
                                {{ $e->name }}
                            </a>
                            @if($e->asset_group || $e->category || $e->specification)
                                <div class="mt-1 flex flex-wrap items-center gap-1.5">
                                    @if($e->asset_group)
                                        <span class="px-1.5 py-0.5 text-[10px] font-semibold rounded bg-slate-100 text-slate-500 uppercase">{{ $e->asset_group }}</span>
                                    @endif
                                    @if($e->category)
                                        <span class="px-1.5 py-0.5 text-[10px] font-semibold rounded uppercase {{ $e->category === 'UTILITY' ? 'bg-amber-100 text-amber-700' : 'bg-sky-100 text-sky-700' }}">{{ $e->category === 'UTILITY' ? 'Utility' : 'Non-Utility' }}</span>
                                    @endif
                                    @if($e->specification)
                                        <span class="text-xs font-normal text-slate-400">{{ $e->specification }}</span>
                                    @endif
                                </div>
                            @endif
                            </div>
                            </div>
                        </td>

                        {{-- Penanggung Jawab --}}
                        <td class="py-4 px-5 text-slate-600 whitespace-nowrap">
                            {{ $e->responsible_person ?: '-' }}
                        </td>

                        {{-- Location --}}
                        <td class="py-4 px-5 text-slate-600">
                            {{ $e->full_location ?: '-' }}
                        </td>

                        {{-- Year --}}
                        <td class="py-4 px-5 text-slate-600">
                            {{ $e->year_acquired ?: '-' }}
                        </td>

                        {{-- Condition --}}
                        <td class="py-4 px-5 text-slate-600">
                            {{ $e->condition_rate !== null ? number_format((float) $e->condition_rate * 100, 0) . '%' : '-' }}
                        </td>

                        {{-- Qty --}}
                        <td class="py-4 px-5 text-slate-600">
                            {{ $e->quantity ?? '-' }}
                        </td>

                        {{-- Estimated Value --}}
                        <td class="py-4 px-5 text-slate-600 whitespace-nowrap">
                            {{ $e->estimated_value !== null ? 'Rp ' . number_format((float) $e->estimated_value, 0, ',', '.') : '-' }}
                        </td>

                        {{-- Description --}}
                        <td
                            class="py-4 px-5 text-slate-500 max-w-xs truncate"
                            title="{{ $e->description }}"
                        >
                            {{ $e->description ?: '-' }}
                        </td>

                        {{-- Status --}}
                        <td class="py-4 px-5">

                            <span class="inline-block px-2.5 py-1 text-[11px] font-semibold rounded-full border {{ $statusStyle }}">
                                {{ \App\Support\Label::text($e->status) }}
                            </span>

                        </td>

                        {{-- Action --}}
                        <td class="py-4 px-5">

                            <div class="flex items-center justify-end gap-2">

                                {{-- Detail --}}
                                <a
                                    href="{{ route('equipment.show', $e) }}"
                                    class="px-3 py-1.5 bg-slate-50 hover:bg-slate-100 text-slate-700 border border-slate-200 text-xs font-semibold rounded-lg transition"
                                >
                                    Detail
                                </a>

                                {{-- Edit --}}
                                <a
                                    href="{{ route('equipment.edit', $e) }}"
                                    class="px-3 py-1.5 bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-200 text-xs font-semibold rounded-lg transition"
                                >
                                    Ubah
                                </a>

                                {{-- QR Code --}}
                                <a
                                    href="{{ route('equipment.qr', $e) }}"
                                    target="_blank"
                                    class="px-3 py-1.5 bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 text-xs font-semibold rounded-lg transition"
                                >
                                    Kode QR
                                </a>

                                {{-- Delete --}}
                                <form
                                    method="POST"
                                    action="{{ route('equipment.destroy', $e) }}"
                                    onsubmit="return confirm('Hapus peralatan ini?')"
                                    class="inline-block"
                                >
                                    @csrf

                                    @method('DELETE')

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

                @empty

                    <tr>

                        <td
                            colspan="11"
                            class="py-12 text-center text-slate-400 text-sm font-medium"
                        >
                            Belum ada peralatan terdaftar.
                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{-- Pagination --}}
    @if($equipment->hasPages())

        <div class="p-4 border-t border-slate-100">
            {{ $equipment->links() }}
        </div>

    @endif

</div>

</div>

<div id="equipmentHoverPreview" class="hidden fixed z-[100] w-[340px] max-w-[calc(100vw-16px)] bg-white border border-slate-200 rounded-2xl shadow-2xl p-4 pointer-events-none">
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
    </div>
</div>

<script>
(() => {
    const preview = document.getElementById('equipmentHoverPreview');
    if (!preview) return;

    const photo = document.getElementById('equipmentPreviewPhoto');
    const photoPlaceholder = document.getElementById('equipmentPreviewPhotoPlaceholder');
    const qr = document.getElementById('equipmentPreviewQr');

    const setText = (id, value) => {
        const element = document.getElementById(id);
        if (element) element.textContent = value || '-';
    };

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

            if (trigger.dataset.qr) {
                qr.src = trigger.dataset.qr;
                qr.classList.remove('hidden');
            } else {
                qr.removeAttribute('src');
                qr.classList.add('hidden');
            }

            preview.classList.remove('hidden');
            position(event);
        });

        trigger.addEventListener('mousemove', position);
        trigger.addEventListener('mouseleave', hide);
    });

    function position(event) {
        const margin = 8;
        const previewWidth = preview.offsetWidth || 340;
        const previewHeight = preview.offsetHeight || 300;
        let left = event.clientX + 18;
        let top = event.clientY + 18;

        if (left + previewWidth > window.innerWidth - margin) {
            left = event.clientX - previewWidth - 18;
        }
        if (top + previewHeight > window.innerHeight - margin) {
            top = window.innerHeight - previewHeight - margin;
        }

        preview.style.left = Math.max(margin, left) + 'px';
        preview.style.top = Math.max(margin, top) + 'px';
    }
})();
</script>

{{-- Add Equipment Modal --}}

<div
    id="equipmentModal"
    class="fixed inset-0 z-50 bg-slate-900/40 backdrop-blur-sm hidden items-center justify-center p-4"
>


<div class="bg-white w-full max-w-2xl rounded-2xl shadow-xl border border-slate-200 overflow-y-auto max-h-[90vh] relative animate-in fade-in zoom-in-95 duration-150">

    {{-- Modal Header --}}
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


    {{-- Modal Body Form --}}
    <form
        method="POST"
        action="{{ route('equipment.store') }}"
        class="p-6 space-y-4"
    >

        @csrf

        {{-- Equipment Code --}}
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

        {{-- Name --}}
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

        {{-- Penanggung Jawab --}}
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1" for="responsible_person_new">Penanggung Jawab</label>
            <input id="responsible_person_new" type="text" name="responsible_person" maxlength="150"
                   placeholder="Nama orang yang bertanggung jawab atas peralatan"
                   value="{{ old('responsible_person') }}"
                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
            @error('responsible_person')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
        </div>

        {{-- Location --}}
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

        {{-- Divisi & Lantai --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Divisi</label>
                <input type="text" name="division" list="modal-list-divisi" maxlength="100" placeholder="mis. Produksi" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
                <datalist id="modal-list-divisi">@foreach($divisions as $d)<option value="{{ $d }}">@endforeach</datalist>
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Lantai</label>
                <input type="text" name="floor" list="modal-list-lantai" maxlength="30" placeholder="mis. 1 atau Basement" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
                <datalist id="modal-list-lantai">@foreach($floors as $f)<option value="{{ $f }}">@endforeach</datalist>
            </div>
        </div>

        {{-- Description --}}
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

        {{-- Status --}}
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
                        <option value="UTILITY" @selected(old('category') === 'UTILITY')>Utility</option>
                        <option value="NON_UTILITY" @selected(old('category') === 'NON_UTILITY')>Non-Utility</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1" for="asset_group_f">Kelompok</label>
                    <select id="asset_group_f" name="asset_group" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
                        <option value="">-</option>
                        @foreach(['PRODUKSI', 'KANTOR', 'KENDARAAN'] as $g)
                            <option value="{{ $g }}" @selected(old('asset_group') === $g)>{{ $g }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1" for="specification_f">Spesifikasi</label>
                    <input id="specification_f" name="specification" type="text" maxlength="150" value="{{ old('specification') }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1" for="year_acquired_f">Tahun</label>
                    <input id="year_acquired_f" name="year_acquired" type="number" min="1900" max="2100" step="1" value="{{ old('year_acquired') }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1" for="condition_percent_f">Kondisi (%)</label>
                    <input id="condition_percent_f" name="condition_percent" type="number" min="0" max="100" step="any" value="{{ old('condition_percent') }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1" for="quantity_f">Jumlah</label>
                    <input id="quantity_f" name="quantity" type="number" min="0" step="1" value="{{ old('quantity') }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1" for="unit_price_f">Harga Satuan (Rp)</label>
                    <input id="unit_price_f" name="unit_price" type="number" min="0" step="any" value="{{ old('unit_price') }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1" for="total_value_f">Jumlah (Rp)</label>
                    <input id="total_value_f" name="total_value" type="number" min="0" step="any" value="{{ old('total_value') }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1" for="estimated_value_f">Harga Taksiran (Rp)</label>
                    <input id="estimated_value_f" name="estimated_value" type="number" min="0" step="any" value="{{ old('estimated_value') }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
                </div>
            </div>
        </div>

        {{-- Submit Button --}}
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

@endsection
