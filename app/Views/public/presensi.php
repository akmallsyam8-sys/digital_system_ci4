<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Presensi Guru</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="<?= base_url('css/bootstrap.min.css') ?>" rel="stylesheet">
<link rel="stylesheet" href="<?= base_url('css/bootstrap-icons.css') ?>">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= base_url('css/public-dark.css') ?>">

<style>
body { margin:0; }
.clock { font-size: 5rem; font-weight: 800; text-shadow: 0 4px 20px rgba(99, 102, 241, 0.4); }
.blink { animation:blink 1s infinite; }
@keyframes blink { 50% { opacity:0; } }
#uidInput { position:absolute; opacity:0; pointer-events: none; }
.status-box { font-size:22px; backdrop-filter: blur(12px); border: 1px solid rgba(255,255,255,0.1); }
</style>
</head>

<body>

<!-- Ambient Orbs -->
<div class="orbs">
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>
</div>
<div class="grid-overlay"></div>

<div class="main-wrapper">
    <div class="main-content">
        
        <div class="container text-center pt-5 pb-4">
            <!-- Lottie Animation -->
            <script src="https://unpkg.com/@dotlottie/player-component@latest/dist/dotlottie-player.mjs" type="module"></script> 
            <dotlottie-player 
                src="https://lottie.host/129e81f9-172f-4aaa-bed2-7813d84046cf/yaFhA8vAzB.lottie" 
                background="transparent" 
                speed="1" 
                style="width: 250px; height: 250px; margin: 0 auto -20px auto;" 
                loop autoplay>
            </dotlottie-player>

            <!-- JAM -->
            <div class="clock text-light" id="clock"></div>
            <div id="date" class="text-indigo fs-4 fw-medium mb-4"></div>
            
            <div class="mb-5">
                <a href="<?= base_url('/') ?>" class="btn-glass px-4 py-2" style="text-decoration:none;">
                    <i class="bi bi-arrow-left me-2"></i> Kembali ke Beranda
                </a>
            </div>

            <!-- STATUS -->
            <div id="toastContainer">
            <?php if(($status ?? '') !== ''): ?>
                <div class="alert text-center fw-bold status-box mx-auto" id="currentToast" style="max-width: 600px; color: #fff; background: <?php
                    if($status=="masuk") echo "rgba(16, 185, 129, 0.2); border-color: rgba(16, 185, 129, 0.4);";
                    elseif($status=="pulang") echo "rgba(59, 130, 246, 0.2); border-color: rgba(59, 130, 246, 0.4);";
                    elseif($status=="sudah" || $status=="belum_30menit") echo "rgba(245, 158, 11, 0.2); border-color: rgba(245, 158, 11, 0.4);";
                    else echo "rgba(239, 68, 68, 0.2); border-color: rgba(239, 68, 68, 0.4);";
                ?>">
                <?php
                    if($status=="masuk") echo "<i class='bi bi-check-circle-fill me-2 text-success'></i> Selamat Datang, $namaGuru";
                    elseif($status=="pulang") echo "<i class='bi bi-house-door-fill me-2 text-primary'></i> Terima Kasih, $namaGuru";
                    elseif($status=="sudah") echo "<i class='bi bi-info-circle-fill me-2 text-warning'></i> $namaGuru sudah absen hari ini";
                    elseif($status=="belum_30menit") echo "<i class='bi bi-clock-history me-2 text-warning'></i> Belum bisa tap pulang (minimal 30 menit)";
                    elseif($status=="terlalu_cepat") echo "<i class='bi bi-exclamation-triangle-fill me-2 text-danger'></i> Terlalu cepat tap ulang";
                    else echo "<i class='bi bi-x-circle-fill me-2 text-danger'></i> Kartu Tidak Terdaftar";
                ?>
                </div>
            <?php endif; ?>
            </div>
        </div>

        <!-- CARD YANG MASIH DI SEKOLAH -->
        <div class="container pb-5" id="gridContainer">
            <div class="row g-4 justify-content-center">

            <?php if(!empty($dataPresensi)): ?>
                <?php foreach ($dataPresensi as $row): ?>
                    <div class="col-6 col-md-4 col-lg-3 col-xl-2">
                        <div class="glass-card text-center p-3 h-100 position-relative overflow-hidden group">
                            <!-- Glow effect behind photo -->
                            <div class="position-absolute top-0 start-50 translate-middle-x w-100 h-50 bg-indigo opacity-25" style="filter: blur(30px); z-index: 0;"></div>
                            
                            <div class="position-relative z-1">
                                <?php if(!empty($row['gambar'])): ?>
                                    <img src="<?= base_url('uploads/guru/' . $row['gambar']) ?>"
                                         class="rounded-circle mb-3 object-fit-cover shadow-sm border border-2 border-indigo" style="width: 100px; height: 100px;">
                                <?php else: ?>
                                    <img src="https://via.placeholder.com/150/1e1b4b/6366f1?text=Guru"
                                         class="rounded-circle mb-3 object-fit-cover shadow-sm border border-2 border-indigo" style="width: 100px; height: 100px;">
                                <?php endif; ?>

                                <h6 class="fw-bold text-light mb-1 text-truncate" title="<?= esc($row['nama']) ?>"><?= esc($row['nama']); ?></h6>
                                <span class="badge bg-indigo bg-opacity-25 text-indigo border border-indigo border-opacity-25 px-2 py-1 rounded-pill mt-2">
                                    <i class="bi bi-box-arrow-in-right me-1"></i> <?= $row['jam_masuk']; ?>
                                </span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <div class="glass-panel d-inline-block p-4">
                        <i class="bi bi-person-x fs-1 text-muted d-block mb-3"></i>
                        <span class="text-muted fw-medium fs-5">Belum ada guru di sekolah saat ini</span>
                    </div>
                </div>
            <?php endif; ?>

            </div>
        </div>

    </div>
