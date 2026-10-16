<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<style>
/* Modern styling for Pengawas Absensi Input */
.page-header-card {
    background: linear-gradient(135deg, #1e1b4b 0%, #312e81 50%, #4338ca 100%);
    border-radius: 16px;
    padding: 2rem;
    color: white;
    margin-bottom: 1.5rem;
    position: relative;
    overflow: hidden;
    box-shadow: 0 10px 25px -5px rgba(49, 46, 129, 0.35);
}
.page-header-card::after {
    content: '';
    position: absolute;
    top: -50px;
    right: -50px;
    width: 220px;
    height: 220px;
    background: radial-gradient(circle, rgba(255, 255, 255, 0.12) 0%, rgba(255, 255, 255, 0) 70%);
    border-radius: 50%;
    pointer-events: none;
}
.table-card {
    border-radius: 16px;
    border: none;
    box-shadow: 0 4px 20px rgba(0,0,0,0.04);
}
.btn-status-group .btn {
    font-size: 0.85rem;
    padding: 0.45rem 0.65rem;
    font-weight: 600;
}
@media (max-width: 767.98px) {
    .content-wrapper {
        padding: 10px 8px !important;
    }
    .page-header-card {
        padding: 1.25rem;
        margin-bottom: 1rem;
        border-radius: 14px;
    }
    .page-header-card h3 {
        font-size: 1.25rem !important;
    }
    .page-header-card p {
        font-size: 0.85rem !important;
    }
    .btn-status-group .btn {
        font-size: 0.72rem;
        padding: 0.35rem 0.4rem;
    }
    .btn-status-group .btn i {
        display: none !important;
    }
}
</style>

<div class="content-wrapper" id="app">
    <!-- PAGE HEADER -->
    <div class="page-header-card d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div style="z-index: 1;">
            <a href="<?= base_url('pengawas/absensi') ?>" class="btn btn-sm btn-light rounded-pill mb-2 px-3 fw-semibold shadow-sm text-primary">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Kegiatan
            </a>
            <div class="mt-1">
                <span class="badge bg-black bg-opacity-20 text-white rounded-pill px-3 py-2 mb-2">
                    <i class="bi bi-clipboard-check me-1"></i> Input Presensi Kehadiran
                </span>
                <h3 class="fw-bold mb-1">
                    <?= esc($kegiatan['nama_kegiatan']) ?>
                </h3>
                <p class="mb-0 opacity-90">
                    <i class="bi bi-clock me-1"></i> Waktu: <?= substr($kegiatan['jam_mulai'], 0, 5) ?> - <?= substr($kegiatan['jam_selesai'], 0, 5) ?> WIB |
                    <i class="bi bi-calendar3 ms-2 me-1"></i> Tanggal: <?= date('d M Y', strtotime($tanggal)) ?>
                </p>
            </div>
        </div>

        <div style="z-index: 1;" class="d-flex flex-column align-items-md-end gap-2">
            <!-- Filter Tanggal -->
            <form action="" method="GET" class="d-flex align-items-center bg-white rounded-pill p-1 shadow-sm">
                <input type="date" name="tanggal" value="<?= $tanggal ?>" class="form-control form-control-sm border-0 rounded-pill px-3 text-dark fw-medium" @change="$event.target.form.submit()">
                <button type="submit" class="btn btn-sm btn-primary rounded-pill px-3">
                    <i class="bi bi-funnel-fill"></i>
                </button>
            </form>

            <button class="btn btn-light rounded-pill px-4 shadow-sm fw-semibold text-primary w-100" data-bs-toggle="modal" data-bs-target="#rfidModal">
                <i class="bi bi-upc-scan me-1"></i> Scan Kartu RFID
            </button>
        </div>
    </div>

    <div class="px-2 px-md-4">
        <?php if (session()->getFlashdata('success')) : ?>
            <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4 d-flex align-items-center">
                <i class="bi bi-check-circle-fill fs-5 me-2"></i>
                <div><?= session()->getFlashdata('success') ?></div>
            </div>
        <?php endif; ?>

        <!-- FORM PRESENSI MANUAL -->
        <div class="card table-card border-0 shadow-sm rounded-4 mb-5 bg-white">
            <div class="card-body p-3 p-md-4">
                <form action="<?= base_url('pengawas/absensi/save') ?>" method="POST" @keydown.enter.prevent>
                    <input type="hidden" name="id_kegiatan" value="<?= esc($kegiatan['id']) ?>">
                    <input type="hidden" name="tanggal" value="<?= esc($tanggal) ?>">
                    
                    <div class="table-responsive mb-4">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3 py-3 text-muted small fw-semibold" style="width: 50px;">NO</th>
                                    <th class="py-3 text-muted small fw-semibold">NAMA GURU</th>
                                    <th class="py-3 text-muted small fw-semibold">NIP</th>
                                    <th class="pe-3 py-3 text-center text-muted small fw-semibold" style="min-width: 320px;">STATUS KEHADIRAN</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($peserta)): ?>
                                    <tr>
                                        <td colspan="4" class="text-center py-5 text-muted">
                                            <i class="bi bi-people fs-1 d-block mb-2 text-muted opacity-50"></i>
                                            Belum ada guru yang dialokasikan sebagai peserta kegiatan ini.<br>
                                            <a href="<?= base_url('pengawas/kegiatan/peserta/' . $kegiatan['id']) ?>" class="btn btn-outline-primary btn-sm rounded-pill mt-3">
                                                <i class="bi bi-person-plus me-1"></i> Alokasikan Peserta Sekarang
                                            </a>
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php $no = 1; foreach ($peserta as $guru): ?>
                                    <?php 
                                        $status_saat_ini = isset($absensiMap[$guru['id']]) ? $absensiMap[$guru['id']]['status'] : 'Kosong'; 
                                    ?>
                                    <tr>
                                        <td class="ps-3 text-muted fw-medium"><?= $no++ ?></td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <?php if (!empty($guru['gambar'])): ?>
                                                    <img src="<?= base_url('uploads/guru/' . $guru['gambar']) ?>" class="rounded-circle me-3 shadow-sm flex-shrink-0" style="width: 38px; height: 38px; object-fit: cover;">
                                                <?php else: ?>
                                                    <div class="avatar-circle rounded-circle bg-primary bg-opacity-10 text-primary fw-bold d-flex align-items-center justify-content-center me-3 flex-shrink-0" style="width: 38px; height: 38px; font-size: 0.9rem;">
                                                        <?= strtoupper(substr($guru['nama'], 0, 1)) ?>
                                                    </div>
                                                <?php endif; ?>
                                                <div>
                                                    <div class="fw-bold text-dark"><?= esc($guru['nama']) ?></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-muted rounded-pill px-2 py-1 border small">
                                                <?= esc($guru['nip'] ?? '-') ?>
                                            </span>
                                        </td>
                                        <td class="pe-3 text-center">
                                            <!-- Segmented Button Group Status -->
                                            <div class="btn-group w-100 shadow-sm rounded-pill overflow-hidden btn-status-group" role="group">
                                                <input type="radio" class="btn-check" name="kehadiran[<?= $guru['id'] ?>]" id="hadir_<?= $guru['id'] ?>" value="Hadir" <?= $status_saat_ini == 'Hadir' ? 'checked' : '' ?>>
                                                <label class="btn btn-outline-success" for="hadir_<?= $guru['id'] ?>">
                                                    <i class="bi bi-check-circle me-1"></i>Hadir
                                                </label>

                                                <input type="radio" class="btn-check" name="kehadiran[<?= $guru['id'] ?>]" id="sakit_<?= $guru['id'] ?>" value="Sakit" <?= $status_saat_ini == 'Sakit' ? 'checked' : '' ?>>
                                                <label class="btn btn-outline-info" for="sakit_<?= $guru['id'] ?>">
                                                    <i class="bi bi-thermometer-half me-1"></i>Sakit
                                                </label>

                                                <input type="radio" class="btn-check" name="kehadiran[<?= $guru['id'] ?>]" id="izin_<?= $guru['id'] ?>" value="Izin" <?= $status_saat_ini == 'Izin' ? 'checked' : '' ?>>
                                                <label class="btn btn-outline-warning" for="izin_<?= $guru['id'] ?>">
                                                    <i class="bi bi-envelope-paper me-1"></i>Izin
                                                </label>

                                                <input type="radio" class="btn-check" name="kehadiran[<?= $guru['id'] ?>]" id="alpa_<?= $guru['id'] ?>" value="Alpa" <?= $status_saat_ini == 'Alpa' ? 'checked' : '' ?>>
                                                <label class="btn btn-outline-danger" for="alpa_<?= $guru['id'] ?>">
                                                    <i class="bi bi-x-circle me-1"></i>Alpa
                                                </label>

                                                <input type="radio" class="btn-check" name="kehadiran[<?= $guru['id'] ?>]" id="kosong_<?= $guru['id'] ?>" value="Kosong" <?= $status_saat_ini == 'Kosong' ? 'checked' : '' ?>>
                                                <label class="btn btn-outline-secondary" for="kosong_<?= $guru['id'] ?>">
                                                    <i class="bi bi-dash-circle me-1"></i>-
                                                </label>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <?php if (!empty($peserta)): ?>
                    <div class="d-flex justify-content-between align-items-center border-top pt-4">
                        <small class="text-muted">
                            <i class="bi bi-info-circle me-1"></i> Tekan tombol simpan setelah memilih status kehadiran guru.
                        </small>
                        <button type="submit" class="btn btn-primary rounded-pill px-5 py-2 fw-medium shadow-sm">
                            <i class="bi bi-save me-1"></i> Simpan Presensi
                        </button>
                    </div>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal RFID Scan -->
    <div class="modal fade" id="rfidModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header border-bottom-0 pb-0 px-4 pt-4">
                    <h5 class="modal-title fw-bold">
                        <i class="bi bi-upc-scan text-primary me-2"></i> Scan Kartu RFID Guru
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center p-4 p-md-5">
                    <div class="mb-4">
                        <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex p-4 text-primary">
                            <i class="bi bi-person-badge-fill" style="font-size: 3.5rem;"></i>
                        </div>
                    </div>
                    <h5 class="fw-bold mb-2 text-dark">Tempelkan Kartu RFID</h5>
                    <p class="text-muted small mb-4">Pastikan kursor berada pada kolom di bawah saat men-scan kartu fisik guru.</p>
                    
                    <form @submit.prevent="processRfid">
                        <div class="input-group mb-3 shadow-sm rounded-pill overflow-hidden">
                            <span class="input-group-text bg-light border-0 px-3 text-muted"><i class="bi bi-upc"></i></span>
                            <input type="text" v-model="rfidCode" ref="rfidInput" class="form-control form-control-lg text-center border-0 bg-light fw-bold" placeholder="Tap Kartu di Sini..." autofocus>
                        </div>
                    </form>

                    <!-- Alert message -->
                    <div v-if="rfidMessage" class="alert rounded-3 mb-0" :class="rfidSuccess ? 'alert-success border-0 bg-success bg-opacity-10 text-success' : 'alert-danger border-0 bg-danger bg-opacity-10 text-danger'">
                        <i :class="rfidSuccess ? 'bi bi-check-circle-fill me-1' : 'bi bi-exclamation-triangle-fill me-1'"></i>
                        {{ rfidMessage }}
                    </div>
                </div>
                <div class="modal-footer border-top-0 px-4 pb-4 pt-0 justify-content-center">
                    <button type="button" class="btn btn-light rounded-pill px-5 fw-medium" data-bs-dismiss="modal">
                        Selesai & Muat Ulang
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="<?= base_url('js/vue.global.prod.js') ?>"></script>
<script>
const { createApp } = Vue;

