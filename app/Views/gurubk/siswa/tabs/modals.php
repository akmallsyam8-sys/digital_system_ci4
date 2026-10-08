        <!-- MODAL EDIT ABSENSI -->
        <div class="modal fade" id="editAbsenModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 rounded-4 shadow">
                    <div class="modal-header border-bottom-0 pb-0">
                        <h5 class="modal-title fw-bold">Edit Absensi <span id="editAbsenTanggal" class="text-primary"></span></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="<?= base_url('gurubk/siswa/update_presensi') ?>" method="POST">
                        <div class="modal-body pb-0">
                            <input type="hidden" name="id_presensi" id="edit_id_presensi">
                            <input type="hidden" name="id_siswa" value="<?= $siswa['id'] ?>">
                            <input type="hidden" name="tanggal" id="edit_tanggal">
                            
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Status Kehadiran</label>
                                <select class="form-select rounded-3" name="status" id="edit_status" required>
                                    <option value="hadir">HADIR</option>
                                    <option value="terlambat">TERLAMBAT</option>
                                    <option value="izin">IZIN</option>
                                    <option value="sakit">SAKIT</option>
                                    <option value="alpa">ALPA</option>
                                    <option value="bolos">BOLOS</option>
                                </select>
                            </div>
                            
                            <div class="row">
                                <div class="col-6 mb-3">
                                    <label class="form-label small fw-bold">Jam Masuk</label>
                                    <input type="time" step="1" class="form-control rounded-3" name="jam_masuk" id="edit_jam_masuk">
                                </div>
                                <div class="col-6 mb-3">
                                    <label class="form-label small fw-bold">Jam Keluar</label>
                                    <input type="time" step="1" class="form-control rounded-3" name="jam_keluar" id="edit_jam_keluar">
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer border-top-0 pt-0 pb-3">
                            <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary rounded-pill px-4">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- MODAL EDIT ABSENSI PELAJARAN -->
        <div class="modal fade" id="modalEditAbsenPelajaran" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 rounded-4 shadow">
                    <div class="modal-header bg-light border-0">
                        <h5 class="modal-title fw-bold">Edit Absensi Pelajaran <span id="editPelajaranTanggal" class="text-primary"></span></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form action="<?= base_url('gurubk/siswa/update_absensi_pelajaran') ?>" method="post">
                        <div class="modal-body p-4">
                            <input type="hidden" name="id_absensi" id="edit_pelajaran_id">
                            <input type="hidden" name="id_siswa" value="<?= $siswa['id'] ?>">
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Status Kehadiran</label>
                                <select class="form-select" name="status" id="edit_pelajaran_status" required>
                                    <option value="Hadir">Hadir</option>
                                    <option value="Izin">Izin</option>
                                    <option value="Sakit">Sakit</option>
                                    <option value="Alpa">Alpa</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Catatan</label>
                                <textarea class="form-control" name="catatan" id="edit_pelajaran_catatan" rows="2"></textarea>
                            </div>
                        </div>
                        <div class="modal-footer border-0 bg-light">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary px-4 rounded-pill">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    <!-- Modals for Editing -->
    
    <!-- Edit Pelanggaran Modal -->
    <div class="modal fade" id="editPelanggaranModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title"><i class="bi bi-exclamation-triangle me-2"></i> Edit Pelanggaran <span id="editPelanggaranTanggal"></span></h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="<?= base_url('gurubk/siswa/update_pelanggaran') ?>" method="post">
                    <div class="modal-body pb-0">
                        <input type="hidden" name="id_pelanggaran" id="edit_id_pelanggaran">
                        <input type="hidden" name="id_siswa" value="<?= $siswa['id'] ?>">
                        <input type="hidden" name="tanggal" id="edit_tanggal_pelanggaran">
                        
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Kategori Pelanggaran</label>
                            <select name="id_kategori" id="edit_id_kategori" class="form-select" required>
                                <?php foreach($kategori_pelanggaran as $k): ?>
                                    <option value="<?= $k['id'] ?>"><?= esc($k['nama_pelanggaran']) ?> (Min <?= $k['poin'] ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Keterangan Tambahan</label>
                            <textarea name="keterangan" id="edit_keterangan_pelanggaran" class="form-control" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Penghargaan Modal -->
    <div class="modal fade" id="editPenghargaanModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title"><i class="bi bi-trophy me-2"></i> Edit Penghargaan <span id="editPenghargaanTanggal"></span></h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="<?= base_url('gurubk/siswa/update_penghargaan') ?>" method="post">
                    <div class="modal-body pb-0">
                        <input type="hidden" name="id_penghargaan" id="edit_id_penghargaan">
                        <input type="hidden" name="id_siswa" value="<?= $siswa['id'] ?>">
                        <input type="hidden" name="tanggal" id="edit_tanggal_penghargaan">
                        
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Kategori Penghargaan</label>
                            <select name="id_kategori_penghargaan" id="edit_id_kategori_penghargaan" class="form-select" required>
                                <?php foreach($kategori_penghargaan as $k): ?>
                                    <option value="<?= $k['id'] ?>"><?= esc($k['nama_penghargaan']) ?> (Plus <?= $k['poin'] ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Keterangan Tambahan</label>
                            <textarea name="keterangan" id="edit_keterangan_penghargaan" class="form-control" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Absen Agenda Modal -->
    <div class="modal fade" id="editAbsenAgendaModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="bi bi-calendar-check me-2"></i> Edit Status Absensi <span id="editAbsenAgendaTitleTanggal"></span></h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="<?= base_url('gurubk/siswa/update_absensi_agenda') ?>" method="post">
                    <div class="modal-body pb-0">
                        <input type="hidden" name="id_absensi" id="edit_id_absensi_agenda">
                        <input type="hidden" name="id_siswa" value="<?= $siswa['id'] ?>">
                        <input type="hidden" name="id_agenda" id="edit_id_agenda">
                        <input type="hidden" name="tanggal" id="edit_tanggal_agenda">
                        
                        <div class="mb-4">
                            <label class="form-label small fw-bold">Status Kehadiran</label>
                            <select name="status" id="edit_status_agenda" class="form-select form-select-lg" required>
                                <option value="hadir">Hadir (Sesuai Waktu)</option>
                                <option value="izin">Izin</option>
                                <option value="sakit">Sakit</option>
                                <option value="alpa">Alpa / Tanpa Keterangan</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
<link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
function editAbsen(id, status, jamMasuk, jamKeluar, rawTanggal, formatTanggal) {
    document.getElementById('edit_id_presensi').value = id;
    document.getElementById('edit_status').value = status.toLowerCase();
    document.getElementById('edit_jam_masuk').value = jamMasuk !== 'null' && jamMasuk !== '-' ? jamMasuk : '';
    document.getElementById('edit_jam_keluar').value = jamKeluar !== 'null' && jamKeluar !== '-' ? jamKeluar : '';
    document.getElementById('editAbsenTanggal').innerText = '(' + formatTanggal + ')';
    document.getElementById('edit_tanggal').value = rawTanggal;
}

function editPelanggaran(id, idKategori, keterangan, rawTanggal, formatTanggal) {
    document.getElementById('edit_id_pelanggaran').value = id;
    document.getElementById('edit_id_kategori').value = idKategori;
    document.getElementById('edit_keterangan_pelanggaran').value = keterangan;
    document.getElementById('edit_tanggal_pelanggaran').value = rawTanggal;
    document.getElementById('editPelanggaranTanggal').innerText = '(' + formatTanggal + ')';
}

function editPenghargaan(id, idKategori, keterangan, rawTanggal, formatTanggal) {
    document.getElementById('edit_id_penghargaan').value = id;
    document.getElementById('edit_id_kategori_penghargaan').value = idKategori;
    document.getElementById('edit_keterangan_penghargaan').value = keterangan;
    document.getElementById('edit_tanggal_penghargaan').value = rawTanggal;
    document.getElementById('editPenghargaanTanggal').innerText = '(' + formatTanggal + ')';
}

function editAbsenAgenda(id, idAgenda, status, rawTanggal, formatTanggal) {
    document.getElementById('edit_id_absensi_agenda').value = id;
    document.getElementById('edit_id_agenda').value = idAgenda;
    document.getElementById('edit_status_agenda').value = status.toLowerCase();
    document.getElementById('edit_tanggal_agenda').value = rawTanggal;
    document.getElementById('editAbsenAgendaTitleTanggal').innerText = '(' + formatTanggal + ')';
}

function editAbsenPelajaran(id, tanggal, status, catatan) {
    document.getElementById('edit_pelajaran_id').value = id;
    document.getElementById('edit_pelajaran_status').value = status;
    document.getElementById('edit_pelajaran_catatan').value = catatan;
    document.getElementById('editPelajaranTanggal').innerText = '(' + tanggal + ')';
    var myModal = new bootstrap.Modal(document.getElementById('modalEditAbsenPelajaran'));
    myModal.show();
}

$(document).ready(function() {
    $('#dtAbsensi').DataTable({
        language: { url: '//cdn.datatables.net/plug-ins/1.11.5/i18n/id.json' },
        pageLength: 15,
        ordering: false
    });
    $('#dtIbadah').DataTable({
        language: { url: '//cdn.datatables.net/plug-ins/1.11.5/i18n/id.json' },
        pageLength: 15,
        ordering: false
    });
    $('#dtAgenda').DataTable({
        language: { url: '//cdn.datatables.net/plug-ins/1.11.5/i18n/id.json' },
        pageLength: 15,
        ordering: false
    });
    $('#dtPelajaran').DataTable({
        language: { url: '//cdn.datatables.net/plug-ins/1.11.5/i18n/id.json' },
        pageLength: 15,
        ordering: false
    });

    // Chart.js Trend Kedisiplinan
    <?php if(!empty($riwayat_poin)): ?>
    const labels = <?= json_encode(array_column($riwayat_poin, 'tahun_ajaran')) ?>;
    const dataPelanggaran = <?= json_encode(array_column($riwayat_poin, 'total_pelanggaran')) ?>;
    const dataPenghargaan = <?= json_encode(array_column($riwayat_poin, 'total_penghargaan')) ?>;
    const dataPoinAkhir = <?= json_encode(array_column($riwayat_poin, 'poin_akhir')) ?>;

    const ctx = document.getElementById('trendChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Poin Akhir Karakter',
                    data: dataPoinAkhir,
                    borderColor: '#0ea5e9',
                    backgroundColor: 'rgba(14, 165, 233, 0.1)',
                    borderWidth: 3,
                    pointBackgroundColor: '#0ea5e9',
                    pointRadius: 5,
                    fill: true,
                    tension: 0.3,
                    yAxisID: 'y'
                },
                {
                    label: 'Poin Pelanggaran',
                    data: dataPelanggaran,
                    type: 'bar',
                    backgroundColor: 'rgba(239, 68, 68, 0.8)',
                    borderRadius: 4,
                    yAxisID: 'y1'
                },
                {
                    label: 'Poin Penghargaan',
                    data: dataPenghargaan,
                    type: 'bar',
                    backgroundColor: 'rgba(34, 197, 94, 0.8)',
                    borderRadius: 4,
                    yAxisID: 'y1'
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                mode: 'index',
                intersect: false,
            },
            plugins: {
                legend: {
                    position: 'top',
                },
                tooltip: {
                    backgroundColor: 'rgba(255,255,255,0.9)',
                    titleColor: '#000',
                    bodyColor: '#000',
                    borderColor: '#ddd',
                    borderWidth: 1
                }
            },
            scales: {
                y: {
                    type: 'linear',
                    display: true,
                    position: 'left',
                    title: { display: true, text: 'Poin Akhir' },
                    min: 0
                },
                y1: {
                    type: 'linear',
                    display: true,
                    position: 'right',
                    title: { display: true, text: 'Akumulasi Poin' },
                    grid: { drawOnChartArea: false },
                    min: 0
                }
            }
        }
    });
    <?php endif; ?>
});
</script>
