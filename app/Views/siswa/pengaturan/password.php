<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<style>
@media (max-width: 767.98px) {
    .content-wrapper {
        padding: 10px 8px !important;
    }
}
.settings-nav-pill {
    padding: 10px 20px;
    border-radius: 50px;
    font-weight: 600;
    font-size: 0.9rem;
    transition: all 0.3s ease;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}
.settings-nav-pill.active {
    background: #4361ee;
    color: #fff !important;
    box-shadow: 0 4px 15px rgba(67, 97, 238, 0.3);
}
.settings-nav-pill:not(.active) {
    background: #f1f5f9;
    color: #64748b;
}
.settings-nav-pill:not(.active):hover {
    background: #e2e8f0;
    color: #1e293b;
}
.password-toggle-btn {
    cursor: pointer;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-left: none;
    color: #64748b;
    transition: color 0.2s;
}
.password-toggle-btn:hover {
    color: #4361ee;
}
</style>

<div class="content-wrapper">
    <div class="page-header-card mb-4" style="background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);">
        <div class="row align-items-center">
            <div class="col-md-8">
                <span class="badge bg-black bg-opacity-20 text-white rounded-pill px-3 py-2 mb-2">
                    <i class="bi bi-shield-lock-fill me-1"></i> Keamanan Akun
                </span>
                <h3 class="page-title text-white mb-2">Pengaturan Password</h3>
                <p class="page-subtitle text-white-50 mb-0">Kelola kata sandi untuk melindungi akun portal santri Anda.</p>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <a href="<?= base_url('siswa/pengaturan/profil') ?>" class="btn btn-light rounded-pill px-4 shadow-sm fw-semibold">
                    <i class="bi bi-person-badge me-1"></i> Ubah Data Santri
                </a>
            </div>
        </div>
    </div>

    <div class="px-2 px-md-4">
        <!-- NAVIGASI TAB CEPAT -->
        <div class="d-flex gap-2 mb-4">
            <a href="<?= base_url('siswa/pengaturan/password') ?>" class="settings-nav-pill active">
                <i class="bi bi-key-fill"></i> Ganti Password
            </a>
            <a href="<?= base_url('siswa/pengaturan/profil') ?>" class="settings-nav-pill">
                <i class="bi bi-person-lines-fill"></i> Data Santri
            </a>
        </div>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4 d-flex align-items-center p-3">
                <i class="bi bi-exclamation-triangle-fill fs-4 me-3 text-danger"></i>
                <div>
                    <h6 class="mb-0 fw-bold">Gagal Menyimpan</h6>
                    <small><?= esc(session()->getFlashdata('error')) ?></small>
                </div>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4 d-flex align-items-center p-3">
                <i class="bi bi-check-circle-fill fs-4 me-3 text-success"></i>
                <div>
                    <h6 class="mb-0 fw-bold">Berhasil</h6>
                    <small><?= esc(session()->getFlashdata('success')) ?></small>
                </div>
            </div>
        <?php endif; ?>

        <div class="row g-4">
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
                    <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
                        <h5 class="fw-bold text-dark m-0">
                            <i class="bi bi-shield-lock text-primary me-2"></i> Form Ubah Password
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <form method="POST" action="<?= base_url('siswa/pengaturan/password/save') ?>" id="formPassword">
                            <?= csrf_field() ?>

                            <div class="mb-3">
                                <label class="form-label small fw-semibold text-muted">NIS / Username Login</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0 text-muted"><i class="bi bi-person-fill"></i></span>
                                    <input type="text" class="form-control bg-light border-0 fw-semibold" value="<?= esc($siswa['nis'] ?? '') ?>" readonly>
                                </div>
                                <small class="text-muted" style="font-size: 0.8rem;">NIS bersifat permanen dan tidak dapat diubah.</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-semibold text-dark">Password Saat Ini (Lama) <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-lock-fill"></i></span>
                                    <input type="password" name="password_lama" id="passLama" class="form-control border-start-0 border-end-0" placeholder="Masukkan password saat ini" required>
                                    <span class="input-group-text password-toggle-btn rounded-end" onclick="togglePass('passLama', 'iconLama')">
                                        <i class="bi bi-eye" id="iconLama"></i>
                                    </span>
                                </div>
                            </div>

                            <hr class="my-4 border-light">

                            <div class="mb-3">
                                <label class="form-label small fw-semibold text-dark">Password Baru <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-key-fill"></i></span>
                                    <input type="password" name="password_baru" id="passBaru" class="form-control border-start-0 border-end-0" placeholder="Minimal 4 karakter" minlength="4" required>
                                    <span class="input-group-text password-toggle-btn rounded-end" onclick="togglePass('passBaru', 'iconBaru')">
                                        <i class="bi bi-eye" id="iconBaru"></i>
                                    </span>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label small fw-semibold text-dark">Konfirmasi Password Baru <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-check2-all"></i></span>
                                    <input type="password" name="konfirmasi_password" id="passKonf" class="form-control border-start-0 border-end-0" placeholder="Ulangi password baru" minlength="4" required>
                                    <span class="input-group-text password-toggle-btn rounded-end" onclick="togglePass('passKonf', 'iconKonf')">
                                        <i class="bi bi-eye" id="iconKonf"></i>
                                    </span>
                                </div>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary rounded-pill py-2 fw-semibold shadow-sm">
                                    <i class="bi bi-check-circle-fill me-1"></i> Perbarui Kata Sandi
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- CARD PETUNJUK & INFORMASI KEAMANAN -->
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="bg-primary bg-opacity-10 text-primary rounded-circle p-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                <i class="bi bi-info-circle-fill fs-5"></i>
                            </div>
                            <h6 class="fw-bold m-0 text-dark">Tips Keamanan Password</h6>
                        </div>
                        <ul class="text-muted small ps-3 mb-0" style="line-height: 1.8;">
                            <li>Gunakan kata sandi yang mudah diingat oleh Anda, tetapi sulit ditebak oleh orang lain.</li>
                            <li>Jangan bagikan password kepada teman sekamar atau orang lain.</li>
                            <li>Setelah berhasil mengganti password, Anda akan langsung menggunakan kata sandi baru untuk login selanjutnya.</li>
                            <li>Jika Anda lupa password sama sekali, hubungi **Administrator Pondok** untuk reset password.</li>
                        </ul>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4 bg-white p-4">
                    <div class="d-flex align-items-center gap-3">
                        <img v-if="s.gambar" src="<?= !empty($siswa['gambar']) ? base_url('uploads/siswa/' . $siswa['gambar']) : '' ?>" 
                             class="rounded-circle shadow-sm" style="width: 60px; height: 60px; object-fit: cover; <?= empty($siswa['gambar']) ? 'display:none;' : '' ?>">
                        <?php if (empty($siswa['gambar'])): ?>
                            <i class="bi bi-person-circle text-muted" style="font-size: 60px;"></i>
                        <?php endif; ?>
                        <div>
                            <h6 class="fw-bold mb-1 text-dark"><?= esc($siswa['nama'] ?? '') ?></h6>
                            <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-1">
                                <?= esc($siswa['kelas'] ?? 'Belum ada kelas') ?>
                            </span>
                            <div class="small text-muted mt-1">
                                <i class="bi bi-tag-fill me-1"></i> <?= esc($siswa['nama_program'] ?? 'Program Umum') ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function togglePass(inputId, iconId) {
    const input = document.getElementById(inputId);
    const icon = document.getElementById(iconId);
    if (!input || !icon) return;
    
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('bi-eye');
        icon.classList.add('bi-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('bi-eye-slash');
        icon.classList.add('bi-eye');
    }
}
</script>

<?= view('layout/footer') ?>
