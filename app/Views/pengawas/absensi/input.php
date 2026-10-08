<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<div class="content-wrapper" id="app">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <a href="<?= base_url('pengawas/absensi') ?>" class="btn btn-sm btn-light rounded-pill mb-2 px-3">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Jadwal
            </a>
            <h3 class="fw-bold m-0"><i class="bi bi-card-checklist text-primary me-2"></i> Absensi: <?= $kegiatan['nama_kegiatan'] ?></h3>
            <p class="text-muted mb-0">Tanggal: <?= date('d M Y', strtotime($tanggal)) ?> | Waktu: <?= substr($kegiatan['jam_mulai'],0,5) ?> - <?= substr($kegiatan['jam_selesai'],0,5) ?></p>
        </div>
        <div>
            <!-- Form ubah tanggal -->
            <form action="" method="GET" class="d-flex align-items-center mb-2">
                <input type="date" name="tanggal" value="<?= $tanggal ?>" class="form-control form-control-sm rounded-start-pill border-end-0" @change="$event.target.form.submit()">
                <button type="submit" class="btn btn-sm btn-primary rounded-end-pill px-3">Filter</button>
            </form>
            <button class="btn btn-primary rounded-pill px-4 w-100" data-bs-toggle="modal" data-bs-target="#rfidModal">
                <i class="bi bi-upc-scan me-1"></i> Absen dengan Kartu
            </button>
        </div>
    </div>

    <?php if (session()->getFlashdata('success')) : ?>
        <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4">
            <i class="bi bi-check-circle-fill me-2"></i> <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <form action="<?= base_url('pengawas/absensi/save') ?>" method="POST" @keydown.enter.prevent>
                <input type="hidden" name="id_kegiatan" value="<?= $kegiatan['id'] ?>">
                <input type="hidden" name="tanggal" value="<?= $tanggal ?>">
                
                <div class="table-responsive mb-4">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th class="border-0 rounded-start-2">No</th>
                                <th class="border-0">Nama Guru</th>
                                <th class="border-0">NIP</th>
                                <th class="border-0 text-center rounded-end-2" style="min-width: 350px;">Status Kehadiran</th>
                            </tr>
                        </thead>
                        <tbody class="border-top-0">
                            <?php if (empty($peserta)): ?>
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">Belum ada peserta (guru) yang ditugaskan untuk kegiatan ini.</td>
                                </tr>
                            <?php else: ?>
                                <?php $no = 1; foreach ($peserta as $guru): ?>
                                <?php 
                                    $status_saat_ini = isset($absensiMap[$guru['id']]) ? $absensiMap[$guru['id']]['status'] : 'Kosong'; 
                                ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td>
                                        <div class="d-flex align-items-center fw-medium text-dark">
                                            <?php if ($guru['gambar']): ?>
                                                <img src="<?= base_url('uploads/guru/' . $guru['gambar']) ?>" class="rounded-circle me-2 shadow-sm" style="width: 35px; height: 35px; object-fit: cover;">
                                            <?php else: ?>
                                                <i class="bi bi-person-circle fs-3 me-2 text-muted"></i>
                                            <?php endif; ?>
                                            <?= $guru['nama'] ?>
                                        </div>
                                    </td>
                                    <td class="text-muted"><?= $guru['nip'] ?></td>
                                    <td class="text-center">
                                        <!-- Custom Radio Buttons -->
                                        <div class="btn-group w-100 shadow-sm" role="group">
                                            <input type="radio" class="btn-check" name="kehadiran[<?= $guru['id'] ?>]" id="hadir_<?= $guru['id'] ?>" value="Hadir" <?= $status_saat_ini == 'Hadir' ? 'checked' : '' ?>>
                                            <label class="btn btn-outline-success fw-medium" for="hadir_<?= $guru['id'] ?>"><i class="bi bi-check-circle d-block mb-1"></i>Hadir</label>

                                            <input type="radio" class="btn-check" name="kehadiran[<?= $guru['id'] ?>]" id="sakit_<?= $guru['id'] ?>" value="Sakit" <?= $status_saat_ini == 'Sakit' ? 'checked' : '' ?>>
                                            <label class="btn btn-outline-info fw-medium" for="sakit_<?= $guru['id'] ?>"><i class="bi bi-thermometer-half d-block mb-1"></i>Sakit</label>

                                            <input type="radio" class="btn-check" name="kehadiran[<?= $guru['id'] ?>]" id="izin_<?= $guru['id'] ?>" value="Izin" <?= $status_saat_ini == 'Izin' ? 'checked' : '' ?>>
                                            <label class="btn btn-outline-warning fw-medium" for="izin_<?= $guru['id'] ?>"><i class="bi bi-envelope-paper d-block mb-1"></i>Izin</label>

                                            <input type="radio" class="btn-check" name="kehadiran[<?= $guru['id'] ?>]" id="alpa_<?= $guru['id'] ?>" value="Alpa" <?= $status_saat_ini == 'Alpa' ? 'checked' : '' ?>>
                                            <label class="btn btn-outline-danger fw-medium" for="alpa_<?= $guru['id'] ?>"><i class="bi bi-x-circle d-block mb-1"></i>Alpa</label>

                                            <input type="radio" class="btn-check" name="kehadiran[<?= $guru['id'] ?>]" id="kosong_<?= $guru['id'] ?>" value="Kosong" <?= $status_saat_ini == 'Kosong' ? 'checked' : '' ?>>
                                            <label class="btn btn-outline-secondary fw-medium" for="kosong_<?= $guru['id'] ?>"><i class="bi bi-dash-circle d-block mb-1"></i>Kosong</label>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-primary rounded-pill px-5 py-2 fw-medium">
                        <i class="bi bi-save me-1"></i> Simpan Manual
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal RFID -->
    <div class="modal fade" id="rfidModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header border-bottom-0 pb-0 px-4 pt-4">
                    <h5 class="modal-title fw-bold">Scan Kartu RFID</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center p-5">
                    <div class="mb-4">
                        <i class="bi bi-upc-scan text-primary" style="font-size: 5rem;"></i>
                    </div>
                    <h5 class="fw-bold mb-3">Tempelkan Kartu Pengenal</h5>
                    <p class="text-muted mb-4">Pastikan kursor berada di kotak di bawah ini saat men-scan kartu.</p>
                    
                    <form @submit.prevent="processRfid">
                        <input type="text" v-model="rfidCode" ref="rfidInput" class="form-control form-control-lg text-center rounded-pill mb-3" placeholder="Scanning..." autofocus>
                    </form>

                    <!-- Alert message -->
                    <div v-if="rfidMessage" class="alert mt-3" :class="rfidSuccess ? 'alert-success' : 'alert-danger'">
                        {{ rfidMessage }}
                    </div>
                </div>
                <div class="modal-footer border-top-0 px-4 pb-4 pt-0 justify-content-center">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Tutup (Selesai)</button>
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
        // Auto-focus the RFID input when the modal opens
        const rfidModalEl = document.getElementById('rfidModal');
        rfidModalEl.addEventListener('shown.bs.modal', () => {
            this.rfidCode = '';
            this.rfidMessage = '';
            this.$refs.rfidInput.focus();
        });
        rfidModalEl.addEventListener('hidden.bs.modal', () => {
            // Reload page on modal close to show updated manual list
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

            // Clear input for next scan
            this.rfidCode = '';
            this.$refs.rfidInput.focus();
        }
    }
}).mount('#app');
</script>

<?= view('layout/footer') ?>

