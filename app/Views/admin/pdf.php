<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<div class="content-wrapper" id="app">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h3 class="fw-bold m-0"><i class="bi bi-file-earmark-pdf-fill text-danger me-2"></i> Manajemen File PDF</h3>
            <p class="text-muted mb-0">Kelola kategori dan arsip dokumen PDF.</p>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-elegant-accent shadow-sm" @click="openKategoriAdd">
                <i class="bi bi-tags me-1"></i> + Kategori
            </button>
            <button class="btn btn-elegant shadow-sm" @click="openPdfAdd">
                <i class="bi bi-file-earmark-plus-fill me-1"></i> + File PDF Baru
            </button>
        </div>
    </div>

    <!-- SweetAlert integration -->

    <!-- ================= TABEL KATEGORI ================= -->
    <div class="card border-0 shadow-sm rounded-4 mb-5">
        <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
            <h5 class="fw-bold text-dark"><i class="bi bi-tags-fill text-warning me-2"></i> Data Kategori PDF</h5>
        </div>
        <div class="card-body px-4 pb-4 mt-2">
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

    <!-- ================= SEARCH + FILTER ================= -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 glass-panel">
        <div class="card-body p-4">
            <div class="row g-3 align-items-center">
                <div class="col-md-5">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" v-model="filters.keyword" class="form-control border-start-0 ps-0" placeholder="Cari judul dokumen PDF..." @input="queueFetchPdf">
                    </div>
                </div>
                <div class="col-md-5">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-bookmark"></i></span>
                        <select v-model="filters.kategori" class="form-select border-start-0 ps-0" @change="queueFetchPdf">
                            <option value="">Semua Kategori</option>
                            <option v-for="k in kategori" :value="k.id" :key="k.id">{{ k.nama_kategori }}</option>
                        </select>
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

    <!-- ================= TABEL PDF ================= -->
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
            <h5 class="fw-bold text-dark"><i class="bi bi-folder2-open text-primary me-2"></i> Daftar Dokumen PDF</h5>
        </div>
        <div class="card-body px-4 pb-4 mt-2">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 text-nowrap">
                    <thead class="table-light">
                        <tr>
                            <th class="border-0 rounded-start-2">Judul Dokumen</th>
                            <th class="border-0">Kategori</th>
                            <th class="border-0">Deskripsi Singkat</th>
                            <th class="border-0 text-center">Ukuran</th>
                            <th width="150" class="border-0 rounded-end-2 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="border-top-0">
                        <tr v-for="p in pdf" :key="p.id">
                            <td>
                                <div class="d-flex align-items-center fw-semibold text-dark">
                                    <i class="bi bi-filetype-pdf fs-2 text-danger me-3"></i>
                                    {{ p.judul }}
                                </div>
                            </td>
                            <td><span class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-25">{{ p.nama_kategori }}</span></td>
                            <td class="text-muted"><small>{{ p.deskripsi || '-' }}</small></td>
                            <td class="text-center"><span class="badge bg-secondary bg-opacity-10 text-secondary border">{{ formatSize(p.ukuran_file) }}</span></td>
                            <td class="text-center">
                                <a :href="previewUrl(p.id)" target="_blank" class="btn btn-light btn-sm rounded-circle me-1 shadow-sm text-info" title="Preview">
                                   <i class="bi bi-eye-fill"></i>
                                </a>
                                <button class="btn btn-light btn-sm rounded-circle me-1 shadow-sm text-primary" @click="openPdfEdit(p)" title="Edit">
                                    <i class="bi bi-pencil-fill"></i>
                                </button>
                                <button class="btn btn-light btn-sm rounded-circle shadow-sm text-danger" @click="deletePdf(p)" title="Hapus">
                                   <i class="bi bi-trash-fill"></i>
                                </button>
                            </td>
                        </tr>
                        <tr v-if="pdf.length === 0">
                            <td colspan="5" class="text-center py-5">
                                <div class="text-muted mb-2"><i class="bi bi-file-earmark-x fs-1"></i></div>
                                <h6 class="fw-semibold">Tidak ada dokumen PDF</h6>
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
                        <input type="text" v-model="kategoriForm.nama_kategori" class="form-control rounded-3" id="kategoriPdf" placeholder="Nama Kategori" required>
                        <label for="kategoriPdf">Nama Kategori</label>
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

