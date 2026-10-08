<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<div class="content-wrapper">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <h4 class="fw-bold">Pengaturan Akun</h4>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger">
            <?= esc($error) ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger">
            <?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success">
            <?= esc(session()->getFlashdata('success')) ?>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body">
            <?php if (!empty($guru)): ?>
            <form method="POST" action="<?= base_url('guru/settings/save') ?>">
                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <input type="text" class="form-control" value="<?= esc($guru['nama'] ?? '') ?>" readonly>
                </div>

                <div class="mb-3">
                    <label class="form-label">NIP (Username)</label>
                    <input type="text" name="nip" class="form-control" value="<?= esc($guru['nip'] ?? '') ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="text" name="password" class="form-control" value="<?= esc($guru['password'] ?? '') ?>" required>
                </div>

                <button class="btn btn-primary">Simpan Perubahan</button>
            </form>
            <?php else: ?>
                <div class="text-muted">Data guru tidak ditemukan.</div>
            <?php endif; ?>
        </div>
    </div>

</div>

<?= view('layout/footer') ?>

