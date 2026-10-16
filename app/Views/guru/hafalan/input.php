<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<style>
@media (max-width: 767.98px) {
    .content-wrapper {
        padding: 10px 8px !important;
    }
}
.hafalan-tabs-nav {
    display: flex;
    flex-wrap: nowrap;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
    padding-bottom: 8px;
}
.hafalan-tabs-nav::-webkit-scrollbar {
    height: 4px;
}
.hafalan-tabs-nav::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 4px;
}
</style>

<div class="content-wrapper" id="app">
    <div class="page-header-card mb-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <span class="badge bg-black bg-opacity-20 text-white rounded-pill px-3 py-2 mb-2">
                    <i class="bi bi-book me-1"></i> Hafalan Santri
                </span>
                <h3 class="page-title text-white mb-2">Setor Hafalan: <?= esc($siswa['nama']) ?></h3>
                <p class="page-subtitle text-white-50 mb-0">NIS: <?= esc($siswa['nis']) ?> &bull; Program: <?= esc($siswa['nama_program'] ?? '-') ?></p>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <a href="<?= base_url('guru/hafalan') ?>" class="btn btn-light rounded-pill px-4 shadow-sm fw-semibold">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>
        </div>
    </div>

    <div class="px-2 px-md-4">
        <!-- PROFIL SISWA -->
        <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
            <div class="card-body p-3 p-md-4 d-flex align-items-center">
                <img src="<?= $siswa['gambar'] ? base_url('uploads/siswa/'.$siswa['gambar']) : base_url('images/default.png') ?>" 
                     class="rounded-circle me-3 me-md-4 shadow-sm" style="width:70px; height:70px; object-fit:cover;" 
                     onerror="this.src='https://ui-avatars.com/api/?name=<?= urlencode($siswa['nama']) ?>&background=random'">
                <div>
                    <h5 class="fw-bold mb-1 text-dark"><?= esc($siswa['nama']) ?></h5>
                    <div class="text-muted small">
                        <span class="me-3"><i class="bi bi-credit-card me-1 text-primary"></i> NIS: <?= esc($siswa['nis']) ?></span>
                        <span class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-25 rounded-pill px-3 py-1"><?= esc($siswa['nama_program'] ?? '-') ?></span>
                    </div>
                </div>
            </div>
        </div>

        <?php if(!empty($jenis_hafalan)): ?>
        
        <!-- TABS JENIS HAFALAN -->
        <ul class="nav nav-pills mb-4 hafalan-tabs-nav">
            <li class="nav-item me-2 flex-shrink-0" v-for="(jenis, index) in jenisHafalan" :key="jenis.id">
                <a class="nav-link rounded-pill shadow-sm fw-medium px-4" 
                   :class="activeJenisId == jenis.id ? 'active btn-primary' : 'bg-white text-dark'" 
                   href="#" @click.prevent="activeJenisId = jenis.id">
                    <i class="bi bi-tags-fill me-1"></i> {{ jenis.nama_jenis }}
                </a>
            </li>
            <li v-if="jenisHafalan.length === 0" class="nav-item text-muted">Belum ada Jenis Hafalan diatur.</li>
        </ul>

    <!-- DAFTAR BAGIAN & PROGRESS -->
    <div class="card border-0 shadow-sm rounded-4 mb-5" v-if="activeJenisId">
        <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
            <h5 class="fw-bold text-dark m-0"><i class="bi bi-book-half text-primary me-2"></i> Capaian Hafalan ({{ getActiveJenisName() }})</h5>
        </div>
        <div class="card-body px-4 pb-4 mt-3">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 text-nowrap border">
                    <thead class="table-light">
                        <tr>
                            <th width="50" class="text-center">Urutan</th>
                            <th width="180">Bagian</th>
                            <th>Progress Hafalan</th>
                            <th width="220" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="bagian in activeBagianList" :key="bagian.id">
                            <td class="text-center text-muted fw-bold">{{ bagian.urutan }}</td>
                            <td class="fw-bold text-dark fs-6">{{ bagian.nama_bagian }}</td>
                            <td>
                                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-1">
                                    <span class="small fw-semibold text-muted">
                                        {{ getDisetor(bagian.id, bagian.total_satuan_kecil) }} / {{ bagian.total_satuan_kecil }} {{ getActiveSatuanKecil() }}
                                    </span>
                                    <span class="small fw-bold" :class="getProgress(bagian.id, bagian.total_satuan_kecil) === 100 ? 'text-success' : 'text-primary'">
                                        {{ getProgress(bagian.id, bagian.total_satuan_kecil) }}%
                                    </span>
                                </div>
                                <div class="progress rounded-pill shadow-sm" style="height: 10px; background-color: #e9ecef;">
                                    <div class="progress-bar rounded-pill progress-bar-striped progress-bar-animated" :class="getProgress(bagian.id, bagian.total_satuan_kecil) === 100 ? 'bg-success' : 'bg-primary'" 
                                         role="progressbar" :style="{ width: getProgress(bagian.id, bagian.total_satuan_kecil) + '%' }"></div>
                                </div>
                                <div v-if="hasDhaif(bagian.id)" class="text-danger small mt-1 fw-medium">
                                    <i class="bi bi-exclamation-triangle-fill"></i> Terdapat setoran Dhaif, mohon periksa riwayat dan diulang.
                                </div>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-primary btn-sm rounded-3 shadow-sm me-1" @click="showInputModal(bagian)" title="Tambah Setoran">
                                    <i class="bi bi-plus-lg"></i> Setor
                                </button>
                                <button class="btn btn-success btn-sm rounded-3 shadow-sm me-1" @click="quickSelesai(bagian)" title="Selesai Instan" v-if="getProgress(bagian.id, bagian.total_satuan_kecil) < 100">
                                    <i class="bi bi-check2-all"></i> Selesai
                                </button>
                                <button class="btn btn-outline-secondary btn-sm rounded-3 shadow-sm bg-white" @click="showHistoryModal(bagian)" title="Lihat Riwayat">
                                    <i class="bi bi-clock-history"></i> Riwayat
                                </button>
                            </td>
                        </tr>
                        <tr v-if="activeBagianList.length === 0">
                            <td colspan="4" class="text-center py-4 text-muted">
                                Data Bagian untuk {{ getActiveJenisName() }} belum diatur oleh Admin.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- MODAL INPUT SETORAN -->
    <div class="modal fade" id="modalInput" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <form @submit.prevent="saveData">
                    <div class="modal-header border-bottom-0 pb-0 pt-4 px-4">
                        <h5 class="modal-title fw-bold">Catat Setoran - {{ form.bagian_label }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <div class="form-floating">
                                    <input type="date" v-model="form.tanggal" class="form-control rounded-3" id="inpTanggal" required>
                                    <label for="inpTanggal">Tanggal Setoran</label>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="alert alert-info border-0 rounded-3 mb-0 d-flex align-items-center h-100 py-2">
                                    <i class="bi bi-info-circle-fill me-2 fs-5"></i>
                                    <div>Mencatat hafalan untuk <strong>{{ form.bagian_label }}</strong>. Total target: {{ form.total_satuan_label }}</div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="number" v-model="form.satuan_awal" min="1" :max="form.total_satuan_label" class="form-control rounded-3" id="inpSatuanAwal" placeholder="Dari" required>
                                    <label for="inpSatuanAwal">Target Awal</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="number" v-model="form.satuan_akhir" :min="form.satuan_awal" :max="form.total_satuan_label" class="form-control rounded-3" id="inpSatuanAkhir" placeholder="Sampai" required>
                                    <label for="inpSatuanAkhir">Target Akhir</label>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <hr class="text-muted">
                            </div>

                            <div class="col-md-12">
                                <div class="form-floating">
                                    <select v-model="form.predikat_nilai" class="form-select rounded-3" id="inpPredikat">
                                        <option value="">-- Pilih --</option>
                                        <option value="Mumtaz">Mumtaz (Sangat Baik)</option>
                                        <option value="Jayyid Jiddan">Jayyid Jiddan (Baik Sekali)</option>
                                        <option value="Jayyid">Jayyid (Baik)</option>
                                        <option value="Maqbul">Maqbul (Cukup)</option>
                                        <option value="Dhaif">Dhaif (Kurang)</option>
                                    </select>
                                    <label for="inpPredikat">Predikat / Nilai (Wajib)</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-top-0 px-4 pb-4 pt-0">
                        <button type="button" class="btn btn-light rounded-3 fw-medium" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary px-4 rounded-3" :disabled="saving">
                            <span v-if="saving" class="spinner-border spinner-border-sm me-1"></span>
                            {{ saving ? 'Menyimpan...' : 'Simpan Setoran' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL RIWAYAT BAGIAN TERTENTU -->
    <div class="modal fade" id="modalHistory" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header border-bottom-0 pb-0 pt-4 px-4">
                    <h5 class="modal-title fw-bold">Riwayat Hafalan - {{ currentHistoryBagian.nama_bagian }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 text-nowrap">
                            <thead class="table-light">
                                <tr>
                                    <th width="50" class="border-0 rounded-start-2 text-center">No</th>
                                    <th class="border-0">Tanggal</th>
                                    <th class="border-0 text-center">{{ getActiveSatuanKecil() }}</th>
                                    <th class="border-0 text-center">Predikat</th>
                                    <th class="border-0">Guru Penyimak</th>
                                    <th width="80" class="border-0 rounded-end-2 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="border-top-0">
                                <tr v-for="(h, idx) in filteredHistory" :key="h.id">
                                    <td class="text-center text-muted">{{ idx + 1 }}</td>
                                    <td>
                                        <div class="fw-semibold text-dark">{{ formatDate(h.tanggal) }}</div>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-secondary bg-opacity-10 text-dark border border-secondary border-opacity-25 px-2 py-1">
                                            {{ h.satuan_awal === h.satuan_akhir ? h.satuan_awal : h.satuan_awal + ' - ' + h.satuan_akhir }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <span v-if="h.predikat_nilai" class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-2 py-1">{{ h.predikat_nilai }}</span>
                                        <span v-else class="text-muted">-</span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 28px; height: 28px;">
                                                <i class="bi bi-person-fill small"></i>
                                            </div>
                                            <span class="fw-medium text-dark small">{{ h.nama_guru }}</span>
                                        </div>
                                    </td>
                                    <td class="text-center text-nowrap">
                                        <button v-if="h.predikat_nilai !== 'Mumtaz'" class="btn btn-light btn-sm rounded-circle shadow-sm text-success me-1" @click="setMumtaz(h.id)" title="Jadikan Mumtaz">
                                            <i class="bi bi-award-fill"></i>
                                        </button>
                                        <button v-if="isLatestHistory(h)" class="btn btn-light btn-sm rounded-circle shadow-sm text-danger" @click="deleteData(h.id)" title="Hapus">
                                            <i class="bi bi-trash-fill"></i>
                                        </button>
                                        <span v-if="!isLatestHistory(h) && h.predikat_nilai === 'Mumtaz'" class="text-muted small" title="Bukan setoran terakhir"><i class="bi bi-lock-fill"></i></span>
                                    </td>
                                </tr>
                                <tr v-if="filteredHistory.length === 0">
                                    <td colspan="6" class="text-center py-5">
                                        <div class="text-muted mb-2"><i class="bi bi-book fs-1"></i></div>
                                        <h6 class="fw-semibold">Belum ada riwayat setoran di Bagian ini.</h6>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <?php else: ?>
    <!-- TIDAK ADA TARGET HAFALAN -->
    <div class="card border-0 shadow-sm rounded-4 h-100 bg-light border-0">
        <div class="card-body p-5 d-flex align-items-center justify-content-center">
            <div class="text-center text-muted">
                <i class="bi bi-inbox fs-1 d-block mb-3 text-secondary"></i>
                <h5 class="fw-bold text-dark">Belum Ada Target Hafalan</h5>
                Siswa pada program ini belum memiliki target/jenis hafalan yang diatur oleh Admin.
            </div>
    </div>
    <?php endif; ?>
    </div>
</div>

<script src="<?= base_url('js/vue.global.prod.js') ?>"></script>
<script>
const { createApp } = Vue;

createApp({
    data() {
        return {
            id_siswa: <?= $siswa['id'] ?>,
            currentGuruId: <?= session()->get('id') ?? 0 ?>,
            hafalan: <?= json_encode($hafalan) ?>,
            jenisHafalan: <?= json_encode($jenis_hafalan ?? []) ?>,
            masterBagianByJenis: <?= json_encode($master_bagian_by_jenis ?? []) ?>,
            progress: <?= json_encode($progress ?? []) ?>,
            
            activeJenisId: null,
            saving: false,
            currentHistoryBagian: {},
            form: {
                tanggal: new Date().toISOString().split('T')[0],
                id_bagian: '',
                bagian_label: '',
                total_satuan_label: '',
                satuan_awal: '',
                satuan_akhir: '',
                predikat_nilai: ''
            },
            api: {
                save: '<?= base_url('guru/hafalan/save') ?>',
                del: '<?= base_url('guru/hafalan/delete') ?>',
                set_mumtaz: '<?= base_url('guru/hafalan/set_mumtaz') ?>'
            }
        };
    },
    mounted() {
        if (this.jenisHafalan.length > 0) {
            this.activeJenisId = this.jenisHafalan[0].id;
        }
    },
    computed: {
        activeBagianList() {
            if (!this.activeJenisId) return [];
            return this.masterBagianByJenis[this.activeJenisId] || [];
        },
        selectedBagianMaxHal() {
            if (!this.form.id_bagian) return '';
            let total = '';
            // search across all parts
            for (let typeId in this.masterBagianByJenis) {
                const list = this.masterBagianByJenis[typeId];
                const found = list.find(b => b.id == this.form.id_bagian);
                if (found) total = found.total_satuan_kecil;
            }
            return total;
        },
        filteredHistory() {
            if (!this.currentHistoryBagian.id) return [];
            return this.hafalan.filter(h => h.id_bagian == this.currentHistoryBagian.id);
        }
    },
    methods: {
        getActiveJenisName() {
            if (!this.activeJenisId) return '';
            const found = this.jenisHafalan.find(j => j.id == this.activeJenisId);
            return found ? found.nama_jenis : '';
        },
        getActiveSatuanKecil() {
            if (!this.activeJenisId) return 'Halaman';
            const found = this.jenisHafalan.find(j => j.id == this.activeJenisId);
            return found ? found.satuan_kecil : 'Halaman';
        },
        getActiveSatuanBesar() {
            if (!this.activeJenisId) return 'Juz';
            const found = this.jenisHafalan.find(j => j.id == this.activeJenisId);
            return found ? found.satuan_besar : 'Juz';
        },
        showInputModal(bagian) {
            this.form.id_bagian = bagian.id;
            this.form.bagian_label = bagian.nama_bagian;
            this.form.total_satuan_label = bagian.total_satuan_kecil;
            this.form.tanggal = new Date().toISOString().split('T')[0];
            this.form.predikat_nilai = '';
            
            // Auto populate satuan_awal for this bagian
            let highestAkhir = 0;
            this.hafalan.forEach(h => {
                if (h.id_bagian == bagian.id) {
                    const akhir = Number(h.satuan_akhir);
                    if (akhir > highestAkhir) {
                        highestAkhir = akhir;
                    }
                }
            });
            const maxHal = Number(bagian.total_satuan_kecil);
            if (highestAkhir > 0) {
                let nextHal = highestAkhir + 1;
                if (nextHal > maxHal) nextHal = maxHal;
                this.form.satuan_awal = nextHal;
            } else {
                this.form.satuan_awal = 1;
            }
            this.form.satuan_akhir = '';
            
            new bootstrap.Modal(document.getElementById('modalInput')).show();
        },
        showHistoryModal(bagian) {
            this.currentHistoryBagian = bagian;
            new bootstrap.Modal(document.getElementById('modalHistory')).show();
        },
        getDisetor(idBagian, maxHal) {
            const keyStr = String(idBagian);
            const keyNum = Number(idBagian);
            let p = this.progress[keyStr] || this.progress[keyNum] || 0;
            let m = Number(maxHal);
            return p > m ? m : p;
        },
        hasDhaif(idBagian) {
            return this.hafalan.some(h => h.id_bagian == idBagian && h.predikat_nilai === 'Dhaif');
        },
        getProgress(idBagian, maxHal) {
            let p = this.getDisetor(idBagian, maxHal);
            let m = Number(maxHal);
            if(m === 0) return 0;
            return Math.round((p / m) * 100);
        },
        formatDate(dateStr) {
            const date = new Date(dateStr);
            return date.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
        },
        isLatestHistory(h) {
            // Riwayat terbaru adalah item pertama dalam filteredHistory (karena sudah diurutkan DESC)
            if (this.filteredHistory.length === 0) return false;
            return this.filteredHistory[0].id === h.id;
        },
        async quickSelesai(bagian) {
            let highestAkhir = 0;
            this.hafalan.forEach(h => {
                if (h.id_bagian == bagian.id) {
                    const akhir = Number(h.satuan_akhir);
                    if (akhir > highestAkhir) {
                        highestAkhir = akhir;
                    }
                }
            });
            
            const maxHal = Number(bagian.total_satuan_kecil);
            let halAwal = highestAkhir > 0 ? (highestAkhir + 1) : 1;
            if (halAwal > maxHal) halAwal = maxHal;
            
            const halAkhir = maxHal;
            
            Swal.fire({
                title: 'Selesaikan ' + bagian.nama_bagian + '?',
                text: "Ini akan mencatat sisa setoran secara instan.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#198754',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Selesaikan!'
            }).then(async (result) => {
                if (result.isConfirmed) {
                    this.saving = true;
                    const form = new FormData();
                    form.append('id_siswa', this.id_siswa);
                    form.append('tanggal', new Date().toISOString().split('T')[0]);
                    form.append('id_bagian', bagian.id);
                    form.append('satuan_awal', halAwal);
                    form.append('satuan_akhir', halAkhir);
                    form.append('predikat_nilai', 'Mumtaz');

                    try {
                        const res = await fetch(this.api.save, { method: 'POST', body: form });
                        const data = await res.json();
                        
                        if (data.ok) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Tersimpan!',
                                text: data.message,
                                timer: 1500,
                                showConfirmButton: false
                            }).then(() => {
                                window.location.reload();
                            });
                        } else {
                            Swal.fire('Gagal', data.message || 'Terjadi kesalahan', 'error');
                        }
                    } catch (e) {
                        Swal.fire('Gagal', 'Kesalahan jaringan / server', 'error');
                    } finally {
                        this.saving = false;
                    }
                }
            });
        },
        async saveData() {
            if (!this.form.id_bagian) {
                Swal.fire('Oops', 'Terjadi kesalahan id bagian', 'warning');
                return;
            }
            if (!this.form.predikat_nilai) {
                Swal.fire('Oops', 'Predikat wajib diisi', 'error');
                return;
            }
            const halAwal = Number(this.form.satuan_awal);
            const halAkhir = Number(this.form.satuan_akhir);
            const maxHal = Number(this.selectedBagianMaxHal);

            if (halAkhir < halAwal) {
                Swal.fire('Oops', 'Target akhir tidak boleh lebih kecil dari target awal', 'error');
                return;
            }
            
            if (halAwal > maxHal || halAkhir > maxHal) {
                Swal.fire('Oops', 'Nilai yang dimasukkan melebihi batas pada Bagian ini (Maksimal ' + maxHal + ')', 'error');
                return;
            }

            this.saving = true;
            const form = new FormData();
            form.append('id_siswa', this.id_siswa);
            form.append('tanggal', this.form.tanggal);
            form.append('id_bagian', this.form.id_bagian);
            form.append('satuan_awal', halAwal);
            form.append('satuan_akhir', halAkhir);
            form.append('predikat_nilai', this.form.predikat_nilai);

            try {
                const res = await fetch(this.api.save, { method: 'POST', body: form });
                const data = await res.json();
                
                if (data.ok) {
                    bootstrap.Modal.getInstance(document.getElementById('modalInput')).hide();
                    Swal.fire({
                        icon: 'success',
                        title: 'Tersimpan!',
                        text: data.message,
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.reload();
                    });
                } else {
                    Swal.fire('Gagal', data.message || 'Terjadi kesalahan', 'error');
                }
            } catch (e) {
                Swal.fire('Gagal', 'Kesalahan jaringan / server', 'error');
            } finally {
                this.saving = false;
            }
        },
        async deleteData(id) {
            Swal.fire({
                title: 'Hapus riwayat ini?',
                text: "Data akan terhapus secara permanen!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus!'
            }).then(async (result) => {
                if (result.isConfirmed) {
                    const form = new FormData();
                    form.append('id', id);

                    try {
                        const res = await fetch(this.api.del, { method: 'POST', body: form });
                        const data = await res.json();
                        
                        if (data.ok) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Terhapus!',
                                text: data.message,
                                timer: 1500,
                                showConfirmButton: false
                            }).then(() => {
                                window.location.reload();
                            });
                        } else {
                            Swal.fire('Gagal', data.message || 'Gagal menghapus data', 'error');
                        }
                    } catch(e) {
                        Swal.fire('Gagal', 'Kesalahan jaringan / server', 'error');
                    }
                }
            });
        },
        async setMumtaz(id) {
            Swal.fire({
                title: 'Jadikan Mumtaz?',
                text: "Predikat setoran ini akan diubah menjadi Mumtaz.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#198754',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Ubah!'
            }).then(async (result) => {
                if (result.isConfirmed) {
                    const form = new FormData();
                    form.append('id', id);

                    try {
                        const res = await fetch(this.api.set_mumtaz, { method: 'POST', body: form });
                        const data = await res.json();
                        
                        if (data.ok) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: data.message,
                                timer: 1500,
                                showConfirmButton: false
                            }).then(() => {
                                window.location.reload();
                            });
                        } else {
                            Swal.fire('Gagal', data.message || 'Gagal mengubah predikat', 'error');
                        }
                    } catch(e) {
                        Swal.fire('Gagal', 'Kesalahan jaringan / server', 'error');
                    }
                }
            });
        }
    }
}).mount('#app');
</script>

<?= view('layout/footer') ?>


