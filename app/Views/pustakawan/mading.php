<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<div class="content-wrapper" id="app">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h3 class="fw-bold m-0"><i class="bi bi-megaphone text-primary me-2"></i> Manajemen E-Mading</h3>
            <p class="text-muted mb-0">Kelola artikel mading digital untuk siswa.</p>
        </div>
        <button class="btn btn-elegant shadow-sm px-4" @click="openAdd">
            <i class="bi bi-plus-circle-fill me-2"></i> Tambah Artikel
        </button>
    </div>

    <!-- SweetAlert integration -->

    <!-- SEARCH + FILTER -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 bg-light bg-opacity-50">
        <div class="card-body p-3">
            <div class="row g-2">
                <div class="col-md-6">
                    <div class="input-group shadow-sm rounded-3">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text"
                               v-model="filters.keyword"
                               class="form-control border-start-0 ps-0 py-2"
                               placeholder="Cari judul artikel..." @input="queueFetch">
                    </div>
                </div>

                <div class="col-md-4">
                    <select v-model="filters.status" class="form-select shadow-sm rounded-3 py-2" @change="queueFetch">
                        <option value="">-- Semua Status --</option>
                        <option value="aktif">Aktif</option>
                        <option value="tidak_aktif">Tidak Aktif</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <button class="btn btn-danger w-100 shadow-sm rounded-3 py-2" @click="resetFilter">
                        <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- CARD GRID -->
    <div class="row g-4">
        <div class="col-md-4 col-lg-3" v-for="m in mading" :key="m.id">
            <div class="card border-0 shadow-sm rounded-4 h-100 glass-panel hover-lift overflow-hidden">
                <div class="position-relative">
                    <img v-if="m.gambar" :src="baseUrl + 'uploads/mading/' + m.gambar"
                         class="card-img-top w-100"
                         style="height:180px; object-fit:cover;">
                    <div v-else class="bg-primary bg-opacity-10 d-flex align-items-center justify-content-center"
                         style="height:180px;">
                        <i class="bi bi-image text-primary opacity-50 fs-1"></i>
                    </div>
                    
                    <div class="position-absolute top-0 end-0 p-2">
                        <span v-if="m.status === 'aktif'" class="badge bg-success shadow-sm px-2 py-1"><i class="bi bi-check-circle me-1"></i> Aktif</span>
                        <span v-else class="badge bg-secondary shadow-sm px-2 py-1"><i class="bi bi-x-circle me-1"></i> Tidak Aktif</span>
                    </div>
                </div>

                <div class="card-body d-flex flex-column p-3">
                    <h6 class="fw-bold text-dark mb-1 lh-base">{{ m.judul }}</h6>
                    <small class="text-muted mb-3"><i class="bi bi-calendar-event me-1"></i> {{ formatDate(m.created_at) }}</small>

                    <div class="mt-auto pt-2 border-top border-light d-flex gap-2">
                        <button class="btn btn-outline-primary btn-sm flex-grow-1 rounded-3 fw-medium" @click="openEdit(m)">
                            <i class="bi bi-pencil-square me-1"></i> Edit
                        </button>
                        <button class="btn btn-outline-danger btn-sm flex-grow-1 rounded-3 fw-medium" @click="deleteMading(m)">
                           <i class="bi bi-trash3 me-1"></i> Hapus
                        </button>
                    </div>
                </div>
            </div>
        </div>
        
        <div v-if="mading.length === 0" class="col-12">
            <div class="text-center text-muted py-5 bg-white rounded-4 shadow-sm">
                <i class="bi bi-journal-x fs-1 mb-2"></i>
                <h6 class="fw-semibold">Belum ada artikel mading.</h6>
            </div>
        </div>
    </div>

    <!-- ================= MODAL ================= -->
    <div class="modal fade" id="modalMading" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow-lg">

                <form @submit.prevent="saveMading" enctype="multipart/form-data">
                    <div class="modal-header border-bottom-0 pb-0">
                        <h5 class="modal-title fw-bold text-dark"><i class="bi bi-file-earmark-richtext text-primary me-2"></i> {{ form.id ? 'Edit Artikel' : 'Tambah Artikel' }}</h5>
                        <button type="button" class="btn-close shadow-sm bg-light rounded-circle p-2" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body p-4">
                        <input type="hidden" v-model="form.id">

                        <div class="form-floating mb-3">
                            <input type="text"
                                   id="judulInput"
                                   v-model="form.judul"
                                   class="form-control"
                                   placeholder="Judul Artikel"
                                   required>
                            <label for="judulInput">Judul Artikel</label>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-medium small text-muted">Gambar Cover (Max 2MB)</label>
                            <input type="file"
                                   class="form-control p-2"
                                   @change="onImageChange"
                                   accept="image/*">
                        </div>

                        <div class="form-floating">
                            <select id="statusSelect"
                                    v-model="form.status"
                                    class="form-select">
                                <option value="aktif">Aktif</option>
                                <option value="tidak_aktif">Tidak Aktif</option>
                            </select>
                            <label for="statusSelect">Status Publikasi</label>
                        </div>
                    </div>

                    <div class="modal-footer border-top-0 pt-0 px-4 pb-4">
                        <button type="button" class="btn btn-light rounded-3 px-4 fw-medium" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-elegant rounded-3 px-4">
                            <i class="bi bi-save me-1"></i> Simpan
                        </button>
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
            mading: [],
            filters: {
                keyword: '',
                status: ''
            },
            form: {
                id: '',
                judul: '',
                status: 'aktif',
                gambar: null
            },
            alert: {
                message: '',
                type: 'alert-info'
            },
            debounceTimer: null,
            api: {
                data: '<?= base_url('pustakawan/mading/data') ?>',
                save: '<?= base_url('pustakawan/mading/save') ?>',
                del: '<?= base_url('pustakawan/mading/delete') ?>'
            }
        };
    },
    mounted() {
        this.fetchMading();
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
        formatDate(str) {
            if (!str) return '';
            const d = new Date(str);
            return d.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
        },
        openAdd() {
            this.form = { id: '', judul: '', status: 'aktif', gambar: null };
            this.showModal();
        },
        openEdit(m) {
            this.form = { id: m.id, judul: m.judul || '', status: m.status || 'aktif', gambar: null };
            this.showModal();
        },
        onImageChange(e) {
            this.form.gambar = e.target.files[0] || null;
        },
        async saveMading() {
            const form = new FormData();
            form.append('id', this.form.id || '');
            form.append('judul', this.form.judul || '');
            form.append('status', this.form.status || 'aktif');
            if (this.form.gambar) {
                form.append('gambar', this.form.gambar);
            }

            const res = await fetch(this.api.save, {
                method: 'POST',
                body: form
            });
            const data = await res.json();
            if (!data.ok) {
                this.showAlert(data.message || 'Gagal menyimpan artikel.', 'alert-danger');
                return;
            }
            this.hideModal();
            this.fetchMading();
            this.showAlert('Artikel berhasil disimpan.', 'alert-success');
        },
        async deleteMading(m) {
            Swal.fire({
                title: 'Hapus Artikel?',
                text: "Artikel mading akan dihapus secara permanen!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then(async (result) => {
                if (result.isConfirmed) {
                    const form = new FormData();
                    form.append('id', m.id);

                    const res = await fetch(this.api.del, {
                        method: 'POST',
                        body: form
                    });
                    const data = await res.json();
                    if (!data.ok) {
                        this.showAlert(data.message || 'Gagal menghapus artikel.', 'alert-danger');
                        return;
                    }
                    this.fetchMading();
                    this.showAlert('Artikel mading telah dihapus.', 'alert-success');
                }
            });
        },
        async fetchMading() {
            const params = new URLSearchParams();
            if (this.filters.keyword) params.append('keyword', this.filters.keyword);
            if (this.filters.status) params.append('status', this.filters.status);

            const res = await fetch(this.api.data + '?' + params.toString());
            const data = await res.json();
            this.mading = data.data || [];
        },
        queueFetch() {
            clearTimeout(this.debounceTimer);
            this.debounceTimer = setTimeout(() => {
                this.fetchMading();
            }, 250);
        },
        resetFilter() {
            this.filters.keyword = '';
            this.filters.status = '';
            this.fetchMading();
        },
        showModal() {
            const modalEl = document.getElementById('modalMading');
            const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
            modal.show();
        },
        hideModal() {
            const modalEl = document.getElementById('modalMading');
            const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
            modal.hide();
        }
    }
}).mount('#app');
</script>

<?= view('layout/footer') ?>

