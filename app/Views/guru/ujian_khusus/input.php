<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>
<div class="content-wrapper">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 pt-3 px-4">
        <div>
            <h3 class="fw-bold m-0"><i class="bi bi-pencil-square text-primary me-2"></i> Input Nilai Ujian Khusus</h3>
            <p class="text-muted mb-0">Kelas: <?= esc($jadwal['nama_kelas']) ?> | Ujian: <?= esc($jadwal['nama_ujian']) ?></p>
        </div>
        <div>
            <a href="<?= base_url('guru/ujian_khusus') ?>" class="btn btn-light shadow-sm rounded-pill px-4"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
        </div>
    </div>

    <div class="px-4">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success border-0 shadow-sm rounded-3"><i class="bi bi-check-circle-fill me-2"></i> <?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>
        
        <div class="card border-0 shadow-sm rounded-4 mb-5 glass-panel">
            <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                <h5 class="fw-bold text-dark m-0"><i class="bi bi-people text-primary me-2"></i> Daftar Siswa</h5>
                <div class="input-group" style="width: 250px;">
                    <span class="input-group-text bg-light border-0"><i class="bi bi-search"></i></span>
                    <input type="text" id="searchSiswa" class="form-control bg-light border-0" placeholder="Cari nama murid...">
                </div>
            </div>
            <div class="card-body px-4 pb-4 mt-3">
                <form action="<?= base_url('guru/ujian_khusus/save') ?>" method="post">
                    <input type="hidden" name="id_jadwal" value="<?= $jadwal['id'] ?>">
                    <input type="hidden" name="semester" value="<?= $semester ?>">
                    <input type="hidden" name="tahun_ajaran" value="<?= $tahun_ajaran ?>">
                    
                    <div class="table-responsive" style="max-height: 60vh; overflow-y: auto;">
                        <table class="table table-hover align-middle mb-0 text-nowrap" id="tableSiswa">
                            <thead class="table-light" style="position: sticky; top: 0; z-index: 1;">
                                <tr>
                                    <th width="50" class="text-center rounded-start-2">No</th>
                                    <th width="120">NIS</th>
                                    <th>Nama Lengkap</th>
                                    <th width="150" class="text-center rounded-end-2">Nilai (0-100)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no=1; foreach($siswa as $s): ?>
                                <tr class="row-siswa">
                                    <td class="text-center text-muted"><?= $no++ ?></td>
                                    <td><span class="badge bg-light text-dark border px-2 py-1"><?= esc($s['nis']) ?></span></td>
                                    <td class="fw-bold text-dark nama-siswa"><?= esc($s['nama']) ?></td>
                                    <td class="text-center">
                                        <input type="number" name="nilai[<?= $s['id'] ?>]" class="form-control text-center fw-bold text-primary" min="0" max="100" value="<?= $s['nilai'] !== null ? esc($s['nilai']) : '' ?>" placeholder="-">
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


