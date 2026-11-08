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
            <h3 class="m-0 text-white fw-bold"><i class="bi bi-journal-bookmark-fill me-2"></i> Mata Ujian Nihai</h3>
            <p class="text-white-50 mb-0 small">Kelola daftar 10–20 jenis mata ujian, penetapan guru penguji, dan batas waktu penilaian.</p>
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <?php if (!empty($semua_periode) && count($semua_periode) > 1): ?>
                <div class="header-select-agenda">
                    <span class="agenda-label"><i class="bi bi-calendar3"></i> Agenda:</span>
                    <select class="form-select form-select-sm" onchange="location.href='<?= base_url('admin/nihai/ujian/') ?>/' + this.value">
                        <?php foreach ($semua_periode as $sp): ?>
                            <option value="<?= $sp['id'] ?>" <?= $sp['id'] == $periode['id'] ? 'selected' : '' ?>>
                                <?= esc($sp['nama_program']) ?> - <?= esc($sp['nama_periode']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            <?php endif; ?>
            <button class="btn btn-header-light" data-bs-toggle="modal" data-bs-target="#modalTambahUjian">
                <i class="bi bi-plus-circle me-1"></i> Tambah Mata Ujian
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
            <a class="nihai-tab-link active" href="<?= base_url('admin/nihai/ujian/' . $periode['id']) ?>">
                <i class="bi bi-journal-bookmark"></i> 1. Daftar Mata Ujian <span class="nihai-tab-badge"><?= count($ujian) ?></span>
            </a>
            <a class="nihai-tab-link" href="<?= base_url('admin/nihai/peserta/' . $periode['id']) ?>">
                <i class="bi bi-people-fill"></i> 2. Ploting Peserta
            </a>
            <a class="nihai-tab-link" href="<?= base_url('admin/nihai/predikat/' . $periode['id']) ?>">
                <i class="bi bi-sliders"></i> 3. Pengaturan Predikat
            </a>
            <a class="nihai-tab-link" href="<?= base_url('admin/nihai/rekap/' . $periode['id']) ?>">
                <i class="bi bi-printer-fill"></i> 4. Rekap dan Cetak
            </a>
            <a class="nihai-tab-link" href="<?= base_url('admin/nihai/pengaturan/' . $periode['id']) ?>">
                <i class="bi bi-file-earmark-text-fill"></i> 5. Pengaturan Dokumen & SKL
            </a>
        </div>

        <!-- TABLE CARD -->
        <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden mb-4">
            <div class="card-header bg-white py-3 px-4 border-0 d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <h5 class="fw-bold mb-0 text-dark">Daftar Mata Ujian (<?= esc($periode['nama_periode']) ?>)</h5>
                    <span class="text-muted small">Total: <strong><?= count($ujian) ?></strong> jenis ujian terdaftar</span>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <div class="input-group input-group-sm" style="max-width: 250px;">
                        <span class="input-group-text bg-light border-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" id="searchMataUjian" class="form-control bg-light border-0" placeholder="Cari mata ujian / penguji...">
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 text-nowrap" data-no-pagination="true">
                    <thead class="bg-light">
                        <tr>
                            <th class="text-center" style="width: 60px;">No</th>
                            <th>Mata Ujian (Indonesia / Arab)</th>
                            <th>Guru Penguji</th>
                            <th class="text-center">KKM</th>
                            <th class="text-center">Status Akses</th>
                            <th class="text-center">Kriteria</th>
                            <th class="text-center" style="width: 130px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($ujian)): ?>
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="bi bi-journal-x display-6 d-block mb-2 text-secondary opacity-50"></i>
                                    Belum ada mata ujian yang ditambahkan untuk periode ini.<br>
                                    Klik tombol <strong>Tambah Mata Ujian</strong> untuk menambahkan ujian baru.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($ujian as $idx => $u): ?>
                                <tr class="row-ujian">
                                    <td class="text-center fw-bold text-muted"><?= $u['urutan'] ?: ($idx + 1) ?></td>
                                    <td>
                                        <div class="fw-bold text-dark fs-6"><?= esc($u['nama_ujian']) ?></div>
                                        <?php if (!empty($u['nama_ujian_arab'])): ?>
                                            <div class="mt-1">
                                                <span class="badge-arabic-pill" dir="rtl"><?= esc($u['nama_ujian_arab']) ?></span>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="avatar-sm bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                                <i class="bi bi-person-badge"></i>
                                            </div>
                                            <div class="fw-semibold"><?= esc($u['nama_guru']) ?></div>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-secondary bg-opacity-10 text-dark fw-bold px-2 py-1">
                                            <?= number_format($u['kkm'], 0) ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <?php if ($periode['status'] === 'Aktif'): ?>
                                            <span class="badge bg-success bg-opacity-10 text-success border border-success-subtle rounded-pill px-3 py-1">
                                                <i class="bi bi-unlock-fill me-1"></i> Terbuka
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-danger bg-opacity-10 text-danger border border-danger-subtle rounded-pill px-3 py-1">
                                                <i class="bi bi-lock-fill me-1"></i> Terkunci
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-info bg-opacity-10 text-info fw-bold px-2 py-1 rounded-pill">
                                            <?= $u['total_kriteria'] ?> Kriteria
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex align-items-center justify-content-center gap-1">
                                            <button type="button" class="btn-action-edit" data-bs-toggle="modal" data-bs-target="#modalEditUjian<?= $u['id'] ?>" title="Edit Ujian">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>
                                            <button type="button" class="btn-action-delete" onclick="hapusUjianSwal(<?= $u['id'] ?>, '<?= esc($u['nama_ujian'], 'js') ?>')" title="Hapus Ujian">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>

                                <!-- MODAL EDIT UJIAN -->
                                <div class="modal fade" id="modalEditUjian<?= $u['id'] ?>" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content border-0 shadow-lg rounded-4">
                                            <form action="<?= base_url('admin/nihai/save_ujian') ?>" method="post">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="id" value="<?= $u['id'] ?>">
                                                <input type="hidden" name="id_periode" value="<?= $periode['id'] ?>">
                                                <div class="modal-header border-0 pb-0">
                                                    <h5 class="modal-title fw-bold">Edit Mata Ujian</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label class="form-label fw-semibold">Nama Mata Ujian (Indonesia) <span class="text-danger">*</span></label>
                                                        <input type="text" name="nama_ujian" class="form-control" value="<?= esc($u['nama_ujian']) ?>" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label fw-semibold">Nama Mata Ujian (Bahasa Arab)</label>
                                                        <input type="text" name="nama_ujian_arab" class="form-control text-end font-arabic fs-5" dir="rtl" value="<?= esc($u['nama_ujian_arab']) ?>" placeholder="misal: الإملاء والخط">
                                                        <div class="form-text">Akan dicetak pada Transkrip Syahadah (Kasyful Darajat).</div>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label fw-semibold">Guru Penguji <span class="text-danger">*</span></label>
                                                        <select name="id_guru_penguji" class="form-select" required>
                                                            <option value="">-- Pilih Guru Penguji --</option>
                                                            <?php foreach ($guru as $g): ?>
                                                                <option value="<?= $g['id'] ?>" <?= $u['id_guru_penguji'] == $g['id'] ? 'selected' : '' ?>>
                                                                    <?= esc($g['nama']) ?>
                                                                </option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label fw-semibold">KKM Nilai</label>
                                                            <input type="number" step="0.01" name="kkm" class="form-control" value="<?= esc($u['kkm']) ?>" required>
                                                        </div>
                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label fw-semibold">No Urut Tampil</label>
                                                            <input type="number" name="urutan" class="form-control" value="<?= esc($u['urutan']) ?>" required>
                                                        </div>
                                                    </div>
                                                    <div class="alert alert-light border small rounded-3 mb-0 text-muted">
                                                        <i class="bi bi-info-circle text-primary me-1"></i> Penilaian guru terbuka jika status Agenda Nihai <strong>Aktif</strong>, dan terkunci jika <strong>Selesai</strong>.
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

        <!-- FORM DELETE UJIAN GLOBAL (SweetAlert2 Triggered) -->
        <form id="formHapusUjianGlobal" action="<?= base_url('admin/nihai/delete_ujian') ?>" method="post" style="display: none;">
            <?= csrf_field() ?>
            <input type="hidden" name="id" id="hapus_ujian_id" value="">
            <input type="hidden" name="id_periode" value="<?= $periode['id'] ?>">
        </form>
    </div>
</div>

<!-- MODAL TAMBAH UJIAN -->
<div class="modal fade" id="modalTambahUjian" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form action="<?= base_url('admin/nihai/save_ujian') ?>" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="id_periode" value="<?= $periode['id'] ?>">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold">Tambah Mata Ujian Nihai Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Mata Ujian (Indonesia) <span class="text-danger">*</span></label>
                        <input type="text" name="nama_ujian" class="form-control" placeholder="misal: Praktik Mengajar (Tadris), Tahfidz Quran, Pidato 3 Bahasa" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Mata Ujian (Bahasa Arab)</label>
                        <input type="text" name="nama_ujian_arab" class="form-control text-end" dir="rtl" placeholder="misal: التدريس والتطبيق">
                        <div class="form-text">Akan dicetak pada Transkrip Syahadah (Kasyful Darajat).</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Guru Penguji / Penilai <span class="text-danger">*</span></label>
                        <select name="id_guru_penguji" class="form-select" required>
                            <option value="">-- Pilih Guru Penguji --</option>
                            <?php foreach ($guru as $g): ?>
                                <option value="<?= $g['id'] ?>"><?= esc($g['nama']) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <div class="form-text">Guru ini yang berwenang mengatur kriteria & menginput nilai santri.</div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">KKM Nilai</label>
                            <input type="number" step="0.01" name="kkm" class="form-control" value="60" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">No Urut Tampil</label>
                            <input type="number" name="urutan" class="form-control" value="<?= count($ujian) + 1 ?>" required>
                        </div>
                    </div>
                    <div class="alert alert-light border small rounded-3 mb-0 text-muted">
                        <i class="bi bi-info-circle text-primary me-1"></i> Penilaian guru terbuka selama status Agenda Nihai <strong>Aktif</strong>. Admin dapat mengunci atau membuka akses penilaian dari tabel Agenda Nihai.
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">Simpan Mata Ujian</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function hapusUjianSwal(id, nama) {
    Swal.fire({
        title: 'Hapus Mata Ujian?',
        html: `Apakah Anda yakin ingin menghapus mata ujian <b>${nama}</b>?<br><small class="text-danger mt-1 d-block"><i class="bi bi-exclamation-triangle"></i> Seluruh kriteria penilaian dan rekaman nilai santri pada ujian ini akan dihapus permanen.</small>`,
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
            document.getElementById('hapus_ujian_id').value = id;
            document.getElementById('formHapusUjianGlobal').submit();
        }
    });
}

document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchMataUjian');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const query = this.value.toLowerCase().trim();
            const rows = document.querySelectorAll('.row-ujian');
            rows.forEach(function(row) {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(query) ? '' : 'none';
            });
        });
    }
});
</script>

<?= view('layout/footer') ?>
