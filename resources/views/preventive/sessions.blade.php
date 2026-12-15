@extends('layouts.app')

@section('title', 'Atur Sesi Preventive - Maintenance X')

@section('page_title', 'Atur Sesi Preventive')

@section('content')
@php
    $box   = 'bg-white rounded-2xl border border-slate-200/80 shadow-sm';
    $in    = 'w-full px-3 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600';
    $th    = 'px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500';
    $techs = collect(old('technicians', $input['technicians']))->map(fn ($v) => (int) $v)->all();
@endphp

<div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Atur Sesi Preventive</h1>
            <p class="text-sm text-slate-500 mt-1">Bagi mesin yang jatuh tempo pada tanggal yang sama ke beberapa sesi sesuai teknisi yang tersedia.</p>
        </div>
        <a href="{{ route('maintenance.preventive.index') }}" class="inline-flex items-center justify-center px-4 py-2.5 bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 text-sm font-semibold rounded-xl">Kembali ke Jadwal</a>
    </div>

    @foreach (['success' => 'emerald', 'warning' => 'amber', 'error' => 'rose'] as $key => $color)
        @if (session($key))
            <div class="bg-{{ $color }}-50 border border-{{ $color }}-200 text-{{ $color }}-700 rounded-xl px-4 py-3 text-sm">{{ session($key) }}</div>
        @endif
    @endforeach

    @if ($errors->any())
        <div class="bg-rose-50 border border-rose-200 text-rose-700 rounded-xl px-4 py-3 text-sm">
            <ul class="list-disc pl-5 space-y-0.5">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    {{-- PENGATURAN --}}
    <form method="POST" action="{{ route('maintenance.preventive.sessions.store') }}" class="{{ $box }} p-5 space-y-5">
        @csrf

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div>
                <label class="block text-xs text-slate-500 mb-1">Tanggal jadwal</label>
                <input type="date" name="date" value="{{ old('date', $input['date']) }}" required class="{{ $in }}">
            </div>
            <div>
                <label class="block text-xs text-slate-500 mb-1">Kapasitas per teknisi per sesi (mesin)</label>
                <input type="number" name="capacity" min="1" max="20" value="{{ old('capacity', $input['capacity']) }}" required class="{{ $in }}">
            </div>
            <div>
                <label class="block text-xs text-slate-500 mb-1">Sesi pertama mulai</label>
                <input type="time" name="start_time" value="{{ old('start_time', $input['start_time']) }}" required class="{{ $in }}">
            </div>
            <div>
                <label class="block text-xs text-slate-500 mb-1">Lama tiap sesi (menit)</label>
                <input type="number" name="session_minutes" min="15" max="600" value="{{ old('session_minutes', $input['session_minutes']) }}" required class="{{ $in }}">
            </div>
        </div>

        <div>
            <div class="text-xs text-slate-500 mb-2">Teknisi yang tersedia pada tanggal ini</div>
            <div class="flex flex-wrap gap-2">
                @forelse ($technicians as $tech)
                    <label class="inline-flex items-center gap-2 px-3 py-2 rounded-xl border border-slate-200 text-sm cursor-pointer hover:bg-slate-50">
                        <input type="checkbox" name="technicians[]" value="{{ $tech->id }}" @checked(in_array($tech->id, $techs, true))>
                        {{ $tech->username }}
                    </label>
                @empty
                    <span class="text-sm text-slate-400">Belum ada pengguna dengan peran Engineer / Teknisi.</span>
                @endforelse
            </div>
        </div>

        <label class="inline-flex items-center gap-2 text-sm text-slate-600">
            <input type="checkbox" name="include_overdue" value="1" @checked(old('include_overdue', $input['include_overdue']))>
            Sertakan jadwal yang sudah terlambat (jatuh tempo sebelum tanggal ini)
        </label>

        <div class="flex flex-wrap items-center gap-3">
            <button type="submit" name="action" value="preview" class="px-4 py-2.5 bg-slate-800 hover:bg-slate-900 text-white text-sm font-semibold rounded-xl">Hitung Usulan</button>
            @if ($plan && $plan->isNotEmpty())
                <button type="submit" name="action" value="save" class="px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-xl"
                        onclick="return confirm('Simpan pembagian sesi ini? Teknisi akan menerima notifikasi.')">Simpan Jadwal Sesi</button>
            @endif
            <span class="text-sm text-slate-500">{{ $candidateCount }} jadwal dapat dibagi pada pengaturan ini.</span>
        </div>
    </form>

    {{-- USULAN --}}
    @if ($plan)
        <div class="{{ $box }} overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100">
                <h2 class="font-bold text-slate-800">Usulan Pembagian</h2>
                @if ($plan->isEmpty())
                    <p class="text-sm text-slate-400 mt-1">Tidak ada jadwal yang jatuh tempo pada tanggal ini.</p>
                @else
                    <p class="text-xs text-slate-400 mt-1">{{ $plan->count() }} mesin dibagi ke {{ $plan->max('session') }} sesi. "Simpan Jadwal Sesi" memakai pengaturan di atas.</p>
                @endif
            </div>

            @foreach ($plan->groupBy('session') as $session => $rows)
                <div class="px-5 py-3 bg-slate-50 text-sm font-semibold text-slate-700 border-y border-slate-100">
                    Sesi {{ $session }} · {{ $rows->first()['time'] }}–{{ $rows->first()['end'] }}
                </div>
                <table class="w-full text-sm">
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($rows as $r)
                            <tr>
                                <td class="px-5 py-3 w-40 font-medium text-slate-700">{{ $r['tech']->username }}</td>
                                <td class="px-4 py-3">{{ $r['pm']->equipment?->name ?? '-' }} <span class="text-xs text-slate-400 font-mono">{{ $r['pm']->equipment?->equipment_code }}</span></td>
                                <td class="px-4 py-3 text-slate-500">{{ $r['pm']->title }}</td>
                                <td class="px-4 py-3 text-xs text-slate-400 whitespace-nowrap">{{ $r['pm']->next_maintenance_date->format('d M Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endforeach

            @if ($plan->isNotEmpty() && $plan->max('session') > 6)
                <p class="px-5 py-3 text-xs text-amber-600">Sesi cukup banyak. Tambah teknisi atau naikkan kapasitas bila perlu.</p>
            @endif
        </div>
    @endif

    {{-- TERSIMPAN --}}
    <div class="{{ $box }} overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100"><h2 class="font-bold text-slate-800">Sesi Tersimpan pada Tanggal Ini</h2></div>
        <table class="w-full text-sm">
            <thead class="bg-slate-50"><tr><th class="{{ $th }}">Sesi</th><th class="{{ $th }}">Teknisi</th><th class="{{ $th }}">Peralatan</th><th class="{{ $th }}">Pekerjaan</th></tr></thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($saved as $pm)
                    <tr>
                        <td class="px-4 py-3 whitespace-nowrap">{{ $pm->session_label }}</td>
                        <td class="px-4 py-3">{{ $pm->sessionTechnician?->username ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $pm->equipment?->name ?? '-' }}</td>
                        <td class="px-4 py-3 text-slate-500">{{ $pm->title }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-4 py-8 text-center text-slate-400">Belum ada pembagian sesi tersimpan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection
