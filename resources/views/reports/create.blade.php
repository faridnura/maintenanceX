@extends('layouts.app')

@section('title', 'Buat Laporan Kerusakan')
@section('page_title', 'Buat Laporan Kerusakan')

@section('content')
<div class="max-w-3xl space-y-6">
    <a href="{{ route('reports.index') }}" class="text-xs font-semibold text-slate-500 hover:text-slate-800">&larr; Kembali</a>

    <form method="POST" action="{{ route('reports.store') }}" enctype="multipart/form-data"
          class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-sm space-y-5"
          onsubmit="var b=this.querySelector('[type=submit]'); b.disabled=true; b.textContent='Mengirim...';">
        @csrf

        <p class="text-xs text-slate-500">Nomor laporan dibuat otomatis setelah laporan dikirim kepada Admin.</p>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1" for="equipment_id">Peralatan *</label>
            <select id="equipment_id" name="equipment_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
                <option value="">— Pilih peralatan —</option>
                @foreach($equipment as $eq)
                    <option value="{{ $eq->id }}" @selected((string) old('equipment_id', request('equipment_id')) === (string) $eq->id)>
                        {{ $eq->equipment_code }} — {{ $eq->name }}{{ $eq->full_location ? ' (' . $eq->full_location . ')' : '' }}
                    </option>
                @endforeach
            </select>
            @error('equipment_id')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1" for="incident_at">Tanggal & waktu kejadian *</label>
                <input id="incident_at" type="datetime-local" name="incident_at" required
                       value="{{ old('incident_at', now()->format('Y-m-d\TH:i')) }}" max="{{ now()->format('Y-m-d\TH:i') }}"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
                @error('incident_at')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1" for="priority">Prioritas / urgensi *</label>
                <select id="priority" name="priority" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
                    @foreach(['LOW' => 'Rendah', 'MEDIUM' => 'Sedang', 'HIGH' => 'Tinggi', 'CRITICAL' => 'Kritis'] as $k => $v)
                        <option value="{{ $k }}" @selected(old('priority', 'MEDIUM') === $k)>{{ $v }}</option>
                    @endforeach
                </select>
                @error('priority')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
            </div>
        </div>

        <fieldset>
            <legend class="block text-sm font-semibold text-slate-700 mb-1">Kondisi alat saat ini *</legend>
            <div class="flex flex-wrap gap-3">
                @foreach(['RUNNING' => 'Masih beroperasi', 'STOPPED' => 'Berhenti total'] as $k => $v)
                    <label class="inline-flex items-center gap-2 px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm min-h-[44px]">
                        <input type="radio" name="equipment_condition" value="{{ $k }}" required @checked(old('equipment_condition', 'RUNNING') === $k)>
                        {{ $v }}
                    </label>
                @endforeach
            </div>
            @error('equipment_condition')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
        </fieldset>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1" for="description">Deskripsi masalah / gejala *</label>
            <textarea id="description" name="description" rows="5" required minlength="10" maxlength="5000"
                      class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm"
                      placeholder="Jelaskan apa yang terjadi, suara/bau/getaran yang tidak normal, kapan mulai terjadi...">{{ old('description') }}</textarea>
            @error('description')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1" for="photos">Foto bukti kerusakan (opsional)</label>
            <input id="photos" type="file" name="photos[]" multiple accept="image/jpeg,image/png,image/webp"
                   class="block w-full text-sm text-slate-600 file:mr-3 file:px-3 file:py-2 file:rounded-lg file:border-0 file:bg-slate-100">
            <p class="text-[11px] text-slate-400 mt-1">Maksimal 5 foto (JPG/PNG/WEBP), masing-masing ≤ 4 MB.</p>
            @error('photos')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
            @error('photos.*')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
        </div>

        <div class="flex justify-end gap-2">
            <a href="{{ route('reports.index') }}" class="px-4 py-2.5 text-sm font-semibold text-slate-600 rounded-xl hover:bg-slate-100">Batal</a>
            <button type="submit" class="min-h-[44px] px-5 py-2.5 bg-blue-600 hover:bg-blue-700 disabled:opacity-60 text-white text-sm font-semibold rounded-xl">Kirim ke Admin</button>
        </div>
    </form>
</div>
@endsection
