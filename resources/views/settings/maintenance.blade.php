@extends('layouts.app')

@section('title', 'Pengaturan Alur - Maintenance X')

@section('page_title', 'Pengaturan Alur')

@section('content')
@php
    $rp  = fn ($v) => 'Rp ' . number_format((float) $v, 0, ',', '.');
    $box = 'bg-white rounded-2xl border border-slate-200/80 shadow-sm';
    $in  = 'w-full px-3 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600 disabled:bg-slate-50 disabled:text-slate-400';
    $active = $fast > 0 || $supervisor > 0;
@endphp

<div class="space-y-6 max-w-4xl">

    <div>
        <h1 class="text-2xl font-bold text-slate-800">Pengaturan Alur Persetujuan</h1>
        <p class="text-sm text-slate-500 mt-1">Batas biaya yang menentukan siapa yang perlu menyetujui laporan kerusakan dari Operator.</p>
    </div>

    @foreach (['success' => 'emerald', 'error' => 'rose'] as $key => $color)
        @if (session($key))
            <div class="bg-{{ $color }}-50 border border-{{ $color }}-200 text-{{ $color }}-700 rounded-xl px-4 py-3 text-sm">{{ session($key) }}</div>
        @endif
    @endforeach

    {{-- STATUS --}}
    <div class="{{ $box }} p-5">
        <div class="flex items-center gap-2 mb-3">
            <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold {{ $active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                {{ $active ? 'Aktif' : 'Belum aktif' }}
            </span>
            <h2 class="font-bold text-slate-800">Aturan yang berlaku sekarang</h2>
        </div>

        @if (! $active)
            <p class="text-sm text-slate-600">Batas biaya belum diisi, jadi semua laporan memakai alur lengkap: Supervisor lalu Manager.</p>
        @else
            <ul class="text-sm text-slate-600 space-y-2 list-disc pl-5">
                @if ($fast > 0)
                    <li><strong>Jalur cepat:</strong> kerusakan <strong>Ringan</strong> dengan estimasi sampai <strong>{{ $rp($fast) }}</strong> disetujui otomatis setelah validasi biaya Admin.</li>
                @endif
                @if ($supervisor > 0)
                    <li><strong>Cukup Supervisor:</strong> estimasi sampai <strong>{{ $rp($supervisor) }}</strong> (bukan kerusakan Berat) disetujui Supervisor tanpa Manager.</li>
                @endif
                <li>Di atas batas itu, kerusakan <strong>Berat</strong>, dan laporan tanpa inspeksi tetap memakai alur lengkap.</li>
            </ul>
        @endif
    </div>

    {{-- FORM --}}
    <form method="POST" action="{{ route('settings.maintenance.update') }}" class="{{ $box }} p-5 space-y-5">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1" for="fast">Batas jalur cepat (Rp)</label>
                <input id="fast" type="number" name="fast_track_max_cost" min="0" step="any" value="{{ old('fast_track_max_cost', $fast > 0 ? $fast : '') }}" placeholder="kosong = nonaktif" @disabled(! $canEdit) class="{{ $in }}">
                <p class="text-xs text-slate-400 mt-1">Kerusakan Ringan di bawah angka ini disetujui otomatis.</p>
                @error('fast_track_max_cost')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1" for="sup">Batas persetujuan Supervisor (Rp)</label>
                <input id="sup" type="number" name="supervisor_only_max_cost" min="0" step="any" value="{{ old('supervisor_only_max_cost', $supervisor > 0 ? $supervisor : '') }}" placeholder="kosong = nonaktif" @disabled(! $canEdit) class="{{ $in }}">
                <p class="text-xs text-slate-400 mt-1">Di bawah angka ini cukup Supervisor. Harus sama atau lebih besar dari batas jalur cepat.</p>
                @error('supervisor_only_max_cost')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
            </div>
        </div>

        @if ($canEdit)
            <button type="submit" class="px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl">Simpan Pengaturan</button>
        @else
            <p class="text-sm text-slate-400">Anda hanya dapat melihat pengaturan ini. Perubahan dilakukan oleh Superadmin, Admin, atau Manager.</p>
        @endif
    </form>

    {{-- PENGAWASAN --}}
    <div class="{{ $box }} overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100">
            <h2 class="font-bold text-slate-800">Pengawasan: persetujuan tanpa Manager</h2>
            <p class="text-xs text-slate-400 mt-0.5">
                Bulan ini:
                @foreach ($events as $key => $label)
                    {{ $label }} <strong>{{ $monthCounts[$key] ?? 0 }}</strong>{{ ! $loop->last ? ' · ' : '' }}
                @endforeach
            </p>
        </div>
        <table class="w-full text-sm">
            <thead class="bg-slate-50"><tr>
                <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Waktu</th>
                <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Laporan</th>
                <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Peralatan</th>
                <th class="px-4 py-3 text-right text-xs font-semibold uppercase text-slate-500">Estimasi</th>
                <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Jalur</th>
            </tr></thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($recent as $h)
                    @php $mr = $requests[$h->maintenance_request_id] ?? null; @endphp
                    <tr>
                        <td class="px-4 py-3 whitespace-nowrap text-slate-500">{{ $h->created_at?->format('d M Y H:i') }}</td>
                        <td class="px-4 py-3 font-mono text-xs">{{ $mr?->report_number ?? '#' . $h->maintenance_request_id }}</td>
                        <td class="px-4 py-3">{{ $mr?->equipment?->name ?? '-' }}</td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">{{ isset($costs[$h->maintenance_request_id]) ? $rp($costs[$h->maintenance_request_id]) : '-' }}</td>
                        <td class="px-4 py-3">{{ $events[$h->event] ?? $h->event }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-8 text-center text-slate-400">Belum ada laporan yang disetujui lewat jalur ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection
