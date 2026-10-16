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
    <div class="page-header-card mb-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <span class="badge bg-black bg-opacity-20 text-white rounded-pill px-3 py-2 mb-2">
                    <i class="bi bi-pencil-square me-1"></i> Ujian Khusus
                </span>
                <h3 class="page-title text-white mb-2">Input Nilai: <?= esc($jadwal['nama_ujian']) ?></h3>
                <p class="page-subtitle text-white-50 mb-0">Kelas: <?= esc($jadwal['nama_kelas']) ?> &bull; Semester: <?= esc($semester) ?> &bull; TA: <?= esc($tahun_ajaran) ?></p>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <a href="<?= base_url('guru/ujian_khusus') ?>" class="btn btn-light rounded-pill px-4 shadow-sm fw-semibold">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>
        </div>
    </div>

    <div class="px-2 px-md-4">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4"><i class="bi bi-check-circle-fill me-2"></i> <?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>
        
        <div class="card border-0 shadow-sm rounded-4 mb-5 bg-white">
            <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-3 px-md-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                <h5 class="fw-bold text-dark m-0"><i class="bi bi-people text-primary me-2"></i> Daftar Siswa</h5>
                <div class="input-group" style="width: 250px;">
                    <span class="input-group-text bg-light border-0 rounded-start-pill text-muted"><i class="bi bi-search"></i></span>
                    <input type="text" id="searchSiswa" class="form-control bg-light border-0 rounded-end-pill" placeholder="Cari nama murid...">
                </div>
            </div>
            <div class="card-body px-3 px-md-4 pb-4 mt-3">
                <form action="<?= base_url('guru/ujian_khusus/save') ?>" method="post">
                    <input type="hidden" name="id_jadwal" value="<?= $jadwal['id'] ?>">
                    <input type="hidden" name="semester" value="<?= $semester ?>">
                    <input type="hidden" name="tahun_ajaran" value="<?= $tahun_ajaran ?>">
                    
                    <div class="table-responsive" style="max-height: 60vh; overflow-y: auto;">
                        <table class="table table-hover align-middle mb-0 text-nowrap" id="tableSiswa">
                            <thead class="table-light" style="position: sticky; top: 0; z-index: 1;">
                                <tr>
                                    <th width="60" class="text-center rounded-start-2 border-0">No</th>
                                    <th width="120" class="border-0">NIS</th>
                                    <th class="border-0">Nama Lengkap</th>
                                    <th width="160" class="text-center rounded-end-2 border-0">Nilai (0-100)</th>
                                </tr>
                            </thead>
                            <tbody class="border-top-0">
                                <?php $no=1; foreach($siswa as $s): ?>
                                <tr class="row-siswa">
                                    <td class="text-center text-muted"><?= $no++ ?></td>
                                    <td><span class="badge bg-light text-dark border px-2 py-1"><?= esc($s['nis']) ?></span></td>
                                    <td class="fw-bold text-dark nama-siswa"><?= esc($s['nama']) ?></td>
                                    <td class="text-center">
                                        <input type="number" name="nilai[<?= $s['id'] ?>]" class="form-control text-center fw-bold text-primary rounded-pill" min="0" max="100" value="<?= $s['nilai'] !== null ? esc($s['nilai']) : '' ?>" placeholder="-">
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="mt-4 text-end border-top pt-4">
                        <button type="submit" class="btn btn-primary shadow-sm rounded-pill px-5 py-2 fw-bold"><i class="bi bi-save me-2"></i> Simpan Semua Nilai</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('searchSiswa').addEventListener('keyup', function() {
    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll('.row-siswa');
    
    rows.forEach(row => {
        let name = row.querySelector('.nama-siswa').innerText.toLowerCase();
        if (name.includes(filter)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
});
</script>
<?= view('layout/footer') ?>


