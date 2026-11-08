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
.profile-avatar-wrapper {
    position: relative;
    width: 120px;
    height: 120px;
    margin: 0 auto 1.5rem auto;
}
.profile-avatar-img {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    object-fit: cover;
    border: 4px solid #fff;
    box-shadow: 0 6px 20px rgba(0,0,0,0.1);
}
.avatar-upload-btn {
    position: absolute;
    bottom: 0;
    right: 0;
    background: #4361ee;
    color: #fff;
    border-radius: 50%;
    width: 36px;
    height: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    box-shadow: 0 2px 8px rgba(0,0,0,0.2);
    transition: transform 0.2s;
}
.avatar-upload-btn:hover {
    transform: scale(1.1);
}
</style>

<div class="content-wrapper">
    <div class="page-header-card mb-4" style="background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);">
        <div class="row align-items-center">
            <div class="col-md-8">
                <span class="badge bg-black bg-opacity-20 text-white rounded-pill px-3 py-2 mb-2">
                    <i class="bi bi-person-badge-fill me-1"></i> Biodata Santri
                </span>
                <h3 class="page-title text-white mb-2">Data Santri / Profil</h3>
                <p class="page-subtitle text-white-50 mb-0">Perbarui nama, alamat asal kota, tanggal lahir, dan foto profil Anda.</p>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <a href="<?= base_url('siswa/pengaturan/password') ?>" class="btn btn-light rounded-pill px-4 shadow-sm fw-semibold">
                    <i class="bi bi-key-fill me-1"></i> Ganti Password
                </a>
            </div>
        </div>
    </div>

    <div class="px-2 px-md-4">
        <!-- NAVIGASI TAB CEPAT -->
        <div class="d-flex gap-2 mb-4">
            <a href="<?= base_url('siswa/pengaturan/password') ?>" class="settings-nav-pill">
                <i class="bi bi-key-fill"></i> Ganti Password
            </a>
            <a href="<?= base_url('siswa/pengaturan/profil') ?>" class="settings-nav-pill active">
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

        <form method="POST" action="<?= base_url('siswa/pengaturan/profil/save') ?>" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <div class="row g-4">
                <!-- FORM UTAMA YANG BISA DIEDIT -->
                <div class="col-lg-7">
                    <div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
                        <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
                            <h5 class="fw-bold text-dark m-0">
                                <i class="bi bi-pencil-square text-primary me-2"></i> Biodata Diri Santri
                            </h5>
                        </div>
                        <div class="card-body p-4">

                            <!-- FOTO PROFIL SECTION -->
                            <div class="text-center mb-4">
                                <div class="profile-avatar-wrapper">
                                    <?php if (!empty($siswa['gambar'])): ?>
                                        <img src="<?= base_url('uploads/siswa/' . $siswa['gambar']) ?>" id="previewAvatar" class="profile-avatar-img">
                                    <?php else: ?>
                                        <div id="defaultAvatar" class="profile-avatar-img bg-light d-flex align-items-center justify-content-center text-muted">
                                            <i class="bi bi-person-fill" style="font-size: 60px;"></i>
                                        </div>
                                        <img src="" id="previewAvatar" class="profile-avatar-img" style="display: none;">
                                    <?php endif; ?>
                                    <label for="inputGambar" class="avatar-upload-btn" title="Ganti Foto">
                                        <i class="bi bi-camera-fill"></i>
                                    </label>
                                    <input type="file" name="gambar" id="inputGambar" class="d-none" accept="image/jpeg,image/png,image/webp,image/jpg" onchange="previewFoto(this)">
                                </div>
                                <small class="text-muted d-block">Klik ikon kamera untuk ganti foto (Format: JPG, PNG, WEBP, Maks. 2MB)</small>
                            </div>

                            <!-- NAMA LENGKAP -->
                            <div class="mb-3">
                                <label class="form-label small fw-semibold text-dark">Nama Lengkap Santri <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-person-badge"></i></span>
                                    <input type="text" name="nama" class="form-control border-start-0" value="<?= esc($siswa['nama'] ?? '') ?>" placeholder="Nama lengkap sesuai dokumen resmi" required>
                                </div>
                            </div>

                            <!-- ALAMAT / ASAL KOTA -->
                            <div class="mb-3">
                                <label class="form-label small fw-semibold text-dark">Alamat / Asal Kota (Kabupaten/Kota)</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0 text-danger"><i class="bi bi-geo-alt-fill"></i></span>
                                    <input type="text" list="listKota" name="alamat" id="inputAlamat" class="form-control border-start-0" value="<?= esc($siswa['alamat'] ?? '') ?>" placeholder="Pilih atau ketik nama Kota / Kabupaten">
                                    <datalist id="listKota"></datalist>
                                </div>
                                <small class="text-muted" style="font-size: 0.8rem;">Ketik beberapa huruf nama kota Anda se-Indonesia (contoh: <em>Bogor, Bandung, Surabaya, Medan</em>).</small>
                            </div>

                            <!-- TANGGAL LAHIR -->
                            <div class="mb-4">
                                <label class="form-label small fw-semibold text-dark">Tanggal Lahir</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-calendar-event"></i></span>
                                    <input type="date" name="tanggal_lahir" class="form-control border-start-0" value="<?= esc($siswa['tanggal_lahir'] ?? '') ?>">
                                </div>
                                <small class="text-muted" style="font-size: 0.8rem;">Format: Bulan / Hari / Tahun.</small>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary rounded-pill py-2 fw-semibold shadow-sm">
                                    <i class="bi bi-check-circle-fill me-1"></i> Simpan Perubahan Biodata
                                </button>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- INFORMASI AKADEMIK READ-ONLY (DITENTUKAN PONDOK) -->
                <div class="col-lg-5">
                    <div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
                        <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
                            <h6 class="fw-bold text-dark m-0">
                                <i class="bi bi-lock-fill text-secondary me-2"></i> Informasi Akademik (Resmi)
                            </h6>
                        </div>
                        <div class="card-body p-4">
                            <div class="alert alert-light border rounded-3 p-3 mb-4">
                                <small class="text-muted d-block" style="font-size: 0.8rem;">
                                    <i class="bi bi-info-circle me-1 text-primary"></i> Data berikut ini ditentukan secara resmi oleh pengurus pondok pesantren dan tidak dapat diubah oleh santri.
                                </small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-semibold text-muted">Nomor Induk Siswa (NIS)</label>
                                <input type="text" class="form-control bg-light border-0 fw-semibold text-dark" value="<?= esc($siswa['nis'] ?? '-') ?>" readonly>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-semibold text-muted">Jenis Kelamin</label>
                                <input type="text" class="form-control bg-light border-0 fw-semibold text-dark" value="<?= ($siswa['jenis_kelamin'] ?? 'L') === 'P' ? 'Perempuan' : 'Laki-laki' ?>" readonly>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-semibold text-muted">Penempatan Kelas</label>
                                <input type="text" class="form-control bg-light border-0 fw-semibold text-dark" value="<?= esc($siswa['kelas'] ?? 'Belum Ditentukan') ?>" readonly>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-semibold text-muted">Program Utama</label>
                                <input type="text" class="form-control bg-light border-0 fw-semibold text-dark" value="<?= esc($siswa['nama_program'] ?? 'Program Umum') ?>" readonly>
                            </div>

                            <div class="mb-0">
                                <label class="form-label small fw-semibold text-muted">Nomor Kartu Presensi RFID (UID)</label>
                                <input type="text" class="form-control bg-light border-0 fw-semibold text-dark" value="<?= esc($siswa['uid_kartu'] ?? 'Belum ada kartu') ?>" readonly>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

        </form>
    </div>
</div>

<!-- AUTOCOMPLETE KOTA SE-INDONESIA -->
<script src="<?= base_url('js/daftar_kota.js') ?>"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    if (typeof DAFTAR_KOTA_INDONESIA !== 'undefined') {
        const datalist = document.getElementById('listKota');
        if (datalist) {
            let optionsHtml = '';
            DAFTAR_KOTA_INDONESIA.forEach(function(kota) {
                optionsHtml += `<option value="${kota}">`;
            });
            datalist.innerHTML = optionsHtml;
        }
    }
});

function previewFoto(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.getElementById('previewAvatar');
            const defaultAvatar = document.getElementById('defaultAvatar');
            if (preview) {
                preview.src = e.target.result;
                preview.style.display = 'block';
            }
            if (defaultAvatar) {
                defaultAvatar.style.display = 'none';
            }
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>

<?= view('layout/footer') ?>
