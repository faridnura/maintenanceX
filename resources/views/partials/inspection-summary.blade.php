{{--
    Ringkasan hasil inspeksi + rincian ESTIMASI biaya (read-only).
    @include('partials.inspection-summary', ['inspection' => $inspection])
--}}
@php use App\Support\Money; $levels = \App\Models\MaintenanceInspection::DAMAGE_LEVELS; $recs = \App\Models\MaintenanceInspection::RECOMMENDATIONS; @endphp
<div class="space-y-4 text-sm">
    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div><dt class="text-xs text-slate-400">Teknisi</dt><dd class="text-slate-700">{{ $inspection->technician->username ?? '-' }}</dd></div>
        <div><dt class="text-xs text-slate-400">Tingkat kerusakan</dt><dd class="text-slate-700">{{ $levels[$inspection->damage_level] ?? '-' }}</dd></div>
        <div><dt class="text-xs text-slate-400">Rekomendasi</dt><dd class="text-slate-700">{{ $recs[$inspection->recommendation_type] ?? '-' }}</dd></div>
        <div><dt class="text-xs text-slate-400">Dikirim / revisi ke-</dt><dd class="text-slate-700">{{ optional($inspection->submitted_at)->format('d/m/Y H:i') ?? '-' }} / {{ $inspection->revision_no }}</dd></div>
    </dl>
    @foreach(['symptoms' => 'Gejala', 'root_cause' => 'Penyebab kerusakan', 'damaged_components' => 'Komponen rusak', 'recommended_action' => 'Tindakan yang direkomendasikan'] as $field => $label)
        @if($inspection->$field)
            <div>
                <span class="text-xs text-slate-400">{{ $label }}</span>
                <p class="mt-1 text-slate-600 bg-slate-50 border border-slate-100 rounded-xl p-3 whitespace-pre-line">{{ $inspection->$field }}</p>
            </div>
        @endif
    @endforeach

    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs text-slate-600">
            <thead class="text-slate-400 uppercase border-b border-slate-100">
                <tr><th class="py-2 pr-3">Sparepart</th><th class="py-2 pr-3 text-right">Jumlah</th><th class="py-2 pr-3 text-right">Harga satuan</th><th class="py-2 pr-3 text-right">Subtotal</th><th class="py-2">Harga</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($inspection->items as $item)
                    <tr>
                        <td class="py-2 pr-3">{{ $item->name }}</td>
                        <td class="py-2 pr-3 text-right">{{ $item->quantity }}</td>
                        <td class="py-2 pr-3 text-right">{{ Money::format($item->unit_price) }}</td>
                        <td class="py-2 pr-3 text-right">{{ Money::format($item->subtotal) }}</td>
                        <td class="py-2">
                            @if($item->price_verified)
                                <span class="px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 font-semibold">Terverifikasi katalog</span>
                            @else
                                <span class="px-2 py-0.5 rounded bg-amber-50 text-amber-700 font-semibold">Belum terverifikasi</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-3 text-slate-400">Tidak ada kebutuhan sparepart.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <dl class="space-y-1 border-t border-slate-100 pt-3">
        <div class="flex justify-between"><dt class="text-slate-500">Total sparepart (estimasi)</dt><dd>{{ Money::format($inspection->parts_total) }}</dd></div>
        <div class="flex justify-between"><dt class="text-slate-500">Jasa teknisi (estimasi)</dt><dd>{{ Money::format($inspection->labor_cost) }}</dd></div>
        <div class="flex justify-between"><dt class="text-slate-500">Biaya lain (estimasi){{ $inspection->other_cost_note ? ' — ' . $inspection->other_cost_note : '' }}</dt><dd>{{ Money::format($inspection->other_cost) }}</dd></div>
        <div class="flex justify-between font-bold text-slate-900 text-base"><dt>Total estimasi</dt><dd>{{ Money::format($inspection->total_estimate) }}</dd></div>
    </dl>

    @if($inspection->validated_at)
        <p class="text-xs text-emerald-700 bg-emerald-50 border border-emerald-200 rounded-xl p-3">
            Divalidasi oleh <b>{{ $inspection->validator->username ?? '-' }}</b> pada {{ $inspection->validated_at->format('d/m/Y H:i') }}
            @if($inspection->validation_note) — {{ $inspection->validation_note }} @endif
        </p>
    @endif
</div>
