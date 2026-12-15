@extends('layouts.app')

@section('title', 'Dashboard Direktur - Maintenance X')

@section('page_title', 'Dashboard Direktur')

@section('content')
@php
    $rp    = fn ($v) => 'Rp ' . number_format((float) $v, 0, ',', '.');
    $short = fn ($v) => $v >= 1e9 ? round($v / 1e9, 1) . ' M' : ($v >= 1e6 ? round($v / 1e6, 1) . ' jt' : ($v >= 1e3 ? round($v / 1e3) . ' rb' : (string) round($v)));
    $hours = fn ($s) => number_format($s / 3600, 1, ',', '.');
    $box   = 'bg-white rounded-2xl border border-slate-200/80 shadow-sm';
    $in    = 'w-full px-3 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600';

    $kpis = [
        ['Total Mesin & Peralatan', number_format($totalEquipment), 'text-slate-800'],
        ['Kondisi Normal', number_format($normal), 'text-emerald-600'],
        ['Sedang Rusak / Perawatan', number_format($broken), 'text-rose-600'],
        ['Laporan Kerusakan', number_format($reportCount), 'text-slate-800'],
        ['Kejadian Downtime', number_format($downtimeCount), 'text-slate-800'],
        ['Total Downtime', $hours($downtimeSeconds) . ' jam', 'text-amber-600'],
        ['Total Biaya Perbaikan', $rp($cost['total']), 'text-slate-800'],
        ['Preventive Terlambat', number_format($pmOverdue->count()), $pmOverdue->count() ? 'text-rose-600' : 'text-emerald-600'],
    ];

    $columnCharts = [
        ['Downtime per ' . ($p['period'] === 'monthly' ? 'Minggu' : 'Bulan') . ' (jam)', $downtimeSeries, 'bg-amber-500', fn ($v) => $v > 0 ? number_format($v, 1, ',', '.') : ''],
        ['Biaya Perbaikan per ' . ($p['period'] === 'monthly' ? 'Minggu' : 'Bulan'), $costSeries, 'bg-blue-500', fn ($v) => $v > 0 ? $short($v) : ''],
    ];

    $severityColors = ['bg-sky-500', 'bg-amber-500', 'bg-rose-500', 'bg-slate-400'];
@endphp

