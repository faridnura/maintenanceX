{{--
    Riwayat status laporan.
    @include('partials.report-timeline', ['histories' => $mr->statusHistories, 'noteVisible' => null])
    $noteVisible = null  -> semua catatan tampil (peran proses)
    $noteVisible = [...] -> catatan hanya untuk event tertentu (Operator)
--}}
<ol class="space-y-4">
    @forelse($histories as $h)
        <li class="flex gap-3">
            <span class="mt-1.5 w-2.5 h-2.5 rounded-full bg-blue-500 shrink-0"></span>
            <div class="text-sm min-w-0">
                <p class="font-semibold text-slate-800">{{ \App\Services\MaintenanceWorkflow::label($h->to_status) }}
                    <span class="text-[11px] font-normal text-slate-400">&middot; {{ str_replace('_', ' ', $h->event) }}</span>
                </p>
                <p class="text-xs text-slate-400">{{ $h->user->username ?? 'Sistem' }} &middot; {{ optional($h->created_at)->format('d/m/Y H:i') }}</p>
                @if($h->note && ($noteVisible === null || in_array($h->event, $noteVisible, true)))
                    <p class="mt-1 text-slate-600 bg-slate-50 border border-slate-100 rounded-lg px-3 py-2 break-words whitespace-pre-line">{{ $h->note }}</p>
                @endif
            </div>
        </li>
    @empty
        <li class="text-xs text-slate-400">Belum ada riwayat.</li>
    @endforelse
</ol>
