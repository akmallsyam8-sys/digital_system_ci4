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
    <div class="page-header-card">
        <div>
            <h3 class="m-0"><i class="bi bi-shield-check me-2"></i> <?= $title ?></h3>
            <p>Kelola dispensasi absensi sholat (khusus halangan/haid) bagi siswi secara smart toggle.</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-white text-primary rounded-pill px-3 py-2 fw-semibold shadow-sm">
                <i class="bi bi-gender-female me-1"></i> {{ filteredSiswi.length }} Siswi
            </span>
        </div>
    </div>

    <div class="px-2 px-md-4">
    <!-- FILTER -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
        <div class="card-body p-3 p-md-4">
            <form @submit.prevent class="row g-2 g-md-3">
                <div class="col-12 col-md-5">
                    <label class="form-label fw-bold text-muted small">Filter Kelas</label>
                    <select class="form-select rounded-3" v-model="kelasFilter">
                        <option value="">Semua Kelas</option>
                        <option v-for="kls in kelasList" :key="kls" :value="kls">{{ kls }}</option>
                    </select>
                </div>
                <div class="col-12 col-md-7">
                    <label class="form-label fw-bold text-muted small">Cari Nama / NIS (Real-time)</label>
                    <input type="text" class="form-control rounded-3" v-model="namaFilter" placeholder="Ketik nama atau NIS siswi...">
                </div>
            </form>
        </div>
    </div>

    <!-- TABLE -->
    <div class="card border-0 shadow-sm rounded-4 mb-5 bg-white">
        <div class="card-body px-4 pb-4 pt-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 text-nowrap">
                    <thead class="table-light">
                        <tr>
                            <th width="50" class="border-0 rounded-start-2 text-center">No</th>
                            <th class="border-0">Nama Siswi</th>
                            <th class="border-0 text-center">Kelas</th>
                            <th class="border-0 rounded-end-2 text-center" width="250">Status Dispensasi (Smart Toggle)</th>
                        </tr>
                    </thead>
                    <tbody class="border-top-0">
                        <tr v-for="(s, index) in filteredSiswi" :key="s.id">
                            <td class="text-center text-muted">{{ index + 1 }}</td>
                            <td>
                                <div class="d-flex align-items-center fw-medium text-dark">
                                    <img v-if="s.gambar" :src="baseUrl + 'uploads/siswa/' + s.gambar" class="rounded-circle me-3 shadow-sm" style="width:40px; height:40px; object-fit:cover;">
                                    <i v-else class="bi bi-person-circle text-muted me-3" style="font-size: 35px;"></i>
                                    <div>
                                        {{ s.nama }}<br>
                                        <small class="text-muted" style="font-size: 11px;">NIS: {{ s.nis }}</small>
                                    </div>
                                </div>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25 px-2 py-1">{{ s.kelas || '-' }}</span>
                            </td>
                            <td class="text-center">
                                <select class="form-select form-select-sm fw-bold border-0 shadow-sm text-center" 
                                    :class="getStatusClass(s.id)" 
                                    @change="updateStatus(s, $event)">
                                    <option value="aktif" :selected="!isHaid(s.id)">🟢 Tidak (Aktif Sholat)</option>
                                    <option value="haid" :selected="isHaid(s.id)">🔴 Sedang Haid</option>
                                </select>
                            </td>
                        </tr>
                        
                        <tr v-if="filteredSiswi.length === 0">
                            <td colspan="4" class="text-center py-5">
                                <div class="text-muted mb-2"><i class="bi bi-clipboard-x fs-1"></i></div>
                                <h6 class="fw-semibold">Tidak ada data siswi ditemukan.</h6>
                            </td>
                        </tr>
                    </tbody>
                </table>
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
            baseUrl: '<?= base_url('/') ?>',
            siswiList: <?= json_encode($siswi) ?>,
            kelasList: <?= json_encode($kelasList) ?>,
            kelasFilter: '',
            namaFilter: '',
            statusCache: {} 
        };
    },
    mounted() {
        // Initialize cache with current DB state
        this.siswiList.forEach(s => {
            if (s.active_dispen_id) {
                this.statusCache[s.id] = 'haid';
            } else {
                this.statusCache[s.id] = 'aktif';
            }
        });
    },
    computed: {
        filteredSiswi() {
            return this.siswiList.filter(s => {
                const matchKelas = this.kelasFilter === '' || s.kelas === this.kelasFilter;
                const matchNama = this.namaFilter === '' || 
                                  s.nama.toLowerCase().includes(this.namaFilter.toLowerCase()) ||
                                  s.nis.toLowerCase().includes(this.namaFilter.toLowerCase());
                return matchKelas && matchNama;
            });
        }
    },
    methods: {
        isHaid(id) {
            return this.statusCache[id] === 'haid';
        },
        getStatusClass(id) {
            if (this.isHaid(id)) {
                return 'bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25';
            }
            return 'bg-success bg-opacity-10 text-success';
        },
        async saveToServer(id, status, tanggalMulai = null, tanggalSelesai = null) {
            const form = new FormData();
            form.append('id_siswa', id);
            form.append('status', status);
            if (tanggalMulai) form.append('tanggal_mulai', tanggalMulai);
            if (tanggalSelesai) form.append('tanggal_selesai', tanggalSelesai);

            try {
                const res = await fetch('<?= base_url('gurubk/absensi-agenda/dispensasi/save_ajax') ?>', {
                    method: 'POST',
                    body: form
                });
                const data = await res.json();
                
                if (data.ok) {
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: 'Dispensasi diperbarui',
                        showConfirmButton: false,
                        timer: 1500
                    });
                    this.statusCache[id] = status;
                } else {
                    Swal.fire('Error', 'Gagal menyimpan dispensasi', 'error');
                    // Revert UI on failure
                    this.statusCache[id] = status === 'haid' ? 'aktif' : 'haid';
                    this.$forceUpdate();
                }
            } catch (err) {
                Swal.fire('Error', 'Koneksi gagal', 'error');
                this.statusCache[id] = status === 'haid' ? 'aktif' : 'haid';
                this.$forceUpdate();
            }
        },
        async updateStatus(s, event) {
            const newStatus = event.target.value;
            const originalStatus = this.statusCache[s.id];
            
            if (newStatus === 'haid') {
                // Tampilkan Swal minta tanggal
                let today = new Date();
                let nextWeek = new Date();
                nextWeek.setDate(today.getDate() + 7);
                
                let tMulai = today.toISOString().split('T')[0];
                let tSelesai = nextWeek.toISOString().split('T')[0];
                
                const { value: formValues } = await Swal.fire({
                    title: 'Atur Masa Haid',
                    html:
                        '<label class="form-label small fw-bold text-start w-100">Tanggal Mulai:</label>' +
                        '<input id="swal-input1" class="form-control mb-3" type="date" value="' + tMulai + '">' +
                        '<label class="form-label small fw-bold text-start w-100">Tanggal Selesai (Perkiraan):</label>' +
                        '<input id="swal-input2" class="form-control" type="date" value="' + tSelesai + '">',
                    focusConfirm: false,
                    showCancelButton: true,
                    confirmButtonText: 'Simpan',
                    cancelButtonText: 'Batal',
                    preConfirm: () => {
                        return [
                            document.getElementById('swal-input1').value,
                            document.getElementById('swal-input2').value
                        ]
                    }
                });

                if (formValues) {
                    const [mulai, selesai] = formValues;
                    if (!mulai || !selesai) {
                        Swal.fire('Error', 'Tanggal mulai dan selesai wajib diisi', 'error');
                        event.target.value = originalStatus; // revert dropdown
                        return;
                    }
                    if (mulai > selesai) {
                        Swal.fire('Error', 'Tanggal mulai tidak boleh lebih dari tanggal selesai', 'error');
                        event.target.value = originalStatus; // revert dropdown
                        return;
                    }
                    
                    // Optimistic UI update
                    this.statusCache[s.id] = 'haid';
                    await this.saveToServer(s.id, 'haid', mulai, selesai);
                } else {
                    // Cancelled, revert dropdown
                    event.target.value = originalStatus;
                }
            } else {
                // Aktif (Tidak Haid) -> Hapus / Akhiri masa haid
                Swal.fire({
                    title: 'Akhiri Masa Haid?',
                    text: 'Ini akan menghapus dispensasi aktif untuk siswi ini.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Akhiri',
                    cancelButtonText: 'Batal'
                }).then(async (result) => {
                    if (result.isConfirmed) {
                        this.statusCache[s.id] = 'aktif';
                        await this.saveToServer(s.id, 'aktif');
                    } else {
                        event.target.value = originalStatus; // revert
                    }
                });
            }
        }
    }
}).mount('#app');
</script>

<?= view('layout/footer') ?>


