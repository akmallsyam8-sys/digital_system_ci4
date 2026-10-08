<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<div class="content-wrapper" id="app">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h3 class="fw-bold m-0"><i class="bi bi-person-video3 text-primary me-2"></i> Data Guru</h3>
            <p class="text-muted mb-0">Manajemen data profil dan kartu RFID Guru.</p>
        </div>
        <button class="btn btn-elegant shadow-sm" @click="openAdd">
            <i class="bi bi-person-plus-fill me-1"></i> Tambah Guru
        </button>
    </div>

    <!-- Alert ganti SweetAlert -->

    <!-- SEARCH -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 glass-panel">
        <div class="card-body p-4">
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                <input type="text" v-model="filters.keyword" class="form-control border-start-0 ps-0" placeholder="Cari nama, NIP, atau UID kartu..." @input="queueFetch">
            </div>
        </div>
    </div>

    <!-- TABLE -->
    <div class="card border-0 shadow-sm rounded-4 mb-5">
        <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
            <h5 class="fw-bold text-dark"><i class="bi bi-list-ul text-primary me-2"></i> Daftar Guru</h5>
        </div>
        <div class="card-body px-4 pb-4 mt-2">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 text-nowrap">
                    <thead class="table-light">
                        <tr>
                            <th class="border-0 rounded-start-2">Foto</th>
                            <th class="border-0">NIP</th>
                            <th class="border-0">Nama Lengkap</th>
                            <th class="border-0">UID Kartu</th>
                            <th width="120" class="border-0 rounded-end-2 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="border-top-0">
                        <tr v-for="g in rows" :key="g.id">
                            <td>
                                <img v-if="g.gambar" :src="baseUrl + 'uploads/guru/' + g.gambar"
                                     width="45" height="45" class="rounded-circle shadow-sm" style="object-fit:cover;">
                                <div v-else class="bg-light rounded-circle d-flex align-items-center justify-content-center text-muted" style="width:45px; height:45px;">
                                    <i class="bi bi-person-fill fs-5"></i>
                                </div>
                            </td>
                            <td class="text-muted fw-medium">{{ g.nip }}</td>
                            <td class="fw-semibold text-dark">{{ g.nama }}</td>
                            <td>
                                <span v-if="g.uid_kartu" class="badge bg-light text-dark border"><i class="bi bi-credit-card-2-front me-1"></i> {{ g.uid_kartu }}</span>
                                <span v-else class="text-muted small fst-italic">Belum ada</span>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-light btn-sm rounded-circle me-2 shadow-sm text-primary" @click="openEdit(g)" title="Edit">
                                    <i class="bi bi-pencil-fill"></i>
                                </button>
                                <button class="btn btn-light btn-sm rounded-circle shadow-sm text-danger" @click="deleteGuru(g)" title="Hapus">
                                   <i class="bi bi-trash-fill"></i>
                                </button>
                            </td>
                        </tr>
                        <tr v-if="rows.length === 0">
                            <td colspan="5" class="text-center py-5">
                                <div class="text-muted mb-2"><i class="bi bi-people fs-1"></i></div>
                                <h6 class="fw-semibold">Belum ada data guru</h6>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- MODAL -->
    <div class="modal fade" id="modalGuru" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <form @submit.prevent="saveGuru" enctype="multipart/form-data">
                    <div class="modal-header border-bottom-0 pb-0 pt-4 px-4">
                        <h5 class="modal-title fw-bold">{{ form.id ? 'Edit Guru' : 'Tambah Guru Baru' }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4">
                        <input type="hidden" v-model="form.id">
                        
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" v-model="form.nip" class="form-control rounded-3" id="guruNip" placeholder="NIP" required>
                                    <label for="guruNip">NIP</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" v-model="form.uid_kartu" class="form-control rounded-3" id="guruUid" placeholder="UID Kartu">
                                    <label for="guruUid">UID Kartu (RFID)</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating">
                                    <input type="text" v-model="form.nama" class="form-control rounded-3" id="guruNama" placeholder="Nama Lengkap" required>
                                    <label for="guruNama">Nama Lengkap</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating">
                                    <input type="text" v-model="form.password" class="form-control rounded-3" id="guruPass" placeholder="Password" required>
                                    <label for="guruPass">Password</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-control rounded-3 py-2 px-3 bg-light">
                                    <label class="form-label small fw-semibold text-muted mb-1">Foto Profil (Opsional, Maks 2MB)</label>
                                    <input type="file" class="form-control form-control-sm border-0 bg-transparent px-0" @change="onFileChange">
                                </div>
                            </div>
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
            baseUrl: '<?= base_url('/') ?>',
            rows: [],
            filters: {
                keyword: ''
            },
            form: {
                id: '',
                nip: '',
                nama: '',
                password: '',
                uid_kartu: '',
                gambar: null
            },
            alert: {
                message: '',
                type: 'alert-info'
            },
            debounceTimer: null,
            api: {
                data: '<?= base_url('admin/guru/data') ?>',
                save: '<?= base_url('admin/guru/save') ?>',
                del: '<?= base_url('admin/guru/delete') ?>'
            }
        };
    },
    mounted() {
        this.fetchGuru();
    },
    methods: {
        showAlert(message, type = 'alert-info') {
            const icon = type.includes('danger') ? 'error' : (type.includes('success') ? 'success' : 'info');
            Swal.fire({
                icon: icon,
                title: icon === 'success' ? 'Selesai' : (icon === 'error' ? 'Oops...' : 'Informasi'),
                text: message,
                timer: 2000,
                showConfirmButton: false
            });
        },
        openAdd() {
            this.form = { id: '', nip: '', nama: '', password: '', uid_kartu: '', gambar: null };
            this.showModal();
        },
        openEdit(g) {
            this.form = {
                id: g.id,
                nip: g.nip || '',
                nama: g.nama || '',
                password: g.password || '',
                uid_kartu: g.uid_kartu || '',
                gambar: null
            };
            this.showModal();
        },
        onFileChange(e) {
            this.form.gambar = e.target.files[0] || null;
        },
        async saveGuru() {
            const form = new FormData();
            form.append('id', this.form.id || '');
            form.append('nip', this.form.nip || '');
            form.append('nama', this.form.nama || '');
            form.append('password', this.form.password || '');
            form.append('uid_kartu', this.form.uid_kartu || '');
            if (this.form.gambar) {
                form.append('gambar', this.form.gambar);
            }

            const res = await fetch(this.api.save, {
                method: 'POST',
                body: form
            });
            const data = await res.json();
            if (!data.ok) {
                this.showAlert(data.message || 'Gagal menyimpan guru.', 'alert-danger');
                return;
            }
            this.hideModal();
            this.fetchGuru();
            this.showAlert('Data guru berhasil disimpan.', 'alert-success');
        },
        async deleteGuru(g) {
            Swal.fire({
                title: 'Hapus data guru?',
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
                    form.append('id', g.id);

                    const res = await fetch(this.api.del, {
                        method: 'POST',
                        body: form
                    });
                    const data = await res.json();
                    if (!data.ok) {
                        this.showAlert(data.message || 'Gagal menghapus guru.', 'alert-danger');
                        return;
                    }
                    this.fetchGuru();
                    this.showAlert('Guru berhasil dihapus.', 'alert-success');
                }
            });
        },
        async fetchGuru() {
            const params = new URLSearchParams();
            if (this.filters.keyword) params.append('keyword', this.filters.keyword);

            const res = await fetch(this.api.data + '?' + params.toString());
            const data = await res.json();
            this.rows = data.data || [];
        },
        queueFetch() {
            clearTimeout(this.debounceTimer);
            this.debounceTimer = setTimeout(() => {
                this.fetchGuru();
            }, 250);
        },
        showModal() {
            const modalEl = document.getElementById('modalGuru');
            const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
            modal.show();
        },
        hideModal() {
            const modalEl = document.getElementById('modalGuru');
            const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
            modal.hide();
        }
    }
}).mount('#app');
</script>

<?= view('layout/footer') ?>


