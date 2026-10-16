<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<style>
@media (max-width: 767.98px) {
    .content-wrapper {
        padding: 10px 8px !important;
    }
}
.stat-card-modern {
    border-radius: 1.25rem;
    transition: transform 0.25s ease, box-shadow 0.25s ease;
}
.stat-card-modern:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 24px rgba(0,0,0,0.08) !important;
}
</style>

<div class="content-wrapper" id="app">

    <!-- PAGE HEADER -->
    <div class="page-header-card mb-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <span class="badge bg-black bg-opacity-20 text-white rounded-pill px-3 py-2 mb-2">
                    <i class="bi bi-shield-check me-1"></i> Administrator Panel
                </span>
                <h3 class="page-title text-white mb-2">Dashboard Admin</h3>
                <p class="page-subtitle text-white-50 mb-0">Ringkasan statistik pengguna, data akademik, dan aktivitas sistem secara real-time.</p>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0 d-flex align-items-center justify-content-md-end gap-2">
                <div v-if="loading" class="spinner-border spinner-border-sm text-white me-1"></div>
                <span class="badge bg-white text-primary rounded-pill px-3 py-2 fw-semibold shadow-sm">
                    <i class="bi bi-circle-fill text-success me-1 small"></i> Sistem Aktif
                </span>
            </div>
        </div>
    </div>

    <div class="px-2 px-md-4">
        <!-- STAT CARDS -->
        <div class="row g-2 g-md-4">

            <div class="col-6 col-lg-3">
                <div class="card border-0 shadow-sm stat-card-modern h-100 bg-white">
                    <div class="card-body p-3 p-md-4 d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-muted small fw-semibold d-block mb-1">Total Guru</span>
                            <h3 class="fw-bold mb-0 text-dark">{{ stats.guru }}</h3>
                            <small class="text-primary fw-medium" style="font-size: 0.75rem;">Tenaga Pendidik</small>
                        </div>
                        <div class="bg-indigo bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; background: rgba(79, 70, 229, 0.1);">
                            <i class="bi bi-person-badge-fill fs-4 text-primary"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="card border-0 shadow-sm stat-card-modern h-100 bg-white">
                    <div class="card-body p-3 p-md-4 d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-muted small fw-semibold d-block mb-1">Total Siswa</span>
                            <h3 class="fw-bold mb-0 text-dark">{{ stats.siswa }}</h3>
                            <small class="text-success fw-medium" style="font-size: 0.75rem;">Santri Aktif</small>
                        </div>
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; background: rgba(16, 185, 129, 0.1);">
                            <i class="bi bi-people-fill fs-4 text-success"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="card border-0 shadow-sm stat-card-modern h-100 bg-white">
                    <div class="card-body p-3 p-md-4 d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-muted small fw-semibold d-block mb-1">Total Buku</span>
                            <h3 class="fw-bold mb-0 text-dark">{{ stats.buku }}</h3>
                            <small class="text-warning fw-medium" style="font-size: 0.75rem;">Koleksi Fisik</small>
                        </div>
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; background: rgba(245, 158, 11, 0.1);">
                            <i class="bi bi-book-half fs-4 text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="card border-0 shadow-sm stat-card-modern h-100 bg-white">
                    <div class="card-body p-3 p-md-4 d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-muted small fw-semibold d-block mb-1">Total PDF</span>
                            <h3 class="fw-bold mb-0 text-dark">{{ stats.pdf }}</h3>
                            <small class="text-info fw-medium" style="font-size: 0.75rem;">Digital Library</small>
                        </div>
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; background: rgba(14, 165, 233, 0.1);">
                            <i class="bi bi-file-earmark-pdf-fill fs-4 text-info"></i>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <div class="row mt-3 mt-md-4 g-3 g-md-4 mb-4">
            <!-- LIVE FEED -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 bg-white h-100">
                    <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-3 px-md-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <h5 class="fw-bold text-dark m-0"><i class="bi bi-broadcast text-danger me-2"></i> Live Feed: Aktivitas Presensi Hari Ini</h5>
                        <span class="badge bg-light text-muted border small"><i class="bi bi-arrow-repeat me-1"></i> Auto-refresh 10s</span>
                    </div>
                    <div class="card-body px-3 px-md-4 pb-4 mt-2">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0 text-nowrap">
                                <thead class="table-light">
                                    <tr>
                                        <th class="border-0 rounded-start-2">Nama</th>
                                        <th class="border-0">Tipe</th>
                                        <th class="border-0">Jam Masuk</th>
                                        <th class="border-0 rounded-end-2 text-center">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="border-top-0">
                                    <tr v-for="r in recent" :key="r.jam_masuk">
                                        <td>
                                            <div class="d-flex align-items-center fw-medium text-dark">
                                                <img v-if="r.gambar" :src="'<?= base_url('uploads') ?>/' + r.tipe.toLowerCase() + '/' + r.gambar" 
                                                     class="rounded-circle me-2 shadow-sm" style="width:36px; height:36px; object-fit:cover;">
                                                <i v-else class="bi bi-person-circle fs-3 me-2 text-muted"></i>
                                                {{ r.nama }}
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge rounded-pill px-3 py-1" :class="r.tipe === 'Guru' ? 'bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25' : 'bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25'">
                                                {{ r.tipe }}
                                            </span>
                                        </td>
                                        <td class="text-muted"><i class="bi bi-clock me-1"></i> {{ r.jam_masuk }}</td>
                                        <td class="text-center">
                                            <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill px-3 py-1">
                                                <i class="bi bi-check-circle me-1"></i> Hadir
                                            </span>
                                        </td>
                                    </tr>
                                    <tr v-if="recent.length === 0">
                                        <td colspan="4" class="text-center py-5">
                                            <div class="text-muted mb-2"><i class="bi bi-clock-history fs-1"></i></div>
                                            <h6 class="fw-semibold text-muted">Belum ada aktivitas presensi hari ini</h6>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- INFO -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-4 text-dark"><i class="bi bi-info-circle-fill text-primary me-2"></i> Status Sistem</h5>
                        <ul class="list-unstyled mb-4">
                            <li class="d-flex align-items-center mb-3 p-2 bg-light rounded-3">
                                <div class="bg-success rounded-circle me-3" style="width: 10px; height: 10px; box-shadow: 0 0 8px rgba(25,135,84,0.6);"></div>
                                <span class="fw-medium text-dark small">Sistem Realtime Aktif</span>
                            </li>
                            <li class="d-flex align-items-center mb-3 p-2 bg-light rounded-3">
                                <div class="bg-success rounded-circle me-3" style="width: 10px; height: 10px; box-shadow: 0 0 8px rgba(25,135,84,0.6);"></div>
                                <span class="fw-medium text-dark small">Sinkronisasi RFID Stabil</span>
                            </li>
                            <li class="d-flex align-items-center mb-3 p-2 bg-light rounded-3">
                                <div class="bg-primary rounded-circle me-3" style="width: 10px; height: 10px; box-shadow: 0 0 8px rgba(79,70,229,0.6);"></div>
                                <span class="fw-medium text-dark small">Auto-refresh tiap 10 detik</span>
                            </li>
                        </ul>
                        <div class="p-3 bg-light rounded-3 border">
                            <p class="small text-muted mb-0">
                                Dashboard Admin memantau aktivitas sistem dan presensi RFID secara otomatis dan seketika (*real-time*).
                            </p>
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
            loading: false,
            stats: { guru: 0, siswa: 0, buku: 0, pdf: 0 },
            recent: [],
            apiUrl: '<?= base_url('admin/dashboard/stats') ?>'
        };
    },
    mounted() {
        this.fetchData();
        setInterval(this.fetchData, 10000); // Polling setiap 10 detik
    },
    methods: {
        async fetchData() {
            this.loading = true;
            try {
                const res = await fetch(this.apiUrl);
                const data = await res.json();
                this.stats = data.stats;
                this.recent = data.recent;
            } catch (e) {
                console.error("Gagal refresh data", e);
            } finally {
                this.loading = false;
            }
        }
    }
}).mount('#app');
</script>

<style>
.card-stat { transition: transform 0.2s; }
.card-stat:hover { transform: translateY(-5px); }
</style>

<?= view('layout/footer') ?>


