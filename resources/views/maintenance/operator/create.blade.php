@extends('layouts.app')
@section('title', 'Buat Laporan Kerusakan - Maintenance X')
@section('page_title', 'Buat Laporan Kerusakan')

@section('content')
<div class="mx-auto max-w-3xl space-y-5">
    <a href="{{ route('operator.reports.index') }}" class="text-sm font-semibold text-slate-500 hover:text-slate-800">← Kembali ke laporan saya</a>
    @if($errors->any()) <div class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800"><p class="mb-1 font-semibold">Periksa kembali isian berikut:</p><ul class="list-disc pl-5">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div> @endif
    @if(session('error')) <div class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800">{{ session('error') }}</div> @endif
    <form method="POST" action="{{ route('operator.reports.store') }}" class="space-y-5 rounded-2xl border border-slate-200 bg-white p-5 sm:p-7 shadow-sm">
        @csrf
        <div><h2 class="text-lg font-bold text-slate-900">Informasi Kerusakan</h2><p class="mt-1 text-sm text-slate-500">Isi berdasarkan kondisi yang diamati. Admin dan teknisi akan menindaklanjuti laporan ini.</p></div>
        <div><label class="mb-1.5 block text-sm font-semibold text-slate-700">Peralatan <span class="text-rose-600">*</span></label>
            <select name="equipment_id" required class="w-full rounded-xl border border-slate-300 px-3.5 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"><option value="">Pilih peralatan</option>@foreach($equipment as $item)<option value="{{ $item->id }}" @selected(old('equipment_id')==$item->id)>{{ $item->equipment_code }} — {{ $item->name }} ({{ $item->full_location ?: 'Lokasi belum diisi' }})</option>@endforeach</select>
        </div>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div><label class="mb-1.5 block text-sm font-semibold text-slate-700">Waktu kejadian <span class="text-rose-600">*</span></label><input type="datetime-local" name="incident_at" max="{{ now()->format('Y-m-d\TH:i') }}" value="{{ old('incident_at') }}" required class="w-full rounded-xl border border-slate-300 px-3 py-3 text-sm"></div>
            <div><label class="mb-1.5 block text-sm font-semibold text-slate-700">Kondisi alat <span class="text-rose-600">*</span></label><select name="equipment_condition" required class="w-full rounded-xl border border-slate-300 px-3 py-3 text-sm"><option value="">Pilih kondisi</option><option value="RUNNING" @selected(old('equipment_condition')==='RUNNING')>Masih beroperasi</option><option value="DEGRADED" @selected(old('equipment_condition')==='DEGRADED')>Beroperasi tidak normal</option><option value="STOPPED" @selected(old('equipment_condition')==='STOPPED')>Berhenti / tidak beroperasi</option></select></div>
        </div>
        <div><label class="mb-1.5 block text-sm font-semibold text-slate-700">Prioritas <span class="text-rose-600">*</span></label><select name="priority" required class="w-full rounded-xl border border-slate-300 px-3 py-3 text-sm"><option value="LOW" @selected(old('priority')==='LOW')>Rendah</option><option value="MEDIUM" @selected(old('priority','MEDIUM')==='MEDIUM')>Sedang</option><option value="HIGH" @selected(old('priority')==='HIGH')>Tinggi</option><option value="CRITICAL" @selected(old('priority')==='CRITICAL')>Kritis / segera ditangani</option></select></div>
        <div><label class="mb-1.5 block text-sm font-semibold text-slate-700">Deskripsi masalah <span class="text-rose-600">*</span></label><textarea name="description" rows="5" minlength="10" maxlength="5000" required placeholder="Jelaskan gejala, suara tidak normal, kebocoran, kode error, atau kondisi yang terlihat..." class="w-full rounded-xl border border-slate-300 px-3.5 py-3 text-sm">{{ old('description') }}</textarea><p class="mt-1 text-xs text-slate-400">Minimal 10 karakter. Hindari menebak penyebab teknis jika belum diperiksa.</p></div>
        <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:justify-end"><a href="{{ route('operator.reports.index') }}" class="inline-flex min-h-11 items-center justify-center rounded-xl border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-600">Batal</a><button class="inline-flex min-h-11 items-center justify-center rounded-xl bg-blue-600 px-5 py-2 text-sm font-semibold text-white hover:bg-blue-700">Kirim Laporan ke Admin</button></div>
    </form>
</div>
@endsection
