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
            <h3 class="m-0"><i class="bi bi-gear-fill me-2"></i> Pengaturan Rapor</h3>
            <p>Atur bobot persentase perhitungan nilai akhir rapor.</p>
        </div>
        <div class="d-none d-sm-block">
            <span class="badge bg-white text-primary px-3 py-2 rounded-pill shadow-sm">
                <i class="bi bi-sliders me-1"></i> Konfigurasi
            </span>
        </div>
    </div>

    <div class="px-2 px-md-4">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success border-0 shadow-sm rounded-3"><i class="bi bi-check-circle-fill me-2"></i> <?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger border-0 shadow-sm rounded-3"><i class="bi bi-exclamation-triangle-fill me-2"></i> <?= session()->getFlashdata('error') ?></div>
        <?php endif; ?>

        <div class="row">
            <div class="col-md-6">
                <div class="card border-0 shadow-sm rounded-4 mb-5 glass-panel">
                    <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
                        <h5 class="fw-bold text-dark"><i class="bi bi-percent text-primary me-2"></i> Konfigurasi Bobot Nilai</h5>
                    </div>
                    <div class="card-body p-4">
                        <form action="<?= base_url('admin/pengaturan_rapor/save') ?>" method="post" id="formBobot" enctype="multipart/form-data">
                            <input type="hidden" name="id" value="<?= $pengaturan['id'] ?>">
                            
                            <div class="mb-3">
                                <label class="form-label text-muted small fw-bold">Bobot UAS (PAS) (%)</label>
                                <input type="number" name="bobot_uas" id="b_uas" class="form-control rounded-3 py-2 bobot-input" required min="0" max="100" value="<?= $pengaturan['bobot_uas'] ?>">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label text-muted small fw-bold">Bobot Kuis (%)</label>
                                <input type="number" name="bobot_kuis" id="b_kuis" class="form-control rounded-3 py-2 bobot-input" required min="0" max="100" value="<?= $pengaturan['bobot_kuis'] ?>">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label text-muted small fw-bold">Bobot Poin Disiplin Siswa (%)</label>
                                <input type="number" name="bobot_poin" id="b_poin" class="form-control rounded-3 py-2 bobot-input" required min="0" max="100" value="<?= $pengaturan['bobot_poin'] ?>">
                            </div>

                            <hr>
                            <div class="mb-3">
                                <label class="form-label text-muted small fw-bold">Kop Surat Ijasah / Rapor</label>
                                <?php if(!empty($pengaturan['kop_ijasah'])): ?>
                                    <div class="mb-2">
                                        <img src="<?= base_url('uploads/' . $pengaturan['kop_ijasah']) ?>" alt="Kop Surat" class="img-fluid border rounded" style="max-height: 100px;">
                                    </div>
                                <?php endif; ?>
                                <input type="file" name="kop_ijasah" class="form-control rounded-3 py-2" accept="image/*">
                                <small class="text-muted">Biarkan kosong jika tidak ingin mengubah kop. (Disarankan rasio lebar dan memanjang horizontal)</small>
                            </div>
                            
                            <hr>
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
                                <h5 class="fw-bold m-0">Total Bobot:</h5>
                                <h4 class="fw-bold m-0" id="total_bobot">100%</h4>
                            </div>
                            
                            <button type="submit" class="btn btn-primary rounded-pill w-100 py-2 shadow-sm" id="btnSave"><i class="bi bi-save me-1"></i> Simpan Pengaturan</button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="alert alert-info rounded-4 border-0 shadow-sm p-4">
                    <h5 class="fw-bold"><i class="bi bi-info-circle-fill me-2"></i> Informasi Perhitungan</h5>
                    <p class="mb-2">Sistem akan menghitung <strong>Nilai Akhir</strong> setiap mata pelajaran pada E-Raport (Guru) maupun Rapor Digital (Siswa) menggunakan rumus:</p>
                    <div class="bg-white p-3 rounded-3 text-dark font-monospace small mb-3">
                        NA = (Kuis × Bobot_Kuis) + (UAS × Bobot_UAS) + (PoinSiswa × Bobot_Poin)
                    </div>
                    <ul class="mb-0">
                        <li><strong>Kuis & UAS</strong>: Nilai murni siswa rentang 0-100.</li>
                        <li><strong>Poin Siswa</strong>: Total poin disiplin/pelanggaran. Asumsinya poin positif (100) adalah nilai maksimal. Poin siswa bersifat global (satu nilai poin berlaku ke semua mata pelajaran).</li>
                        <li>Total ketiga persentase bobot <strong>harus tepat 100%</strong>.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const inputs = document.querySelectorAll('.bobot-input');
    const totalDisplay = document.getElementById('total_bobot');
    const btnSave = document.getElementById('btnSave');
    
    function hitungTotal() {
        let total = 0;
        inputs.forEach(input => {
            total += parseInt(input.value || 0);
        });
        
        totalDisplay.innerText = total + '%';
        
        if(total !== 100) {
            totalDisplay.classList.add('text-danger');
            btnSave.disabled = true;
        } else {
            totalDisplay.classList.remove('text-danger');
            btnSave.disabled = false;
        }
    }
    
    inputs.forEach(input => {
        input.addEventListener('input', hitungTotal);
    });
    
    hitungTotal();
});
</script>

<?= view('layout/footer') ?>

