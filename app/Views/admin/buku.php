<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<div class="content-wrapper" id="app">

    <!-- ================= HEADER ================= -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h3 class="fw-bold m-0"><i class="bi bi-book-half text-primary me-2"></i> Manajemen Buku</h3>
            <p class="text-muted mb-0">Kelola kategori dan data koleksi buku perpustakaan.</p>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-elegant-accent shadow-sm" @click="openKategoriAdd">
                <i class="bi bi-tags me-1"></i> + Kategori
            </button>
            <button class="btn btn-elegant shadow-sm" @click="openBukuAdd">
                <i class="bi bi-journal-plus me-1"></i> + Buku Baru
            </button>
        </div>
    </div>

    <!-- ================= TABEL KATEGORI ================= -->
    <div class="card border-0 shadow-sm rounded-4 mb-5">
        <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
            <h5 class="fw-bold text-dark"><i class="bi bi-tags-fill text-warning me-2"></i> Data Kategori</h5>
        </div>
        <div class="card-body px-4 pb-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 text-nowrap">
                    <thead class="table-light">
                        <tr>
                            <th class="border-0 rounded-start-2">Nama Kategori</th>
                            <th width="150" class="border-0 rounded-end-2 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="border-top-0">
                        <tr v-for="k in kategori" :key="k.id">
                            <td class="fw-medium text-dark">{{ k.nama_kategori }}</td>
                            <td class="text-center">
                                <button class="btn btn-light btn-sm rounded-circle me-2 shadow-sm text-primary" @click="openKategoriEdit(k)" title="Edit Kategori">
                                    <i class="bi bi-pencil-fill"></i>
                                </button>
                                <button class="btn btn-light btn-sm rounded-circle shadow-sm text-danger" @click="deleteKategori(k)" title="Hapus Kategori">
                                   <i class="bi bi-trash-fill"></i>
                                </button>
                            </td>
                        </tr>
                        <tr v-if="kategori.length === 0">
                            <td colspan="2" class="text-center text-muted py-4">Belum ada kategori terdaftar.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- ================= FILTER & PENCARIAN ================= -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 glass-panel">
        <div class="card-body p-4">
            <div class="row g-3 align-items-center">
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" v-model="filters.keyword" class="form-control border-start-0 ps-0" placeholder="Cari judul buku atau penulis..." @input="queueFetchBooks">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-bookmark"></i></span>
                        <select v-model="filters.kategori" class="form-select border-start-0 ps-0" @change="queueFetchBooks">
                            <option value="">Semua Kategori</option>
                            <option v-for="k in kategori" :value="k.id" :key="k.id">{{ k.nama_kategori }}</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-calendar3"></i></span>
                        <input type="number" v-model="filters.tahun" class="form-control border-start-0 ps-0" placeholder="Tahun Terbit" @input="queueFetchBooks">
                    </div>
                </div>
                <div class="col-md-2">
                    <button class="btn btn-outline-danger w-100 fw-medium rounded-3" @click="resetFilter">
                        <i class="bi bi-arrow-counterclockwise"></i> Reset
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- ================= TABEL BUKU ================= -->
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
            <h5 class="fw-bold text-dark"><i class="bi bi-journals text-primary me-2"></i> Daftar Koleksi Buku</h5>
        </div>
        <div class="card-body px-4 pb-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 text-nowrap">
                    <thead class="table-light">
                        <tr>
                            <th class="border-0 rounded-start-2">Cover</th>
                            <th class="border-0">Judul Buku</th>
                            <th class="border-0">Penulis</th>
                            <th class="border-0">Tahun</th>
                            <th class="border-0">Kategori</th>
                            <th width="150" class="border-0 rounded-end-2 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="border-top-0">
                        <tr v-for="b in buku" :key="b.id">
                            <td>
                                <img v-if="b.gambar" :src="'<?= base_url('uploads/buku') ?>/' + b.gambar"
                                     width="45" height="60" class="shadow-sm rounded-2" style="object-fit:cover;">
                                <div v-else class="bg-light rounded-2 d-flex align-items-center justify-content-center text-muted" style="width:45px; height:60px;">
                                    <i class="bi bi-image"></i>
                                </div>
                            </td>
                            <td class="fw-semibold text-dark">{{ b.judul }}</td>
                            <td class="text-muted">{{ b.penulis }}</td>
                            <td><span class="badge bg-light text-dark border">{{ b.tahun }}</span></td>
                            <td><span class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-25">{{ b.nama_kategori }}</span></td>
                            <td class="text-center">
                                <button class="btn btn-light btn-sm rounded-circle me-2 shadow-sm text-primary" @click="openBukuEdit(b)" title="Edit Buku">
                                    <i class="bi bi-pencil-fill"></i>
                                </button>
                                <button class="btn btn-light btn-sm rounded-circle shadow-sm text-danger" @click="deleteBuku(b)" title="Hapus Buku">
                                    <i class="bi bi-trash-fill"></i>
                                </button>
                            </td>
                        </tr>
                        <tr v-if="buku.length === 0">
                            <td colspan="6" class="text-center py-5">
                                <div class="text-muted mb-2"><i class="bi bi-journal-x fs-1"></i></div>
                                <h6 class="fw-semibold">Tidak ada buku yang ditemukan</h6>
                                <p class="small text-muted mb-0">Coba sesuaikan filter pencarian Anda.</p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- ================= MODAL KATEGORI ================= -->
    <div class="modal fade" id="modalKategori" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <form @submit.prevent="saveKategori">
                    <div class="modal-header border-bottom-0 pb-0 pt-4 px-4">
                        <h5 class="modal-title fw-bold">{{ kategoriForm.id ? 'Edit Kategori' : 'Tambah Kategori Baru' }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4">
                        <input type="hidden" v-model="kategoriForm.id">
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control rounded-3" id="namaKategori" v-model="kategoriForm.nama_kategori" placeholder="Nama Kategori" required>
                            <label for="namaKategori">Nama Kategori</label>
                        </div>
                    </div>
                    <div class="modal-footer border-top-0 px-4 pb-4 pt-0">
                        <button type="button" class="btn btn-light rounded-3 fw-medium" data-bs-dismiss="modal">Batal</button>
                        <button class="btn btn-elegant px-4 rounded-3">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ================= MODAL BUKU ================= -->
    <div class="modal fade" id="modalBuku" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <form @submit.prevent="saveBuku" enctype="multipart/form-data">
                    <div class="modal-header border-bottom-0 pb-0 pt-4 px-4">
                        <h5 class="modal-title fw-bold">{{ bukuForm.id ? 'Edit Buku' : 'Tambah Buku Baru' }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4">
                        <input type="hidden" v-model="bukuForm.id">
                        <div class="row g-3">
                            <div class="col-md-12">
                                <div class="form-floating">
                                    <input type="text" class="form-control rounded-3" id="judulBuku" v-model="bukuForm.judul" placeholder="Judul Buku" required>
                                    <label for="judulBuku">Judul Buku</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control rounded-3" id="penulisBuku" v-model="bukuForm.penulis" placeholder="Penulis">
                                    <label for="penulisBuku">Penulis</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="number" class="form-control rounded-3" id="tahunBuku" v-model="bukuForm.tahun" placeholder="Tahun">
                                    <label for="tahunBuku">Tahun Terbit</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <select class="form-select rounded-3" id="kategoriBuku" v-model="bukuForm.kategori_id" required>
                                        <option value="">Pilih Kategori</option>
                                        <option v-for="k in kategori" :value="k.id" :key="k.id">{{ k.nama_kategori }}</option>
                                    </select>
                                    <label for="kategoriBuku">Kategori Buku</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-control rounded-3 py-2 px-3 h-100 d-flex flex-column justify-content-center bg-light">
                                    <label class="form-label small fw-semibold text-muted mb-1">Cover Buku (Maks. 2MB)</label>
                                    <input type="file" class="form-control form-control-sm border-0 bg-transparent px-0" @change="onCoverChange">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-top-0 px-4 pb-4 pt-0">
                        <button type="button" class="btn btn-light rounded-3 fw-medium" data-bs-dismiss="modal">Batal</button>
                        <button class="btn btn-elegant px-4 rounded-3">Simpan Data</button>
                    </div>
                </form>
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
            kategori: [],
            buku: [],
            filters: {
                keyword: '',
                kategori: '',
                tahun: ''
            },
            kategoriForm: {
                id: '',
                nama_kategori: ''
            },
            bukuForm: {
                id: '',
                judul: '',
                penulis: '',
                tahun: '',
                kategori_id: '',
                gambar: null
            },
            alert: {
                message: '',
                type: 'alert-info'
            },
            debounceTimer: null
        };
    },
    mounted() {
        this.fetchKategori();
        this.fetchBuku();
    },
    methods: {
        showAlert(message, type = 'alert-info') {
            const icon = type.includes('danger') ? 'error' : (type.includes('success') ? 'success' : 'info');
            Swal.fire({
                icon: icon,
                title: icon === 'success' ? 'Berhasil' : (icon === 'error' ? 'Gagal' : 'Info'),
                text: message,
                timer: 2000,
                showConfirmButton: false
            });
        },
        openKategoriAdd() {
            this.kategoriForm.id = '';
            this.kategoriForm.nama_kategori = '';
            this.showModal('modalKategori');
        },
        openKategoriEdit(k) {
            this.kategoriForm.id = k.id;
            this.kategoriForm.nama_kategori = k.nama_kategori;
            this.showModal('modalKategori');
        },
        async saveKategori() {
            const form = new FormData();
            form.append('id', this.kategoriForm.id || '');
            form.append('nama_kategori', this.kategoriForm.nama_kategori || '');

            const res = await fetch('<?= base_url('admin/buku/kategori/save') ?>', {
                method: 'POST',
                body: form
            });
            const data = await res.json();
            if (!data.ok) {
                this.showAlert(data.message || 'Gagal menyimpan kategori.', 'alert-danger');
                return;
            }
            this.hideModal('modalKategori');
            this.fetchKategori();
            this.fetchBuku();
            this.showAlert('Kategori berhasil disimpan.', 'alert-success');
        },
        async deleteKategori(k) {
            Swal.fire({
                title: 'Hapus Kategori?',
                text: "Hapus kategori akan berdampak pada data buku di bawahnya!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then(async (result) => {
                if (result.isConfirmed) {
                    const form = new FormData();
                    form.append('id', k.id);

                    const res = await fetch('<?= base_url('admin/buku/kategori/delete') ?>', {
                        method: 'POST',
                        body: form
                    });
                    const data = await res.json();
                    if (!data.ok) {
                        this.showAlert(data.message || 'Gagal menghapus kategori.', 'alert-danger');
                        return;
                    }
                    this.fetchKategori();
                    this.fetchBuku();
                    this.showAlert('Kategori berhasil dihapus.', 'alert-success');
                }
            });
        },
        openBukuAdd() {
            this.bukuForm = { id: '', judul: '', penulis: '', tahun: '', kategori_id: '', gambar: null };
            this.showModal('modalBuku');
        },
        openBukuEdit(b) {
            this.bukuForm = {
                id: b.id,
                judul: b.judul || '',
                penulis: b.penulis || '',
                tahun: b.tahun || '',
                kategori_id: b.kategori_id || '',
                gambar: null
            };
            this.showModal('modalBuku');
        },
        onCoverChange(e) {
            const file = e.target.files[0] || null;
            this.bukuForm.gambar = file;
        },
        async saveBuku() {
            const form = new FormData();
            form.append('id', this.bukuForm.id || '');
            form.append('judul', this.bukuForm.judul || '');
            form.append('penulis', this.bukuForm.penulis || '');
            form.append('tahun', this.bukuForm.tahun || '');
            form.append('kategori_id', this.bukuForm.kategori_id || '');
            if (this.bukuForm.gambar) {
                form.append('gambar', this.bukuForm.gambar);
            }

            const res = await fetch('<?= base_url('admin/buku/save') ?>', {
                method: 'POST',
                body: form
            });
            const data = await res.json();
            if (!data.ok) {
                this.showAlert(data.message || 'Gagal menyimpan buku.', 'alert-danger');
                return;
            }
            this.hideModal('modalBuku');
            this.fetchBuku();
            this.showAlert('Buku berhasil disimpan.', 'alert-success');
        },
        async deleteBuku(b) {
            Swal.fire({
                title: 'Hapus Buku?',
                text: "Data buku akan dihapus permanen!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then(async (result) => {
                if (result.isConfirmed) {
                    const form = new FormData();
                    form.append('id', b.id);

                    const res = await fetch('<?= base_url('admin/buku/delete') ?>', {
                        method: 'POST',
                        body: form
                    });
                    const data = await res.json();
                    if (!data.ok) {
                        this.showAlert(data.message || 'Gagal menghapus buku.', 'alert-danger');
                        return;
                    }
                    this.fetchBuku();
                    this.showAlert('Buku berhasil dihapus.', 'alert-success');
                }
            });
        },
        async fetchKategori() {
            const res = await fetch('<?= base_url('admin/buku/kategori') ?>');
            const data = await res.json();
            this.kategori = data.data || [];
        },
        async fetchBuku() {
            const params = new URLSearchParams();
            if (this.filters.keyword) params.append('keyword', this.filters.keyword);
            if (this.filters.kategori) params.append('kategori', this.filters.kategori);
            if (this.filters.tahun) params.append('tahun', this.filters.tahun);

            const res = await fetch('<?= base_url('admin/buku/data') ?>?' + params.toString());
            const data = await res.json();
            this.buku = data.data || [];
        },
        queueFetchBooks() {
            clearTimeout(this.debounceTimer);
            this.debounceTimer = setTimeout(() => {
                this.fetchBuku();
            }, 250);
        },
        resetFilter() {
            this.filters.keyword = '';
            this.filters.kategori = '';
            this.filters.tahun = '';
            this.fetchBuku();
        },
        showModal(id) {
            const modalEl = document.getElementById(id);
            const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
            modal.show();
        },
        hideModal(id) {
            const modalEl = document.getElementById(id);
            const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
            modal.hide();
        }
    }
}).mount('#app');
</script>

<?= view('layout/footer') ?>


