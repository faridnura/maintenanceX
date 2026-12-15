@extends('layouts.app')

@section('title', 'Dashboard Operator')
@section('page_title', 'Dashboard Operator')

@section('content')
<div class="space-y-6">
    <div class="bg-teal-700 text-white rounded-2xl p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <span class="inline-block text-[10px] font-bold uppercase tracking-widest bg-white/15 px-2.5 py-1 rounded-full">Operator</span>
            <h2 class="text-xl sm:text-2xl font-bold mt-2">Laporan Kerusakan Peralatan</h2>
            <p class="text-sm text-white/80 mt-1">Laporkan peralatan yang bermasalah dan pantau penanganannya.</p>
        </div>
        @can('createReport', \App\Models\MaintenanceRequest::class)
            <a href="{{ route('reports.create') }}" class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 bg-white text-slate-800 hover:bg-slate-100 text-sm font-semibold rounded-xl transition">
                + Buat Laporan
            </a>
        @endcan
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
        @foreach([
            ['Total Laporan', $total, 'text-slate-900'],
            ['Perlu Info Anda', $needInfo, 'text-orange-600'],
            ['Sedang Diproses', $inProcess, 'text-blue-600'],
            ['Selesai', $completed, 'text-emerald-600'],
            ['Ditolak', $rejected, 'text-rose-600'],
        ] as [$label, $value, $color])
            <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-sm">
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">{{ $label }}</span>
                <div class="text-3xl font-extrabold mt-2 {{ $color }}">{{ $value }}</div>
            </div>
        @endforeach
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-bold text-slate-800">Laporan Terbaru</h3>
            <a href="{{ route('reports.index') }}" class="text-xs font-semibold text-blue-600 hover:underline">Lihat semua</a>
        </div>
        <ul class="divide-y divide-slate-100">
            @forelse($latest as $r)
                <li>
                    <a href="{{ route('reports.show', $r) }}" class="flex flex-wrap items-center justify-between gap-2 px-5 py-3 hover:bg-slate-50">
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-slate-800">{{ $r->report_number }} &middot; {{ $r->equipment->name ?? '-' }}</p>
                            <p class="text-xs text-slate-400">{{ $r->created_at->format('d/m/Y H:i') }}</p>
                        </div>
                        @include('partials.mr-badge', ['status' => $r->status])
                    </a>
                </li>
            @empty
                <li class="px-5 py-8 text-center text-sm text-slate-400">Belum ada laporan. Klik “Buat Laporan” untuk melaporkan kerusakan.</li>
            @endforelse
        </ul>
    </div>
</div>
@endsection
