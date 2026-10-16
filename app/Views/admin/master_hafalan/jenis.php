<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<div class="content-wrapper" id="app">
    <div class="page-header-card">
        <div>
            <h3 class="m-0"><i class="bi bi-tags-fill me-2"></i> Master Jenis Hafalan</h3>
            <p>Kelola daftar seluruh referensi hafalan dan bagian-bagiannya (Master Data Global).</p>
        </div>
        <div class="d-none d-sm-block">
            <span class="badge bg-white text-primary px-3 py-2 rounded-pill shadow-sm">
                <i class="bi bi-book me-1"></i> Data Hafalan
            </span>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <!-- KOLOM JENIS HAFALAN -->
        <div class="col-md-5">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-2 px-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h5 class="fw-bold text-dark m-0"><i class="bi bi-tags-fill text-primary me-2"></i> Jenis Hafalan</h5>
                    <button class="btn btn-sm btn-elegant shadow-sm rounded-3" @click="showModalJenis()">
                        <i class="bi bi-plus-circle"></i> Tambah
                    </button>
                </div>
                <div class="card-body px-4 pb-4">
                    <div class="list-group">
                        <div v-for="j in jenisList" :key="j.id" 
                            class="list-group-item list-group-item-action d-flex justify-content-between align-items-center flex-wrap gap-2 p-3 border-0 border-bottom"
                            :class="{'active bg-primary bg-opacity-10 text-primary border-primary border-start border-4': activeJenis && activeJenis.id == j.id}"
                            @click="selectJenis(j)" style="cursor: pointer;">
                            <div>
                                <div class="fw-bold">{{ j.nama_jenis }}</div>
                            </div>
                            <div>
                                <button class="btn btn-link text-secondary p-1" @click.stop="showModalJenis(j)" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <button class="btn btn-link text-danger p-1" @click.stop="deleteJenis(j.id)" title="Hapus">
                                    <i class="bi bi-trash-fill"></i>
                                </button>
                            </div>
                        </div>
                        <div v-if="jenisList.length === 0" class="text-center text-muted py-4">
                            Belum ada Jenis Hafalan
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- KOLOM BAGIAN HAFALAN -->
        <div class="col-md-7">
            <div class="card border-0 shadow-sm rounded-4 h-100" v-if="activeJenis">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-2 px-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h5 class="fw-bold text-dark m-0"><i class="bi bi-list-ol text-success me-2"></i> Bagian dari: {{ activeJenis.nama_jenis }}</h5>
                    <button class="btn btn-sm btn-outline-success shadow-sm rounded-3" @click="showModalBagian()">
                        <i class="bi bi-plus-circle"></i> Tambah Bagian
                    </button>
                </div>
                <div class="card-body px-4 pb-4">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 text-nowrap">
                            <thead class="table-light">
                                <tr>
                                    <th width="80" class="border-0 rounded-start-2 text-center">Urutan</th>
                                    <th class="border-0">Nama {{ activeJenis ? activeJenis.satuan_besar : 'Bagian' }}</th>
                                    <th class="border-0 text-center">Total {{ activeJenis && activeJenis.satuan_kecil ? activeJenis.satuan_kecil : 'Satuan' }}</th>
                                    <th width="120" class="border-0 rounded-end-2 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="border-top-0">
                                <tr v-for="b in bagianList" :key="b.id">
                                    <td class="text-center text-muted fw-bold">{{ b.urutan }}</td>
                                    <td class="fw-semibold text-dark">{{ b.nama_bagian }}</td>
                                    <td class="text-center">
                                        <span class="badge bg-primary bg-opacity-10 text-primary border px-2 py-1" v-if="activeJenis && activeJenis.satuan_kecil">
                                            {{ b.total_satuan_kecil }} {{ activeJenis.satuan_kecil }}
                                        </span>
                                        <span v-else class="text-muted">-</span>
                                    </td>
                                    <td class="text-center">
                                        <button class="btn btn-light btn-sm rounded-circle shadow-sm me-1 text-primary" @click="showModalBagian(b)" title="Edit">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>
                                        <button class="btn btn-light btn-sm rounded-circle shadow-sm text-danger" @click="deleteBagian(b.id)" title="Hapus">
                                            <i class="bi bi-trash-fill"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr v-if="bagianList.length === 0">
                                    <td colspan="4" class="text-center py-5">
                                        <div class="text-muted mb-2"><i class="bi bi-inbox fs-2"></i></div>
                                        <h6 class="fw-semibold">Belum ada bagian untuk {{ activeJenis.nama_jenis }}</h6>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-light border-0" v-else>
                <div class="card-body p-5 d-flex align-items-center justify-content-center">
                    <div class="text-center text-muted">
                        <i class="bi bi-arrow-left-square fs-1 d-block mb-3 text-secondary"></i>
                        Pilih <strong>Jenis Hafalan</strong> di sebelah kiri untuk melihat detail bagiannya.
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- MODAL JENIS HAFALAN -->
    <div class="modal fade" id="modalJenis" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <form @submit.prevent="saveJenis">
                    <div class="modal-header border-bottom-0 pb-0 pt-4 px-4">
                        <h5 class="modal-title fw-bold">{{ formJenis.id ? 'Edit Jenis Hafalan' : 'Tambah Jenis Hafalan' }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="form-floating mb-3">
                            <input type="text" v-model="formJenis.nama_jenis" class="form-control rounded-3" id="inpNamaJenis" placeholder="Nama Jenis" required>
                            <label for="inpNamaJenis">Nama Jenis (Contoh: Al-Qur'an, Alfiyah)</label>
                        </div>
                        <div class="row g-3">
                            <div class="col-12">
                                <div class="form-floating">
                                    <input type="text" v-model="formJenis.satuan_besar" class="form-control rounded-3" id="inpSatBesar" placeholder="Satuan Besar" required>
                                    <label for="inpSatBesar">Satuan Besar (Contoh: Juz, Bab, Fasal)</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating">
                                    <input type="text" v-model="formJenis.satuan_kecil" class="form-control rounded-3" id="inpSatKecil" placeholder="Satuan Kecil">
                                    <label for="inpSatKecil">Satuan Kecil (Opsional - Contoh: Halaman, Bait)</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-top-0 px-4 pb-4 pt-0">
                        <button type="button" class="btn btn-light rounded-3 fw-medium" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-elegant px-4 rounded-3" :disabled="saving">
                            <span v-if="saving" class="spinner-border spinner-border-sm me-1"></span>
                            {{ saving ? 'Menyimpan...' : 'Simpan' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL BAGIAN HAFALAN -->
    <div class="modal fade" id="modalBagian" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <form @submit.prevent="saveBagian">
                    <div class="modal-header border-bottom-0 pb-0 pt-4 px-4">
                        <h5 class="modal-title fw-bold">{{ formBagian.id ? 'Edit Bagian' : 'Tambah Bagian' }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="alert alert-info border-0 rounded-3 mb-4">
                            Mencatat bagian untuk: <strong>{{ activeJenis ? activeJenis.nama_jenis : '' }}</strong>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <div class="form-floating">
                                    <input type="number" v-model="formBagian.urutan" min="1" class="form-control rounded-3" id="inpUrutan" placeholder="Urutan" required>
                                    <label for="inpUrutan">No Urut</label>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="form-floating">
                                    <input type="text" v-model="formBagian.nama_bagian" class="form-control rounded-3" id="inpNamaBagian" placeholder="Nama Bagian" required>
                                    <label for="inpNamaBagian">Nama Bagian (Cth: Juz 1, Bab 1)</label>
                                </div>
                            </div>
                            <div class="col-md-12" v-if="activeJenis && activeJenis.satuan_kecil">
                                <div class="form-floating">
                                    <input type="number" v-model="formBagian.total_satuan_kecil" min="1" class="form-control rounded-3" id="inpTotalSatuan" placeholder="Total">
                                    <label for="inpTotalSatuan">Total {{ activeJenis.satuan_kecil }} pada {{ activeJenis.satuan_besar }} Ini</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-top-0 px-4 pb-4 pt-0">
                        <button type="button" class="btn btn-light rounded-3 fw-medium" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success px-4 rounded-3" :disabled="saving">
                            <span v-if="saving" class="spinner-border spinner-border-sm me-1"></span>
                            {{ saving ? 'Menyimpan...' : 'Simpan' }}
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
            bagianList: [],
            activeJenis: null,
            saving: false,
            
            formJenis: { id: '', nama_jenis: '', satuan_besar: 'Juz', satuan_kecil: 'Halaman' },
            formBagian: { id: '', id_jenis: '', urutan: '', nama_bagian: '', total_satuan_kecil: '' },

            api: {
                dataJenis: '<?= base_url('admin/master_hafalan/dataJenis') ?>',
                saveJenis: '<?= base_url('admin/master_hafalan/saveJenis') ?>',
                delJenis: '<?= base_url('admin/master_hafalan/deleteJenis') ?>',
                
                dataBagian: '<?= base_url('admin/master_hafalan/dataBagian') ?>',
                saveBagian: '<?= base_url('admin/master_hafalan/saveBagian') ?>',
                delBagian: '<?= base_url('admin/master_hafalan/deleteBagian') ?>'
            }
        };
    },
    mounted() {
        this.fetchJenis();
    },
    methods: {
        async fetchJenis() {
            try {
                const res = await fetch(this.api.dataJenis);
                const data = await res.json();
                this.jenisList = data.data || [];
                
                if (this.jenisList.length > 0) {
                    if (!this.activeJenis) {
                        this.selectJenis(this.jenisList[0]);
                    } else {
                        const found = this.jenisList.find(j => j.id == this.activeJenis.id);
                        if (found) this.selectJenis(found);
                        else this.selectJenis(this.jenisList[0]);
                    }
                } else {
                    this.activeJenis = null;
                    this.bagianList = [];
                }
            } catch (e) {
                console.error(e);
            }
        },
        async selectJenis(jenis) {
            this.activeJenis = jenis;
            try {
                const res = await fetch(this.api.dataBagian + '?id_jenis=' + jenis.id);
                const data = await res.json();
                this.bagianList = data.data || [];
            } catch (e) {
                console.error(e);
            }
        },

        // --- MANAGE JENIS ---
        showModalJenis(item = null) {
            if (item) {
                this.formJenis = { 
                    id: item.id, 
                    nama_jenis: item.nama_jenis,
                    satuan_besar: item.satuan_besar,
                    satuan_kecil: item.satuan_kecil
                };
            } else {
                this.formJenis = { id: '', nama_jenis: '', satuan_besar: 'Juz', satuan_kecil: 'Halaman' };
            }
            new bootstrap.Modal(document.getElementById('modalJenis')).show();
        },
        async saveJenis() {
            this.saving = true;
            const form = new FormData();
            form.append('id', this.formJenis.id);
            form.append('nama_jenis', this.formJenis.nama_jenis);
            form.append('satuan_besar', this.formJenis.satuan_besar);
            form.append('satuan_kecil', this.formJenis.satuan_kecil);

            try {
                const res = await fetch(this.api.saveJenis, { method: 'POST', body: form });
                const data = await res.json();
                if (data.ok) {
                    bootstrap.Modal.getInstance(document.getElementById('modalJenis')).hide();
                    this.alertSuccess(data.message);
                    this.fetchJenis();
                } else {
                    Swal.fire('Gagal', data.message, 'error');
                }
            } catch (e) {
                Swal.fire('Error', 'Kesalahan jaringan', 'error');
            } finally {
                this.saving = false;
            }
        },
        async deleteJenis(id) {
            this.confirmDelete(async () => {
                const form = new FormData();
                form.append('id', id);
                const res = await fetch(this.api.delJenis, { method: 'POST', body: form });
                const data = await res.json();
                if (data.ok) {
                    this.alertSuccess(data.message);
                    this.fetchJenis();
                } else {
                    Swal.fire('Gagal', data.message, 'error');
                }
            });
        },

        // --- MANAGE BAGIAN ---
        showModalBagian(item = null) {
            if (!this.activeJenis) return;
            
            if (item) {
                this.formBagian = {
                    id: item.id,
                    id_jenis: item.id_jenis,
                    urutan: item.urutan,
                    nama_bagian: item.nama_bagian,
                    total_satuan_kecil: item.total_satuan_kecil
                };
            } else {
                let nextUrutan = 1;
                if (this.bagianList.length > 0) {
                    nextUrutan = Number(this.bagianList[this.bagianList.length - 1].urutan) + 1;
                }
                this.formBagian = { 
                    id: '', 
                    id_jenis: this.activeJenis.id, 
                    urutan: nextUrutan, 
                    nama_bagian: '', 
                    total_satuan_kecil: '' 
                };
            }
            new bootstrap.Modal(document.getElementById('modalBagian')).show();
        },
        async saveBagian() {
            this.saving = true;
            const form = new FormData();
            for (let key in this.formBagian) {
                form.append(key, this.formBagian[key]);
            }
            try {
                const res = await fetch(this.api.saveBagian, { method: 'POST', body: form });
                const data = await res.json();
                if (data.ok) {
                    bootstrap.Modal.getInstance(document.getElementById('modalBagian')).hide();
                    this.alertSuccess(data.message);
                    this.selectJenis(this.activeJenis);
                } else {
                    Swal.fire('Gagal', data.message, 'error');
                }
            } catch (e) {
                Swal.fire('Error', 'Kesalahan jaringan', 'error');
            } finally {
                this.saving = false;
            }
        },
        async deleteBagian(id) {
            this.confirmDelete(async () => {
                const form = new FormData();
                form.append('id', id);
                const res = await fetch(this.api.delBagian, { method: 'POST', body: form });
                const data = await res.json();
                if (data.ok) {
                    this.alertSuccess(data.message);
                    this.selectJenis(this.activeJenis);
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


