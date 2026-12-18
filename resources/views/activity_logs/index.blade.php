@extends('layouts.app')

@section('title', 'Catatan Aktivitas - Maintenance X')

@section('content')

<div class="space-y-6">

    {{-- =========================================================
        HEADER
    ========================================================== --}}
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">

        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">
                Activity & Audit Logs
            </h1>

            <p class="text-sm text-slate-500 mt-1">
                Rekam jejak seluruh aktivitas dan perubahan data dalam sistem
                untuk transparansi dan keamanan.
            </p>
        </div>

        {{-- Back --}}
        <a href="{{ route('dashboard') }}"
           class="inline-flex items-center justify-center gap-2
                  px-4 py-2.5 rounded-xl
                  bg-white border border-slate-300
                  text-slate-700 text-sm font-medium
                  hover:bg-slate-50 transition">

            <svg xmlns="http://www.w3.org/2000/svg"
                 class="w-4 h-4"
                 fill="none"
                 viewBox="0 0 24 24"
                 stroke="currentColor"
                 stroke-width="2">

                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      d="M15 19l-7-7 7-7" />

            </svg>

            Kembali

        </a>

    </div>


    {{-- =========================================================
        FILTER CARD
    ========================================================== --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">

        <form method="GET"
              action="{{ route('activity-logs.index') }}">

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">

                {{-- Search --}}
                <div class="lg:col-span-2">

                    <label for="search"
                           class="block text-sm font-medium text-slate-700 mb-2">

                        Cari Aktivitas

                    </label>

                    <div class="relative">

                        <div class="absolute inset-y-0 left-0 flex items-center pl-3
                                    pointer-events-none text-slate-400">

                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="w-5 h-5"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor"
                                 stroke-width="2">

                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="m21 21-4.35-4.35m2.35-5.65a8 8 0 1 1-16 0 8 8 0 0 1 16 0Z" />

                            </svg>

                        </div>

                        <input
                            type="text"
                            id="search"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Cari aktivitas, module, atau event..."
                            class="w-full rounded-xl
                                   border border-slate-300
                                   pl-10 pr-4 py-2.5
                                   text-sm text-slate-700
                                   placeholder:text-slate-400
                                   focus:ring-2 focus:ring-blue-500
                                   focus:border-blue-500
                                   outline-none transition"
                        >

                    </div>

                </div>


                {{-- Module --}}
                <div>

                    <label for="module"
                           class="block text-sm font-medium text-slate-700 mb-2">

                        Modul

                    </label>

                    <select
                        id="module"
                        name="module"
                        class="w-full bg-white
                               border border-slate-300
                               text-slate-700
                               text-sm rounded-xl
                               px-3.5 py-2.5
                               focus:ring-2 focus:ring-blue-500
                               focus:border-blue-500
                               outline-none transition">

                        <option value="">
                            Semua Modul
                        </option>

                        @foreach($modules as $module)

                            <option
                                value="{{ $module }}"
                                {{ request('module') === $module ? 'selected' : '' }}
                            >
                                {{ ucwords(str_replace('_', ' ', $module)) }}
                            </option>

                        @endforeach

                    </select>

                </div>


                {{-- Event --}}
                <div>

                    <label for="event"
                           class="block text-sm font-medium text-slate-700 mb-2">

                        Event

                    </label>

                    <select
                        id="event"
                        name="event"
                        class="w-full bg-white
                               border border-slate-300
                               text-slate-700
                               text-sm rounded-xl
                               px-3.5 py-2.5
                               focus:ring-2 focus:ring-blue-500
                               focus:border-blue-500
                               outline-none transition">

                        <option value="">
                            Semua Event
                        </option>

                        @foreach($events as $event)

                            <option
                                value="{{ $event }}"
                                {{ request('event') === $event ? 'selected' : '' }}
                            >
                                {{ ucfirst($event) }}
                            </option>

                        @endforeach

                    </select>

                </div>

            </div>


            {{-- Filter Buttons --}}
            <div class="flex flex-wrap items-center gap-2 mt-4">

                <button
                    type="submit"
                    class="inline-flex items-center gap-2
                           px-4 py-2.5 rounded-xl
                           bg-[#0B132B] text-white
                           text-sm font-medium
                           hover:bg-slate-800
                           transition">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="w-4 h-4"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="2">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="m21 21-4.35-4.35m2.35-5.65a8 8 0 1 1-16 0 8 8 0 0 1 16 0Z" />

                    </svg>

                    Terapkan Filter

                </button>


                @if(request()->hasAny(['search', 'module', 'event']))

                    <a
                        href="{{ route('activity-logs.index') }}"
                        class="inline-flex items-center gap-2
                               px-4 py-2.5 rounded-xl
                               bg-white border border-slate-300
                               text-slate-700 text-sm font-medium
                               hover:bg-slate-50 transition">

                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="w-4 h-4"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor"
                             stroke-width="2">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M6 18 18 6M6 6l12 12" />

                        </svg>

                        Reset

                    </a>

                @endif

            </div>

        </form>

    </div>


    {{-- =========================================================
        SUMMARY
    ========================================================== --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">

        {{-- Total Activity --}}
        <div class="bg-white rounded-2xl border border-slate-200
                    shadow-sm p-5">

            <div class="flex items-center justify-between">

                <div>

                    <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">
                        Total Activity
                    </p>

                    <p class="text-2xl font-bold text-slate-900 mt-1">
                        {{ number_format($logs->total()) }}
                    </p>

                </div>

                <div class="w-11 h-11 rounded-xl
                            bg-blue-50 text-blue-600
                            flex items-center justify-center">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="w-5 h-5"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="2">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M9 12h6m-6 4h6m2 5H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5.586a1 1 0 0 1 .707.293l4.414 4.414A1 1 0 0 1 18 8.414V19a2 2 0 0 1-2 2Z" />

                    </svg>

                </div>

            </div>

        </div>


        {{-- Module --}}
        <div class="bg-white rounded-2xl border border-slate-200
                    shadow-sm p-5">

            <div class="flex items-center justify-between">

                <div>

                    <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">
                        Modul Tercatat
                    </p>

                    <p class="text-2xl font-bold text-slate-900 mt-1">
                        {{ $modules->count() }}
                    </p>

                </div>

                <div class="w-11 h-11 rounded-xl
                            bg-indigo-50 text-indigo-600
                            flex items-center justify-center">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="w-5 h-5"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="2">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M4 6h16M4 10h16M4 14h16M4 18h16" />

                    </svg>

                </div>

            </div>

        </div>


        {{-- Event --}}
        <div class="bg-white rounded-2xl border border-slate-200
                    shadow-sm p-5">

            <div class="flex items-center justify-between">

                <div>

                    <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">
                        Jenis Event
                    </p>

                    <p class="text-2xl font-bold text-slate-900 mt-1">
                        {{ $events->count() }}
                    </p>

                </div>

                <div class="w-11 h-11 rounded-xl
                            bg-emerald-50 text-emerald-600
                            flex items-center justify-center">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="w-5 h-5"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="2">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M13 10V3L4 14h7v7l9-11h-7Z" />

                    </svg>

                </div>

            </div>

        </div>

    </div>


    {{-- =========================================================
        TABLE
    ========================================================== --}}
    <div class="bg-white rounded-2xl border border-slate-200
                shadow-sm overflow-hidden">

        {{-- Table Header --}}
        <div class="px-5 py-4 border-b border-slate-200
                    flex flex-col sm:flex-row sm:items-center
                    sm:justify-between gap-2">

            <div>

                <h2 class="text-base font-semibold text-slate-900">
                    Riwayat Aktivitas
                </h2>

                <p class="text-xs text-slate-500 mt-1">
                    Menampilkan
                    {{ $logs->firstItem() ?? 0 }}
                    -
                    {{ $logs->lastItem() ?? 0 }}
                    dari
                    {{ $logs->total() }}
                    aktivitas.
                </p>

            </div>

            @if(request()->hasAny(['search', 'module', 'event']))

                <div class="text-xs text-blue-600 font-medium">
                    Filter sedang aktif
                </div>

            @endif

        </div>


        {{-- Table --}}
        <div class="overflow-x-auto">

            <table class="w-full text-left border-collapse text-sm">

                <thead>

                    <tr class="bg-slate-50 border-b border-slate-200
                               text-slate-500 font-semibold
                               text-xs uppercase tracking-wider">

                        <th class="py-3.5 px-4 whitespace-nowrap">
                            Waktu
                        </th>

                        <th class="py-3.5 px-4 whitespace-nowrap">
                            Pengguna
                        </th>

                        <th class="py-3.5 px-4 whitespace-nowrap">
                            Modul
                        </th>

                        <th class="py-3.5 px-4 whitespace-nowrap">
                            Aktivitas
                        </th>

                        <th class="py-3.5 px-4 min-w-[350px]">
                            Detail Perubahan
                        </th>

                    </tr>

                </thead>


                <tbody class="divide-y divide-slate-100 text-slate-700">

                    @forelse($logs as $log)

                        <tr class="hover:bg-slate-50/70 transition align-top">

                            {{-- =================================================
                                WAKTU
                            ================================================== --}}
                            <td class="py-4 px-4 whitespace-nowrap text-xs">

                                <span class="font-medium text-slate-900 block">

                                    {{ $log->created_at?->format('d M Y, H:i') }}

                                </span>

                                <span class="text-slate-400 text-[11px]">

                                    {{ $log->created_at?->diffForHumans() }}

                                </span>

                            </td>


                            {{-- =================================================
                                USER / CAUSER
                            ================================================== --}}
                            <td class="py-4 px-4 whitespace-nowrap">

                                <div class="flex items-center gap-2">

                                    <div class="w-8 h-8 rounded-full
                                                bg-slate-200
                                                flex items-center justify-center
                                                text-xs font-bold
                                                text-slate-700 uppercase">

                                        {{ strtoupper(
                                            substr(
                                                $log->causer->username
                                                ?? $log->causer->name
                                                ?? 'S',
                                                0,
                                                1
                                            )
                                        ) }}

                                    </div>

                                    <div>

                                        <span class="font-semibold
                                                     text-slate-900
                                                     block text-xs">

                                            {{ $log->causer->username
                                                ?? $log->causer->name
                                                ?? 'System / Anonymous' }}

                                        </span>

                                        <span class="text-slate-400 text-[10px]">

                                            {{ $log->causer->role ?? 'System' }}

                                        </span>

                                    </div>

                                </div>

                            </td>


                            {{-- =================================================
                                MODUL
                            ================================================== --}}
                            <td class="py-4 px-4 whitespace-nowrap">

                                @php

                                    $moduleName = $log->log_name
                                        ?? 'system';

                                @endphp

                                <span class="inline-flex items-center
                                             px-2.5 py-1
                                             rounded-full
                                             text-xs font-medium
                                             bg-blue-50 text-blue-700
                                             border border-blue-100
                                             uppercase tracking-wider">

                                    {{ str_replace('_', ' ', $moduleName) }}

                                </span>

                            </td>


                            {{-- =================================================
                                AKTIVITAS
                            ================================================== --}}
                            <td class="py-4 px-4 text-xs">

                                <div class="font-medium text-slate-800">
                                    {{ $log->description }}
                                </div>

                                @if($log->event)

                                    @php

                                        $eventClass = match(strtolower($log->event)) {

                                            'created' =>
                                                'bg-emerald-50 text-emerald-700 border-emerald-100',

                                            'updated' =>
                                                'bg-blue-50 text-blue-700 border-blue-100',

                                            'deleted' =>
                                                'bg-red-50 text-red-700 border-red-100',

                                            'restored' =>
                                                'bg-amber-50 text-amber-700 border-amber-100',

                                            default =>
                                                'bg-slate-50 text-slate-600 border-slate-200',

                                        };

                                    @endphp

                                    <span class="inline-flex items-center
                                                 mt-2 px-2 py-0.5
                                                 rounded-md border
                                                 text-[10px] font-semibold
                                                 uppercase
                                                 {{ $eventClass }}">

                                        {{ $log->event }}

                                    </span>

                                @endif

                                @if($log->subject)

                                    <div class="text-[10px] text-slate-400 mt-2">

                                        {{ class_basename($log->subject_type) }}

                                        #{{ $log->subject_id }}

                                    </div>

                                @endif

                            </td>


                            {{-- =================================================
                                DETAIL PERUBAHAN - RINGKASAN FIELD
                            ================================================== --}}
                            <td class="py-4 px-4 text-xs min-w-[320px]">
                                @php
                                    $properties = $log->properties ?? collect();
                                    $oldData = (array) ($properties['old'] ?? []);
                                    $newData = (array) ($properties['attributes'] ?? []);
                                    $ignoredFields = ['id', 'created_at', 'updated_at', 'deleted_at', 'password', 'remember_token'];
                                    $fieldLabels = [
                                        'name' => 'Nama', 'username' => 'Username', 'email' => 'Email',
                                        'role' => 'Hak Akses', 'description' => 'Deskripsi', 'equipment_code' => 'Kode Peralatan',
                                        'code' => 'Kode', 'serial_number' => 'Nomor Seri', 'serial_no' => 'Nomor Seri',
                                        'asset_no' => 'Nomor Aset', 'location_id' => 'Lokasi', 'location' => 'Lokasi',
                                        'category' => 'Kategori', 'status' => 'Status', 'condition_rate' => 'Kondisi',
                                        'quantity' => 'Jumlah', 'unit' => 'Satuan', 'estimated_value' => 'Nilai Taksiran',
                                        'year_acquired' => 'Tahun Perolehan', 'specification' => 'Spesifikasi',
                                        'responsible_person' => 'Penanggung Jawab', 'person_in_charge' => 'Penanggung Jawab',
                                        'phone' => 'Nomor Telepon', 'address' => 'Alamat', 'title' => 'Judul',
                                        'event' => 'Event', 'log_name' => 'Modul',
                                    ];
                                    $allKeys = array_values(array_unique(array_merge(array_keys($oldData), array_keys($newData))));
                                    $changes = [];
                                    foreach ($allKeys as $key) {
                                        if (in_array((string) $key, $ignoredFields, true)) continue;
                                        $oldExists = array_key_exists($key, $oldData);
                                        $newExists = array_key_exists($key, $newData);
                                        $oldValue = $oldExists ? $oldData[$key] : null;
                                        $newValue = $newExists ? $newData[$key] : null;
                                        if ($oldExists && $newExists && $oldValue == $newValue) continue;
                                        $eventName = strtolower((string) ($log->event ?? ''));
                                        $changeType = !$oldExists || $eventName === 'created' ? 'Ditambahkan' : ((!$newExists || $eventName === 'deleted') ? 'Dihapus' : 'Diubah');
                                        $formatValue = function ($value, $exists) {
                                            if (!$exists) return '—';
                                            if ($value === null || $value === '') return 'Belum diisi';
                                            if (is_bool($value)) return $value ? 'Ya' : 'Tidak';
                                            if (is_array($value) || is_object($value)) return json_encode($value, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
                                            return (string) $value;
                                        };
                                        $changes[] = [
                                            'label' => $fieldLabels[$key] ?? ucwords(str_replace(['_', '-'], ' ', (string) $key)),
                                            'old' => $formatValue($oldValue, $oldExists),
                                            'new' => $formatValue($newValue, $newExists),
                                            'type' => $changeType,
                                        ];
                                    }
                                    $visibleChanges = array_slice($changes, 0, 2);
                                @endphp

                                @if(count($changes))
                                    <div class="space-y-2 min-w-[260px]">
                                        @foreach($visibleChanges as $change)
                                            <div class="rounded-xl border border-slate-200 bg-slate-50/80 p-3">
                                                <div class="flex items-center justify-between gap-2 mb-2">
                                                    <span class="font-semibold text-slate-800">{{ $change['label'] }}</span>
                                                    <span class="inline-flex rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $change['type'] === 'Ditambahkan' ? 'bg-emerald-100 text-emerald-700' : ($change['type'] === 'Dihapus' ? 'bg-rose-100 text-rose-700' : 'bg-blue-100 text-blue-700') }}">{{ $change['type'] }}</span>
                                                </div>
                                                <div class="grid grid-cols-2 gap-2">
                                                    <div class="rounded-lg bg-white border border-rose-100 p-2 min-w-0">
                                                        <div class="text-[9px] font-bold tracking-wide text-rose-600 uppercase mb-1">Sebelum</div>
                                                        <div class="text-[11px] text-slate-600 break-words whitespace-pre-wrap">{{ $change['old'] }}</div>
                                                    </div>
                                                    <div class="rounded-lg bg-white border border-emerald-100 p-2 min-w-0">
                                                        <div class="text-[9px] font-bold tracking-wide text-emerald-600 uppercase mb-1">Sesudah</div>
                                                        <div class="text-[11px] text-slate-700 break-words whitespace-pre-wrap">{{ $change['new'] }}</div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                        @if(count($changes) > 2)
                                            <button type="button"
                                                class="activity-change-open inline-flex items-center gap-1 text-blue-700 hover:text-blue-900 font-semibold text-[11px] px-1 py-1"
                                                data-changes="{{ e(json_encode($changes, JSON_UNESCAPED_UNICODE | JSON_HEX_APOS | JSON_HEX_QUOT)) }}"
                                                data-title="{{ e($log->description ?: 'Detail Perubahan') }}">
                                                Lihat semua {{ count($changes) }} perubahan
                                                <svg class="w-3.5 h-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.22 7.22a.75.75 0 011.06 0L10 10.94l3.72-3.72a.75.75 0 111.06 1.06l-4.25 4.25a.75.75 0 01-1.06 0L5.22 8.28a.75.75 0 010-1.06z" clip-rule="evenodd"/></svg>
                                            </button>
                                        @endif
                                        <div class="text-[10px] text-slate-400">{{ count($changes) }} perubahan terdeteksi</div>
                                    </div>
                                @else
                                    <span class="text-slate-400 italic text-xs">Tidak ada perubahan data utama.</span>
                                @endif
                            </td>
                        </tr>

                    @empty

                        {{-- =================================================
                            EMPTY STATE
                        ================================================== --}}
                        <tr>

                            <td colspan="5"
                                class="py-16 px-6 text-center">

                                <div class="flex flex-col
                                            items-center justify-center">

                                    <div class="w-14 h-14 rounded-2xl
                                                bg-slate-100
                                                flex items-center justify-center
                                                text-slate-400 mb-4">

                                        <svg xmlns="http://www.w3.org/2000/svg"
                                             class="w-7 h-7"
                                             fill="none"
                                             viewBox="0 0 24 24"
                                             stroke="currentColor"
                                             stroke-width="1.5">

                                            <path stroke-linecap="round"
                                                  stroke-linejoin="round"
                                                  d="M9 12h6m-6 4h6m2 5H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5.586a1 1 0 0 1 .707.293l4.414 4.414A2 2 0 0 1 18 8.414V19a2 2 0 0 1-2 2Z" />

                                        </svg>

                                    </div>

                                    <h3 class="text-sm font-semibold
                                               text-slate-700">

                                        Belum ada riwayat aktivitas

                                    </h3>

                                    <p class="text-xs text-slate-400 mt-1">

                                        Belum ada aktivitas yang sesuai
                                        dengan filter yang dipilih.

                                    </p>

                                </div>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- =========================================================
            PAGINATION
        ========================================================== --}}
        @if($logs->hasPages())

            <div class="p-4 border-t border-slate-100">

                {{ $logs->links() }}

            </div>

        @endif

    </div>

</div>


{{-- Modal seluruh perubahan Activity Log --}}
<div id="activityChangesModal" class="fixed inset-0 z-[100] hidden items-center justify-center bg-slate-950/60 p-3 sm:p-6" aria-hidden="true">
    <div class="activity-changes-dialog w-full max-w-3xl max-h-[88vh] overflow-hidden rounded-2xl bg-white shadow-2xl">
        <div class="flex items-start justify-between gap-4 border-b border-slate-200 px-5 py-4 sm:px-6">
            <div>
                <h3 id="activityChangesTitle" class="text-base sm:text-lg font-bold text-slate-900">Detail Semua Perubahan</h3>
                <p id="activityChangesCount" class="mt-1 text-xs text-slate-500"></p>
            </div>
            <button type="button" id="activityChangesClose" class="rounded-lg p-2 text-slate-400 hover:bg-slate-100 hover:text-slate-700" aria-label="Tutup">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="m6 6 12 12M18 6 6 18"/></svg>
            </button>
        </div>
        <div id="activityChangesBody" class="max-h-[calc(88vh-82px)] overflow-y-auto space-y-3 p-4 sm:p-6"></div>
    </div>
</div>

<script>
(function () {
    const modal = document.getElementById('activityChangesModal');
    if (!modal || modal.dataset.ready === '1') return;
    modal.dataset.ready = '1';
    const body = document.getElementById('activityChangesBody');
    const title = document.getElementById('activityChangesTitle');
    const count = document.getElementById('activityChangesCount');
    const closeButton = document.getElementById('activityChangesClose');
    const close = () => { modal.classList.add('hidden'); modal.classList.remove('flex'); modal.setAttribute('aria-hidden', 'true'); document.body.classList.remove('overflow-hidden'); };
    const makeValue = (value, color) => {
        const box = document.createElement('div');
        box.className = 'min-w-0 rounded-xl border p-3 ' + (color === 'old' ? 'border-rose-100 bg-rose-50/60' : 'border-emerald-100 bg-emerald-50/60');
        const label = document.createElement('div');
        label.className = 'mb-1 text-[10px] font-bold uppercase tracking-wide ' + (color === 'old' ? 'text-rose-700' : 'text-emerald-700');
        label.textContent = color === 'old' ? 'Sebelum' : 'Sesudah';
        const text = document.createElement('div');
        text.className = 'whitespace-pre-wrap break-words text-sm text-slate-700';
        text.textContent = value;
        box.append(label, text);
        return box;
    };
    document.addEventListener('click', function (event) {
        const button = event.target.closest('.activity-change-open');
        if (!button) return;
        let changes = [];
        try { changes = JSON.parse(button.dataset.changes || '[]'); } catch (_) { return; }
        body.replaceChildren();
        title.textContent = button.dataset.title || 'Detail Semua Perubahan';
        count.textContent = changes.length + ' perubahan terdeteksi';
        changes.forEach(change => {
            const card = document.createElement('section');
            card.className = 'rounded-xl border border-slate-200 bg-white p-3 sm:p-4';
            const head = document.createElement('div');
            head.className = 'mb-3 flex flex-wrap items-center justify-between gap-2';
            const name = document.createElement('h4');
            name.className = 'text-sm font-bold text-slate-800';
            name.textContent = change.label || 'Field';
            const badge = document.createElement('span');
            badge.className = 'rounded-full px-2.5 py-1 text-[10px] font-bold ' + (change.type === 'Ditambahkan' ? 'bg-emerald-100 text-emerald-700' : (change.type === 'Dihapus' ? 'bg-rose-100 text-rose-700' : 'bg-blue-100 text-blue-700'));
            badge.textContent = change.type || 'Diubah';
            head.append(name, badge);
            const values = document.createElement('div');
            values.className = 'grid grid-cols-1 gap-2 sm:grid-cols-2';
            values.append(makeValue(change.old ?? '—', 'old'), makeValue(change.new ?? '—', 'new'));
            card.append(head, values);
            body.append(card);
        });
        modal.classList.remove('hidden'); modal.classList.add('flex'); modal.setAttribute('aria-hidden', 'false'); document.body.classList.add('overflow-hidden');
        closeButton.focus();
    });
    closeButton.addEventListener('click', close);
    modal.addEventListener('click', event => { if (event.target === modal) close(); });
    document.addEventListener('keydown', event => { if (event.key === 'Escape' && !modal.classList.contains('hidden')) close(); });
})();
</script>

@endsection