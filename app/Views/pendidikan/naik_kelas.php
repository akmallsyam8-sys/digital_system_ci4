<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<style>
@media (max-width: 767.98px) {
    .content-wrapper {
        padding: 10px 8px !important;
    }
    .naik-header h3 {
        font-size: 1.25rem !important;
    }
    .naik-header p {
        font-size: 0.82rem !important;
    }
    .control-card .card-header {
        padding: 1rem 1rem 0 1rem !important;
    }
    .control-card .card-body {
        padding: 1rem !important;
    }
    .siswa-card .card-header {
        padding: 1rem 1rem 0 1rem !important;
    }
    .siswa-card .card-body {
        padding: 0.75rem !important;
    }
    .siswa-table th, .siswa-table td {
        padding: 0.55rem 0.45rem !important;
        font-size: 0.82rem !important;
    }
    .siswa-avatar {
        width: 28px !important;
        height: 28px !important;
        font-size: 28px !important;
    }
}
</style>

<div class="content-wrapper" id="app">
    <div class="page-header-card">
        <div>
            <h3 class="m-0"><i class="bi bi-arrow-up-circle-fill me-2"></i> Proses Naik Kelas</h3>
            <p>Pindahkan siswa ke kelas baru atau set kelulusan/alumni secara massal.</p>
        </div>
        <div class="d-none d-sm-block">
            <span class="badge bg-white text-primary px-3 py-2 rounded-pill shadow-sm">
                <i class="bi bi-mortarboard me-1"></i> Manajemen Siswa
            </span>
        </div>
    </div>

    <!-- Panel Kontrol Utama -->
    <div class="row g-2 g-md-4 mb-3 mb-md-4">
        <!-- Panel Kelas Asal -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 h-100 control-card">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
                    <h6 class="fw-bold text-dark m-0"><i class="bi bi-box-arrow-right text-warning me-2"></i> Kelas Asal (Sumber)</h6>
                </div>
                <div class="card-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-medium text-muted small">Pilih Program (Opsional)</label>
                        <select class="form-select rounded-3 bg-light" v-model="filter_program" @change="queueFetch">
                            <option value="">Semua Program</option>
                            <?php foreach ($program as $p): ?>
                                <option value="<?= $p['id'] ?>"><?= esc($p['nama_program']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="form-label fw-medium text-muted small">Pilih Kelas Asal <span class="text-danger">*</span></label>
                        <select class="form-select rounded-3 border-warning bg-light" v-model="filter_kelas" @change="queueFetch">
                            <option value="">-- Pilih Kelas Asal --</option>
                            <option v-for="k in filteredKelasAsal" :key="k.id" :value="k.id">{{ k.nama_kelas }}</option>
                        </select>
                        <div class="form-text text-muted mt-2" style="font-size: 0.78rem;">
                            Pilih kelas untuk memunculkan daftar siswa di bawah.
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Panel Kelas Tujuan -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 h-100 border-primary control-card" style="border-left: 4px solid var(--bs-primary) !important;">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
                    <h6 class="fw-bold text-dark m-0"><i class="bi bi-box-arrow-in-right text-primary me-2"></i> Kelas Tujuan / Tindakan</h6>
                </div>
                <div class="card-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-medium text-muted small">Pilih Kelas Tujuan / Status <span class="text-danger">*</span></label>
                        <select class="form-select rounded-3 border-primary bg-light" v-model="tujuan_kelas">
                            <option value="">-- Pilih Tujuan --</option>
                            <optgroup label="Status Akademik">
                                <option value="0">🎓 Lulus / Pindah ke Alumni</option>
                            </optgroup>
                            <optgroup label="Daftar Kelas">
                                <option v-for="k in allKelas" :key="'tujuan_'+k.id" :value="k.id" :disabled="k.id == filter_kelas">
                                    Pindah ke: {{ k.nama_kelas }}
                                </option>
                            </optgroup>
                        </select>
                    </div>
                    <div class="d-grid mt-4">
                        <button class="btn btn-primary rounded-pill fw-bold py-2 shadow-sm" @click="prosesNaikKelas" :disabled="!isReadyToProcess">
                            <i class="bi bi-check2-circle me-1"></i> Proses Pindah Kelas ({{ selectedSiswa.length }} Siswa)
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Data Siswa -->
    <div class="card border-0 shadow-sm rounded-4 mb-5 siswa-card" v-if="filter_kelas">
        <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h5 class="fw-bold text-dark m-0 fs-6 fs-md-5"><i class="bi bi-people text-info me-2"></i> Siswa di Kelas Asal</h5>
            <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill small">Total: {{ rows.length }} Siswa</span>
        </div>
        <div class="card-body px-4 pb-4 mt-3">
            <div class="alert alert-info border-0 bg-info bg-opacity-10 text-dark rounded-3 d-flex align-items-center p-2 p-md-3 mb-3" v-if="rows.length > 0">
                <i class="bi bi-info-circle-fill text-info fs-5 me-2 me-md-3 flex-shrink-0"></i>
                <div style="font-size: 0.85rem;">
                    Centang siswa yang ingin dipindahkan ke kelas tujuan, atau gunakan <b>Pilih Semua</b>.
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle siswa-table mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="40" class="border-0 rounded-start-2 text-center">
                                <input class="form-check-input" type="checkbox" v-model="selectAll" @change="toggleSelectAll">
                            </th>
                            <th width="45" class="border-0 text-center d-none d-sm-table-cell">No</th>
                            <th class="border-0">Nama Siswa</th>
                            <th class="border-0">NIS</th>
                            <th class="border-0 d-none d-sm-table-cell">L/P</th>
                            <th class="border-0 rounded-end-2 d-none d-md-table-cell">Program</th>
                        </tr>
                    </thead>
                    <tbody class="border-top-0">
                        <tr v-for="(s, idx) in rows" :key="s.id" :class="{'bg-primary bg-opacity-10': isSelected(s.id)}" @click="toggleSelect(s.id)" style="cursor: pointer;">
                            <td class="text-center" @click.stop>
                                <input class="form-check-input" type="checkbox" :value="s.id" v-model="selectedSiswa">
                            </td>
                            <td class="text-center text-muted d-none d-sm-table-cell">{{ idx + 1 }}</td>
                            <td>
                                <div class="d-flex align-items-center fw-semibold text-dark">
                                    <img v-if="s.gambar" :src="'<?= base_url('uploads/siswa') ?>/' + s.gambar" 
                                         class="rounded-circle me-2 shadow-sm siswa-avatar" style="width:34px; height:34px; object-fit:cover;">
                                    <i v-else class="bi bi-person-circle text-muted me-2 siswa-avatar" style="font-size: 34px;"></i>
                                    <div>
                                        <span>{{ s.nama }}</span>
                                        <div class="d-md-none text-muted" style="font-size: 0.72rem;">
                                            <span class="badge bg-light text-muted border me-1">{{ s.jenis_kelamin }}</span>
                                            <span v-if="s.nama_program">{{ s.nama_program }}</span>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="text-muted fw-medium">{{ s.nis }}</td>
                            <td class="text-muted d-none d-sm-table-cell">{{ s.jenis_kelamin }}</td>
                            <td class="d-none d-md-table-cell"><span class="badge bg-secondary">{{ s.nama_program || '-' }}</span></td>
                        </tr>
                        <tr v-if="rows.length === 0 && !loading">
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                Tidak ada siswa di kelas ini.
                            </td>
                        </tr>
                        <tr v-if="loading">
                            <td colspan="6" class="text-center py-5 text-primary">
                                <span class="spinner-border spinner-border-sm me-2"></span> Memuat data...
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <div class="text-center text-muted py-5" v-else>
        <i class="bi bi-arrow-up-circle opacity-25" style="font-size: 3.5rem;"></i>
        <h5 class="mt-3 fs-6">Pilih Kelas Asal Terlebih Dahulu</h5>
        <p class="small">Data siswa akan muncul di sini setelah Anda memilih kelas sumber di panel atas.</p>
    </div>

</div>

<script src="<?= base_url('js/vue.global.prod.js') ?>"></script>
<script>
const { createApp } = Vue;

createApp({
    data() {
        return {
            allKelas: <?= json_encode($kelas) ?>,
            filter_program: '',
            filter_kelas: '',
            tujuan_kelas: '',
            rows: [],
            selectedSiswa: [],
            selectAll: false,
            loading: false,
            debounceTimer: null,
            api: {
                data: '<?= base_url('pendidikan/naik_kelas/data') ?>',
                proses: '<?= base_url('pendidikan/naik_kelas/proses') ?>'
            }
        };
    },
    computed: {
        filteredKelasAsal() {
            if (!this.filter_program) return this.allKelas;
            return this.allKelas.filter(k => k.id_program == this.filter_program);
        },
        isReadyToProcess() {
            return this.selectedSiswa.length > 0 && this.tujuan_kelas !== '';
        }
    },
    watch: {
        filter_program() {
            if (this.filter_kelas) {
                const isValid = this.filteredKelasAsal.some(k => k.id == this.filter_kelas);
                if (!isValid) this.filter_kelas = '';
            }
            this.queueFetch();
        },
        selectedSiswa(val) {
            this.selectAll = (val.length === this.rows.length && this.rows.length > 0);
        }
    },
    methods: {
        queueFetch() {
            if (!this.filter_kelas) {
                this.rows = [];
                this.selectedSiswa = [];
                return;
            }
            clearTimeout(this.debounceTimer);
            this.debounceTimer = setTimeout(() => {
                this.fetchData();
            }, 300);
        },
        async fetchData() {
            this.loading = true;
            this.rows = [];
            this.selectedSiswa = [];
            this.selectAll = false;
            
            const params = new URLSearchParams();
            params.append('id_kelas', this.filter_kelas);
            if (this.filter_program) params.append('id_program', this.filter_program);

            try {
                const res = await fetch(this.api.data + '?' + params.toString());
                const data = await res.json();
                this.rows = data.data || [];
            } catch (e) {
                console.error(e);
            } finally {
                this.loading = false;
            }
        },
        toggleSelectAll() {
            if (this.selectAll) {
                this.selectedSiswa = this.rows.map(s => s.id);
            } else {
                this.selectedSiswa = [];
            }
        },
        toggleSelect(id) {
            const index = this.selectedSiswa.indexOf(id);
            if (index > -1) {
                this.selectedSiswa.splice(index, 1);
            } else {
                this.selectedSiswa.push(id);
            }
        },
        isSelected(id) {
            return this.selectedSiswa.includes(id);
        },
        async prosesNaikKelas() {
            let namaTujuan = '';
            if (this.tujuan_kelas == '0') {
                namaTujuan = 'Lulus / Alumni';
            } else {
                const kt = this.allKelas.find(k => k.id == this.tujuan_kelas);
                namaTujuan = kt ? kt.nama_kelas : 'Kelas Tujuan';
            }

            Swal.fire({
                title: 'Konfirmasi Proses',
                html: `Anda akan memindahkan <b>${this.selectedSiswa.length}</b> siswa ke <b>${namaTujuan}</b>.<br><br>Lanjutkan?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Proses Sekarang!',
                cancelButtonText: 'Batal'
            }).then(async (result) => {
                if (result.isConfirmed) {
                    
                    Swal.fire({
                        title: 'Memproses...',
                        text: 'Harap tunggu.',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    const form = new URLSearchParams();
                    this.selectedSiswa.forEach(id => {
                        form.append('id_siswa[]', id);
                    });
                    form.append('id_kelas_tujuan', this.tujuan_kelas);

                    try {
                        const res = await fetch(this.api.proses, {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                            body: form.toString()
                        });
                        const data = await res.json();

                        if (data.ok) {
                            Swal.fire('Berhasil!', data.message, 'success');
                            this.fetchData(); // Refresh list kelas asal
                            this.tujuan_kelas = '';
                        } else {
                            Swal.fire('Gagal!', data.message, 'error');
                        }
                    } catch (e) {
                        Swal.fire('Error!', 'Terjadi kesalahan sistem', 'error');
                    }
                }
            });
        }
    }
}).mount('#app');
</script>

<?= view('layout/footer') ?>

