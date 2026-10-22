<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>
<style>
@media (max-width: 767.98px) {
    .content-wrapper {
        padding: 10px 8px !important;
    }
}
.guru-item {
    cursor: pointer;
    transition: all 0.15s ease-in-out;
}
.guru-item:hover {
    background-color: #f1f5f9;
}
.guru-item.active {
    background-color: #eff6ff !important;
    color: var(--bs-primary) !important;
    font-weight: 600;
}
#guru_options_list::-webkit-scrollbar,
#j_mapel_container::-webkit-scrollbar,
#j_kelas_container::-webkit-scrollbar {
    width: 6px;
}
#guru_options_list::-webkit-scrollbar-thumb,
#j_mapel_container::-webkit-scrollbar-thumb,
#j_kelas_container::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 4px;
}
</style>

<div class="content-wrapper">
    <div class="page-header-card">
        <div>
            <h3 class="m-0"><i class="bi bi-calendar-range me-2"></i> Jadwal Mengajar</h3>
            <p>Atur jadwal pertemuan kelas dan mata pelajaran.</p>
            <?php if(isset($tahun_aktif) && $tahun_aktif): ?>
                <span class="badge bg-white text-success rounded-pill px-3 py-1 mt-2 shadow-sm fw-semibold"><i class="bi bi-check-circle me-1"></i> Tahun Aktif: <?= esc($tahun_aktif['nama_tahun']) ?> (<?= esc($tahun_aktif['semester']) ?>)</span>
            <?php else: ?>
                <span class="badge bg-danger rounded-pill px-3 py-1 mt-2 shadow-sm"><i class="bi bi-exclamation-triangle me-1"></i> Belum ada Tahun Ajaran Aktif!</span>
            <?php endif; ?>
        </div>
        <div>
            <button class="btn btn-light shadow-sm rounded-pill px-3 py-1 py-md-2 btn-sm text-primary fw-semibold" data-bs-toggle="modal" data-bs-target="#modalJadwal">
                <i class="bi bi-plus-circle me-1"></i> Tambah Jadwal
            </button>
        </div>
    </div>

    <div class="px-2 px-md-4">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success border-0 shadow-sm rounded-3"><i class="bi bi-check-circle-fill me-2"></i> <?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>
        
        <!-- Tab Navigasi Program -->
        <?php if(!empty($program)): ?>
        <ul class="nav nav-pills mb-3 gap-2">
            <?php foreach($program as $p): 
                $active = ($program_aktif == $p['id']) ? 'active shadow-sm' : 'bg-white text-dark shadow-sm';
            ?>
            <li class="nav-item">
                <a class="nav-link rounded-pill px-4 <?= $active ?>" href="<?= base_url('admin/jadwal?program='.$p['id'].'&hari='.$hari_aktif) ?>">
                    <i class="bi bi-tag-fill me-1"></i> <?= esc($p['nama_program']) ?>
                </a>
            </li>
            <?php endforeach; ?>
        </ul>
        <?php endif; ?>

        <!-- Tab Navigasi Hari -->
        <ul class="nav nav-pills mb-4 gap-2 border-top pt-3">
            <?php 
            $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
            foreach($days as $d): 
                $active = ($hari_aktif == $d) ? 'active shadow-sm' : 'bg-white text-dark shadow-sm';
            ?>
            <li class="nav-item">
                <a class="nav-link rounded-pill px-4 <?= $active ?>" href="<?= base_url('admin/jadwal?program='.$program_aktif.'&hari='.$d) ?>"><?= $d ?></a>
            </li>
            <?php endforeach; ?>
        </ul>
        
        <div class="card border-0 shadow-sm rounded-4 mb-5 glass-panel">
            <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
                <h5 class="fw-bold text-dark"><i class="bi bi-list-ul text-primary me-2"></i> Daftar Jadwal</h5>
            </div>
            <div class="card-body px-4 pb-4 mt-2">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 text-nowrap">
                        <thead class="table-light">
                            <tr>
                                <th width="100" class="border-0 rounded-start-2">Waktu</th>
                                <th class="border-0">Kelas</th>
                                <th class="border-0">Mata Pelajaran</th>
                                <th class="border-0">Guru Pengampu</th>
                                <th width="100" class="border-0 rounded-end-2 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="border-top-0">
                            <?php foreach($jadwal as $j): ?>
                            <tr>
                                <td>
                                    <div class="fw-bold text-primary"><i class="bi bi-clock me-1"></i><?= substr($j['jam_mulai'],0,5) ?> - <?= substr($j['jam_selesai'],0,5) ?></div>
                                    <?php if(!empty($j['sesi_waktu'])): ?>
                                        <div class="badge bg-light text-dark border mt-1"><?= esc($j['sesi_waktu']) ?></div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge bg-secondary"><?= esc($j['nama_kelas']) ?></span>
                                    <span class="badge bg-info ms-1"><?= esc($j['nama_program'] ?? '-') ?></span>
                                </td>
                                <td class="fw-bold text-dark"><?= esc($j['nama_mapel']) ?></td>
                                <td class="text-muted"><i class="bi bi-person-video3 me-1"></i><?= esc($j['nama_guru']) ?></td>
                                <td class="text-center">
                                    <button class="btn btn-light btn-sm rounded-circle me-1 shadow-sm text-primary" onclick="editJadwal(<?= htmlspecialchars(json_encode($j), ENT_QUOTES, 'UTF-8') ?>)" title="Edit">
                                        <i class="bi bi-pencil-fill"></i>
                                    </button>
                                    <form action="<?= base_url('admin/jadwal/delete') ?>" method="post" class="d-inline">
                                        <input type="hidden" name="id" value="<?= $j['id'] ?>">
                                        <button class="btn btn-light btn-sm rounded-circle shadow-sm text-danger" onclick="return confirm('Hapus jadwal ini?')" title="Hapus">
                                            <i class="bi bi-trash-fill"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if(empty($jadwal)): ?>
                            <tr><td colspan="5" class="text-center text-muted py-4">Belum ada jadwal yang diatur.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalJadwal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg rounded-4">
      <form action="<?= base_url('admin/jadwal/save') ?>" method="post" id="formJadwal">
          <div class="modal-header border-bottom-0 pb-0">
            <h5 class="modal-title fw-bold"><i class="bi bi-calendar-plus text-primary me-2"></i> Form Jadwal</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
              <input type="hidden" name="id" id="j_id">
              <div class="mb-3 position-relative">
                  <label class="form-label text-muted small fw-bold">Guru Pengampu <span class="text-danger">*</span></label>
                  <input type="hidden" name="id_guru" id="j_guru">
                  
                  <div class="dropdown">
                      <button class="form-select rounded-3 py-2 text-start d-flex justify-content-between align-items-center shadow-none" 
                              type="button" 
                              id="guruDropdownBtn" 
                              data-bs-toggle="dropdown" 
                              data-bs-auto-close="outside"
                              aria-expanded="false"
                              style="background-image: none; cursor: pointer;">
                          <span id="selected_guru_label" class="text-muted text-truncate me-2"><i class="bi bi-person me-1"></i> -- Pilih Guru --</span>
                          <i class="bi bi-chevron-down text-muted small flex-shrink-0"></i>
                      </button>

                      <div class="dropdown-menu shadow-lg border-0 rounded-3 p-0 w-100 mt-1" 
                           id="guruDropdownMenu"
                           style="max-width: 100%; z-index: 1060;">
                          
                          <!-- Sticky Search Input -->
                          <div class="p-2 border-bottom sticky-top bg-white rounded-top-3" onclick="event.stopPropagation()">
                              <div class="input-group input-group-sm">
                                  <span class="input-group-text bg-light border-0"><i class="bi bi-search text-muted"></i></span>
                                  <input type="text" 
                                         class="form-control bg-light border-0 shadow-none" 
                                         id="cari_guru_input" 
                                         placeholder="Ketik untuk cari guru..." 
                                         autocomplete="off">
                                  <button class="btn btn-light border-0" type="button" id="btn_clear_cari_guru" style="display:none;" title="Bersihkan">
                                      <i class="bi bi-x-circle text-muted"></i>
                                  </button>
                              </div>
                          </div>
                          
                          <!-- List Guru -->
                          <div id="guru_options_list" class="py-1" style="max-height: 220px; overflow-y: auto;">
                              <?php foreach($guru as $g): ?>
                                  <button type="button" 
                                          class="dropdown-item rounded-2 py-2 px-3 d-flex align-items-center guru-item" 
                                          data-id="<?= $g['id'] ?>" 
                                          data-nama="<?= esc($g['nama']) ?>">
                                      <i class="bi bi-person-circle me-2 text-primary opacity-75"></i>
                                      <span class="guru-name flex-grow-1 text-truncate"><?= esc($g['nama']) ?></span>
                                      <i class="bi bi-check2 text-primary fw-bold check-icon d-none"></i>
                                  </button>
                              <?php endforeach; ?>
                              <div id="guru_empty_msg" class="text-center text-muted py-3 small d-none">
                                  <i class="bi bi-emoji-frown me-1"></i> Guru tidak ditemukan
                              </div>
                          </div>
                      </div>
                  </div>
                  <div class="text-danger small mt-1 d-none" id="guru_error_msg"><i class="bi bi-exclamation-circle me-1"></i>Silakan pilih guru pengampu terlebih dahulu.</div>
              </div>

              <div class="mb-3">
                  <div class="d-flex justify-content-between align-items-center mb-1">
                      <label class="form-label text-muted small fw-bold mb-0">Mata Pelajaran <span class="text-danger">*</span></label>
                      <span class="badge bg-light text-muted border rounded-pill px-2 py-1 small" id="mapel_selected_badge">0 dipilih</span>
                  </div>
                  
                  <!-- Filter Search Input for Mapel -->
                  <div class="input-group input-group-sm mb-2">
                      <span class="input-group-text bg-light border-0"><i class="bi bi-search text-muted"></i></span>
                      <input type="text" 
                             class="form-control bg-light border-0 shadow-none" 
                             id="cari_mapel_input" 
                             placeholder="Ketik nama atau kode mapel..." 
                             autocomplete="off">
                      <button class="btn btn-light border-0" type="button" id="btn_clear_cari_mapel" style="display:none;" title="Bersihkan">
                          <i class="bi bi-x-circle text-muted"></i>
                      </button>
                  </div>

                  <div class="border rounded-3 p-3 bg-light" style="max-height: 200px; overflow-y: auto;" id="j_mapel_container">
                      <?php foreach($mapel as $m): ?>
                      <div class="form-check mapel-checkbox-item mb-2" data-nama="<?= esc(strtolower($m['nama_mapel'])) ?>" data-kode="<?= esc(strtolower($m['kode_mapel'])) ?>">
                          <input class="form-check-input mapel-checkbox" type="checkbox" name="id_mapel[]" value="<?= $m['id'] ?>" id="mapel_<?= $m['id'] ?>" style="margin-top: 0.35rem; cursor: pointer;">
                          <label class="form-check-label w-100" for="mapel_<?= $m['id'] ?>" style="cursor: pointer;">
                              <span class="badge bg-primary px-2 py-1" style="min-width: 60px; text-align: center; display: inline-block;"><?= esc($m['kode_mapel']) ?></span>
                              <span class="ms-1 fw-medium text-dark"><?= esc($m['nama_mapel']) ?></span>
                          </label>
                      </div>
                      <?php endforeach; ?>
                      <div id="mapel_empty_msg" class="text-center text-muted py-3 small d-none">
                          <i class="bi bi-emoji-frown me-1"></i> Mata pelajaran tidak ditemukan
                      </div>
                  </div>
                  <div class="text-danger small mt-1 d-none" id="mapel_error_msg"><i class="bi bi-exclamation-circle me-1"></i>Pilih minimal 1 mata pelajaran.</div>
              </div>
              <div class="mb-3">
                  <label class="form-label text-muted small fw-bold">Kelas</label>
                  <div class="border rounded-3 p-3 bg-light" style="max-height: 200px; overflow-y: auto;" id="j_kelas_container">
                      <?php foreach($kelas as $k): ?>
                          <?php if($k['id_program'] == $program_aktif): ?>
                          <div class="form-check kelas-checkbox-item">
                              <input class="form-check-input kelas-checkbox" type="checkbox" name="id_kelas[]" value="<?= $k['id'] ?>" id="kelas_<?= $k['id'] ?>">
                              <label class="form-check-label" for="kelas_<?= $k['id'] ?>">
                                  <?= esc($k['nama_kelas']) ?>
                              </label>
                          </div>
                          <?php endif; ?>
                      <?php endforeach; ?>
                  </div>
              </div>
              <div class="row g-3 mb-3">
                  <div class="col-md-3">
                      <label class="form-label text-muted small fw-bold">Hari</label>
                      <input type="hidden" name="hari" id="j_hari_hidden" value="<?= esc($hari_aktif) ?>">
                      <select id="j_hari" class="form-select rounded-3 py-2 bg-light" disabled>
                          <option value="Senin" <?= $hari_aktif=='Senin'?'selected':'' ?>>Senin</option>
                          <option value="Selasa" <?= $hari_aktif=='Selasa'?'selected':'' ?>>Selasa</option>
                          <option value="Rabu" <?= $hari_aktif=='Rabu'?'selected':'' ?>>Rabu</option>
                          <option value="Kamis" <?= $hari_aktif=='Kamis'?'selected':'' ?>>Kamis</option>
                          <option value="Jumat" <?= $hari_aktif=='Jumat'?'selected':'' ?>>Jumat</option>
                          <option value="Sabtu" <?= $hari_aktif=='Sabtu'?'selected':'' ?>>Sabtu</option>
                          <option value="Minggu" <?= $hari_aktif=='Minggu'?'selected':'' ?>>Minggu</option>
                      </select>
                  </div>
                  <div class="col-md-3">
                      <label class="form-label text-muted small fw-bold">Sesi Waktu</label>
                      <input type="text" name="sesi_waktu" id="j_sesi_waktu" class="form-select rounded-3 py-2" list="sesiList" placeholder="Misal: Ba'da Maghrib" required>
                      <datalist id="sesiList">
                          <option value="Ba'da Subuh">
                          <option value="Dhuha">
                          <option value="Ba'da Dzuhur">
                          <option value="Ba'da Ashar">
                          <option value="Ba'da Maghrib">
                          <option value="Ba'da Isya">
                      </datalist>
                  </div>
                  <div class="col-md-3">
                      <label class="form-label text-muted small fw-bold">Jam Mulai</label>
                      <input type="time" name="jam_mulai" id="j_mulai" class="form-control rounded-3 py-2" required>
                  </div>
                  <div class="col-md-3">
                      <label class="form-label text-muted small fw-bold">Jam Selesai</label>
                      <input type="time" name="jam_selesai" id="j_selesai" class="form-control rounded-3 py-2" required>
                  </div>
              </div>
          </div>
          <div class="modal-footer border-top-0 pt-0">
            <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm">Simpan Jadwal</button>
          </div>
      </form>
    </div>
  </div>
