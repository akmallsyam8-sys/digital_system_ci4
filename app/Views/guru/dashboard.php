<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<div class="content-wrapper" id="app">

    <!-- PAGE HEADER -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <h4 class="fw-bold">Dashboard Guru</h4>
        <span class="badge bg-info text-dark">
            <i class="bi bi-person-badge-fill"></i> Guru
        </span>
    </div>

    <!-- STAT CARDS -->
    <div class="row g-3">

        <div class="col-12 col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <small class="text-muted">Kelas Diampu</small>
                        <h4 class="fw-bold text-primary mb-0"><?= esc($kelasDiampu) ?></h4>
                    </div>
                    <i class="bi bi-building fs-2 text-primary"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <small class="text-muted">Total Siswa</small>
                        <h4 class="fw-bold text-success mb-0"><?= esc($totalSiswa) ?></h4>
                    </div>
                    <i class="bi bi-people-fill fs-2 text-success"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <small class="text-muted">Materi Aktif</small>
                        <h4 class="fw-bold text-warning mb-0"><?= esc($materiAktif) ?></h4>
                    </div>
                    <i class="bi bi-journal-bookmark-fill fs-2 text-warning"></i>
                </div>
            </div>
        </div>

    </div>

    <!-- INFO BOX -->
    <div class="card border-0 shadow-sm mt-4">
        <div class="card-body">
            <h6 class="fw-semibold mb-2">Informasi</h6>
            <p class="mb-0">
                Selamat datang di panel guru. Anda dapat mengelola nilai,
                absensi, dan materi pembelajaran melalui menu di sebelah kiri.
            </p>
        </div>
    </div>

    <!-- DAFTAR E-BOOK -->
    <div class="card border-0 shadow-sm mt-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                <h5 class="fw-bold mb-0">Daftar E-Book</h5>
            </div>

            <div class="row g-2 mb-3">
                <div class="col-md-5">
                    <input type="text" class="form-control" placeholder="Cari judul e-book..."
                           v-model="filters.keyword" @input="queueFetch">
                </div>
                <div class="col-md-4">
                    <select class="form-control" v-model="filters.kategori" @change="queueFetch">
                        <option value="">-- Semua Kategori --</option>
                        <option v-for="k in kategori" :key="k.id" :value="k.id">
                            {{ k.nama_kategori }}
                        </option>
                    </select>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-6 col-md-3" v-for="b in buku" :key="b.id">
                    <div class="card h-100 shadow-sm border-0">
                        <img v-if="b.cover" :src="baseUrl + 'uploads/ebook/cover/' + b.cover"
                             class="card-img-top" style="height:160px;object-fit:cover;">
                        <div v-else class="bg-light d-flex align-items-center justify-content-center"
                             style="height:160px;">
                            <span class="text-muted">No Image</span>
                        </div>
                        <div class="card-body">
                            <h6 class="fw-bold mb-1">{{ b.judul }}</h6>
                            <small class="text-muted">{{ b.nama_kategori || 'Umum' }}</small>
                            <div class="mt-2">
                                <button class="btn btn-outline-primary btn-sm"
                                        @click="openRead(b.id)">
                                    <i class="bi bi-book"></i> Baca
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div v-if="buku.length === 0" class="text-center text-muted">
                    Tidak ada buku ditemukan.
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

