{{-- Ajakan mengaktifkan push di semua halaman (kecuali Notifikasi). Disembunyikan sampai firebase-push.js memutuskan perlu tampil
     (belum aktif, perangkat mendukung, belum ditutup dalam 7 hari). Izin tetap diminta lewat KLIK tombol. --}}
<div id="pushBanner" class="hidden mb-4 bg-blue-50 border border-blue-200 rounded-2xl p-4" role="region" aria-label="Aktifkan notifikasi">
    <div class="flex flex-col sm:flex-row sm:items-center gap-3">
        <div class="flex items-start gap-3 min-w-0 flex-1">
            <span class="text-xl leading-none" aria-hidden="true">&#128276;</span>
            <p id="pushBannerText" class="text-sm text-blue-900"></p>
        </div>
        <div class="flex gap-2 flex-shrink-0">
            <button type="button" id="pushBannerEnable"
                    class="hidden min-h-[44px] px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold">
                Aktifkan Notifikasi
            </button>
            <button type="button" id="pushBannerDismiss"
                    class="min-h-[44px] px-4 py-2 rounded-xl border border-blue-200 text-blue-800 text-sm hover:bg-blue-100">
                Nanti saja
            </button>
        </div>
    </div>
</div>
