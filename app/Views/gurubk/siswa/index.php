<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<style>
/* â”€â”€ Hero Header (blue theme) â”€â”€ */
.page-hero {
    background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
    border-radius: 20px;
    padding: 30px;
    color: #fff;
    position: relative;
    overflow: hidden;
    margin-bottom: 25px;
    box-shadow: 0 15px 35px rgba(37,99,235,0.25);
    border: 1px solid rgba(255,255,255,0.1);
}
@media (max-width: 768px) {
    .page-hero { padding: 20px; margin-bottom: 20px; }
    .page-hero h4 { font-size: 1.4rem; }
    .page-hero p { font-size: 0.85rem; }
    .page-hero .hero-icon { width: 50px; height: 50px; font-size: 24px; }
    .glass-card .p-4 { padding: 1rem !important; }
}
.page-hero::before {
    content: '';
    position: absolute;
    top: -50%; right: -10%;
    width: 350px; height: 350px;
    background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, rgba(255,255,255,0) 70%);
    border-radius: 50%;
}
.page-hero::after {
    content: '';
    position: absolute;
    bottom: -40%; left: -5%;
    width: 250px; height: 250px;
    background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 70%);
    border-radius: 50%;
}
.page-hero .hero-icon {
    width: 64px; height: 64px;
    background: rgba(255,255,255,0.15);
    border-radius: 20px;
    display: flex; align-items: center; justify-content: center;
    font-size: 32px;
    flex-shrink: 0;
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255,255,255,0.2);
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
}
.page-hero h4 {
    font-size: 1.75rem;
    letter-spacing: -0.5px;
}

/* â”€â”€ Glass Card & Table â”€â”€ */
.glass-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    border-radius: 24px;
    border: 1px solid rgba(255,255,255,0.8);
    box-shadow: 0 15px 40px rgba(0,0,0,0.04);
    overflow: hidden;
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
    padding: 18px 24px;
    border-bottom: 2px solid #e2e8f0;
}
.table-modern td {
    padding: 16px 24px;
    vertical-align: middle;
    color: #334155;
    border-bottom: 1px solid #f1f5f9;
    font-size: 0.9rem;
    transition: background 0.2s;
}
.table-modern tbody tr {
    transition: all 0.3s ease;
}
.table-modern tbody tr:hover td {
    background: #f8fafc;
}

.avatar-initial {
    width: 42px; height: 42px;
    background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
    color: #2563eb;
    border-radius: 12px;
    display: inline-flex;
    align-items: center; justify-content: center;
    font-weight: 700;
    font-size: 1.1rem;
    margin-right: 15px;
    border: 1px solid #bfdbfe;
    box-shadow: 0 4px 10px rgba(37,99,235,0.1);
}

.btn-detail {
    background: #f1f5f9;
    color: #475569;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 8px 16px;
    font-size: 0.85rem;
    font-weight: 600;
    transition: all 0.25s ease;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.btn-detail:hover {
    background: #2563eb;
    color: #fff;
    border-color: #2563eb;
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(37,99,235,0.2);
}

/* Custom DataTables Mobile Fix */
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

<div class="content-wrapper pt-4 px-2 px-md-4">
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> <?= session()->getFlashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> <?= session()->getFlashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="page-hero">
        <div class="d-flex align-items-center gap-3">
            <div class="hero-icon">
                <i class="bi bi-people-fill"></i>
            </div>
            <div>
                <h4 class="mb-1 fw-bold">Daftar Siswa</h4>
                <p class="mb-0 opacity-75">Kelola dan pantau detail kedisiplinan serta presensi seluruh siswa.</p>
            </div>
        </div>
    </div>

    <div class="glass-card mb-4">
        <div class="p-4 border-bottom border-light d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3" style="border-bottom: 1px solid rgba(0,0,0,0.05) !important;">
            <h5 class="mb-0 fw-bold text-dark"><i class="bi bi-list-ul me-2 text-primary"></i> Data Siswa</h5>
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
        <div class="p-4 pt-3">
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
