<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<style>
/* ── Hero Header ── */
.hafalan-hero {
    background: linear-gradient(135deg, #0284c7 0%, #0369a1 55%, #075985 100%);
    border-radius: 20px;
    padding: 2.2rem 2.5rem;
    color: white;
    margin-bottom: 1.5rem;
    box-shadow: 0 10px 30px rgba(3, 105, 161, 0.2);
    position: relative;
    overflow: hidden;
    border: 1px solid rgba(255, 255, 255, 0.15);
}
.hafalan-hero::before {
    content: '';
    position: absolute;
    top: -50%; right: -10%;
    width: 320px; height: 320px;
    background: radial-gradient(circle, rgba(255,255,255,0.18) 0%, rgba(255,255,255,0) 70%);
    border-radius: 50%;
}
.hafalan-hero .hero-icon {
    width: 60px;
    height: 60px;
    background: rgba(255, 255, 255, 0.18);
    border-radius: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
    flex-shrink: 0;
    backdrop-filter: blur(8px);
    border: 1px solid rgba(255, 255, 255, 0.25);
    box-shadow: 0 8px 20px rgba(0,0,0,0.08);
}

/* ── Horizontal Scrollable Tabs ── */
.hafalan-tab-nav {
    display: flex;
    gap: 8px;
    flex-wrap: nowrap !important;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
    scrollbar-width: none;
    padding-bottom: 6px;
    margin-bottom: 1.25rem;
}
.hafalan-tab-nav::-webkit-scrollbar {
    display: none;
}
.hafalan-tab-nav .nav-item {
    flex-shrink: 0;
}
.hafalan-tab-nav .nav-link {
    border-radius: 50px;
    padding: 10px 20px;
    font-weight: 600;
    font-size: 0.88rem;
    color: #475569;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    transition: all 0.25s ease;
    white-space: nowrap;
    box-shadow: 0 2px 8px rgba(0,0,0,0.02);
}
.hafalan-tab-nav .nav-link:hover {
    background: #f8fafc;
    color: #0369a1;
}
.hafalan-tab-nav .nav-link.active {
    background: #0284c7;
    color: #ffffff;
    border-color: #0284c7;
    box-shadow: 0 4px 14px rgba(2, 132, 199, 0.25);
}

/* ── Mobile Bagian Card List ── */
.bagian-card {
    background: #ffffff;
    border-radius: 16px;
    border: 1px solid #e2e8f0;
    padding: 16px;
    margin-bottom: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.02);
    transition: all 0.2s ease;
}
.bagian-card:hover {
    border-color: #cbd5e1;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
}

/* ── Modal Timeline / History Cards (Mobile) ── */
.history-item-card {
    background: #f8fafc;
    border-radius: 14px;
    border: 1px solid #e2e8f0;
    padding: 14px;
    margin-bottom: 10px;
}
.history-item-card:hover {
    background: #f1f5f9;
}

/* ── Responsive Rules ── */
@media (max-width: 768px) {
    .hafalan-hero {
        padding: 18px 16px;
        border-radius: 16px;
        margin-bottom: 1rem;
    }
    .hafalan-hero .hero-icon {
        width: 48px;
        height: 48px;
        font-size: 22px;
        border-radius: 14px;
    }
    .hafalan-hero h3 {
        font-size: 1.3rem;
    }
    .hafalan-hero p {
        font-size: 0.8rem;
    }
    .hafalan-tab-nav .nav-link {
        padding: 8px 16px;
        font-size: 0.82rem;
    }
    .desktop-table-view {
        display: none !important;
    }
    .mobile-card-view {
        display: block !important;
    }
    .desktop-modal-table {
        display: none !important;
    }
    .mobile-modal-list {
        display: block !important;
    }
}
@media (min-width: 769px) {
    .desktop-table-view {
        display: block !important;
    }
    .mobile-card-view {
        display: none !important;
    }
    .desktop-modal-table {
        display: block !important;
    }
    .mobile-modal-list {
        display: none !important;
    }
}
</style>

