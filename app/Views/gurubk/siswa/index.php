<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>


<style>
@media (max-width: 767.98px) {
    .content-wrapper {
        padding: 10px 8px !important;
    }
}

.table-modern {
    margin-bottom: 0;
    width: 100% !important;
}
.table-modern th {
    background: #f8fafc;
    color: #475569;
    font-weight: 700;
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    padding: 14px 18px;
    border-bottom: 2px solid #e2e8f0;
}
.table-modern td {
    padding: 12px 18px;
    vertical-align: middle;
    color: #334155;
    border-bottom: 1px solid #f1f5f9;
    font-size: 0.9rem;
}
.table-modern tbody tr:hover td {
    background: #f8fafc;
}

.avatar-initial {
    width: 38px; height: 38px;
    background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
    color: #2563eb;
    border-radius: 10px;
    display: inline-flex;
    align-items: center; justify-content: center;
    font-weight: 700;
    font-size: 15px;
    margin-right: 12px;
    box-shadow: 0 2px 6px rgba(37,99,235,0.1);
}

.btn-detail {
    background: #f8fafc;
    color: #334155;
    border: 1px solid #e2e8f0;
    padding: 6px 14px;
    border-radius: 999px;
    font-size: 0.82rem;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.2s ease;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.btn-detail:hover {
    background: #4f46e5;
    color: #fff;
    border-color: #4f46e5;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);
}

@media (max-width: 768px) {
    div.dataTables_wrapper div.dataTables_length, 
    div.dataTables_wrapper div.dataTables_filter {
        text-align: left !important;
        margin-top: 10px;
    }
    div.dataTables_wrapper div.dataTables_filter input {
        width: 100% !important;
        margin-left: 0 !important;
        display: block;
        margin-top: 5px;
    }
}
</style>

<div class="content-wrapper">
    <div class="page-header-card">
        <div>
            <h3 class="m-0"><i class="bi bi-people-fill me-2"></i> Data Siswa</h3>
            <p>Kelola dan pantau detail kedisiplinan serta presensi seluruh siswa.</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-white text-primary rounded-pill px-3 py-2 fw-semibold shadow-sm">
                <i class="bi bi-person-check me-1"></i> Total: <?= count($siswa) ?> Siswa
            </span>
        </div>
    </div>

    <div class="px-2 px-md-4">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success border-0 shadow-sm rounded-3"><i class="bi bi-check-circle-fill me-2"></i> <?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger border-0 shadow-sm rounded-3"><i class="bi bi-exclamation-triangle-fill me-2"></i> <?= session()->getFlashdata('error') ?></div>
        <?php endif; ?>

        <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
            <div class="card-header bg-white border-bottom-0 pt-4 pb-2 px-3 px-md-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                <h5 class="mb-0 fw-bold text-dark"><i class="bi bi-list-ul me-2 text-primary"></i> Daftar Siswa</h5>
                <div class="d-flex align-items-center gap-2 w-100" style="max-width: 300px;">
                    <label for="filterKelas" class="fw-semibold text-muted mb-0 small d-none d-md-block"><i class="bi bi-funnel-fill text-primary"></i> Filter:</label>
                    <select id="filterKelas" class="form-select border-0 shadow-sm rounded-pill w-100" style="background-color: #f1f5f9; cursor: pointer;">
                        <option value="">Semua Kelas</option>
                        <?php foreach($kelas as $k): ?>
                        <option value="<?= esc($k['nama_kelas']) ?>"><?= esc($k['nama_kelas']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="card-body px-3 px-md-4 pb-4 pt-1">
            <div class="table-responsive">
                <table class="table table-modern text-nowrap" id="dtSiswa" data-no-pagination="true">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 50px;">No</th>
                            <th>Nama Siswa</th>
                            <th>NIS</th>
                            <th>Kelas</th>
                            <th>L/P</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($siswa as $row): ?>
                        <tr>
                            <td class="text-center"><?= $no++ ?></td>
                            <td data-search="<?= esc($row['nama']) ?>">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-initial">
                                        <?= strtoupper(substr($row['nama'], 0, 1)) ?>
                                    </div>
                                    <div class="fw-bold"><?= esc($row['nama']) ?></div>
                                </div>
                            </td>
                            <td>
                                <div><?= esc($row['nis']) ?></div>
                            </td>
                            <td data-search="<?= esc($row['nama_kelas']) ?>">
                                <span class="badge bg-light text-dark border">
                                    <?= esc($row['nama_kelas']) ?: '<span class="text-muted">Belum ada</span>' ?>
                                </span>
                            </td>
                            <td><?= $row['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan' ?></td>
                            <td class="text-end">
                                <a href="<?= base_url('gurubk/siswa/detail/' . $row['id']) ?>" class="btn-detail">
                                    <i class="bi bi-search me-1"></i> Detail
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
<link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet">

<script>
$(document).ready(function() {
    var table = $('#dtSiswa').DataTable({
        language: {
            url: '//cdn.datatables.net/plug-ins/1.11.5/i18n/id.json'
        },
        pageLength: 25,
        drawCallback: function() {
            $('.dataTables_paginate > .pagination').addClass('pagination-sm');
        }
    });

    // Custom filtering function untuk kelas (Kolom ke-4, index 3)
    $('#filterKelas').on('change', function() {
        var selectedKelas = $(this).val();
        
        if (selectedKelas) {
            // Filter Exact match menggunakan regex
            table.column(3).search('^' + $.fn.dataTable.util.escapeRegex(selectedKelas) + '$', true, false).draw();
        } else {
            // Hapus filter
            table.column(3).search('').draw();
        }
    });
});
</script>

<?= view('layout/footer') ?>
