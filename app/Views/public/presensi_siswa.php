<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Presensi Siswa – Hari Ini</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<link rel="stylesheet" href="<?= base_url('css/presensi.css') ?>">
</head>
<body>

<?php if (isset($aturan) && $aturan['is_mesin_akademik_active'] == 0): ?>
    <div style="display:flex; flex-direction:column; justify-content:center; align-items:center; height:100vh; background:linear-gradient(135deg, #f8d7da 0%, #f5c2c7 100%); color:#842029; text-align:center; padding: 2rem;">
        <div style="font-size: 5rem; margin-bottom: 20px;">🏖️</div>
        <h1 style="font-size:3rem; font-weight:bold; margin-bottom:1rem;">Sistem Presensi Libur</h1>
        <p style="font-size:1.5rem; max-width: 600px; margin-bottom: 2rem;">Mesin absensi saat ini dimatikan. Tidak ada kegiatan belajar mengajar atau ini adalah hari libur.</p>
        <a href="<?= base_url('presensi_siswa') ?>" style="display:inline-block; padding:12px 24px; background:#dc3545; color:white; text-decoration:none; border-radius:8px; font-weight:bold; font-size:1.2rem; box-shadow:0 4px 6px rgba(0,0,0,0.1); transition:background 0.3s;">⬅ Kembali</a>
    </div>
</body>
</html>
<?php return; endif; ?>

<div class="orbs">
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>
</div>
<div class="grid-overlay"></div>

<!-- ── Toast Container ──────────────────────── -->
<div id="toastContainer">
<?php if(($status ?? '') !== ''): ?>
    <?php
        $toastCls = 'toast-danger'; $toastIcon = '⚠️'; $toastMsg = 'Kartu Tidak Terdaftar';
        $namaSiswa = $namaSiswa ?? '';
        if($status==='masuk')               { $toastCls='toast-success'; $toastIcon='✅'; $toastMsg="Selamat Belajar, $namaSiswa!"; }
        elseif($status==='masuk_terlambat') { $toastCls='toast-warning'; $toastIcon='⏳'; $toastMsg="Terlambat – $namaSiswa"; }
        elseif($status==='pulang')          { $toastCls='toast-info';    $toastIcon='👋'; $toastMsg="Sampai Jumpa, $namaSiswa!"; }
        elseif(in_array($status,['sudah','sudah_masuk','sudah_pulang'])) { $toastCls='toast-warning'; $toastIcon='ℹ️'; $toastMsg="$namaSiswa sudah absen hari ini"; }
        elseif($status==='belum_masuk')          { $toastMsg="Gagal! $namaSiswa belum absen Masuk"; }
        elseif($status==='belum_waktunya_pulang') { $toastMsg='Gagal! Jam kepulangan belum dimulai'; }
        elseif($status==='belum_30menit')         { $toastMsg='Tunggu 30 menit untuk tap pulang'; }
        elseif($status==='terlalu_cepat')         { $toastMsg='Terlalu cepat tap ulang'; }
    ?>
    <div class="toast-wrap" id="currentToast">
        <div class="toast <?= $toastCls ?>">
            <span style="font-size:1.4rem;flex-shrink:0"><?= $toastIcon ?></span>
            <span><?= $toastMsg ?></span>
        </div>
    </div>
<?php endif; ?>
</div>

<!-- ── Topbar ─────────────────────────────── -->
<header class="topbar">
    <div style="position: relative; z-index: 2;">
        <div class="topbar-brand">📋 Presensi Digital</div>
        <div class="topbar-sub">Sistem Kehadiran Siswa</div>
    </div>
    <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap; position: relative; z-index: 2;">
        <span class="mode-badge mode-<?= $mode ?? 'auto' ?>">
            <?php if(($mode??'')==='masuk'): ?>🟢 Masuk
            <?php elseif(($mode??'')==='pulang'): ?>🔵 Pulang
            <?php else: ?>⚡ Auto<?php endif; ?>
        </span>
        <a href="<?= base_url('presensi_siswa') ?>" class="btn-back-top" id="btn-kembali">
            <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" fill="currentColor" viewBox="0 0 16 16">
                <path fill-rule="evenodd" d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8z"/>
            </svg>
            Pilihan
        </a>
    </div>
</header>

<!-- ── Marquee Bar ────────────────────────── -->
<div class="marquee-bar">
    <div class="flying-bird-container">
        <dotlottie-player 
            src="https://lottie.host/7d342c51-05bc-4ffb-a099-5806a5a2dbb6/ykmPVQG6qj.lottie" 
            background="transparent" 
            speed="1" 
            class="flying-bird-lottie"
            loop autoplay>
        </dotlottie-player>
        <span class="flying-bird-text">Semangat belajarnya, hadir tepat waktu adalah langkah awal menuju kesuksesan</span>
    </div>
