{{-- @include('partials.report-attachments', ['items' => $attachments]) --}}
@if($items->isEmpty())
    <p class="text-xs text-slate-400">Tidak ada foto.</p>
@else
    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
        @foreach($items as $att)
            <a href="{{ $att->url() }}" target="_blank" rel="noopener" class="block group">
                <img data-popup src="{{ $att->url() }}" alt="{{ $att->original_name }}" loading="lazy"
                     class="w-full h-28 object-cover rounded-xl border border-slate-200 group-hover:opacity-90">
                <span class="block text-[10px] text-slate-400 mt-1 truncate">{{ $att->original_name }}</span>
            </a>
        @endforeach
    </div>
@endif
