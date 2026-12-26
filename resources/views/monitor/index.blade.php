<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta http-equiv="refresh" content="30">
<title>Monitor Maintenance</title>
<style>
body{margin:0;padding:2vw;background:#0b1220;color:#e8eef8;font:clamp(14px,1.2vw,26px) system-ui,sans-serif}
header{display:flex;justify-content:space-between;align-items:center;gap:1em}
h1{margin:0;font-size:2em}h2{font-size:1.3em}
button{font:inherit;padding:.4em 1em;border-radius:.5em;border:0;background:#2563eb;color:#fff;cursor:pointer}
.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,28em),1fr));gap:2vw}
.item{background:#162033;border-radius:.7em;padding:.8em 1em;margin-bottom:.7em;display:flex;justify-content:space-between;gap:1em}
.down{border-left:.4em solid #f43f5e}.open{border-left:.4em solid #f59e0b}
small{display:block;color:#9fb0c8}b.time{font-variant-numeric:tabular-nums;color:#fda4af;white-space:nowrap}
</style>
</head>
<body>
<header>
    <h1>Monitor Maintenance</h1>
    <div><span id="clock"></span> <button type="button" onclick="document.documentElement.requestFullscreen()">Layar penuh</button></div>
</header>
<div class="grid">
    <section>
        <h2>Mesin berhenti ({{ $downtimes->count() }})</h2>
        @forelse($downtimes as $d)
            <div class="item down">
                <div>{{ $d->equipment->name ?? 'Peralatan' }}<small>{{ $d->reason }} {{ $d->assignee ? '· '.$d->assignee->name : '· Belum ditugaskan' }}</small></div>
                <b class="time" data-start="{{ $d->started_at?->timestamp }}">-</b>
            </div>
        @empty
            <p>Semua mesin berjalan.</p>
        @endforelse
    </section>
    <section>
        <h2>Tiket aktif ({{ $tickets->count() }})</h2>
        @forelse($tickets as $t)
            <div class="item open">
                <div>{{ $t->title ?? $t->ticket_number ?? 'Tiket #'.$t->id }}<small>{{ $t->device->name ?? '' }} · {{ $t->technician->name ?? 'Belum ada teknisi' }}</small></div>
                <span>{{ ['open' => 'Menunggu', 'in_progress' => 'Dikerjakan', 'pending_sparepart' => 'Tunggu sparepart'][$t->status] ?? $t->status }}</span>
            </div>
        @empty
            <p>Tidak ada tiket aktif.</p>
        @endforelse
    </section>
</div>
<script>
function tick() {
    const now = Date.now() / 1000, pad = n => String(n).padStart(2, '0');
    document.getElementById('clock').textContent = new Date().toLocaleTimeString('id-ID');
    document.querySelectorAll('[data-start]').forEach(el => {
        if (!el.dataset.start) return;
        const s = Math.max(0, Math.floor(now - el.dataset.start));
        el.textContent = pad(Math.floor(s / 3600)) + ':' + pad(Math.floor(s / 60) % 60) + ':' + pad(s % 60);
    });
}
tick(); setInterval(tick, 1000);
</script>
</body>
</html>