</div>

<!-- ── Main Layout Split ────────────────────── -->
<div class="layout-split">
    
    <!-- LEFT SIDE: Hero/Clock & Animation -->
    <div class="layout-left">
        <section class="hero">
            <!-- Lottie Animation (Atas Jam) -->
            <dotlottie-player 
                src="https://lottie.host/129e81f9-172f-4aaa-bed2-7813d84046cf/yaFhA8vAzB.lottie" 
                background="transparent" 
                speed="1" 
                style="width: 250px; height: 250px; margin-bottom: -10px;" 
                loop autoplay>
            </dotlottie-player>

            <div class="clock-block">
                <div class="clock-digits">
                    <span id="hh">00</span><span class="blink">:</span><span id="mm">00</span><span class="blink">:</span><span id="ss">00</span>
                </div>
                <div class="clock-date" id="clockDate">Memuat…</div>
            </div>
            
            <!-- Lottie Animation -->
            <script src="https://unpkg.com/@dotlottie/player-component@latest/dist/dotlottie-player.mjs" type="module"></script> 
            <dotlottie-player 
                src="https://lottie.host/3f687914-df60-487c-8a84-1514d87be3b3/vK8oZaNvrA.lottie" 
                background="transparent" 
                speed="1" 
                style="width: 250px; height: 250px; margin: -20px 0;" 
                loop autoplay>
            </dotlottie-player>

            <div class="scan-hint mt-2" id="scanHint">
                <div class="scan-dot"></div>
                <span id="scanHintText">Tempelkan kartu RFID</span>
            </div>
        </section>
    </div>

    <!-- RIGHT SIDE: Content -->
    <div class="layout-right">

        <!-- ── Tab strip ──────────────────────────── -->
        <?php
            $jmlHadir   = count($dataPresensi  ?? []);
            $jmlBelum   = count($dataBelumTap  ?? []);
            $jmlSakit   = count($dataSakit     ?? []);
            $jmlIzin    = count($dataIzin      ?? []);
        ?>
        <div class="tab-strip">
            <div class="tabs">
                <button class="tab-btn active-hadir" id="tabHadir" onclick="switchTab('hadir')" type="button">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M10.97 4.97a.75.75 0 0 1 1.07 1.05l-3.99 4.99a.75.75 0 0 1-1.08.02L4.324 8.384a.75.75 0 1 1 1.06-1.06l2.094 2.093 3.473-4.425a.267.267 0 0 1 .02-.022z"/>
                    </svg>
                    Hadir
                    <span class="tab-count" id="countHadir"><?= $jmlHadir ?></span>
                </button>
                <button class="tab-btn" id="tabBelum" onclick="switchTab('belum')" type="button">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
                        <path d="M7.002 11a1 1 0 1 1 2 0 1 1 0 0 1-2 0zM7.1 4.995a.905.905 0 1 1 1.8 0l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 4.995z"/>
                    </svg>
                    Belum Tap
                    <span class="tab-count" id="countBelum"><?= $jmlBelum ?></span>
                </button>
                <button class="tab-btn" id="tabSakit" onclick="switchTab('sakit')" type="button">
                    💊 Sakit
                    <span class="tab-count" id="countSakit"><?= $jmlSakit ?></span>
                </button>
                <button class="tab-btn" id="tabIzin" onclick="switchTab('izin')" type="button">
                    ✉️ Izin
                    <span class="tab-count" id="countIzin"><?= $jmlIzin ?></span>
                </button>
            </div>

            <div class="search-wrap">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="currentColor" viewBox="0 0 16 16">
                    <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.099zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/>
                </svg>
                <input type="text" id="searchInput" placeholder="Cari nama siswa…" autocomplete="off" oninput="filterCards()">
            </div>
        </div>

        <!-- ── Hadir section ───────────────────────── -->
        <div class="students-section" id="sectionHadir">
            <div class="students-grid" id="gridHadir">
                <?php if(!empty($dataPresensi)): ?>
                    <?php foreach($dataPresensi as $i => $row): ?>
                    <div class="student-card" style="animation-delay:<?= min($i*50,600) ?>ms" data-name="<?= strtolower(esc($row['nama'])) ?>">
                        <div class="card-photo-wrap">
                            <?php if(!empty($row['gambar'])): ?>
                                <img src="<?= base_url('uploads/siswa/'.$row['gambar']) ?>" alt="<?= esc($row['nama']) ?>"
                                     onerror="this.parentElement.innerHTML='<div class=\'card-avatar\'><div class=\'card-avatar-initial\'><?= strtoupper(mb_substr($row['nama'],0,1)) ?></div></div>'">
                            <?php else: ?>
                                <div class="card-avatar">
                                    <div class="card-avatar-initial"><?= strtoupper(mb_substr($row['nama'],0,1)) ?></div>
                                </div>
                            <?php endif; ?>
                            <div class="time-overlay">
                                <span class="time-chip">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="9" height="9" fill="currentColor" viewBox="0 0 16 16">
                                        <path d="M8 3.5a.5.5 0 0 0-1 0V9a.5.5 0 0 0 .252.434l3.5 2a.5.5 0 0 0 .496-.868L8 8.71V3.5z"/>
                                        <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zm7-8A7 7 0 1 1 1 8a7 7 0 0 1 14 0z"/>
                                    </svg>
                                    <?= substr($row['jam_masuk'],0,5) ?>
                                </span>
                            </div>
                        </div>
                        <div class="card-info">
                            <div class="card-name" title="<?= esc($row['nama']) ?>"><?= esc($row['nama']) ?></div>
                            <div class="card-class"><?= esc($row['kelas'] ?? '–') ?></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="empty-state">
                        <div class="empty-icon">📭</div>
                        <div class="empty-title">Belum Ada Siswa Hadir</div>
                        <div class="empty-sub">Siswa yang tap kartu RFID hari ini akan muncul di sini.</div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- ── Belum tap section ───────────────────── -->
        <div class="students-section" id="sectionBelum" style="display:none">
            <div class="students-grid" id="gridBelum">
                <?php if(!empty($dataBelumTap)):
                    $prevKelas = null;
                    foreach($dataBelumTap as $i => $row):
                        $kelas = $row['kelas'] ?? '–';
                        $statusLabel = '⏰ Belum';
                        $statusClass = 'belum-badge';
                        if (($row['status_absen'] ?? 'aktif') === 'sakit') {
                            $statusLabel = '💊 Sakit';
                            $statusClass = 'belum-badge-sakit';
                        } elseif (($row['status_absen'] ?? 'aktif') === 'izin') {
                            $statusLabel = '✉️ Izin';
                            $statusClass = 'belum-badge-izin';
                        }

                        if($kelas !== $prevKelas):
                            $prevKelas = $kelas;
                ?>
                    <div class="kelas-header" data-group="<?= esc($kelas) ?>">
                        <span class="kelas-header-label"><?= esc($kelas) ?></span>
                        <div class="kelas-header-line"></div>
                    </div>
                <?php endif; ?>
                    <div class="belum-card" style="animation-delay:<?= min($i*40,800) ?>ms" data-name="<?= strtolower(esc($row['nama'])) ?>" data-kelas="<?= strtolower(esc($kelas)) ?>">
                        <div class="card-photo-wrap">
                            <?php if(!empty($row['gambar'])): ?>
                                <img src="<?= base_url('uploads/siswa/'.$row['gambar']) ?>" alt="<?= esc($row['nama']) ?>"
                                     onerror="this.parentElement.innerHTML='<div class=\'card-avatar\'><div class=\'card-avatar-initial\'><?= strtoupper(mb_substr($row['nama'],0,1)) ?></div></div>'">
                            <?php else: ?>
                                <div class="card-avatar">
                                    <div class="card-avatar-initial"><?= strtoupper(mb_substr($row['nama'],0,1)) ?></div>
                                </div>
                            <?php endif; ?>
                            <span class="<?= $statusClass ?>"><?= $statusLabel ?></span>
                        </div>
                        <div class="card-info">
                            <div class="card-name" title="<?= esc($row['nama']) ?>"><?= esc($row['nama']) ?></div>
                            <div class="card-class"><?= esc($kelas) ?></div>
                        </div>
                    </div>
                <?php endforeach; ?>
                <?php else: ?>
                    <div class="empty-state">
                        <div class="empty-icon">🎉</div>
                        <div class="empty-title">Semua Siswa Sudah Tap!</div>
                        <div class="empty-sub">Tidak ada siswa aktif yang belum melakukan presensi hari ini.</div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- ── Sakit section ───────────────────── -->
        <div class="students-section" id="sectionSakit" style="display:none">
            <div class="students-grid" id="gridSakit">
                <?php if(!empty($dataSakit)):
                    $prevKelas = null;
                    foreach($dataSakit as $i => $row):
                        $kelas = $row['kelas'] ?? '–';
                        if($kelas !== $prevKelas):
                            $prevKelas = $kelas;
                ?>
                    <div class="kelas-header" data-group="<?= esc($kelas) ?>">
                        <span class="kelas-header-label"><?= esc($kelas) ?></span>
                        <div class="kelas-header-line"></div>
                    </div>
                <?php endif; ?>
                    <div class="belum-card" style="animation-delay:<?= min($i*40,800) ?>ms" data-name="<?= strtolower(esc($row['nama'])) ?>" data-kelas="<?= strtolower(esc($kelas)) ?>">
                        <div class="card-photo-wrap">
                            <?php if(!empty($row['gambar'])): ?>
                                <img src="<?= base_url('uploads/siswa/'.$row['gambar']) ?>" alt="<?= esc($row['nama']) ?>"
                                     onerror="this.parentElement.innerHTML='<div class=\'card-avatar\'><div class=\'card-avatar-initial\'><?= strtoupper(mb_substr($row['nama'],0,1)) ?></div></div>'">
                            <?php else: ?>
                                <div class="card-avatar">
                                    <div class="card-avatar-initial"><?= strtoupper(mb_substr($row['nama'],0,1)) ?></div>
                                </div>
                            <?php endif; ?>
                            <span class="belum-badge-sakit">💊 Sakit</span>
                        </div>
                        <div class="card-info">
                            <div class="card-name" title="<?= esc($row['nama']) ?>"><?= esc($row['nama']) ?></div>
                            <div class="card-class"><?= esc($kelas) ?></div>
                        </div>
                    </div>
                <?php endforeach; ?>
                <?php else: ?>
                    <div class="empty-state">
                        <div class="empty-icon">💪</div>
                        <div class="empty-title">Tidak Ada Siswa Sakit</div>
                        <div class="empty-sub">Semua siswa sehat hari ini.</div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- ── Izin section ───────────────────── -->
        <div class="students-section" id="sectionIzin" style="display:none">
            <div class="students-grid" id="gridIzin">
                <?php if(!empty($dataIzin)):
                    $prevKelas = null;
                    foreach($dataIzin as $i => $row):
                        $kelas = $row['kelas'] ?? '–';
                        if($kelas !== $prevKelas):
                            $prevKelas = $kelas;
                ?>
                    <div class="kelas-header" data-group="<?= esc($kelas) ?>">
                        <span class="kelas-header-label"><?= esc($kelas) ?></span>
                        <div class="kelas-header-line"></div>
                    </div>
                <?php endif; ?>
                    <div class="belum-card" style="animation-delay:<?= min($i*40,800) ?>ms" data-name="<?= strtolower(esc($row['nama'])) ?>" data-kelas="<?= strtolower(esc($kelas)) ?>">
                        <div class="card-photo-wrap">
                            <?php if(!empty($row['gambar'])): ?>
                                <img src="<?= base_url('uploads/siswa/'.$row['gambar']) ?>" alt="<?= esc($row['nama']) ?>"
                                     onerror="this.parentElement.innerHTML='<div class=\'card-avatar\'><div class=\'card-avatar-initial\'><?= strtoupper(mb_substr($row['nama'],0,1)) ?></div></div>'">
                            <?php else: ?>
                                <div class="card-avatar">
                                    <div class="card-avatar-initial"><?= strtoupper(mb_substr($row['nama'],0,1)) ?></div>
                                </div>
                            <?php endif; ?>
                            <span class="belum-badge-izin">✉️ Izin</span>
                        </div>
                        <div class="card-info">
                            <div class="card-name" title="<?= esc($row['nama']) ?>"><?= esc($row['nama']) ?></div>
                            <div class="card-class"><?= esc($kelas) ?></div>
                        </div>
                    </div>
                <?php endforeach; ?>
                <?php else: ?>
                    <div class="empty-state">
                        <div class="empty-icon">📚</div>
                        <div class="empty-title">Tidak Ada Siswa Izin</div>
                        <div class="empty-sub">Tidak ada catatan izin hari ini.</div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

    </div> <!-- End Layout Right -->
</div> <!-- End Layout Split -->

<!-- Hidden RFID form -->
<form method="POST" action="<?= current_url() ?>" id="formScan">
    <input type="text" name="uid" id="uidInput" autocomplete="off" tabindex="-1" 
           style="position: fixed; top: 0; left: 0; opacity: 0; pointer-events: none; z-index: -9999;">
</form>

<script src="<?= base_url('js/presensi.js') ?>"></script>
</body>
</html>

