<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<div class="content-wrapper" id="app">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h3 class="fw-bold m-0"><i class="bi bi-toggle-on text-primary me-2"></i> Status Kehadiran Pintar (Izin/Sakit)</h3>
            <p class="text-muted mb-0">Aktifkan saklar Sakit/Izin. Sistem akan otomatis mengisi absen siswa setiap hari agar terhindar dari Alpa.</p>
        </div>
    </div>

    <!-- FILTER -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 glass-panel">
        <div class="card-body p-4">
            <form @submit.prevent class="row g-3">
                <div class="col-md-5">
                    <label class="form-label fw-bold text-muted small">Filter Kelas</label>
                    <select class="form-select" v-model="kelasFilter">
                        <option value="">Semua Kelas</option>
                        <option v-for="kls in kelasList" :key="kls" :value="kls">{{ kls }}</option>
                    </select>
                </div>
                <div class="col-md-7">
                    <label class="form-label fw-bold text-muted small">Cari Nama (Real-time)</label>
                    <input type="text" class="form-control" v-model="namaFilter" placeholder="Ketik nama siswa...">
                </div>
            </form>
        </div>
    </div>

    <!-- TABLE -->
    <div class="card border-0 shadow-sm rounded-4 mb-5">
        <div class="card-body px-4 pb-4 pt-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 text-nowrap">
                    <thead class="table-light">
                        <tr>
                            <th width="50" class="border-0 rounded-start-2 text-center">No</th>
                            <th class="border-0">Nama Siswa</th>
                            <th class="border-0 text-center">Kelas</th>
                            <th class="border-0 rounded-end-2 text-center" width="250">Status Absen (Smart Toggle)</th>
                        </tr>
                    </thead>
                    <tbody class="border-top-0">
                        <tr v-for="(s, index) in filteredSiswa" :key="s.id">
                            <td class="text-center text-muted">{{ index + 1 }}</td>
                            <td>
                                <div class="d-flex align-items-center fw-medium text-dark">
                                    <img v-if="s.gambar" :src="baseUrl + 'uploads/siswa/' + s.gambar" class="rounded-circle me-3 shadow-sm" style="width:40px; height:40px; object-fit:cover;">
                                    <i v-else class="bi bi-person-circle text-muted me-3" style="font-size: 35px;"></i>
                                    <div>
                                        {{ s.nama }}<br>
                                        <small class="text-muted" style="font-size: 11px;">UID: {{ s.uid_kartu || '-' }}</small>
                                    </div>
                                </div>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25 px-2 py-1">{{ s.kelas }}</span>
                            </td>
                            <td class="text-center">
                                <select class="form-select form-select-sm fw-bold border-0 shadow-sm status-select text-center" 
                                    :class="getStatusClass(s.status_absen, s.id)" 
                                    @change="updateStatus(s.id, $event)">
                                    <option value="aktif" :selected="(statusCache[s.id] || s.status_absen) === 'aktif'">🟢 Aktif (Hadir Normal)</option>
                                    <option value="sakit" :selected="(statusCache[s.id] || s.status_absen) === 'sakit'">🟡 Sedang Sakit</option>
                                    <option value="izin" :selected="(statusCache[s.id] || s.status_absen) === 'izin'">🔵 Sedang Izin</option>
                                </select>
                            </td>
                        </tr>
                        
                        <tr v-if="filteredSiswa.length === 0">
                            <td colspan="4" class="text-center py-5">
                                <div class="text-muted mb-2"><i class="bi bi-clipboard-x fs-1"></i></div>
                                <h6 class="fw-semibold">Tidak ada data siswa ditemukan.</h6>
                            </td>
                        </tr>
                    </tbody>
                </table>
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
            siswaList: <?= json_encode($siswa) ?>,
            kelasList: <?= json_encode($kelasList) ?>,
            kelasFilter: '',
            namaFilter: '',
            statusCache: {} // Store selected statuses locally to colorize dropdowns instantly
        };
    },
    computed: {
        filteredSiswa() {
            return this.siswaList.filter(s => {
                const matchKelas = this.kelasFilter === '' || s.kelas === this.kelasFilter;
                const matchNama = this.namaFilter === '' || s.nama.toLowerCase().includes(this.namaFilter.toLowerCase());
                return matchKelas && matchNama;
            });
        }
    },
    methods: {
        getStatusClass(initialStatus, id) {
            const current = this.statusCache[id] || initialStatus;
            if (current === 'sakit') return 'bg-warning bg-opacity-25 text-dark';
            if (current === 'izin') return 'bg-info bg-opacity-25 text-dark';
            return 'bg-success bg-opacity-10 text-success';
        },
        async updateStatus(id, event) {
            const newStatus = event.target.value;
            this.statusCache[id] = newStatus;
            
            const form = new FormData();
            form.append('id', id);
            form.append('status', newStatus);

            try {
                const res = await fetch('<?= base_url('gurubk/status_siswa/update') ?>', {
                    method: 'POST',
                    body: form
                });
                const data = await res.json();
                
                if (data.ok) {
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: 'Status diperbarui',
                        showConfirmButton: false,
                        timer: 1500
                    });
                } else {
                    Swal.fire('Error', data.message, 'error');
                }
            } catch (err) {
                Swal.fire('Error', 'Koneksi gagal', 'error');
            }
        }
    }
}).mount('#app');
</script>

<?= view('layout/footer') ?>


