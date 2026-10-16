<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<style>
@media (max-width: 767.98px) {
    .content-wrapper {
        padding: 10px 8px !important;
    }
}
</style>

<div class="content-wrapper">
    <div class="page-header-card">
        <div>
            <h3 class="m-0"><i class="bi bi-calendar-event me-2"></i> <?= $title ?></h3>
            <p>Atur jadwal kegiatan spesifik santri seperti Muhadoroh, ekstra, dan lainnya.</p>
        </div>
        <div>
            <button class="btn btn-light shadow-sm rounded-pill px-3 py-1 py-md-2 btn-sm text-primary fw-semibold" data-bs-toggle="modal" data-bs-target="#modalAgenda">
                <i class="bi bi-plus-circle me-1"></i> Tambah Kegiatan
            </button>
        </div>
    </div>

    <div class="px-2 px-md-4">
    <?php if (session()->getFlashdata('success')) : ?>
        <div class="alert alert-success border-0 shadow-sm rounded-3 d-flex align-items-center">
            <i class="bi bi-check-circle-fill me-2 fs-5"></i>
            <span class="fw-medium"><?= session()->getFlashdata('success') ?></span>
        </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
        <div class="card-body p-3 p-md-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 text-nowrap">
                    <thead class="table-light">
                        <tr>
                            <th class="border-0 rounded-start-3">No</th>
                            <th class="border-0">Nama Kegiatan</th>
                            <th class="border-0">Waktu Pelaksanaan</th>
                            <th class="border-0">Jam Mulai</th>
                            <th class="border-0">Jam Selesai</th>
                            <th class="border-0 rounded-end-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; foreach ($agendas as $a) : ?>
                        <tr>
                            <td class="fw-medium text-muted"><?= $i++ ?></td>
                            <td class="fw-bold text-dark"><?= $a['nama_agenda'] ?></td>
                            <td>
                                <?php if($a['frekuensi'] == 'harian'): ?>
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-2 py-1">Setiap Hari</span>
                                <?php elseif($a['frekuensi'] == 'mingguan'): ?>
                                    <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 px-2 py-1">Setiap <?= $a['hari'] ?></span>
                                <?php else: ?>
                                    <span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25 px-2 py-1">Tgl: <?= $a['tanggal'] ?></span>
                                <?php endif; ?>
                            </td>
                            <td><span class="badge bg-light text-dark border"><i class="bi bi-clock me-1"></i> <?= substr($a['jam_mulai'], 0, 5) ?></span></td>
                            <td><span class="badge bg-light text-dark border"><i class="bi bi-clock me-1"></i> <?= substr($a['jam_selesai'], 0, 5) ?></span></td>
                            <td>
                                <button class="btn btn-sm btn-light border me-1" title="Edit" onclick="editAgenda(<?= htmlspecialchars(json_encode($a)) ?>)">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <a href="<?= base_url('gurubk/agenda_kegiatan/delete/' . $a['id']) ?>" class="btn btn-sm btn-light border text-danger" title="Hapus" onclick="return confirm('Yakin ingin menghapus agenda ini?')">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($agendas)) : ?>
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">Belum ada data kegiatan.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    </div>
</div>

<!-- Modal Form -->
<div class="modal fade" id="modalAgenda" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header border-bottom-0 pt-4 pb-0 px-4">
                <h5 class="modal-title fw-bold" id="modalTitle">Tambah Kegiatan Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= base_url('gurubk/agenda_kegiatan/save') ?>" method="post">
                <div class="modal-body p-4">
                    <input type="hidden" name="id" id="agenda_id">
                    
                    <div class="mb-3">
                        <label class="form-label fw-medium">Nama Kegiatan</label>
                        <input type="text" class="form-control form-control-lg rounded-3" name="nama_agenda" id="nama_agenda" required placeholder="Cth: Muhadoroh">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-medium">Frekuensi Pelaksanaan</label>
                        <select class="form-select form-select-lg rounded-3" name="frekuensi" id="frekuensi" required onchange="toggleFrekuensiFields()">
                            <option value="mingguan">Mingguan (Pilih Hari)</option>
                            <option value="bulanan">Bulanan (Pilih Tanggal)</option>
                            <option value="insidental">Insidental (Sekali Saja)</option>
                        </select>
                    </div>

                    <div class="mb-3" id="div_hari" style="display:block;">
                        <label class="form-label fw-medium">Hari Pelaksanaan</label>
                        <select class="form-select form-select-lg rounded-3" name="hari" id="hari">
                            <option value="Senin">Senin</option>
                            <option value="Selasa">Selasa</option>
                            <option value="Rabu">Rabu</option>
                            <option value="Kamis">Kamis</option>
                            <option value="Jumat">Jumat</option>
                            <option value="Sabtu">Sabtu</option>
                            <option value="Minggu">Minggu</option>
                        </select>
                    </div>

                    <div class="mb-3" id="div_tanggal" style="display:none;">
                        <label class="form-label fw-medium">Tanggal Pelaksanaan</label>
                        <input type="date" class="form-control form-control-lg rounded-3" name="tanggal" id="tanggal">
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-6">
                            <label class="form-label fw-medium">Jam Mulai</label>
                            <input type="time" class="form-control form-control-lg rounded-3" name="jam_mulai" id="jam_mulai" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-medium">Jam Selesai</label>
                            <input type="time" class="form-control form-control-lg rounded-3" name="jam_selesai" id="jam_selesai" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pb-4 px-4">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary px-4 fw-medium">Simpan Kegiatan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function toggleFrekuensiFields() {
    var freq = document.getElementById('frekuensi').value;
    if (freq === 'mingguan') {
        document.getElementById('div_hari').style.display = 'block';
        document.getElementById('div_tanggal').style.display = 'none';
        document.getElementById('hari').required = true;
        document.getElementById('tanggal').required = false;
    } else {
        document.getElementById('div_hari').style.display = 'none';
        document.getElementById('div_tanggal').style.display = 'block';
        document.getElementById('hari').required = false;
        document.getElementById('tanggal').required = true;
    }
}

function editAgenda(data) {
    document.getElementById('modalTitle').innerText = 'Edit Kegiatan';
    document.getElementById('agenda_id').value = data.id;
    document.getElementById('nama_agenda').value = data.nama_agenda;
    document.getElementById('jam_mulai').value = data.jam_mulai;
    document.getElementById('jam_selesai').value = data.jam_selesai;
    document.getElementById('frekuensi').value = data.frekuensi;
    
    if (data.frekuensi === 'mingguan') {
        document.getElementById('hari').value = data.hari;
    } else {
        document.getElementById('tanggal').value = data.tanggal;
    }
    
    toggleFrekuensiFields();
    
    var modal = new bootstrap.Modal(document.getElementById('modalAgenda'));
    modal.show();
}

document.getElementById('modalAgenda').addEventListener('hidden.bs.modal', function () {
    document.getElementById('modalTitle').innerText = 'Tambah Kegiatan Baru';
    document.getElementById('agenda_id').value = '';
    document.getElementById('nama_agenda').value = '';
    document.getElementById('jam_mulai').value = '';
    document.getElementById('jam_selesai').value = '';
    document.getElementById('frekuensi').value = 'mingguan';
    toggleFrekuensiFields();
});

// Run once on load to set requirements
toggleFrekuensiFields();
</script>

<?= view('layout/footer') ?>


