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
    <div class="page-header-card">
        <div>
            <h3 class="m-0"><i class="bi bi-pencil-square me-2"></i> Input Nilai Siswa</h3>
            <p>Kelas <?= esc($kelas['nama_kelas']) ?> &bull; <?= esc($mapel['nama_mapel']) ?> &bull; TA: <?= esc($tahun_ajaran) ?> (<?= esc($semester) ?>)</p>
        </div>
        <div>
            <a href="<?= base_url('guru/nilai') ?>" class="btn btn-light shadow-sm rounded-pill px-3 py-1 py-md-2 btn-sm text-primary fw-semibold">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>

    <div class="px-2 px-md-4">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success border-0 shadow-sm rounded-3"><i class="bi bi-check-circle-fill me-2"></i> <?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>

        <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
            <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-3 px-md-4">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h5 class="fw-bold text-dark m-0"><i class="bi bi-table text-primary me-2"></i> Form Pengisian Nilai</h5>
                    <div class="d-flex gap-2">
                        <span class="badge bg-light text-dark border">Semester: <?= esc($semester) ?></span>
                        <span class="badge bg-light text-dark border">TA: <?= esc($tahun_ajaran) ?></span>
                    </div>
                </div>
            </div>
            <div class="card-body px-3 px-md-4 pb-4 mt-2">
                <form action="<?= base_url('guru/nilai/save') ?>" method="post">
                    <input type="hidden" name="id_kelas" value="<?= $id_kelas ?>">
                    <input type="hidden" name="id_mapel" value="<?= $id_mapel ?>">
                    <input type="hidden" name="semester" value="<?= esc($semester) ?>">
                    <input type="hidden" name="tahun_ajaran" value="<?= esc($tahun_ajaran) ?>">
                    
                    <div class="table-responsive">
                        <table class="table table-hover table-bordered align-middle mb-4">
                            <thead class="table-light">
                                <tr>
                                    <th width="50" class="text-center">No</th>
                                    <th>NIS</th>
                                    <th>Nama Siswa</th>
                                    <?php foreach($jenis_penilaian as $jp): ?>
                                    <th width="120" class="text-center"><?= esc($jp) ?></th>
                                    <?php endforeach; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no=1; foreach($siswa as $s): ?>
                                <tr>
                                    <td class="text-center"><?= $no++ ?></td>
                                    <td><?= esc($s['nis']) ?></td>
                                    <td><?= esc($s['nama']) ?></td>
                                    
                                    <?php foreach($jenis_penilaian as $jp): ?>
                                    <?php 
                                        $nilai_val = isset($nilaiData[$s['id']][$jp]) ? $nilaiData[$s['id']][$jp]['nilai'] : '';
                                    ?>
                                    <td>
                                        <input type="number" step="0.01" min="0" max="100" class="form-control form-control-sm text-center rounded-3" 
                                               name="nilai[<?= $s['id'] ?>][<?= esc($jp) ?>]" 
                                               value="<?= esc($nilai_val) ?>" placeholder="0 - 100">
                                    </td>
                                    <?php endforeach; ?>
                                </tr>
                                <?php endforeach; ?>
                                <?php if(empty($siswa)): ?>
                                <tr><td colspan="<?= 3 + count($jenis_penilaian) ?>" class="text-center py-4">Belum ada data siswa di kelas ini.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <?php if(!empty($siswa)): ?>
                    <div class="text-end">
                        <button type="submit" class="btn btn-primary rounded-pill px-5 shadow-sm"><i class="bi bi-save me-1"></i> Simpan Nilai</button>
                    </div>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>
</div>
<?= view('layout/footer') ?>

