@extends('layouts.app')

@section('title', 'Detail Tiket #' . $ticket->ticket_number . ' - Maintenance X')

@section('page_title', 'Tiket')

@section('content')

<div class="space-y-6">

    {{-- =========================================================
         HEADER TICKET
         ========================================================= --}}
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200
                flex flex-col md:flex-row md:items-center justify-between gap-4">

        <div>

            <div class="flex items-center space-x-3">

                <span class="px-3 py-1 text-xs font-bold rounded-full uppercase
                             bg-blue-100 text-blue-800">
                    {{ $ticket->ticket_number }}
                </span>

                @php
                    $priorityClass = match ($ticket->priority) {
                        'urgent' => 'bg-red-100 text-red-700',
                        'high' => 'bg-orange-100 text-orange-700',
                        'medium' => 'bg-yellow-100 text-yellow-700',
                        'low' => 'bg-slate-100 text-slate-700',
                        default => 'bg-slate-100 text-slate-700',
                    };
                @endphp

                <span class="text-xs font-semibold px-2.5 py-1 rounded-full {{ $priorityClass }}">
                    Prioritas: {{ strtoupper($ticket->priority) }}
                </span>

            </div>

            <h1 class="text-2xl font-bold text-slate-900 mt-2">
                {{ $ticket->title }}
            </h1>

            <p class="text-sm text-slate-500 mt-1">
                Dilaporkan oleh
                <span class="font-semibold text-slate-700">
                    {{ $ticket->reporter->name ?? 'Pengguna' }}
                </span>
                pada
                {{ $ticket->created_at?->format('d M Y, H:i') }}
            </p>

        </div>


        {{-- STATUS --}}
        <div class="bg-slate-50 p-4 rounded-xl border border-slate-200 flex items-center space-x-4">

            <div>

                <p class="text-xs text-slate-500 font-semibold uppercase">
                    Status Saat Ini
                </p>

                <p class="text-lg font-bold text-blue-600 uppercase">
                    {{ \App\Support\Label::text($ticket->status) }}
                </p>

            </div>

        </div>

    </div>


    {{-- =========================================================
         MAIN GRID
         ========================================================= --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">


        {{-- =====================================================
             KOLOM KIRI
             ===================================================== --}}
        <div class="lg:col-span-2 space-y-6">


            {{-- =================================================
                 DETAIL PERANGKAT & MASALAH
                 ================================================= --}}
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 space-y-4">

                <h3 class="text-lg font-bold text-slate-800
                           border-b border-slate-100 pb-3">
                    Detail Perangkat & Masalah
                </h3>


                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">

                    <div>

                        <p class="text-slate-500">
                            Perangkat
                        </p>

                        <p class="font-semibold text-slate-800">
                            {{ $ticket->device->name ?? 'Dihapus' }}

                            <span class="text-slate-500">
                                ({{ $ticket->device->asset_number ?? '-' }})
                            </span>
                        </p>

                    </div>


                    <div>

                        <p class="text-slate-500">
                            Lokasi
                        </p>

                        <p class="font-semibold text-slate-800">
                            {{ $ticket->device->location ?? '-' }}
                        </p>

                    </div>

                </div>


                {{-- DESKRIPSI --}}
                <div>

                    <p class="text-sm text-slate-500 mb-1">
                        Deskripsi Kerusakan:
                    </p>

                    <div class="p-4 bg-slate-50 rounded-xl text-slate-700
                                text-sm whitespace-pre-line border border-slate-100">
                        {{ $ticket->description }}
                    </div>

                </div>


                {{-- FOTO AWAL TICKET --}}
                @if($ticket->image_proof)

                    <div>

                        <p class="text-sm text-slate-500 mb-2">
                            Foto Bukti Kerusakan:
                        </p>

                        <a
                            href="{{ asset('storage/' . $ticket->image_proof) }}"
                            target="_blank"
                            class="inline-block"
                        >

                            <img data-popup
                                src="{{ asset('storage/' . $ticket->image_proof) }}"
                                alt="Bukti Kerusakan"
                                class="h-48 w-auto rounded-xl object-cover
                                       border border-slate-200
                                       hover:opacity-95 transition-opacity"
                            >

                        </a>

                    </div>

                @endif

            </div>


            {{-- =================================================
                 FORM LOG PERBAIKAN
                 ================================================= --}}
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 space-y-4">

                <h3 class="text-lg font-bold text-slate-800
                           border-b border-slate-100 pb-3">
                    Tambah Catatan Perbaikan (Log)
                </h3>


                <form
                    action="{{ route('tickets.addLog', $ticket->id) }}"
                    method="POST"
                    class="space-y-4"
                >

                    @csrf


                    {{-- TINDAKAN --}}
                    <div>

                        <label class="block text-sm font-semibold text-slate-700 mb-1">
                            Tindakan Perbaikan
                        </label>

                        <textarea
                            name="action_taken"
                            rows="3"
                            required
                            placeholder="Contoh: Mengganti RAM DDR4 8GB dan membersihkan kipas..."
                            class="w-full text-sm rounded-xl border-slate-300
                                   focus:border-blue-500 focus:ring-blue-500 shadow-sm"
                        ></textarea>

                    </div>


                    {{-- JENIS + BIAYA --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                        <div>

                            <label class="block text-sm font-semibold text-slate-700 mb-1">
                                Jenis Perbaikan
                            </label>

                            <select
                                name="maintenance_type"
                                class="w-full text-sm rounded-xl border-slate-300
                                       focus:border-blue-500 focus:ring-blue-500 shadow-sm"
                            >

                                <option value="corrective">
                                    Korektif (Perbaikan Kerusakan)
                                </option>

                                <option value="preventive">
                                    Preventif (Perawatan Rutin)
                                </option>

                            </select>

                        </div>


                        <div>

                            <label class="block text-sm font-semibold text-slate-700 mb-1">
                                Biaya Perbaikan (Rp)
                            </label>

                            <input
                                type="number"
                                name="cost"
                                min="0"
                                placeholder="0"
                                class="w-full text-sm rounded-xl border-slate-300
                                       focus:border-blue-500 focus:ring-blue-500 shadow-sm"
                            >

                        </div>

                    </div>


                    <button
                        type="submit"
                        class="px-4 py-2.5 text-sm font-semibold text-white
                               bg-slate-800 rounded-xl hover:bg-slate-900
                               transition-all shadow-sm"
                    >
                        Simpan Log Perbaikan
                    </button>

                </form>


                {{-- =================================================
                     RIWAYAT LOG
                     ================================================= --}}
                <div class="mt-6 space-y-3 pt-4 border-t border-slate-100">

                    <h4 class="text-sm font-bold text-slate-700">
                        Riwayat Perbaikan Fisik:
                    </h4>


                    @forelse($ticket->logs as $log)

                        <div class="p-3.5 bg-slate-50 rounded-xl
                                    border border-slate-200 text-sm space-y-1">

                            <div class="flex flex-col sm:flex-row sm:justify-between
                                        gap-1 font-semibold text-slate-800">

                                <span>
                                    {{ $log->technician->name ?? 'Teknisi' }}
                                </span>

                                <span class="text-xs text-slate-500 font-normal">
                                    {{ $log->completed_at
                                        ? $log->completed_at->format('d/m/Y H:i')
                                        : $log->created_at?->format('d/m/Y H:i')
                                    }}
                                </span>

                            </div>


                            <p class="text-slate-600">
                                {{ $log->action_taken }}
                            </p>


                            <div class="text-xs text-slate-500
                                        flex flex-col sm:flex-row
                                        sm:justify-between gap-1 pt-1">

                                <span>
                                    Tipe:
                                    <strong class="uppercase text-slate-700">
                                        {{ \App\Support\Label::text($log->maintenance_type) }}
                                    </strong>
                                </span>

                                <span>
                                    Biaya:
                                    <strong class="text-slate-700">
                                        Rp {{ number_format($log->cost ?? 0, 0, ',', '.') }}
                                    </strong>
                                </span>

                            </div>

                        </div>

                    @empty

                        <p class="text-sm text-slate-400 italic">
                            Belum ada tindakan perbaikan yang dicatat.
                        </p>

                    @endforelse

                </div>

            </div>


            {{-- =================================================
                 EVIDENCE GALLERY
                 ================================================= --}}
            @include('tickets.partials.evidence-gallery', [
                'ticket' => $ticket
            ])


        </div>


        {{-- =====================================================
             KOLOM KANAN
             ===================================================== --}}
        <div class="space-y-6">


            {{-- =================================================
                 UPDATE STATUS
                 ================================================= --}}
            <div class="bg-white p-6 rounded-2xl shadow-sm
                        border border-slate-200 space-y-4">

                <h3 class="text-lg font-bold text-slate-800
                           border-b border-slate-100 pb-3">
                    Aksi Tiket
                </h3>


                <form
                    action="{{ route('tickets.status', $ticket->id) }}"
                    method="POST"
                    class="space-y-4"
                >

                    @csrf
                    @method('PATCH')


                    <div>

                        <label class="block text-sm font-semibold text-slate-700 mb-1">
                            Ubah Status Tiket
                        </label>

                        <select
                            name="status"
                            class="w-full text-sm rounded-xl border-slate-300
                                   focus:border-blue-500 focus:ring-blue-500 shadow-sm"
                        >

                            <option
                                value="open"
                                {{ $ticket->status == 'open' ? 'selected' : '' }}
                            >
                                Terbuka
                            </option>

                            <option
                                value="in_progress"
                                {{ $ticket->status == 'in_progress' ? 'selected' : '' }}
                            >
                                Sedang Dikerjakan
                            </option>

                            <option
                                value="pending_sparepart"
                                {{ $ticket->status == 'pending_sparepart' ? 'selected' : '' }}
                            >
                                Menunggu Sparepart
                            </option>

                            <option
                                value="resolved"
                                {{ $ticket->status == 'resolved' ? 'selected' : '' }}
                            >
                                Resolved (Selesai)
                            </option>

                            <option
                                value="closed"
                                {{ $ticket->status == 'closed' ? 'selected' : '' }}
                            >
                                Closed
                            </option>

                            <option
                                value="cancelled"
                                {{ $ticket->status == 'cancelled' ? 'selected' : '' }}
                            >
                                Cancelled
                            </option>

                        </select>

                    </div>


                    <div>

                        <label class="block text-sm font-semibold text-slate-700 mb-1">
                            Catatan Perubahan
                        </label>

                        <input
                            type="text"
                            name="notes"
                            placeholder="Alasan perubahan status..."
                            class="w-full text-sm rounded-xl border-slate-300
                                   focus:border-blue-500 focus:ring-blue-500 shadow-sm"
                        >

                    </div>


                    <button
                        type="submit"
                        class="w-full py-2.5 text-sm font-semibold text-white
                               bg-blue-600 rounded-xl hover:bg-blue-700
                               transition-all shadow-md shadow-blue-500/20"
                    >
                        Perbarui Status
                    </button>

                </form>

            </div>


            {{-- =================================================
                 TIMELINE STATUS
                 ================================================= --}}
            <div class="bg-white p-6 rounded-2xl shadow-sm
                        border border-slate-200 space-y-4">

                <h3 class="text-lg font-bold text-slate-800
                           border-b border-slate-100 pb-3">
                    Tracking Status
                </h3>


                @if($ticket->statusHistories->count())

                    <div class="relative border-l-2 border-slate-200 ml-3 space-y-6">

                        @foreach($ticket->statusHistories as $history)

                            <div class="ml-4 relative">

                                <div
                                    class="absolute -left-[23px] top-1.5
                                           w-3 h-3 bg-blue-600 rounded-full
                                           border-2 border-white"
                                ></div>


                                <p class="text-xs text-slate-400">
                                    {{ $history->created_at?->format('d M Y, H:i') }}
                                </p>


                                <p class="text-sm font-bold text-slate-800
                                          uppercase mt-0.5">

                                    {{ str_replace('_', ' ', $history->new_status) }}

                                </p>


                                <p class="text-xs text-slate-600">
                                    Oleh:
                                    {{ $history->user->name ?? 'Sistem' }}
                                </p>


                                @if($history->notes)

                                    <p
                                        class="text-xs text-slate-500 italic mt-1
                                               bg-slate-50 p-2 rounded-lg
                                               border border-slate-100"
                                    >
                                        "{{ $history->notes }}"
                                    </p>

                                @endif

                            </div>

                        @endforeach

                    </div>

                @else

                    <p class="text-sm text-slate-400 italic">
                        Belum ada riwayat perubahan status.
                    </p>

                @endif

            </div>


        </div>

    </div>

</div>

@endsection

