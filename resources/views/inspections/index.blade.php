@extends('layouts.app')

@section('title', 'Tugas Inspeksi')
@section('page_title', 'Tugas Inspeksi')

@section('content')
<div class="space-y-6">
    <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-sm">
        <h2 class="text-xl font-bold text-slate-900">Tugas Inspeksi Saya</h2>
        <p class="text-xs text-slate-500 mt-0.5">Laporan kerusakan yang ditugaskan Admin kepada Anda.</p>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <form method="GET" class="p-4 border-b border-slate-100 bg-slate-50/50 flex gap-2">
            <select name="status" class="px-3.5 py-2 rounded-xl border border-slate-300 text-sm">
                <option value="">Semua status inspeksi</option>
                @foreach(['ASSIGNED' => 'Ditugaskan', 'IN_PROGRESS' => 'Berjalan', 'SUBMITTED' => 'Terkirim', 'REVISION_REQUIRED' => 'Perlu revisi', 'VALIDATED' => 'Tervalidasi'] as $k => $v)
                    <option value="{{ $k }}" @selected(request('status') === $k)>{{ $v }}</option>
                @endforeach
            </select>
            <button class="px-4 py-2 bg-slate-800 text-white text-sm font-semibold rounded-xl">Filter</button>
        </form>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 text-xs text-slate-400 uppercase font-semibold border-b border-slate-100">
                    <tr><th class="py-3.5 px-5">No. Laporan</th><th class="py-3.5 px-5">Peralatan</th><th class="py-3.5 px-5">Prioritas</th><th class="py-3.5 px-5">Status Laporan</th><th class="py-3.5 px-5">Inspeksi</th><th class="py-3.5 px-5"></th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($inspections as $in)
                        @php $r = $in->maintenanceRequest; @endphp
                        <tr class="hover:bg-slate-50/80">
                            <td class="py-3.5 px-5 font-mono text-xs font-semibold">{{ $r->report_number }}</td>
                            <td class="py-3.5 px-5">{{ $r->equipment->name ?? '-' }}</td>
                            <td class="py-3.5 px-5">@include('partials.wo-badge', ['priority' => $r->priority])</td>
                            <td class="py-3.5 px-5">@include('partials.mr-badge', ['status' => $r->status])</td>
                            <td class="py-3.5 px-5 text-xs">{{ \App\Support\Label::text($in->status) }}</td>
                            <td class="py-3.5 px-5 text-right"><a href="{{ route('inspections.show', $r) }}" class="text-blue-600 font-semibold hover:underline text-xs">Buka</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-10 text-center text-sm text-slate-400">Belum ada tugas inspeksi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4">{{ $inspections->links() }}</div>
    </div>
</div>
@endsection
