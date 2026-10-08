<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pilih Presensi Siswa</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg:      #070b14;
            --surface: rgba(255,255,255,0.04);
            --border:  rgba(255,255,255,0.08);
            --border-hover: rgba(255,255,255,0.18);
            --text:    #f1f5f9;
            --muted:   #64748b;
            --masuk:   #10b981;
            --pulang:  #6366f1;
        }

        html, body {
            height: 100%;
            background: var(--bg);
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--text);
            overflow-x: hidden;
        }

        /* ── Ambient orbs ─────────────────────────── */
        .orbs {
            position: fixed; inset: 0; z-index: 0; pointer-events: none; overflow: hidden;
        }
        .orb {
            position: absolute; border-radius: 50%; filter: blur(120px); opacity: .35;
            animation: drift 18s ease-in-out infinite alternate;
        }
        .orb-1 { width: 600px; height: 600px; background: #10b981; top: -20%; left: -15%; animation-delay: 0s; }
        .orb-2 { width: 500px; height: 500px; background: #6366f1; bottom: -20%; right: -15%; animation-delay: -6s; }
        .orb-3 { width: 300px; height: 300px; background: #0ea5e9; top: 40%; left: 50%; animation-delay: -12s; }
        @keyframes drift {
            0%   { transform: translate(0, 0) scale(1); }
            100% { transform: translate(40px, 30px) scale(1.12); }
        }

        /* ── Grid pattern overlay ─────────────────── */
        .grid-overlay {
            position: fixed; inset: 0; z-index: 0; pointer-events: none;
            background-image:
                linear-gradient(rgba(255,255,255,.025) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,.025) 1px, transparent 1px);
            background-size: 60px 60px;
        }

        /* ── Layout ───────────────────────────────── */
        .page {
            position: relative; z-index: 10;
            min-height: 100vh;
            display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            padding: 40px 20px;
        }

        /* ── Top badge ────────────────────────────── */
        .school-badge {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 6px 16px;
            border-radius: 999px;
            background: var(--surface);
            border: 1px solid var(--border);
            font-size: .78rem; font-weight: 600; letter-spacing: .05em;
            color: var(--muted);
            margin-bottom: 36px;
            backdrop-filter: blur(12px);
        }
        .school-badge .dot {
            width: 6px; height: 6px; border-radius: 50%;
            background: #10b981;
            box-shadow: 0 0 8px #10b981;
            animation: pulse-dot 2s ease-in-out infinite;
        }
        @keyframes pulse-dot {
            0%,100% { opacity:1; } 50% { opacity:.4; }
        }

        /* ── Headline ─────────────────────────────── */
        .headline {
            text-align: center;
            margin-bottom: 14px;
        }
        .headline h1 {
            font-size: clamp(2rem, 5vw, 3.2rem);
            font-weight: 800;
            letter-spacing: -1.5px;
            line-height: 1.1;
            background: linear-gradient(135deg, #f1f5f9 30%, #94a3b8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .headline p {
            margin-top: 12px;
            font-size: 1rem;
            color: var(--muted);
            font-weight: 500;
        }

        /* ── Clock pill ───────────────────────────── */
        .clock-pill {
            display: inline-flex; align-items: center; gap: 10px;
            padding: 10px 20px;
            border-radius: 999px;
            background: var(--surface);
            border: 1px solid var(--border);
            backdrop-filter: blur(12px);
            margin-bottom: 52px;
            font-weight: 700; font-size: 1.1rem;
            color: #94a3b8;
        }
        .clock-pill .time { color: var(--text); font-size: 1.25rem; }

        /* ── Choice cards ─────────────────────────── */
        .cards-wrap {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 20px;
            width: 100%;
            max-width: 640px;
        }

        .choice-card {
            position: relative;
            text-decoration: none;
            color: var(--text);
            border-radius: 24px;
            padding: 36px 28px;
            background: var(--surface);
            border: 1px solid var(--border);
            backdrop-filter: blur(16px);
            transition: transform .35s cubic-bezier(.34,1.56,.64,1), border-color .3s, box-shadow .3s;
            overflow: hidden;
            cursor: pointer;
        }
        .choice-card::before {
            content: '';
            position: absolute; inset: 0;
            background: linear-gradient(135deg, var(--card-color-a), var(--card-color-b));
            opacity: 0;
            transition: opacity .35s ease;
            border-radius: inherit;
        }
        .choice-card:hover {
            transform: translateY(-10px) scale(1.02);
            border-color: var(--border-hover);
            box-shadow: 0 30px 60px rgba(0,0,0,.4), 0 0 0 1px var(--border-hover);
        }
        .choice-card:hover::before { opacity: .08; }

        .choice-card.masuk  { --card-color-a: #10b981; --card-color-b: #059669; }
        .choice-card.pulang { --card-color-a: #6366f1; --card-color-b: #4f46e5; }

        /* Glow ring behind icon */
        .card-icon-wrap {
            position: relative;
            width: 72px; height: 72px;
            margin-bottom: 24px;
        }
        .card-icon-wrap .glow {
            position: absolute; inset: -12px;
            border-radius: 50%;
            opacity: .25;
            filter: blur(18px);
            transition: opacity .35s;
        }
        .choice-card:hover .glow { opacity: .45; }

        .masuk  .card-icon-wrap .glow { background: #10b981; }
        .pulang .card-icon-wrap .glow { background: #6366f1; }

        .card-icon {
            width: 72px; height: 72px;
            border-radius: 20px;
            display: flex; align-items: center; justify-content: center;
            font-size: 2rem;
            position: relative; z-index: 1;
        }
        .masuk  .card-icon { background: linear-gradient(135deg, #10b981, #059669); }
        .pulang .card-icon { background: linear-gradient(135deg, #6366f1, #4f46e5); }

        .card-label {
            font-size: 1.45rem;
            font-weight: 800;
            letter-spacing: -.5px;
            margin-bottom: 6px;
        }
        .card-sub {
            font-size: .875rem;
            color: var(--muted);
            line-height: 1.5;
            font-weight: 500;
        }

        /* Arrow badge */
        .card-arrow {
            position: absolute;
            top: 28px; right: 28px;
            width: 36px; height: 36px;
            border-radius: 50%;
            background: var(--border);
            display: flex; align-items: center; justify-content: center;
            transition: background .3s, transform .3s;
        }
        .choice-card:hover .card-arrow {
            background: rgba(255,255,255,.12);
            transform: translate(3px,-3px);
        }

        /* ── Back link ────────────────────────────── */
        .back-link {
            margin-top: 44px;
            display: inline-flex; align-items: center; gap: 8px;
            color: var(--muted);
            text-decoration: none;
            font-weight: 600; font-size: .875rem;
            padding: 10px 20px;
            border-radius: 999px;
            border: 1px solid var(--border);
            background: var(--surface);
            backdrop-filter: blur(12px);
            transition: all .3s;
        }
        .back-link:hover {
            color: var(--text);
            border-color: var(--border-hover);
            transform: translateX(-4px);
        }

        /* ── Entrance animations ──────────────────── */
        .fade-up {
            opacity: 0;
            transform: translateY(24px);
            animation: fadeUp .7s cubic-bezier(.22,1,.36,1) forwards;
        }
        @keyframes fadeUp {
            to { opacity:1; transform:translateY(0); }
        }
        .delay-1 { animation-delay: .05s; }
        .delay-2 { animation-delay: .15s; }
        .delay-3 { animation-delay: .25s; }
        .delay-4 { animation-delay: .35s; }
        .delay-5 { animation-delay: .45s; }
        .delay-6 { animation-delay: .55s; }
    </style>
</head>
<body>

<div class="orbs">
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>
</div>
<div class="grid-overlay"></div>

<main class="page">

    <div class="school-badge fade-up delay-1">
        <span class="dot"></span>
        SISTEM PRESENSI DIGITAL
    </div>

    <div class="headline fade-up delay-2">
        <h1>Presensi Siswa</h1>
        <p>Pilih mode presensi, lalu tempel kartu RFID Anda.</p>
    </div>

    <div class="clock-pill fade-up delay-3">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
            <path d="M8 3.5a.5.5 0 0 0-1 0V9a.5.5 0 0 0 .252.434l3.5 2a.5.5 0 0 0 .496-.868L8 8.71V3.5z"/>
            <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zm7-8A7 7 0 1 1 1 8a7 7 0 0 1 14 0z"/>
        </svg>
        <span class="time" id="miniClock">00:00:00</span>
    </div>

    <div class="cards-wrap">
        <!-- MASUK -->
        <a href="<?= base_url('presensi_siswa/masuk') ?>" class="choice-card masuk fade-up delay-4" id="btn-masuk">
            <div class="card-arrow">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="white" viewBox="0 0 16 16">
                    <path fill-rule="evenodd" d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8z"/>
                </svg>
            </div>
            <div class="card-icon-wrap">
                <div class="glow"></div>
                <div class="card-icon">🚪</div>
            </div>
            <div class="card-label">Absen Masuk</div>
            <div class="card-sub">Tap saat baru tiba di sekolah pagi hari.</div>
        </a>

        <!-- PULANG -->
        <a href="<?= base_url('presensi_siswa/pulang') ?>" class="choice-card pulang fade-up delay-5" id="btn-pulang">
            <div class="card-arrow">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="white" viewBox="0 0 16 16">
                    <path fill-rule="evenodd" d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8z"/>
                </svg>
            </div>
            <div class="card-icon-wrap">
                <div class="glow"></div>
                <div class="card-icon">🏠</div>
            </div>
            <div class="card-label">Absen Pulang</div>
            <div class="card-sub">Tap saat hendak meninggalkan sekolah.</div>
        </a>
        <!-- SHOLAT -->
        <a href="<?= base_url('presensi_sholat') ?>" class="choice-card fade-up delay-6" style="--card-color-a: #f59e0b; --card-color-b: #d97706;">
            <div class="card-arrow">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="white" viewBox="0 0 16 16">
                    <path fill-rule="evenodd" d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8z"/>
                </svg>
            </div>
            <div class="card-icon-wrap">
                <div class="glow" style="background: #f59e0b;"></div>
                <div class="card-icon" style="background: linear-gradient(135deg, #f59e0b, #d97706);">🕌</div>
            </div>
            <div class="card-label">Absen Sholat Wajib</div>
            <div class="card-sub">Tap saat akan sholat berjamaah harian.</div>
        </a>

        <!-- KEGIATAN -->
        <a href="<?= base_url('presensi_kegiatan') ?>" class="choice-card fade-up delay-6" style="--card-color-a: #0ea5e9; --card-color-b: #0284c7;">
            <div class="card-arrow">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="white" viewBox="0 0 16 16">
                    <path fill-rule="evenodd" d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8z"/>
                </svg>
            </div>
            <div class="card-icon-wrap">
                <div class="glow" style="background: #0ea5e9;"></div>
                <div class="card-icon" style="background: linear-gradient(135deg, #0ea5e9, #0284c7);">📅</div>
            </div>
            <div class="card-label">Absen Kegiatan</div>
            <div class="card-sub">Tap untuk agenda mingguan/insidental.</div>
        </a>
    </div>

    <a href="<?= base_url('/') ?>" class="back-link fade-up delay-6">
        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" viewBox="0 0 16 16">
            <path fill-rule="evenodd" d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8z"/>
        </svg>
        Kembali ke Beranda
    </a>

</main>

<script>
function tickClock() {
    const n = new Date();
    document.getElementById('miniClock').textContent =
        n.getHours().toString().padStart(2,'0') + ':' +
        n.getMinutes().toString().padStart(2,'0') + ':' +
        n.getSeconds().toString().padStart(2,'0');
}
tickClock();
setInterval(tickClock, 1000);
</script>
</body>
</html>
