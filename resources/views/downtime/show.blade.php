@extends('layouts.app')

@section('title', 'Rincian Downtime')

@section('page_title', 'Detail Downtime')

@section('content')

<div class="downtime-page">

    {{-- HEADER --}}
    <div class="downtime-header">

        <div class="downtime-header-left">

            <a
                href="{{ route('downtime.index') }}"
                class="btn-back"
            >
                <span class="back-icon">←</span>
                <span>Kembali</span>
            </a>

            <div>
                <h1>Rincian Downtime</h1>

                <p>
                    Lihat informasi lengkap catatan downtime ini.
                </p>
            </div>

        </div>

        <a
            href="{{ route('downtime.edit', $downtime->id) }}"
            class="btn-primary"
        >
            Ubah Downtime
        </a>

    </div>


    {{-- SUCCESS MESSAGE --}}
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif


    {{-- ERROR MESSAGE --}}
    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif


    {{-- DETAIL CARD --}}
    <div class="downtime-detail-card">

        <div class="downtime-detail-header">

            <div>
                <h2>Informasi Downtime</h2>

                <p>
                    Informasi lengkap downtime peralatan.
                </p>
            </div>

            <span
                class="status-badge status-{{ strtolower($downtime->status) }}"
            >
                {{ \App\Support\Label::text($downtime->status) }}
            </span>

        </div>


        <div class="downtime-detail-body">

            {{-- EQUIPMENT --}}
            <div class="detail-section">

                <h3>Informasi Peralatan</h3>

                <div class="detail-grid">

                    <div class="detail-item">

                        <span class="detail-label">
                            Kode Peralatan
                        </span>

                        <strong class="detail-value">
                            {{ $downtime->equipment->equipment_code ?? '-' }}
                        </strong>

                    </div>


                    <div class="detail-item">

                        <span class="detail-label">
                            Nama Peralatan
                        </span>

                        <strong class="detail-value">
                            {{ $downtime->equipment->name ?? '-' }}
                        </strong>

                    </div>


                    <div class="detail-item">

                        <span class="detail-label">
                            Lokasi
                        </span>

                        <strong class="detail-value">
                            {{ $downtime->equipment->location ?? '-' }}
                        </strong>

                    </div>


                    <div class="detail-item">

                        <span class="detail-label">
                            Status Peralatan
                        </span>

                        <strong class="detail-value">
                            {{ $downtime->equipment->status ?? '-' }}
                        </strong>

                    </div>

                </div>

            </div>


            {{-- DOWNTIME --}}
            <div class="detail-section">

                <h3>Informasi Downtime</h3>

                <div class="detail-grid">

                    {{-- STARTED AT --}}
                    <div class="detail-item">

                        <span class="detail-label">
                            Mulai Downtime
                        </span>

                        <strong class="detail-value">

                            @if ($downtime->started_at)

                                {{ \Carbon\Carbon::parse(
                                    $downtime->started_at
                                )->format('d M Y, H:i') }}

                            @else

                                -

                            @endif

                        </strong>

                    </div>


                    {{-- ENDED AT --}}
                    <div class="detail-item">

                        <span class="detail-label">
                            Selesai Downtime
                        </span>

                        <strong class="detail-value">

                            @if ($downtime->ended_at)

                                {{ \Carbon\Carbon::parse(
                                    $downtime->ended_at
                                )->format('d M Y, H:i') }}

                            @else

                                Still Down

                            @endif

                        </strong>

                    </div>


                    {{-- DURATION --}}
                    <div class="detail-item">

                        <span class="detail-label">
                            Duration
                        </span>

                        <strong class="detail-value">

                            @if ($downtime->started_at)

                                @if ($downtime->ended_at)

                                    {{ \Carbon\Carbon::parse(
                                        $downtime->started_at
                                    )->diffForHumans(
                                        \Carbon\Carbon::parse(
                                            $downtime->ended_at
                                        ),
                                        true
                                    ) }}

                                @else

                                    {{ \Carbon\Carbon::parse(
                                        $downtime->started_at
                                    )->diffForHumans(now(), true) }}

                                @endif

                            @else

                                -

                            @endif

                        </strong>

                    </div>


                    {{-- REASON --}}
                    <div class="detail-item">

                        <span class="detail-label">
                            Reason
                        </span>

                        <strong class="detail-value">
                            {{ $downtime->reason ?? '-' }}
                        </strong>

                    </div>

                </div>

            </div>


            {{-- DESCRIPTION --}}
            <div class="detail-section">

                <h3>Deskripsi</h3>

                <div class="description-box">

                    {{ $downtime->description ?: 'No description provided.' }}

                </div>

            </div>


            {{-- CREATED INFORMATION --}}
            <div class="detail-section">

                <h3>Record Information</h3>

                <div class="detail-grid">

                    <div class="detail-item">

                        <span class="detail-label">
                            Dibuat Oleh
                        </span>

                        <strong class="detail-value">
                            {{ $downtime->creator->username ?? '-' }}
                        </strong>

                    </div>


                    <div class="detail-item">

                        <span class="detail-label">
                            Dibuat Pada
                        </span>

                        <strong class="detail-value">

                            @if ($downtime->created_at)

                                {{ $downtime->created_at->format(
                                    'd M Y, H:i'
                                ) }}

                            @else

                                -

                            @endif

                        </strong>

                    </div>


                    <div class="detail-item">

                        <span class="detail-label">
                            Diperbarui Pada
                        </span>

                        <strong class="detail-value">

                            @if ($downtime->updated_at)

                                {{ $downtime->updated_at->format(
                                    'd M Y, H:i'
                                ) }}

                            @else

                                -

                            @endif

                        </strong>

                    </div>

                </div>

            </div>


            {{-- MAINTENANCE LINK --}}
            <div class="detail-section">

                <h3>Penanganan Maintenance</h3>

                <div class="detail-grid">

                    <div class="detail-item">
                        <span class="detail-label">Permintaan Perawatan</span>
                        <strong class="detail-value">
                            @if ($downtime->maintenanceRequest)
                                <a href="{{ route('maintenance.show', $downtime->maintenanceRequest) }}">
                                    Permintaan #{{ $downtime->maintenanceRequest->id }}
                                    ({{ str_replace('_', ' ', $downtime->maintenanceRequest->status) }})
                                </a>
                            @elseif ($downtime->status === 'ONGOING')
                                Belum ada.
                                <a href="{{ route('maintenance.index', ['equipment_id' => $downtime->equipment_id, 'open' => 1]) }}">
                                    Ajukan Permintaan Perawatan
                                </a>
                            @else
                                -
                            @endif
                        </strong>
                    </div>

                    <div class="detail-item">
                        <span class="detail-label">Work Order</span>
                        <strong class="detail-value">
                            @if ($downtime->maintenanceRequest && $downtime->maintenanceRequest->workOrder)
                                <a href="{{ route('work-orders.show', $downtime->maintenanceRequest->workOrder) }}">
                                    {{ $downtime->maintenanceRequest->workOrder->wo_number }}
                                    ({{ str_replace('_', ' ', $downtime->maintenanceRequest->workOrder->status) }})
                                </a>
                            @else
                                -
                            @endif
                        </strong>
                    </div>

                </div>

                @if ($downtime->status === 'ONGOING' && $downtime->maintenanceRequest)
                    <p class="detail-label" style="margin-top: 10px;">
                        Downtime akan selesai otomatis ketika Work Order berstatus Selesai.
                    </p>
                @endif

            </div>


            {{-- PENUGASAN & PENGERJAAN --}}
            <div class="detail-section">
                <h3>Penugasan &amp; Pengerjaan</h3>

                <div class="detail-grid">
                    @foreach ([
                        'Tahap'              => \App\Models\EquipmentDowntime::STAGE_LABELS[$downtime->stage] ?? '-',
                        'Tingkat kerusakan'  => \App\Models\EquipmentDowntime::SEVERITIES[$downtime->severity] ?? 'Belum diklasifikasi',
                        'Teknisi'            => $downtime->assignee?->username ?? 'Belum ditugaskan',
                        'Ditugaskan pada'    => $downtime->assigned_at?->format('d M Y H:i:s') ?? '-',
                        'Mulai dikerjakan'   => $downtime->work_started_at?->format('d M Y H:i:s') ?? '-',
                        'Durasi downtime'    => $downtime->duration,
                        'Durasi pengerjaan'  => $downtime->repair_duration ?? '-',
                    ] as $label => $value)
                        <div class="detail-item">
                            <span class="detail-label">{{ $label }}</span>
                            <strong class="detail-value">{{ $value }}</strong>
                        </div>
                    @endforeach
                </div>

                @if ($canAssign)
                    <form action="{{ route('downtime.assign', $downtime) }}" method="POST"
                          style="margin-top:18px;display:flex;gap:10px;flex-wrap:wrap;align-items:center;">
                        @csrf
                        @method('PATCH')
                        <select name="assigned_to" required class="form-control" style="max-width:260px;">
                            <option value="">-- Pilih teknisi --</option>
                            @foreach ($technicians as $tech)
                                <option value="{{ $tech->id }}" @selected((int) $downtime->assigned_to === (int) $tech->id)>{{ $tech->username }} ({{ $tech->role }})</option>
                            @endforeach
                        </select>
                        <select name="severity" class="form-control" style="max-width:200px;">
                            <option value="">Tingkat: tetap</option>
                            @foreach (\App\Models\EquipmentDowntime::SEVERITIES as $key => $lab)
                                <option value="{{ $key }}" @selected($downtime->severity === $key)>{{ $lab }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="btn-primary">{{ $downtime->assigned_to ? 'Ganti Teknisi' : 'Tugaskan' }}</button>
                    </form>
                @endif

                @if ($canStart)
                    <form action="{{ route('downtime.start', $downtime) }}" method="POST" style="margin-top:14px;">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn-success"
                                onclick="return confirm('Mulai pengerjaan sekarang? Waktu mulai akan tercatat otomatis.')">
                            Mulai Pengerjaan
                        </button>
                    </form>
                @endif
            </div>


            {{-- ACTION --}}
            <div class="detail-actions">

                <a
                    href="{{ route('downtime.index') }}"
                    class="btn-secondary"
                >
                    Kembali ke Downtime
                </a>


                {{-- EDIT --}}
                <a
                    href="{{ route('downtime.edit', $downtime) }}"
                    class="btn-primary"
                >
                    Ubah Downtime
                </a>


                {{-- COMPLETE --}}
                @if ($downtime->status === 'ONGOING')

                    <form
                        action="{{ route('downtime.complete', $downtime) }}"
                        method="POST"
                        style="display: inline;"
                    >

                        @csrf
                        @method('PATCH')

                        <button
                            type="submit"
                            class="btn-success"
                            onclick="return confirm('Apakah kamu yakin ingin menyelesaikan downtime ini?')"
                        >
                            Selesaikan Downtime
                        </button>

                    </form>

                @endif


                {{-- DELETE --}}
                <form
                    action="{{ route('downtime.destroy', $downtime) }}"
                    method="POST"
                    style="display: inline;"
                >

                    @csrf
                    @method('DELETE')

                    <button
                        type="submit"
                        class="btn-danger"
                        onclick="return confirm('Apakah kamu yakin ingin menghapus downtime ini?')"
                    >
                        Hapus
                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

@endsection


@push('styles')

<link
    rel="stylesheet"
    href="{{ asset('css/downtime.css') }}"
>

<style>

    /* ===== Kartu detail ===== */
    .downtime-detail-card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.06);
        overflow: hidden;
    }

    .downtime-detail-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        padding: 20px 24px;
        background: #f8fafc;
        border-bottom: 1px solid #e5e7eb;
    }

    .downtime-detail-header h2 {
        margin: 0;
        font-size: 18px;
        font-weight: 700;
        color: #0f172a;
    }

    .downtime-detail-header p {
        margin: 4px 0 0;
        font-size: 13px;
        color: #64748b;
    }

    .downtime-detail-body {
        padding: 4px 24px 24px;
    }

    .detail-section {
        padding: 20px 0;
        border-bottom: 1px solid #eef2f7;
    }

    .detail-section h3 {
        margin: 0 0 14px;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: #64748b;
    }

    .detail-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px 24px;
    }

    .detail-item {
        display: flex;
        flex-direction: column;
        gap: 4px;
        min-width: 0;
    }

    .detail-label {
        font-size: 12px;
        color: #94a3b8;
    }

    .detail-value {
        font-size: 14px;
        font-weight: 600;
        color: #0f172a;
        overflow-wrap: anywhere;
    }

    .description-box {
        padding: 12px 14px;
        background: #f8fafc;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        font-size: 14px;
        color: #334155;
        white-space: pre-line;
        overflow-wrap: anywhere;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        padding: 6px 12px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
    }

    .status-ongoing {
        background: #fef3c7;
        color: #92400e;
    }

    .status-completed {
        background: #dcfce7;
        color: #166534;
    }

    .alert {
        margin-bottom: 20px;
        padding: 14px 16px;
        border-radius: 10px;
    }

    .alert-success {
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
        color: #065f46;
    }

    .alert-danger {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #991b1b;
    }

    .btn-success,
    .btn-danger {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: none;
        border-radius: 10px;
        padding: 11px 18px;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: 0.2s;
    }

    .btn-success {
        background: #16a34a;
        color: #ffffff;
    }

    .btn-success:hover {
        background: #15803d;
    }

    .btn-danger {
        background: #dc2626;
        color: #ffffff;
    }

    .btn-danger:hover {
        background: #b91c1c;
    }

    .detail-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 30px;
        padding-top: 20px;
        border-top: 1px solid #e5e7eb;
    }

    .detail-actions form {
        margin: 0;
    }

    @media (max-width: 768px) {

        .detail-actions {
            flex-direction: column;
            align-items: stretch;
        }

        .detail-actions a,
        .detail-actions button {
            width: 100%;
            box-sizing: border-box;
        }

    }

</style>

@endpush


@push('scripts')

<script
    src="{{ asset('js/downtime.js') }}"
></script>

@endpush