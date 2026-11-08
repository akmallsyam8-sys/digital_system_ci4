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
            <div class="col-md-7">
                <span class="badge bg-black bg-opacity-20 text-white rounded-pill px-3 py-2 mb-2">
                    <i class="bi bi-mortarboard-fill me-1"></i> Manajemen Pengguna
                </span>
                <h3 class="page-title text-white mb-2">Data Santri / Siswa</h3>
                <p class="page-subtitle text-white-50 mb-0">Kelola data profil santri, penempatan kelas, dan kartu RFID presensi.</p>
            </div>
            <div class="col-md-5 text-md-end mt-3 mt-md-0 d-flex flex-wrap gap-2 justify-content-md-end">
                <button class="btn btn-outline-light rounded-pill px-3 shadow-sm fw-semibold" @click="openImport">
                    <i class="bi bi-file-earmark-excel me-1"></i> Import Excel
                </button>
                <button class="btn btn-light rounded-pill px-4 shadow-sm fw-semibold" @click="openAdd">
                    <i class="bi bi-person-plus-fill me-1"></i> Tambah Siswa
                </button>
            </div>
        </div>
    </div>

    <div class="px-2 px-md-4">
        <!-- SEARCH & FILTER -->
        <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
            <div class="card-body p-3 p-md-4">
                <div class="row g-2 g-md-3">
                    <div class="col-12 col-md-4">
                        <label class="form-label small fw-semibold text-muted mb-1">Filter Program</label>
                        <select v-model="filters.id_program" class="form-select rounded-pill" @change="queueFetch">
                            <option value="">Semua Program</option>
                            <?php foreach ($program as $p): ?>
                                <option value="<?= $p['id'] ?>"><?= esc($p['nama_program']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label small fw-semibold text-muted mb-1">Filter Kelas</label>
                        <select v-model="filters.id_kelas" class="form-select rounded-pill" @change="queueFetch">
                            <option value="">Semua Kelas</option>
                            <option v-for="k in filteredFilterKelas" :key="k.id" :value="k.id">{{ k.nama_kelas }}</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label small fw-semibold text-muted mb-1">Pencarian</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0 rounded-start-pill text-muted"><i class="bi bi-search"></i></span>
                            <input type="text" v-model="filters.keyword" class="form-control bg-light border-0 rounded-end-pill" placeholder="Cari nama atau NIS..." @input="queueFetch">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- TABLE -->
        <div class="card border-0 shadow-sm rounded-4 mb-5 bg-white">
            <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-3 px-md-4">
                <h5 class="fw-bold text-dark m-0"><i class="bi bi-list-ul text-primary me-2"></i> Daftar Santri / Siswa</h5>
            </div>
            <div class="card-body px-3 px-md-4 pb-4 mt-2">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 text-nowrap">
                        <thead class="table-light">
                            <tr>
                                <th width="60" class="border-0 rounded-start-2 text-center">No</th>
                                <th class="border-0">Siswa</th>
                                <th class="border-0">NIS</th>
                                <th class="border-0">Kelas</th>
                                <th class="border-0 text-center">JK</th>
                                <th class="border-0">Program</th>
                                <th class="border-0">UID Kartu</th>
                                <th width="120" class="border-0 rounded-end-2 text-center">Aksi</th>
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
                                        <div>
                                            <div>{{ s.nama }}</div>
                                            <div v-if="s.alamat" class="text-muted small fw-normal"><i class="bi bi-geo-alt me-1 text-danger"></i>{{ s.alamat }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="badge bg-light text-dark border px-2 py-1">{{ s.nis }}</span></td>
                                <td><span class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-25 rounded-pill px-3 py-1">{{ s.kelas || '-' }}</span></td>
                                <td class="text-center"><span class="badge bg-light text-dark border rounded-circle" style="width:26px; height:26px; display:inline-flex; align-items:center; justify-content:center;">{{ s.jenis_kelamin === 'P' ? 'P' : 'L' }}</span></td>
                                <td><span class="badge bg-secondary rounded-pill px-3 py-1">{{ s.nama_program || '-' }}</span></td>
                                <td>
                                    <span v-if="s.uid_kartu" class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-25 rounded-pill px-3 py-1"><i class="bi bi-credit-card-2-front me-1"></i> {{ s.uid_kartu }}</span>
                                    <span v-else class="text-muted small fst-italic">Belum ada</span>
                                </td>
                                <td class="text-center">
                                    <button class="btn btn-light btn-sm rounded-circle me-2 shadow-sm text-primary" @click="openEdit(s)" title="Edit">
                                        <i class="bi bi-pencil-fill"></i>
                                    </button>
                                    <button class="btn btn-light btn-sm rounded-circle shadow-sm text-danger" @click="deleteSiswa(s)" title="Hapus">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr v-if="rows.length === 0">
                                <td colspan="8" class="text-center py-5">
                                    <div class="text-muted mb-2"><i class="bi bi-people fs-1"></i></div>
                                    <h6 class="fw-semibold text-muted">Belum ada data siswa</h6>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- ================= MODAL ================= -->
    <div class="modal fade" id="modalSiswa" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <form @submit.prevent="saveSiswa">
                    <div class="modal-header border-bottom-0 pb-0 pt-4 px-4">
                        <h5 class="modal-title fw-bold">{{ form.id ? 'Edit Siswa' : 'Tambah Siswa Baru' }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4">
                        <input type="hidden" v-model="form.id">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" v-model="form.nis" class="form-control rounded-3" id="siswaNis" placeholder="NIS" required>
                                    <label for="siswaNis">NIS</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <select v-model="form.id_kelas" class="form-select rounded-3" id="siswaKelas">
                                        <option value="">-- Pilih Kelas --</option>
                                        <option v-for="k in filteredKelas" :key="k.id" :value="k.id">{{ k.nama_kelas }}</option>
                                    </select>
                                    <label for="siswaKelas">Kelas</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <select v-model="form.jenis_kelamin" class="form-select rounded-3" id="siswaJk" required>
                                        <option value="L">Laki-laki</option>
                                        <option value="P">Perempuan</option>
                                    </select>
                                    <label for="siswaJk">Jenis Kelamin</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <select v-model="form.id_program" class="form-select rounded-3" id="siswaProgram">
                                        <option value="">-- Pilih Program --</option>
                                        <?php foreach ($program as $p): ?>
                                            <option value="<?= $p['id'] ?>"><?= esc($p['nama_program']) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <label for="siswaProgram">Program Utama</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" v-model="form.nama" class="form-control rounded-3" id="siswaNama" placeholder="Nama Lengkap" required>
                                    <label for="siswaNama">Nama Lengkap</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" v-model="form.password" class="form-control rounded-3" id="siswaPass" placeholder="Password" required>
                                    <label for="siswaPass">Password</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" list="listKota" v-model="form.alamat" class="form-control rounded-3" id="siswaAlamat" placeholder="Alamat / Kota">
                                    <label for="siswaAlamat">Alamat / Asal Kota (Opsional)</label>
                                    <datalist id="listKota">
                                        <option v-for="k in daftarKota" :key="k" :value="k">{{ k }}</option>
                                    </datalist>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="date" v-model="form.tanggal_lahir" class="form-control rounded-3" id="siswaTanggalLahir" placeholder="Tanggal Lahir">
                                    <label for="siswaTanggalLahir">Tanggal Lahir (Opsional)</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" v-model="form.uid_kartu" class="form-control rounded-3" id="siswaUid" placeholder="UID Kartu">
                                    <label for="siswaUid">UID Kartu (RFID)</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-control rounded-3 py-2 px-3 bg-light">
                                    <label class="form-label small fw-semibold text-muted mb-1">Foto Profil (Opsional, Maks 2MB)</label>
                                    <input type="file" ref="fotoInput" class="form-control form-control-sm border-0 bg-transparent px-0" accept="image/*">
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

    <!-- ================= MODAL IMPORT ================= -->
    <div class="modal fade" id="modalImport" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <form @submit.prevent="importExcel">
                    <div class="modal-header border-bottom-0 pb-0 pt-4 px-4">
                        <h5 class="modal-title fw-bold"><i class="bi bi-file-earmark-excel text-success me-2"></i> Import Data Siswa</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="alert alert-info border-0 bg-info bg-opacity-10 text-dark rounded-3 p-3 mb-4">
                            <p class="fw-semibold mb-2"><i class="bi bi-info-circle me-1"></i> Format Kolom Excel:</p>
                            <table class="table table-sm table-borderless mb-0 bg-transparent">
                                <tbody>
                                    <tr><td class="fw-bold text-primary" width="30">A</td><td>NIS (Wajib)</td></tr>
                                    <tr><td class="fw-bold text-primary">B</td><td>Nama Siswa (Wajib)</td></tr>
                                    <tr><td class="fw-bold text-primary">C</td><td>Password <span class="text-muted">(Opsional, default: NIS)</span></td></tr>
                                    <tr><td class="fw-bold text-primary">D</td><td>Kelas <span class="text-muted">(Opsional)</span></td></tr>
                                    <tr><td class="fw-bold text-primary">E</td><td>UID Kartu <span class="text-muted">(Opsional)</span></td></tr>
                                    <tr><td class="fw-bold text-primary">F</td><td>Jenis Kelamin <span class="text-muted">(L/P)</span></td></tr>
                                    <tr><td class="fw-bold text-primary">G</td><td>Program <span class="text-muted">(Sesuai Nama Program di Master)</span></td></tr>
                                    <tr><td class="fw-bold text-primary">H</td><td>Alamat / Kota <span class="text-muted">(Opsional, Contoh: Bogor)</span></td></tr>
                                    <tr><td class="fw-bold text-primary">I</td><td>Tanggal Lahir <span class="text-muted">(Opsional, Format: YYYY-MM-DD)</span></td></tr>
                                </tbody>
                            </table>
                            <hr class="border-info opacity-25">
                            <div class="text-end">
                                <a href="<?= base_url('admin/siswa/download-template') ?>" class="btn btn-light btn-sm rounded-3 fw-medium text-primary shadow-sm">
                                    <i class="bi bi-download"></i> Download Template Excel
                                </a>
                            </div>
                        </div>
                        <div class="form-control rounded-3 py-2 px-3 bg-light border-dashed">
                            <label class="form-label small fw-semibold text-muted mb-1">Unggah File Excel (.xls / .xlsx)</label>
                            <input type="file" ref="excelInput" class="form-control form-control-sm border-0 bg-transparent px-0" accept=".xls,.xlsx" required>
                        </div>
                    </div>
                    <div class="modal-footer border-top-0 px-4 pb-4 pt-0">
                        <button type="button" class="btn btn-light rounded-3 fw-medium" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success px-4 rounded-3 shadow-sm" :disabled="importing">
                            <span v-if="importing" class="spinner-border spinner-border-sm me-1"></span>
                            {{ importing ? 'Mengimpor...' : 'Mulai Import' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>

<script src="<?= base_url('js/daftar_kota.js') ?>"></script>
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
                id_program: ''
            },
            form: {
                id: '',
                nis: '',
                nama: '',
                password: '',
                id_kelas: '',
                uid_kartu: '',
                jenis_kelamin: 'L',
                alamat: '',
                tanggal_lahir: '',
                id_program: ''
            },
            alert: {
                message: '',
                type: 'alert-info'
            },
            daftarKota: typeof DAFTAR_KOTA_INDONESIA !== 'undefined' ? DAFTAR_KOTA_INDONESIA : [],
            debounceTimer: null,
            importing: false,
            allKelas: <?= json_encode($kelas) ?>,
            api: {
                data: '<?= base_url('admin/siswa/data') ?>',
                save: '<?= base_url('admin/siswa/save') ?>',
                del: '<?= base_url('admin/siswa/delete') ?>',
                import: '<?= base_url('admin/siswa/import') ?>'
            }
        };
    },
    mounted() {
        this.fetchSiswa();
    },
    computed: {
        filteredKelas() {
            if (!this.form.id_program) {
                return this.allKelas;
            }
            return this.allKelas.filter(k => k.id_program == this.form.id_program);
        },
        filteredFilterKelas() {
            if (!this.filters.id_program) {
                return this.allKelas;
            }
            return this.allKelas.filter(k => k.id_program == this.filters.id_program);
        }
    },
    watch: {
        'form.id_program': function(newVal, oldVal) {
            // Jika kelas yang dipilih saat ini tidak termasuk dalam program baru, reset kelas
            if (this.form.id_kelas) {
                const isValid = this.filteredKelas.some(k => k.id == this.form.id_kelas);
                if (!isValid) {
                    this.form.id_kelas = '';
                }
            }
        },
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
            this.form = { id: '', nis: '', nama: '', password: '', id_kelas: '', uid_kartu: '', jenis_kelamin: 'L', alamat: '', tanggal_lahir: '', id_program: '' };
            if(this.$refs.fotoInput) this.$refs.fotoInput.value = '';
            this.showModal();
        },
        openEdit(s) {
            this.form = {
                id: s.id,
                nis: s.nis || '',
                nama: s.nama || '',
                password: s.password || '',
                id_kelas: s.id_kelas || '',
                uid_kartu: s.uid_kartu || '',
                jenis_kelamin: s.jenis_kelamin || 'L',
                alamat: s.alamat || '',
                tanggal_lahir: s.tanggal_lahir || '',
                id_program: s.id_program || ''
            };
            if(this.$refs.fotoInput) this.$refs.fotoInput.value = '';
            this.showModal();
        },
        async saveSiswa() {
            const form = new FormData();
            form.append('id', this.form.id || '');
            form.append('nis', this.form.nis || '');
            form.append('nama', this.form.nama || '');
            form.append('password', this.form.password || '');
            form.append('id_kelas', this.form.id_kelas || '');
            form.append('uid_kartu', this.form.uid_kartu || '');
            form.append('jenis_kelamin', this.form.jenis_kelamin || 'L');
            form.append('alamat', this.form.alamat || '');
            form.append('tanggal_lahir', this.form.tanggal_lahir || '');
            form.append('id_program', this.form.id_program || '');

            const fileInput = this.$refs.fotoInput;
            if (fileInput.files.length > 0) {
                form.append('gambar', fileInput.files[0]);
            }

            const res = await fetch(this.api.save, {
                method: 'POST',
                body: form
            });
            const data = await res.json();
            if (!data.ok) {
                this.showAlert(data.message || 'Gagal menyimpan siswa.', 'alert-danger');
                return;
            }
            this.hideModal();
            this.fetchSiswa();
            this.showAlert('Data siswa berhasil disimpan.', 'alert-success');
        },
        async deleteSiswa(s) {
            Swal.fire({
                title: 'Hapus data siswa?',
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
                        this.showAlert(data.message || 'Gagal menghapus siswa.', 'alert-danger');
                        return;
                    }
                    this.fetchSiswa();
                    this.showAlert('Data siswa telah dihapus.', 'alert-success');
                }
            });
        },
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
        },
        showModal() {
            const modalEl = document.getElementById('modalSiswa');
            const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
            modal.show();
        },
        hideModal() {
            const modalEl = document.getElementById('modalSiswa');
            const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
            modal.hide();
        },
        openImport() {
            if(this.$refs.excelInput) this.$refs.excelInput.value = '';
            const modalEl = document.getElementById('modalImport');
            const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
            modal.show();
        },
        async importExcel() {
            const fileInput = this.$refs.excelInput;
            if (fileInput.files.length === 0) {
                this.showAlert('Silakan pilih file Excel terlebih dahulu.', 'alert-danger');
                return;
            }

            this.importing = true;
            const form = new FormData();
            form.append('file_excel', fileInput.files[0]);

            Swal.fire({
                title: 'Sedang Memproses...',
                html: 'Mohon tunggu sebentar, data sedang diimpor.',
                allowOutsideClick: false,
                showConfirmButton: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            try {
                const res = await fetch(this.api.import, {
                    method: 'POST',
                    body: form
                });
                const data = await res.json();
                if (!data.ok) {
                    Swal.fire('Gagal!', data.message || 'Gagal mengimpor data.', 'error');
                } else {
                    const modalEl = document.getElementById('modalImport');
                    const modal = bootstrap.Modal.getInstance(modalEl);
                    if (modal) modal.hide();
                    this.fetchSiswa();
                    
                    if (data.failed_rows && data.failed_rows.length > 0) {
                        let htmlTable = '<div class="table-responsive mt-3"><table class="table table-sm table-bordered text-start" style="font-size:0.85rem"><thead><tr class="table-danger"><th>Baris</th><th>NIS</th><th>Nama</th><th>Alasan</th></tr></thead><tbody>';
                        data.failed_rows.forEach(r => {
                            htmlTable += `<tr><td>${r.row}</td><td>${r.nis}</td><td>${r.nama}</td><td class="text-danger">${r.reason}</td></tr>`;
                        });
                        htmlTable += '</tbody></table></div>';
                        
                        Swal.fire({
                            icon: 'warning',
                            title: 'Selesai Sebagian',
                            html: `<p class="mb-1">${data.message}</p><p class="text-danger fw-semibold mb-2">Beberapa baris gagal diimpor:</p> ${htmlTable}`,
                            width: '600px',
                            confirmButtonText: 'Tutup'
                        });
                    } else {
                        Swal.fire('Sukses!', data.message || 'Data berhasil diimpor.', 'success');
                    }
                }
            } catch (e) {
                Swal.fire('Error!', 'Terjadi kesalahan jaringan atau server.', 'error');
            } finally {
                this.importing = false;
            }
        }
    }
}).mount('#app');
</script>

<?= view('layout/footer') ?>


