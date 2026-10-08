<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<div class="content-wrapper" id="app">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h3 class="fw-bold m-0"><i class="bi bi-calendar-event text-primary me-2"></i> Master Kegiatan</h3>
            <p class="text-muted mb-0">Kelola jadwal kegiatan (mis. Sorogan) untuk tahun ajaran aktif: <strong><?= $tahun_aktif['nama_tahun'] ?> (Semester <?= $tahun_aktif['semester'] ?>)</strong></p>
        </div>
        <button class="btn btn-primary rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#kegiatanModal" @click="resetForm()">
            <i class="bi bi-plus-circle me-1"></i> Tambah Kegiatan
        </button>
    </div>

    <?php if (session()->getFlashdata('success')) : ?>
        <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4">
            <i class="bi bi-check-circle-fill me-2"></i> <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')) : ?>
        <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="border-0 rounded-start-2">No</th>
                            <th class="border-0">Nama Kegiatan</th>
                            <th class="border-0">Hari</th>
                            <th class="border-0">Jam</th>
                            <th class="border-0 text-center rounded-end-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="border-top-0">
                        <?php if (empty($kegiatans)): ?>
                            <tr><td colspan="5" class="text-center py-4 text-muted">Belum ada kegiatan.</td></tr>
                        <?php else: ?>
                            <?php $no = 1; foreach ($kegiatans as $k): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td class="fw-medium text-dark"><?= $k['nama_kegiatan'] ?></td>
                                    <td><?= $k['hari'] ?></td>
                                    <td><?= substr($k['jam_mulai'],0,5) ?> - <?= substr($k['jam_selesai'],0,5) ?></td>
                                    <td class="text-center">
                                        <a href="<?= base_url('pengawas/kegiatan/peserta/' . $k['id']) ?>" class="btn btn-sm btn-info rounded-pill px-3 me-1 text-white">
                                            <i class="bi bi-people-fill me-1"></i> Peserta
                                        </a>
                                        <button class="btn btn-sm btn-warning rounded-pill px-3 me-1 text-white" @click='editKegiatan(<?= json_encode($k) ?>)' data-bs-toggle="modal" data-bs-target="#kegiatanModal">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>
                                        <button class="btn btn-sm btn-danger rounded-pill px-3" @click='deleteKegiatan(<?= $k['id'] ?>)' data-bs-toggle="modal" data-bs-target="#deleteModal">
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

    <!-- Modal Form -->
    <div class="modal fade" id="kegiatanModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <form action="<?= base_url('pengawas/kegiatan/save') ?>" method="POST" class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header border-bottom-0 pb-0 px-4 pt-4">
                    <h5 class="modal-title fw-bold" id="modalTitle">{{ isEdit ? 'Edit' : 'Tambah' }} Kegiatan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body px-4 py-4">
                    <input type="hidden" name="id" :value="form.id">
                    <div class="mb-3">
                        <label class="form-label fw-medium">Nama Kegiatan</label>
                        <input type="text" class="form-control rounded-3" name="nama_kegiatan" :value="form.nama_kegiatan" required placeholder="Mis. Sorogan Kitab Kuning">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-medium">Hari</label>
                        <select class="form-select rounded-3" name="hari" :value="form.hari" required>
                            <option value="">Pilih Hari...</option>
                            <option value="Senin">Senin</option>
                            <option value="Selasa">Selasa</option>
                            <option value="Rabu">Rabu</option>
                            <option value="Kamis">Kamis</option>
                            <option value="Jumat">Jumat</option>
                            <option value="Sabtu">Sabtu</option>
                            <option value="Minggu">Minggu</option>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-medium">Jam Mulai</label>
                            <input type="time" class="form-control rounded-3" name="jam_mulai" :value="form.jam_mulai" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-medium">Jam Selesai</label>
                            <input type="time" class="form-control rounded-3" name="jam_selesai" :value="form.jam_selesai" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top-0 px-4 pb-4 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">Simpan</button>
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
                    <h5 class="fw-bold mb-3">Hapus Kegiatan?</h5>
                    <p class="text-muted mb-4">Semua data peserta dan absensi terkait kegiatan ini juga akan terhapus.</p>
                    <input type="hidden" name="id" :value="deleteId">
                    <div class="d-flex justify-content-center gap-2">
                        <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger rounded-pill px-4">Ya, Hapus</button>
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