</div>
<script>
function escapeHtml(text) {
    if (!text) return '';
    var map = {
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    };
    return text.toString().replace(/[&<>"']/g, function(m) { return map[m]; });
}

function setGuruSelection(id, explicitNama = null) {
    const hiddenInput = document.getElementById('j_guru');
    const label = document.getElementById('selected_guru_label');
    const btn = document.getElementById('guruDropdownBtn');
    const errorMsg = document.getElementById('guru_error_msg');
    
    if (btn) btn.classList.remove('border-danger');
    if (errorMsg) errorMsg.classList.add('d-none');

    hiddenInput.value = id || '';
    
    let matchedNama = explicitNama;
    document.querySelectorAll('.guru-item').forEach(item => {
        const checkIcon = item.querySelector('.check-icon');
        if (id && item.dataset.id == id) {
            item.classList.add('active');
            if (checkIcon) checkIcon.classList.remove('d-none');
            if (!matchedNama) matchedNama = item.dataset.nama;
        } else {
            item.classList.remove('active');
            if (checkIcon) checkIcon.classList.add('d-none');
        }
    });

    if (matchedNama) {
        label.className = "text-dark text-truncate me-2";
        label.innerHTML = '<i class="bi bi-person-fill text-primary me-1"></i> <span class="fw-semibold">' + escapeHtml(matchedNama) + '</span>';
    } else {
        label.className = "text-muted text-truncate me-2";
        label.innerHTML = '<i class="bi bi-person me-1"></i> -- Pilih Guru --';
    }
}

// Fungsi Update Counter Badge Mapel
function updateMapelBadge() {
    const checkedCount = document.querySelectorAll('.mapel-checkbox:checked').length;
    const badge = document.getElementById('mapel_selected_badge');
    const errorMsg = document.getElementById('mapel_error_msg');
    if (badge) {
        badge.textContent = checkedCount + ' dipilih';
        if (checkedCount > 0) {
            badge.className = 'badge bg-primary text-white rounded-pill px-2 py-1 small';
            if (errorMsg) errorMsg.classList.add('d-none');
        } else {
            badge.className = 'badge bg-light text-muted border rounded-pill px-2 py-1 small';
        }
    }
}

// Inisialisasi event listener pemilihan guru, mapel & pencarian
document.addEventListener('DOMContentLoaded', function() {
    // Klik item guru
    document.querySelectorAll('.guru-item').forEach(item => {
        item.addEventListener('click', function(e) {
            e.preventDefault();
            setGuruSelection(this.dataset.id, this.dataset.nama);
            const dropdownBtn = document.getElementById('guruDropdownBtn');
            const bsDropdown = bootstrap.Dropdown.getInstance(dropdownBtn) || new bootstrap.Dropdown(dropdownBtn);
            bsDropdown.hide();
        });
    });

    // Realtime filter pencarian guru
    const cariGuruInput = document.getElementById('cari_guru_input');
    const btnClearCari = document.getElementById('btn_clear_cari_guru');
    const guruEmptyMsg = document.getElementById('guru_empty_msg');

    if (cariGuruInput) {
        cariGuruInput.addEventListener('input', function() {
            const keyword = this.value.trim().toLowerCase();
            let visibleCount = 0;
            
            if (keyword.length > 0) {
                if (btnClearCari) btnClearCari.style.display = 'block';
            } else {
                if (btnClearCari) btnClearCari.style.display = 'none';
            }

            document.querySelectorAll('.guru-item').forEach(item => {
                const nama = (item.dataset.nama || '').toLowerCase();
                if (nama.includes(keyword)) {
                    item.classList.remove('d-none');
                    visibleCount++;
                } else {
                    item.classList.add('d-none');
                }
            });

            if (visibleCount === 0) {
                if (guruEmptyMsg) guruEmptyMsg.classList.remove('d-none');
            } else {
                if (guruEmptyMsg) guruEmptyMsg.classList.add('d-none');
            }
        });

        if (btnClearCari) {
            btnClearCari.addEventListener('click', function(e) {
                e.stopPropagation();
                cariGuruInput.value = '';
                cariGuruInput.dispatchEvent(new Event('input'));
                cariGuruInput.focus();
            });
        }
    }

    // Auto-focus input pencarian guru saat dropdown terbuka
    const guruDropdownEl = document.getElementById('guruDropdownBtn');
    if (guruDropdownEl) {
        guruDropdownEl.addEventListener('shown.bs.dropdown', function () {
            if (cariGuruInput) {
                setTimeout(() => cariGuruInput.focus(), 50);
            }
        });
    }

    // Realtime filter pencarian Mata Pelajaran
    const cariMapelInput = document.getElementById('cari_mapel_input');
    const btnClearCariMapel = document.getElementById('btn_clear_cari_mapel');
    const mapelEmptyMsg = document.getElementById('mapel_empty_msg');

    if (cariMapelInput) {
        cariMapelInput.addEventListener('input', function() {
            const keyword = this.value.trim().toLowerCase();
            let visibleCount = 0;

            if (keyword.length > 0) {
                if (btnClearCariMapel) btnClearCariMapel.style.display = 'block';
            } else {
                if (btnClearCariMapel) btnClearCariMapel.style.display = 'none';
            }

            document.querySelectorAll('.mapel-checkbox-item').forEach(item => {
                const nama = item.dataset.nama || '';
                const kode = item.dataset.kode || '';
                if (nama.includes(keyword) || kode.includes(keyword)) {
                    item.classList.remove('d-none');
                    visibleCount++;
                } else {
                    item.classList.add('d-none');
                }
            });

            if (visibleCount === 0) {
                if (mapelEmptyMsg) mapelEmptyMsg.classList.remove('d-none');
            } else {
                if (mapelEmptyMsg) mapelEmptyMsg.classList.add('d-none');
            }
        });

        if (btnClearCariMapel) {
            btnClearCariMapel.addEventListener('click', function() {
                cariMapelInput.value = '';
                cariMapelInput.dispatchEvent(new Event('input'));
                cariMapelInput.focus();
            });
        }
    }

    // Event listener checkbox mapel untuk mengupdate counter badge
    document.querySelectorAll('.mapel-checkbox').forEach(cb => {
        cb.addEventListener('change', updateMapelBadge);
    });

    // Validasi submit form jadwal (Guru & Mapel)
    const formJadwal = document.getElementById('formJadwal');
    if (formJadwal) {
        formJadwal.addEventListener('submit', function(e) {
            const guruId = document.getElementById('j_guru').value;
            const guruBtn = document.getElementById('guruDropdownBtn');
            const errorMsg = document.getElementById('guru_error_msg');
            
            let hasError = false;

            if (!guruId) {
                hasError = true;
                if (guruBtn) guruBtn.classList.add('border-danger');
                if (errorMsg) errorMsg.classList.remove('d-none');
                if (guruBtn) guruBtn.focus();
            } else {
                if (guruBtn) guruBtn.classList.remove('border-danger');
                if (errorMsg) errorMsg.classList.add('d-none');
            }

            const checkedMapel = document.querySelectorAll('.mapel-checkbox:checked').length;
            const mapelErrorMsg = document.getElementById('mapel_error_msg');
            if (checkedMapel === 0) {
                hasError = true;
                if (mapelErrorMsg) mapelErrorMsg.classList.remove('d-none');
                if (!guruId) {
                    // focus already on guruBtn
                } else {
                    document.getElementById('j_mapel_container').scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            } else {
                if (mapelErrorMsg) mapelErrorMsg.classList.add('d-none');
            }

            if (hasError) {
                e.preventDefault();
                return false;
            }
        });
    }
});

function resetGuruSearch() {
    const cariGuruInput = document.getElementById('cari_guru_input');
    const btnClearCari = document.getElementById('btn_clear_cari_guru');
    const guruEmptyMsg = document.getElementById('guru_empty_msg');
    if (cariGuruInput) {
        cariGuruInput.value = '';
        if (btnClearCari) btnClearCari.style.display = 'none';
        document.querySelectorAll('.guru-item').forEach(item => item.classList.remove('d-none'));
        if (guruEmptyMsg) guruEmptyMsg.classList.add('d-none');
    }
}

function resetMapelSearch() {
    const cariMapelInput = document.getElementById('cari_mapel_input');
    const btnClearCariMapel = document.getElementById('btn_clear_cari_mapel');
    const mapelEmptyMsg = document.getElementById('mapel_empty_msg');
    if (cariMapelInput) {
        cariMapelInput.value = '';
        if (btnClearCariMapel) btnClearCariMapel.style.display = 'none';
        document.querySelectorAll('.mapel-checkbox-item').forEach(item => item.classList.remove('d-none'));
        if (mapelEmptyMsg) mapelEmptyMsg.classList.add('d-none');
    }
}

function editJadwal(data) {
    document.getElementById('j_id').value = data.id;
    setGuruSelection(data.id_guru);
    resetMapelSearch();
    
    let mapelCheckboxes = document.querySelectorAll('.mapel-checkbox');
    let mapelIds = data.id_mapel ? data.id_mapel.toString().split(',') : [];
    mapelCheckboxes.forEach(cb => {
        if (mapelIds.includes(cb.value)) {
            cb.checked = true;
        } else {
            cb.checked = false;
        }
    });
    updateMapelBadge();

    let kelasCheckboxes = document.querySelectorAll('.kelas-checkbox');
    let kelasIds = data.id_kelas ? data.id_kelas.toString().split(',') : [];
    kelasCheckboxes.forEach(cb => {
        if (kelasIds.includes(cb.value)) {
            cb.checked = true;
        } else {
            cb.checked = false;
        }
    });
    
    document.getElementById('j_hari_hidden').value = data.hari;
    document.getElementById('j_sesi_waktu').value = data.sesi_waktu || '';
    document.getElementById('j_mulai').value = data.jam_mulai;
    document.getElementById('j_selesai').value = data.jam_selesai;
    new bootstrap.Modal(document.getElementById('modalJadwal')).show();
}

// Tambahkan reset modal saat ditutup
document.getElementById('modalJadwal').addEventListener('hidden.bs.modal', function () {
    document.getElementById('j_id').value = '';
    setGuruSelection('');
    resetGuruSearch();
    resetMapelSearch();

    let mapelCheckboxes = document.querySelectorAll('.mapel-checkbox');
    mapelCheckboxes.forEach(cb => {
        cb.checked = false;
    });
    updateMapelBadge();

    let kelasCheckboxes = document.querySelectorAll('.kelas-checkbox');
    kelasCheckboxes.forEach(cb => {
        cb.checked = false;
    });
    document.getElementById('j_hari').value = '<?= esc($hari_aktif) ?>';
    document.getElementById('j_hari_hidden').value = '<?= esc($hari_aktif) ?>';
    document.getElementById('j_sesi_waktu').value = '';
    document.getElementById('j_mulai').value = '';
    document.getElementById('j_selesai').value = '';
});
</script>
<?= view('layout/footer') ?>


