<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<div class="content-wrapper" id="app">

    <!-- PAGE HEADER -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h3 class="fw-bold m-0"><i class="bi bi-speedometer2 text-primary me-2"></i> Dashboard Admin</h3>
            <p class="text-muted mb-0">Ringkasan statistik dan aktivitas sistem secara real-time.</p>
        </div>
        <div class="d-flex align-items-center">
            <div v-if="loading" class="spinner-border spinner-border-sm text-primary me-2"></div>
            <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 py-2 px-3 rounded-pill">
                <i class="bi bi-shield-check me-1"></i> Administrator
            </span>
        </div>
    </div>

    <!-- STAT CARDS -->
    <div class="row g-4">

        <div class="col-12 col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 h-100 hover-lift" style="background: linear-gradient(135deg, #4f46e5 0%, #4338ca 100%); color: white;">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="flex-grow-1">
                        <h6 class="text-white-50 fw-semibold mb-2">Total Guru</h6>
                        <h2 class="fw-bold mb-0">{{ stats.guru }}</h2>
                    </div>
                    <div class="fs-1 text-white-50">
                        <i class="bi bi-person-badge-fill"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 h-100 hover-lift" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white;">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="flex-grow-1">
                        <h6 class="text-white-50 fw-semibold mb-2">Total Siswa</h6>
                        <h2 class="fw-bold mb-0">{{ stats.siswa }}</h2>
                    </div>
                    <div class="fs-1 text-white-50">
                        <i class="bi bi-people-fill"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 h-100 hover-lift" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white;">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="flex-grow-1">
                        <h6 class="text-white-50 fw-semibold mb-2">Total Buku</h6>
                        <h2 class="fw-bold mb-0">{{ stats.buku }}</h2>
                    </div>
                    <div class="fs-1 text-white-50">
                        <i class="bi bi-book-half"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 h-100 hover-lift" style="background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%); color: white;">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="flex-grow-1">
                        <h6 class="text-white-50 fw-semibold mb-2">Total PDF</h6>
                        <h2 class="fw-bold mb-0">{{ stats.pdf }}</h2>
                    </div>
                    <div class="fs-1 text-white-50">
                        <i class="bi bi-file-earmark-pdf"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <div class="row mt-4 g-4">
        <!-- LIVE FEED -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
                    <h5 class="fw-bold text-dark"><i class="bi bi-broadcast text-danger me-2"></i> Live Feed: Aktivitas Presensi Hari Ini</h5>
                </div>
                <div class="card-body px-4 pb-4 mt-3">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 text-nowrap">
                            <thead class="table-light">
                                <tr>
                                    <th class="border-0 rounded-start-2">Nama</th>
                                    <th class="border-0">Tipe</th>
                                    <th class="border-0">Jam Masuk</th>
                                    <th class="border-0 rounded-end-2">Status</th>
                                </tr>
                            </thead>
                            <tbody class="border-top-0">
                                <tr v-for="r in recent" :key="r.jam_masuk">
                                    <td>
                                        <div class="d-flex align-items-center fw-medium text-dark">
                                            <img v-if="r.gambar" :src="'<?= base_url('uploads') ?>/' + r.tipe.toLowerCase() + '/' + r.gambar" 
                                                 class="rounded-circle me-2 shadow-sm" style="width:35px; height:35px; object-fit:cover;">
                                            <i v-else class="bi bi-person-circle fs-3 me-2 text-muted"></i>
                                            {{ r.nama }}
                                        </div>
                                    </td>
                                    <td><span class="badge" :class="r.tipe === 'Guru' ? 'bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25' : 'bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25'">{{ r.tipe }}</span></td>
                                    <td class="text-muted">{{ r.jam_masuk }}</td>
                                    <td><span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25"><i class="bi bi-check-circle me-1"></i> Hadir</span></td>
                                </tr>
                                <tr v-if="recent.length === 0">
                                    <td colspan="4" class="text-center py-5">
                                        <div class="text-muted mb-2"><i class="bi bi-clock-history fs-1"></i></div>
                                        <h6 class="fw-semibold">Belum ada aktivitas presensi hari ini</h6>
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
            <div class="card border-0 shadow-sm rounded-4 h-100" style="background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4"><i class="bi bi-info-circle-fill text-info me-2"></i> Status Sistem</h5>
                    <ul class="list-unstyled mb-4">
                        <li class="d-flex align-items-center mb-3">
                            <div class="bg-success rounded-circle me-3" style="width: 12px; height: 12px; box-shadow: 0 0 10px rgba(25,135,84,0.5);"></div>
                            <span class="fw-medium text-dark">Sistem realtime aktif</span>
                        </li>
                        <li class="d-flex align-items-center mb-3">
                            <div class="bg-success rounded-circle me-3" style="width: 12px; height: 12px; box-shadow: 0 0 10px rgba(25,135,84,0.5);"></div>
                            <span class="fw-medium text-dark">Sinkronisasi RFID stabil</span>
                        </li>
                        <li class="d-flex align-items-center">
                            <div class="bg-primary rounded-circle me-3" style="width: 12px; height: 12px;"></div>
                            <span class="fw-medium text-dark">Auto-refresh tiap 10 detik</span>
                        </li>
                    </ul>
                    <div class="p-3 bg-white bg-opacity-50 rounded-3 border border-light">
                        <p class="small text-muted mb-0">
                            Dashboard Admin memantau aktivitas sistem dan presensi RFID secara otomatis secara seketika (*real-time*).
                        </p>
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


