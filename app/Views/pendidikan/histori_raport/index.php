<?= view('layout/header', ['title' => 'Histori Raport']) ?>
<?= view('layout/sidebar') ?>

<style>
.page-hero { background: linear-gradient(135deg, #2563eb, #1d4ed8); border-radius: 16px; padding: 28px; color: white; margin-bottom: 20px; box-shadow: 0 10px 25px -5px rgba(37,99,235,0.25); }
.panel-card { background: white; border-radius: 16px; border: none; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); overflow: hidden; margin-bottom: 24px; }
.panel-header { padding: 18px 20px; border-bottom: 1px solid #f1f5f9; display: flex; justify-content: space-between; align-items: center; }
.panel-header h5 { margin: 0; font-weight: 600; color: #1e293b; font-size: 1.1rem; }

@media (max-width: 767.98px) {
    .content-wrapper { padding: 10px 8px !important; }
    .page-hero { padding: 18px 16px !important; border-radius: 12px; margin-bottom: 14px; }
    .page-hero h4 { font-size: 1.2rem !important; }
    .page-hero p { font-size: 0.82rem !important; }
    .panel-header { flex-direction: column; align-items: flex-start !important; gap: 10px; padding: 14px 16px; }
    .panel-header .search-wrap { width: 100% !important; }
    .panel-card .p-4 { padding: 12px !important; }
    .table th, .table td { padding: 0.65rem 0.5rem !important; font-size: 0.82rem !important; }
    .btn-sm-arsip { font-size: 0.72rem !important; padding: 0.25rem 0.5rem !important; }
}
</style>

<div class="content-wrapper">
    <div class="page-header-card">
        <div>
            <h4 class="mb-1"><i class="bi bi-clock-history me-2"></i> Histori Raport Siswa</h4>
            <p>Lihat arsip raport siswa dari semester-semester sebelumnya.</p>
        </div>
        <div class="d-none d-sm-block">
            <span class="badge bg-white text-primary px-3 py-2 rounded-pill shadow-sm">
                <i class="bi bi-archive-fill me-1"></i> Arsip Digital
            </span>
        </div>
    </div>

    <div class="panel-card">
        <div class="panel-header">
            <h5>Daftar Siswa</h5>
            <div class="search-wrap" style="width: 300px;">
                <input type="text" id="searchSiswa" class="form-control form-control-sm bg-light" placeholder="Cari nama siswa atau NIS..." onkeyup="filterSiswa()">
            </div>
        </div>
        
        <div class="p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>NIS</th>
                            <th>Nama Siswa</th>
                            <th>Arsip Raport</th>
                        </tr>
                    </thead>
                    <tbody id="siswaTableBody">
                        <?php foreach($siswa as $s): ?>
                        <tr class="siswa-row">
                            <td class="siswa-nis"><?= esc($s['nis']) ?></td>
                            <td class="fw-semibold siswa-nama"><?= esc($s['nama']) ?></td>
                            <td>
                                <?php if(empty($s['arsip'])): ?>
                                    <span class="text-muted small">Belum ada arsip</span>
                                <?php else: ?>
                                    <div class="d-flex flex-wrap gap-1 gap-md-2">
                                        <?php foreach($s['arsip'] as $a): ?>
                                        <a href="<?= base_url('pendidikan/histori_raport/detail/'.$a['id']) ?>" class="btn btn-sm btn-outline-primary btn-sm-arsip rounded-pill">
                                            <i class="bi bi-file-earmark-text-fill"></i> <?= esc($a['tahun_ajaran']) ?> (Smst <?= esc($a['semester']) ?>)
                                        </a>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        
                        <?php if(empty($siswa)): ?>
                        <tr><td colspan="3" class="text-center py-4 text-muted">Tidak ada data siswa.</td></tr>
                        <?php endif; ?>
                        
                        <tr id="noDataRow" style="display: none;">
                            <td colspan="3" class="text-center py-4 text-muted">Siswa tidak ditemukan.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>

function filterSiswa() {
    let input = document.getElementById("searchSiswa").value.toLowerCase();
    let rows = document.querySelectorAll(".siswa-row");
    let hasVisible = false;

    rows.forEach(row => {
        let nis = row.querySelector(".siswa-nis").textContent.toLowerCase();
        let nama = row.querySelector(".siswa-nama").textContent.toLowerCase();
        
        if (nis.includes(input) || nama.includes(input)) {
            row.style.display = "";
            hasVisible = true;
        } else {
            row.style.display = "none";
        }
    });

    document.getElementById("noDataRow").style.display = hasVisible ? "none" : "";
}
</script>

<?= view('layout/footer') ?>
