@extends('layouts.app') 

@section('title', 'Maintenance - Maintenance X') 
@section('page_title', 'Maintenance') 

@section('content')
<div class="space-y-6">

    <!-- Header Section & Actions -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Permintaan Perawatan</h2>
            <p class="text-xs text-slate-500 mt-0.5">Kelola permintaan dan alur persetujuan: <span class="font-semibold text-slate-700">Engineer → Supervisor → Manager → Work Order</span>.</p>
        </div>
        @can('create', \App\Models\MaintenanceRequest::class)
        <button 
            type="button" 
            onclick="document.getElementById('requestModal').classList.remove('hidden'); document.getElementById('requestModal').classList.add('flex');"
            class="px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl shadow-md shadow-blue-500/20 transition flex items-center justify-center gap-2 shrink-0"
        >
            <span class="text-lg leading-none">+</span> Permintaan Perawatan
        </button>
        @endcan
    </div>

    <!-- Main Card: Search & Table -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        
        <!-- Search Bar -->
        <div class="p-5 border-b border-slate-100 bg-slate-50/50">
            <form method="GET" class="flex items-center gap-2 max-w-md">
                <div class="relative flex-1">
                    <input 
                        type="text" 
                        name="search" 
                        value="{{ request('search') }}" 
                        placeholder="Cari maintenance..."
                        class="w-full pl-9 pr-4 py-2 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-transparent text-sm bg-white"
                    >
                    <svg class="w-4 h-4 text-slate-400 absolute left-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                <button type="submit" class="px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white text-sm font-semibold rounded-xl transition">
                    Cari
                </button>
            </form>
        </div>

        <!-- Data Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 text-xs text-slate-400 uppercase font-semibold border-b border-slate-100">
                    <tr>
                        <th class="py-3.5 px-5">ID</th>
                        <th class="py-3.5 px-5">Peralatan</th>
                        <th class="py-3.5 px-5">Engineer</th>
                        <th class="py-3.5 px-5 max-w-xs">Deskripsi</th>
                        <th class="py-3.5 px-5">Prioritas</th>
                        <th class="py-3.5 px-5">Status</th>
                        <th class="py-3.5 px-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($requests as $r)
                        @php
                            // Dynamic Styles for Priority
                            $pStyle = [
                                'LOW' => 'bg-slate-100 text-slate-700 border-slate-200',
                                'MEDIUM' => 'bg-blue-50 text-blue-700 border-blue-200',
                                'HIGH' => 'bg-amber-50 text-amber-700 border-amber-200',
                                'CRITICAL' => 'bg-red-50 text-red-700 border-red-200 font-bold',
                            ][strtoupper($r->priority)] ?? 'bg-slate-100 text-slate-700 border-slate-200';

                            // Dynamic Styles for Status
                            $sStyle = [
                                'PENDING_SUPERVISOR' => 'bg-amber-50 text-amber-700 border-amber-200',
                                'PENDING_MANAGER' => 'bg-purple-50 text-purple-700 border-purple-200',
                                'APPROVED' => 'bg-blue-50 text-blue-700 border-blue-200',
                                'IN_PROGRESS' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                                'COMPLETED' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                'REJECTED' => 'bg-rose-50 text-rose-700 border-rose-200',
                            ][strtoupper($r->status)] ?? 'bg-slate-50 text-slate-700 border-slate-200';
                        @endphp

                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-4 px-5 font-bold text-slate-900">#{{ $r->id }}</td>
                            <td class="py-4 px-5">
                                <span class="font-semibold text-slate-800 block">{{ $r->equipment->name ?? '-' }}</span>
                                <span class="text-xs text-slate-400 font-mono">{{ $r->equipment->equipment_code ?? '' }}</span>
                            </td>
                            <td class="py-4 px-5 text-slate-700 font-medium">
                                {{ $r->engineer->username ?? '-' }}
                            </td>
                            <td class="py-4 px-5 text-slate-600 max-w-xs truncate" title="{{ $r->description }}">
                                {{ $r->description }}
                            </td>
                            <td class="py-4 px-5">
                                <span class="inline-block px-2.5 py-0.5 text-[10px] font-bold tracking-wider rounded border {{ $pStyle }}">
                                    {{ \App\Support\Label::text($r->priority) }}
                                </span>
                            </td>
                            <td class="py-4 px-5">
                                <span class="inline-block px-2.5 py-1 text-[11px] font-semibold rounded-full border {{ $sStyle }}">
                                    {{ \App\Support\Label::text($r->status) }}
                                </span>
                            </td>
                            <td class="py-4 px-5 text-right">
                                <div class="flex flex-wrap items-center justify-end gap-1.5">
                                    <a href="{{ route('maintenance.show', $r) }}"
                                       class="inline-flex items-center min-h-[36px] px-3 py-1 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-lg transition">
                                        Detail
                                    </a>

                                    @can('approve', $r)
                                        <form method="POST" action="{{ route('maintenance.approve', $r) }}"
                                              onsubmit="return confirm('Setujui Permintaan Perawatan #{{ $r->id }}?')">
                                            @csrf
                                            <button class="min-h-[36px] px-3 py-1 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold rounded-lg shadow-sm transition">Setujui</button>
                                        </form>
                                    @endcan

                                    @can('reject', $r)
                                        <form method="POST" action="{{ route('maintenance.reject', $r) }}"
                                              onsubmit="var r = prompt('Alasan penolakan (min. 5 karakter):'); if (!r || r.trim().length < 5) { alert('Alasan penolakan wajib diisi (min. 5 karakter).'); return false; } this.note.value = r.trim(); return true;">
                                            @csrf
                                            <input type="hidden" name="note" value="">
                                            <button class="min-h-[36px] px-3 py-1 bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold rounded-lg shadow-sm transition">Tolak</button>
                                        </form>
                                    @endcan

                                    @if($r->status === 'APPROVED')
                                        @if($r->workOrder)
                                            <a href="{{ route('work-orders.show', $r->workOrder) }}"
                                               class="inline-flex items-center min-h-[36px] px-3 py-1 bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs font-semibold rounded-lg transition">
                                                {{ $r->workOrder->wo_number }}
                                            </a>
                                        @else
                                            @can('create', \App\Models\WorkOrder::class)
                                                <a href="{{ route('work-orders.create', ['maintenance_request_id' => $r->id]) }}"
                                                   class="inline-flex items-center min-h-[36px] px-3 py-1 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-lg shadow-sm transition">
                                                    Buat WO
                                                </a>
                                            @endcan
                                        @endif
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-400 text-sm">
                                Belum ada permintaan maintenance.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($requests->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $requests->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Request Maintenance Modal -->
<div id="requestModal" class="fixed inset-0 z-50 bg-slate-900/40 backdrop-blur-sm hidden items-center justify-center p-4">
    <div class="bg-white w-full max-w-lg rounded-2xl shadow-xl border border-slate-200 overflow-hidden relative animate-in fade-in zoom-in-95 duration-150">
        
        <!-- Modal Header -->
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
            <div>
                <h3 class="font-bold text-slate-900 text-lg">Permintaan Perawatan</h3>
                <p class="text-xs text-slate-500">Permintaan baru otomatis masuk status <b class="text-slate-700">MENUNGGU SUPERVISOR</b>.</p>
            </div>
            <button 
                type="button" 
                onclick="document.getElementById('requestModal').classList.remove('flex'); document.getElementById('requestModal').classList.add('hidden');" 
                class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-slate-600 hover:bg-slate-200/60 transition"
            >
                ✕
            </button>
        </div>

        <!-- Modal Body Form -->
        <form method="POST" action="{{ route('maintenance.store') }}" class="p-6 space-y-4">
            @csrf

            <!-- Select Equipment -->
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Peralatan</label>
                <select name="equipment_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
                    <option value="">Pilih peralatan</option>
                    @foreach($equipment as $e)
                        <option value="{{ $e->id }}" @selected(old('equipment_id', $prefillEquipmentId ?? null) == $e->id)>{{ $e->equipment_code }} — {{ $e->name }}{{ $e->full_location ? ' (' . $e->full_location . ')' : '' }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Select Engineer (If Admin/Supervisor/Manager) -->
            @if(strtoupper(auth()->user()->role) !== 'ENGINEER')
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Engineer</label>
                    <select name="engineer_id" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
                        <option value="">Gunakan pengguna yang sedang masuk</option>
                        @foreach($engineers as $e)
                            <option value="{{ $e->id }}">{{ $e->username }}</option>
                        @endforeach
                    </select>
                </div>
            @endif

            <!-- Select Priority -->
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Prioritas</label>
                <select name="priority" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm">
                    <option value="LOW">RENDAH</option>
                    <option value="MEDIUM" selected>MEDIUM</option>
                    <option value="HIGH">HIGH</option>
                    <option value="CRITICAL">CRITICAL</option>
                </select>
            </div>

            <!-- Description -->
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Deskripsi</label>
                <textarea 
                    name="description" 
                    rows="3" 
                    placeholder="Jelaskan masalah peralatan..." 
                    required 
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-600 text-sm"
                ></textarea>
            </div>

            <!-- Submit Button -->
            <div class="pt-2">
                <button type="submit" class="w-full py-2.5 px-4 bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm rounded-xl shadow-md transition">
                    Kirim Permintaan
                </button>
            </div>
        </form>
    </div>
</div>

@if(($openModal ?? false) || $errors->any())
    <script>
        (function () {
            var m = document.getElementById('requestModal');
            if (m) { m.classList.remove('hidden'); m.classList.add('flex'); }
        })();
    </script>
@endif
@endsection