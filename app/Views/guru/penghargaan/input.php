<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<style>
/* ── Hero Header ── */
.page-hero {
    background: linear-gradient(135deg, #0f9d58 0%, #1a7a4a 60%, #0d6e42 100%);
    border-radius: 20px;
    padding: 32px 36px;
    color: #fff;
    position: relative;
    overflow: hidden;
    margin-bottom: 28px;
    box-shadow: 0 8px 32px rgba(15,157,88,.25);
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

/* ── Tab Pills ── */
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
    color: #0f9d58;
    box-shadow: 0 2px 10px rgba(0,0,0,.08);
}
.tab-pill-nav .nav-link i { margin-right: 6px; }
.tab-badge {
    background: #0f9d58;
    color: #fff;
    font-size: .7rem;
    border-radius: 20px;
    padding: 1px 8px;
    margin-left: 4px;
}

/* ── Panel Card ── */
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

/* ── Search Input ── */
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
    border-color: #0f9d58;
    box-shadow: 0 0 0 3px rgba(15,157,88,.12);
    background: #fff;
}

/* ── Table ── */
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
.data-table tbody tr:hover { background: #f0fdf4; }
.data-table tbody td {
    padding: 12px 16px;
    vertical-align: middle;
    border-bottom: 1px solid #f1f5f9;
    border-top: none;
    font-size: .88rem;
}
.data-table tbody tr:last-child td { border-bottom: none; }

/* ── Avatar ── */
.student-avatar {
    width: 36px; height: 36px;
    border-radius: 10px;
    background: linear-gradient(135deg, #d1fae5, #6ee7b7);
    color: #065f46;
    display: flex; align-items: center; justify-content: center;
    font-weight: 700; font-size: .78rem;
    flex-shrink: 0;
    letter-spacing: -.5px;
}

/* ── Form Controls in Table ── */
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
    border-color: #0f9d58;
    box-shadow: 0 0 0 3px rgba(15,157,88,.12);
    background: #fff;
}

/* ── Submit button ── */
.btn-save {
    background: linear-gradient(135deg, #0f9d58, #0d7a45);
    color: #fff;
    border: none;
    border-radius: 8px;
    font-size: .8rem;
    font-weight: 700;
    padding: 6px 14px;
    white-space: nowrap;
    cursor: pointer;
    transition: opacity .2s, transform .15s, box-shadow .2s;
    box-shadow: 0 2px 8px rgba(15,157,88,.3);
}
.btn-save:hover {
    opacity: .92;
    transform: translateY(-1px);
    box-shadow: 0 4px 14px rgba(15,157,88,.35);
    color: #fff;
}

/* ── Badges ── */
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
.badge-poin-plus {
    background: linear-gradient(135deg, #d1fae5, #a7f3d0);
    color: #065f46;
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

/* ── Delete button ── */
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

/* ── Empty state ── */
.empty-state { text-align: center; padding: 48px 24px; }
.empty-state .empty-icon {
    width: 64px; height: 64px;
    border-radius: 18px;
    background: #f0fdf4;
    display: flex; align-items: center; justify-content: center;
    font-size: 28px; color: #16a34a;
    margin: 0 auto 16px;
}

/* ── Flash alert ── */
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
                    <i class="bi bi-award-fill me-1"></i> Prestasi & Penghargaan
                </span>
                <h3 class="page-title text-white mb-2">Input Penghargaan Siswa</h3>
                <p class="page-subtitle text-white-50 mb-0">Catat penghargaan dan prestasi santri/siswa secara langsung pada tabel.</p>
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
                <i class="bi bi-pencil-square"></i> Input Penghargaan Baru
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="tab-riwayat-tab" data-bs-toggle="tab" data-bs-target="#tab-riwayat" type="button" role="tab">
                <i class="bi bi-trophy"></i> Riwayat Penghargaan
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
                    <h5><i class="bi bi-people-fill text-success me-2"></i> Daftar Siswa Aktif</h5>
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
                                <th style="width:26%;">Jenis Penghargaan</th>
                                <th style="width:22%;">Keterangan Tambahan</th>
                                <th style="width:12%;">Tanggal</th>
                                <th style="width:6%;text-align:center;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="siswaTableBody">
                            <?php foreach($siswa as $s): ?>
                            <tr data-name="<?= strtolower(esc($s['nama'])) ?>" data-kelas="<?= strtolower(esc($s['nama_kelas'])) ?>">
                                <td>
                                    <form id="form-penghargaan-<?= $s['id'] ?>" action="<?= base_url('guru/penghargaan/save') ?>" method="post"></form>
                                    <input type="hidden" name="id_siswa" value="<?= $s['id'] ?>" form="form-penghargaan-<?= $s['id'] ?>">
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
                                    <select name="id_kategori" class="tbl-select" form="form-penghargaan-<?= $s['id'] ?>" required>
                                        <option value="">-- Pilih Penghargaan --</option>
                                        <?php foreach($kategori as $k): ?>
                                        <option value="<?= $k['id'] ?>"><?= esc($k['nama_penghargaan']) ?> (+<?= esc($k['poin']) ?> Poin)</option>
                                        <?php endforeach; ?>
                                    </select>
                                </td>
                                <td>
                                    <input type="text" name="keterangan" class="tbl-input" placeholder="Keterangan..." form="form-penghargaan-<?= $s['id'] ?>">
                                </td>
                                <td>
                                    <input type="date" name="tanggal" class="tbl-input" value="<?= date('Y-m-d') ?>" form="form-penghargaan-<?= $s['id'] ?>" required>
                                </td>
                                <td style="text-align:center;">
                                    <button type="submit" class="btn-save" form="form-penghargaan-<?= $s['id'] ?>">
                                        <i class="bi bi-send-fill me-1"></i> Simpan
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

        <!-- TAB 2: RIWAYAT PENGHARGAAN -->
        <div class="tab-pane fade" id="tab-riwayat" role="tabpanel">
            <div class="panel-card mb-5">
                <div class="panel-header">
                    <h5><i class="bi bi-trophy-fill text-success me-2"></i> Riwayat Seluruh Penghargaan</h5>
                    <span class="text-muted" style="font-size:.82rem;"><?= count($riwayat) ?> catatan</span>
                </div>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th style="width:13%;">Tanggal</th>
                                <th style="width:22%;">Nama Siswa</th>
                                <th style="width:37%;">Penghargaan</th>
                                <th style="width:12%;text-align:center;">Poin Plus</th>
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
                                    <div class="fw-semibold text-success" style="font-size:.875rem;"><?= esc($r['nama_penghargaan']) ?></div>
                                    <?php if($r['keterangan']): ?>
                                    <div class="text-muted" style="font-size:.78rem;"><?= esc($r['keterangan']) ?></div>
                                    <?php endif; ?>
                                </td>
                                <td style="text-align:center;">
                                    <span class="badge-poin-plus">+<?= esc($r['poin']) ?> Poin</span>
                                </td>
                                <td style="text-align:center;">
                                    <form action="<?= base_url('guru/penghargaan/deletePenghargaan') ?>" method="post" class="d-inline">
                                        <input type="hidden" name="id" value="<?= $r['id'] ?>">
                                        <button type="button" class="btn-del" onclick="confirmDeletePenghargaan(this)" title="Hapus">
                                            <i class="bi bi-trash-fill"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if(empty($riwayat)): ?>
                            <tr>
                                <td colspan="5">
                                    <div class="empty-state">
                                        <div class="empty-icon"><i class="bi bi-trophy"></i></div>
                                        <div class="fw-semibold text-dark mb-1">Belum ada riwayat</div>
                                        <div class="text-muted" style="font-size:.875rem;">Belum ada penghargaan yang dicatat.</div>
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

function confirmDeletePenghargaan(btn) {
    const form = btn.closest('form');
    Swal.fire({
        title: 'Hapus Penghargaan?',
        text: 'Riwayat penghargaan ini akan dihapus permanen.',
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

