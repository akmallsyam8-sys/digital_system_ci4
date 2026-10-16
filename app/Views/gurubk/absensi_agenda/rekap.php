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
    <div class="page-header-card">
        <div>
            <h3 class="m-0"><i class="bi bi-file-earmark-bar-graph me-2"></i> <?= $title ?></h3>
            <p>Tinjau daftar siswa yang tidak hadir ibadah/agenda harian dan berikan poin.</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-white text-primary rounded-pill px-3 py-2 fw-semibold shadow-sm">
                <i class="bi bi-calendar-range me-1"></i> <?= date('d M Y', strtotime($tanggal_mulai)) ?>
            </span>
        </div>
    </div>

    <div class="px-2 px-md-4">
    <?php if (session()->getFlashdata('success')) : ?>
        <div class="alert alert-success border-0 shadow-sm rounded-3 d-flex align-items-center">
            <i class="bi bi-check-circle-fill me-2 fs-5"></i>
            <span class="fw-medium"><?= session()->getFlashdata('success') ?></span>
        </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')) : ?>
        <div class="alert alert-danger border-0 shadow-sm rounded-3 d-flex align-items-center">
            <i class="bi bi-exclamation-octagon-fill me-2 fs-5"></i>
            <span class="fw-medium"><?= session()->getFlashdata('error') ?></span>
        </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
        <div class="card-body p-4">
            <form action="<?= $formAction ?>" method="get" class="row g-3 align-items-end">
                <div class="col-lg-2 col-md-4">
                    <label class="form-label fw-medium text-muted">Tanggal Mulai</label>
                    <input type="date" class="form-control rounded-3" name="tanggal_mulai" value="<?= $tanggal_mulai ?>" onchange="this.form.submit()">
                </div>
                <div class="col-lg-2 col-md-4">
                    <label class="form-label fw-medium text-muted">Tanggal Akhir</label>
                    <input type="date" class="form-control rounded-3" name="tanggal_akhir" value="<?= $tanggal_akhir ?>" onchange="this.form.submit()">
                </div>
                <div class="col-lg-2 col-md-4">
                    <?php
                        $isSholat = (strpos($title, 'Sholat') !== false);
                        $labelAgenda = $isSholat ? 'Pilih Waktu Solat' : 'Pilih Agenda';
                        $placeholderAgenda = $isSholat ? '-- Pilih Waktu Solat --' : '-- Pilih Agenda --';
                    ?>
                    <label class="form-label fw-medium text-muted"><?= $labelAgenda ?></label>
                    <select class="form-select rounded-3" name="id_agenda" onchange="this.form.submit()" required>
                        <option value=""><?= $placeholderAgenda ?></option>
                        <option value="all" <?= ($id_agenda === 'all') ? 'selected' : '' ?>>⭐ Semua <?= $isSholat ? 'Waktu Solat' : 'Agenda' ?> (Akumulasi)</option>
                        <?php foreach($agendas as $a): ?>
                            <option value="<?= $a['id'] ?>" <?= ($id_agenda == $a['id']) ? 'selected' : '' ?>><?= $a['nama_agenda'] ?> (<?= substr($a['jam_mulai'],0,5) ?> - <?= substr($a['jam_selesai'],0,5) ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-lg-2 col-md-4">
                    <label class="form-label fw-medium text-muted">Status</label>
                    <select class="form-select rounded-3" name="status" onchange="this.form.submit()">
                        <option value="">Semua Status</option>
                        <option value="hadir" <?= ($status == 'hadir') ? 'selected' : '' ?>>Hadir</option>
                        <option value="alpa" <?= ($status == 'alpa') ? 'selected' : '' ?>>Alpa</option>
                        <option value="sakit" <?= ($status == 'sakit') ? 'selected' : '' ?>>Sakit</option>
                        <option value="izin" <?= ($status == 'izin') ? 'selected' : '' ?>>Izin</option>
                        <option value="dispensasi" <?= ($status == 'dispensasi') ? 'selected' : '' ?>>Dispensasi</option>
                    </select>
                </div>
                <div class="col-lg-2 col-md-4">
                    <label class="form-label fw-medium text-muted">Gender</label>
                    <select class="form-select rounded-3" name="jk" onchange="this.form.submit()">
                        <option value="">Semua Gender</option>
                        <option value="L" <?= ($jk == 'L') ? 'selected' : '' ?>>Laki-laki (L)</option>
                        <option value="P" <?= ($jk == 'P') ? 'selected' : '' ?>>Perempuan (P)</option>
                    </select>
                </div>
                <div class="col-lg-2 col-md-4">
                    <button type="submit" class="btn btn-primary w-100 fw-medium rounded-3"><i class="bi bi-search me-1"></i> Tampilkan</button>
                </div>
            </form>
        </div>
    </div>

    <?php if ($id_agenda): ?>
    <div class="card border-0 shadow-sm rounded-4">
        <form action="<?= base_url('gurubk/absensi-agenda/proses-pelanggaran') ?>" method="post">
            <div class="card-body p-4">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-3">
                    <h5 class="fw-bold mb-0">Daftar Siswa (Tindak Lanjut)</h5>
                    <div class="search-input-group" style="max-width: 300px; width: 100%;">
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0 rounded-start-3" style="border: 1px solid #dee2e6;"><i class="bi bi-search text-muted"></i></span>
                            <input type="text" id="siswaSearchInput" class="form-control border-start-0 rounded-end-3" style="border: 1px solid #dee2e6;" placeholder="Cari nama atau kelas siswa..." onkeyup="filterSiswaTable()">
                        </div>
                    </div>
                </div>
                
                <div class="table-responsive mb-4">
                    <table class="table table-hover align-middle mb-0 text-nowrap">
                        <thead class="table-light">
                            <tr>
                                <th class="border-0 rounded-start-3" style="width: 40px;">
                                    <input class="form-check-input" type="checkbox" id="checkAll">
                                </th>
                                <th class="border-0">Nama Siswa</th>
                                <th class="border-0">Kelas</th>
                                <th class="border-0">Statistik Kehadiran</th>
                                <th class="border-0">Status Keseluruhan</th>
                                <th class="border-0 rounded-end-3">Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($dataSiswa as $siswa) : ?>
                            <tr>
                                <td>
                                    <?php if ($siswa['computed_status'] === 'alpa'): ?>
                                    <input class="form-check-input check-item" type="checkbox" name="id_siswa[]" value="<?= $siswa['id'] ?>" <?= $isSholat ? 'disabled' : '' ?>>
                                    <?php endif; ?>
                                </td>
                                <td class="fw-bold text-dark">
                                    <?= $siswa['nama'] ?><br>
                                    <small class="text-muted fw-normal">NIS: <?= $siswa['nis'] ?> • <?= $siswa['jenis_kelamin'] ?></small>
                                </td>
                                <td><span class="badge bg-light text-dark border"><?= $siswa['nama_kelas'] ?? '-' ?></span></td>
                                <td>
                                    <?php if(isset($siswa['total_agenda'])): ?>
                                        <span class="text-success fw-bold"><?= $siswa['total_hadir'] ?> Hadir</span> / 
                                        <span class="text-danger fw-bold"><?= $siswa['total_alpa'] ?> Alpa</span>
                                        <?php if (($siswa['total_sakit'] ?? 0) > 0): ?>
                                            / <span class="text-warning fw-bold"><?= $siswa['total_sakit'] ?> Sakit</span>
                                        <?php endif; ?>
                                        <?php if (($siswa['total_izin'] ?? 0) > 0): ?>
                                            / <span class="text-info fw-bold"><?= $siswa['total_izin'] ?> Izin</span>
                                        <?php endif; ?>
                                        <div class="text-muted" style="font-size:0.75rem;">(dari <?= $siswa['total_agenda'] ?> agenda)</div>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php 
                                    $s = $siswa['computed_status'];
                                    $badge = 'bg-secondary';
                                    if($s == 'hadir') $badge = 'bg-success';
                                    if($s == 'alpa') $badge = 'bg-danger';
                                    if($s == 'sakit' || $s == 'izin') $badge = 'bg-warning text-dark';
                                    if($s == 'dispensasi') $badge = 'bg-info text-dark';
                                    ?>
                                    <span class="badge <?= $badge ?> px-2 py-1 text-uppercase"><?= $s ?></span>
                                </td>
                                <td>
                                    <?php if ($tanggal_mulai === $tanggal_akhir): ?>
                                        <?= date('d M Y', strtotime($tanggal_mulai)) ?>
                                    <?php else: ?>
                                        <div style="font-size: 0.85rem;" class="text-muted">
                                            <span class="fw-medium text-dark"><?= date('d M', strtotime($tanggal_mulai)) ?></span> s/d <span class="fw-medium text-dark"><?= date('d M Y', strtotime($tanggal_akhir)) ?></span>
                                        </div>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($dataSiswa)) : ?>
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    <i class="bi bi-emoji-smile fs-3 mb-2 d-block text-success"></i>
                                    Tidak ada data siswa yang cocok dengan filter.
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <?php if (!empty($dataSiswa)): ?>
                    <?php if (!$isSholat): ?>
                    <div class="bg-light p-4 rounded-4 border">
                        <h6 class="fw-bold mb-3"><i class="bi bi-exclamation-triangle text-warning me-2"></i> Eksekusi Poin Pelanggaran</h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-medium text-muted small">Kategori Pelanggaran (Poin)</label>
                                <select class="form-select rounded-3" name="id_kategori" required>
                                    <option value="">-- Pilih Kategori --</option>
                                    <?php foreach($kategori as $k): ?>
                                        <option value="<?= $k['id'] ?>"><?= $k['nama_pelanggaran'] ?> (+<?= $k['poin'] ?> Poin)</option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-medium text-muted small">Keterangan Tambahan</label>
                                <input type="text" class="form-control rounded-3" name="keterangan" placeholder="Misal: Alpa sholat berjamaah tanpa alasan">
                            </div>
                            <div class="col-12 mt-4 text-end">
                                <button type="submit" class="btn btn-danger fw-bold rounded-3 px-4" onclick="return confirm('Proses poin pelanggaran untuk siswa yang dicentang?')">
                                    <i class="bi bi-hammer me-1"></i> Berikan Poin Pelanggaran
                                </button>
                            </div>
                        </div>
                    </div>
                    <?php else: ?>
                    <div class="bg-light p-4 rounded-4 border text-center text-muted">
                        <i class="bi bi-robot fs-4 mb-2 d-block text-primary"></i>
                        Poin pelanggaran untuk alpa sholat wajib kini diproses secara otomatis oleh sistem apabila waktu sholat telah berakhir.<br>
                        <small>Anda tidak perlu lagi memberikan poin secara manual di sini.</small>
                    </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </form>
    </div>
    <?php endif; ?>
    </div>
</div>

<script>
document.getElementById('checkAll')?.addEventListener('change', function() {
    let checkboxes = document.querySelectorAll('.check-item');
    checkboxes.forEach(checkbox => {
        checkbox.checked = this.checked;
    });
});

function filterSiswaTable() {
    const q = document.getElementById('siswaSearchInput').value.toLowerCase().trim();
    const rows = document.querySelectorAll('table tbody tr');
    
    rows.forEach(row => {
        if (row.querySelector('td[colspan]')) return; // Skip empty state row
        
        const nama = row.querySelector('.fw-bold.text-dark')?.textContent.toLowerCase() || '';
        const kelas = row.querySelector('span.badge')?.textContent.toLowerCase() || '';
        
        if (!q || nama.includes(q) || kelas.includes(q)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}
</script>

<?= view('layout/footer') ?>


