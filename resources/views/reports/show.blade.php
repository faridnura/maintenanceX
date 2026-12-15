@extends('layouts.app')

@section('title', $report->report_number)
@section('page_title', 'Detail Laporan')

@section('content')
<div class="space-y-6">
    <a href="{{ route('reports.index') }}" class="text-xs font-semibold text-slate-500 hover:text-slate-800">&larr; Kembali ke laporan saya</a>

    <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-sm space-y-3">
        <div class="flex flex-wrap items-center gap-3">
            <h2 class="text-xl font-bold text-slate-900 font-mono">{{ $report->report_number }}</h2>
            @include('partials.mr-badge', ['status' => $report->status])
            @include('partials.wo-badge', ['priority' => $report->priority])
        </div>
        @include('partials.report-flow', ['status' => $report->status])
    </div>

    @if($report->status === 'INFO_REQUIRED')
        <div class="bg-orange-50 border border-orange-200 rounded-2xl p-5 sm:p-6 space-y-4">
            <div>
                <h3 class="font-bold text-orange-800">Admin meminta informasi tambahan</h3>
                <p class="text-sm text-orange-700 mt-1 whitespace-pre-line">{{ $report->info_request_note }}</p>
            </div>
            @can('respondInfo', $report)
                <form method="POST" action="{{ route('reports.respond', $report) }}" enctype="multipart/form-data" class="space-y-3"
                      onsubmit="var b=this.querySelector('[type=submit]'); b.disabled=true;">
                    @csrf
                    <textarea name="additional_info" rows="4" required minlength="5" maxlength="3000"
                              class="w-full px-3.5 py-2.5 rounded-xl border border-orange-300 text-sm bg-white"
                              placeholder="Lengkapi informasi yang diminta...">{{ old('additional_info') }}</textarea>
                    @error('additional_info')<p class="text-xs text-rose-600">{{ $message }}</p>@enderror
                    <input type="file" name="photos[]" multiple accept="image/jpeg,image/png,image/webp" class="block text-sm">
                    @error('photos.*')<p class="text-xs text-rose-600">{{ $message }}</p>@enderror
                    <button type="submit" class="min-h-[44px] px-4 py-2 bg-orange-600 hover:bg-orange-700 text-white text-sm font-semibold rounded-xl">Kirim Informasi</button>
                </form>
            @endcan
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-sm space-y-4">
                <h3 class="font-bold text-slate-800 border-b border-slate-100 pb-3">Informasi Laporan</h3>
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div><dt class="text-xs text-slate-400">Peralatan</dt><dd class="font-semibold text-slate-800">{{ $report->equipment->name ?? '-' }} <span class="font-mono text-xs text-slate-400">{{ $report->equipment->equipment_code ?? '' }}</span></dd></div>
                    <div><dt class="text-xs text-slate-400">Waktu kejadian</dt><dd class="text-slate-700">{{ optional($report->incident_at)->format('d/m/Y H:i') ?? '-' }}</dd></div>
                    <div><dt class="text-xs text-slate-400">Kondisi alat</dt><dd class="text-slate-700">{{ $report->equipment_condition === 'STOPPED' ? 'Berhenti' : 'Masih beroperasi' }}</dd></div>
                    <div><dt class="text-xs text-slate-400">Dikirim</dt><dd class="text-slate-700">{{ $report->created_at->format('d/m/Y H:i') }}</dd></div>
                </dl>
                <div>
                    <span class="text-xs text-slate-400">Deskripsi</span>
                    <p class="text-sm text-slate-600 mt-1 bg-slate-50 p-4 rounded-xl border border-slate-100 whitespace-pre-line">{{ $report->description }}</p>
                </div>
                <div>
                    <span class="text-xs text-slate-400 block mb-2">Foto</span>
                    @include('partials.report-attachments', ['items' => $report->attachments->where('type', 'REPORT')])
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-sm">
                <h3 class="font-bold text-slate-800 border-b border-slate-100 pb-3 mb-4">Riwayat Status</h3>
                @include('partials.report-timeline', ['histories' => $report->statusHistories, 'noteVisible' => $noteVisible])
            </div>

            @if($report->workOrder)
                <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm text-sm">
                    <span class="text-xs text-slate-400 block">Work Order</span>
                    <span class="font-semibold text-slate-800">{{ $report->workOrder->wo_number }}</span>
                    <span class="text-xs text-slate-400"> &middot; {{ str_replace('_', ' ', $report->workOrder->status) }}</span>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