<!-- ================= MODAL PDF ================= -->
<div class="modal fade" id="modalPdf" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form @submit.prevent="savePdf" enctype="multipart/form-data">
                <div class="modal-header border-bottom-0 pb-0 pt-4 px-4">
                    <h5 class="modal-title fw-bold">{{ pdfForm.id ? 'Edit PDF' : 'Tambah File PDF Baru' }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <input type="hidden" v-model="pdfForm.id">

                    <div class="form-floating mb-3">
                        <input type="text" v-model="pdfForm.judul" class="form-control rounded-3" id="pdfJudul" placeholder="Judul Dokumen" required>
                        <label for="pdfJudul">Judul Dokumen</label>
                    </div>

                    <div class="form-floating mb-3">
                        <select v-model="pdfForm.kategori_id" class="form-select rounded-3" id="pdfKategori" required>
                            <option value="">Pilih Kategori</option>
                            <option v-for="k in kategori" :value="k.id" :key="k.id">{{ k.nama_kategori }}</option>
                        </select>
                        <label for="pdfKategori">Kategori PDF</label>
                    </div>

                    <div class="form-floating mb-3">
                        <textarea v-model="pdfForm.deskripsi" class="form-control rounded-3" id="pdfDesc" placeholder="Deskripsi Singkat" style="height: 100px"></textarea>
                        <label for="pdfDesc">Deskripsi Singkat</label>
                    </div>

                    <div class="form-control rounded-3 py-2 px-3 bg-danger bg-opacity-10 border-danger border-opacity-25">
                        <label class="form-label small fw-semibold text-danger mb-1"><i class="bi bi-file-earmark-pdf-fill me-1"></i> File PDF (Maks 20MB)</label>
                        <input type="file" class="form-control form-control-sm border-0 bg-transparent px-0 text-danger" @change="onPdfChange" :required="!pdfForm.id">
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

<script src="<?= base_url('js/vue.global.prod.js') ?>"></script>
<script>
const { createApp } = Vue;

createApp({
    data() {
        return {
            kategori: [],
            pdf: [],
            filters: {
                keyword: '',
                kategori: ''
            },
            kategoriForm: {
                id: '',
                nama_kategori: ''
            },
            pdfForm: {
                id: '',
                judul: '',
                kategori_id: '',
                deskripsi: '',
                file_pdf: null
            },
            alert: {
                message: '',
                type: 'alert-info'
            },
            debounceTimer: null,
            api: {
                data: '<?= base_url('admin/pdf/data') ?>',
                kategori: '<?= base_url('admin/pdf/kategori') ?>',
                kategoriSave: '<?= base_url('admin/pdf/kategori/save') ?>',
                kategoriDelete: '<?= base_url('admin/pdf/kategori/delete') ?>',
                save: '<?= base_url('admin/pdf/save') ?>',
                del: '<?= base_url('admin/pdf/delete') ?>',
                preview: '<?= base_url('admin/pdf/preview') ?>'
            }
        };
    },
    mounted() {
        this.fetchKategori();
        this.fetchPdf();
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
            if (!bytes) return '-';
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

            try {
                const res = await fetch(this.api.kategoriSave, {
                    method: 'POST',
                    body: form
                });

                if (!res.ok) {
                    const text = await res.text();
                    console.error(text);
                    this.showAlert('Gagal menyimpan kategori. (HTTP ' + res.status + ') ' + text.slice(0, 200), 'alert-danger');
                    return;
                }

                let data;
                try {
                    data = await res.json();
                } catch (e) {
                    const text = await res.text();
                    console.error(text);
                    this.showAlert('Respon server tidak valid: ' + text.slice(0, 200), 'alert-danger');
                    return;
                }

                if (!data.ok) {
                    this.showAlert(data.message || 'Gagal menyimpan kategori.', 'alert-danger');
                    return;
                }
                this.hideModal('modalKategori');
                this.fetchKategori();
                this.fetchPdf();
                this.showAlert('Kategori berhasil disimpan.', 'alert-success');
            } catch (err) {
                console.error(err);
                this.showAlert('Gagal menyimpan kategori.', 'alert-danger');
            }
        },
        async deleteKategori(k) {
            Swal.fire({
                title: 'Hapus Kategori PDF?',
                text: "Menghapus kategori akan berdampak pada file PDF di bawahnya!",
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
                    this.fetchPdf();
                    this.showAlert('Kategori PDF telah dihapus.', 'alert-success');
                }
            });
        },
        openPdfAdd() {
            this.pdfForm = { id: '', judul: '', kategori_id: '', deskripsi: '', file_pdf: null };
            this.showModal('modalPdf');
        },
        openPdfEdit(p) {
            this.pdfForm = {
                id: p.id,
                judul: p.judul || '',
                kategori_id: p.kategori_id || '',
                deskripsi: p.deskripsi || '',
                file_pdf: null
            };
            this.showModal('modalPdf');
        },
        onPdfChange(e) {
            this.pdfForm.file_pdf = e.target.files[0] || null;
        },
        async savePdf() {
            if (!this.pdfForm.judul || !this.pdfForm.kategori_id) {
                this.showAlert('Judul dan kategori wajib diisi.', 'alert-danger');
                return;
            }
            if (!this.pdfForm.id && !this.pdfForm.file_pdf) {
                this.showAlert('File PDF wajib diupload.', 'alert-danger');
                return;
            }

            const form = new FormData();
            form.append('id', this.pdfForm.id || '');
            form.append('judul', this.pdfForm.judul || '');
            form.append('kategori_id', this.pdfForm.kategori_id || '');
            form.append('deskripsi', this.pdfForm.deskripsi || '');
            if (this.pdfForm.file_pdf) {
                form.append('file_pdf', this.pdfForm.file_pdf);
            }

            try {
                const res = await fetch(this.api.save, {
                    method: 'POST',
                    body: form
                });

                if (!res.ok) {
                    const text = await res.text();
                    console.error(text);
                    this.showAlert('Gagal menyimpan PDF. (HTTP ' + res.status + ') ' + text.slice(0, 200), 'alert-danger');
                    return;
                }

                let data;
                try {
                    data = await res.json();
                } catch (e) {
                    const text = await res.text();
                    console.error(text);
                    this.showAlert('Respon server tidak valid: ' + text.slice(0, 200), 'alert-danger');
                    return;
                }

                if (!data.ok) {
                    this.showAlert(data.message || 'Gagal menyimpan PDF.', 'alert-danger');
                    return;
                }
                this.hideModal('modalPdf');
                this.fetchPdf();
                this.showAlert('PDF berhasil disimpan.', 'alert-success');
            } catch (err) {
                console.error(err);
                this.showAlert('Gagal menyimpan PDF.', 'alert-danger');
            }
        },
        async deletePdf(p) {
            Swal.fire({
                title: 'Hapus File PDF?',
                text: "File PDF akan dihapus secara permanen dari penyimpanan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then(async (result) => {
                if (result.isConfirmed) {
                    const form = new FormData();
                    form.append('id', p.id);

                    try {
                        const res = await fetch(this.api.del, {
                            method: 'POST',
                            body: form
                        });

                        if (!res.ok) {
                            this.showAlert('Gagal menghapus PDF. (HTTP ' + res.status + ')', 'alert-danger');
                            return;
                        }

                        const data = await res.json();
                        if (!data.ok) {
                            this.showAlert(data.message || 'Gagal menghapus PDF.', 'alert-danger');
                            return;
                        }
                        this.fetchPdf();
                        this.showAlert('File PDF berhasil dihapus.', 'alert-success');
                    } catch (err) {
                        this.showAlert('Gagal menghapus PDF.', 'alert-danger');
                    }
                }
            });
        },
        async fetchKategori() {
            const res = await fetch(this.api.kategori);
            const data = await res.json();
            this.kategori = data.data || [];
        },
        async fetchPdf() {
            const params = new URLSearchParams();
            if (this.filters.keyword) params.append('keyword', this.filters.keyword);
            if (this.filters.kategori) params.append('kategori', this.filters.kategori);

            const res = await fetch(this.api.data + '?' + params.toString());
            const data = await res.json();
            this.pdf = data.data || [];
        },
        queueFetchPdf() {
            clearTimeout(this.debounceTimer);
            this.debounceTimer = setTimeout(() => {
                this.fetchPdf();
            }, 250);
        },
        resetFilter() {
            this.filters.keyword = '';
            this.filters.kategori = '';
            this.fetchPdf();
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


