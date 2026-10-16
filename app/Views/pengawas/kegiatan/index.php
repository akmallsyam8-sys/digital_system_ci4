<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<style>
/* Modern styling for Pengawas Kegiatan */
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
}
</style>

<div class="content-wrapper" id="app">
    <!-- PAGE HEADER -->
    <div class="page-header-card d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div style="z-index: 1;">
            <span class="badge bg-black bg-opacity-20 text-white rounded-pill px-3 py-2 mb-2">
                <i class="bi bi-calendar2-week me-1"></i> Kegiatan Guru
            </span>
            <h3 class="fw-bold mb-1">
                <i class="bi bi-calendar-event me-2"></i> Master Kegiatan Pengawasan
            </h3>
            <p class="mb-0 opacity-90">
                Kelola agenda kegiatan pembinaan dan pengawasan (Tahun Ajaran: <strong><?= esc($tahun_aktif['tahun'] ?? $tahun_aktif['nama_tahun'] ?? '-') ?> Semester <?= esc($tahun_aktif['semester'] ?? '-') ?></strong>).
            </p>
        </div>
        <div style="z-index: 1;">
            <button class="btn btn-light rounded-pill px-4 shadow-sm fw-semibold" data-bs-toggle="modal" data-bs-target="#kegiatanModal" @click="resetForm()">
                <i class="bi bi-plus-circle-fill text-primary me-1"></i> Tambah Kegiatan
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
        <?php if (session()->getFlashdata('error')) : ?>
            <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4 d-flex align-items-center">
                <i class="bi bi-exclamation-triangle-fill fs-5 me-2"></i>
                <div><?= session()->getFlashdata('error') ?></div>
            </div>
        <?php endif; ?>

        <!-- TABLE CARD -->
        <div class="card table-card border-0 shadow-sm rounded-4 mb-5 bg-white">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4 py-3 text-muted small fw-semibold" style="width: 60px;">NO</th>
                                <th class="py-3 text-muted small fw-semibold">NAMA KEGIATAN</th>
                                <th class="py-3 text-muted small fw-semibold">HARI</th>
                                <th class="py-3 text-muted small fw-semibold">WAKTU</th>
                                <th class="pe-4 py-3 text-end text-muted small fw-semibold">AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($kegiatans)): ?>
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">
                                        <i class="bi bi-calendar-x fs-1 d-block mb-2 text-muted opacity-50"></i>
                                        Belum ada jadwal kegiatan pengawasan. Klik tombol <strong>Tambah Kegiatan</strong> untuk membuat baru.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php $no = 1; foreach ($kegiatans as $k): ?>
                                    <tr>
                                        <td class="ps-4 fw-medium text-muted"><?= $no++ ?></td>
                                        <td>
                                            <div class="fw-bold text-dark"><?= esc($k['nama_kegiatan']) ?></div>
                                            <small class="text-muted">ID: #<?= esc($k['id']) ?></small>
                                        </td>
                                        <td>
                                            <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-1 fw-semibold">
                                                <i class="bi bi-calendar-day me-1"></i> <?= esc($k['hari']) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark rounded-pill px-3 py-1 border">
                                                <i class="bi bi-clock me-1 text-primary"></i> <?= substr($k['jam_mulai'], 0, 5) ?> - <?= substr($k['jam_selesai'], 0, 5) ?> WIB
                                            </span>
                                        </td>
                                        <td class="pe-4 text-end">
                                            <a href="<?= base_url('pengawas/kegiatan/peserta/' . $k['id']) ?>" class="btn btn-sm btn-info text-white rounded-pill px-3 me-1 shadow-sm fw-medium">
                                                <i class="bi bi-people-fill me-1"></i> Peserta
                                            </a>
                                            <button class="btn btn-sm btn-light text-warning border rounded-pill px-3 me-1 shadow-sm" @click='editKegiatan(<?= json_encode($k) ?>)' data-bs-toggle="modal" data-bs-target="#kegiatanModal" title="Edit">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>
                                            <button class="btn btn-sm btn-light text-danger border rounded-pill px-3 shadow-sm" @click='deleteKegiatan(<?= $k['id'] ?>)' data-bs-toggle="modal" data-bs-target="#deleteModal" title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Form -->
    <div class="modal fade" id="kegiatanModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <form action="<?= base_url('pengawas/kegiatan/save') ?>" method="POST" class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header border-bottom-0 pb-0 px-4 pt-4">
                    <h5 class="modal-title fw-bold" id="modalTitle">
                        <i class="bi bi-calendar-plus text-primary me-2"></i>
                        {{ isEdit ? 'Edit Kegiatan' : 'Tambah Kegiatan Baru' }}
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body px-4 py-4">
                    <input type="hidden" name="id" :value="form.id">
                    
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-muted mb-1">Nama Kegiatan</label>
                        <input type="text" class="form-control rounded-3" name="nama_kegiatan" :value="form.nama_kegiatan" required placeholder="Contoh: Sorogan Kitab Kuning / Pembinaan Guru">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-muted mb-1">Hari Pelaksanaan</label>
                        <select class="form-select rounded-3" name="hari" :value="form.hari" required>
                            <option value="">-- Pilih Hari --</option>
                            <option value="Senin">Senin</option>
                            <option value="Selasa">Selasa</option>
                            <option value="Rabu">Rabu</option>
                            <option value="Kamis">Kamis</option>
                            <option value="Jumat">Jumat</option>
                            <option value="Sabtu">Sabtu</option>
                            <option value="Minggu">Minggu</option>
                        </select>
                    </div>

                    <div class="row g-2">
                        <div class="col-6 mb-3">
                            <label class="form-label small fw-semibold text-muted mb-1">Jam Mulai</label>
                            <input type="time" class="form-control rounded-3" name="jam_mulai" :value="form.jam_mulai" required>
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label small fw-semibold text-muted mb-1">Jam Selesai</label>
                            <input type="time" class="form-control rounded-3" name="jam_selesai" :value="form.jam_selesai" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top-0 px-4 pb-4 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4 fw-medium" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-medium shadow-sm">
                        <i class="bi bi-save me-1"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Delete Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <form action="<?= base_url('pengawas/kegiatan/delete') ?>" method="POST" class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-body text-center p-4">
                    <div class="text-danger mb-3">
                        <i class="bi bi-exclamation-circle" style="font-size: 3rem;"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Hapus Kegiatan?</h5>
                    <p class="text-muted small mb-4">Semua data peserta dan riwayat absensi terkait kegiatan ini juga akan dihapus.</p>
                    <input type="hidden" name="id" :value="deleteId">
                    <div class="d-flex justify-content-center gap-2">
                        <button type="button" class="btn btn-light rounded-pill px-4 fw-medium" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger rounded-pill px-4 fw-medium shadow-sm">Ya, Hapus</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

</div>

<script src="<?= base_url('js/vue.global.prod.js') ?>"></script>
<script>
const { createApp } = Vue;
createApp({
    data() {
        return {
            isEdit: false,
            form: { id: '', nama_kegiatan: '', hari: '', jam_mulai: '', jam_selesai: '' },
            deleteId: ''
        };
    },
    methods: {
        resetForm() {
            this.isEdit = false;
            this.form = { id: '', nama_kegiatan: '', hari: '', jam_mulai: '', jam_selesai: '' };
        },
        editKegiatan(k) {
            this.isEdit = true;
            this.form = { ...k };
        },
        deleteKegiatan(id) {
            this.deleteId = id;
        }
    }
}).mount('#app');
</script>

<?= view('layout/footer') ?>