createApp({
    data() {
        return {
            rfidCode: '',
            rfidMessage: '',
            rfidSuccess: false,
            idKegiatan: <?= $kegiatan['id'] ?>,
            tanggal: '<?= $tanggal ?>'
        };
    },
    mounted() {
        const rfidModalEl = document.getElementById('rfidModal');
        rfidModalEl.addEventListener('shown.bs.modal', () => {
            this.rfidCode = '';
            this.rfidMessage = '';
            this.$refs.rfidInput.focus();
        });
        rfidModalEl.addEventListener('hidden.bs.modal', () => {
            window.location.reload();
        });
    },
    methods: {
        async processRfid() {
            if (this.rfidCode.trim() === '') return;

            try {
                const response = await fetch('<?= base_url('api/rfid_pengawas/scan') ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ 
                        uid: this.rfidCode,
                        id_kegiatan: this.idKegiatan,
                        tanggal: this.tanggal
                    })
                });

                const data = await response.json();
                
                if (data.status === 'success') {
                    this.rfidSuccess = true;
                    this.rfidMessage = `Berhasil! Kehadiran ${data.nama} (Hadir) dicatat.`;
                } else {
                    this.rfidSuccess = false;
                    this.rfidMessage = data.message || 'Gagal mengenali kartu.';
                }
            } catch (error) {
                console.error('Error processing RFID:', error);
                this.rfidSuccess = false;
                this.rfidMessage = 'Terjadi kesalahan sistem.';
            }

            this.rfidCode = '';
            this.$refs.rfidInput.focus();
        }
    }
}).mount('#app');
</script>

<?= view('layout/footer') ?>