<div class="content-wrapper" id="app">
    <div class="container-fluid px-2 px-md-4 py-2">
        <!-- Hero Header -->
        <div class="hafalan-hero">
            <div class="d-flex align-items-center gap-3">
                <div class="hero-icon">
                    <i class="bi bi-book-half"></i>
                </div>
                <div>
                    <h3 class="fw-bold mb-1">Progress & Target Hafalan</h3>
                    <p class="mb-0 opacity-80 small">Pantau perkembangan capaian setoran Al-Qur'an dan kitab Anda secara real-time.</p>
                </div>
            </div>
        </div>

        <!-- TABS JENIS HAFALAN (Horizontal Scrollable) -->
        <ul class="nav hafalan-tab-nav border-0 mb-3" role="tablist">
            <li class="nav-item" v-for="(jenis, index) in jenisHafalan" :key="jenis.id">
                <a class="nav-link" 
                   :class="activeJenisId == jenis.id ? 'active' : ''" 
                   href="#" @click.prevent="activeJenisId = jenis.id">
                    <i class="bi bi-tags-fill me-1"></i> {{ jenis.nama_jenis }}
                </a>
            </li>
            <li v-if="jenisHafalan.length === 0" class="nav-item text-muted py-2">
                <i class="bi bi-info-circle me-1"></i> Belum ada target hafalan untuk program Anda.
            </li>
        </ul>

        <!-- DAFTAR BAGIAN & PROGRESS -->
        <div class="card border-0 shadow-sm rounded-4 mb-4" v-if="activeJenisId">
            <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-3 px-md-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                <h5 class="fw-bold text-dark m-0 d-flex align-items-center gap-2">
                    <i class="bi bi-bar-chart-fill text-primary"></i> 
                    <span>Capaian Hafalan ({{ getActiveJenisName() }})</span>
                </h5>
                <span class="badge bg-light text-secondary border rounded-pill px-3 py-1.5 small">
                    {{ activeBagianList.length }} Bagian Target
                </span>
            </div>

            <div class="card-body px-3 px-md-4 pb-4 mt-2">
                <!-- 1. Tampilan Desktop Table -->
                <div class="desktop-table-view table-responsive">
                    <table class="table table-hover align-middle mb-0 text-nowrap border rounded-3 overflow-hidden">
                        <thead class="table-light">
                            <tr>
                                <th width="70" class="text-center">Urutan</th>
                                <th width="220">Nama Bagian</th>
                                <th>Progress Capaian</th>
                                <th width="140" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="bagian in activeBagianList" :key="bagian.id">
                                <td class="text-center text-muted fw-bold">#{{ bagian.urutan }}</td>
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
                                        <div class="progress-bar rounded-pill progress-bar-striped progress-bar-animated" 
                                             :class="getProgress(bagian.id, bagian.total_satuan_kecil) === 100 ? 'bg-success' : 'bg-primary'" 
                                             role="progressbar" 
                                             :style="{ width: getProgress(bagian.id, bagian.total_satuan_kecil) + '%' }">
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <button class="btn btn-outline-primary btn-sm rounded-pill px-3 shadow-sm bg-white" @click="showHistoryModal(bagian)" title="Lihat Riwayat">
                                        <i class="bi bi-clock-history me-1"></i> Detail
                                    </button>
                                </td>
                            </tr>
                            <tr v-if="activeBagianList.length === 0">
                                <td colspan="4" class="text-center py-4 text-muted">
                                    Bagian untuk {{ getActiveJenisName() }} belum tersedia.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- 2. Tampilan Mobile Cards (Touch-Friendly) -->
                <div class="mobile-card-view">
                    <div v-for="bagian in activeBagianList" :key="bagian.id" class="bagian-card">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge bg-primary-subtle text-primary fw-bold rounded-pill">#{{ bagian.urutan }}</span>
                                <h6 class="fw-bold text-dark mb-0">{{ bagian.nama_bagian }}</h6>
                            </div>
                            <span v-if="getProgress(bagian.id, bagian.total_satuan_kecil) === 100" class="badge bg-success-subtle text-success rounded-pill px-2.5 py-1 fw-bold small">
                                <i class="bi bi-check-circle-fill me-1"></i>LUNAS
                            </span>
                            <span v-else-if="getProgress(bagian.id, bagian.total_satuan_kecil) > 0" class="badge bg-primary-subtle text-primary rounded-pill px-2.5 py-1 fw-bold small">
                                PROSES
                            </span>
                            <span v-else class="badge bg-secondary-subtle text-secondary rounded-pill px-2.5 py-1 small">
                                BELUM
                            </span>
                        </div>

                        <!-- Progress Bar & Angka -->
                        <div class="mb-3 mt-2">
                            <div class="d-flex justify-content-between align-items-center small mb-1">
                                <span class="text-muted fw-semibold">
                                    {{ getDisetor(bagian.id, bagian.total_satuan_kecil) }} / {{ bagian.total_satuan_kecil }} {{ getActiveSatuanKecil() }}
                                </span>
                                <span class="fw-bold" :class="getProgress(bagian.id, bagian.total_satuan_kecil) === 100 ? 'text-success' : 'text-primary'">
                                    {{ getProgress(bagian.id, bagian.total_satuan_kecil) }}%
                                </span>
                            </div>
                            <div class="progress rounded-pill shadow-sm" style="height: 10px; background-color: #e9ecef;">
                                <div class="progress-bar rounded-pill progress-bar-striped progress-bar-animated" 
                                     :class="getProgress(bagian.id, bagian.total_satuan_kecil) === 100 ? 'bg-success' : 'bg-primary'" 
                                     role="progressbar" 
                                     :style="{ width: getProgress(bagian.id, bagian.total_satuan_kecil) + '%' }">
                                </div>
                            </div>
                        </div>

                        <!-- Action Button -->
                        <div class="pt-2 border-top border-light-subtle d-flex justify-content-end">
                            <button class="btn btn-sm btn-outline-primary rounded-pill px-3 w-100" @click="showHistoryModal(bagian)">
                                <i class="bi bi-clock-history me-1"></i> Lihat Detail Riwayat Setoran
                            </button>
                        </div>
                    </div>

                    <div v-if="activeBagianList.length === 0" class="text-center py-4 text-muted">
                        Bagian untuk {{ getActiveJenisName() }} belum tersedia.
                    </div>
                </div>
            </div>
        </div>

        <!-- MODAL RIWAYAT BAGIAN (Mobile-Optimized) -->
        <div class="modal fade" id="modalHistory" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content border-0 shadow-lg rounded-4">
                    <div class="modal-header border-bottom-0 pb-0 pt-4 px-3 px-md-4">
                        <div>
                            <h5 class="modal-title fw-bold text-dark">
                                <i class="bi bi-journal-bookmark-fill text-primary me-2"></i>Riwayat Setoran: {{ currentHistoryBagian.nama_bagian }}
                            </h5>
                            <small class="text-muted">Total Setoran Tercatat: <strong>{{ filteredHistory.length }} kali</strong></small>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body p-3 p-md-4">
                        <!-- Desktop Table in Modal -->
                        <div class="desktop-modal-table table-responsive" v-if="filteredHistory.length > 0">
                            <table class="table table-hover align-middle mb-0 text-nowrap">
                                <thead class="table-light">
                                    <tr>
                                        <th width="50" class="border-0 rounded-start-2 text-center">No</th>
                                        <th class="border-0">Tanggal</th>
                                        <th class="border-0 text-center">{{ getActiveSatuanKecil() }}</th>
                                        <th class="border-0 text-center">Predikat</th>
                                        <th class="border-0">Catatan</th>
                                        <th class="border-0 rounded-end-2">Guru Penyimak</th>
                                    </tr>
                                </thead>
                                <tbody class="border-top-0">
                                    <tr v-for="(h, idx) in filteredHistory" :key="h.id">
                                        <td class="text-center text-muted">{{ idx + 1 }}</td>
                                        <td>
                                            <div class="fw-semibold text-dark">{{ formatDate(h.tanggal) }}</div>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-secondary bg-opacity-10 text-dark border border-secondary border-opacity-25 px-2.5 py-1">
                                                {{ h.satuan_awal === h.satuan_akhir ? h.satuan_awal : h.satuan_awal + ' - ' + h.satuan_akhir }}
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <span v-if="h.predikat_nilai" class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-2.5 py-1">{{ h.predikat_nilai }}</span>
                                            <span v-else class="text-muted">-</span>
                                        </td>
                                        <td class="text-muted small">{{ h.catatan || '-' }}</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 28px; height: 28px;">
                                                    <i class="bi bi-person-fill small"></i>
                                                </div>
                                                <span class="fw-medium text-dark small">{{ h.nama_guru }}</span>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Mobile List in Modal (No Text Truncation / Overflow!) -->
                        <div class="mobile-modal-list" v-if="filteredHistory.length > 0">
                            <div v-for="(h, idx) in filteredHistory" :key="h.id" class="history-item-card">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div>
                                        <span class="badge bg-primary-subtle text-primary fw-bold me-1">#{{ idx + 1 }}</span>
                                        <span class="fw-bold text-dark small">{{ formatDate(h.tanggal) }}</span>
                                    </div>
                                    <span v-if="h.predikat_nilai" class="badge bg-success-subtle text-success fw-bold px-2.5 py-1">
                                        {{ h.predikat_nilai }}
                                    </span>
                                </div>

                                <div class="row g-2 small py-2 border-top border-light-subtle">
                                    <div class="col-6">
                                        <span class="text-muted d-block" style="font-size: 0.75rem;">Capaian {{ getActiveSatuanKecil() }}</span>
                                        <span class="badge bg-light text-dark border px-2 py-1 fw-bold">
                                            {{ h.satuan_awal === h.satuan_akhir ? h.satuan_awal : h.satuan_awal + ' - ' + h.satuan_akhir }}
                                        </span>
                                    </div>
                                    <div class="col-6 text-end">
                                        <span class="text-muted d-block" style="font-size: 0.75rem;">Guru Penyimak</span>
                                        <span class="fw-bold text-primary">
                                            <i class="bi bi-person-circle me-1"></i>{{ h.nama_guru }}
                                        </span>
                                    </div>
                                    <div class="col-12 mt-2 pt-1 border-top border-light-subtle" v-if="h.catatan">
                                        <span class="text-muted d-block" style="font-size: 0.75rem;">Catatan Guru:</span>
                                        <span class="text-secondary fst-italic">"{{ h.catatan }}"</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Empty State in Modal -->
                        <div v-if="filteredHistory.length === 0" class="text-center py-5">
                            <div class="text-muted mb-2 opacity-50"><i class="bi bi-book fs-1"></i></div>
                            <h6 class="fw-semibold text-dark">Belum ada riwayat setoran di bagian ini.</h6>
                            <p class="text-muted small mb-0">Setoran yang disimak oleh guru akan tercatat di sini.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<script src="<?= base_url('js/vue.global.prod.js') ?>"></script>
<script>
const { createApp } = Vue;

createApp({
    data() {
        return {
            hafalan: <?= json_encode($hafalan) ?>,
            jenisHafalan: <?= json_encode($jenis_hafalan ?? []) ?>,
            masterBagianByJenis: <?= json_encode($master_bagian_by_jenis ?? []) ?>,
            progress: <?= json_encode($progress ?? []) ?>,
            
            activeJenisId: null,
            currentHistoryBagian: {},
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
        getProgress(idBagian, maxHal) {
            let p = this.getDisetor(idBagian, maxHal);
            let m = Number(maxHal);
            if(m === 0) return 0;
            return Math.round((p / m) * 100);
        },
        formatDate(dateStr) {
            const date = new Date(dateStr);
            return date.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
        }
    }
}).mount('#app');
</script>

<?= view('layout/footer') ?>
