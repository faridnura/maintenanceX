@extends('layouts.app')

@section('title', 'Rekap Biaya & Perbaikan')

@section('page_title', 'Rekap Biaya & Perbaikan')

@section('content')
@php
    $rp  = fn ($v) => 'Rp ' . number_format((float) $v, 0, ',', '.');
    $box = 'bg-white rounded-2xl border border-slate-200/80 shadow-sm';
    $th  = 'px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500';
    $thr = 'px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500';
    $in  = 'w-full px-3 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600';
    $diff = $estimate > 0 ? $total - $estimate : null;
@endphp

<div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Rekap Biaya &amp; Perbaikan</h1>
            <p class="text-sm text-slate-500 mt-1">{{ $p['label'] }} · hanya Work Order berstatus selesai, dihitung dari waktu selesai pengerjaan.</p>
        </div>
        <a href="{{ request()->fullUrlWithQuery(['export' => 'csv']) }}"
           class="inline-flex items-center justify-center px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-xl transition">
            Unduh CSV (untuk pivot Excel)
        </a>
    </div>

    {{-- FILTER --}}
    <form method="GET" action="{{ route('history.recap') }}" class="{{ $box }} p-4 grid grid-cols-2 md:grid-cols-4 lg:grid-cols-8 gap-3 items-end">
        <div>
            <label class="block text-xs text-slate-500 mb-1">Periode</label>
            <select name="period" class="{{ $in }}">
                <option value="monthly" @selected($p['period'] === 'monthly')>Bulanan</option>
                <option value="semester" @selected($p['period'] === 'semester')>Semesteran</option>
                <option value="yearly" @selected($p['period'] === 'yearly')>Tahunan</option>
            </select>
        </div>
        <div>
            <label class="block text-xs text-slate-500 mb-1">Tahun</label>
            <input type="number" name="year" value="{{ $p['year'] }}" min="2020" max="2100" class="{{ $in }}">
        </div>
        <div>
            <label class="block text-xs text-slate-500 mb-1">Bulan</label>
            <select name="month" class="{{ $in }}">
                @foreach ($monthNames as $n => $name)
                    <option value="{{ $n }}" @selected($p['month'] === $n)>{{ $name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs text-slate-500 mb-1">Semester</label>
            <select name="semester" class="{{ $in }}">
                <option value="1" @selected($p['semester'] === 1)>1 (Jan–Jun)</option>
                <option value="2" @selected($p['semester'] === 2)>2 (Jul–Des)</option>
            </select>
        </div>
        <div>
            <label class="block text-xs text-slate-500 mb-1">Jenis</label>
            <select name="maintenance_type" class="{{ $in }}">
                <option value="">Semua</option>
                @foreach ($types as $k => $lab)
                    <option value="{{ $k }}" @selected(request('maintenance_type') === $k)>{{ $lab }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs text-slate-500 mb-1">Tingkat kerusakan</label>
            <select name="damage_level" class="{{ $in }}">
                <option value="">Semua</option>
                @foreach ($levels as $k => $lab)
                    <option value="{{ $k }}" @selected(request('damage_level') === $k)>{{ $lab }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs text-slate-500 mb-1">Peralatan</label>
            <select name="equipment_id" class="{{ $in }}">
                <option value="">Semua</option>
                @foreach ($equipments as $eq)
                    <option value="{{ $eq->id }}" @selected((string) request('equipment_id') === (string) $eq->id)>{{ $eq->equipment_code }} — {{ $eq->name }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white text-sm font-semibold rounded-xl">Tampilkan</button>
    </form>

    {{-- RINGKASAN --}}
    <div class="grid grid-cols-2 lg:grid-cols-6 gap-3">
        @foreach ([
            ['Jumlah perbaikan', $count],
            ['Total biaya aktual', $rp($total)],
            ['Biaya jasa teknisi', $rp($labor)],
            ['Biaya sparepart', $rp($parts)],
            ['Biaya tambahan', $rp($other)],
            ['Selisih vs estimasi', $diff === null ? '-' : (($diff > 0 ? '+' : '') . $rp($diff))],
        ] as [$lab, $val])
            <div class="{{ $box }} p-4">
                <div class="text-xs text-slate-500">{{ $lab }}</div>
                <div class="mt-1 text-lg font-bold text-slate-800 break-words">{{ $val }}</div>
            </div>
        @endforeach
    </div>

    {{-- PER MESIN --}}
    <div class="{{ $box }} overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100"><h2 class="font-bold text-slate-800">Berdasarkan Mesin <span class="font-normal text-slate-400">(urut jumlah perbaikan)</span></h2></div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50"><tr>
                    <th class="{{ $th }}">Kode</th><th class="{{ $th }}">Peralatan</th><th class="{{ $thr }}">Perbaikan</th>
                    <th class="{{ $thr }}">Jasa</th><th class="{{ $thr }}">Sparepart</th><th class="{{ $thr }}">Tambahan</th><th class="{{ $thr }}">Total</th>
                </tr></thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($byEquipment as $r)
                        <tr>
                            <td class="px-4 py-3 font-mono text-xs">{{ $r['code'] }}</td>
                            <td class="px-4 py-3 font-medium text-slate-700">{{ $r['name'] }}</td>
                            <td class="px-4 py-3 text-right">{{ $r['count'] }}</td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">{{ $rp($r['labor']) }}</td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">{{ $rp($r['parts']) }}</td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">{{ $rp($r['other']) }}</td>
                            <td class="px-4 py-3 text-right font-semibold whitespace-nowrap">{{ $rp($r['total']) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-4 py-8 text-center text-slate-400">Belum ada Work Order selesai pada periode ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- TINGKAT & JENIS --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        @foreach ([['Berdasarkan Tingkat Kerusakan', $byLevel], ['Berdasarkan Jenis Maintenance', $byType]] as [$title, $data])
            <div class="{{ $box }} overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-100"><h2 class="font-bold text-slate-800">{{ $title }}</h2></div>
                <table class="w-full text-sm">
                    <thead class="bg-slate-50"><tr><th class="{{ $th }}">Kategori</th><th class="{{ $thr }}">Perbaikan</th><th class="{{ $thr }}">Total Biaya</th></tr></thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($data as $r)
                            <tr><td class="px-4 py-3">{{ $r['label'] }}</td><td class="px-4 py-3 text-right">{{ $r['count'] }}</td><td class="px-4 py-3 text-right whitespace-nowrap">{{ $rp($r['total']) }}</td></tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endforeach
    </div>

    {{-- PER BULAN --}}
    @if ($p['period'] !== 'monthly')
        <div class="{{ $box }} overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100"><h2 class="font-bold text-slate-800">Berdasarkan Bulan</h2></div>
            <table class="w-full text-sm">
                <thead class="bg-slate-50"><tr><th class="{{ $th }}">Bulan</th><th class="{{ $thr }}">Perbaikan</th><th class="{{ $thr }}">Total Biaya</th></tr></thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($byMonth as $m => $r)
                        <tr><td class="px-4 py-3">{{ $monthNames[$m] }}</td><td class="px-4 py-3 text-right">{{ $r['count'] }}</td><td class="px-4 py-3 text-right whitespace-nowrap">{{ $rp($r['total']) }}</td></tr>
                    @empty
                        <tr><td colspan="3" class="px-4 py-6 text-center text-slate-400">Tidak ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endif

    {{-- KERUSAKAN & SPAREPART --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="{{ $box }} overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100">
                <h2 class="font-bold text-slate-800">Kerusakan Paling Sering</h2>
                <p class="text-xs text-slate-400 mt-0.5">Dikelompokkan dari isian "komponen rusak" pada inspeksi. Penulisan yang sama dihitung satu.</p>
            </div>
            <table class="w-full text-sm">
                <thead class="bg-slate-50"><tr><th class="{{ $th }}">Komponen / jenis</th><th class="{{ $thr }}">Kejadian</th></tr></thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($components as $name => $n)
                        <tr><td class="px-4 py-3">{{ ucfirst($name) }}</td><td class="px-4 py-3 text-right">{{ $n }}</td></tr>
                    @empty
                        <tr><td colspan="2" class="px-4 py-6 text-center text-slate-400">Tidak ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="{{ $box }} overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100">
                <h2 class="font-bold text-slate-800">Penggunaan Sparepart</h2>
                <p class="text-xs text-slate-400 mt-0.5">Pemakaian aktual pada Work Order selesai (15 teratas).</p>
            </div>
            <table class="w-full text-sm">
                <thead class="bg-slate-50"><tr><th class="{{ $th }}">Sparepart</th><th class="{{ $thr }}">Jumlah</th><th class="{{ $thr }}">Di WO</th></tr></thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($spareparts as $s)
                        <tr><td class="px-4 py-3">{{ $s['name'] }} <span class="text-xs text-slate-400">{{ $s['code'] }}</span></td><td class="px-4 py-3 text-right">{{ $s['qty'] }}</td><td class="px-4 py-3 text-right">{{ $s['orders'] }}</td></tr>
                    @empty
                        <tr><td colspan="3" class="px-4 py-6 text-center text-slate-400">Tidak ada pemakaian sparepart.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- DAFTAR PERBAIKAN --}}
    <div class="{{ $box }} overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100">
            <h2 class="font-bold text-slate-800">Daftar Perbaikan</h2>
            @if ($listTotal > 100)
                <p class="text-xs text-slate-400 mt-0.5">Menampilkan 100 dari {{ $listTotal }}. Unduh CSV untuk daftar lengkap.</p>
            @endif
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50"><tr>
                    <th class="{{ $th }}">No WO</th><th class="{{ $th }}">Selesai</th><th class="{{ $th }}">Peralatan</th>
                    <th class="{{ $th }}">Jenis</th><th class="{{ $th }}">Tingkat</th><th class="{{ $th }}">Sparepart</th><th class="{{ $thr }}">Total</th>
                </tr></thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($list as $r)
                        <tr>
                            <td class="px-4 py-3 font-mono text-xs whitespace-nowrap">{{ $r['wo']->wo_number }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">{{ $r['wo']->actual_end?->format('d M Y H:i') }}</td>
                            <td class="px-4 py-3">{{ $r['wo']->equipment?->name ?? '-' }}</td>
                            <td class="px-4 py-3">{{ $types[$r['wo']->maintenance_type] ?? $r['wo']->maintenance_type }}</td>
                            <td class="px-4 py-3">{{ $levels[$r['level']] ?? '-' }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $r['spareparts'] ?: '-' }}</td>
                            <td class="px-4 py-3 text-right font-semibold whitespace-nowrap">{{ $rp($r['costs']['total']) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-4 py-8 text-center text-slate-400">Belum ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
