<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<style>
/* Modern styling untuk Dokumen PDF */
.pdf-table th {
    font-size: 0.85rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    background-color: #f8fafc;
    color: #475569;
    font-weight: 700;
}
.pdf-table td {
    vertical-align: middle;
}
.pdf-icon-badge {
    width: 38px;
    height: 38px;
    border-radius: 8px;
    background: rgba(239, 68, 68, 0.1);
    color: #dc3545;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
    flex-shrink: 0;
}

@media (max-width: 767.98px) {
    .content-wrapper {
        padding: 10px 8px !important;
    }
    .pdf-table th, .pdf-table td {
        padding: 0.65rem 0.5rem !important;
        font-size: 0.82rem !important;
    }
    .pdf-icon-badge {
        width: 32px;
        height: 32px;
        font-size: 1.1rem;
    }
    .btn-baca-pdf {
        padding: 0.35rem 0.65rem !important;
        font-size: 0.78rem !important;
    }
}
</style>

<div class="content-wrapper" id="app">

    <!-- HEADER -->
    <div class="page-header-card">
        <div>
            <h4 class="mb-1"><i class="bi bi-file-earmark-pdf-fill me-2 text-warning"></i>Dokumen PDF</h4>
            <small>Unduh atau baca modul, lembar kerja, dan dokumen materi belajar.</small>
        </div>
        <div class="d-none d-sm-block">
            <span class="badge bg-white text-danger px-3 py-2 rounded-pill shadow-sm">
                <i class="bi bi-file-earmark-arrow-down me-1"></i> E-Dokumen
            </span>
        </div>
    </div>

    <!-- FILTER -->
    <div class="card border-0 shadow-sm mb-3 mb-md-4" style="border-radius: 12px;">
        <div class="card-body p-3">
            <div class="row g-2 g-md-3">
                <div class="col-12 col-md-5">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text"
                               v-model="filters.keyword"
                               class="form-control bg-light border-start-0"
                               placeholder="Cari judul dokumen PDF..." @input="queueFetch">
                    </div>
                </div>

                <div class="col-8 col-md-5">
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

                <div class="col-4 col-md-2">
                    <button class="btn btn-outline-danger w-100"
                            @click="resetFilter">
                        <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- TABLE -->
    <div class="card border-0 shadow-sm" style="border-radius: 12px; overflow: hidden;">
        <div class="card-body p-0 table-responsive">
            <table class="table table-hover align-middle mb-0 pdf-table">
                <thead>
                    <tr>
                        <th class="ps-3 ps-md-4">Judul Dokumen</th>
                        <th class="d-none d-sm-table-cell">Kategori</th>
                        <th>Ukuran</th>
                        <th class="text-center" width="110">Aksi</th>
                    </tr>
                </thead>
                <tbody v-html="html"></tbody>
            </table>
        </div>
    </div>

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
                kategori: ''
            },
            debounceTimer: null,
            api: {
                data: '<?= base_url('siswa/pdf/ajax') ?>'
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
            this.fetchData();
        }
    }
}).mount('#app');
</script>

<?= view('layout/footer') ?>

