<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<div class="content-wrapper" id="app">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h3 class="fw-bold m-0"><i class="bi bi-tags-fill text-primary me-2"></i> Master Program</h3>
            <p class="text-muted mb-0">Kelola data program utama siswa.</p>
        </div>
        <div>
            <button class="btn btn-elegant shadow-sm" @click="openAdd">
                <i class="bi bi-plus-circle me-1"></i> Tambah Program
            </button>
        </div>
    </div>

    <!-- SEARCH -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 glass-panel">
        <div class="card-body p-4">
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                <input type="text" v-model="filters.keyword" class="form-control border-start-0 ps-0" placeholder="Cari nama program..." @input="queueFetch">
            </div>
        </div>
    </div>

    <!-- TABLE -->
    <div class="card border-0 shadow-sm rounded-4 mb-5">
        <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
            <h5 class="fw-bold text-dark"><i class="bi bi-list-ul text-primary me-2"></i> Daftar Program</h5>
        </div>
        <div class="card-body px-4 pb-4 mt-2">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 text-nowrap">
                    <thead class="table-light">
                        <tr>
                            <th width="50" class="border-0 rounded-start-2 text-center">No</th>
                            <th class="border-0">Nama Program</th>
                            <th width="120" class="border-0 rounded-end-2 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="border-top-0">
                        <tr v-for="(p, idx) in rows" :key="p.id">
                            <td class="text-center text-muted">{{ idx + 1 }}</td>
                            <td class="fw-medium text-dark">{{ p.nama_program }}</td>
                            <td class="text-center">
                                <button class="btn btn-light btn-sm rounded-circle me-2 shadow-sm text-primary" @click="openEdit(p)" title="Edit">
                                    <i class="bi bi-pencil-fill"></i>
                                </button>
                                <button class="btn btn-light btn-sm rounded-circle shadow-sm text-danger" @click="deleteProgram(p)" title="Hapus">
                                    <i class="bi bi-trash-fill"></i>
                                </button>
                            </td>
                        </tr>
                        <tr v-if="rows.length === 0">
                            <td colspan="3" class="text-center py-5">
                                <div class="text-muted mb-2"><i class="bi bi-tags fs-1"></i></div>
                                <h6 class="fw-semibold">Belum ada data program</h6>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- ================= MODAL ================= -->
    <div class="modal fade" id="modalProgram" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <form @submit.prevent="saveProgram">
                    <div class="modal-header border-bottom-0 pb-0 pt-4 px-4">
                        <h5 class="modal-title fw-bold">{{ form.id ? 'Edit Program' : 'Tambah Program Baru' }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4">
                        <input type="hidden" v-model="form.id">
                        <div class="form-floating mb-3">
                            <input type="text" v-model="form.nama_program" class="form-control rounded-3" id="progNama" placeholder="Nama Program" required>
                            <label for="progNama">Nama Program</label>
                        </div>
                    </div>
                    <div class="modal-footer border-top-0 px-4 pb-4 pt-0">
                        <button type="button" class="btn btn-light rounded-3 fw-medium" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-elegant px-4 rounded-3" id="btnSubmit">Simpan Data</button>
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
            rows: [],
            filters: {
                keyword: ''
            },
            form: {
                id: '',
                nama_program: ''
            },
            debounceTimer: null,
            api: {
                data: '<?= base_url('admin/program/data') ?>',
                save: '<?= base_url('admin/program/save') ?>',
                del: '<?= base_url('admin/program/delete') ?>'
            }
        };
    },
    mounted() {
        this.fetchProgram();
    },
    methods: {
        showAlert(message, type = 'info') {
            const icon = type === 'danger' ? 'error' : (type === 'success' ? 'success' : 'info');
            Swal.fire({
                icon: icon,
                title: icon === 'success' ? 'Sukses' : (icon === 'error' ? 'Gagal' : 'Info'),
                text: message,
                timer: 2000,
                showConfirmButton: false
            });
        },
        openAdd() {
            this.form = { id: '', nama_program: '' };
            this.showModal();
        },
        openEdit(p) {
            this.form = {
                id: p.id,
                nama_program: p.nama_program || ''
            };
            this.showModal();
        },
        async saveProgram() {
            const form = new FormData();
            form.append('id', this.form.id || '');
            form.append('nama_program', this.form.nama_program || '');

            const res = await fetch(this.api.save, {
                method: 'POST',
                body: form
            });
            const data = await res.json();
            if (!data.ok) {
                this.showAlert(data.message || 'Gagal menyimpan program.', 'danger');
                return;
            }
            this.hideModal();
            this.fetchProgram();
            this.showAlert('Data program berhasil disimpan.', 'success');
        },
        async deleteProgram(p) {
            Swal.fire({
                title: 'Hapus data program?',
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
                    form.append('id', p.id);

                    const res = await fetch(this.api.del, {
                        method: 'POST',
                        body: form
                    });
                    const data = await res.json();
                    if (!data.ok) {
                        this.showAlert(data.message || 'Gagal menghapus program.', 'danger');
                        return;
                    }
                    this.fetchProgram();
                    this.showAlert('Data program telah dihapus.', 'success');
                }
            });
        },
        async fetchProgram() {
            const params = new URLSearchParams();
            if (this.filters.keyword) params.append('keyword', this.filters.keyword);

            const res = await fetch(this.api.data + '?' + params.toString());
            const data = await res.json();
            this.rows = data.data || [];
        },
        queueFetch() {
            clearTimeout(this.debounceTimer);
            this.debounceTimer = setTimeout(() => {
                this.fetchProgram();
            }, 250);
        },
        showModal() {
            const modalEl = document.getElementById('modalProgram');
            const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
            modal.show();
        },
        hideModal() {
            const modalEl = document.getElementById('modalProgram');
            const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
            modal.hide();
        }
    }
}).mount('#app');
</script>

<?= view('layout/footer') ?>


