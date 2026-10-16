<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<div class="content-wrapper" id="app">
    <div class="page-header-card">
        <div>
            <h3 class="m-0"><i class="bi bi-list-ol me-2"></i> Pengaturan Hafalan per Program</h3>
            <p>Atur jenis hafalan apa saja yang wajib/berlaku untuk masing-masing program.</p>
        </div>
        <div class="d-none d-sm-block">
            <span class="badge bg-white text-primary px-3 py-2 rounded-pill shadow-sm">
                <i class="bi bi-bookmark-check me-1"></i> Target Program
            </span>
        </div>
    </div>

    <!-- TABS UNTUK PROGRAM -->
    <ul class="nav nav-pills mb-4 border-bottom pb-2" role="tablist">
        <?php foreach($programs as $index => $p): ?>
            <li class="nav-item me-2" role="presentation">
                <button class="nav-link rounded-pill <?= $index === 0 ? 'active' : '' ?>" id="pills-<?= $p['id'] ?>-tab" data-bs-toggle="pill" data-bs-target="#tab-<?= $p['id'] ?>" type="button" role="tab" aria-controls="tab-<?= $p['id'] ?>" aria-selected="<?= $index === 0 ? 'true' : 'false' ?>">
                    <i class="bi bi-folder2-open me-1"></i> <?= esc($p['nama_program']) ?>
                </button>
            </li>
        <?php endforeach; ?>
    </ul>

    <div class="tab-content">
        <?php foreach($programs as $index => $p): ?>
            <div class="tab-pane fade <?= $index === 0 ? 'show active' : '' ?>" id="tab-<?= $p['id'] ?>" role="tabpanel" aria-labelledby="pills-<?= $p['id'] ?>-tab">
                
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-header bg-white border-bottom-0 pt-4 pb-2 px-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <h5 class="fw-bold text-dark m-0">Hafalan untuk: <?= esc($p['nama_program']) ?></h5>
                        <button class="btn btn-sm btn-primary shadow-sm rounded-3" @click="showModalMapping(<?= $p['id'] ?>)">
                            <i class="bi bi-plus-circle"></i> Tambah Hafalan
                        </button>
                    </div>
                    <div class="card-body px-4 pb-4">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0 text-nowrap">
                                <thead class="table-light">
                                    <tr>
                                        <th class="border-0 rounded-start-2">Jenis Hafalan</th>
                                        <th class="border-0">Target Kelas</th>
                                        <th class="border-0 text-center">Tanggal Ditambahkan</th>
                                        <th width="120" class="border-0 rounded-end-2 text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="border-top-0">
                                    <tr v-for="m in (mappingList[<?= $p['id'] ?>] || [])" :key="m.id">
                                        <td class="fw-bold text-primary">{{ m.nama_jenis }}</td>
                                        <td>
                                            <span v-if="m.id_kelas == 0" class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-2 py-1">Semua Kelas</span>
                                            <span v-else class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 px-2 py-1">Kelas {{ m.nama_kelas }}</span>
                                        </td>
                                        <td class="text-center text-muted">{{ m.created_at }}</td>
                                        <td class="text-center">
                                            <button class="btn btn-light btn-sm rounded-circle shadow-sm text-danger" @click="deleteMapping(m.id, <?= $p['id'] ?>)" title="Hapus dari Program">
                                                <i class="bi bi-trash-fill"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr v-if="!(mappingList[<?= $p['id'] ?>] && mappingList[<?= $p['id'] ?>].length > 0)">
                                        <td colspan="3" class="text-center py-5">
                                            <div class="text-muted mb-2"><i class="bi bi-inbox fs-2"></i></div>
                                            <h6 class="fw-semibold">Belum ada hafalan yang diatur untuk program ini</h6>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        <?php endforeach; ?>
    </div>

    <!-- MODAL MAPPING -->
    <div class="modal fade" id="modalMapping" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <form @submit.prevent="saveMapping">
                    <div class="modal-header border-bottom-0 pb-0 pt-4 px-4">
                        <h5 class="modal-title fw-bold">Pilih Jenis Hafalan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="form-group mb-3">
                            <label class="form-label fw-bold">Jenis Hafalan</label>
                            <select v-model="formMapping.id_jenis" class="form-select rounded-3" required>
                                <option value="">-- Pilih Jenis Hafalan dari Master --</option>
                                <option v-for="j in jenisList" :key="j.id" :value="j.id">{{ j.nama_jenis }}</option>
                            </select>
                            <small class="text-muted mt-2 d-block">
                                Jika jenis hafalan tidak ada di daftar ini, tambahkan terlebih dahulu di menu <strong>Jenis Hafalan</strong>.
                            </small>
                        </div>
                        <div class="form-group mb-3">
                            <label class="form-label fw-bold">Berlaku Untuk Kelas</label>
                            <select v-model="formMapping.id_kelas" class="form-select rounded-3" required>
                                <option value="0">-- Semua Kelas di Program Ini --</option>
                                <option v-for="k in filteredKelas" :key="k.id" :value="k.id">Kelas {{ k.nama_kelas }}</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer border-top-0 px-4 pb-4 pt-0">
                        <button type="button" class="btn btn-light rounded-3 fw-medium" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-elegant px-4 rounded-3" :disabled="saving">
                            <span v-if="saving" class="spinner-border spinner-border-sm me-1"></span>
                            {{ saving ? 'Menyimpan...' : 'Tambahkan' }}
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
            jenisList: [],
            mappingList: {}, // key = id_program, value = array of mappings
            
            formMapping: { id_program: '', id_jenis: '', id_kelas: '0' },
            saving: false,
            
            programs: <?= json_encode($programs) ?>,
            kelas: <?= json_encode($kelas ?? []) ?>,
            
            api: {
                dataJenis: '<?= base_url('admin/master_hafalan/dataJenis') ?>',
                dataMapping: '<?= base_url('admin/master_hafalan/dataProgramHafalan') ?>',
                saveMapping: '<?= base_url('admin/master_hafalan/saveProgramHafalan') ?>',
                delMapping: '<?= base_url('admin/master_hafalan/deleteProgramHafalan') ?>'
            }
        };
    },
    computed: {
        filteredKelas() {
            if (!this.formMapping.id_program) return [];
            return this.kelas.filter(k => k.id_program == this.formMapping.id_program);
        }
    },
    mounted() {
        this.fetchJenis();
        // Fetch mapping untuk semua program saat pertama kali load
        this.programs.forEach(p => {
            this.fetchMapping(p.id);
        });
    },
    methods: {
        async fetchJenis() {
            try {
                const res = await fetch(this.api.dataJenis);
                const data = await res.json();
                this.jenisList = data.data || [];
            } catch (e) {
                console.error(e);
            }
        },
        async fetchMapping(id_program) {
            try {
                const res = await fetch(this.api.dataMapping + '?id_program=' + id_program);
                const data = await res.json();
                this.mappingList[id_program] = data.data || [];
            } catch (e) {
                console.error(e);
            }
        },
        selectProgram(id_program) {
            // Optional: load on demand, but we already loaded all in mounted()
        },
        showModalMapping(id_program) {
            this.formMapping = { id_program: id_program, id_jenis: '', id_kelas: '0' };
            new bootstrap.Modal(document.getElementById('modalMapping')).show();
        },
        async saveMapping() {
            this.saving = true;
            const form = new FormData();
            form.append('id_program', this.formMapping.id_program);
            form.append('id_jenis', this.formMapping.id_jenis);
            form.append('id_kelas', this.formMapping.id_kelas);

            try {
                const res = await fetch(this.api.saveMapping, { method: 'POST', body: form });
                const data = await res.json();
                if (data.ok) {
                    bootstrap.Modal.getInstance(document.getElementById('modalMapping')).hide();
                    this.alertSuccess(data.message);
                    this.fetchMapping(this.formMapping.id_program);
                } else {
                    Swal.fire('Gagal', data.message, 'error');
                }
            } catch (e) {
                Swal.fire('Error', 'Kesalahan jaringan', 'error');
            } finally {
                this.saving = false;
            }
        },
        async deleteMapping(id, id_program) {
            this.confirmDelete(async () => {
                const form = new FormData();
                form.append('id', id);
                const res = await fetch(this.api.delMapping, { method: 'POST', body: form });
                const data = await res.json();
                if (data.ok) {
                    this.alertSuccess(data.message);
                    this.fetchMapping(id_program);
                } else {
                    Swal.fire('Gagal', data.message, 'error');
                }
            });
        },
        // --- HELPERS ---
        alertSuccess(msg) {
            Swal.fire({ icon: 'success', title: 'Berhasil', text: msg, timer: 1500, showConfirmButton: false });
        },
        confirmDelete(callback) {
            Swal.fire({
                title: 'Hapus data ini?',
                text: "Data yang dihapus tidak bisa dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus!'
            }).then((result) => {
                if (result.isConfirmed) callback();
            });
        }
    }
}).mount('#app');
</script>

<?= view('layout/footer') ?>


