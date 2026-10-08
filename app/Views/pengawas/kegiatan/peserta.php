<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<div class="content-wrapper" id="app">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <a href="<?= base_url('pengawas/kegiatan') ?>" class="btn btn-sm btn-light rounded-pill mb-2 px-3">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Master Kegiatan
            </a>
            <h3 class="fw-bold m-0"><i class="bi bi-people-fill text-primary me-2"></i> Peserta Kegiatan: <?= $kegiatan['nama_kegiatan'] ?></h3>
            <p class="text-muted mb-0">Jadwal: <?= $kegiatan['hari'] ?>, <?= substr($kegiatan['jam_mulai'],0,5) ?> - <?= substr($kegiatan['jam_selesai'],0,5) ?></p>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <form action="<?= base_url('pengawas/kegiatan/savePeserta') ?>" method="POST">
                <input type="hidden" name="id_kegiatan" value="<?= $kegiatan['id'] ?>">
                
                <div class="alert alert-info border-0 rounded-3 mb-4">
                    <i class="bi bi-info-circle-fill me-2"></i> Centang guru yang menjadi peserta pada kegiatan ini.
                </div>

                <div class="row g-3 mb-4">
                    <?php foreach ($gurus as $guru): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="form-check border rounded-3 p-3 d-flex align-items-center hover-lift bg-white">
                            <input class="form-check-input ms-0 me-3" type="checkbox" name="gurus[]" value="<?= $guru['id'] ?>" 
                                   id="guru_<?= $guru['id'] ?>" style="transform: scale(1.3);"
                                   <?= in_array($guru['id'], $peserta_ids) ? 'checked' : '' ?>>
                            <label class="form-check-label flex-grow-1 cursor-pointer" for="guru_<?= $guru['id'] ?>">
                                <div class="fw-bold text-dark"><?= $guru['nama'] ?></div>
                                <div class="small text-muted">NIP: <?= $guru['nip'] ?></div>
                            </label>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="text-end border-top pt-4">
                    <button type="submit" class="btn btn-primary rounded-pill px-5 py-2 fw-medium">
                        <i class="bi bi-save me-1"></i> Simpan Peserta
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.cursor-pointer { cursor: pointer; }
.hover-lift { transition: transform 0.2s, box-shadow 0.2s; }
.hover-lift:hover { transform: translateY(-3px); box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important; }
</style>

<?= view('layout/footer') ?>

