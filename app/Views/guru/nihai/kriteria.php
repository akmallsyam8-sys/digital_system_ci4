<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<div class="content-wrapper">
    <!-- PAGE HEADER -->
    <div class="page-header-card">
        <div>
            <div class="d-flex align-items-center flex-wrap gap-2 mb-2">
                <a href="<?= base_url('guru/nihai') ?>" class="btn-header-back">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
                <span class="badge-header-glass">
                    <i class="bi bi-mortarboard-fill opacity-75"></i>
                    <?= esc($ujian['nama_program']) ?> <span class="opacity-50 mx-1">&bull;</span> <?= esc($ujian['nama_periode']) ?>
                </span>
            </div>
            <h3 class="m-0"><i class="bi bi-sliders me-2"></i> Kriteria & Bobot Penilaian</h3>
            <p class="text-muted mb-0 small">Atur aspek/rubrik penilaian untuk mata ujian <strong><?= esc($ujian['nama_ujian']) ?></strong>. Total persentase bobot harus 100%.</p>
        </div>
        <div>
            <a href="<?= base_url('guru/nihai/input/' . $ujian['id']) ?>" class="btn btn-primary rounded-pill px-3 py-2 shadow-sm fw-semibold">
                <i class="bi bi-pencil-square me-1"></i> Langsung ke Form Nilai
            </a>
        </div>
    </div>

    <div class="px-2 px-md-4">
        <!-- FLASH MESSAGES -->
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success border-0 shadow-sm rounded-4 mb-3 d-flex align-items-center">
                <i class="bi bi-check-circle-fill me-2 fs-5"></i>
                <div><?= session()->getFlashdata('success') ?></div>
            </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-3 d-flex align-items-center">
                <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                <div><?= session()->getFlashdata('error') ?></div>
            </div>
        <?php endif; ?>

        <div class="row">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden mb-4">
                    <div class="card-header bg-white py-3 px-4 border-0 d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold mb-0 text-dark">Rincian Kriteria Penilaian</h5>
                        <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold" id="btnTambahKriteria">
                            <i class="bi bi-plus-circle me-1"></i> Tambah Kriteria
                        </button>
                    </div>

                    <form action="<?= base_url('guru/nihai/save_kriteria/' . $ujian['id']) ?>" method="post">
                        <?= csrf_field() ?>

                        <div class="card-body p-4 pt-2">
                            <p class="text-muted small mb-3">
                                Guru penguji bebas membagi aspek penilaian. Contoh: Ujian Ceramah (Kelancaran: 40%, Tata Bahasa: 30%, Penampilan: 30%) atau Ujian Al-Quran (Makhraj: 50%, Kelancaran: 50%).
                            </p>

                            <div id="kriteriaContainer">
                                <?php if (!empty($kriteria)): ?>
                                    <?php foreach ($kriteria as $idx => $k): ?>
                                        <div class="row g-2 align-items-center mb-3 kriteria-row">
                                            <div class="col-md-7">
                                                <label class="form-label small text-muted fw-semibold mb-1">Nama Aspek / Kriteria</label>
                                                <input type="text" name="nama_kriteria[]" class="form-control" value="<?= esc($k['nama_kriteria']) ?>" placeholder="misal: Kelancaran, Tajwid, Tata Bahasa" required>
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label small text-muted fw-semibold mb-1">Bobot (%)</label>
                                                <div class="input-group">
                                                    <input type="number" step="0.1" name="bobot[]" class="form-control bobot-input text-center" value="<?= esc($k['bobot']) ?>" required>
                                                    <span class="input-group-text">%</span>
                                                </div>
                                            </div>
                                            <div class="col-md-2 text-end pt-md-4">
                                                <button type="button" class="btn btn-outline-danger btn-sm rounded-pill px-2 btn-hapus-row" title="Hapus baris ini">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <div class="row g-2 align-items-center mb-3 kriteria-row">
                                        <div class="col-md-7">
                                            <label class="form-label small text-muted fw-semibold mb-1">Nama Aspek / Kriteria</label>
                                            <input type="text" name="nama_kriteria[]" class="form-control" value="Nilai Ujian" placeholder="misal: Kelancaran" required>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label small text-muted fw-semibold mb-1">Bobot (%)</label>
                                            <div class="input-group">
                                                <input type="number" step="0.1" name="bobot[]" class="form-control bobot-input text-center" value="100" required>
                                                <span class="input-group-text">%</span>
                                            </div>
                                        </div>
                                        <div class="col-md-2 text-end pt-md-4">
                                            <button type="button" class="btn btn-outline-danger btn-sm rounded-pill px-2 btn-hapus-row" title="Hapus baris ini">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- TOTAL BOBOT INDICATOR -->
                            <div class="p-3 rounded-3 mt-3 d-flex justify-content-between align-items-center" id="totalBobotBox" style="background-color: #f8f9fa;">
                                <div class="fw-bold">
                                    Total Bobot Keseluruhan:
                                </div>
                                <div>
                                    <span class="fs-5 fw-bold" id="totalBobotText">100%</span>
                                    <span class="badge rounded-pill ms-2" id="totalBobotBadge">Sesuai (100%)</span>
                                </div>
                            </div>
                        </div>

                        <div class="card-footer bg-light p-3 px-4 border-0 d-flex justify-content-between align-items-center">
                            <a href="<?= base_url('guru/nihai') ?>" class="btn btn-light rounded-pill px-3">Batal</a>
                            <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm fw-semibold" id="btnSimpanKriteria">
                                <i class="bi bi-check2-circle me-1"></i> Simpan Kriteria Penilaian
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- SIDEBAR INFO -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 bg-white p-4 mb-4">
                    <h6 class="fw-bold text-dark mb-3"><i class="bi bi-lightbulb-fill me-2 text-warning"></i> Panduan Pengaturan Bobot</h6>
                    <ul class="text-muted small ps-3 mb-0" style="line-height: 1.7;">
                        <li>Anda dapat membagi 1 mata ujian menjadi 1 sampai 5 sub-kriteria.</li>
                        <li>Contoh: Praktik Mengajar (Persiapan RPP: 20%, Penguasaan Materi: 40%, Metode & Media: 40%).</li>
                        <li>Sistem otomatis menghitung nilai akhir santri berdasarkan rumus: <br><code>(Nilai A × Bobot A) + (Nilai B × Bobot B)</code>.</li>
                        <li>Pastikan jumlah total persentase bobot tepat <strong>100%</strong> agar tombol simpan aktif.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const container = document.getElementById('kriteriaContainer');
    const btnTambah = document.getElementById('btnTambahKriteria');
    const totalText = document.getElementById('totalBobotText');
    const totalBadge = document.getElementById('totalBobotBadge');
    const btnSimpan = document.getElementById('btnSimpanKriteria');

    function calculateTotal() {
        const inputs = document.querySelectorAll('.bobot-input');
        let sum = 0;
        inputs.forEach(input => {
            sum += parseFloat(input.value) || 0;
        });

        totalText.textContent = sum.toFixed(1) + '%';
        if (Math.abs(sum - 100.0) < 0.01) {
            totalText.className = 'fs-5 fw-bold text-success';
            totalBadge.className = 'badge bg-success rounded-pill ms-2';
            totalBadge.textContent = 'Tepat 100%';
            btnSimpan.disabled = false;
        } else {
            totalText.className = 'fs-5 fw-bold text-danger';
            totalBadge.className = 'badge bg-danger rounded-pill ms-2';
            totalBadge.textContent = 'Harus 100% (Selisih: ' + (100 - sum).toFixed(1) + '%)';
            btnSimpan.disabled = true;
        }
    }

    if (btnTambah) {
        btnTambah.addEventListener('click', function() {
            const row = document.createElement('div');
            row.className = 'row g-2 align-items-center mb-3 kriteria-row';
            row.innerHTML = `
                <div class="col-md-7">
                    <label class="form-label small text-muted fw-semibold mb-1">Nama Aspek / Kriteria</label>
                    <input type="text" name="nama_kriteria[]" class="form-control" placeholder="misal: Aspek Penilaian" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label small text-muted fw-semibold mb-1">Bobot (%)</label>
                    <div class="input-group">
                        <input type="number" step="0.1" name="bobot[]" class="form-control bobot-input text-center" value="0" required>
                        <span class="input-group-text">%</span>
                    </div>
                </div>
                <div class="col-md-2 text-end pt-md-4">
                    <button type="button" class="btn btn-outline-danger btn-sm rounded-pill px-2 btn-hapus-row" title="Hapus baris ini">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            `;
            container.appendChild(row);
            attachListeners();
            calculateTotal();
        });
    }

    function attachListeners() {
        document.querySelectorAll('.bobot-input').forEach(input => {
            input.removeEventListener('input', calculateTotal);
            input.addEventListener('input', calculateTotal);
        });

        document.querySelectorAll('.btn-hapus-row').forEach(btn => {
            btn.onclick = function() {
                const rows = document.querySelectorAll('.kriteria-row');
                if (rows.length > 1) {
                    btn.closest('.kriteria-row').remove();
                    calculateTotal();
                } else {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Perhatian',
                        text: 'Minimal harus ada 1 kriteria penilaian.',
                        confirmButtonColor: '#2563eb',
                        customClass: {
                            popup: 'rounded-4 shadow-lg',
                            confirmButton: 'rounded-pill px-4'
                        }
                    });
                }
            };
        });
    }

    attachListeners();
    calculateTotal();
});
</script>

<?= view('layout/footer') ?>
