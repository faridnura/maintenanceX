@extends('layouts.app')

@section('title', 'Inspeksi ' . $report->report_number)
@section('page_title', 'Inspeksi Peralatan')

@section('content')
@php
    $editable = $inspection && $inspection->isEditable() && $inspection->status !== 'ASSIGNED'
        && in_array($report->status, ['INSPECTION_IN_PROGRESS', 'COST_REVISION_REQUIRED'], true);
    $rows = old('items', $inspection ? $inspection->items->map(fn ($i) => [
        'sparepart_id' => $i->sparepart_id, 'name' => $i->name, 'quantity' => $i->quantity, 'unit_price' => $i->unit_price,
    ])->all() : []);
@endphp
<div class="space-y-6">
    <a href="{{ route('inspections.index') }}" class="text-xs font-semibold text-slate-500 hover:text-slate-800">&larr; Kembali ke tugas inspeksi</a>

    <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-sm space-y-3">
        <div class="flex flex-wrap items-center gap-3">
            <h2 class="text-xl font-bold text-slate-900 font-mono">{{ $report->report_number }}</h2>
            @include('partials.mr-badge', ['status' => $report->status])
            @include('partials.wo-badge', ['priority' => $report->priority])
        </div>
        @include('partials.report-flow', ['status' => $report->status])
    </div>

    @if($inspection && $inspection->status === 'REVISION_REQUIRED' && $inspection->return_reason)
        <div class="bg-orange-50 border border-orange-200 rounded-2xl p-5 text-sm text-orange-800">
            <b>Admin meminta revisi:</b> <span class="whitespace-pre-line">{{ $inspection->return_reason }}</span>
        </div>
    @endif

    <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-sm space-y-3">
        <h3 class="font-bold text-slate-800 border-b border-slate-100 pb-3">Laporan Operator</h3>
        <p class="text-sm text-slate-600"><b>{{ $report->equipment->name ?? '-' }}</b> ({{ $report->equipment->equipment_code ?? '' }}) &middot; kejadian {{ optional($report->incident_at)->format('d/m/Y H:i') }} &middot; {{ $report->equipment_condition === 'STOPPED' ? 'alat berhenti' : 'alat masih beroperasi' }}</p>
        <p class="text-sm text-slate-600 bg-slate-50 p-4 rounded-xl border border-slate-100 whitespace-pre-line">{{ $report->description }}</p>
        @include('partials.report-attachments', ['items' => $report->attachments->where('type', 'REPORT')])
    </div>

    @if($inspection && $inspection->status === 'ASSIGNED')
        <form method="POST" action="{{ route('inspections.accept', $report) }}" class="bg-white p-5 rounded-2xl border border-blue-200 shadow-sm">
            @csrf
            <p class="text-sm text-slate-600 mb-3">Terima tugas ini untuk mulai mengisi hasil inspeksi.</p>
            <button class="min-h-[44px] px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl">Terima Tugas Inspeksi</button>
        </form>
    @elseif($editable)
        <form method="POST" action="{{ route('inspections.save', $report) }}" enctype="multipart/form-data" id="inspectionForm"
              class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-sm space-y-5">
            @csrf @method('PUT')
            <h3 class="font-bold text-slate-800 border-b border-slate-100 pb-3">Hasil Pemeriksaan</h3>

            @foreach(['symptoms' => 'Gejala *', 'root_cause' => 'Penyebab kerusakan *', 'damaged_components' => 'Komponen yang rusak', 'recommended_action' => 'Tindakan perbaikan yang direkomendasikan *'] as $f => $label)
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1" for="{{ $f }}">{{ $label }}</label>
                    <textarea id="{{ $f }}" name="{{ $f }}" rows="3" maxlength="5000" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">{{ old($f, $inspection->$f) }}</textarea>
                    @error($f)<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
                </div>
            @endforeach

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Tingkat kerusakan *</label>
                    <select name="damage_level" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
                        <option value="">— Pilih —</option>
                        @foreach($damageLevels as $k => $v)<option value="{{ $k }}" @selected(old('damage_level', $inspection->damage_level) === $k)>{{ $v }}</option>@endforeach
                    </select>
                    @error('damage_level')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Kebutuhan *</label>
                    <select name="recommendation_type" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
                        <option value="">— Pilih —</option>
                        @foreach($recommendations as $k => $v)<option value="{{ $k }}" @selected(old('recommendation_type', $inspection->recommendation_type) === $k)>{{ $v }}</option>@endforeach
                    </select>
                    @error('recommendation_type')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="space-y-3">
                <div class="flex items-center justify-between">
                    <h4 class="font-bold text-slate-800 text-sm">Kebutuhan Sparepart (ESTIMASI)</h4>
                    <button type="button" id="addRow" class="px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-xs font-semibold rounded-lg">+ Tambah baris</button>
                </div>
                @error('items')<p class="text-xs text-rose-600">{{ $message }}</p>@enderror
                <div id="itemRows" class="space-y-2"></div>
                <p class="text-[11px] text-slate-400">Pilih dari katalog agar harga terisi otomatis dan ditandai terverifikasi. Harga manual ditandai “belum terverifikasi”. Subtotal dan total dihitung ulang oleh sistem saat disimpan.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div><label class="text-sm font-semibold text-slate-700">Estimasi jasa teknisi</label>
                    <input type="text" inputmode="decimal" name="labor_cost" value="{{ old('labor_cost', $inspection->labor_cost) }}" class="w-full px-3 py-2.5 rounded-xl border border-slate-300 text-sm">
                    @error('labor_cost')<p class="text-xs text-rose-600">{{ $message }}</p>@enderror</div>
                <div><label class="text-sm font-semibold text-slate-700">Estimasi biaya lain</label>
                    <input type="text" inputmode="decimal" name="other_cost" value="{{ old('other_cost', $inspection->other_cost) }}" class="w-full px-3 py-2.5 rounded-xl border border-slate-300 text-sm">
                    @error('other_cost')<p class="text-xs text-rose-600">{{ $message }}</p>@enderror</div>
                <div><label class="text-sm font-semibold text-slate-700">Keterangan biaya lain</label>
                    <input type="text" name="other_cost_note" value="{{ old('other_cost_note', $inspection->other_cost_note) }}" class="w-full px-3 py-2.5 rounded-xl border border-slate-300 text-sm">
                    @error('other_cost_note')<p class="text-xs text-rose-600">{{ $message }}</p>@enderror</div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Foto hasil inspeksi</label>
                <input type="file" name="photos[]" multiple accept="image/jpeg,image/png,image/webp" class="block text-sm">
                @error('photos.*')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
                @include('partials.report-attachments', ['items' => $inspection->attachments])
            </div>

            <div class="flex flex-wrap justify-end gap-2 pt-2 border-t border-slate-100">
                <button type="submit" class="min-h-[44px] px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold rounded-xl">Simpan Draft</button>
                <button type="submit" formaction="{{ route('inspections.submit', $report) }}" formmethod="POST" name="_method" value="POST"
                        onclick="return confirm('Kirim hasil inspeksi ke Admin? Pastikan data sudah benar.');"
                        class="min-h-[44px] px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-xl">Kirim ke Admin</button>
            </div>
        </form>

        <script>
            (function () {
                var catalog = @json($spareparts->map(fn ($s) => ['id' => $s->id, 'label' => $s->code . ' — ' . $s->name, 'price' => $s->price])->values());
                var rows = @json(array_values($rows));
                var box = document.getElementById('itemRows');
                var n = 0;

                function esc(v) { return String(v == null ? '' : v).replace(/"/g, '&quot;'); }

                function addRow(r) {
                    r = r || {};
                    var i = n++;
                    var opts = '<option value="">Manual (non-katalog)</option>' + catalog.map(function (c) {
                        return '<option value="' + c.id + '" data-price="' + esc(c.price) + '"' + (String(r.sparepart_id) === String(c.id) ? ' selected' : '') + '>' + esc(c.label) + '</option>';
                    }).join('');
                    var d = document.createElement('div');
                    d.className = 'grid grid-cols-12 gap-2 items-end bg-slate-50 p-2 rounded-xl';
                    d.innerHTML =
                        '<div class="col-span-12 sm:col-span-4"><select name="items[' + i + '][sparepart_id]" class="w-full px-2 py-2 rounded-lg border border-slate-300 text-xs">' + opts + '</select></div>' +
                        '<div class="col-span-12 sm:col-span-3"><input type="text" name="items[' + i + '][name]" placeholder="Nama (jika manual)" value="' + esc(r.name) + '" class="w-full px-2 py-2 rounded-lg border border-slate-300 text-xs"></div>' +
                        '<div class="col-span-4 sm:col-span-1"><input type="number" min="1" name="items[' + i + '][quantity]" placeholder="Qty" value="' + esc(r.quantity || 1) + '" class="w-full px-2 py-2 rounded-lg border border-slate-300 text-xs"></div>' +
                        '<div class="col-span-6 sm:col-span-3"><input type="text" inputmode="decimal" name="items[' + i + '][unit_price]" placeholder="Harga satuan" value="' + esc(r.unit_price) + '" class="w-full px-2 py-2 rounded-lg border border-slate-300 text-xs"></div>' +
                        '<div class="col-span-2 sm:col-span-1"><button type="button" class="w-full py-2 text-rose-600 text-xs font-semibold" aria-label="Hapus baris">✕</button></div>';
                    var sel = d.querySelector('select'), price = d.querySelector('[name$="[unit_price]"]'), name = d.querySelector('[name$="[name]"]');
                    sel.addEventListener('change', function () {
                        var o = sel.options[sel.selectedIndex];
                        if (o.dataset.price !== undefined) { price.value = o.dataset.price; name.value = ''; }
                    });
                    d.querySelector('button').addEventListener('click', function () { d.remove(); });
                    box.appendChild(d);
                }

                document.getElementById('addRow').addEventListener('click', function () { addRow(); });
                rows.forEach(addRow);
            })();
        </script>
    @elseif($inspection)
        <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-sm space-y-3">
            <h3 class="font-bold text-slate-800 border-b border-slate-100 pb-3">Hasil Inspeksi (hanya baca)</h3>
            @include('partials.inspection-summary', ['inspection' => $inspection])
            @include('partials.report-attachments', ['items' => $inspection->attachments])
        </div>
    @endif

    <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-sm">
        <h3 class="font-bold text-slate-800 border-b border-slate-100 pb-3 mb-4">Riwayat</h3>
        @include('partials.report-timeline', ['histories' => $report->statusHistories, 'noteVisible' => null])
    </div>
</div>
@endsection
