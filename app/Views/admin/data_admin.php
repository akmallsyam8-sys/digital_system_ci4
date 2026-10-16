<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<style>
@media (max-width: 767.98px) {
    .content-wrapper {
        padding: 10px 8px !important;
    }
}
</style>

<div class="content-wrapper" id="app">

    <div class="page-header-card mb-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <span class="badge bg-black bg-opacity-20 text-white rounded-pill px-3 py-2 mb-2">
                    <i class="bi bi-person-workspace me-1"></i> Manajemen Pengguna
                </span>
                <h3 class="page-title text-white mb-2">Data Administrator</h3>
                <p class="page-subtitle text-white-50 mb-0">Kelola akun dan hak akses administrator utama sistem.</p>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <button class="btn btn-light rounded-pill px-4 shadow-sm fw-semibold" @click="openAdd">
                    <i class="bi bi-person-plus-fill me-1"></i> Tambah Admin
                </button>
            </div>
        </div>
    </div>

    <div class="px-2 px-md-4">
        <!-- SEARCH -->
        <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
            <div class="card-body p-3 p-md-4">
                <div class="input-group">
                    <span class="input-group-text bg-light border-0 rounded-start-pill text-muted"><i class="bi bi-search"></i></span>
                    <input type="text" v-model="filters.keyword" class="form-control bg-light border-0 rounded-end-pill" placeholder="Cari nama atau username admin..." @input="queueFetch">
                </div>
            </div>
        </div>

        <!-- TABLE -->
        <div class="card border-0 shadow-sm rounded-4 mb-5 bg-white">
            <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-3 px-md-4">
                <h5 class="fw-bold text-dark m-0"><i class="bi bi-list-ul text-primary me-2"></i> Daftar Administrator</h5>
            </div>
            <div class="card-body px-3 px-md-4 pb-4 mt-2">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 text-nowrap">
                        <thead class="table-light">
                            <tr>
                                <th width="60" class="border-0 rounded-start-2 text-center">No</th>
                                <th class="border-0">Admin</th>
                                <th class="border-0">Username</th>
                                <th width="150" class="border-0 rounded-end-2 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="border-top-0">
                            <tr v-for="(s, idx) in rows" :key="s.id">
                                <td class="text-center text-muted">{{ idx + 1 }}</td>
                                <td>
                                    <div class="d-flex align-items-center fw-medium text-dark">
                                        <img v-if="s.gambar" :src="'<?= base_url('uploads/admin') ?>/' + s.gambar" 
                                             class="rounded-circle me-3 shadow-sm" style="width:40px; height:40px; object-fit:cover;">
                                        <i v-else class="bi bi-person-circle text-muted me-3" style="font-size: 40px;"></i>
                                        {{ s.nama }}
                                    </div>
                                </td>
                                <td><span class="badge bg-light text-dark border px-2 py-1"><i class="bi bi-at"></i>{{ s.username }}</span></td>
                                <td class="text-center">
                                    <button class="btn btn-light btn-sm rounded-circle me-2 shadow-sm text-primary" @click="openEdit(s)" title="Edit">
                                        <i class="bi bi-pencil-fill"></i>
                                    </button>
                                    <button class="btn btn-light btn-sm rounded-circle shadow-sm text-danger" @click="deleteAdmin(s)" title="Hapus">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr v-if="rows.length === 0">
                                <td colspan="4" class="text-center py-5">
                                    <div class="text-muted mb-2"><i class="bi bi-people fs-1"></i></div>
                                    <h6 class="fw-semibold text-muted">Belum ada data admin</h6>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- ================= MODAL ================= -->
        <div class="modal fade" id="modalAdmin" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg rounded-4">
                    <form @submit.prevent="saveAdmin">
                        <div class="modal-header border-bottom-0 pb-0 pt-4 px-4">
                            <h5 class="modal-title fw-bold">{{ form.id ? 'Edit Admin' : 'Tambah Admin Baru' }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body p-4">
                            <input type="hidden" v-model="form.id">
                            
                            <div class="form-floating mb-3">
                                <input type="text" v-model="form.username" class="form-control rounded-3" id="adminUser" placeholder="Username" required>
                                <label for="adminUser">Username</label>
                            </div>

                            <div class="form-floating mb-3">
                                <input type="text" v-model="form.nama" class="form-control rounded-3" id="adminNama" placeholder="Nama Lengkap" required>
                                <label for="adminNama">Nama Lengkap</label>
                            </div>

                            <div class="form-floating mb-3">
                                <input type="text" v-model="form.password" class="form-control rounded-3" id="adminPass" placeholder="Password" required>
                                <label for="adminPass">Password</label>
                            </div>

                            <div class="form-control rounded-3 py-2 px-3 h-100 bg-light">
                                <label class="form-label small fw-semibold text-muted mb-1">Foto Profil (Opsional)</label>
                                <input type="file" ref="fotoInput" class="form-control form-control-sm border-0 bg-transparent px-0" accept="image/*">
                                <small class="text-muted" style="font-size: 11px;">Maksimal 2MB.</small>
                            </div>
                        </div>
                        <div class="modal-footer border-top-0 px-4 pb-4 pt-0">
                            <button type="button" class="btn btn-light rounded-pill px-4 fw-medium" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary px-4 rounded-pill shadow-sm fw-semibold" :disabled="saving">
                                <span v-if="saving" class="spinner-border spinner-border-sm me-1"></span>
                                Simpan Data
                            </button>
                        </div>
                    </form>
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
            rows: [],
            filters: {
                keyword: ''
            },
            form: {
                id: '',
                username: '',
                nama: '',
                password: ''
            },
            saving: false,
            debounceTimer: null,
            api: {
                data: '<?= base_url('admin/data_admin/data') ?>',
                save: '<?= base_url('admin/data_admin/save') ?>',
                del: '<?= base_url('admin/data_admin/delete') ?>'
            }
        };
    },
    mounted() {
        this.fetchAdmin();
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
        openAdd() {
            this.form = { id: '', username: '', nama: '', password: '' };
            if(this.$refs.fotoInput) this.$refs.fotoInput.value = '';
            this.showModal();
        },
        openEdit(s) {
            this.form = {
                id: s.id,
                username: s.username || '',
                nama: s.nama || '',
                password: s.password || ''
            };
            if(this.$refs.fotoInput) this.$refs.fotoInput.value = '';
            this.showModal();
        },
        async saveAdmin() {
            this.saving = true;
            const form = new FormData();
            form.append('id', this.form.id || '');
            form.append('username', this.form.username || '');
            form.append('nama', this.form.nama || '');
            form.append('password', this.form.password || '');

            const fileInput = this.$refs.fotoInput;
            if (fileInput.files.length > 0) {
                form.append('gambar', fileInput.files[0]);
            }

            try {
                const res = await fetch(this.api.save, {
                    method: 'POST',
                    body: form
                });
                const data = await res.json();
                if (!data.ok) {
                    this.showAlert(data.message || 'Gagal menyimpan data.', 'alert-danger');
                } else {
                    this.hideModal();
                    this.fetchAdmin();
                    this.showAlert('Data admin berhasil disimpan.', 'alert-success');
                }
            } catch(e) {
                this.showAlert('Terjadi kesalahan.', 'alert-danger');
            } finally {
                this.saving = false;
            }
        },
        async deleteAdmin(s) {
            Swal.fire({
                title: 'Hapus data admin?',
                text: "Data yang dihapus tidak dapat dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then(async (result) => {
                if (result.isConfirmed) {
                    const form = new FormData();
                    form.append('id', s.id);

                    const res = await fetch(this.api.del, {
                        method: 'POST',
                        body: form
                    });
                    const data = await res.json();
                    if (!data.ok) {
                        this.showAlert(data.message || 'Gagal menghapus data.', 'alert-danger');
                        return;
                    }
                    this.fetchAdmin();
                    this.showAlert('Data admin telah dihapus.', 'alert-success');
                }
            });
        },
        async fetchAdmin() {
            const params = new URLSearchParams();
            if (this.filters.keyword) params.append('keyword', this.filters.keyword);

            const res = await fetch(this.api.data + '?' + params.toString());
            const data = await res.json();
            this.rows = data.data || [];
        },
        queueFetch() {
            clearTimeout(this.debounceTimer);
            this.debounceTimer = setTimeout(() => {
                this.fetchAdmin();
            }, 250);
        },
        showModal() {
            const modalEl = document.getElementById('modalAdmin');
            const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
            modal.show();
        },
        hideModal() {
            const modalEl = document.getElementById('modalAdmin');
            const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
            modal.hide();
        }
    }
}).mount('#app');
</script>

<?= view('layout/footer') ?>


