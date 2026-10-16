<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<style>
/* Modern styling for Pengawas Peserta */
.page-header-card {
    background: linear-gradient(135deg, #1e1b4b 0%, #312e81 50%, #4338ca 100%);
    border-radius: 16px;
    padding: 2rem;
    color: white;
    margin-bottom: 1.5rem;
    position: relative;
    overflow: hidden;
    box-shadow: 0 10px 25px -5px rgba(49, 46, 129, 0.35);
}
.page-header-card::after {
    content: '';
    position: absolute;
    top: -50px;
    right: -50px;
    width: 220px;
    height: 220px;
    background: radial-gradient(circle, rgba(255, 255, 255, 0.12) 0%, rgba(255, 255, 255, 0) 70%);
    border-radius: 50%;
    pointer-events: none;
}
.teacher-select-card {
    border: 1px solid rgba(0,0,0,0.08);
    border-radius: 12px;
    background: #fff;
    padding: 1rem;
    transition: all 0.2s ease;
    cursor: pointer;
    user-select: none;
}
.teacher-select-card:hover {
    border-color: #4338ca;
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(67, 56, 202, 0.12);
}
.teacher-select-card.selected {
    border-color: #4338ca;
    background: rgba(67, 56, 202, 0.03);
    box-shadow: 0 2px 8px rgba(67, 56, 202, 0.1);
}
@media (max-width: 767.98px) {
    .content-wrapper {
        padding: 10px 8px !important;
    }
    .page-header-card {
        padding: 1.25rem;
        margin-bottom: 1rem;
        border-radius: 14px;
    }
    .page-header-card h3 {
        font-size: 1.25rem !important;
    }
    .page-header-card p {
        font-size: 0.85rem !important;
    }
}
</style>

<div class="content-wrapper" id="app">
    <!-- PAGE HEADER -->
    <div class="page-header-card d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div style="z-index: 1;">
            <a href="<?= base_url('pengawas/kegiatan') ?>" class="btn btn-sm btn-light rounded-pill mb-2 px-3 fw-semibold shadow-sm text-primary">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Master Kegiatan
            </a>
            <div class="mt-1">
                <span class="badge bg-black bg-opacity-20 text-white rounded-pill px-3 py-2 mb-2">
                    <i class="bi bi-people-fill me-1"></i> Peserta Kegiatan Pengawasan
                </span>
                <h3 class="fw-bold mb-1">
                    <?= esc($kegiatan['nama_kegiatan']) ?>
                </h3>
                <p class="mb-0 opacity-90">
                    <i class="bi bi-calendar-event me-1"></i> Hari: <strong><?= esc($kegiatan['hari']) ?></strong> |
                    <i class="bi bi-clock ms-2 me-1"></i> Waktu: <strong><?= substr($kegiatan['jam_mulai'], 0, 5) ?> - <?= substr($kegiatan['jam_selesai'], 0, 5) ?> WIB</strong>
                </p>
            </div>
        </div>
    </div>

    <div class="px-2 px-md-4">
        <!-- FORM PILIH PESERTA -->
        <div class="card border-0 shadow-sm rounded-4 mb-5 bg-white">
            <div class="card-body p-3 p-md-4">
                <form action="<?= base_url('pengawas/kegiatan/savePeserta') ?>" method="POST">
                    <input type="hidden" name="id_kegiatan" value="<?= esc($kegiatan['id']) ?>">

                    <!-- TOOLBAR: FILTER & SELECT ALL -->
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 pb-3 border-bottom">
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-2 fw-semibold">
                                <i class="bi bi-info-circle me-1"></i> Total Guru: <?= count($gurus) ?>
                            </span>
                            <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2 fw-semibold" id="selectedCountBadge">
                                Terpilih: <?= count($peserta_ids) ?>
                            </span>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-medium" onclick="toggleSelectAll(true)">
                                <i class="bi bi-check-all me-1"></i> Pilih Semua
                            </button>
                            <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-medium" onclick="toggleSelectAll(false)">
                                <i class="bi bi-x-circle me-1"></i> Batal Semua
                            </button>
                        </div>
                    </div>

                    <!-- SEARCH FILTER GURU -->
                    <div class="mb-4">
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0 rounded-start-pill text-muted px-3">
                                <i class="bi bi-search"></i>
                            </span>
                            <input type="text" id="filterInput" class="form-control bg-light border-0 rounded-end-pill py-2" placeholder="Cari nama guru atau NIP..." onkeyup="filterTeachers()">
                        </div>
                    </div>

                    <!-- TEACHER LIST GRID -->
                    <div class="row g-3 mb-4" id="teacherGrid">
                        <?php foreach ($gurus as $guru): ?>
                        <?php $isChecked = in_array($guru['id'], $peserta_ids); ?>
                        <div class="col-12 col-md-6 col-lg-4 teacher-col" data-name="<?= strtolower(esc($guru['nama'])) ?>" data-nip="<?= strtolower(esc($guru['nip'] ?? '')) ?>">
                            <label class="teacher-select-card d-flex align-items-center mb-0 w-100 <?= $isChecked ? 'selected' : '' ?>" for="guru_<?= $guru['id'] ?>">
                                <input class="form-check-input me-3 teacher-checkbox" type="checkbox" name="gurus[]" value="<?= $guru['id'] ?>" 
                                       id="guru_<?= $guru['id'] ?>" style="transform: scale(1.25);"
                                       <?= $isChecked ? 'checked' : '' ?> onchange="onCheckboxChange(this)">
                                
                                <div class="avatar-circle rounded-circle bg-primary bg-opacity-10 text-primary fw-bold d-flex align-items-center justify-content-center me-3 flex-shrink-0" style="width: 42px; height: 42px;">
                                    <?= strtoupper(substr($guru['nama'], 0, 1)) ?>
                                </div>

                                <div class="flex-grow-1 overflow-hidden">
                                    <div class="fw-bold text-dark text-truncate"><?= esc($guru['nama']) ?></div>
                                    <small class="text-muted d-block text-truncate">
                                        NIP: <?= esc($guru['nip'] ?? '-') ?>
                                    </small>
                                </div>
                            </label>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="d-flex justify-content-between align-items-center border-top pt-4">
                        <a href="<?= base_url('pengawas/kegiatan') ?>" class="btn btn-light rounded-pill px-4 fw-medium">
                            Batal
                        </a>
                        <button type="submit" class="btn btn-primary rounded-pill px-5 py-2 fw-medium shadow-sm">
                            <i class="bi bi-save me-1"></i> Simpan Peserta
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function onCheckboxChange(cb) {
    const card = cb.closest('.teacher-select-card');
    if (cb.checked) {
        card.classList.add('selected');
    } else {
        card.classList.remove('selected');
    }
    updateSelectedCount();
}

function updateSelectedCount() {
    const total = document.querySelectorAll('.teacher-checkbox:checked').length;
    document.getElementById('selectedCountBadge').innerText = 'Terpilih: ' + total;
}

function toggleSelectAll(checked) {
    const visibleCards = document.querySelectorAll('.teacher-col:not([style*="display: none"]) .teacher-checkbox');
    visibleCards.forEach(cb => {
        cb.checked = checked;
        const card = cb.closest('.teacher-select-card');
        if (checked) {
            card.classList.add('selected');
        } else {
            card.classList.remove('selected');
        }
    });
    updateSelectedCount();
}

function filterTeachers() {
    const query = document.getElementById('filterInput').value.toLowerCase();
    const cols = document.querySelectorAll('.teacher-col');
    cols.forEach(col => {
        const name = col.getAttribute('data-name');
        const nip = col.getAttribute('data-nip');
        if (name.includes(query) || nip.includes(query)) {
            col.style.display = '';
        } else {
            col.style.display = 'none';
        }
    });
}
</script>

<?= view('layout/footer') ?>
