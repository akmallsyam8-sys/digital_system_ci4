<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<style>
/* â”€â”€ Hero Header (orange/warning theme) â”€â”€ */
.page-hero {
    background: linear-gradient(135deg, #f59e0b 0%, #d97706 55%, #b45309 100%);
    border-radius: 20px;
    padding: 32px 36px;
    color: #fff;
    position: relative;
    overflow: hidden;
    margin-bottom: 28px;
    box-shadow: 0 8px 32px rgba(245,158,11,.28);
}
.page-hero::before {
    content: '';
    position: absolute;
    top: -40px; right: -40px;
    width: 200px; height: 200px;
    background: rgba(255,255,255,.08);
    border-radius: 50%;
}
.page-hero::after {
    content: '';
    position: absolute;
    bottom: -60px; left: -20px;
    width: 250px; height: 250px;
    background: rgba(255,255,255,.05);
    border-radius: 50%;
}
.page-hero .hero-icon {
    width: 56px; height: 56px;
    background: rgba(255,255,255,.2);
    border-radius: 16px;
    display: flex; align-items: center; justify-content: center;
    font-size: 26px;
    flex-shrink: 0;
    backdrop-filter: blur(4px);
}

/* â”€â”€ Tab Pills â”€â”€ */
.tab-pill-nav {
    display: flex; gap: 8px;
    background: #f1f5f9;
    border-radius: 14px;
    padding: 5px;
    margin-bottom: 24px;
    width: fit-content;
}
.tab-pill-nav .nav-link {
    border: none;
    border-radius: 10px;
    padding: 9px 22px;
    font-weight: 600;
    font-size: .875rem;
    color: #64748b;
    background: transparent;
    transition: all .25s ease;
    white-space: nowrap;
}
.tab-pill-nav .nav-link.active {
    background: #fff;
    color: #d97706;
    box-shadow: 0 2px 10px rgba(0,0,0,.08);
}
.tab-pill-nav .nav-link i { margin-right: 6px; }
.tab-badge {
    background: #d97706;
    color: #fff;
    font-size: .7rem;
    border-radius: 20px;
    padding: 1px 8px;
    margin-left: 4px;
}

/* â”€â”€ Panel Card â”€â”€ */
.panel-card {
    background: #fff;
    border: 1px solid #e9ecef;
    border-radius: 18px;
    box-shadow: 0 4px 20px rgba(0,0,0,.04);
    overflow: hidden;
}
.panel-card .panel-header {
    padding: 20px 24px 18px;
    border-bottom: 1px solid #f1f5f9;
    display: flex; align-items: center; justify-content: space-between; gap: 16px;
    flex-wrap: wrap;
}
.panel-card .panel-header h5 {
    margin: 0; font-weight: 700; font-size: .97rem; color: #1e293b;
}

/* â”€â”€ Search Input â”€â”€ */
.search-wrap { position: relative; min-width: 280px; }
.search-wrap .search-icon {
    position: absolute; left: 13px; top: 50%; transform: translateY(-50%);
    color: #94a3b8; font-size: .9rem; pointer-events: none;
}
.search-wrap .search-input {
    padding-left: 36px;
    border-radius: 10px;
    border: 1.5px solid #e2e8f0;
    background: #f8fafc;
    font-size: .875rem;
    height: 38px;
    width: 100%;
    transition: border-color .2s, box-shadow .2s;
    outline: none;
}
.search-wrap .search-input:focus {
    border-color: #f59e0b;
    box-shadow: 0 0 0 3px rgba(245,158,11,.12);
    background: #fff;
}

/* â”€â”€ Table â”€â”€ */
.data-table { margin: 0; border-collapse: collapse; width: 100%; }
.data-table thead th {
    background: #f8fafc;
    font-size: .75rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .5px;
    color: #64748b;
    border-bottom: 1px solid #e9ecef;
    border-top: none;
    padding: 13px 16px;
}
.data-table tbody tr { transition: background .15s; }
.data-table tbody tr:hover { background: #fffbeb; }
.data-table tbody td {
    padding: 12px 16px;
    vertical-align: middle;
    border-bottom: 1px solid #f1f5f9;
    border-top: none;
    font-size: .88rem;
}
.data-table tbody tr:last-child td { border-bottom: none; }

/* â”€â”€ Avatar (warning theme) â”€â”€ */
.student-avatar {
    width: 36px; height: 36px;
    border-radius: 10px;
    background: linear-gradient(135deg, #fef3c7, #fcd34d);
    color: #78350f;
    display: flex; align-items: center; justify-content: center;
    font-weight: 700; font-size: .78rem;
    flex-shrink: 0;
    letter-spacing: -.5px;
}

/* â”€â”€ Form Controls in Table â”€â”€ */
.data-table .tbl-select,
.data-table .tbl-input {
    font-size: .82rem;
    border-radius: 8px;
    border: 1.5px solid #e2e8f0;
    background: #f8fafc;
    transition: border-color .2s, box-shadow .2s;
    padding: 6px 10px;
    height: 34px;
    width: 100%;
    outline: none;
}
.data-table .tbl-select:focus,
.data-table .tbl-input:focus {
    border-color: #f59e0b;
    box-shadow: 0 0 0 3px rgba(245,158,11,.12);
    background: #fff;
}

/* â”€â”€ Submit button â”€â”€ */
.btn-lapor {
    background: linear-gradient(135deg, #f59e0b, #d97706);
    color: #fff;
    border: none;
    border-radius: 8px;
    font-size: .8rem;
    font-weight: 700;
    padding: 6px 14px;
    white-space: nowrap;
    cursor: pointer;
    transition: opacity .2s, transform .15s, box-shadow .2s;
    box-shadow: 0 2px 8px rgba(245,158,11,.3);
}
.btn-lapor:hover {
    opacity: .92;
    transform: translateY(-1px);
    box-shadow: 0 4px 14px rgba(245,158,11,.4);
    color: #fff;
}

/* â”€â”€ Badges â”€â”€ */
.badge-kelas {
    background: #eff6ff;
    color: #1d4ed8;
    border: 1px solid #bfdbfe;
    border-radius: 7px;
    font-size: .75rem;
    font-weight: 600;
    padding: 3px 10px;
    display: inline-block;
}
.badge-poin-minus {
    background: linear-gradient(135deg, #fee2e2, #fecaca);
    color: #7f1d1d;
    border-radius: 8px;
    font-size: .78rem;
    font-weight: 700;
    padding: 4px 10px;
    white-space: nowrap;
    display: inline-block;
}
.badge-date {
    background: #f1f5f9;
    color: #475569;
    border-radius: 7px;
    font-size: .75rem;
    padding: 4px 10px;
    display: inline-flex; align-items: center; gap: 5px;
}
.badge-pelapor {
    background: #f1f5f9;
    color: #475569;
    border-radius: 7px;
    font-size: .72rem;
    font-weight: 600;
    padding: 3px 9px;
    text-transform: uppercase;
    letter-spacing: .4px;
    display: inline-block;
}

/* â”€â”€ Delete button â”€â”€ */
.btn-del {
    width: 32px; height: 32px;
    border-radius: 8px;
    border: 1.5px solid #fee2e2;
    background: #fff5f5;
    color: #ef4444;
    display: inline-flex; align-items: center; justify-content: center;
    font-size: .85rem;
    cursor: pointer;
    transition: background .2s, transform .15s;
}
.btn-del:hover { background: #ef4444; color: #fff; transform: scale(1.05); }

/* â”€â”€ Empty state â”€â”€ */
.empty-state { text-align: center; padding: 48px 24px; }
.empty-state .empty-icon {
    width: 64px; height: 64px;
    border-radius: 18px;
    background: #fffbeb;
    display: flex; align-items: center; justify-content: center;
    font-size: 28px; color: #d97706;
    margin: 0 auto 16px;
}

/* â”€â”€ Flash alert â”€â”€ */
.flash-success {
    background: linear-gradient(135deg, #d1fae5, #ecfdf5);
    border: 1px solid #a7f3d0;
    border-radius: 12px;
    padding: 14px 20px;
    color: #065f46;
    font-weight: 600;
    display: flex; align-items: center; gap: 10px;
    margin-bottom: 20px;
    animation: slideInFlash .3s ease;
}
@keyframes slideInFlash {
    from { opacity: 0; transform: translateY(-8px); }
    to   { opacity: 1; transform: translateY(0); }
@media (max-width: 767.98px) {
    .content-wrapper {
        padding: 10px 8px !important;
    }
    .tab-pill-nav {
        width: 100% !important;
        overflow-x: auto;
    }
}
</style>

<div class="content-wrapper">
    <div class="page-header-card mb-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <span class="badge bg-black bg-opacity-20 text-white rounded-pill px-3 py-2 mb-2">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i> Kedisiplinan Siswa
                </span>
                <h3 class="page-title text-white mb-2">Lapor Pelanggaran Siswa</h3>
                <p class="page-subtitle text-white-50 mb-0">Catat pelanggaran kedisiplinan santri/siswa secara langsung pada tabel.</p>
            </div>
        </div>
    </div>

    <div class="px-2 px-md-4">

    <!-- Flash Message -->
    <?php if (session()->getFlashdata('success')): ?>
    <div class="flash-success">
        <i class="bi bi-check-circle-fill fs-5"></i>
        <?= session()->getFlashdata('success') ?>
    </div>
    <?php endif; ?>

    <!-- Tab Pills -->
    <ul class="nav tab-pill-nav" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="tab-input-tab" data-bs-toggle="tab" data-bs-target="#tab-input" type="button" role="tab">
                <i class="bi bi-pencil-square"></i> Input Laporan Baru
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="tab-riwayat-tab" data-bs-toggle="tab" data-bs-target="#tab-riwayat" type="button" role="tab">
                <i class="bi bi-clock-history"></i> Riwayat Laporan
                <?php if(!empty($riwayat)): ?>
                <span class="tab-badge"><?= count($riwayat) ?></span>
                <?php endif; ?>
            </button>
        </li>
    </ul>

    <div class="tab-content">

        <!-- TAB 1: INPUT BARU -->
        <div class="tab-pane fade show active" id="tab-input" role="tabpanel">
            <div class="panel-card mb-5">
                <div class="panel-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h5><i class="bi bi-people-fill" style="color:#d97706;" class="me-2"></i> Daftar Siswa Aktif</h5>
                    <div class="d-flex gap-2">
                        <select id="filterKelasDropdown" class="form-select form-select-sm" style="border-radius:10px; border:1.5px solid #e2e8f0; font-size:.875rem;" onchange="filterSiswaTable()">
                            <option value="">Semua Kelas</option>
                            <?php 
                            $kelas_unik = [];
                            foreach($siswa as $s) {
                                if(!in_array($s['nama_kelas'], $kelas_unik) && !empty($s['nama_kelas'])) {
                                    $kelas_unik[] = $s['nama_kelas'];
                                }
                            }
                            sort($kelas_unik);
                            foreach($kelas_unik as $k):
                            ?>
                                <option value="<?= strtolower(esc($k)) ?>"><?= esc($k) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <div class="search-wrap">
                            <i class="bi bi-search search-icon"></i>
                            <input type="text" id="searchSiswa" class="search-input" onkeyup="filterSiswaTable()" placeholder="Cari nama atau NIS...">
                        </div>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th style="width:24%;">Nama Siswa</th>
                                <th style="width:10%;">Kelas</th>
                                <th style="width:26%;">Jenis Pelanggaran</th>
                                <th style="width:22%;">Keterangan Tambahan</th>
                                <th style="width:12%;">Tanggal</th>
                                <th style="width:6%;text-align:center;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="siswaTableBody">
                            <?php foreach($siswa as $s): ?>
                            <tr data-name="<?= strtolower(esc($s['nama'])) ?>" data-kelas="<?= strtolower(esc($s['nama_kelas'])) ?>">
                                <td>
                                    <form id="form-lapor-<?= $s['id'] ?>" action="<?= base_url('guru/pelanggaran/save') ?>" method="post"></form>
                                    <input type="hidden" name="id_siswa" value="<?= $s['id'] ?>" form="form-lapor-<?= $s['id'] ?>">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="student-avatar"><?= strtoupper(mb_substr($s['nama'], 0, 2)) ?></div>
                                        <div>
                                            <div class="fw-semibold text-dark" style="font-size:.875rem;"><?= esc($s['nama']) ?></div>
                                            <div class="text-muted" style="font-size:.75rem;">NIS: <?= esc($s['nis']) ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="badge-kelas"><?= esc($s['nama_kelas'] ?: '-') ?></span></td>
                                <td>
                                    <select name="id_kategori" class="tbl-select" form="form-lapor-<?= $s['id'] ?>" required>
                                        <option value="">-- Pilih Pelanggaran --</option>
                                        <?php foreach($kategori as $k): ?>
                                        <option value="<?= $k['id'] ?>"><?= esc($k['nama_pelanggaran']) ?> (-<?= esc($k['poin']) ?> Poin)</option>
                                        <?php endforeach; ?>
                                    </select>
                                </td>
                                <td>
                                    <input type="text" name="keterangan" class="tbl-input" placeholder="Keterangan..." form="form-lapor-<?= $s['id'] ?>">
                                </td>
                                <td>
                                    <input type="date" name="tanggal" class="tbl-input" value="<?= date('Y-m-d') ?>" form="form-lapor-<?= $s['id'] ?>" required>
                                </td>
                                <td style="text-align:center;">
                                    <button type="submit" class="btn-lapor" form="form-lapor-<?= $s['id'] ?>">
                                        <i class="bi bi-send-fill me-1"></i> Lapor
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if(empty($siswa)): ?>
                            <tr>
                                <td colspan="6">
                                    <div class="empty-state">
                                        <div class="empty-icon"><i class="bi bi-people"></i></div>
                                        <div class="fw-semibold text-dark mb-1">Tidak ada siswa aktif</div>
                                        <div class="text-muted" style="font-size:.875rem;">Belum ada data siswa aktif yang terdaftar.</div>
                                    </div>
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- TAB 2: RIWAYAT LAPORAN -->
        <div class="tab-pane fade" id="tab-riwayat" role="tabpanel">
            <div class="panel-card mb-5">
                <div class="panel-header">
                    <h5><i class="bi bi-clock-history" style="color:#d97706;margin-right:8px;"></i> Riwayat Seluruh Laporan</h5>
                    <span class="text-muted" style="font-size:.82rem;"><?= count($riwayat) ?> catatan</span>
                </div>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th style="width:12%;">Tanggal</th>
                                <th style="width:20%;">Nama Siswa</th>
                                <th style="width:32%;">Pelanggaran</th>
                                <th style="width:10%;text-align:center;">Poin</th>
                                <th style="width:12%;">Pelapor</th>
                                <th style="width:8%;text-align:center;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($riwayat as $r): ?>
                            <tr>
                                <td>
                                    <span class="badge-date">
                                        <i class="bi bi-calendar3"></i>
                                        <?= date('d M Y', strtotime($r['tanggal'])) ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="student-avatar"><?= strtoupper(mb_substr($r['nama_siswa'], 0, 2)) ?></div>
                                        <div>
                                            <div class="fw-semibold" style="font-size:.875rem;"><?= esc($r['nama_siswa']) ?></div>
                                            <div class="text-muted" style="font-size:.75rem;">NIS: <?= esc($r['nis']) ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-semibold text-danger" style="font-size:.875rem;"><?= esc($r['nama_pelanggaran']) ?></div>
                                    <?php if($r['keterangan']): ?>
                                    <div class="text-muted" style="font-size:.78rem;"><?= esc($r['keterangan']) ?></div>
                                    <?php endif; ?>
                                </td>
                                <td style="text-align:center;">
                                    <span class="badge-poin-minus">-<?= esc($r['poin']) ?> Poin</span>
                                </td>
                                <td>
                                    <span class="badge-pelapor"><?= esc($r['pelapor_role']) ?></span>
                                </td>
                                <td style="text-align:center;">
                                    <form action="<?= base_url('guru/pelanggaran/deletePelanggaran') ?>" method="post" class="d-inline">
                                        <input type="hidden" name="id" value="<?= $r['id'] ?>">
                                        <button type="button" class="btn-del" onclick="confirmDeletePelanggaran(this)" title="Hapus">
                                            <i class="bi bi-trash-fill"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if(empty($riwayat)): ?>
                            <tr>
                                <td colspan="6">
                                    <div class="empty-state">
                                        <div class="empty-icon"><i class="bi bi-shield-check"></i></div>
                                        <div class="fw-semibold text-dark mb-1">Belum ada laporan</div>
                                        <div class="text-muted" style="font-size:.875rem;">Belum ada pelanggaran yang dicatat.</div>
                                    </div>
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
</div>

<script>
function filterSiswaTable() {
    const query = document.getElementById('searchSiswa').value.toLowerCase();
    const filterKelas = document.getElementById('filterKelasDropdown').value;
    document.querySelectorAll('#siswaTableBody tr').forEach(row => {
        const name  = row.getAttribute('data-name')  || '';
        const kelas = row.getAttribute('data-kelas') || '';
        const nis = row.innerText.toLowerCase();
        
        const matchQuery = name.includes(query) || nis.includes(query);
        const matchKelas = filterKelas === '' || kelas === filterKelas;
        
        row.style.display = (matchQuery && matchKelas) ? '' : 'none';
    });
}

function confirmDeletePelanggaran(btn) {
    const form = btn.closest('form');
    Swal.fire({
        title: 'Hapus Laporan?',
        text: 'Riwayat pelanggaran ini akan dihapus permanen.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal',
    }).then(result => { if (result.isConfirmed) form.submit(); });
}
</script>

<?= view('layout/footer') ?>