<div class="space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-slate-800">Dashboard Direktur</h1>
        <p class="text-sm text-slate-500 mt-1">Kondisi maintenance perusahaan · {{ $p['label'] }}</p>
    </div>

    {{-- FILTER PERIODE --}}
    <form method="GET" action="{{ route('director.dashboard') }}" class="{{ $box }} p-4 grid grid-cols-2 md:grid-cols-5 gap-3 items-end">
        <div>
            <label class="block text-xs text-slate-500 mb-1">Periode</label>
            <select name="period" class="{{ $in }}">
                <option value="yearly" @selected($p['period'] === 'yearly')>Tahunan</option>
                <option value="semester" @selected($p['period'] === 'semester')>Semesteran</option>
                <option value="monthly" @selected($p['period'] === 'monthly')>Bulanan</option>
            </select>
        </div>
        <div>
            <label class="block text-xs text-slate-500 mb-1">Tahun</label>
            <input type="number" name="year" value="{{ $p['year'] }}" min="2020" max="2100" class="{{ $in }}">
        </div>
        <div>
            <label class="block text-xs text-slate-500 mb-1">Semester</label>
            <select name="semester" class="{{ $in }}">
                <option value="1" @selected($p['semester'] === 1)>1 (Jan–Jun)</option>
                <option value="2" @selected($p['semester'] === 2)>2 (Jul–Des)</option>
            </select>
        </div>
        <div>
            <label class="block text-xs text-slate-500 mb-1">Bulan</label>
            <select name="month" class="{{ $in }}">
                @foreach ($monthNames as $n => $name)
                    <option value="{{ $n }}" @selected($p['month'] === $n)>{{ $name }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white text-sm font-semibold rounded-xl">Tampilkan</button>
    </form>

    {{-- KPI --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
        @foreach ($kpis as [$label, $value, $color])
            <div class="{{ $box }} p-4">
                <div class="text-xs text-slate-500">{{ $label }}</div>
                <div class="mt-1 text-xl font-bold {{ $color }} break-words">{{ $value }}</div>
            </div>
        @endforeach
    </div>
    @if ($inactive > 0)
        <p class="text-xs text-slate-400 -mt-3">{{ $inactive }} mesin berstatus nonaktif tidak dihitung sebagai normal maupun rusak.</p>
    @endif

    {{-- GRAFIK PER PERIODE --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        @foreach ($columnCharts as [$title, $series, $color, $fmt])
            @php $max = max($series ?: [0]); @endphp
            <div class="{{ $box }} p-5">
                <h2 class="font-bold text-slate-800 mb-4">{{ $title }}</h2>
                <div class="flex items-end gap-2 h-44">
                    @foreach ($series as $k => $v)
                        <div class="flex-1 min-w-0 h-full flex flex-col items-center justify-end">
                            <span class="text-[10px] text-slate-500 mb-1 whitespace-nowrap">{{ $fmt($v) }}</span>
                            <div class="w-full rounded-t-md {{ $color }}" style="height: {{ $max > 0 ? max($v > 0 ? 3 : 0, round($v / $max * 80)) : 0 }}%"></div>
                        </div>
                    @endforeach
                </div>
                <div class="flex gap-2 mt-2 border-t border-slate-100 pt-2">
                    @foreach ($labels as $label)
                        <span class="flex-1 text-center text-[10px] text-slate-400">{{ $label }}</span>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- KERUSAKAN PER KATEGORI --}}
        <div class="{{ $box }} p-5">
            <h2 class="font-bold text-slate-800">Kerusakan per Kategori</h2>
            <p class="text-xs text-slate-400 mb-4">Berdasarkan tingkat kerusakan pada laporan downtime.</p>
            @php $sevMax = max($bySeverity->max('count'), 1); @endphp
            <div class="space-y-3">
                @foreach ($bySeverity->values() as $i => $row)
                    <div>
                        <div class="flex justify-between text-sm"><span>{{ $row['label'] }}</span><span class="font-semibold">{{ $row['count'] }}</span></div>
                        <div class="h-2.5 bg-slate-100 rounded-full mt-1 overflow-hidden">
                            <div class="h-full rounded-full {{ $severityColors[$i] ?? 'bg-slate-400' }}" style="width: {{ round($row['count'] / $sevMax * 100) }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- REKAP BIAYA --}}
        <div class="{{ $box }} p-5">
            <h2 class="font-bold text-slate-800">Rekap Biaya Perbaikan</h2>
            <p class="text-xs text-slate-400 mb-4">{{ $orderCount }} Work Order selesai.</p>
            @php $costMax = max($cost['labor'], $cost['parts'], $cost['other'], 1); @endphp
            <div class="space-y-3">
                @foreach ([['Jasa teknisi', 'labor', 'bg-indigo-500'], ['Sparepart', 'parts', 'bg-emerald-500'], ['Biaya tambahan', 'other', 'bg-violet-500']] as [$lab, $key, $col])
                    <div>
                        <div class="flex justify-between text-sm"><span>{{ $lab }}</span><span class="font-semibold">{{ $rp($cost[$key]) }}</span></div>
                        <div class="h-2.5 bg-slate-100 rounded-full mt-1 overflow-hidden">
                            <div class="h-full rounded-full {{ $col }}" style="width: {{ round($cost[$key] / $costMax * 100) }}%"></div>
                        </div>
                    </div>
                @endforeach
                <div class="flex justify-between text-sm pt-3 border-t border-slate-100"><span class="font-semibold">Total</span><span class="font-bold">{{ $rp($cost['total']) }}</span></div>
            </div>
        </div>

        {{-- STATUS PREVENTIVE --}}
        <div class="{{ $box }} p-5">
            <h2 class="font-bold text-slate-800">Status Preventive Maintenance</h2>
            <p class="text-xs text-slate-400 mb-4">Jadwal yang masih aktif.</p>
            <div class="grid grid-cols-2 gap-3">
                @foreach ([
                    ['Terlambat', $pmOverdue->count(), 'bg-rose-50 text-rose-700'],
                    ['Segera (≤ 7 hari)', $pmDueSoon, 'bg-amber-50 text-amber-700'],
                    ['Terjadwal', $pmUpcoming, 'bg-emerald-50 text-emerald-700'],
                    ['Sedang dikerjakan', $pmInProgress, 'bg-blue-50 text-blue-700'],
                ] as [$lab, $n, $cls])
                    <div class="rounded-xl p-3 {{ $cls }}">
                        <div class="text-2xl font-bold">{{ $n }}</div>
                        <div class="text-xs">{{ $lab }}</div>
                    </div>
                @endforeach
            </div>
            @if ($pmOverdue->isNotEmpty())
                <div class="mt-4 text-xs text-slate-500 space-y-1">
                    <div class="font-semibold text-slate-600">Paling terlambat:</div>
                    @foreach ($pmOverdue->take(3) as $m)
                        <div>{{ $m->equipment?->name ?? '-' }} · {{ $m->next_maintenance_date->format('d M Y') }}</div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    {{-- MESIN DENGAN KERUSAKAN TERTINGGI --}}
    <div class="{{ $box }} overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100">
            <h2 class="font-bold text-slate-800">Mesin dengan Frekuensi Kerusakan Tertinggi</h2>
            <p class="text-xs text-slate-400 mt-0.5">Berdasarkan jumlah kejadian downtime pada periode ini.</p>
        </div>
        <table class="w-full text-sm">
            <thead class="bg-slate-50"><tr>
                <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Kode</th>
                <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Peralatan</th>
                <th class="px-4 py-3 text-right text-xs font-semibold uppercase text-slate-500">Kejadian</th>
                <th class="px-4 py-3 text-right text-xs font-semibold uppercase text-slate-500">Total Downtime</th>
            </tr></thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($topEquipment as $r)
                    <tr>
                        <td class="px-4 py-3 font-mono text-xs">{{ $r['code'] }}</td>
                        <td class="px-4 py-3 font-medium text-slate-700">{{ $r['name'] }}</td>
                        <td class="px-4 py-3 text-right">{{ $r['count'] }}</td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">{{ $hours($r['seconds']) }} jam</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-4 py-8 text-center text-slate-400">Belum ada downtime pada periode ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection
