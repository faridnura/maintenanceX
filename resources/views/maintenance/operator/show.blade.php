@extends('layouts.app')
@section('title', 'Detail Laporan MR-'.$maintenanceRequest->id)
@section('page_title', 'Detail Laporan Kerusakan')

@section('content')
@php($mr = $maintenanceRequest)
<div class="mx-auto max-w-4xl space-y-5">
    <a href="{{ route('operator.reports.index') }}" class="text-sm font-semibold text-slate-500 hover:text-slate-800">← Kembali ke laporan saya</a>
    <div class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-7 shadow-sm">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between"><div><p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Nomor laporan</p><h2 class="mt-1 text-2xl font-bold text-slate-900">MR-{{ str_pad($mr->id,5,'0',STR_PAD_LEFT) }}</h2><p class="mt-1 text-sm text-slate-500">Dikirim {{ $mr->created_at->format('d/m/Y H:i') }}</p></div><span class="inline-flex w-fit rounded-full border border-blue-200 bg-blue-50 px-3 py-1.5 text-xs font-bold text-blue-700">{{ \App\Support\Label::text($mr->status) }}</span></div>
        <div class="mt-6 grid grid-cols-1 gap-5 sm:grid-cols-2">
            <div><p class="text-xs font-semibold uppercase text-slate-400">Peralatan</p><p class="mt-1 font-semibold text-slate-800">{{ $mr->equipment->name ?? '-' }}</p><p class="text-sm text-slate-500">{{ $mr->equipment->equipment_code ?? '' }}</p></div>
            <div><p class="text-xs font-semibold uppercase text-slate-400">Waktu kejadian</p><p class="mt-1 text-sm text-slate-700">{{ optional($mr->incident_at)->format('d/m/Y H:i') ?? '-' }}</p></div>
            <div><p class="text-xs font-semibold uppercase text-slate-400">Kondisi saat dilaporkan</p><p class="mt-1 text-sm text-slate-700">{{ ['RUNNING'=>'Masih beroperasi','DEGRADED'=>'Beroperasi tidak normal','STOPPED'=>'Berhenti / tidak beroperasi'][$mr->equipment_condition] ?? '-' }}</p></div>
            <div><p class="text-xs font-semibold uppercase text-slate-400">Prioritas</p><p class="mt-1 text-sm font-semibold text-slate-700">{{ \App\Support\Label::text($mr->priority) }}</p></div>
        </div>
        <div class="mt-5"><p class="text-xs font-semibold uppercase text-slate-400">Deskripsi kerusakan</p><p class="mt-2 whitespace-pre-line rounded-xl bg-slate-50 p-4 text-sm leading-6 text-slate-700">{{ $mr->description }}</p></div>
    </div>
    <div class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-7 shadow-sm">
        <h3 class="font-bold text-slate-900">Progres Penanganan</h3>
        <ol class="mt-4 space-y-4">
            @foreach([
                ['SUBMITTED','Laporan diterima sistem'],
                ['PENDING_TECHNICIAN_INSPECTION','Penugasan dan inspeksi teknisi'],
                ['PENDING_COST_VALIDATION','Validasi estimasi biaya oleh Admin'],
                ['PENDING_SUPERVISOR','Approval Supervisor'],
                ['PENDING_MANAGER','Approval Manager'],
                ['APPROVED','Disetujui dan siap dibuatkan Work Order'],
                ['IN_PROGRESS','Perbaikan sedang berlangsung'],
                ['COMPLETED','Perbaikan selesai'],
            ] as [$status,$label])
                <li class="flex gap-3"><span class="mt-1 h-3 w-3 shrink-0 rounded-full {{ $mr->status===$status ? 'bg-blue-600 ring-4 ring-blue-100' : (in_array($mr->status,['APPROVED','IN_PROGRESS','COMPLETED']) && in_array($status,['SUBMITTED','PENDING_TECHNICIAN_INSPECTION','PENDING_COST_VALIDATION','PENDING_SUPERVISOR','PENDING_MANAGER']) ? 'bg-emerald-500' : 'bg-slate-200') }}"></span><div><p class="text-sm font-semibold {{ $mr->status===$status ? 'text-blue-700' : 'text-slate-700' }}">{{ $label }}</p>@if($mr->status===$status)<p class="text-xs text-slate-500">Status saat ini</p>@endif</div></li>
            @endforeach
        </ol>
        @if($mr->status==='COST_REVISION_REQUIRED' && $mr->cost_revision_note)<div class="mt-5 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800"><strong>Catatan revisi teknisi:</strong> {{ $mr->cost_revision_note }}</div>@endif
        @if($mr->status==='REJECTED')<p class="mt-4 rounded-xl bg-rose-50 p-4 text-sm text-rose-700">Laporan ditolak. Silakan hubungi Admin jika memerlukan penjelasan lebih lanjut.</p>@endif
        @if($mr->workOrder)<div class="mt-5 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800">Work Order: <strong>{{ $mr->workOrder->wo_number }}</strong> — {{ str_replace('_',' ',$mr->workOrder->status) }}</div>@endif
    </div>
</div>
@endsection
