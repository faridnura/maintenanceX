@extends('layouts.app')

@section('title', $report->report_number)
@section('page_title', 'Tinjau Laporan')

@section('content')
@php $canReview = auth()->user()->can('review', $report); @endphp
<div class="space-y-6">
    <a href="{{ route('report-queue.index') }}" class="text-xs font-semibold text-slate-500 hover:text-slate-800">&larr; Kembali ke antrean</a>

    <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-sm space-y-3">
        <div class="flex flex-wrap items-center gap-3">
            <h2 class="text-xl font-bold text-slate-900 font-mono">{{ $report->report_number }}</h2>
            @include('partials.mr-badge', ['status' => $report->status])
            @include('partials.wo-badge', ['priority' => $report->priority])
        </div>
        @include('partials.report-flow', ['status' => $report->status])
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-sm space-y-4">
                <h3 class="font-bold text-slate-800 border-b border-slate-100 pb-3">Detail Laporan</h3>
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div><dt class="text-xs text-slate-400">Peralatan</dt><dd class="font-semibold text-slate-800">{{ $report->equipment->name ?? '-' }} <span class="font-mono text-xs text-slate-400">{{ $report->equipment->equipment_code ?? '' }}</span></dd></div>
                    <div><dt class="text-xs text-slate-400">Pelapor</dt><dd class="text-slate-700">{{ $report->reporter->username ?? '-' }}</dd></div>
                    <div><dt class="text-xs text-slate-400">Waktu kejadian</dt><dd class="text-slate-700">{{ optional($report->incident_at)->format('d/m/Y H:i') ?? '-' }}</dd></div>
                    <div><dt class="text-xs text-slate-400">Kondisi alat</dt><dd class="text-slate-700">{{ $report->equipment_condition === 'STOPPED' ? 'Berhenti' : 'Masih beroperasi' }}</dd></div>
                    <div><dt class="text-xs text-slate-400">Laporan dibuat</dt><dd class="text-slate-700">{{ $report->created_at->format('d/m/Y H:i') }}</dd></div>
                    <div><dt class="text-xs text-slate-400">Teknisi inspeksi</dt><dd class="text-slate-700">{{ $report->assignedTechnician->username ?? '-' }}</dd></div>
                </dl>
                <p class="text-sm text-slate-600 bg-slate-50 p-4 rounded-xl border border-slate-100 whitespace-pre-line">{{ $report->description }}</p>
                @if($report->info_request_note)
                    <p class="text-xs text-orange-700 bg-orange-50 border border-orange-200 rounded-xl p-3"><b>Permintaan info terakhir:</b> {{ $report->info_request_note }}</p>
                @endif
                @include('partials.report-attachments', ['items' => $report->attachments->where('type', 'REPORT')])
            </div>

            @if($canReview && in_array($report->status, ['PENDING_ADMIN_REVIEW', 'PENDING_TECHNICIAN_INSPECTION'], true))
                <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-sm space-y-4">
                    <h3 class="font-bold text-slate-800 border-b border-slate-100 pb-3">
                        {{ $report->status === 'PENDING_ADMIN_REVIEW' ? 'Verifikasi & Tugaskan Teknisi' : 'Ganti Teknisi (inspeksi belum diterima)' }}
                    </h3>
                    <form method="POST" action="{{ route('report-queue.assign', $report) }}" class="space-y-3"
                          onsubmit="var b=this.querySelector('[type=submit]'); b.disabled=true;">
                        @csrf
                        <select name="technician_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
                            <option value="">— Pilih teknisi —</option>
                            @foreach($technicians as $t)
                                <option value="{{ $t->id }}" @selected((int) old('technician_id', $report->assigned_technician_id) === $t->id)>{{ $t->username }}</option>
                            @endforeach
                        </select>
                        @error('technician_id')<p class="text-xs text-rose-600">{{ $message }}</p>@enderror
                        <textarea name="note" rows="2" maxlength="1000" placeholder="Catatan untuk teknisi (opsional)" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">{{ old('note') }}</textarea>
                        <label class="flex items-start gap-2 text-sm text-slate-700">
                            <input type="checkbox" name="verified" value="1" class="mt-1" @checked(old('verified'))>
                            <span>Saya telah memeriksa kelengkapan informasi laporan ini.</span>
                        </label>
                        @error('verified')<p class="text-xs text-rose-600">{{ $message }}</p>@enderror
                        <button type="submit" class="min-h-[44px] px-4 py-2 bg-blue-600 hover:bg-blue-700 disabled:opacity-60 text-white text-sm font-semibold rounded-xl">Tugaskan Inspeksi</button>
                    </form>

                    @if($report->status === 'PENDING_ADMIN_REVIEW')
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-4 border-t border-slate-100">
                            <form method="POST" action="{{ route('report-queue.request-info', $report) }}" class="space-y-2">
                                @csrf
                                <label class="text-xs font-semibold text-slate-600">Minta informasi tambahan</label>
                                <textarea name="note" rows="2" required minlength="5" maxlength="1000" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm" placeholder="Apa yang perlu dilengkapi Operator?"></textarea>
                                <button class="px-4 py-2 bg-orange-50 hover:bg-orange-100 text-orange-700 text-sm font-semibold rounded-xl">Minta Info</button>
                            </form>
                            <form method="POST" action="{{ route('report-queue.reject', $report) }}" class="space-y-2" onsubmit="return confirm('Tolak laporan ini?');">
                                @csrf
                                <label class="text-xs font-semibold text-slate-600">Tolak laporan</label>
                                <textarea name="note" rows="2" required minlength="5" maxlength="1000" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm" placeholder="Alasan penolakan"></textarea>
                                <button class="px-4 py-2 bg-rose-50 hover:bg-rose-100 text-rose-700 text-sm font-semibold rounded-xl">Tolak</button>
                            </form>
                        </div>
                    @endif
                </div>
            @endif

            @if($canReview && $report->status === 'REJECTED' && $report->inspection && $report->inspection->status === 'VALIDATED')
                <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-sm space-y-3">
                    <h3 class="font-bold text-slate-800">Ajukan Ulang setelah Penolakan</h3>
                    <p class="text-xs text-slate-500">Laporan dikembalikan ke teknisi untuk merevisi estimasi. Riwayat keputusan sebelumnya tetap tersimpan, dan validasi + persetujuan harus diulang.</p>
                    <form method="POST" action="{{ route('report-queue.reopen', $report) }}" class="space-y-2">
                        @csrf
                        <textarea name="note" rows="2" required minlength="5" maxlength="1000" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm" placeholder="Apa yang perlu direvisi?"></textarea>
                        <button class="px-4 py-2 bg-violet-600 hover:bg-violet-700 text-white text-sm font-semibold rounded-xl">Kembalikan ke Teknisi</button>
                    </form>
                </div>
            @endif

            @if(in_array($report->status, ['PENDING_COST_VALIDATION'], true))
                <a href="{{ route('cost-validation.show', $report) }}" class="block bg-violet-50 border border-violet-200 rounded-2xl p-5 text-sm font-semibold text-violet-700 hover:bg-violet-100">Hasil inspeksi menunggu validasi biaya &rarr;</a>
            @endif
        </div>

        <div class="space-y-6">
            <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-sm">
                <h3 class="font-bold text-slate-800 border-b border-slate-100 pb-3 mb-4">Riwayat Status & Penugasan</h3>
                @include('partials.report-timeline', ['histories' => $report->statusHistories, 'noteVisible' => null])
            </div>
            @if($report->workOrder)
                <a href="{{ route('work-orders.show', $report->workOrder) }}" class="block bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm text-sm font-semibold text-blue-600 hover:underline">{{ $report->workOrder->wo_number }} ({{ str_replace('_', ' ', $report->workOrder->status) }})</a>
            @endif
        </div>
    </div>
</div>
@endsection
