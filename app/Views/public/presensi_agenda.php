<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title><?= $type === 'sholat' ? 'Absensi Sholat Wajib' : 'Absensi Kegiatan' ?></title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

:root {
    --bg: #070b14;
    --surface: rgba(255,255,255,0.04);
    --surface-hover: rgba(255,255,255,0.07);
    --border: rgba(255,255,255,0.08);
    --border-hover: rgba(255,255,255,0.18);
    --text: #f1f5f9;
    --muted: #64748b;
    --green: #10b981;
    --amber: #f59e0b;
    --indigo: #6366f1;
    --radius-card: 20px;
}

html, body { min-height: 100%; background: var(--bg); font-family: 'Plus Jakarta Sans', sans-serif; color: var(--text); overflow-x: hidden; }

/* ── Ambient background ───────────────────── */
.orbs { position: fixed; inset: 0; z-index: 0; pointer-events: none; overflow: hidden; }
.orb { position: absolute; border-radius: 50%; filter: blur(130px); opacity: .28; animation: drift 20s ease-in-out infinite alternate; }
.orb-1 { width: 700px; height: 700px; background: #f59e0b; top: -25%; left: -20%; }
.orb-2 { width: 600px; height: 600px; background: #d97706; bottom: -25%; right: -20%; animation-delay: -8s; }
.orb-3 { width: 350px; height: 350px; background: #b45309; top: 35%; left: 40%; animation-delay: -15s; }
@keyframes drift { 0% { transform:translate(0,0) scale(1); } 100% { transform:translate(50px,40px) scale(1.1); } }

.grid-overlay {
    position: fixed; inset: 0; z-index: 0; pointer-events: none;
    background-image: linear-gradient(rgba(255,255,255,.02) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.02) 1px, transparent 1px);
    background-size: 64px 64px;
}

/* ── Toast ───────────────────────────────── */
.toast-wrap {
    position: fixed; top: 0; left: 0; right: 0; z-index: 1000;
    display: flex; justify-content: center;
    padding: 20px 16px 0; pointer-events: none;
}
.toast {
    display: inline-flex; align-items: center; gap: 14px;
    padding: 14px 22px; border-radius: 16px;
    font-weight: 700; font-size: 1.05rem; color: #fff;
    box-shadow: 0 24px 48px rgba(0,0,0,.35);
    animation: toastIn .5s cubic-bezier(.34,1.56,.64,1) forwards;
    max-width: 520px; width: 100%;
}
@keyframes toastIn { from { transform:translateY(-60px); opacity:0; } to { transform:translateY(0); opacity:1; } }
.toast-success { background: linear-gradient(135deg, #10b981, #059669); }
.toast-warning { background: linear-gradient(135deg, #f59e0b, #d97706); }
.toast-danger  { background: linear-gradient(135deg, #ef4444, #dc2626); }
.toast-info    { background: linear-gradient(135deg, #6366f1, #4f46e5); }

.topbar {
    position: relative; z-index: 10;
    display: flex; align-items: center; justify-content: space-between;
    padding: 18px 28px;
    border-bottom: 1px solid var(--border);
    background: rgba(7,11,20,.75);
    backdrop-filter: blur(20px);
}
.topbar-brand { font-weight: 800; font-size: 1rem; letter-spacing: -.3px; }
.topbar-sub   { font-size: .78rem; color: var(--muted); font-weight: 500; margin-top: 2px; }

.mode-badge {
    display: inline-flex; align-items: center; gap: 7px;
    padding: 7px 16px; border-radius: 999px;
    font-weight: 700; font-size: .8rem; letter-spacing: .05em; text-transform: uppercase;
    background: rgba(245,158,11,.15); color: #fbbf24; border: 1px solid rgba(245,158,11,.25);
}

.btn-back-top {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 8px 16px; border-radius: 999px;
    border: 1px solid var(--border); background: var(--surface);
    color: var(--muted); text-decoration: none; font-weight: 600; font-size: .8rem;
    transition: all .25s;
}
.btn-back-top:hover { color: var(--text); border-color: var(--border-hover); background: var(--surface-hover); }

/* ── Layout Split ───────────────────────── */
.layout-split {
    position: relative; z-index: 10;
    display: flex; flex-direction: row; align-items: stretch;
    height: calc(100vh - 75px);
    overflow: hidden;
}
.layout-left {
    flex: 0 0 380px;
    border-right: 1px solid var(--border);
    background: rgba(7,11,20,.4); backdrop-filter: blur(10px);
    display: flex; flex-direction: column; align-items: center; justify-content: center;
    padding: 24px;
}
.layout-right {
    flex: 1;
    display: flex; flex-direction: column;
    overflow-y: auto;
    padding-top: 24px;
    position: relative;
}

@media (max-width: 992px) {
    .layout-split { flex-direction: column; height: auto; overflow: visible; }
    .layout-left { flex: none; border-right: none; border-bottom: 1px solid var(--border); padding: 40px 20px; }
    .layout-right { overflow-y: visible; padding-top: 24px; }
}

/* ── Hero / Clock ────────────────────────── */
.hero { display: flex; flex-direction: column; align-items: center; text-align: center; width: 100%; }
.clock-block {
    background: var(--surface); border: 1px solid var(--border); border-radius: 28px;
    padding: 22px 30px; backdrop-filter: blur(16px); box-shadow: 0 12px 40px rgba(0,0,0,.25); margin-bottom: 16px; width: 100%;
}
.clock-digits {
    font-size: clamp(2.5rem, 6vw, 3.8rem); font-weight: 800; letter-spacing: -3px; line-height: 1;
    background: linear-gradient(135deg, #fef3c7 0%, #f59e0b 100%);
    -webkit-background-clip: text; -webkit-text-fill-color: transparent;
}
.clock-date { margin-top: 8px; font-size: .9rem; font-weight: 600; color: var(--muted); }
.blink { animation: blink 1.4s ease-in-out infinite; display: inline-block; }
@keyframes blink { 0%,100%{opacity:1;} 50%{opacity:.2;} }

.scan-hint {
    display: inline-flex; align-items: center; gap: 8px; padding: 10px 20px;
    border-radius: 999px; background: var(--surface); border: 1px solid var(--border);
    backdrop-filter: blur(10px); font-size: .85rem; font-weight: 600; color: var(--muted);
    transition: all .25s cubic-bezier(.34,1.56,.64,1);
}
.scan-dot {
    width: 8px; height: 8px; border-radius: 50%;
    background: var(--amber); box-shadow: 0 0 0 0 rgba(245,158,11,.5);
    animation: sonar 1.8s ease-out infinite;
    transition: all .2s;
}
@keyframes sonar { 0%{box-shadow:0 0 0 0 rgba(245,158,11,.5);} 70%{box-shadow:0 0 0 10px rgba(245,158,11,0);} 100%{box-shadow:0 0 0 0 rgba(245,158,11,0);} }

/* ── Status Animasi Scan Hint (Loading, Success, Error) ── */
.scan-hint.is-loading {
    background: rgba(245, 158, 11, 0.22) !important;
    border-color: rgba(245, 158, 11, 0.75) !important;
    box-shadow: 0 0 25px rgba(245, 158, 11, 0.45), inset 0 0 12px rgba(245, 158, 11, 0.2) !important;
    color: #fde68a !important;
    transform: scale(1.05);
}
.scan-hint.is-loading .scan-dot {
    background: #f59e0b !important;
    box-shadow: 0 0 0 0 rgba(245, 158, 11, 0.8) !important;
    animation: radarRippleAgenda 0.65s ease-out infinite !important;
}
@keyframes radarRippleAgenda {
    0% { box-shadow: 0 0 0 0 rgba(245, 158, 11, 0.8); }
    70% { box-shadow: 0 0 0 16px rgba(245, 158, 11, 0); }
    100% { box-shadow: 0 0 0 0 rgba(245, 158, 11, 0); }
}

.scan-hint.is-success {
    background: rgba(16, 185, 129, 0.22) !important;
    border-color: rgba(16, 185, 129, 0.75) !important;
    box-shadow: 0 0 25px rgba(16, 185, 129, 0.45) !important;
    color: #6ee7b7 !important;
    transform: scale(1.05);
}
.scan-hint.is-error {
    background: rgba(239, 68, 68, 0.22) !important;
    border-color: rgba(239, 68, 68, 0.75) !important;
    box-shadow: 0 0 25px rgba(239, 68, 68, 0.45) !important;
    color: #fca5a5 !important;
}
.scan-spinner {
    width: 12px; height: 12px;
    border: 2px solid rgba(255,255,255,0.25);
    border-top-color: currentColor;
    border-radius: 50%;
    animation: spin 0.6s linear infinite;
    display: inline-block;
}
@keyframes spin { to { transform: rotate(360deg); } }

.agenda-title {
    font-size: 1.1rem; font-weight: 800; color: #fbbf24; margin-bottom: 4px;
}
.agenda-time {
    font-size: 0.85rem; color: var(--muted); margin-bottom: 16px;
}

/* ── Tab strip ───────────────────────────── */
.tab-strip {
    position: sticky; top: 0; z-index: 20;
    display: flex; align-items: center; justify-content: space-between;
    padding: 0 24px 16px; margin-bottom: 4px; gap: 12px; flex-wrap: wrap;
    background: linear-gradient(180deg, rgba(7,11,20,1) 0%, rgba(7,11,20,0.8) 60%, transparent 100%);
}
.tabs {
    display: flex; gap: 4px; background: var(--surface); border: 1px solid var(--border);
    border-radius: 14px; padding: 4px; backdrop-filter: blur(10px);
}
.tab-btn {
    display: inline-flex; align-items: center; gap: 8px; padding: 9px 18px; border-radius: 10px;
    border: none; cursor: pointer; font-family: inherit; font-size: .875rem; font-weight: 700;
    color: var(--muted); background: transparent; transition: all .25s ease;
}
.tab-btn .tab-count {
    display: inline-flex; align-items: center; justify-content: center; min-width: 22px; height: 22px; padding: 0 6px;
    border-radius: 999px; font-size: .72rem; font-weight: 800;
    background: rgba(255,255,255,.08); color: var(--muted); transition: all .25s;
}
.tab-btn.active-hadir { background: rgba(16,185,129,.15); color: #34d399; }
.tab-btn.active-hadir .tab-count { background: rgba(16,185,129,.25); color: #34d399; }
.tab-btn.active-belum { background: rgba(239,68,68,.13); color: #fca5a5; }
.tab-btn.active-belum .tab-count { background: rgba(239,68,68,.22); color: #fca5a5; }
.tab-btn.active-dispen { background: rgba(245,158,11,.13); color: #fbbf24; }
.tab-btn.active-dispen .tab-count { background: rgba(245,158,11,.22); color: #fbbf24; }

.search-wrap {
    display: flex; align-items: center; gap: 8px; background: var(--surface); border: 1px solid var(--border);
    border-radius: 12px; padding: 8px 14px; backdrop-filter: blur(10px); flex: 1; max-width: 280px;
}
.search-wrap input { border: none; background: transparent; outline: none; font-family: inherit; font-size: .875rem; font-weight: 600; color: var(--text); width: 100%; }

/* ── Student grid ────────────────────────── */
.students-section { position: relative; z-index: 10; padding: 0 24px 80px; }
.students-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(148px, 1fr)); gap: 14px; width: 100%; max-width: 1400px; margin: 0 auto; }

.student-card, .belum-card {
    background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius-card); overflow: hidden;
    transition: transform .3s, border-color .3s; animation: cardIn .4s both;
}
.student-card:hover, .belum-card:hover { transform: translateY(-8px); }
.belum-card { border: 1px solid rgba(239,68,68,.15); }
.dispen-card { border: 1px solid rgba(245,158,11,.15); }

@keyframes cardIn { from { opacity:0; transform:translateY(20px); } to { opacity:1; transform:none; } }

.card-photo-wrap { position: relative; aspect-ratio: 3/4; overflow: hidden; background: rgba(255,255,255,.04); }
.card-photo-wrap img { width:100%; height:100%; object-fit:cover; }
.card-avatar { width:100%; height:100%; display:flex; flex-direction:column; align-items:center; justify-content:center; background: rgba(255,255,255,.05); }
.card-avatar-initial { font-size: 2.5rem; font-weight: 800; color: #fff; }

.time-chip, .belum-badge, .dispen-badge {
    position: absolute; bottom: 8px; left: 8px; right: 8px;
    display: inline-flex; align-items: center; justify-content: center; gap: 5px; padding: 4px;
    border-radius: 999px; background: rgba(7,11,20,.75); border: 1px solid rgba(255,255,255,.12);
    font-size: .72rem; font-weight: 700;
}
.time-chip { color: #34d399; }
.belum-badge { background: rgba(239,68,68,.85); border:none; color: #fff; bottom: auto; top: 8px; left: auto; right: 8px; }
.dispen-badge { background: rgba(245,158,11,.85); border:none; color: #fff; bottom: auto; top: 8px; left: auto; right: 8px; }

.card-info { padding: 12px; }
.card-name { font-size: .875rem; font-weight: 800; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
.card-class { font-size: .75rem; font-weight: 600; color: var(--muted); }

.kelas-header { grid-column: 1 / -1; display: flex; align-items: center; gap: 12px; margin-top: 8px; }
.kelas-header-line { flex: 1; height: 1px; background: var(--border); }
.kelas-header-label { font-size: .72rem; font-weight: 800; color: var(--muted); }

.empty-state { grid-column: 1 / -1; display: flex; flex-direction: column; align-items: center; min-height: 280px; text-align: center; justify-content: center; gap: 14px; }
.empty-icon { width: 88px; height: 88px; border-radius: 24px; background: var(--surface); display: flex; align-items: center; justify-content: center; font-size: 2.2rem; }

#uidInput { position: absolute; opacity: 0; left: -9999px; width: 1px; height: 1px; }
</style>
</head>
<body>

<?php 
$isOff = false;
if (isset($aturan)) {
    if ($type === 'sholat' && $aturan['is_mesin_sholat_active'] == 0) $isOff = true;
    if ($type === 'kegiatan' && $aturan['is_mesin_kegiatan_active'] == 0) $isOff = true;
}
if ($isOff): 
?>
    <div style="display:flex; flex-direction:column; justify-content:center; align-items:center; height:100vh; background:linear-gradient(135deg, #f8d7da 0%, #f5c2c7 100%); color:#842029; text-align:center; padding: 2rem;">
        <div style="font-size: 5rem; margin-bottom: 20px;">🏖️</div>
        <h1 style="font-size:3rem; font-weight:bold; margin-bottom:1rem;">Sistem Presensi Libur</h1>
        <p style="font-size:1.5rem; max-width: 600px; margin-bottom: 2rem;">Mesin absensi saat ini dimatikan. Tidak ada jadwal untuk agenda ini atau sedang hari libur.</p>
        <a href="<?= base_url('presensi_siswa') ?>" style="display:inline-block; padding:12px 24px; background:#dc3545; color:white; text-decoration:none; border-radius:8px; font-weight:bold; font-size:1.2rem; box-shadow:0 4px 6px rgba(0,0,0,0.1); transition:background 0.3s;">⬅ Kembali</a>
    </div>
</body>
</html>
<?php return; endif; ?>

<div class="orbs"><div class="orb orb-1"></div><div class="orb orb-2"></div><div class="orb orb-3"></div></div>
<div class="grid-overlay"></div>

<div id="toastContainer"></div>

<header class="topbar">
    <div>
        <div class="topbar-brand"><?= $type === 'sholat' ? '🕌 Presensi Sholat' : '📅 Presensi Kegiatan' ?></div>
        <div class="topbar-sub">Sistem Kehadiran <?= $type === 'sholat' ? 'Ibadah Harian' : 'Agenda Siswa' ?></div>
    </div>
    <div style="display:flex;align-items:center;gap:10px;">
        <a href="<?= base_url('presensi_siswa') ?>" class="btn-back-top">Kembali</a>
    </div>
</header>

<div class="layout-split">
    
    <div class="layout-left">
        <section class="hero">
            <?php if ($agendaAktif): ?>
                <div class="agenda-title"><?= esc($agendaAktif['nama_agenda']) ?></div>
                <div class="agenda-time"><?= substr($agendaAktif['jam_mulai'],0,5) ?> - <?= substr($agendaAktif['jam_selesai'],0,5) ?> WIB</div>
            <?php else: ?>
                <div class="agenda-title text-danger" style="color: #ef4444;">Tidak Ada Agenda</div>
                <div class="agenda-time">Belum ada agenda yang aktif saat ini.</div>
            <?php endif; ?>

            <div class="clock-block mt-3">
                <div class="clock-digits">
                    <span id="hh">00</span><span class="blink">:</span><span id="mm">00</span><span class="blink">:</span><span id="ss">00</span>
                </div>
                <div class="clock-date" id="clockDate">Memuat…</div>
            </div>

            <?php if ($agendaAktif): ?>
                <div class="scan-hint mt-2" id="scanHint">
                    <div class="scan-dot"></div>
                    <span id="scanHintText">Tempelkan kartu RFID</span>
                </div>
            <?php endif; ?>
        </section>
    </div>

    <div class="layout-right">
        <?php if ($agendaAktif): ?>
        <div class="tab-strip">
            <div class="tabs">
                <button class="tab-btn active-hadir" id="tabHadir" onclick="switchTab('hadir')">
                    ✅ Hadir <span class="tab-count"><?= count($dataHadir) ?></span>
                </button>
                <button class="tab-btn" id="tabBelum" onclick="switchTab('belum')">
                    ⏳ Belum Tap <span class="tab-count"><?= count($dataBelumTap) ?></span>
                </button>
                <button class="tab-btn" id="tabDispen" onclick="switchTab('dispen')">
                    💊 Dispensasi <span class="tab-count"><?= count($dataDispen) ?></span>
                </button>
            </div>
            <div class="search-wrap">
                <input type="text" id="searchInput" placeholder="Cari nama siswa…" autocomplete="off" oninput="filterCards()">
            </div>
        </div>

        <div class="students-section" id="sectionHadir">
            <div class="students-grid" id="gridHadir">
                <?php if(!empty($dataHadir)): foreach($dataHadir as $row): ?>
                    <div class="student-card" data-name="<?= strtolower(esc($row['nama'])) ?>">
                        <div class="card-photo-wrap">
                            <?php if(!empty($row['gambar'])): ?>
                                <img src="<?= base_url('uploads/siswa/'.$row['gambar']) ?>" alt="">
                            <?php else: ?>
                                <div class="card-avatar"><div class="card-avatar-initial"><?= substr($row['nama'],0,1) ?></div></div>
                            <?php endif; ?>
                            <div class="time-chip"><?= substr($row['waktu_tap'],0,5) ?></div>
                        </div>
                        <div class="card-info">
                            <div class="card-name"><?= esc($row['nama']) ?></div>
                            <div class="card-class"><?= esc($row['kelas'] ?? '-') ?></div>
                        </div>
                    </div>
                <?php endforeach; else: ?>
                    <div class="empty-state">
                        <div class="empty-icon">📭</div>
                        <div class="empty-title">Belum Ada yang Tap</div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="students-section" id="sectionBelum" style="display:none">
            <div class="students-grid" id="gridBelum">
                <?php if(!empty($dataBelumTap)): 
                    $prevKelas = null;
                    foreach($dataBelumTap as $row): 
                        $kelas = $row['kelas'] ?? '-';
                        if($kelas !== $prevKelas): $prevKelas = $kelas;
                ?>
                    <div class="kelas-header" data-group="<?= esc($kelas) ?>">
                        <span class="kelas-header-label"><?= esc($kelas) ?></span><div class="kelas-header-line"></div>
                    </div>
                <?php endif; ?>
                    <div class="belum-card" data-name="<?= strtolower(esc($row['nama'])) ?>" data-kelas="<?= strtolower(esc($row['kelas'] ?? '')) ?>">
                        <div class="card-photo-wrap">
                            <?php if(!empty($row['gambar'])): ?>
                                <img src="<?= base_url('uploads/siswa/'.$row['gambar']) ?>" alt="">
                            <?php else: ?>
                                <div class="card-avatar"><div class="card-avatar-initial"><?= substr($row['nama'],0,1) ?></div></div>
                            <?php endif; ?>
                            <div class="belum-badge">Alpa</div>
                        </div>
                        <div class="card-info">
                            <div class="card-name"><?= esc($row['nama']) ?></div>
                            <div class="card-class"><?= esc($kelas) ?></div>
                        </div>
                    </div>
                <?php endforeach; else: ?>
                    <div class="empty-state">
                        <div class="empty-icon">🎉</div>
                        <div class="empty-title">Semua Sudah Tap!</div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="students-section" id="sectionDispen" style="display:none">
            <div class="students-grid" id="gridDispen">
                <?php if(!empty($dataDispen)): 
                    $prevKelas = null;
                    foreach($dataDispen as $row): 
                        $kelas = $row['kelas'] ?? '-';
                        if($kelas !== $prevKelas): $prevKelas = $kelas;
                ?>
                    <div class="kelas-header" data-group="<?= esc($kelas) ?>">
                        <span class="kelas-header-label"><?= esc($kelas) ?></span><div class="kelas-header-line"></div>
                    </div>
                <?php endif; ?>
                    <div class="belum-card dispen-card" data-name="<?= strtolower(esc($row['nama'])) ?>" data-kelas="<?= strtolower(esc($row['kelas'] ?? '')) ?>">
                        <div class="card-photo-wrap">
                            <?php if(!empty($row['gambar'])): ?>
                                <img src="<?= base_url('uploads/siswa/'.$row['gambar']) ?>" alt="">
                            <?php else: ?>
                                <div class="card-avatar"><div class="card-avatar-initial"><?= substr($row['nama'],0,1) ?></div></div>
                            <?php endif; ?>
                            <div class="dispen-badge"><?= esc($row['alasan_dispen']) ?></div>
                        </div>
                        <div class="card-info">
                            <div class="card-name"><?= esc($row['nama']) ?></div>
                            <div class="card-class"><?= esc($kelas) ?></div>
                        </div>
                    </div>
                <?php endforeach; else: ?>
                    <div class="empty-state">
                        <div class="empty-icon">👌</div>
                        <div class="empty-title">Tidak Ada Dispensasi</div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <?php else: ?>
            <div class="empty-state">
                <div class="empty-icon">⏳</div>
                <div class="empty-title">Tunggu Waktu Ibadah</div>
                <div style="color:var(--muted)">Silakan kembali saat jadwal tiba.</div>
            </div>
        <?php endif; ?>
    </div>
</div>

<form id="formScan">
    <input type="text" id="uidInput" autocomplete="off" autofocus>
</form>

<script>
function tick() {
    const now = new Date();
    document.getElementById('hh').textContent = String(now.getHours()).padStart(2,'0');
    document.getElementById('mm').textContent = String(now.getMinutes()).padStart(2,'0');
    document.getElementById('ss').textContent = String(now.getSeconds()).padStart(2,'0');
}
setInterval(tick, 1000); tick();

let activeTab = 'hadir';
function switchTab(tab) {
    activeTab = tab;
    document.getElementById('sectionHadir').style.display = tab === 'hadir' ? '' : 'none';
    document.getElementById('sectionBelum').style.display = tab === 'belum' ? '' : 'none';
    document.getElementById('sectionDispen').style.display = tab === 'dispen' ? '' : 'none';
    
    document.getElementById('tabHadir').className = 'tab-btn' + (tab === 'hadir' ? ' active-hadir' : '');
    document.getElementById('tabBelum').className = 'tab-btn' + (tab === 'belum' ? ' active-belum' : '');
    document.getElementById('tabDispen').className = 'tab-btn' + (tab === 'dispen' ? ' active-dispen' : '');
    
    document.getElementById('searchInput').value = ''; filterCards();
}

function filterCards() {
    const q = document.getElementById('searchInput').value.toLowerCase().trim();
    const sectionId = activeTab === 'hadir' ? 'gridHadir' : (activeTab === 'belum' ? 'gridBelum' : 'gridDispen');
    
    let visibleGroups = {};
    document.querySelectorAll('#' + sectionId + ' .student-card, #' + sectionId + ' .belum-card').forEach(c => {
        const match = !q || c.dataset.name.includes(q);
        c.style.display = match ? '' : 'none';
        const grp = c.dataset.kelas;
        if(grp) {
            if(!visibleGroups[grp]) visibleGroups[grp] = 0;
            if(match) visibleGroups[grp]++;
        }
    });
    
    document.querySelectorAll('#' + sectionId + ' .kelas-header').forEach(h => {
        const grp = h.dataset.group.toLowerCase();
        h.style.display = (visibleGroups[grp] > 0) ? '' : 'none';
    });
}

<?php if ($agendaAktif): ?>
const inp = document.getElementById('uidInput');
let rfidBuffer = '';
let rfidTimer;
let queue = [];
let busy = false;
let reloadTimer = null;

function setScanState(state, text) {
    const hint = document.getElementById('scanHint');
    const label = document.getElementById('scanHintText');
    if (!hint || !label) return;

    hint.classList.remove('is-loading', 'is-success', 'is-error');

    if (state === 'loading') {
        hint.classList.add('is-loading');
        label.innerHTML = '<span class="scan-spinner"></span> ' + (text || 'Memproses Kartu...');
    } else if (state === 'success') {
        hint.classList.add('is-success');
        label.innerHTML = text || '✅ Terbaca!';
    } else if (state === 'error') {
        hint.classList.add('is-error');
        label.innerHTML = text || '❌ Gagal Tap';
    } else {
        label.textContent = 'Tempelkan kartu RFID';
    }
}

function enqueueScan(uid) {
    if(!uid || uid.length === 0) return;
    queue.push(uid);
    processAgendaQueue();
}

function processAgendaQueue() {
    if (busy || queue.length === 0) return;
    busy = true;
    setScanState('loading', 'Memproses Kartu...');

    // Batalkan reload tertunda jika antrean masih berjalan
    if (reloadTimer) {
        clearTimeout(reloadTimer);
        reloadTimer = null;
    }

    let uid = queue.shift();
    const fd = new FormData();
    fd.append('uid', uid);

    fetch('<?= base_url('api/rfid/scan') ?>', {
        method: 'POST',
        body: fd
    })
    .then(r => r.json())
    .then(res => {
        setScanState('success', '✅ Kartu Terbaca!');
        showToast(res.message, res.status === 'success' ? 'toast-success' : 'toast-danger');
    })
    .catch(err => {
        setScanState('error', '⚠️ Gagal Terhubung');
        showToast('⚠️ Koneksi terputus! Coba tap ulang.', 'toast-danger');
    })
    .finally(() => {
        busy = false;
        if (queue.length > 0) {
            processAgendaQueue();
        } else {
            setTimeout(() => {
                if(!busy && queue.length === 0) {
                    setScanState('idle');
                }
            }, 750);

            // Reload tertunda hanya saat semua antrean kartu selesai diproses
            reloadTimer = setTimeout(() => {
                window.location.reload();
            }, 1200);
        }
    });
}

// Tangkap ketikan RFID secara global (mencegah digit terpotong jika input kehilangan fokus)
document.addEventListener('keydown', function(e) {
    const searchInput = document.getElementById('searchInput');
    if (document.activeElement === searchInput) return;

    if (e.key === 'Enter') {
        e.preventDefault();
        let uid = rfidBuffer.trim();
        rfidBuffer = '';
        if (inp) inp.value = '';
        if (uid.length > 0) {
            enqueueScan(uid);
        }
    } else if (e.key.length === 1) {
        rfidBuffer += e.key;
        clearTimeout(rfidTimer);
        rfidTimer = setTimeout(() => {
            rfidBuffer = '';
        }, 150);
    }
});

if (inp) {
    inp.focus();
    setInterval(() => {
        const searchInput = document.getElementById('searchInput');
        if (document.activeElement !== searchInput) {
            inp.focus();
        }
    }, 1000);
}

document.getElementById('formScan').addEventListener('submit', function(e) {
    e.preventDefault();
    let uid = inp ? inp.value.trim() : '';
    if (inp) inp.value = '';
    if(uid.length > 0) {
        enqueueScan(uid);
    }
});

function showToast(msg, cls) {
    const cont = document.getElementById('toastContainer');
    if(!cont) return;
    cont.innerHTML = `<div class="toast-wrap"><div class="toast ${cls}"><span>${msg}</span></div></div>`;
    setTimeout(() => cont.innerHTML = '', 4000);
}
<?php endif; ?>
</script>
</body>
</html>
