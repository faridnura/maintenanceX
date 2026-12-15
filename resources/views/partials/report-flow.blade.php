{{-- Indikator progres alur. @include('partials.report-flow', ['status' => $report->status]) --}}
@php
    $steps = [
        'Dilaporkan'      => ['PENDING_ADMIN_REVIEW', 'INFO_REQUIRED'],
        'Inspeksi'        => ['PENDING_TECHNICIAN_INSPECTION', 'INSPECTION_IN_PROGRESS'],
        'Validasi Biaya'  => ['PENDING_COST_VALIDATION', 'COST_REVISION_REQUIRED'],
        'Approval'        => ['PENDING_SUPERVISOR', 'PENDING_MANAGER', 'APPROVED'],
        'Perbaikan'       => ['IN_PROGRESS'],
        'Selesai'         => ['COMPLETED'],
    ];
    $current = null;
    foreach (array_keys($steps) as $i => $label) {
        if (in_array($status, $steps[$label], true)) { $current = $i; }
    }
@endphp
@if($status === 'REJECTED')
    <p class="text-xs font-semibold text-rose-600">Laporan ditolak</p>
@else
    <ol class="flex flex-wrap items-center gap-x-2 gap-y-1 text-[11px] font-semibold">
        @foreach(array_keys($steps) as $i => $label)
            <li class="flex items-center gap-2">
                <span class="px-2 py-1 rounded-full {{ $current !== null && $i < $current ? 'bg-emerald-100 text-emerald-700' : ($current === $i ? 'bg-blue-600 text-white' : 'bg-slate-100 text-slate-400') }}">{{ $label }}</span>
                @if(! $loop->last)<span class="text-slate-300">&rsaquo;</span>@endif
            </li>
        @endforeach
    </ol>
@endif
