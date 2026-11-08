<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<div class="content-wrapper">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 pt-3 px-4">
        <div>
            <h3 class="fw-bold m-0"><i class="bi bi-person-badge text-primary me-2"></i> Profil Karakter (HEXACO)</h3>
            <p class="text-muted mb-0">Hasil asesmen dan analisis kepribadian siswa berdasarkan model HEXACO.</p>
        </div>
    </div>

    <div class="px-4">
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-4 text-center py-5">
                <div class="mb-3">
                    <i class="bi bi-person-bounding-box text-primary" style="font-size: 3.5rem;"></i>
                </div>
                <h4 class="fw-bold mb-2">Hasil Tes Kepribadian Siswa</h4>
                <p class="text-muted mx-auto" style="max-width: 600px;">
                    Halaman ini menampilkan profil karakter dan hasil tes HEXACO Anda. Informasi detail asesmen kepribadian akan disajikan di sini setelah tes diselesaikan atau divalidasi oleh Guru Bimbingan & Konseling (BK).
                </p>
            </div>
        </div>
    </div>
</div>

<?= view('layout/footer') ?>

