<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<div class="content-wrapper">
    <div class="container-fluid pt-4 px-4 pb-5">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
            <h4 class="fw-bold mb-0">Arsip Rapor</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard') ?>">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Arsip Rapor</li>
                </ol>
            </nav>
        </div>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= session()->getFlashdata('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= session()->getFlashdata('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h5 class="fw-bold mb-3">Daftar Kelas (Tahun Ajaran: <?= esc($tahun_aktif['nama_tahun']) ?> - Semester <?= esc($tahun_aktif['semester']) ?>)</h5>
                <p class="text-muted">Gunakan fitur ini di akhir semester setelah semua guru selesai mengisi nilai. Mempublikasikan rapor (Arsip) akan membekukan data nilai, nama kelas, dan catatan wali kelas untuk riwayat siswa.</p>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Nama Kelas</th>
                                <th>Tingkat</th>
                                <th>Wali Kelas</th>
                                <th>Status Arsip</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no=1; foreach($kelas_list as $k): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td class="fw-bold"><?= esc($k['nama_kelas']) ?></td>
                                <td>Kelas <?= esc($k['tingkat']) ?></td>
                                <td><?= esc($k['nama_wali'] ?? '-') ?></td>
                                <td>
                                    <?php if ($k['is_archived']): ?>
                                        <span class="badge bg-success"><i class="bi bi-check-circle"></i> Sudah di Arsipkan (<?= $k['jumlah_siswa_diarsipkan'] ?> Siswa)</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary"><i class="bi bi-clock"></i> Belum di Arsipkan</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <form action="<?= base_url('admin/arsip_rapor/proses_arsip/' . $k['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin memproses arsip kelas <?= esc($k['nama_kelas']) ?>?');">
                                        <?php if ($k['is_archived']): ?>
                                            <button type="submit" class="btn btn-sm btn-outline-warning">
                                                <i class="bi bi-arrow-repeat"></i> Arsip Ulang
                                            </button>
                                        <?php else: ?>
                                            <button type="submit" class="btn btn-sm btn-primary">
                                                <i class="bi bi-archive-fill"></i> Arsipkan
                                            </button>
                                        <?php endif; ?>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if(empty($kelas_list)): ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">Belum ada kelas yang terdaftar.</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>

<?= view('layout/footer') ?>

