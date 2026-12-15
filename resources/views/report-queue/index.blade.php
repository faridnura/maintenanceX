@extends('layouts.app')

@section('title', 'Antrean Laporan Kerusakan')
@section('page_title', 'Antrean Laporan Kerusakan')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-sm">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Laporan Masuk dari Operator</h2>
            <p class="text-xs text-slate-500 mt-0.5">Alur: Operator → <b>Admin</b> → Teknisi → Admin (validasi biaya) → Supervisor/Manager → Work Order.</p>
        </div>
        <div class="flex gap-2">
            <span class="px-3 py-2 rounded-xl bg-sky-50 text-sky-700 text-xs font-semibold">{{ $pendingReview }} menunggu tinjauan</span>
            <a href="{{ route('cost-validation.index') }}" class="px-3 py-2 rounded-xl bg-violet-50 hover:bg-violet-100 text-violet-700 text-xs font-semibold">Validasi Biaya</a>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <form method="GET" class="p-4 sm:p-5 border-b border-slate-100 bg-slate-50/50 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="No. laporan / alat..." class="lg:col-span-2 px-3.5 py-2 rounded-xl border border-slate-300 text-sm">
            <select name="status" class="px-3.5 py-2 rounded-xl border border-slate-300 text-sm">
                <option value="">Semua status</option>
                @foreach($statuses as $key => $label)
                    <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <select name="priority" class="px-3.5 py-2 rounded-xl border border-slate-300 text-sm">
                <option value="">Semua prioritas</option>
                @foreach(['LOW', 'MEDIUM', 'HIGH', 'CRITICAL'] as $p)
                    <option value="{{ $p }}" @selected(request('priority') === $p)>{{ $p }}</option>
                @endforeach
            </select>
            <input type="date" name="date_from" value="{{ request('date_from') }}" class="px-3.5 py-2 rounded-xl border border-slate-300 text-sm" aria-label="Dari tanggal">
            <input type="date" name="date_to" value="{{ request('date_to') }}" class="px-3.5 py-2 rounded-xl border border-slate-300 text-sm" aria-label="Sampai tanggal">
            <button class="sm:col-span-2 lg:col-span-6 lg:justify-self-end px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white text-sm font-semibold rounded-xl">Terapkan filter</button>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 text-xs text-slate-400 uppercase font-semibold border-b border-slate-100">
                    <tr>
                        <th class="py-3.5 px-5">No. Laporan</th><th class="py-3.5 px-5">Peralatan</th><th class="py-3.5 px-5">Pelapor</th>
                        <th class="py-3.5 px-5">Prioritas</th><th class="py-3.5 px-5">Status</th><th class="py-3.5 px-5">Teknisi</th><th class="py-3.5 px-5">Dikirim</th><th class="py-3.5 px-5"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($reports as $r)
                        <tr class="hover:bg-slate-50/80">
                            <td class="py-3.5 px-5 font-mono text-xs font-semibold text-slate-800">{{ $r->report_number }}</td>
                            <td class="py-3.5 px-5">{{ $r->equipment->name ?? '-' }}</td>
                            <td class="py-3.5 px-5">{{ $r->reporter->username ?? '-' }}</td>
                            <td class="py-3.5 px-5">@include('partials.wo-badge', ['priority' => $r->priority])</td>
                            <td class="py-3.5 px-5">@include('partials.mr-badge', ['status' => $r->status])</td>
                            <td class="py-3.5 px-5">{{ $r->assignedTechnician->username ?? '-' }}</td>
                            <td class="py-3.5 px-5 text-xs text-slate-400">{{ $r->created_at->format('d/m/Y H:i') }}</td>
                            <td class="py-3.5 px-5 text-right"><a href="{{ route('report-queue.show', $r) }}" class="text-blue-600 font-semibold hover:underline text-xs">Buka</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="py-10 text-center text-sm text-slate-400">Tidak ada laporan yang cocok.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4">{{ $reports->links() }}</div>
    </div>
</div>
@endsection
