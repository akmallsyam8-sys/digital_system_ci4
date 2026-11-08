<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<div class="content-wrapper">
    <!-- PAGE HEADER -->
    <div class="page-header-card">
        <div>
            <h3 class="m-0"><i class="bi bi-award-fill me-2"></i> Manajemen Imtihan Nihai</h3>
            <p>Pengelolaan ujian akhir kelulusan santri tingkat akhir berbasis program studi & total poin.</p>
        </div>
        <div>
            <button class="btn btn-header-light" data-bs-toggle="modal" data-bs-target="#modalTambahPeriode">
                <i class="bi bi-plus-circle me-1"></i> Buat Agenda Nihai Baru
            </button>
        </div>
    </div>

    <div class="px-2 px-md-4">
        <!-- FLASH MESSAGES -->
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success border-0 shadow-sm rounded-4 mb-3 d-flex align-items-center">
                <i class="bi bi-check-circle-fill me-2 fs-5"></i>
                <div><?= session()->getFlashdata('success') ?></div>
            </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-3 d-flex align-items-center">
                <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                <div><?= session()->getFlashdata('error') ?></div>
            </div>
        <?php endif; ?>

        <!-- INFO BANNER SEMESTER AKTIF -->
        <div class="stat-card-modern mb-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-4 p-3 d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                        <i class="bi bi-calendar-check fs-3"></i>
                    </div>
                    <div>
                        <span class="text-muted small fw-bold text-uppercase">Semester Berjalan</span>
                        <h5 class="fw-bold text-dark mb-0">Tahun Ajaran <?= esc($tahun_aktif['nama_tahun'] ?? '-') ?> (<?= esc($tahun_aktif['semester'] ?? '-') ?>)</h5>
                    </div>
                </div>
                <div>
                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2 fw-semibold">
                        <i class="bi bi-shield-check me-1"></i> Modul Nihai Siap Aktif
                    </span>
                </div>
            </div>
        </div>

        <!-- DAFTAR AGENDA NIHAI -->
        <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
            <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-3 px-md-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <h5 class="fw-bold text-dark mb-1"><i class="bi bi-collection-fill text-primary me-2"></i> Daftar Periode Ujian Nihai</h5>
                    <p class="text-muted small mb-0">Kelola mata ujian, plotting peserta santri, kriteria kelulusan, dan cetak transkrip nilai.</p>
                </div>
            </div>
            <div class="card-body px-3 px-md-4 pb-4 mt-2">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 text-nowrap">
                        <thead class="table-light">
                            <tr>
                                <th width="50" class="border-0 rounded-start-2 text-center">No</th>
                                <th class="border-0">Nama Agenda Nihai</th>
                                <th class="border-0">Program</th>
                                <th class="border-0 text-center">Total Ujian</th>
                                <th class="border-0 text-center">Peserta</th>
                                <th class="border-0 text-center">Status (Buka/Kunci)</th>
                                <th width="220" class="border-0 rounded-end-2 text-center">Aksi / Kelola</th>
                            </tr>
                        </thead>
                        <tbody class="border-top-0">
                            <?php $no = 1; foreach ($periode as $p): ?>
                            <tr>
                                <td class="text-center text-muted fw-semibold"><?= $no++ ?></td>
                                <td>
                                    <div class="fw-bold text-dark fs-6">
                                        <a href="<?= base_url('admin/nihai/ujian/' . $p['id']) ?>" class="text-dark text-decoration-none" title="Buka Detail Ujian">
                                            <?= esc($p['nama_periode']) ?> <i class="bi bi-box-arrow-up-right text-primary small ms-1" style="font-size: 0.75rem;"></i>
                                        </a>
                                    </div>
                                    <?php if (!empty($p['nama_periode_arab'])): ?>
                                        <div class="mt-1">
                                            <span class="badge-arabic-pill" dir="rtl"><?= esc($p['nama_periode_arab']) ?></span>
                                        </div>
                                    <?php endif; ?>
                                    <small class="text-muted d-block mt-1"><i class="bi bi-file-earmark-text me-1"></i>Format No: <?= esc($p['format_nomor_syahadah']) ?></small>
                                </td>
                                <td>
                                    <span class="badge bg-light text-primary border px-3 py-2 fw-semibold">
                                        <i class="bi bi-mortarboard me-1"></i><?= esc($p['nama_program']) ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <a href="<?= base_url('admin/nihai/ujian/' . $p['id']) ?>" class="text-decoration-none" title="Kelola Mata Ujian">
                                        <span class="badge bg-info bg-opacity-10 text-info rounded-pill px-3 py-1 fw-bold fs-6">
                                            <?= $p['total_ujian'] ?> Ujian
                                        </span>
                                    </a>
                                </td>
                                <td class="text-center">
                                    <a href="<?= base_url('admin/nihai/peserta/' . $p['id']) ?>" class="text-decoration-none" title="Kelola Peserta Santri">
                                        <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-1 fw-bold fs-6">
                                            <?= $p['total_peserta'] ?> Santri
                                        </span>
                                    </a>
                                </td>
                                <td class="text-center">
                                    <a href="javascript:void(0)" 
                                       class="btn btn-sm <?= ($p['status'] === 'Aktif') ? 'btn-success' : 'btn-secondary' ?> rounded-pill px-3 py-1 shadow-sm fw-semibold"
                                       onclick="togglePeriodeStatus(event, '<?= base_url('admin/nihai/toggle_status/' . $p['id']) ?>', '<?= ($p['status'] === 'Aktif') ? 'Selesai' : 'Aktif' ?>', '<?= esc(addslashes($p['nama_periode'])) ?>')"
                                       title="Klik untuk membuka/mengunci input nilai">
                                        <i class="bi <?= ($p['status'] === 'Aktif') ? 'bi-unlock-fill' : 'bi-lock-fill' ?> me-1"></i>
                                        <?= ($p['status'] === 'Aktif') ? 'Aktif (Buka)' : 'Selesai (Kunci)' ?>
                                    </a>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center align-items-center gap-1 flex-wrap">
                                        <a href="<?= base_url('admin/nihai/rekap/' . $p['id']) ?>" class="btn-action-print-indo" title="Buka Rekap Nilai & Cetak">
                                            <i class="bi bi-table me-1"></i> Rekap
                                        </a>
                                        <a href="<?= base_url('admin/nihai/export_excel/' . $p['id']) ?>" class="btn-action-print" title="Export Excel Matriks Nilai">
                                            <i class="bi bi-file-earmark-excel me-1"></i> Excel
                                        </a>
                                        <button type="button" class="btn-action-edit" data-bs-toggle="modal" data-bs-target="#modalEditPeriode<?= $p['id'] ?>" title="Edit Pengaturan Periode">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>
                                        <button type="button" class="btn-action-delete" onclick="confirmDelete(<?= $p['id'] ?>, '<?= esc(addslashes($p['nama_periode'])) ?>')" title="Hapus Periode">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <!-- MODAL EDIT PERIODE NIHAI -->
                            <div class="modal fade" id="modalEditPeriode<?= $p['id'] ?>" tabindex="-1">
                                <div class="modal-dialog modal-lg modal-dialog-centered">
                                    <div class="modal-content border-0 shadow-lg rounded-4">
                                        <div class="modal-header border-bottom-0 pb-0 pt-4 px-4">
                                            <h5 class="modal-title fw-bold text-dark"><i class="bi bi-pencil-square text-primary me-2"></i> Edit Agenda Periode Nihai</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form action="<?= base_url('admin/nihai/save_periode') ?>" method="post">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="id" value="<?= $p['id'] ?>">
                                            <input type="hidden" name="id_tahun_ajaran" value="<?= esc($p['id_tahun_ajaran']) ?>">

                                            <div class="modal-body p-4">
                                                <div class="row g-3">
                                                    <div class="col-12 col-md-6">
                                                        <label class="form-label text-muted small fw-bold">Pilih Program Studi / Jenjang <span class="text-danger">*</span></label>
                                                        <select name="id_program" class="form-select rounded-3 py-2" required>
                                                            <?php foreach ($programs as $prog): ?>
                                                                <option value="<?= $prog['id'] ?>" <?= $p['id_program'] == $prog['id'] ? 'selected' : '' ?>>
                                                                    <?= esc($prog['nama_program']) ?>
                                                                </option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                    </div>
                                                    <div class="col-12 col-md-6">
                                                        <label class="form-label text-muted small fw-bold">Status Agenda</label>
                                                        <select name="status" class="form-select rounded-3 py-2">
                                                            <option value="Aktif" <?= $p['status'] === 'Aktif' ? 'selected' : '' ?>>Aktif</option>
                                                            <option value="Selesai" <?= $p['status'] === 'Selesai' ? 'selected' : '' ?>>Selesai</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-12 col-md-6">
                                                        <label class="form-label text-muted small fw-bold">Nama Agenda Ujian (Indonesia) <span class="text-danger">*</span></label>
                                                        <input type="text" name="nama_periode" class="form-control rounded-3 py-2" value="<?= esc($p['nama_periode']) ?>" required>
                                                    </div>
                                                    <div class="col-12 col-md-6">
                                                        <label class="form-label text-muted small fw-bold">Nama Agenda (Aksara Arab)</label>
                                                        <input type="text" name="nama_periode_arab" class="form-control rounded-3 py-2 text-end" dir="rtl" value="<?= esc($p['nama_periode_arab']) ?>" placeholder="Contoh: الامتحان النهائي">
                                                    </div>
                                                    <div class="col-12 col-md-4">
                                                        <label class="form-label text-muted small fw-bold">Tanggal Mulai Ujian</label>
                                                        <input type="date" name="tgl_mulai" class="form-control rounded-3 py-2" value="<?= $p['tgl_mulai'] ? date('Y-m-d', strtotime($p['tgl_mulai'])) : '' ?>">
                                                    </div>
                                                    <div class="col-12 col-md-4">
                                                        <label class="form-label text-muted small fw-bold">Batas Akhir Input Nilai <span class="text-danger">*</span></label>
                                                        <input type="date" name="tgl_selesai" class="form-control rounded-3 py-2" value="<?= $p['tgl_selesai'] ? date('Y-m-d', strtotime($p['tgl_selesai'])) : '' ?>" required>
                                                    </div>
                                                    <div class="col-12 col-md-4">
                                                        <label class="form-label text-muted small fw-bold">Titimangsa Transkrip (Tanggal)</label>
                                                        <input type="date" name="tgl_titimangsa" class="form-control rounded-3 py-2" value="<?= $p['tgl_titimangsa'] ? date('Y-m-d', strtotime($p['tgl_titimangsa'])) : '' ?>">
                                                    </div>
                                                    <div class="col-12 col-md-4">
                                                        <label class="form-label text-muted small fw-bold">Tempat Titimangsa</label>
                                                        <input type="text" name="tempat_titimangsa" class="form-control rounded-3 py-2" value="<?= esc($p['tempat_titimangsa'] ?: 'Ciamis') ?>">
                                                    </div>
                                                    <div class="col-12 col-md-8">
                                                        <label class="form-label text-muted small fw-bold">Nama Pimpinan Penandatangan Transkrip <span class="text-danger">*</span></label>
                                                        <input type="text" name="nama_pimpinan" class="form-control rounded-3 py-2" value="<?= esc($p['nama_pimpinan'] ?: 'Pimpinan Pondok Pesantren') ?>" required>
                                                    </div>
                                                    <div class="col-12 col-md-6">
                                                        <label class="form-label text-muted small fw-bold">Format Template Nomor Ijazah/Syahadah</label>
                                                        <input type="text" name="format_nomor_syahadah" class="form-control rounded-3 py-2" value="<?= esc($p['format_nomor_syahadah'] ?: '{NO}/PONTREN-NI/NIHAI/{TAHUN}') ?>">
                                                    </div>
                                                    <div class="col-12 col-md-6">
                                                        <label class="form-label text-muted small fw-bold">Syarat Minimal Total Poin Lulus</label>
                                                        <input type="number" step="0.01" name="min_total_poin_lulus" class="form-control rounded-3 py-2" value="<?= esc($p['min_total_poin_lulus'] ?: '600.00') ?>" required>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer border-top-0 pt-0 px-4 pb-4">
                                                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold"><i class="bi bi-check2-circle me-1"></i> Simpan Perubahan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>

                            <?php if (empty($periode)): ?>
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <i class="bi bi-inbox fs-1 d-block mb-2 text-secondary opacity-50"></i>
                                    Belum ada agenda Ujian Nihai yang dibuat pada semester aktif ini.<br>
                                    <small class="text-muted">Klik tombol <strong>"Buat Agenda Nihai Baru"</strong> di atas untuk memulai setup.</small>
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MODAL TAMBAH PERIODE NIHAI -->
<div class="modal fade" id="modalTambahPeriode" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-bottom-0 pb-0 pt-4 px-4">
                <h5 class="modal-title fw-bold text-dark"><i class="bi bi-plus-circle-fill text-primary me-2"></i> Buat Agenda Nihai Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= base_url('admin/nihai/save_periode') ?>" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="id_tahun_ajaran" value="<?= esc($tahun_aktif['id'] ?? 0) ?>">

                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label class="form-label text-muted small fw-bold">Pilih Program Studi / Jenjang <span class="text-danger">*</span></label>
                            <select name="id_program" class="form-select rounded-3 py-2" required>
                                <option value="">-- Pilih Program --</option>
                                <?php foreach ($programs as $prog): ?>
                                    <option value="<?= $prog['id'] ?>"><?= esc($prog['nama_program']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label text-muted small fw-bold">Status Agenda</label>
                            <select name="status" class="form-select rounded-3 py-2">
                                <option value="Aktif" selected>Aktif</option>
                                <option value="Selesai">Selesai</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label text-muted small fw-bold">Nama Agenda Ujian (Indonesia) <span class="text-danger">*</span></label>
                            <input type="text" name="nama_periode" class="form-control rounded-3 py-2" placeholder="Contoh: Imtihan Nihai Aliyah Angkatan IX 2026/2027" required>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label text-muted small fw-bold">Nama Agenda (Aksara Arab)</label>
                            <input type="text" name="nama_periode_arab" class="form-control rounded-3 py-2 text-end" dir="rtl" placeholder="Contoh: الامتحان النهائي للمرحلة العالية">
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label text-muted small fw-bold">Tanggal Mulai Ujian</label>
                            <input type="date" name="tgl_mulai" class="form-control rounded-3 py-2" value="<?= date('Y-m-d') ?>">
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label text-muted small fw-bold">Batas Akhir Input Nilai <span class="text-danger">*</span></label>
                            <input type="date" name="tgl_selesai" class="form-control rounded-3 py-2" value="<?= date('Y-m-d', strtotime('+3 months')) ?>" required>
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label text-muted small fw-bold">Titimangsa Transkrip (Tanggal)</label>
                            <input type="date" name="tgl_titimangsa" class="form-control rounded-3 py-2" value="<?= date('Y-m-d', strtotime('+4 months')) ?>">
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label text-muted small fw-bold">Tempat Titimangsa</label>
                            <input type="text" name="tempat_titimangsa" class="form-control rounded-3 py-2" value="Ciamis">
                        </div>
                        <div class="col-12 col-md-8">
                            <label class="form-label text-muted small fw-bold">Nama Pimpinan Penandatangan Transkrip <span class="text-danger">*</span></label>
                            <input type="text" name="nama_pimpinan" class="form-control rounded-3 py-2" placeholder="Nama Pimpinan Pondok Pesantren" value="Pimpinan Pondok Pesantren" required>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label text-muted small fw-bold">Format Template Nomor Ijazah/Syahadah</label>
                            <input type="text" name="format_nomor_syahadah" class="form-control rounded-3 py-2" value="{NO}/PONTREN-NI/NIHAI/{TAHUN}">
                            <small class="text-muted" style="font-size: 0.75rem;">Gunakan tag <code>{NO}</code> untuk nomor urut dan <code>{TAHUN}</code> untuk tahun.</small>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label text-muted small fw-bold">Syarat Minimal Total Poin Lulus</label>
                            <input type="number" step="0.01" name="min_total_poin_lulus" class="form-control rounded-3 py-2" value="600.00" required>
                            <small class="text-muted" style="font-size: 0.75rem;">Total akumulasi nilai seluruh ujian untuk dinyatakan Lulus.</small>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0 px-4 pb-4">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold"><i class="bi bi-save me-1"></i> Simpan Agenda Nihai</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- FORM HAPUS -->
<form id="formDeletePeriode" action="<?= base_url('admin/nihai/delete_periode') ?>" method="post" style="display:none;">
    <?= csrf_field() ?>
    <input type="hidden" name="id" id="delete_periode_id">
</form>

<script>
function confirmDelete(id, nama) {
    Swal.fire({
        title: 'Hapus Agenda Nihai?',
        html: `Apakah Anda yakin ingin menghapus agenda <b>${nama || ''}</b>?<br><span class="text-danger small">Perhatian: Seluruh mata ujian, plotting peserta, dan nilai di dalamnya akan ikut terhapus permanen!</span>`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#64748b',
        confirmButtonText: '<i class="bi bi-trash me-1"></i> Ya, Hapus',
        cancelButtonText: 'Batal',
        customClass: { popup: 'rounded-4 border-0 shadow-lg' }
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('delete_periode_id').value = id;
            document.getElementById('formDeletePeriode').submit();
        }
    });
}

