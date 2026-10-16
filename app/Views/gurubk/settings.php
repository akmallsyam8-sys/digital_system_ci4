<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<style>
@media (max-width: 767.98px) {
    .content-wrapper {
        padding: 10px 8px !important;
    }
}
</style>

<div class="content-wrapper" id="app">
    <div class="page-header-card">
        <div>
            <h3 class="m-0"><i class="bi bi-gear-fill me-2"></i> Pengaturan Presensi &amp; BK</h3>
            <p>Atur batasan jam masuk, toleransi keterlambatan, dan bobot poin otomatis.</p>
        </div>
    </div>

    <div class="px-2 px-md-4">
    <div class="row">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
                    <h5 class="fw-bold text-dark"><i class="bi bi-clock text-primary me-2"></i> Konfigurasi Waktu</h5>
                </div>
                <div class="card-body p-4">
                    <form @submit.prevent="saveData">
                        <div class="mb-4">
                            <label class="form-label fw-bold text-dark">Batas Jam Masuk</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-muted border-0"><i class="bi bi-box-arrow-in-right"></i></span>
                                <input type="time" class="form-control form-control-lg bg-light border-0" v-model="form.jam_masuk" required>
                            </div>
                            <div class="form-text mt-2 text-muted">Siswa yang melakukan <i>tap</i> melewati jam ini akan dihitung <span class="text-danger fw-semibold">Terlambat</span>.</div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold text-dark">Batas Jam Pulang</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-muted border-0"><i class="bi bi-box-arrow-right"></i></span>
                                <input type="time" class="form-control form-control-lg bg-light border-0" v-model="form.jam_pulang" required>
                            </div>
                            <div class="form-text mt-2 text-muted">Jam minimal yang diperbolehkan untuk melakukan <i>tap</i> pulang.</div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold text-dark">Jam Reset Absensi (Otomatis)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-danger border-0"><i class="bi bi-arrow-repeat"></i></span>
                                <input type="time" class="form-control form-control-lg bg-light border-0" v-model="form.jam_reset" required>
                            </div>
                            <div class="form-text mt-2 text-muted">Pada jam ini, semua siswa yang belum melakukan tap pulang hari ini akan otomatis diubah statusnya menjadi <b>"Bolos"</b>.</div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold text-dark">Default Status Absensi Pelajaran (Guru)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-primary border-0"><i class="bi bi-journal-check"></i></span>
                                <select class="form-select form-select-lg bg-light border-0" v-model="form.default_absensi_pelajaran" required>
                                    <option value="Hadir">Hadir (Default Hadir saat halaman dibuka)</option>
                                    <option value="Alpa">Alpa (Default Alpa saat halaman dibuka)</option>
                                    <option value="Kosong">Kosong (Tidak ada pilihan, guru wajib memilih manual)</option>
                                </select>
                            </div>
                            <div class="form-text mt-2 text-muted">Status awal yang otomatis terpilih ketika Guru membuka form pengisian absen pelajaran.</div>
                        </div>

                        <hr class="my-5 border-light">

                        <h5 class="fw-bold text-dark mb-4"><i class="bi bi-power text-danger me-2"></i> Kontrol Status Mesin</h5>
                        
                        <div class="row">
                            <div class="col-md-3 mb-4">
                                <label class="form-label fw-bold text-dark">Mesin Akademik</label>
                                <div class="form-check form-switch fs-5">
                                    <input class="form-check-input" type="checkbox" v-model="form.is_mesin_akademik_active" :true-value="1" :false-value="0" id="mesinAkademik">
                                    <label class="form-check-label fs-6 mt-1 ms-2" for="mesinAkademik">
                                        <span v-if="form.is_mesin_akademik_active == 1" class="badge bg-success">ON</span>
                                        <span v-else class="badge bg-danger">OFF</span>
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-3 mb-4">
                                <label class="form-label fw-bold text-dark">Mesin Sholat</label>
                                <div class="form-check form-switch fs-5">
                                    <input class="form-check-input" type="checkbox" v-model="form.is_mesin_sholat_active" :true-value="1" :false-value="0" id="mesinSholat">
                                    <label class="form-check-label fs-6 mt-1 ms-2" for="mesinSholat">
                                        <span v-if="form.is_mesin_sholat_active == 1" class="badge bg-success">ON</span>
                                        <span v-else class="badge bg-danger">OFF</span>
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-3 mb-4">
                                <label class="form-label fw-bold text-dark">Mesin Kegiatan</label>
                                <div class="form-check form-switch fs-5">
                                    <input class="form-check-input" type="checkbox" v-model="form.is_mesin_kegiatan_active" :true-value="1" :false-value="0" id="mesinKegiatan">
                                    <label class="form-check-label fs-6 mt-1 ms-2" for="mesinKegiatan">
                                        <span v-if="form.is_mesin_kegiatan_active == 1" class="badge bg-success">ON</span>
                                        <span v-else class="badge bg-danger">OFF</span>
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-3 mb-4">
                                <label class="form-label fw-bold text-dark">Pelajaran Kelas</label>
                                <div class="form-check form-switch fs-5">
                                    <input class="form-check-input" type="checkbox" v-model="form.is_mesin_pelajaran_active" :true-value="1" :false-value="0" id="mesinPelajaran">
                                    <label class="form-check-label fs-6 mt-1 ms-2" for="mesinPelajaran">
                                        <span v-if="form.is_mesin_pelajaran_active == 1" class="badge bg-success">ON</span>
                                        <span v-else class="badge bg-danger">OFF</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="form-text text-muted mb-2">Matikan mesin (OFF) pada saat hari libur (dadakan/resmi). Saat mesin OFF, sistem <b>TIDAK AKAN</b> memberikan poin Alpa.</div>

                        <hr class="my-5 border-light">

                        <h5 class="fw-bold text-dark mb-4"><i class="bi bi-exclamation-triangle text-danger me-2"></i> Skoring Ketidakdisiplinan</h5>
                        
                        <div class="row">
                            <div class="col-md-4 mb-4">
                                <label class="form-label fw-bold text-muted small">Poin Terlambat (Presensi Harian)</label>
                                <input type="number" class="form-control" v-model="form.poin_terlambat" min="0" required>
                            </div>
                            <div class="col-md-4 mb-4">
                                <label class="form-label fw-bold text-muted small">Poin Bolos (Presensi Harian)</label>
                                <input type="number" class="form-control" v-model="form.poin_bolos" min="0" required>
                            </div>
                            <div class="col-md-4 mb-4">
                                <label class="form-label fw-bold text-muted small">Poin Alpa (Presensi Harian)</label>
                                <input type="number" class="form-control" v-model="form.poin_alpa" min="0" required>
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-md-4 mb-4">
                                <label class="form-label fw-bold text-muted small">Poin Alpa (Pelajaran Kelas)</label>
                                <input type="number" class="form-control" v-model="form.poin_alpa_pelajaran" min="0" required>
                            </div>
                            <div class="col-md-4 mb-4">
                                <label class="form-label fw-bold text-muted small">Poin Alpa Sholat</label>
                                <input type="number" class="form-control" v-model="form.poin_alpa_sholat" min="0" required>
                            </div>
                            <div class="col-md-4 mb-4">
                                <label class="form-label fw-bold text-muted small">Poin Alpa Kegiatan</label>
                                <input type="number" class="form-control" v-model="form.poin_alpa_kegiatan" min="0" required>
                            </div>
                        </div>
                        <div class="form-text text-muted mb-4">Atur bobot "dosa" atau skor untuk masing-masing pelanggaran. Siswa dengan skor tertinggi akan ditempatkan di puncak tabel Rekap Presensi.</div>

                        <div class="d-grid mt-5">
                            <button type="submit" class="btn btn-elegant btn-lg rounded-3 shadow-sm" :disabled="saving">
                                <span v-if="saving" class="spinner-border spinner-border-sm me-2"></span>
                                <i v-else class="bi bi-save me-2"></i> Simpan Pengaturan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 bg-primary text-white glass-panel" style="background: linear-gradient(135deg, var(--bs-primary) 0%, #2b5876 100%);">
                <div class="card-body p-5 text-center">
                    <i class="bi bi-info-circle fs-1 mb-3 d-block opacity-75"></i>
                    <h4 class="fw-bold mb-3">Informasi Sistem</h4>
                    <p class="mb-0 opacity-75 lh-lg">
                        Mesin RFID akan menggunakan pengaturan batas waktu ini untuk menentukan apakah kedatangan siswa dihitung tepat waktu atau terlambat. Pastikan pengaturan zona waktu mesin sudah sinkron dengan server.
                    </p>
                </div>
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
            form: {
                jam_masuk: '<?= substr($pengaturan['jam_masuk'], 0, 5) ?>',
                jam_pulang: '<?= substr($pengaturan['jam_pulang'], 0, 5) ?>',
                jam_reset: '<?= substr($pengaturan['jam_reset'] ?? '18:00', 0, 5) ?>',
                poin_terlambat: <?= $pengaturan['poin_terlambat'] ?? 1 ?>,
                poin_bolos: <?= $pengaturan['poin_bolos'] ?? 2 ?>,
                poin_alpa: <?= $pengaturan['poin_alpa'] ?? 3 ?>,
                poin_alpa_sholat: <?= $pengaturan['poin_alpa_sholat'] ?? 2 ?>,
                poin_alpa_kegiatan: <?= $pengaturan['poin_alpa_kegiatan'] ?? 2 ?>,
                poin_alpa_pelajaran: <?= $pengaturan['poin_alpa_pelajaran'] ?? 1 ?>,
                is_mesin_akademik_active: <?= $pengaturan['is_mesin_akademik_active'] ?? 1 ?>,
                is_mesin_sholat_active: <?= $pengaturan['is_mesin_sholat_active'] ?? 1 ?>,
                is_mesin_kegiatan_active: <?= $pengaturan['is_mesin_kegiatan_active'] ?? 1 ?>,
                is_mesin_pelajaran_active: <?= $pengaturan['is_mesin_pelajaran_active'] ?? 1 ?>,
                default_absensi_pelajaran: '<?= $pengaturan['default_absensi_pelajaran'] ?? 'Hadir' ?>'
            },
            saving: false,
            api: {
                save: '<?= base_url('gurubk/settings/save') ?>'
            }
        };
    },
    methods: {
        showAlert(message, type = 'alert-info') {
            const icon = type.includes('danger') ? 'error' : (type.includes('success') ? 'success' : 'info');
            Swal.fire({
                icon: icon,
                title: icon === 'success' ? 'Sukses' : (icon === 'error' ? 'Gagal' : 'Info'),
                text: message,
                timer: 2000,
                showConfirmButton: false
            });
        },
        async saveData() {
            this.saving = true;
            const form = new FormData();
            form.append('jam_masuk', this.form.jam_masuk);
            form.append('jam_pulang', this.form.jam_pulang);
            form.append('jam_reset', this.form.jam_reset);
            form.append('poin_terlambat', this.form.poin_terlambat);
            form.append('poin_bolos', this.form.poin_bolos);
            form.append('poin_alpa', this.form.poin_alpa);
            form.append('poin_alpa_sholat', this.form.poin_alpa_sholat);
            form.append('poin_alpa_kegiatan', this.form.poin_alpa_kegiatan);
            form.append('poin_alpa_pelajaran', this.form.poin_alpa_pelajaran);
            form.append('is_mesin_akademik_active', this.form.is_mesin_akademik_active);
            form.append('is_mesin_sholat_active', this.form.is_mesin_sholat_active);
            form.append('is_mesin_kegiatan_active', this.form.is_mesin_kegiatan_active);
            form.append('is_mesin_pelajaran_active', this.form.is_mesin_pelajaran_active);
            form.append('default_absensi_pelajaran', this.form.default_absensi_pelajaran);

            try {
                const res = await fetch(this.api.save, {
                    method: 'POST',
                    body: form
                });
                const data = await res.json();
                if (!data.ok) {
                    this.showAlert(data.message || 'Gagal menyimpan pengaturan.', 'alert-danger');
                } else {
                    this.showAlert('Pengaturan presensi berhasil disimpan.', 'alert-success');
                }
            } catch (e) {
                this.showAlert('Terjadi kesalahan.', 'alert-danger');
            } finally {
                this.saving = false;
            }
        }
    }
}).mount('#app');
</script>

<?= view('layout/footer') ?>

