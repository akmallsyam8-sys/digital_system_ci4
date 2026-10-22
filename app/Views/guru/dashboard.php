<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<style>
@media (max-width: 767.98px) {
    .content-wrapper {
        padding: 10px 8px !important;
    }
}
.stat-card-modern {
    background: #fff;
    border-radius: 16px;
    padding: 1.25rem;
    box-shadow: 0 4px 15px rgba(0,0,0,0.03);
    border: 1px solid rgba(0,0,0,0.05);
    transition: all 0.3s ease;
    height: 100%;
    position: relative;
    overflow: hidden;
}
.stat-card-modern:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.07);
}
.stat-icon-wrapper {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.3rem;
}
.quick-action-card {
    background: #fff;
    border-radius: 16px;
    padding: 1rem 1.25rem;
    border: 1px solid rgba(0,0,0,0.05);
    transition: all 0.25s ease;
    text-decoration: none;
    color: inherit;
    display: flex;
    align-items: center;
    gap: 12px;
}
.quick-action-card:hover {
    background: #f8fafc;
    border-color: #4f46e5;
    transform: translateY(-2px);
    color: #4f46e5;
}
.quick-action-icon {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
    flex-shrink: 0;
}
</style>

<div class="content-wrapper" id="app">
    <div class="page-header-card">
        <div>
            <h3 class="m-0"><i class="bi bi-person-workspace me-2"></i> Dashboard Guru</h3>
            <p>Selamat datang di panel pengajar. Kelola pembelajaran, presensi, dan penilaian siswa.</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-white text-primary rounded-pill px-3 py-2 fw-semibold shadow-sm">
                <i class="bi bi-person-badge-fill me-1"></i> Pengajar Aktif
            </span>
        </div>
    </div>

    <div class="px-2 px-md-4">
        <!-- STAT CARDS (2x2 on mobile) -->
        <div class="row g-2 g-md-3 mb-4">
            <div class="col-6 col-lg-3">
                <div class="stat-card-modern">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted small fw-semibold">Kelas Diampu</span>
                        <div class="stat-icon-wrapper bg-primary bg-opacity-10 text-primary">
                            <i class="bi bi-building"></i>
                        </div>
                    </div>
                    <h3 class="fw-bold mb-0 text-dark"><?= esc($kelasDiampu) ?></h3>
                    <small class="text-muted" style="font-size: 0.75rem;">Kelas aktif diajar</small>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="stat-card-modern">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted small fw-semibold">Total Siswa</span>
                        <div class="stat-icon-wrapper bg-success bg-opacity-10 text-success">
                            <i class="bi bi-people-fill"></i>
                        </div>
                    </div>
                    <h3 class="fw-bold mb-0 text-dark"><?= esc($totalSiswa) ?></h3>
                    <small class="text-muted" style="font-size: 0.75rem;">Siswa bimbingan</small>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="stat-card-modern">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted small fw-semibold">Materi Belajar</span>
                        <div class="stat-icon-wrapper bg-warning bg-opacity-10 text-warning">
                            <i class="bi bi-journal-bookmark-fill"></i>
                        </div>
                    </div>
                    <h3 class="fw-bold mb-0 text-dark"><?= esc($materiAktif) ?></h3>
                    <small class="text-muted" style="font-size: 0.75rem;">Materi pembelajaran</small>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="stat-card-modern">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted small fw-semibold">Tugas & Ujian</span>
                        <div class="stat-icon-wrapper bg-info bg-opacity-10 text-info">
                            <i class="bi bi-card-checklist"></i>
                        </div>
                    </div>
                    <h3 class="fw-bold mb-0 text-dark"><?= esc($tugasAktif + $ujianAktif) ?></h3>
                    <small class="text-muted" style="font-size: 0.75rem;"><?= esc($tugasAktif) ?> Tugas &bull; <?= esc($ujianAktif) ?> Ujian</small>
                </div>
            </div>
        </div>

        <!-- QUICK ACTIONS -->
        <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
            <div class="card-header bg-white border-bottom-0 pt-3 pt-md-4 pb-0 px-3 px-md-4">
                <h5 class="fw-bold text-dark mb-0"><i class="bi bi-grid-fill text-primary me-2"></i> Menu Aksi Cepat</h5>
            </div>
            <div class="card-body p-3 p-md-4">
                <div class="row g-2 g-md-3">
                    <div class="col-6 col-md-4 col-lg-2">
                        <a href="<?= base_url('guru/absensi') ?>" class="quick-action-card shadow-sm">
                            <div class="quick-action-icon bg-primary bg-opacity-10 text-primary">
                                <i class="bi bi-person-check-fill"></i>
                            </div>
                            <div>
                                <div class="fw-bold small text-dark">Presensi</div>
                                <span class="text-muted" style="font-size: 0.75rem;">Absensi harian</span>
                            </div>
                        </a>
                    </div>
                    <div class="col-6 col-md-4 col-lg-2">
                        <a href="<?= base_url('guru/absensi/rekap') ?>" class="quick-action-card shadow-sm">
                            <div class="quick-action-icon bg-info bg-opacity-10 text-info">
                                <i class="bi bi-journal-check"></i>
                            </div>
                            <div>
                                <div class="fw-bold small text-dark">Rekap Absen</div>
                                <span class="text-muted" style="font-size: 0.75rem;">Rekap santri</span>
                            </div>
                        </a>
                    </div>
                    <div class="col-6 col-md-4 col-lg-2">
                        <a href="<?= base_url('guru/nilai') ?>" class="quick-action-card shadow-sm">
                            <div class="quick-action-icon bg-success bg-opacity-10 text-success">
                                <i class="bi bi-pencil-square"></i>
                            </div>
                            <div>
                                <div class="fw-bold small text-dark">Input Nilai</div>
                                <span class="text-muted" style="font-size: 0.75rem;">Nilai siswa</span>
                            </div>
                        </a>
                    </div>
                    <div class="col-6 col-md-4 col-lg-2">
                        <a href="<?= base_url('guru/materi') ?>" class="quick-action-card shadow-sm">
                            <div class="quick-action-icon bg-warning bg-opacity-10 text-warning">
                                <i class="bi bi-book-half"></i>
                            </div>
                            <div>
                                <div class="fw-bold small text-dark">Materi</div>
                                <span class="text-muted" style="font-size: 0.75rem;">Bahan ajar</span>
                            </div>
                        </a>
                    </div>
                    <div class="col-6 col-md-4 col-lg-2">
                        <a href="<?= base_url('guru/tugas') ?>" class="quick-action-card shadow-sm">
                            <div class="quick-action-icon bg-danger bg-opacity-10 text-danger">
                                <i class="bi bi-clipboard-check"></i>
                            </div>
                            <div>
                                <div class="fw-bold small text-dark">Tugas Siswa</div>
                                <span class="text-muted" style="font-size: 0.75rem;">Penugasan</span>
                            </div>
                        </a>
                    </div>
                    <div class="col-6 col-md-4 col-lg-2">
                        <a href="<?= base_url('guru/ujian') ?>" class="quick-action-card shadow-sm">
                            <div class="quick-action-icon bg-secondary bg-opacity-10 text-secondary">
                                <i class="bi bi-card-checklist"></i>
                            </div>
                            <div>
                                <div class="fw-bold small text-dark">Ujian Online</div>
                                <span class="text-muted" style="font-size: 0.75rem;">CBT Ujian</span>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- DAFTAR E-BOOK -->
        <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
            <div class="card-body p-3 p-md-4">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                    <h5 class="fw-bold mb-0 text-dark"><i class="bi bi-journal-richtext text-primary me-2"></i> Perpustakaan Digital / E-Book</h5>
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-12 col-md-6">
                        <input type="text" class="form-control rounded-pill border-1" placeholder="Cari judul e-book..."
                               v-model="filters.keyword" @input="queueFetch">
                    </div>
                    <div class="col-12 col-md-6">
                        <select class="form-select rounded-pill border-1" v-model="filters.kategori" @change="queueFetch">
                            <option value="">-- Semua Kategori --</option>
                            <option v-for="k in kategori" :key="k.id" :value="k.id">
                                {{ k.nama_kategori }}
                            </option>
                        </select>
                    </div>
                </div>

                <div class="row g-2 g-md-3">
                    <div class="col-6 col-md-3" v-for="b in buku" :key="b.id">
                        <div class="card h-100 shadow-sm border-0 rounded-4 overflow-hidden">
                            <img v-if="b.cover" :src="baseUrl + 'uploads/ebook/cover/' + b.cover"
                                 class="card-img-top" style="height:160px;object-fit:cover;">
                            <div v-else class="bg-light d-flex align-items-center justify-content-center"
                                 style="height:160px;">
                                <i class="bi bi-book fs-1 text-muted"></i>
                            </div>
                            <div class="card-body p-3 d-flex flex-column justify-content-between">
                                <div>
                                    <h6 class="fw-bold mb-1 text-truncate" :title="b.judul">{{ b.judul }}</h6>
                                    <span class="badge bg-light text-muted border small mb-2">{{ b.nama_kategori || 'Umum' }}</span>
                                </div>
                                <div class="mt-2">
                                    <button class="btn btn-outline-primary btn-sm rounded-pill w-100 fw-semibold"
                                            @click="openRead(b.id)">
                                        <i class="bi bi-book-half me-1"></i> Baca
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div v-if="buku.length === 0" class="col-12 text-center text-muted py-5">
                        <i class="bi bi-journal-x fs-1 d-block mb-2 text-muted"></i>
                        Tidak ada e-book ditemukan.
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
            baseUrl: '<?= base_url('/') ?>',
            buku: [],
            kategori: [],
            filters: {
                keyword: '',
                kategori: ''
            },
            debounceTimer: null,
            api: {
                books: '<?= base_url('guru/books') ?>',
                categories: '<?= base_url('guru/book-categories') ?>',
                read: '<?= base_url('guru/ebook/read') ?>'
            }
        };
    },
    mounted() {
        this.fetchKategori();
        this.fetchBuku();
    },
    methods: {
        async fetchKategori() {
            const res = await fetch(this.api.categories);
            const data = await res.json();
            this.kategori = data.data || [];
        },
        async fetchBuku() {
            const params = new URLSearchParams();
            if (this.filters.keyword) params.append('keyword', this.filters.keyword);
            if (this.filters.kategori) params.append('kategori', this.filters.kategori);

            const res = await fetch(this.api.books + '?' + params.toString());
            const data = await res.json();
            this.buku = data.data || [];
        },
        queueFetch() {
            clearTimeout(this.debounceTimer);
            this.debounceTimer = setTimeout(() => {
                this.fetchBuku();
            }, 250);
        },
        openRead(id) {
            window.open(this.api.read + '?id=' + id, '_blank');
        }
    }
}).mount('#app');
</script>

<?= view('layout/footer') ?>

