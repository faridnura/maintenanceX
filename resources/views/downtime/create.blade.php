
@extends('layouts.app')

@section('title', 'Lapor Downtime Peralatan')

@section('page_title', 'Lapor Downtime')

@section('content')

<div class="downtime-page">

    {{-- Breadcrumb --}}
    <nav class="downtime-breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('downtime.index') }}">Downtime Peralatan</a>
        <span>/</span>
        <span class="current">Buat Baru</span>
    </nav>

    {{-- Page Header --}}
    <header class="downtime-header">
        <div class="downtime-header-left">

            <div class="downtime-page-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path d="M12 9v4m0 4h.01M10.3 3.9 2 18a2 2 0 0 0 1.7 3h16.6a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z"
                          stroke-width="1.8"
                          stroke-linecap="round"
                          stroke-linejoin="round"/>
                </svg>
            </div>

            <div class="downtime-heading-text">
                <h1>Lapor Downtime</h1>
                <p>Catat gangguan dan waktu berhentinya operasional peralatan.</p>
            </div>

        </div>

        <a href="{{ route('downtime.index') }}" class="btn-back">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path d="m15 18-6-6 6-6"
                      stroke-width="2"
                      stroke-linecap="round"
                      stroke-linejoin="round"/>
            </svg>
            <span>Kembali ke Downtime</span>
        </a>
    </header>

    {{-- Validation Summary --}}
    @if ($errors->any())
        <div class="downtime-alert" role="alert">
            <div class="downtime-alert-icon">!</div>
            <div>
                <h2>Periksa kembali isian Anda</h2>
                <p>Periksa kembali informasi berikut sebelum menyimpan data.</p>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    {{-- Form Card --}}
    <section class="downtime-form-card">

        <div class="downtime-form-header">
            <div class="downtime-section-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path d="M4 5h16v14H4zM8 9h8m-8 4h5"
                          stroke-width="1.8"
                          stroke-linecap="round"
                          stroke-linejoin="round"/>
                </svg>
            </div>

            <div>
                <h2>Informasi Downtime</h2>
                <p>Laporkan mesin yang berhenti. Teknisi dapat langsung ditugaskan.</p>
            </div>
        </div>

        <form
            action="{{ route('downtime.store') }}"
            method="POST"
            id="downtimeForm"
            class="downtime-form"
        >
            @csrf

            {{-- Equipment --}}
            <div class="form-group">
                <label for="equipment_id">Peralatan <span class="required">*</span></label>
                <select name="equipment_id" id="equipment_id" class="form-control @error('equipment_id') is-invalid @enderror" required>
                    <option value="">-- Pilih peralatan --</option>
                    @foreach ($equipments as $eq)
                        <option value="{{ $eq->id }}" @selected(old('equipment_id') == $eq->id)>
                            {{ $eq->equipment_code }} — {{ $eq->name }}{{ $eq->full_location ? ' (' . $eq->full_location . ')' : '' }}
                        </option>
                    @endforeach
                </select>
                @error('equipment_id')<span class="form-error">{{ $message }}</span>@enderror
            </div>

            <div class="form-row">
                {{-- Waktu mulai --}}
                <div class="form-group">
                    <label for="started_at">Waktu Mesin Berhenti <span class="required">*</span></label>
                    <input type="datetime-local" name="started_at" id="started_at"
                           class="form-control @error('started_at') is-invalid @enderror"
                           value="{{ old('started_at', now()->format('Y-m-d\TH:i')) }}" required>
                    @error('started_at')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                {{-- Tingkat kerusakan --}}
                <div class="form-group">
                    <label for="severity">Tingkat Kerusakan <span class="required">*</span></label>
                    <select name="severity" id="severity" class="form-control @error('severity') is-invalid @enderror" required>
                        <option value="">-- Pilih tingkat --</option>
                        <option value="MINOR" @selected(old('severity') === 'MINOR')>Minor — Ringan</option>
                        <option value="MODERATE" @selected(old('severity') === 'MODERATE')>Moderate — Sedang</option>
                        <option value="MAJOR" @selected(old('severity') === 'MAJOR')>Major — Berat, perlu prioritas</option>
                    </select>
                    @error('severity')<span class="form-error">{{ $message }}</span>@enderror
                </div>
            </div>

            {{-- Penyebab --}}
            <div class="form-group">
                <label for="reason">Penyebab / Gejala <span class="required">*</span></label>
                <input type="text" name="reason" id="reason" maxlength="255"
                       class="form-control @error('reason') is-invalid @enderror"
                       value="{{ old('reason') }}" placeholder="Contoh: motor panas dan berhenti sendiri" required>
                @error('reason')<span class="form-error">{{ $message }}</span>@enderror
            </div>

            {{-- Keterangan --}}
            <div class="form-group">
                <label for="description">Keterangan Tambahan</label>
                <textarea name="description" id="description" rows="3"
                          class="form-control form-textarea @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                @error('description')<span class="form-error">{{ $message }}</span>@enderror
            </div>

            {{-- Penugasan langsung --}}
            <div class="form-group">
                <label for="assigned_to">Tugaskan ke Teknisi (opsional)</label>
                <select name="assigned_to" id="assigned_to" class="form-control @error('assigned_to') is-invalid @enderror">
                    <option value="">-- Belum ditugaskan (Admin/Supervisor akan menugaskan) --</option>
                    @foreach ($technicians as $tech)
                        <option value="{{ $tech->id }}" @selected(old('assigned_to') == $tech->id)>{{ $tech->username }} ({{ $tech->role }})</option>
                    @endforeach
                </select>
                @error('assigned_to')<span class="form-error">{{ $message }}</span>@enderror
            </div>

            {{-- Footer Actions --}}
            <div class="downtime-form-actions">
                <p class="required-note">
                    <span class="required">*</span> Wajib diisi
                </p>

                <div class="downtime-action-buttons">
                    <a href="{{ route('downtime.index') }}" class="btn-secondary">
                        Batal
                    </a>

                    <button
                        type="submit"
                        class="btn-primary"
                        id="submitDowntime"
                    >
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path d="m5 12 4 4L19 6"
                                  stroke-width="2"
                                  stroke-linecap="round"
                                  stroke-linejoin="round"/>
                        </svg>
                        <span id="submitDowntimeText">Laporkan Downtime</span>
                    </button>
                </div>
            </div>

        </form>
    </section>

    <p class="downtime-footer-note">
        Pastikan informasi yang dimasukkan sesuai dengan kondisi aktual peralatan.
    </p>

</div>

@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/downtime.css') }}">
@endpush
