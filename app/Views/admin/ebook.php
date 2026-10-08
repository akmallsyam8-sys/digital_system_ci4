<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<div class="content-wrapper" id="app">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h3 class="fw-bold m-0"><i class="bi bi-tablet-landscape text-primary me-2"></i> Manajemen E-Book</h3>
            <p class="text-muted mb-0">Kelola kategori dan data koleksi buku digital interaktif.</p>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-elegant-accent shadow-sm" @click="openKategoriAdd">
                <i class="bi bi-tags me-1"></i> + Kategori
            </button>
            <button class="btn btn-elegant shadow-sm" @click="openEbookAdd">
                <i class="bi bi-cloud-plus-fill me-1"></i> + E-Book Baru
            </button>
        </div>
    </div>

    <!-- SweetAlert notifications -->

    <!-- ================= TABEL KATEGORI ================= -->
    <div class="card border-0 shadow-sm rounded-4 mb-5">
        <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
            <h5 class="fw-bold text-dark"><i class="bi bi-tags-fill text-warning me-2"></i> Data Kategori E-Book</h5>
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

    <!-- ================= FILTER ================= -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 glass-panel">
        <div class="card-body p-4">
            <div class="row g-3 align-items-center">
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" v-model="filters.keyword" class="form-control border-start-0 ps-0" placeholder="Cari judul e-book..." @input="queueFetchEbook">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-bookmark"></i></span>
                        <select v-model="filters.kategori" class="form-select border-start-0 ps-0" @change="queueFetchEbook">
                            <option value="">Semua Kategori</option>
                            <option v-for="k in kategori" :value="k.id" :key="k.id">{{ k.nama_kategori }}</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-calendar3"></i></span>
                        <input type="number" v-model="filters.tahun" class="form-control border-start-0 ps-0" placeholder="Tahun Terbit" @input="queueFetchEbook">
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

    <!-- ================= TABEL EBOOK ================= -->
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
            <h5 class="fw-bold text-dark"><i class="bi bi-cloud-arrow-down-fill text-primary me-2"></i> Daftar Koleksi E-Book</h5>
        </div>
        <div class="card-body px-4 pb-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 text-nowrap">
                    <thead class="table-light">
                        <tr>
                            <th class="border-0 rounded-start-2">Cover</th>
                            <th class="border-0">Judul</th>
                            <th class="border-0">Penulis</th>
                            <th class="border-0">Tahun</th>
                            <th class="border-0">Kategori</th>
                            <th class="border-0 text-center">Ukuran</th>
                            <th width="150" class="border-0 rounded-end-2 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="border-top-0">
                        <tr v-for="e in ebook" :key="e.id">
                            <td>
                                <img v-if="e.cover" :src="baseUrl + 'uploads/ebook/cover/' + e.cover"
                                     width="45" height="60" class="shadow-sm rounded-2" style="object-fit:cover;">
                                <div v-else class="bg-light rounded-2 d-flex align-items-center justify-content-center text-muted" style="width:45px; height:60px;">
                                    <i class="bi bi-image"></i>
                                </div>
                            </td>
                            <td class="fw-semibold text-dark">{{ e.judul }}</td>
                            <td class="text-muted">{{ e.penulis }}</td>
                            <td><span class="badge bg-light text-dark border">{{ e.tahun }}</span></td>
                            <td><span class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-25">{{ e.nama_kategori }}</span></td>
                            <td class="text-center"><span class="badge bg-secondary bg-opacity-10 text-secondary border">{{ formatSize(e.ukuran_file) }}</span></td>
                            <td class="text-center">
                                <a :href="previewUrl(e.id)" target="_blank" class="btn btn-light btn-sm rounded-circle me-1 shadow-sm text-info" title="Preview">
                                    <i class="bi bi-eye-fill"></i>
                                </a>
                                <button class="btn btn-light btn-sm rounded-circle me-1 shadow-sm text-primary" @click="openEbookEdit(e)" title="Edit">
                                    <i class="bi bi-pencil-fill"></i>
                                </button>
                                <button class="btn btn-light btn-sm rounded-circle shadow-sm text-danger" @click="deleteEbook(e)" title="Hapus">
                                    <i class="bi bi-trash-fill"></i>
                                </button>
                            </td>
                        </tr>
                        <tr v-if="ebook.length === 0">
                            <td colspan="7" class="text-center py-5">
                                <div class="text-muted mb-2"><i class="bi bi-cloud-slash fs-1"></i></div>
                                <h6 class="fw-semibold">Tidak ada E-Book yang ditemukan</h6>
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
                            <input type="text" v-model="kategoriForm.nama_kategori" class="form-control rounded-3" id="kategoriEbook" placeholder="Nama Kategori" required>
                            <label for="kategoriEbook">Nama Kategori</label>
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

    <!-- ================= MODAL EBOOK ================= -->
    <div class="modal fade" id="modalEbook" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <form @submit.prevent="saveEbook" enctype="multipart/form-data">
                    <div class="modal-header border-bottom-0 pb-0 pt-4 px-4">
                        <h5 class="modal-title fw-bold">{{ ebookForm.id ? 'Edit E-Book' : 'Tambah E-Book Baru' }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4">
                        <input type="hidden" v-model="ebookForm.id">
                        <div class="row g-3">
                            <div class="col-md-12">
                                <div class="form-floating">
                                    <input type="text" v-model="ebookForm.judul" class="form-control rounded-3" id="ebookJudul" placeholder="Judul E-Book" required>
                                    <label for="ebookJudul">Judul E-Book</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" v-model="ebookForm.penulis" class="form-control rounded-3" id="ebookPenulis" placeholder="Penulis">
                                    <label for="ebookPenulis">Penulis</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="number" v-model="ebookForm.tahun" class="form-control rounded-3" id="ebookTahun" placeholder="Tahun">
                                    <label for="ebookTahun">Tahun Terbit</label>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-floating">
                                    <select v-model="ebookForm.kategori_id" class="form-select rounded-3" id="ebookKategori" required>
                                        <option value="">Pilih Kategori</option>
                                        <option v-for="k in kategori" :value="k.id" :key="k.id">{{ k.nama_kategori }}</option>
                                    </select>
                                    <label for="ebookKategori">Kategori E-Book</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-control rounded-3 py-2 px-3 h-100 bg-light">
                                    <label class="form-label small fw-semibold text-muted mb-1">Cover (Maks 2MB)</label>
                                    <input type="file" class="form-control form-control-sm border-0 bg-transparent px-0" @change="onCoverChange">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-control rounded-3 py-2 px-3 h-100 bg-info bg-opacity-10 border-info border-opacity-25">
                                    <label class="form-label small fw-semibold text-primary mb-1">File PDF (Maks 20MB)</label>
                                    <input type="file" class="form-control form-control-sm border-0 bg-transparent px-0 text-primary" @change="onPdfChange" :required="!ebookForm.id">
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
            baseUrl: '<?= base_url('/') ?>',
            kategori: [],
            ebook: [],
            filters: {
                keyword: '',
                kategori: '',
                tahun: ''
            },
            kategoriForm: {
                id: '',
                nama_kategori: ''
            },
            ebookForm: {
                id: '',
                judul: '',
                penulis: '',
                tahun: '',
                kategori_id: '',
                cover: null,
                file_pdf: null
            },
            alert: {
                message: '',
                type: 'alert-info'
            },
            debounceTimer: null,
            api: {
                data: '<?= base_url('admin/ebook/data') ?>',
                kategori: '<?= base_url('admin/ebook/kategori') ?>',
                kategoriSave: '<?= base_url('admin/ebook/kategori/save') ?>',
                kategoriDelete: '<?= base_url('admin/ebook/kategori/delete') ?>',
                save: '<?= base_url('admin/ebook/save') ?>',
                del: '<?= base_url('admin/ebook/delete') ?>',
                preview: '<?= base_url('admin/ebook/preview') ?>'
            }
        };
    },
    mounted() {
        this.fetchKategori();
        this.fetchEbook();
    },
    methods: {
        showAlert(message, type = 'alert-info') {
            const icon = type.includes('danger') ? 'error' : (type.includes('success') ? 'success' : 'info');
            Swal.fire({
                icon: icon,
                title: icon === 'success' ? 'Sukses' : (icon === 'error' ? 'Gagal' : 'Info'),
                text: message,
                timer: 2000,
                showConfirmButton: false
            });
        },
        formatSize(bytes) {
            if (!bytes) return '0 MB';
            return (bytes / 1024 / 1024).toFixed(2) + ' MB';
        },
        previewUrl(id) {
            return this.api.preview + '?id=' + id;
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

            const res = await fetch(this.api.kategoriSave, {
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
            this.fetchEbook();
            this.showAlert('Kategori berhasil disimpan.', 'alert-success');
        },
        async deleteKategori(k) {
            Swal.fire({
                title: 'Hapus Kategori E-Book?',
                text: "Menghapus kategori akan berdampak pada file e-book di bawahnya!",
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

                    const res = await fetch(this.api.kategoriDelete, {
                        method: 'POST',
                        body: form
                    });
                    const data = await res.json();
                    if (!data.ok) {
                        this.showAlert(data.message || 'Gagal menghapus kategori.', 'alert-danger');
                        return;
                    }
                    this.fetchKategori();
                    this.fetchEbook();
                    this.showAlert('Kategori e-book telah dihapus.', 'alert-success');
                }
            });
        },
        openEbookAdd() {
            this.ebookForm = { id: '', judul: '', penulis: '', tahun: '', kategori_id: '', cover: null, file_pdf: null };
            this.showModal('modalEbook');
        },
        openEbookEdit(e) {
            this.ebookForm = {
                id: e.id,
                judul: e.judul || '',
                penulis: e.penulis || '',
                tahun: e.tahun || '',
                kategori_id: e.kategori_id || '',
                cover: null,
                file_pdf: null
            };
            this.showModal('modalEbook');
        },
        onCoverChange(e) {
            this.ebookForm.cover = e.target.files[0] || null;
        },
        onPdfChange(e) {
            this.ebookForm.file_pdf = e.target.files[0] || null;
        },
        async saveEbook() {
            const form = new FormData();
            form.append('id', this.ebookForm.id || '');
            form.append('judul', this.ebookForm.judul || '');
            form.append('penulis', this.ebookForm.penulis || '');
            form.append('tahun', this.ebookForm.tahun || '');
            form.append('kategori_id', this.ebookForm.kategori_id || '');
            if (this.ebookForm.cover) {
                form.append('cover', this.ebookForm.cover);
            }
            if (this.ebookForm.file_pdf) {
                form.append('file_pdf', this.ebookForm.file_pdf);
            }

            const res = await fetch(this.api.save, {
                method: 'POST',
                body: form
            });
            const data = await res.json();
            if (!data.ok) {
                this.showAlert(data.message || 'Gagal menyimpan e-book.', 'alert-danger');
                return;
            }
            this.hideModal('modalEbook');
            this.fetchEbook();
            this.showAlert('E-book berhasil disimpan.', 'alert-success');
        },
        async deleteEbook(e) {
            Swal.fire({
                title: 'Hapus E-Book?',
                text: "File e-book akan dihapus secara permanen dari server!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then(async (result) => {
                if (result.isConfirmed) {
                    const form = new FormData();
                    form.append('id', e.id);

                    const res = await fetch(this.api.del, {
                        method: 'POST',
                        body: form
                    });
                    const data = await res.json();
                    if (!data.ok) {
                        this.showAlert(data.message || 'Gagal menghapus ebook.', 'alert-danger');
                        return;
                    }
                    this.fetchEbook();
                    this.showAlert('E-book telah berhasil dihapus.', 'alert-success');
                }
            });
        },
        async fetchKategori() {
            const res = await fetch(this.api.kategori);
            const data = await res.json();
            this.kategori = data.data || [];
        },
        async fetchEbook() {
            const params = new URLSearchParams();
            if (this.filters.keyword) params.append('keyword', this.filters.keyword);
            if (this.filters.kategori) params.append('kategori', this.filters.kategori);
            if (this.filters.tahun) params.append('tahun', this.filters.tahun);

            const res = await fetch(this.api.data + '?' + params.toString());
            const data = await res.json();
            this.ebook = data.data || [];
        },
        queueFetchEbook() {
            clearTimeout(this.debounceTimer);
            this.debounceTimer = setTimeout(() => {
                this.fetchEbook();
            }, 250);
        },
        resetFilter() {
            this.filters.keyword = '';
            this.filters.kategori = '';
            this.filters.tahun = '';
            this.fetchEbook();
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


