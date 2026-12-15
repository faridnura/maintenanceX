@extends('layouts.app')

@section('title', 'Validasi ' . $report->report_number)
@section('page_title', 'Validasi Estimasi Biaya')

@section('content')
@php use App\Support\Money; @endphp
<div class="space-y-6">
    <a href="{{ route('cost-validation.index') }}" class="text-xs font-semibold text-slate-500 hover:text-slate-800">&larr; Kembali ke antrean validasi</a>

    <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-sm space-y-3">
        <div class="flex flex-wrap items-center gap-3">
            <h2 class="text-xl font-bold text-slate-900 font-mono">{{ $report->report_number }}</h2>
            @include('partials.mr-badge', ['status' => $report->status])
            <a href="{{ route('report-queue.show', $report) }}" class="text-xs font-semibold text-blue-600 hover:underline">Lihat laporan awal</a>
        </div>
        @include('partials.report-flow', ['status' => $report->status])
        <p class="text-sm text-slate-600"><b>{{ $report->equipment->name ?? '-' }}</b> &middot; pelapor {{ $report->reporter->username ?? '-' }}</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-sm space-y-3">
                <h3 class="font-bold text-slate-800 border-b border-slate-100 pb-3">Laporan Awal Operator</h3>
                <p class="text-sm text-slate-600 whitespace-pre-line">{{ $report->description }}</p>
                @include('partials.report-attachments', ['items' => $report->attachments->where('type', 'REPORT')])
            </div>

            <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-sm space-y-3">
                <h3 class="font-bold text-slate-800 border-b border-slate-100 pb-3">Hasil Inspeksi & Estimasi Teknisi</h3>
                @include('partials.inspection-summary', ['inspection' => $inspection])
                @include('partials.report-attachments', ['items' => $inspection->attachments])
            </div>

            @if($canAct)
                <form method="POST" action="{{ route('cost-validation.correct', $report) }}" class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-sm space-y-4">
                    @csrf @method('PUT')
                    <h3 class="font-bold text-slate-800 border-b border-slate-100 pb-3">Koreksi Estimasi (opsional)</h3>
                    <p class="text-xs text-slate-500">Nilai sebelum dan sesudah koreksi tersimpan di riwayat audit. Harga katalog sparepart ditampilkan sebagai acuan.</p>

                    @foreach($inspection->items as $i => $item)
                        @php $cat = $item->sparepart_id ? optional($spareparts->firstWhere('id', $item->sparepart_id)) : null; @endphp
                        <div class="grid grid-cols-12 gap-2 items-end">
                            <input type="hidden" name="items[{{ $i }}][id]" value="{{ $item->id }}">
                            <div class="col-span-12 sm:col-span-5 text-sm"><span class="text-xs text-slate-400 block">Sparepart</span>{{ $item->name }}
                                @if($cat && $cat->price !== null)<span class="block text-[11px] text-slate-400">Katalog: {{ Money::format($cat->price) }}</span>@endif
                            </div>
                            <div class="col-span-5 sm:col-span-2"><label class="text-xs text-slate-400">Jumlah</label>
                                <input type="number" min="1" name="items[{{ $i }}][quantity]" value="{{ old("items.$i.quantity", $item->quantity) }}" class="w-full px-2.5 py-2 rounded-lg border border-slate-300 text-sm"></div>
                            <div class="col-span-7 sm:col-span-5"><label class="text-xs text-slate-400">Harga satuan</label>
                                <input type="text" inputmode="decimal" name="items[{{ $i }}][unit_price]" value="{{ old("items.$i.unit_price", $item->unit_price) }}" class="w-full px-2.5 py-2 rounded-lg border border-slate-300 text-sm"></div>
                            @error("items.$i.unit_price")<p class="col-span-12 text-xs text-rose-600">{{ $message }}</p>@enderror
                            @error("items.$i.quantity")<p class="col-span-12 text-xs text-rose-600">{{ $message }}</p>@enderror
                        </div>
                    @endforeach

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div><label class="text-xs text-slate-400">Jasa teknisi</label>
                            <input type="text" inputmode="decimal" name="labor_cost" value="{{ old('labor_cost', $inspection->labor_cost) }}" class="w-full px-2.5 py-2 rounded-lg border border-slate-300 text-sm">
                            @error('labor_cost')<p class="text-xs text-rose-600">{{ $message }}</p>@enderror</div>
                        <div><label class="text-xs text-slate-400">Biaya lain</label>
                            <input type="text" inputmode="decimal" name="other_cost" value="{{ old('other_cost', $inspection->other_cost) }}" class="w-full px-2.5 py-2 rounded-lg border border-slate-300 text-sm">
                            @error('other_cost')<p class="text-xs text-rose-600">{{ $message }}</p>@enderror</div>
                        <div><label class="text-xs text-slate-400">Keterangan biaya lain</label>
                            <input type="text" name="other_cost_note" value="{{ old('other_cost_note', $inspection->other_cost_note) }}" class="w-full px-2.5 py-2 rounded-lg border border-slate-300 text-sm"></div>
                    </div>
                    <div>
                        <label class="text-xs text-slate-400">Alasan koreksi *</label>
                        <textarea name="note" rows="2" required minlength="5" maxlength="1000" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm">{{ old('note') }}</textarea>
                        @error('note')<p class="text-xs text-rose-600">{{ $message }}</p>@enderror
                    </div>
                    <button class="min-h-[44px] px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white text-sm font-semibold rounded-xl">Simpan Koreksi</button>
                </form>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <form method="POST" action="{{ route('cost-validation.revision', $report) }}" class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm space-y-2">
                        @csrf
                        <h3 class="font-bold text-slate-800">Minta Revisi Teknisi</h3>
                        <textarea name="note" rows="3" required minlength="5" maxlength="1000" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm" placeholder="Alasan revisi"></textarea>
                        <button class="px-4 py-2 bg-orange-50 hover:bg-orange-100 text-orange-700 text-sm font-semibold rounded-xl">Kembalikan ke Teknisi</button>
                    </form>

                    <form method="POST" action="{{ route('cost-validation.validate', $report) }}" class="bg-white p-5 rounded-2xl border border-emerald-200 shadow-sm space-y-2"
                          onsubmit="if(!confirm('Validasi estimasi dan teruskan ke Supervisor? Estimasi akan terkunci.')) return false; this.querySelector('[type=submit]').disabled=true;">
                        @csrf
                        <h3 class="font-bold text-emerald-800">Validasi & Teruskan ke Persetujuan</h3>
                        @if($inspection->hasUnverifiedPrices())
                            <p class="text-xs text-amber-700 bg-amber-50 border border-amber-200 rounded-lg p-2">Ada harga yang belum terverifikasi dengan data katalog. Catatan dasar harga wajib diisi.</p>
                        @endif
                        <textarea name="note" rows="2" maxlength="1000" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm" placeholder="Catatan validasi">{{ old('note') }}</textarea>
                        <label class="flex items-start gap-2 text-xs text-slate-700"><input type="checkbox" name="confirmed" value="1" class="mt-0.5"> Harga satuan dan kuantitas telah saya periksa.</label>
                        @error('confirmed')<p class="text-xs text-rose-600">{{ $message }}</p>@enderror
                        <button type="submit" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 disabled:opacity-60 text-white text-sm font-semibold rounded-xl">Validasi</button>
                    </form>
                </div>
            @elseif($report->status === 'PENDING_COST_VALIDATION')
                <p class="text-xs text-slate-500 bg-slate-50 border border-slate-200 rounded-xl p-3">Anda tidak berwenang memvalidasi laporan ini (mis. Anda adalah pelapor atau teknisi inspeksinya).</p>
            @endif
        </div>

        <div class="space-y-6">
            <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-sm">
                <h3 class="font-bold text-slate-800 border-b border-slate-100 pb-3 mb-4">Riwayat Revisi Estimasi</h3>
                <ol class="space-y-4 text-sm">
                    @forelse($inspection->audits as $a)
                        <li>
                            <p class="font-semibold text-slate-800">{{ str_replace('_', ' ', $a->action) }}</p>
                            <p class="text-xs text-slate-400">{{ $a->user->username ?? '-' }} &middot; {{ optional($a->created_at)->format('d/m/Y H:i') }}</p>
                            @if($a->before || $a->after)
                                <p class="text-xs text-slate-600 mt-1">
                                    @if($a->before)Sebelum: <b>{{ Money::format($a->before['total_estimate'] ?? 0) }}</b>@endif
                                    @if($a->before && $a->after) &rarr; @endif
                                    @if($a->after)Sesudah: <b>{{ Money::format($a->after['total_estimate'] ?? 0) }}</b>@endif
                                </p>
                            @endif
                            @if($a->note)<p class="text-xs text-slate-600 bg-slate-50 border border-slate-100 rounded-lg px-2 py-1 mt-1">{{ $a->note }}</p>@endif
                        </li>
                    @empty
                        <li class="text-xs text-slate-400">Belum ada riwayat.</li>
                    @endforelse
                </ol>
            </div>
            <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-sm">
                <h3 class="font-bold text-slate-800 border-b border-slate-100 pb-3 mb-4">Riwayat Status</h3>
                @include('partials.report-timeline', ['histories' => $report->statusHistories, 'noteVisible' => null])
            </div>
        </div>
    </div>
</div>
@endsection
