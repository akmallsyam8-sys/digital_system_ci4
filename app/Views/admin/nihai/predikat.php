<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<div class="content-wrapper">
    <!-- PAGE HEADER -->
    <div class="page-header-card">
        <div>
            <div class="d-flex align-items-center flex-wrap gap-2 mb-2">
                <a href="<?= base_url('admin/nihai') ?>" class="btn-header-back">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
                <span class="badge-header-glass">
                    <i class="bi bi-mortarboard-fill opacity-75"></i>
                    <?= esc($periode['nama_program']) ?> <span class="opacity-50 mx-1">&bull;</span> <?= esc($periode['nama_tahun']) ?> (<?= esc($periode['semester']) ?>)
                </span>
            </div>
            <h3 class="m-0 text-white fw-bold"><i class="bi bi-trophy-fill me-2"></i> Master Predikat & Syarat Kelulusan</h3>
            <p class="text-white-50 mb-0 small">Atur rentang total poin akumulasi untuk menentukan predikat kelulusan (Mumtaz, Jayyid Jiddan, Jayyid, Maqbul, Rasib).</p>
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <?php if (!empty($semua_periode) && count($semua_periode) > 1): ?>
                <div class="header-select-agenda">
                    <span class="agenda-label"><i class="bi bi-calendar3"></i> Agenda:</span>
                    <select class="form-select form-select-sm" onchange="location.href='<?= base_url('admin/nihai/predikat/') ?>/' + this.value">
                        <?php foreach ($semua_periode as $sp): ?>
                            <option value="<?= $sp['id'] ?>" <?= $sp['id'] == $periode['id'] ? 'selected' : '' ?>>
                                <?= esc($sp['nama_program']) ?> - <?= esc($sp['nama_periode']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            <?php endif; ?>
            <button class="btn btn-header-light" data-bs-toggle="modal" data-bs-target="#modalTambahPredikat">
                <i class="bi bi-plus-circle me-1"></i> Tambah Predikat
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

        <!-- NAV TABS PERIODE (Segmented Control Modern) -->
        <div class="nihai-tabs-container mb-4">
            <a class="nihai-tab-link" href="<?= base_url('admin/nihai/ujian/' . $periode['id']) ?>">
                <i class="bi bi-journal-bookmark"></i> 1. Daftar Mata Ujian
            </a>
            <a class="nihai-tab-link" href="<?= base_url('admin/nihai/peserta/' . $periode['id']) ?>">
                <i class="bi bi-people-fill"></i> 2. Ploting Peserta
            </a>
            <a class="nihai-tab-link active" href="<?= base_url('admin/nihai/predikat/' . $periode['id']) ?>">
                <i class="bi bi-trophy"></i> 3. Pengaturan Predikat <span class="nihai-tab-badge"><?= count($predikat) ?></span>
            </a>
            <a class="nihai-tab-link" href="<?= base_url('admin/nihai/rekap/' . $periode['id']) ?>">
                <i class="bi bi-printer-fill"></i> 4. Rekap dan Cetak
            </a>
            <a class="nihai-tab-link" href="<?= base_url('admin/nihai/pengaturan/' . $periode['id']) ?>">
                <i class="bi bi-file-earmark-text-fill"></i> 5. Pengaturan Dokumen & SKL
            </a>
        </div>

        <!-- INFO CARD -->
        <div class="stat-card-modern mb-4">
            <div class="d-flex align-items-start gap-3">
                <div class="bg-warning bg-opacity-10 text-warning rounded-4 p-3 d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                    <i class="bi bi-info-circle fs-3"></i>
                </div>
                <div>
                    <h6 class="fw-bold mb-1 text-dark">Mekanisme Penentuan Kelulusan Berbasis Total Poin</h6>
                    <p class="text-muted small mb-0">
                        Kelulusan Nihai dihitung dari <strong>Total Akumulasi Poin</strong> seluruh mata ujian yang diikuti peserta. Sistem akan mencocokkan total poin yang diraih dengan rentang batas bawah (Min Poin) dan batas atas (Max Poin) di bawah ini. Standar nilai kelulusan minimal periode ini adalah: <span class="badge bg-primary text-white fw-bold px-2 py-1"><?= number_format($periode['min_total_poin_lulus'], 2) ?> Poin</span>.
                    </p>
                </div>
            </div>
        </div>

        <!-- TABLE CARD -->
        <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden mb-4">
            <div class="card-header bg-white py-3 px-4 border-0 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0 text-dark">Daftar Predikat Kelulusan (<?= esc($periode['nama_periode']) ?>)</h5>
                <span class="badge bg-light text-secondary border px-3 py-2 rounded-pill">
                    <?= count($predikat) ?> Kategori Predikat
                </span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 text-nowrap" data-no-pagination="true">
                    <thead class="bg-light">
                        <tr>
                            <th class="text-center" style="width: 60px;">Urutan</th>
                            <th>Nama Predikat (Indonesia / Arab)</th>
                            <th class="text-center">Rentang Poin (Min - Max)</th>
                            <th class="text-center">Status Kelulusan</th>
                            <th>Keterangan</th>
                            <th class="text-center" style="width: 130px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($predikat)): ?>
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    Belum ada data predikat kelulusan.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($predikat as $p): ?>
                                <tr>
                                    <td class="text-center fw-bold text-muted"><?= $p['urutan'] ?></td>
                                    <td>
                                        <div class="fw-bold text-dark fs-6"><?= esc($p['nama_predikat']) ?></div>
                                        <?php if (!empty($p['nama_predikat_arab'])): ?>
                                            <div class="mt-1">
                                                <span class="badge-arabic-pill" dir="rtl"><?= esc($p['nama_predikat_arab']) ?></span>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-light text-dark border px-3 py-2 font-monospace fs-6">
                                            <?= number_format($p['min_poin'], 2) ?> &mdash; <?= number_format($p['max_poin'], 2) ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <?php if ($p['status_kelulusan'] === 'Lulus'): ?>
                                            <span class="badge bg-success bg-opacity-10 text-success border border-success-subtle px-3 py-1 rounded-pill fw-semibold">
                                                <i class="bi bi-check-circle me-1"></i> Lulus
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-danger bg-opacity-10 text-danger border border-danger-subtle px-3 py-1 rounded-pill fw-semibold">
                                                <i class="bi bi-x-circle me-1"></i> Tidak Lulus
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="text-muted small"><?= esc($p['keterangan'] ?: '-') ?></span>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex align-items-center justify-content-center gap-1">
                                            <button type="button" class="btn-action-edit" data-bs-toggle="modal" data-bs-target="#modalEditPredikat<?= $p['id'] ?>" title="Edit Predikat">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>
                                            <button type="button" class="btn-action-delete" onclick="hapusPredikatSwal(<?= $p['id'] ?>, '<?= esc($p['nama_predikat'], 'js') ?>')" title="Hapus Predikat">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>

                                <!-- MODAL EDIT PREDIKAT -->
                                <div class="modal fade" id="modalEditPredikat<?= $p['id'] ?>" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content border-0 shadow-lg rounded-4">
                                            <form action="<?= base_url('admin/nihai/save_predikat') ?>" method="post">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="id" value="<?= $p['id'] ?>">
                                                <input type="hidden" name="id_periode" value="<?= $periode['id'] ?>">
                                                <div class="modal-header border-0 pb-0">
                                                    <h5 class="modal-title fw-bold">Edit Predikat Kelulusan</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label class="form-label fw-semibold">Nama Predikat (Indonesia) <span class="text-danger">*</span></label>
                                                        <input type="text" name="nama_predikat" class="form-control" value="<?= esc($p['nama_predikat']) ?>" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label fw-semibold">Nama Predikat (Arab)</label>
                                                        <input type="text" name="nama_predikat_arab" class="form-control text-end font-arabic fs-5" dir="rtl" value="<?= esc($p['nama_predikat_arab']) ?>" placeholder="misal: ممتاز">
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label fw-semibold">Minimal Total Poin <span class="text-danger">*</span></label>
                                                            <input type="number" step="0.01" name="min_poin" class="form-control" value="<?= esc($p['min_poin']) ?>" required>
                                                        </div>
                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label fw-semibold">Maksimal Total Poin <span class="text-danger">*</span></label>
                                                            <input type="number" step="0.01" name="max_poin" class="form-control" value="<?= esc($p['max_poin']) ?>" required>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label fw-semibold">Status Kelulusan</label>
                                                            <select name="status_kelulusan" class="form-select">
                                                                <option value="Lulus" <?= $p['status_kelulusan'] === 'Lulus' ? 'selected' : '' ?>>Lulus</option>
                                                                <option value="Tidak Lulus" <?= $p['status_kelulusan'] === 'Tidak Lulus' ? 'selected' : '' ?>>Tidak Lulus</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label fw-semibold">Urutan Prioritas</label>
                                                            <input type="number" name="urutan" class="form-control" value="<?= esc($p['urutan']) ?>" required>
                                                        </div>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label fw-semibold">Keterangan / Catatan Tambahan</label>
                                                        <input type="text" name="keterangan" class="form-control" value="<?= esc($p['keterangan']) ?>">
                                                    </div>
                                                </div>
                                                <div class="modal-footer border-0 pt-0">
                                                    <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn btn-primary rounded-pill px-4">Simpan Perubahan</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- FORM DELETE PREDIKAT GLOBAL (SweetAlert2 Triggered) -->
        <form id="formHapusPredikatGlobal" action="<?= base_url('admin/nihai/delete_predikat') ?>" method="post" style="display: none;">
            <?= csrf_field() ?>
            <input type="hidden" name="id" id="hapus_predikat_id" value="">
            <input type="hidden" name="id_periode" value="<?= $periode['id'] ?>">
        </form>
    </div>
</div>

<!-- MODAL TAMBAH PREDIKAT -->
<div class="modal fade" id="modalTambahPredikat" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form action="<?= base_url('admin/nihai/save_predikat') ?>" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="id_periode" value="<?= $periode['id'] ?>">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold">Tambah Predikat Kelulusan Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Predikat (Indonesia) <span class="text-danger">*</span></label>
                        <input type="text" name="nama_predikat" class="form-control" placeholder="misal: Mumtaz, Jayyid Jiddan, Jayyid, Maqbul" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Predikat (Arab)</label>
                        <input type="text" name="nama_predikat_arab" class="form-control text-end" dir="rtl" placeholder="misal: ممتاز">
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Minimal Total Poin <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" name="min_poin" class="form-control" placeholder="misal: 900.00" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Maksimal Total Poin <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" name="max_poin" class="form-control" placeholder="misal: 2000.00" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Status Kelulusan</label>
                            <select name="status_kelulusan" class="form-select">
                                <option value="Lulus">Lulus</option>
                                <option value="Tidak Lulus">Tidak Lulus</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Urutan Prioritas</label>
                            <input type="number" name="urutan" class="form-control" value="<?= count($predikat) + 1 ?>" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Keterangan / Catatan Tambahan</label>
                        <input type="text" name="keterangan" class="form-control" placeholder="misal: Dengan Pujian Tertinggi">
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">Simpan Predikat</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function hapusPredikatSwal(id, nama) {
    Swal.fire({
        title: 'Hapus Predikat?',
        html: `Apakah Anda yakin ingin menghapus predikat <b>${nama}</b> dari periode ini?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#64748b',
        confirmButtonText: '<i class="bi bi-trash me-1"></i> Ya, Hapus',
        cancelButtonText: 'Batal',
        reverseButtons: true,
        customClass: {
            popup: 'rounded-4 shadow-lg',
            confirmButton: 'rounded-pill px-4',
            cancelButton: 'rounded-pill px-3'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('hapus_predikat_id').value = id;
            document.getElementById('formHapusPredikatGlobal').submit();
        }
    });
}
</script>

<?= view('layout/footer') ?>

