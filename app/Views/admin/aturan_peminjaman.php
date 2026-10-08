<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<div class="content-wrapper">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h3 class="fw-bold m-0"><i class="bi bi-gear text-primary me-2"></i> Aturan Peminjaman</h3>
            <p class="text-muted mb-0">Atur batas waktu dan nominal denda peminjaman buku perpustakaan.</p>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 glass-panel">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
                    <h5 class="fw-bold text-dark"><i class="bi bi-sliders text-primary me-2"></i> Form Pengaturan</h5>
                </div>
                <div class="card-body p-4 mt-2">
                    <form action="<?= base_url('admin/aturanpeminjaman/save') ?>" method="POST">
                        <div class="mb-4">
                            <label class="form-label fw-bold text-muted small">Batas Maksimal Peminjaman (Hari)</label>
                            <div class="input-group shadow-sm rounded-3">
                                <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-calendar-event"></i></span>
                                <input type="number" 
                                       name="batas_hari_pinjam" 
                                       class="form-control border-start-0 py-2 ps-0" 
                                       value="<?= $aturan['batas_hari_pinjam'] ?? 7 ?>" 
                                       required min="1">
                                <span class="input-group-text bg-light text-muted fw-medium">Hari</span>
                            </div>
                            <div class="form-text">Lama maksimal siswa dapat meminjam buku sebelum dihitung denda.</div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold text-muted small">Denda Keterlambatan (Per Hari)</label>
                            <div class="input-group shadow-sm rounded-3">
                                <span class="input-group-text bg-white border-end-0 text-muted fw-medium">Rp</span>
                                <input type="number" 
                                       name="denda_per_hari" 
                                       class="form-control border-start-0 py-2 ps-0" 
                                       value="<?= $aturan['denda_per_hari'] ?? 1000 ?>" 
                                       required min="0" step="500">
                            </div>
                            <div class="form-text">Nominal denda per hari jika pengembalian melewati batas maksimal.</div>
                        </div>

                        <hr class="text-muted opacity-25 my-4">

                        <button type="submit" class="btn btn-elegant shadow-sm py-2 px-4 rounded-3 fw-bold w-100">
                            <i class="bi bi-save me-1"></i> Simpan Pengaturan
                        </button>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 d-none d-md-block">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-primary bg-opacity-10 text-primary p-4 d-flex justify-content-center align-items-center flex-column text-center border border-primary border-opacity-25">
                <i class="bi bi-info-circle-fill fs-1 mb-3"></i>
                <h5 class="fw-bold">Informasi Pengaturan</h5>
                <p class="mb-0 px-3 opacity-75">Perubahan pada aturan peminjaman ini akan langsung berlaku pada sistem peminjaman baru, serta perhitungan "Denda Berjalan" untuk buku yang saat ini belum dikembalikan.</p>
            </div>
        </div>
    </div>

</div>

<?= view('layout/footer') ?>