</div>

<!-- FORM RFID -->
<form method="POST" action="<?= base_url('presensi') ?>" id="formScan">
    <input type="text" name="uid" id="uidInput" autocomplete="off">
</form>

<script>
/* JAM */
function updateClock(){
    let n = new Date();
    let h = n.getHours().toString().padStart(2,'0');
    let m = n.getMinutes().toString().padStart(2,'0');
    let s = n.getSeconds().toString().padStart(2,'0');

    document.getElementById("clock").innerHTML =
        h + '<span class="blink">:</span>' +
        m + '<span class="blink">:</span>' +
        s;

    document.getElementById("date").innerHTML =
        n.toLocaleDateString('id-ID',{
            weekday:'long',
            year:'numeric',
            month:'long',
            day:'numeric'
        });
}
setInterval(updateClock,1000);
updateClock();

/* RFID */
const uidInput = document.getElementById("uidInput");
const formScan = document.getElementById("formScan");
let isSubmitting = false;
let toastTimeout;
let queue = [];

// Intercept form submission (Scanner presses "Enter" at the end of scan)
formScan.addEventListener('submit', (e) => {
    e.preventDefault();

    let uid = uidInput.value.trim();
    uidInput.value = ''; // clear immediately for next scan
    
    if(uid.length > 0) {
        queue.push(uid);
        processQueue();
    }
});

function processQueue() {
    if(isSubmitting || queue.length === 0) return;
    isSubmitting = true;
    
    let uid = queue.shift();
    let formData = new FormData(formScan);
    formData.set('uid', uid);

    fetch(formScan.action, {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.text())
    .then(html => {
        let parser = new DOMParser();
        let doc = parser.parseFromString(html, 'text/html');

        // 1. Update Toast
        let newToastContainer = doc.getElementById('toastContainer');
        let currentContainer = document.getElementById('toastContainer');
        if(newToastContainer && currentContainer) {
            currentContainer.innerHTML = newToastContainer.innerHTML;
            clearTimeout(toastTimeout);
            toastTimeout = setTimeout(() => {
                let t = document.getElementById('currentToast');
                if(t) t.remove();
            }, 3000);
        }

        // 2. Update Grid
        document.getElementById('gridContainer').innerHTML = doc.getElementById('gridContainer').innerHTML;
    })
    .catch(err => {
        console.error('AJAX Error:', err);
    })
    .finally(() => {
        isSubmitting = false;
        uidInput.focus();
        processQueue(); // Lanjut ke antrean berikutnya
    });
}

// Hide initial toast if present
toastTimeout = setTimeout(() => {
    let t = document.getElementById('currentToast');
    if(t) t.remove();
}, 3000);

uidInput.focus();
setInterval(() => {
    if(!isSubmitting) uidInput.focus();
}, 1000);

/* AUTO SCROLL */
let direction = 1;
let speed = 0.5;

function autoScroll() {
    let maxScroll = document.documentElement.scrollHeight - window.innerHeight;
    if (maxScroll <= 0) {
        requestAnimationFrame(autoScroll);
        return;
    }
    window.scrollBy(0, speed * direction);
    let currentScroll = window.scrollY;
    
    if (currentScroll >= maxScroll - 2) direction = -1;
    if (currentScroll <= 0) direction = 1;
    
    requestAnimationFrame(autoScroll);
}
autoScroll();
</script>

</body>
</html>





