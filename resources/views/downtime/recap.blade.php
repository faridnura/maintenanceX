@extends('layouts.app')

@section('title', 'Rekap Downtime')

@section('page_title', 'Rekap Downtime')

@section('content')
@php
    $fmt = fn ($s) => \App\Models\EquipmentDowntime::formatSeconds((int) $s);
    $card = 'padding:16px 18px;border:1px solid rgba(148,163,184,.4);border-radius:12px;';
@endphp

<div class="downtime-page">

    <nav class="downtime-breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('downtime.index') }}">Downtime Peralatan</a>
        <span>/</span>
        <span class="current">Rekap</span>
    </nav>

    <header class="downtime-header">
        <div class="downtime-header-left">
            <div class="downtime-heading-text">
                <h1>Rekap Downtime — {{ $label }}</h1>
                <p>Dihitung berdasarkan waktu mulai downtime. Downtime yang masih berjalan dihitung sampai sekarang.</p>
            </div>
        </div>
    </header>

    {{-- FILTER --}}
    <form method="GET" action="{{ route('downtime.recap') }}"
          style="display:flex;gap:10px;flex-wrap:wrap;align-items:flex-end;margin:16px 0 24px;">
        <div>
            <label style="display:block;font-size:12px;">Periode</label>
            <select name="period" class="form-control" id="periodSelect">
                <option value="monthly" @selected($period === 'monthly')>Bulanan</option>
                <option value="semester" @selected($period === 'semester')>Semesteran</option>
                <option value="yearly" @selected($period === 'yearly')>Tahunan</option>
            </select>
        </div>
        <div>
            <label style="display:block;font-size:12px;">Tahun</label>
            <input type="number" name="year" value="{{ $year }}" min="2020" max="2100" class="form-control" style="width:100px;">
        </div>
        <div>
            <label style="display:block;font-size:12px;">Bulan (bulanan)</label>
            <select name="month" class="form-control">
                @foreach ($monthNames as $n => $name)
                    <option value="{{ $n }}" @selected($month === $n)>{{ $name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label style="display:block;font-size:12px;">Semester (semesteran)</label>
            <select name="semester" class="form-control">
                <option value="1" @selected($semester === 1)>Semester 1 (Jan–Jun)</option>
                <option value="2" @selected($semester === 2)>Semester 2 (Jul–Des)</option>
            </select>
        </div>
        <div>
            <label style="display:block;font-size:12px;">Tingkat</label>
            <select name="severity" class="form-control">
                <option value="">Semua</option>
                @foreach (\App\Models\EquipmentDowntime::SEVERITIES as $key => $lab)
                    <option value="{{ $key }}" @selected(request('severity') === $key)>{{ $lab }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label style="display:block;font-size:12px;">Peralatan</label>
            <select name="equipment_id" class="form-control" style="max-width:220px;">
                <option value="">Semua</option>
                @foreach ($equipments as $eq)
                    <option value="{{ $eq->id }}" @selected((string) request('equipment_id') === (string) $eq->id)>{{ $eq->equipment_code }} — {{ $eq->name }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn-primary">Tampilkan</button>
    </form>

    {{-- RINGKASAN --}}
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:14px;margin-bottom:28px;">
        <div style="{{ $card }}"><div style="font-size:12px;opacity:.65;">Jumlah kejadian</div><div style="font-size:26px;font-weight:700;">{{ $totalCount }}</div></div>
        <div style="{{ $card }}"><div style="font-size:12px;opacity:.65;">Masih berjalan</div><div style="font-size:26px;font-weight:700;">{{ $ongoing }}</div></div>
        <div style="{{ $card }}"><div style="font-size:12px;opacity:.65;">Total downtime</div><div style="font-size:18px;font-weight:700;">{{ $fmt($totalSeconds) }}</div></div>
        <div style="{{ $card }}"><div style="font-size:12px;opacity:.65;">Rata-rata per kejadian</div><div style="font-size:18px;font-weight:700;">{{ $fmt($avgSeconds) }}</div></div>
    </div>

    {{-- PER TINGKAT --}}
    <h3 style="margin:0 0 10px;">Berdasarkan Tingkat Kerusakan</h3>
    <div style="overflow-x:auto;margin-bottom:28px;">
        <table class="dt-data-table">
            <thead><tr><th>Tingkat</th><th>Kejadian</th><th>Total Downtime</th></tr></thead>
            <tbody>
                @foreach ($bySeverity as $row)
                    <tr><td>{{ $row['label'] }}</td><td>{{ $row['count'] }}</td><td>{{ $fmt($row['seconds']) }}</td></tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- PER BULAN (semester/tahunan) --}}
    @if ($period !== 'monthly')
        <h3 style="margin:0 0 10px;">Berdasarkan Bulan</h3>
        <div style="overflow-x:auto;margin-bottom:28px;">
            <table class="dt-data-table">
                <thead><tr><th>Bulan</th><th>Kejadian</th><th>Total Downtime</th></tr></thead>
                <tbody>
                    @forelse ($byMonth as $m => $row)
                        <tr><td>{{ $monthNames[$m] }}</td><td>{{ $row['count'] }}</td><td>{{ $fmt($row['seconds']) }}</td></tr>
                    @empty
                        <tr><td colspan="3">Tidak ada data pada periode ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endif

    {{-- PER MESIN --}}
    <h3 style="margin:0 0 10px;">Berdasarkan Mesin (urut downtime terlama)</h3>
    <div style="overflow-x:auto;">
        <table class="dt-data-table">
            <thead><tr><th>Kode</th><th>Peralatan</th><th>Kejadian</th><th>Total Downtime</th></tr></thead>
            <tbody>
                @forelse ($byEquipment as $row)
                    <tr><td>{{ $row['code'] }}</td><td>{{ $row['name'] }}</td><td>{{ $row['count'] }}</td><td>{{ $fmt($row['seconds']) }}</td></tr>
                @empty
                    <tr><td colspan="4">Tidak ada data pada periode ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/downtime.css') }}">
@endpush
