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
            <h3 class="m-0 text-white fw-bold"><i class="bi bi-people-fill me-2"></i> Plotting Peserta Santri Nihai</h3>
            <p class="text-white-50 mb-0 small">Tetapkan santri tingkat akhir yang berhak mengikuti ujian kelulusan nihai dan generate nomor syahadah otomatis.</p>
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <?php if (!empty($semua_periode) && count($semua_periode) > 1): ?>
                <div class="header-select-agenda">
                    <span class="agenda-label"><i class="bi bi-calendar3"></i> Agenda:</span>
                    <select class="form-select form-select-sm" onchange="location.href='<?= base_url('admin/nihai/peserta/') ?>/' + this.value">
                        <?php foreach ($semua_periode as $sp): ?>
                            <option value="<?= $sp['id'] ?>" <?= $sp['id'] == $periode['id'] ? 'selected' : '' ?>>
                                <?= esc($sp['nama_program']) ?> - <?= esc($sp['nama_periode']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            <?php endif; ?>
            <a href="#sectionTambahPeserta" class="btn btn-header-light">
                <i class="bi bi-person-plus me-1"></i> Plotting Santri Baru
            </a>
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
            <a class="nihai-tab-link active" href="<?= base_url('admin/nihai/peserta/' . $periode['id']) ?>">
                <i class="bi bi-people-fill"></i> 2. Ploting Peserta <span class="nihai-tab-badge"><?= count($peserta) ?></span>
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

        <!-- STATS INFO -->
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="stat-card-modern d-flex align-items-center gap-3">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-4 p-3 d-flex align-items-center justify-content-center" style="width: 54px; height: 54px;">
                        <i class="bi bi-person-check fs-3"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-semibold">Total Santri Terdaftar</div>
                        <div class="fs-4 fw-bold text-dark"><?= count($peserta) ?> <span class="fs-6 fw-normal text-muted">Santri</span></div>
                    </div>
                </div>
            </div>
            <div class="col-md-8">
                <div class="stat-card-modern d-flex align-items-center gap-3">
                    <div class="bg-info bg-opacity-10 text-info rounded-4 p-3 d-flex align-items-center justify-content-center" style="width: 54px; height: 54px;">
                        <i class="bi bi-card-heading fs-3"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-semibold">Format Nomor Syahadah / Ijazah</div>
                        <div class="fs-6 fw-bold text-primary font-monospace"><?= esc($periode['format_nomor_syahadah']) ?></div>
                        <div class="text-muted small">Nomor di-generate secara berurutan otomatis (misal: 001, 002, dst).</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- TABEL PESERTA TERDAFTAR -->
        <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden mb-5">
            <div class="card-header bg-white py-3 px-4 border-0 d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <h5 class="fw-bold mb-0 text-dark">Daftar Peserta Nihai Terdaftar</h5>
                    <span class="text-muted small">Total: <strong><?= count($peserta) ?></strong> peserta aktif di periode ini</span>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <div class="input-group input-group-sm" style="max-width: 250px;">
                        <span class="input-group-text bg-light border-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" id="searchPesertaTerdaftar" class="form-control bg-light border-0" placeholder="Cari santri terdaftar...">
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 text-nowrap">
                    <thead class="bg-light">
                        <tr>
                            <th class="text-center" style="width: 50px;">No</th>
                            <th>Nomor Syahadah</th>
                            <th>NIS</th>
                            <th>Nama Santri</th>
                            <th>Kelas Asal</th>
                            <th class="text-center">Total Poin</th>
                            <th class="text-center">Predikat</th>
                            <th class="text-center">Status</th>
                            <th class="text-center" style="width: 140px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($peserta)): ?>
                            <tr>
                                <td colspan="9" class="text-center py-5 text-muted">
                                    <i class="bi bi-people display-6 d-block mb-2 text-secondary opacity-50"></i>
                                    Belum ada santri yang di-plotting ke periode ini.<br>
                                    Gunakan form <strong>Plotting Santri Baru</strong> di bawah untuk memilih santri tingkat akhir.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($peserta as $idx => $p): ?>
                                <tr class="row-peserta">
                                    <td class="text-center text-muted fw-bold"><?= $idx + 1 ?></td>
                                    <td>
                                        <span class="badge bg-light text-dark border font-monospace px-2 py-1">
                                            <?= esc($p['nomor_syahadah'] ?: '-') ?>
                                        </span>
                                    </td>
                                    <td class="font-monospace text-muted"><?= esc($p['nis']) ?></td>
                                    <td>
                                        <div class="fw-bold text-dark"><?= esc($p['nama']) ?></div>
                                        <div class="text-muted small"><?= $p['jenis_kelamin'] === 'P' ? 'Perempuan' : 'Laki-laki' ?></div>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary bg-opacity-10 text-dark px-2 py-1">
                                            <?= esc($p['nama_kelas'] ?: 'Tanpa Kelas') ?>
                                        </span>
                                    </td>
                                    <td class="text-center fw-bold">
                                        <?= number_format($p['total_poin_akhir'], 2) ?>
                                    </td>
                                    <td class="text-center">
                                        <?php if (!empty($p['nama_predikat'])): ?>
                                            <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-1 rounded-pill fw-semibold">
                                                <?= esc($p['nama_predikat']) ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <?php if ($p['status_kelulusan'] === 'Lulus'): ?>
                                            <span class="badge bg-success bg-opacity-10 text-success border border-success-subtle px-3 py-1 rounded-pill">Lulus</span>
                                        <?php elseif ($p['status_kelulusan'] === 'Tidak Lulus'): ?>
                                            <span class="badge bg-danger bg-opacity-10 text-danger border border-danger-subtle px-3 py-1 rounded-pill">Tidak Lulus</span>
                                        <?php else: ?>
                                            <span class="badge bg-warning bg-opacity-10 text-warning border border-warning-subtle px-3 py-1 rounded-pill">Belum Lengkap</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex align-items-center justify-content-center gap-1">
                                            <a href="<?= base_url('admin/nihai/cetak_skl/' . $p['id']) ?>" target="_blank" class="btn-action-skl" title="Cetak Surat Keterangan Kelulusan (SKL - Hal 1)">
                                                <i class="bi bi-file-earmark-text-fill me-1"></i> SKL
                                            </a>
                                            <a href="<?= base_url('admin/nihai/cetak_transkrip_arab/' . $p['id']) ?>" target="_blank" class="btn-action-print" title="Cetak Transkrip Arab (Kasyful Darajat)">
                                                <i class="bi bi-printer-fill me-1"></i> Arab
                                            </a>
                                            <a href="<?= base_url('admin/nihai/cetak_transkrip_id/' . $p['id']) ?>" target="_blank" class="btn-action-print-indo" title="Cetak Transkrip Bahasa Indonesia">
                                                <i class="bi bi-printer-fill me-1"></i> Indo
                                            </a>
                                            <a href="<?= base_url('admin/nihai/export_transkrip_word/' . $p['id']) ?>" class="btn-action-word" title="Export Transkrip Word (.docx)">
                                                <i class="bi bi-file-earmark-word-fill me-1"></i> Word
                                            </a>
                                            <button type="button" class="btn-action-delete" onclick="hapusPesertaSwal(<?= $p['id'] ?>, '<?= esc($p['nama'], 'js') ?>')" title="Keluarkan Peserta">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- FORM DELETE PESERTA GLOBAL (SweetAlert2 Triggered) -->
        <form id="formHapusPesertaGlobal" action="<?= base_url('admin/nihai/delete_peserta') ?>" method="post" style="display: none;">
            <?= csrf_field() ?>
            <input type="hidden" name="id" id="hapus_peserta_id" value="">
            <input type="hidden" name="id_periode" value="<?= $periode['id'] ?>">
        </form>

        <!-- SECTION PLOTTING SANTRI BARU -->
        <div id="sectionTambahPeserta" class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden mb-5">
            <div class="card-header bg-white py-3 px-4 border-0 d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <h5 class="fw-bold mb-1 text-dark"><i class="bi bi-person-plus-fill me-2 text-primary"></i> Plotting Santri ke Peserta Nihai</h5>
                    <p class="text-muted small mb-0">Pilih santri yang belum terdaftar untuk dimasukkan ke agenda ujian Nihai tahun ini.</p>
                </div>
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <div class="input-group input-group-sm" style="max-width: 220px;">
                        <span class="input-group-text bg-light border-0"><i class="bi bi-search"></i></span>
                        <input type="text" id="searchKandidatSantri" class="form-control bg-light border-0" placeholder="Cari kandidat santri...">
                    </div>
                    <!-- Filter Kelas -->
                    <form action="<?= base_url('admin/nihai/peserta/' . $periode['id']) ?>" method="get" class="d-flex align-items-center gap-1">
                        <label class="form-label mb-0 small text-muted fw-semibold">Kelas:</label>
                        <select name="id_kelas" class="form-select form-select-sm" style="min-width: 170px;" onchange="this.form.submit()">
                            <option value="">-- Semua Kelas Aktif --</option>
                            <?php foreach ($daftar_kelas as $k): ?>
                                <option value="<?= $k['id'] ?>" <?= $id_kelas_filter == $k['id'] ? 'selected' : '' ?>>
                                    <?= esc($k['nama_kelas']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </form>
                </div>
            </div>
            
            <form action="<?= base_url('admin/nihai/add_peserta') ?>" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="id_periode" value="<?= $periode['id'] ?>">

                <div class="table-responsive" style="max-height: 480px; overflow-y: auto;">
                    <table class="table table-hover align-middle mb-0 text-nowrap">
                        <thead class="bg-light position-sticky top-0" style="z-index: 1;">
                            <tr>
                                <th class="text-center" style="width: 50px;">
                                    <input type="checkbox" id="checkAllSiswa" class="form-check-input">
                                </th>
                                <th>NIS</th>
                                <th>Nama Santri</th>
                                <th>Kelas Saat Ini</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($kandidat_santri)): ?>
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">
                                        Tidak ada kandidat santri yang dapat ditambahkan (semua santri di filter ini sudah terdaftar).
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($kandidat_santri as $ks): ?>
                                    <tr class="row-kandidat">
                                        <td class="text-center">
                                            <input type="checkbox" name="siswa_ids[]" value="<?= $ks['id'] ?>" class="form-check-input item-siswa-check">
                                        </td>
                                        <td class="font-monospace text-muted"><?= esc($ks['nis']) ?></td>
                                        <td class="fw-bold text-dark"><?= esc($ks['nama']) ?></td>
                                        <td>
                                            <span class="badge bg-secondary bg-opacity-10 text-dark px-2 py-1">
                                                <?= esc($ks['nama_kelas'] ?: 'Tanpa Kelas') ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <div class="card-footer bg-light py-3 px-4 d-flex justify-content-between align-items-center">
                    <div class="small text-muted" id="selectedCountInfo">
                        0 santri dipilih.
                    </div>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm fw-semibold" <?= empty($kandidat_santri) ? 'disabled' : '' ?>>
                        <i class="bi bi-person-check me-1"></i> Tambahkan Santri Terpilih ke Peserta Nihai
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function hapusPesertaSwal(id, nama) {
    Swal.fire({
        title: 'Keluarkan Peserta?',
        html: `Apakah Anda yakin ingin mengeluarkan santri <b>${nama}</b> dari agenda Nihai ini?<br><small class="text-danger mt-1 d-block"><i class="bi bi-exclamation-triangle"></i> Seluruh perolehan nilai santri ini akan dihapus permanen.</small>`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#64748b',
        confirmButtonText: '<i class="bi bi-trash me-1"></i> Ya, Keluarkan',
        cancelButtonText: 'Batal',
        reverseButtons: true,
        customClass: {
            popup: 'rounded-4 shadow-lg',
            confirmButton: 'rounded-pill px-4',
            cancelButton: 'rounded-pill px-3'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('hapus_peserta_id').value = id;
            document.getElementById('formHapusPesertaGlobal').submit();
        }
    });
}

document.addEventListener('DOMContentLoaded', function() {
    // 1. Live Filter Peserta Terdaftar
    const searchPeserta = document.getElementById('searchPesertaTerdaftar');
    if (searchPeserta) {
        searchPeserta.addEventListener('input', function() {
            const query = this.value.toLowerCase().trim();
            const rows = document.querySelectorAll('.row-peserta');
            rows.forEach(function(row) {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(query) ? '' : 'none';
            });
        });
    }

    // 2. Live Filter Kandidat Santri
    const searchKandidat = document.getElementById('searchKandidatSantri');
    if (searchKandidat) {
        searchKandidat.addEventListener('input', function() {
            const query = this.value.toLowerCase().trim();
            const rows = document.querySelectorAll('.row-kandidat');
            rows.forEach(function(row) {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(query) ? '' : 'none';
            });
        });
    }

    // 3. Selection Checkboxes
    const checkAll = document.getElementById('checkAllSiswa');
    const itemChecks = document.querySelectorAll('.item-siswa-check');
    const countInfo = document.getElementById('selectedCountInfo');

    function updateCount() {
        const checkedCount = document.querySelectorAll('.item-siswa-check:checked').length;
        if (countInfo) {
            countInfo.textContent = checkedCount + ' santri dipilih.';
        }
    }

    if (checkAll) {
        checkAll.addEventListener('change', function() {
            itemChecks.forEach(cb => {
                const row = cb.closest('tr');
                if (row && row.style.display !== 'none') {
                    cb.checked = checkAll.checked;
                }
            });
            updateCount();
        });
    }

    itemChecks.forEach(cb => {
        cb.addEventListener('change', function() {
            if (!this.checked && checkAll) {
                checkAll.checked = false;
            }
            updateCount();
        });
    });

    // Form Submit SweetAlert validation
    const formPlot = document.querySelector('form[action*="add_peserta"]');
    if (formPlot) {
        formPlot.addEventListener('submit', function(e) {
            const checkedCount = document.querySelectorAll('.item-siswa-check:checked').length;
            if (checkedCount === 0) {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Pilih Santri Terlebih Dahulu',
                    text: 'Silakan beri centang pada minimal 1 calon santri yang ingin di-plotting.',
                    confirmButtonColor: '#2563eb',
                    customClass: {
                        popup: 'rounded-4 shadow-lg',
                        confirmButton: 'rounded-pill px-4'
                    }
                });
            }
        });
    }
});
</script>

<?= view('layout/footer') ?>

