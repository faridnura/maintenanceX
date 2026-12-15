{{--
    Badge status Maintenance Request / Laporan Kerusakan (status lama + baru).
    @include('partials.mr-badge', ['status' => $mr->status])
--}}
@php
    $mrStyles = [
        'PENDING_ADMIN_REVIEW'          => 'bg-sky-50 text-sky-700 border-sky-200',
        'INFO_REQUIRED'                 => 'bg-orange-50 text-orange-700 border-orange-200',
        'PENDING_TECHNICIAN_INSPECTION' => 'bg-cyan-50 text-cyan-700 border-cyan-200',
        'INSPECTION_IN_PROGRESS'        => 'bg-indigo-50 text-indigo-700 border-indigo-200',
        'PENDING_COST_VALIDATION'       => 'bg-violet-50 text-violet-700 border-violet-200',
        'COST_REVISION_REQUIRED'        => 'bg-orange-50 text-orange-700 border-orange-200',
        'PENDING_SUPERVISOR'            => 'bg-amber-50 text-amber-700 border-amber-200',
        'PENDING_MANAGER'               => 'bg-purple-50 text-purple-700 border-purple-200',
        'APPROVED'                      => 'bg-blue-50 text-blue-700 border-blue-200',
        'REJECTED'                      => 'bg-rose-50 text-rose-700 border-rose-200',
        'IN_PROGRESS'                   => 'bg-indigo-50 text-indigo-700 border-indigo-200',
        'COMPLETED'                     => 'bg-emerald-50 text-emerald-700 border-emerald-200',
    ];
@endphp
<span class="inline-block whitespace-nowrap px-2.5 py-1 text-[11px] font-semibold rounded-full border {{ $mrStyles[$status] ?? 'bg-slate-50 text-slate-600 border-slate-200' }}">
    {{ \App\Services\MaintenanceWorkflow::label($status) }}
</span>