function togglePeriodeStatus(e, url, nextStatus, nama) {
    if (e) e.preventDefault();
    const isLocking = (nextStatus === 'Selesai');
    Swal.fire({
        title: isLocking ? 'Kunci Penilaian Nihai?' : 'Buka Penilaian Nihai?',
        html: isLocking
            ? `Status agenda <b>${nama}</b> akan diubah menjadi <span class="badge bg-danger">Selesai</span>.<br><span class="text-muted small">Seluruh form penginputan nilai guru penguji akan dikunci otomatis (Read-Only).</span>`
            : `Status agenda <b>${nama}</b> akan diubah menjadi <span class="badge bg-success">Aktif</span>.<br><span class="text-muted small">Guru penguji dapat kembali menginput dan memperbarui nilai santri.</span>`,
        icon: isLocking ? 'warning' : 'question',
        showCancelButton: true,
        confirmButtonColor: isLocking ? '#dc2626' : '#10b981',
        cancelButtonColor: '#64748b',
        confirmButtonText: isLocking ? '<i class="bi bi-lock-fill me-1"></i> Ya, Kunci Penilaian' : '<i class="bi bi-unlock-fill me-1"></i> Ya, Buka Penilaian',
        cancelButtonText: 'Batal',
        customClass: { popup: 'rounded-4 border-0 shadow-lg' }
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = url;
        }
    });
}
</script>

<?= view('layout/footer') ?>
