<?= view('layout/header', ['title' => 'Histori Raport']) ?>
<?= view('layout/sidebar') ?>

<style>
.content-wrapper { padding: 24px; background-color: #f8fafc; min-height: 100vh; }
.page-hero { background: linear-gradient(135deg, #2563eb, #1d4ed8); border-radius: 16px; padding: 32px; color: white; margin-bottom: 24px; box-shadow: 0 10px 25px -5px rgba(37,99,235,0.3); }
.panel-card { background: white; border-radius: 16px; border: none; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); overflow: hidden; margin-bottom: 24px; }
.panel-header { padding: 20px 24px; border-bottom: 1px solid #f1f5f9; display: flex; justify-content: space-between; align-items: center; }
.panel-header h5 { margin: 0; font-weight: 600; color: #1e293b; font-size: 1.1rem; }
</style>

<div class="content-wrapper">
    <div class="page-hero">
        <h4 class="fw-bold mb-1"><i class="bi bi-clock-history me-2"></i> Histori Raport Siswa</h4>
        <p class="mb-0" style="opacity:0.85">Lihat arsip raport siswa dari semester-semester sebelumnya.</p>
    </div>

    <div class="panel-card">
        <div class="panel-header">
            <h5>Daftar Siswa</h5>
            <div class="d-flex gap-2" style="width: 300px;">
                <input type="text" id="searchSiswa" class="form-control" placeholder="Cari nama siswa atau NIS..." onkeyup="filterSiswa()">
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
                                    <div class="d-flex flex-wrap gap-2">
                                        <?php foreach($s['arsip'] as $a): ?>
                                        <a href="<?= base_url('pendidikan/histori_raport/detail/'.$a['id']) ?>" class="btn btn-sm btn-outline-primary">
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
