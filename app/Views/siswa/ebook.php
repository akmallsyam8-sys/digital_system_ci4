<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<style>
/* Modern E-Book styling */
.ebook-card {
    border: none;
    border-radius: 12px;
    overflow: hidden;
    transition: transform 0.25s ease, box-shadow 0.25s ease;
    background: #fff;
}
.ebook-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1) !important;
}
.ebook-cover-wrap {
    position: relative;
    width: 100%;
    height: 220px;
    background: #f1f5f9;
    overflow: hidden;
}
.ebook-cover-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}
.ebook-card:hover .ebook-cover-img {
    transform: scale(1.05);
}

@media (max-width: 767.98px) {
    .content-wrapper {
        padding: 10px 8px !important;
    }
    .ebook-cover-wrap {
        height: 160px;
    }
    .ebook-card .card-body {
        padding: 0.75rem !important;
    }
    .ebook-card h6 {
        font-size: 0.85rem !important;
        line-height: 1.3 !important;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        min-height: 2.2em;
    }
    .ebook-meta {
        font-size: 0.72rem !important;
    }
    .ebook-badge {
        font-size: 0.65rem !important;
        padding: 0.25rem 0.5rem !important;
    }
    .btn-baca {
        font-size: 0.75rem !important;
        padding: 0.35rem 0.5rem !important;
    }
}
</style>

<div class="content-wrapper" id="app">

    <!-- HEADER -->
    <div class="page-header-card">
        <div>
            <h4 class="mb-1"><i class="bi bi-journal-text me-2"></i>Koleksi E-Book</h4>
            <small>Baca buku digital dan literatur sekolah langsung dari perangkatmu.</small>
        </div>
        <div class="d-none d-sm-block">
            <span class="badge bg-white text-primary px-3 py-2 rounded-pill shadow-sm">
                <i class="bi bi-book me-1"></i> E-Perpustakaan
            </span>
        </div>
    </div>

    <!-- FILTER -->
    <div class="card border-0 shadow-sm mb-3 mb-md-4" style="border-radius: 12px;">
        <div class="card-body p-3">
            <div class="row g-2 g-md-3">
                <div class="col-12 col-md-4">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text"
                               v-model="filters.keyword"
                               class="form-control bg-light border-start-0"
                               placeholder="Cari judul atau penulis..." @input="queueFetch">
                    </div>
                </div>

                <div class="col-6 col-md-3">
                    <select v-model="filters.kategori"
                            class="form-select bg-light" @change="queueFetch">
                        <option value="">Semua Kategori</option>
                        <?php foreach (($kategori ?? []) as $k): ?>
                        <option value="<?= esc($k['id']) ?>">
                            <?= esc($k['nama_kategori']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-6 col-md-3">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="bi bi-calendar3 text-muted"></i></span>
                        <input type="number"
                               v-model="filters.tahun"
                               class="form-control bg-light border-start-0"
                               placeholder="Tahun" @input="queueFetch">
                    </div>
                </div>

                <div class="col-12 col-md-2">
                    <button class="btn btn-outline-danger w-100"
                            @click="resetFilter">
                        <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- EBOOK LIST CONTAINER -->
    <div class="row g-2 g-md-4" v-html="html"></div>

</div>

<script src="<?= base_url('js/vue.global.prod.js') ?>"></script>
<script>
const { createApp } = Vue;

createApp({
    data() {
        return {
            html: '',
            filters: {
                keyword: '',
                kategori: '',
                tahun: ''
            },
            debounceTimer: null,
            api: {
                data: '<?= base_url('siswa/ebook/ajax') ?>'
            }
        };
    },
    mounted() {
        this.fetchData();
    },
    methods: {
        async fetchData() {
            const params = new URLSearchParams();
            if (this.filters.keyword) params.append('keyword', this.filters.keyword);
            if (this.filters.kategori) params.append('kategori', this.filters.kategori);
            if (this.filters.tahun) params.append('tahun', this.filters.tahun);

            const res = await fetch(this.api.data + '?' + params.toString());
            this.html = await res.text();
        },
        queueFetch() {
            clearTimeout(this.debounceTimer);
            this.debounceTimer = setTimeout(() => {
                this.fetchData();
            }, 250);
        },
        resetFilter() {
            this.filters.keyword = '';
            this.filters.kategori = '';
            this.filters.tahun = '';
            this.fetchData();
        }
    }
}).mount('#app');
</script>

<?= view('layout/footer') ?>

