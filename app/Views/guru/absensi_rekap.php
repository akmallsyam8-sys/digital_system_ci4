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
            <h3 class="m-0"><i class="bi bi-journal-check me-2"></i> Rekap Absensi</h3>
            <p>Lihat rekapitulasi kehadiran siswa per kelas dan mata pelajaran.</p>
        </div>
        <div>
            <a href="<?= base_url('guru/absensi') ?>" class="btn btn-light shadow-sm rounded-pill px-3 py-1 py-md-2 btn-sm text-primary fw-semibold">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Absensi
            </a>
        </div>
    </div>

    <div class="px-2 px-md-4">
        <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
            <div class="card-body p-3 p-md-4">
                <form action="" method="get" class="row g-2 g-md-3 align-items-end">
                    <div class="col-12 col-md-5">
                        <label class="form-label text-muted small fw-bold">Pilih Kelas</label>
                        <select name="id_kelas" id="filter_kelas" class="form-select rounded-3 py-2" required>
                            <option value="">-- Pilih Kelas --</option>
                            <?php 
                            $kelas_unik = [];
                            foreach($filterKelasMapel as $f) {
                                $kelas_unik[$f['id_kelas']] = $f['nama_kelas'];
                            }
                            foreach($kelas_unik as $id_k => $nama_k): ?>
                                <option value="<?= $id_k ?>" <?= ($id_k == $id_kelas) ? 'selected' : '' ?>><?= esc($nama_k) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-12 col-md-5">
                        <label class="form-label text-muted small fw-bold">Pilih Mata Pelajaran</label>
                        <select name="id_mapel" id="filter_mapel" class="form-select rounded-3 py-2" required>
                            <option value="">-- Pilih Mata Pelajaran --</option>
                            <?php 
                            foreach($filterKelasMapel as $f): 
                            ?>
                                <option value="<?= $f['id_mapel'] ?>" data-kelas="<?= $f['id_kelas'] ?>" <?= ($f['id_mapel'] == $id_mapel && $f['id_kelas'] == $id_kelas) ? 'selected' : '' ?>><?= esc($f['nama_mapel']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-12 col-md-2">
                        <button type="submit" class="btn btn-primary rounded-pill w-100 py-2 shadow-sm fw-semibold"><i class="bi bi-search me-1"></i> Tampilkan</button>
                    </div>
                </form>
            </div>
        </div>

        <?php if(!empty($id_kelas) && !empty($id_mapel)): ?>
        <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
            <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
                <h5 class="fw-bold text-dark"><i class="bi bi-table text-primary me-2"></i> Data Rekapitulasi</h5>
            </div>
            <div class="card-body px-4 pb-4 mt-2">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 text-nowrap">
                        <thead class="table-light">
                            <tr>
                                <th width="50" class="border-0 rounded-start-2 text-center">No</th>
                                <th class="border-0">Nama Siswa</th>
                                <th class="border-0 text-center">Hadir</th>
                                <th class="border-0 text-center">Izin</th>
                                <th class="border-0 text-center">Sakit</th>
                                <th class="border-0 text-center">Alpa</th>
                                <th class="border-0 text-center">Bolos</th>
                                <th class="border-0 rounded-end-2 text-center" width="150">Kehadiran</th>
                            </tr>
                        </thead>
                        <tbody class="border-top-0">
                            <?php $no=1; foreach($rekap as $r): ?>
                            <tr>
                                <td class="text-center text-muted"><?= $no++ ?></td>
                                <td class="fw-bold text-dark">
                                    <?= esc($r['nama']) ?> <br>
                                    <small class="text-muted"><?= esc($r['nis']) ?></small>
                                </td>
                                <td class="text-center"><span class="badge bg-primary rounded-pill px-3"><?= $r['hadir'] ?></span></td>
                                <td class="text-center"><span class="badge bg-warning text-dark rounded-pill px-3"><?= $r['izin'] ?></span></td>
                                <td class="text-center"><span class="badge bg-info text-dark rounded-pill px-3"><?= $r['sakit'] ?></span></td>
                                <td class="text-center"><span class="badge bg-danger rounded-pill px-3"><?= $r['alpa'] ?></span></td>
                                <td class="text-center"><span class="badge bg-dark rounded-pill px-3"><?= $r['bolos'] ?></span></td>
                                <td class="text-center">
                                    <div class="progress" style="height: 20px; border-radius: 10px;">
                                        <div class="progress-bar <?= $r['persentase'] < 75 ? 'bg-danger' : 'bg-success' ?>" role="progressbar" style="width: <?= $r['persentase'] ?>%;" aria-valuenow="<?= $r['persentase'] ?>" aria-valuemin="0" aria-valuemax="100">
                                            <?= $r['persentase'] ?>%
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if(empty($rekap)): ?>
                            <tr><td colspan="8" class="text-center py-4 text-muted">Tidak ada data rekap untuk kelas dan mata pelajaran ini.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const filterKelas = document.getElementById('filter_kelas');
    const filterMapel = document.getElementById('filter_mapel');
    const allMapelOptions = Array.from(filterMapel.options).slice(1);

    function updateMapelOptions() {
        const selectedKelas = filterKelas.value;
        let mapelFound = false;

        allMapelOptions.forEach(opt => {
            if (!selectedKelas || opt.getAttribute('data-kelas') === selectedKelas) {
                opt.style.display = '';
            } else {
                opt.style.display = 'none';
            }
        });

        if (filterMapel.selectedIndex > 0 && filterMapel.options[filterMapel.selectedIndex].style.display === 'none') {
            filterMapel.selectedIndex = 0;
        }
    }

    filterKelas.addEventListener('change', updateMapelOptions);
    updateMapelOptions();
});
</script>

<?= view('layout/footer') ?>


