<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<div class="content-wrapper" id="app">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h3 class="fw-bold m-0"><i class="bi bi-book text-primary me-2"></i> Setor Hafalan</h3>
            <p class="text-muted mb-0">Pilih siswa untuk menginput atau melihat riwayat hafalan.</p>
        </div>
    </div>

    <!-- SEARCH & FILTER -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 glass-panel">
        <div class="card-body p-4">
            <div class="row g-3">
                <div class="col-md-4">
                    <select v-model="filters.id_program" class="form-select" @change="queueFetch">
                        <option value="">Semua Program</option>
                        <?php foreach ($program as $p): ?>
                            <option value="<?= $p['id'] ?>"><?= esc($p['nama_program']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <select v-model="filters.id_kelas" class="form-select" @change="queueFetch">
                        <option value="">Semua Kelas</option>
                        <option v-for="k in filteredFilterKelas" :key="k.id" :value="k.id">{{ k.nama_kelas }}</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" v-model="filters.keyword" class="form-control border-start-0 ps-0" placeholder="Cari nama atau NIS..." @input="queueFetch">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mb-5">
        <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
            <h5 class="fw-bold text-dark"><i class="bi bi-people text-primary me-2"></i> Daftar Siswa</h5>
        </div>
        <div class="card-body px-4 pb-4 mt-2">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 text-nowrap">
                    <thead class="table-light">
                        <tr>
                            <th width="50" class="border-0 rounded-start-2 text-center">No</th>
                            <th class="border-0">Siswa</th>
                            <th class="border-0">NIS</th>
                            <th class="border-0">Kelas</th>
                            <th class="border-0">Program</th>
                            <th width="150" class="border-0 rounded-end-2 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="border-top-0">
                        <tr v-for="(s, idx) in rows" :key="s.id">
                            <td class="text-center text-muted">{{ idx + 1 }}</td>
                            <td>
                                <div class="d-flex align-items-center fw-semibold text-dark">
                                    <img v-if="s.gambar" :src="'<?= base_url('uploads/siswa') ?>/' + s.gambar" 
                                         class="rounded-circle me-3 shadow-sm" style="width:40px; height:40px; object-fit:cover;">
                                    <i v-else class="bi bi-person-circle text-muted me-3" style="font-size: 40px;"></i>
                                    {{ s.nama }}
                                </div>
                            </td>
                            <td class="text-muted fw-medium">{{ s.nis }}</td>
                            <td><span class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-25">{{ s.kelas || '-' }}</span></td>
                            <td><span class="badge bg-secondary">{{ s.nama_program || '-' }}</span></td>
                            <td class="text-center">
                                <a :href="'<?= base_url('guru/hafalan/detail') ?>/' + s.id" class="btn btn-primary btn-sm rounded-3 fw-medium">
                                    <i class="bi bi-arrow-right-circle me-1"></i> Pilih
                                </a>
                            </td>
                        </tr>
                        <tr v-if="rows.length === 0">
                            <td colspan="6" class="text-center py-5">
                                <div class="text-muted mb-2"><i class="bi bi-search fs-1"></i></div>
                                <h6 class="fw-semibold">Tidak ada siswa ditemukan</h6>
                            </td>
                        </tr>
                    </tbody>
                </table>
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
            rows: [],
            filters: {
                keyword: '',
                id_kelas: '',
                id_program: '<?= isset($_GET['program']) ? esc($_GET['program']) : '' ?>'
            },
            debounceTimer: null,
            allKelas: <?= json_encode($kelas) ?>,
            api: {
                data: '<?= base_url('guru/hafalan/data_siswa') ?>',
            }
        };
    },
    mounted() {
        this.fetchSiswa();
    },
    computed: {
        filteredFilterKelas() {
            if (!this.filters.id_program) {
                return this.allKelas;
            }
            return this.allKelas.filter(k => k.id_program == this.filters.id_program);
        }
    },
    watch: {
        'filters.id_program': function(newVal, oldVal) {
            if (this.filters.id_kelas) {
                const isValid = this.filteredFilterKelas.some(k => k.id == this.filters.id_kelas);
                if (!isValid) {
                    this.filters.id_kelas = '';
                }
            }
            this.queueFetch();
        }
    },
    methods: {
        async fetchSiswa() {
            const params = new URLSearchParams();
            if (this.filters.keyword) params.append('keyword', this.filters.keyword);
            if (this.filters.id_kelas) params.append('id_kelas', this.filters.id_kelas);
            if (this.filters.id_program) params.append('id_program', this.filters.id_program);

            const res = await fetch(this.api.data + '?' + params.toString());
            const data = await res.json();
            this.rows = data.data || [];
        },
        queueFetch() {
            clearTimeout(this.debounceTimer);
            this.debounceTimer = setTimeout(() => {
                this.fetchSiswa();
            }, 250);
        }
    }
}).mount('#app');
</script>

<?= view('layout/footer') ?>


