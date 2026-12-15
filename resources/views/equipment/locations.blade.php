@extends('layouts.app')

@section('title', 'Lokasi Peralatan - Maintenance X')

@section('page_title', 'Lokasi Peralatan')

@section('content')
@php
    $box = 'bg-white rounded-2xl border border-slate-200/80 shadow-sm';
    $in  = 'w-full px-3 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600';
    $th  = 'px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500';
@endphp

<div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Lokasi Peralatan</h1>
            <p class="text-sm text-slate-500 mt-1">Nama peralatan beserta divisi, lantai, dan lokasi detailnya.</p>
        </div>
        <a href="{{ route('equipment.index') }}" class="inline-flex items-center justify-center px-4 py-2.5 bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 text-sm font-semibold rounded-xl">Kembali ke Daftar Peralatan</a>
    </div>

    @foreach (['success' => 'emerald', 'error' => 'rose'] as $key => $color)
        @if (session($key))
            <div class="bg-{{ $color }}-50 border border-{{ $color }}-200 text-{{ $color }}-700 rounded-xl px-4 py-3 text-sm">{{ session($key) }}</div>
        @endif
    @endforeach

    @if ($errors->any())
        <div class="bg-rose-50 border border-rose-200 text-rose-700 rounded-xl px-4 py-3 text-sm">
            <ul class="list-disc pl-5 space-y-0.5">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    {{-- RINGKASAN PER DIVISI DAN LANTAI --}}
    <div class="{{ $box }} overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100"><h2 class="font-bold text-slate-800">Ringkasan per Divisi dan Lantai</h2></div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50"><tr>
                    <th class="{{ $th }}">Divisi</th><th class="{{ $th }}">Lantai</th><th class="{{ $th }} text-right">Jumlah Peralatan</th>
                </tr></thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($summary as $row)
                        <tr>
                            <td class="px-4 py-3 {{ $row->divisi === '(Belum diisi)' ? 'text-slate-400' : 'font-medium text-slate-700' }}">{{ $row->divisi }}</td>
                            <td class="px-4 py-3">{{ $row->lantai }}</td>
                            <td class="px-4 py-3 text-right">{{ number_format($row->jumlah) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- PENCARIAN & FILTER --}}
    <form method="GET" action="{{ route('equipment.locations') }}" class="{{ $box }} p-4 grid grid-cols-2 md:grid-cols-6 gap-3 items-end">
        <div class="col-span-2">
            <label class="block text-xs text-slate-500 mb-1">Cari</label>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Kode, nama, atau lokasi..." class="{{ $in }}">
        </div>
        <div>
            <label class="block text-xs text-slate-500 mb-1">Kelompok</label>
            <select name="group" class="{{ $in }}">
                <option value="">Semua</option>
                @foreach (['PRODUKSI', 'KANTOR', 'KENDARAAN'] as $g)
                    <option value="{{ $g }}" @selected(request('group') === $g)>{{ $g }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs text-slate-500 mb-1">Divisi</label>
            <select name="division" class="{{ $in }}">
                <option value="">Semua</option>
                @foreach ($divisions as $d)
                    <option value="{{ $d }}" @selected(request('division') === $d)>{{ $d }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs text-slate-500 mb-1">Lantai</label>
            <select name="floor" class="{{ $in }}">
                <option value="">Semua</option>
                @foreach ($floors as $f)
                    <option value="{{ $f }}" @selected(request('floor') === $f)>{{ $f }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex items-center gap-3">
            <button type="submit" class="px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white text-sm font-semibold rounded-xl">Tampilkan</button>
        </div>
        <label class="col-span-2 md:col-span-6 inline-flex items-center gap-2 text-sm text-slate-600">
            <input type="checkbox" name="unset" value="1" @checked(request()->boolean('unset'))>
            Hanya yang divisi atau lantainya belum diisi
        </label>
    </form>

    {{-- TABEL + PENGISIAN MASSAL --}}
    <form method="POST" action="{{ route('equipment.locations.update') }}" class="{{ $box }} overflow-hidden">
        @csrf
        @method('PUT')

        @if ($canWrite)
            <div class="px-5 py-4 border-b border-slate-100 bg-slate-50 space-y-3">
                <div class="text-sm font-semibold text-slate-700">Isi lokasi untuk peralatan yang dicentang</div>
                <div class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-end">
                    <div>
                        <label class="block text-xs text-slate-500 mb-1">Divisi</label>
                        <input type="text" name="division" list="list-divisi" maxlength="100" placeholder="mis. Produksi" class="{{ $in }}">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-500 mb-1">Lantai</label>
                        <input type="text" name="floor" list="list-lantai" maxlength="30" placeholder="mis. 1 atau Basement" class="{{ $in }}">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-500 mb-1">Lokasi detail</label>
                        <input type="text" name="location" maxlength="255" placeholder="mis. Ruang Daging" class="{{ $in }}">
                    </div>
                    <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl"
                            onclick="return confirm('Terapkan isian ini ke semua peralatan yang dicentang? Kolom yang dikosongkan tidak diubah.')">Terapkan</button>
                </div>
                <p class="text-xs text-slate-400">Hanya kolom yang diisi yang diubah. Kolom yang dikosongkan tetap seperti semula.</p>
                <datalist id="list-divisi">@foreach ($divisions as $d)<option value="{{ $d }}">@endforeach</datalist>
                <datalist id="list-lantai">@foreach ($floors as $f)<option value="{{ $f }}">@endforeach</datalist>
            </div>
        @endif

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50"><tr>
                    @if ($canWrite)
                        <th class="px-4 py-3 w-10"><input type="checkbox" aria-label="Pilih semua di halaman ini" onclick="document.querySelectorAll('.pilih-baris').forEach(c => c.checked = this.checked)"></th>
                    @endif
                    <th class="{{ $th }}">Kode</th><th class="{{ $th }}">Nama Peralatan</th><th class="{{ $th }}">Kelompok</th>
                    <th class="{{ $th }}">Divisi</th><th class="{{ $th }}">Lantai</th><th class="{{ $th }}">Lokasi Detail</th>
                </tr></thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($items as $e)
                        <tr>
                            @if ($canWrite)
                                <td class="px-4 py-3"><input type="checkbox" class="pilih-baris" name="ids[]" value="{{ $e->id }}"></td>
                            @endif
                            <td class="px-4 py-3 font-mono text-xs">{{ $e->equipment_code }}</td>
                            <td class="px-4 py-3 font-medium text-slate-700">{{ $e->name }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $e->asset_group ?: '-' }}</td>
                            <td class="px-4 py-3">{{ $e->division ?: '-' }}</td>
                            <td class="px-4 py-3">{{ $e->floor ?: '-' }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $e->location ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-4 py-8 text-center text-slate-400">Tidak ada peralatan yang cocok.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($items->hasPages())
            <div class="px-5 py-4 border-t border-slate-100">{{ $items->links() }}</div>
        @endif
    </form>

</div>
@endsection
