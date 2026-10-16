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
                    <i class="bi bi-gear-fill me-1"></i> Akun Guru
                </span>
                <h3 class="page-title text-white mb-2">Pengaturan Akun</h3>
                <p class="page-subtitle text-white-50 mb-0">Kelola kredensial akun login dan kata sandi Anda.</p>
            </div>
        </div>
    </div>

    <div class="px-2 px-md-4">
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-3">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> <?= esc($error) ?>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-3">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> <?= esc(session()->getFlashdata('error')) ?>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success border-0 shadow-sm rounded-4 mb-3">
                <i class="bi bi-check-circle-fill me-2"></i> <?= esc(session()->getFlashdata('success')) ?>
            </div>
        <?php endif; ?>

        <div class="card border-0 shadow-sm rounded-4 bg-white mb-5">
            <div class="card-body p-3 p-md-4">
                <?php if (!empty($guru)): ?>
                <form method="POST" action="<?= base_url('guru/settings/save') ?>">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-muted">Nama Lengkap</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0 rounded-start-pill text-muted"><i class="bi bi-person"></i></span>
                            <input type="text" class="form-control bg-light border-0 rounded-end-pill" value="<?= esc($guru['nama'] ?? '') ?>" readonly>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-muted">NIP (Username Login)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0 rounded-start-pill text-muted"><i class="bi bi-card-text"></i></span>
                            <input type="text" name="nip" class="form-control bg-light border-0 rounded-end-pill" value="<?= esc($guru['nip'] ?? '') ?>" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-semibold text-muted">Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0 rounded-start-pill text-muted"><i class="bi bi-key"></i></span>
                            <input type="text" name="password" class="form-control bg-light border-0 rounded-end-pill" value="<?= esc($guru['password'] ?? '') ?>" required>
                        </div>
                    </div>

                    <button class="btn btn-primary rounded-pill px-5 py-2 shadow-sm fw-semibold">
                        <i class="bi bi-save me-1"></i> Simpan Perubahan
                    </button>
                </form>
                <?php else: ?>
                    <div class="text-muted py-4 text-center">
                        <i class="bi bi-person-x fs-1 d-block mb-2 text-secondary"></i>
                        Data guru tidak ditemukan.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?= view('layout/footer') ?>

