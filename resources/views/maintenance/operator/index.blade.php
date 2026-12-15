@extends('layouts.app')
@section('title', 'Laporan Kerusakan Saya - Maintenance X')
@section('page_title', 'Laporan Kerusakan Saya')

@section('content')
<div class="space-y-6">
    @if(session('success')) <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800">{{ session('success') }}</div> @endif
    @if(session('error')) <div class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800">{{ session('error') }}</div> @endif
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <div><h2 class="text-xl font-bold text-slate-900">Laporan Kerusakan Peralatan</h2><p class="mt-1 text-sm text-slate-500">Buat laporan baru dan pantau proses pemeriksaan hingga perbaikan.</p></div>
        <a href="{{ route('operator.reports.create') }}" class="inline-flex min-h-11 items-center justify-center rounded-xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">+ Buat Laporan</a>
    </div>
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[760px] text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500"><tr><th class="px-5 py-3">Nomor</th><th class="px-5 py-3">Peralatan</th><th class="px-5 py-3">Tanggal Laporan</th><th class="px-5 py-3">Prioritas</th><th class="px-5 py-3">Status</th><th class="px-5 py-3">Aksi</th></tr></thead>
                <tbody class="divide-y divide-slate-100">
                @forelse($reports as $report)
                    <tr>
                        <td class="px-5 py-4 font-semibold text-slate-800">MR-{{ str_pad($report->id, 5, '0', STR_PAD_LEFT) }}</td>
                        <td class="px-5 py-4"><div class="font-medium text-slate-800">{{ $report->equipment->name ?? '-' }}</div><div class="text-xs text-slate-400">{{ $report->equipment->equipment_code ?? '' }}</div></td>
                        <td class="px-5 py-4 text-slate-600">{{ $report->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-5 py-4">{{ \App\Support\Label::text($report->priority) }}</td>
                        <td class="px-5 py-4"><span class="inline-flex rounded-full border border-slate-200 bg-slate-50 px-2.5 py-1 text-xs font-semibold text-slate-700">{{ \App\Support\Label::text($report->status) }}</span></td>
                        <td class="px-5 py-4"><a class="font-semibold text-blue-600 hover:underline" href="{{ route('operator.reports.show',$report) }}">Detail</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-5 py-12 text-center text-slate-500">Belum ada laporan kerusakan. Gunakan tombol “Buat Laporan” untuk memulai.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if($reports->hasPages()) <div class="border-t border-slate-100 p-4">{{ $reports->links() }}</div> @endif
    </div>
</div>
@endsection
