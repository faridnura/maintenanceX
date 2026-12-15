@extends('layouts.app')

@section('title', 'Validasi Biaya')
@section('page_title', 'Antrean Validasi Biaya')

@section('content')
<div class="space-y-6">
    <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-sm">
        <h2 class="text-xl font-bold text-slate-900">Menunggu Validasi Biaya</h2>
        <p class="text-xs text-slate-500 mt-0.5">Hasil inspeksi teknisi yang perlu diperiksa Admin sebelum diteruskan ke persetujuan.</p>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 text-xs text-slate-400 uppercase font-semibold border-b border-slate-100">
                    <tr><th class="py-3.5 px-5">No. Laporan</th><th class="py-3.5 px-5">Peralatan</th><th class="py-3.5 px-5">Teknisi</th><th class="py-3.5 px-5 text-right">Total Estimasi</th><th class="py-3.5 px-5">Revisi</th><th class="py-3.5 px-5"></th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($reports as $r)
                        <tr class="hover:bg-slate-50/80">
                            <td class="py-3.5 px-5 font-mono text-xs font-semibold text-slate-800">{{ $r->report_number }}</td>
                            <td class="py-3.5 px-5">{{ $r->equipment->name ?? '-' }}</td>
                            <td class="py-3.5 px-5">{{ $r->assignedTechnician->username ?? '-' }}</td>
                            <td class="py-3.5 px-5 text-right font-semibold text-slate-800">{{ \App\Support\Money::format($r->inspection->total_estimate ?? 0) }}</td>
                            <td class="py-3.5 px-5">{{ $r->inspection->revision_no ?? 0 }}</td>
                            <td class="py-3.5 px-5 text-right"><a href="{{ route('cost-validation.show', $r) }}" class="text-blue-600 font-semibold hover:underline text-xs">Periksa</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-10 text-center text-sm text-slate-400">Tidak ada estimasi yang menunggu validasi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4">{{ $reports->links() }}</div>
    </div>
</div>
@endsection
