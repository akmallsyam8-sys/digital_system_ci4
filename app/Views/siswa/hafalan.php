<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<div class="content-wrapper" id="app">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h3 class="fw-bold m-0"><i class="bi bi-book-half text-primary me-2"></i> Progress Hafalan</h3>
            <p class="text-muted mb-0">Pantau perkembangan capaian hafalanmu di sini.</p>
        </div>
    </div>

    <!-- TABS JENIS HAFALAN -->
    <ul class="nav nav-pills mb-4 border-bottom pb-2">
        <li class="nav-item me-2" v-for="(jenis, index) in jenisHafalan" :key="jenis.id">
            <a class="nav-link rounded-pill shadow-sm fw-medium" 
               :class="activeJenisId == jenis.id ? 'active btn-primary' : 'bg-white text-dark'" 
               href="#" @click.prevent="activeJenisId = jenis.id">
                <i class="bi bi-tags-fill me-1"></i> {{ jenis.nama_jenis }}
            </a>
        </li>
        <li v-if="jenisHafalan.length === 0" class="nav-item text-muted">Belum ada target hafalan untuk programmu.</li>
    </ul>

    <!-- DAFTAR BAGIAN & PROGRESS -->
    <div class="card border-0 shadow-sm rounded-4 mb-5" v-if="activeJenisId">
        <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
            <h5 class="fw-bold text-dark m-0"><i class="bi bi-bar-chart-fill text-primary me-2"></i> Capaian Hafalan ({{ getActiveJenisName() }})</h5>
        </div>
        <div class="card-body px-4 pb-4 mt-3">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 text-nowrap border">
                    <thead class="table-light">
                        <tr>
                            <th width="50" class="text-center">Urutan</th>
                            <th width="200">Bagian</th>
                            <th>Progress Hafalan</th>
                            <th width="120" class="text-center">Riwayat</th>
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
                            </td>
                            <td class="text-center">
                                <button class="btn btn-outline-secondary btn-sm rounded-3 shadow-sm bg-white" @click="showHistoryModal(bagian)" title="Lihat Riwayat">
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
                                        <span class="badge bg-secondary bg-opacity-10 text-dark border border-secondary border-opacity-25 px-2 py-1">
                                            {{ h.satuan_awal === h.satuan_akhir ? h.satuan_awal : h.satuan_awal + ' - ' + h.satuan_akhir }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <span v-if="h.predikat_nilai" class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-2 py-1">{{ h.predikat_nilai }}</span>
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


