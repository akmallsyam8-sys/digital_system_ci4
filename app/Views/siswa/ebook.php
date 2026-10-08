<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<div class="content-wrapper" id="app">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <h4 class="fw-bold mb-0 text-gradient"><i class="bi bi-journal-text me-2 text-primary"></i>Koleksi E-Book</h4>
    </div>

    <!-- FILTER -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-md-4">
            <div class="input-group shadow-sm">
                <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                <input type="text"
                       v-model="filters.keyword"
                       class="form-control border-start-0"
                       placeholder="Cari judul e-book..." @input="queueFetch">
            </div>
        </div>

        <div class="col-12 col-md-3">
            <select v-model="filters.kategori"
                    class="form-select shadow-sm" @change="queueFetch">
                <option value="">-- Semua Kategori --</option>
                <?php foreach (($kategori ?? []) as $k): ?>
                <option value="<?= esc($k['id']) ?>">
                    <?= esc($k['nama_kategori']) ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-12 col-md-3">
            <div class="input-group shadow-sm">
                <span class="input-group-text bg-white border-end-0"><i class="bi bi-calendar3 text-muted"></i></span>
                <input type="number"
                       v-model="filters.tahun"
                       class="form-control border-start-0"
                       placeholder="Tahun" @input="queueFetch">
            </div>
        </div>

        <div class="col-12 col-md-2">
            <button class="btn btn-danger w-100 shadow-sm"
                    @click="resetFilter">
                <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
            </button>
        </div>
    </div>


<div class="card shadow-sm">
    <div class="card-body">
        <div class="row" v-html="html"></div>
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

