<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<div class="content-wrapper">
    <!-- PAGE HEADER -->
    <div class="page-header-card">
        <div>
            <div class="d-flex align-items-center flex-wrap gap-2 mb-2">
                <a href="<?= base_url('admin/nihai') ?>" class="btn-header-back">
                    <i class="bi bi-arrow-left"></i> Kembali ke Master Agenda
                </a>
                <span class="badge-header-glass">
                    <i class="bi bi-gear-wide-connected opacity-75"></i> Pengaturan Global Terpusat
                </span>
            </div>
            <h3 class="m-0 text-white fw-bold"><i class="bi bi-file-earmark-check-fill me-2"></i> Pengaturan Dokumen Nihai & SKL</h3>
            <p class="text-white-50 mb-0 small">Konfigurasi kop surat berbasis gambar (PNG), pejabat pengesahan, dan redaksi surat yang berlaku otomatis untuk seluruh agenda Imtihan Nihai.</p>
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

        <!-- BANNER INFORMASI GLOBAL -->
        <div class="card border-0 shadow-sm rounded-4 mb-4" style="background: linear-gradient(135deg, #EFF6FF 0%, #DBEAFE 100%); border-left: 5px solid #2563EB !important;">
            <div class="card-body p-3 p-md-4 d-flex align-items-start gap-3">
                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center flex-shrink-0" style="width: 44px; height: 44px;">
                    <i class="bi bi-info-circle-fill fs-5"></i>
                </div>
                <div>
                    <h6 class="fw-bold text-primary mb-1">Pengaturan Berlaku untuk Semua Dokumen Nihai</h6>
                    <p class="text-secondary small mb-0">
                        Anda cukup mengatur kop dan pejabat penandatangan <strong>1 kali di halaman ini</strong>. Seluruh berkas <strong>Surat Keterangan Kelulusan (SKL)</strong> santri pada semua program (Aliyah/Tsanawi) akan langsung menggunakan format ini secara otomatis. Data santri (Nama, NIS, Kelas) dan Predikat Kelulusan diambil langsung secara real-time dari database.
                    </p>
                </div>
            </div>
        </div>

        <!-- FORM CARD PENGATURAN DOKUMEN -->
        <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden mb-5">
            <div class="card-header bg-white py-3 px-4 border-bottom d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="fw-bold mb-0 text-dark"><i class="bi bi-sliders2 text-primary me-2"></i> Formulir Pengaturan Dokumen Kelulusan</h5>
                    <small class="text-muted">Upload kop surat resmi dan sesuaikan titimangsa penandatanganan.</small>
                </div>
            </div>
            
            <form action="<?= base_url('admin/nihai/save_pengaturan') ?>" method="post" enctype="multipart/form-data">
                <div class="card-body p-4">
                    <!-- SECTION 1: KOP SURAT BERBASIS GAMBAR (PNG / JPG) -->
                    <div class="mb-4">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <h6 class="fw-bold text-dark border-start border-4 border-primary ps-2 mb-0">
                                1. Kop Surat Resmi Dokumen (Gambar PNG)
                            </h6>
                            <span class="badge bg-light text-primary border small px-2 py-1">Disarankan Format PNG Transparan</span>
                        </div>
                        <p class="text-muted small mb-3">
                            Gunakan gambar kop resmi pondok (sudah termasuk logo, kaligrafi, dan alamat). Kop gambar menjamin hasil cetak A4 100% presisi dan tidak bergeser antar-printer.
                        </p>

                        <!-- PREVIEW KOP SAAT INI -->
                        <?php if (!empty($pengaturan['kop_image']) && file_exists(FCPATH . 'uploads/nihai/' . $pengaturan['kop_image'])): ?>
                            <div class="p-3 border rounded-4 bg-light mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="small fw-bold text-success"><i class="bi bi-check2-circle me-1"></i> Kop Surat Gambar Aktif Saat Ini:</span>
                                    <div class="form-check m-0">
                                        <input class="form-check-input" type="checkbox" name="hapus_kop" value="1" id="checkHapusKop">
                                        <label class="form-check-label text-danger small fw-semibold" for="checkHapusKop">
                                            Hapus / Reset Kop Ini (Gunakan Teks Default)
                                        </label>
                                    </div>
                                </div>
                                <div class="bg-white p-3 rounded-3 text-center border shadow-sm overflow-hidden" style="max-height: 160px;">
                                    <img src="<?= base_url('uploads/nihai/' . $pengaturan['kop_image']) ?>" alt="Kop Surat Nihai" class="img-fluid" style="max-height: 130px; object-fit: contain;">
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="p-3 border border-dashed rounded-4 bg-light mb-3 text-center text-muted small">
                                <i class="bi bi-image fs-3 d-block text-secondary opacity-50 mb-1"></i>
                                <span>Belum ada gambar kop yang diunggah. Saat ini sistem menggunakan <strong>Kop Kaligrafi Teks Default</strong>.</span>
                            </div>
                        <?php endif; ?>

                        <div class="row g-3">
                            <div class="col-md-12">
                                <label class="form-label fw-semibold small">Unggah Gambar Kop Baru (PNG / JPG / WEBP)</label>
                                <input type="file" name="kop_image" class="form-control rounded-4 px-3" accept="image/png,image/jpeg,image/jpg,image/webp">
                                <div class="form-text small">
                                    Ukuran rekomendasi: Lebar <strong>1200 - 1600 piksel</strong>, Tinggi proporsional (~200-300 piksel), Maksimal file 3MB.
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr class="text-muted opacity-25 my-4">

                    <!-- SECTION 2: LOGO RESMI DOKUMEN (WATERMARK TENGAH) -->
                    <div class="mb-4">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <h6 class="fw-bold text-dark border-start border-4 border-info ps-2 mb-0">
                                2. Logo Resmi Dokumen (Watermark Tengah)
                            </h6>
                            <span class="badge bg-light text-info border small px-2 py-1">Disarankan Format PNG Transparan</span>
                        </div>
                        <p class="text-muted small mb-3">
                            Logo ini akan ditampilkan sebagai <strong>Watermark Transparan</strong> di tengah lembar dokumen SKL (versi Cetak & PDF) serta disisipkan ke dokumen Word (.docx). Jika tidak diunggah, sistem akan menggunakan logo default pesantren.
                        </p>

                        <!-- PREVIEW WATERMARK SAAT INI -->
                        <?php if (!empty($pengaturan['watermark_image']) && file_exists(FCPATH . 'uploads/nihai/' . $pengaturan['watermark_image'])): ?>
                            <div class="p-3 border rounded-4 bg-light mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="small fw-bold text-success"><i class="bi bi-check2-circle me-1"></i> Logo Watermark Aktif Saat Ini:</span>
                                    <div class="form-check m-0">
                                        <input class="form-check-input" type="checkbox" name="hapus_watermark" value="1" id="checkHapusWm">
                                        <label class="form-check-label text-danger small fw-semibold" for="checkHapusWm">
                                            Hapus / Gunakan Logo Default Sistem
                                        </label>
                                    </div>
                                </div>
                                <div class="bg-white p-3 rounded-3 text-center border shadow-sm" style="max-height: 140px;">
                                    <img src="<?= base_url('uploads/nihai/' . $pengaturan['watermark_image']) ?>" alt="Logo Watermark" class="img-fluid" style="max-height: 110px; object-fit: contain;">
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="p-3 border border-dashed rounded-4 bg-light mb-3 text-center text-muted small d-flex align-items-center justify-content-center gap-3">
                                <img src="<?= base_url('assets/img/icon-192x192.png') ?>" alt="Default Logo" style="height: 48px; opacity: 0.5;">
                                <div class="text-start">
                                    <strong>Menggunakan Logo Default Sistem.</strong><br>
                                    <span class="text-secondary small">Unggah gambar logo pondok khusus berlatar transparan (.png) jika ingin mengubah watermark.</span>
                                </div>
                            </div>
                        <?php endif; ?>

                        <div class="row g-3">
                            <div class="col-md-12">
                                <label class="form-label fw-semibold small">Unggah Logo Watermark Baru (PNG Transparan Disarankan)</label>
                                <input type="file" name="watermark_image" class="form-control rounded-4 px-3" accept="image/png,image/jpeg,image/jpg,image/webp">
                                <div class="form-text small">
                                    Format: PNG (transparan), JPG. Resolusi yang disarankan: 500x500 hingga 1000x1000 piksel, maksimal file 2MB.
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr class="text-muted opacity-25 my-4">

                    <!-- SECTION 3: IDENTITAS SATUAN PENDIDIKAN -->
                    <div class="mb-4">
                        <h6 class="fw-bold text-dark border-start border-4 border-primary ps-2 mb-3">3. Identitas Lembaga & Satuan Pendidikan</h6>
                        <div class="row g-3">
                            <div class="col-md-12">
                                <label class="form-label fw-semibold small">Nama Satuan Pendidikan Resmi <span class="text-danger">*</span></label>
                                <input type="text" name="satuan_pendidikan" class="form-control rounded-pill px-3" value="<?= esc($pengaturan['satuan_pendidikan'] ?: 'Pondok Pesantren Salaf Modern Nurul Iman Al Hasanah') ?>" required>
                                <div class="form-text small">Tercantum pada baris identitas Satuan Pendidikan di lembar SKL.</div>
                            </div>
                        </div>
                    </div>

                    <hr class="text-muted opacity-25 my-4">

                    <!-- SECTION 4: PEJABAT PENGESAHAN & TITIMANGSA -->
                    <div class="mb-4">
                        <h6 class="fw-bold text-dark border-start border-4 border-primary ps-2 mb-3">4. Pejabat Pengesahan & Titimangsa</h6>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label fw-semibold small">Sebutan Jabatan Pimpinan <span class="text-danger">*</span></label>
                                <input type="text" name="jabatan_pimpinan" class="form-control rounded-pill px-3" value="<?= esc($pengaturan['jabatan_pimpinan'] ?: 'Pengasuh Pondok Pesantren') ?>" required placeholder="Contoh: Pengasuh Pondok Pesantren">
                                <div class="form-text small">Tercantum di atas tanda tangan (misal: Mudir Ma'had / Pengasuh).</div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold small">Nama Lengkap Pejabat Penandatangan <span class="text-danger">*</span></label>
                                <input type="text" name="nama_pimpinan" class="form-control rounded-pill px-3" value="<?= esc($pengaturan['nama_pimpinan'] ?: 'Pimpinan Pondok Pesantren') ?>" required placeholder="Nama pimpinan beserta gelar">
                                <div class="form-text small">Nama yang tertera di bawah tanda tangan kanan bawah.</div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold small">NIP / NIY / Nomor Induk Pengasuh</label>
                                <input type="text" name="nip_pimpinan" class="form-control rounded-pill px-3" value="<?= esc($pengaturan['nip_pimpinan'] ?? '') ?>" placeholder="Kosongkan jika tidak ada NIP">
                                <div class="form-text small">Opsional. Ditampilkan di bawah nama pimpinan.</div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold small">Kota / Tempat Penerbitan Titimangsa <span class="text-danger">*</span></label>
                                <input type="text" name="tempat_titimangsa" class="form-control rounded-pill px-3" value="<?= esc($pengaturan['tempat_titimangsa'] ?: 'Bogor') ?>" required placeholder="Contoh: Bogor">
                                <div class="form-text small">Kota yang tercantum pada titimangsa surat (contoh: <em>Bogor, 23 Oktober 2026</em>).</div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold small">Tanggal Mulai Pelaksanaan Ujian</label>
                                <input type="date" name="tgl_mulai_ujian" class="form-control rounded-pill px-3" value="<?= esc($pengaturan['tgl_mulai_ujian'] ?? '') ?>">
                                <div class="form-text small">Tanggal dimulainya ujian Nihai untuk redaksi SKL.</div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold small">Tanggal Selesai Pelaksanaan Ujian</label>
                                <input type="date" name="tgl_selesai_ujian" class="form-control rounded-pill px-3" value="<?= esc($pengaturan['tgl_selesai_ujian'] ?? '') ?>">
                                <div class="form-text small">Tanggal berakhirnya ujian Nihai untuk redaksi SKL.</div>
                            </div>
                        </div>
                    </div>

                    <hr class="text-muted opacity-25 my-4">

                    <!-- SECTION 5: KUSTOMISASI TEKS SKL -->
                    <div class="mb-4">
                        <h6 class="fw-bold text-dark border-start border-4 border-primary ps-2 mb-3">5. Redaksi Teks Surat Keterangan Kelulusan (SKL)</h6>
                        <div class="row g-3">
                            <div class="col-md-12">
                                <label class="form-label fw-semibold small">Paragraf Pembuka SKL</label>
                                <textarea name="teks_pembuka_skl" rows="3" class="form-control rounded-4 p-3" placeholder="Yang bertanda tangan di bawah ini..."><?= esc($pengaturan['teks_pembuka_skl'] ?: "Yang bertanda tangan di bawah ini, Pengasuh / Pimpinan Pondok Pesantren Salaf Modern Nurul Iman Al Hasanah Leuwiliang, Bogor, Jawa Barat, dengan ini menerangkan bahwa santri yang tersebut di bawah ini:") ?></textarea>
                                <div class="form-text small">Paragraf pembuka sebelum rincian identitas santri.</div>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label fw-semibold small">Teks Pernyataan Kelulusan / Pelaksanaan Ujian (Kolom Tabel SKL)</label>
                                <textarea name="teks_pernyataan_skl" rows="3" class="form-control rounded-4 p-3" placeholder="Adalah benar telah mengikuti dan SELESAI menempuh..."><?= esc($pengaturan['teks_pernyataan_skl'] ?: "Adalah benar telah mengikuti dan SELESAI menempuh seluruh rangkaian Ujian Akhir Pondok (Imtihan Niha'i) baik lisan (syafahi) maupun tulis (tahriri) tahun ajaran {TAHUN_AJARAN} yang diselenggarakan {RENTANG_TANGGAL}.") ?></textarea>
                                <div class="form-text small">
                                    Tercantum dalam kolom keterangan tabel SKL. Gunakan kode <code>{TAHUN_AJARAN}</code> untuk otomatis tahun ajaran, dan <code>{RENTANG_TANGGAL}</code> untuk otomatis tanggal ujian.
                                </div>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label fw-semibold small">Paragraf Penutup SKL</label>
                                <textarea name="teks_penutup_skl" rows="2" class="form-control rounded-4 p-3" placeholder="Demikian Surat Keterangan Nilai Ujian Akhir ini dibuat..."><?= esc($pengaturan['teks_penutup_skl'] ?: "Demikian Surat Keterangan Nilai Ujian Akhir ini dibuat dengan sebenarnya untuk dapat dipergunakan sebagaimana mestinya.") ?></textarea>
                                <div class="form-text small">Paragraf penutup sebelum tanda tangan pejabat pengesahan.</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-footer bg-light py-3 px-4 border-top d-flex justify-content-between align-items-center">
                    <a href="<?= base_url('admin/nihai') ?>" class="btn btn-outline-secondary rounded-pill px-4">
                        <i class="bi bi-x me-1"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-primary rounded-pill px-5 fw-bold shadow-sm">
                        <i class="bi bi-save me-1"></i> Simpan Pengaturan Dokumen
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= view('layout/footer') ?>
