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
            <h3 class="m-0"><i class="bi bi-pencil-square me-2"></i> Input Kehadiran</h3>
            <p><?= esc($jadwal['nama_mapel']) ?> &bull; Kelas <?= esc($jadwal['nama_kelas']) ?> &bull; <?= date('d M Y', strtotime($tanggal)) ?></p>
        </div>
        <div>
            <a href="<?= base_url('guru/absensi') ?>" class="btn btn-light shadow-sm rounded-pill px-3 py-1 py-md-2 btn-sm text-primary fw-semibold">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>

    <div class="px-2 px-md-4">
        <div class="alert alert-info border-0 shadow-sm rounded-3"><i class="bi bi-info-circle-fill me-2"></i> Status Izin/Sakit akan terisi otomatis jika Guru BK telah memprosesnya di absensi utama sekolah.</div>
        
        <form action="<?= base_url('guru/absensi/save') ?>" method="post" ref="absensiForm" @submit="onFormSubmit">
            <input type="hidden" name="ids" value="<?= $jadwal['ids'] ?>">
            <input type="hidden" name="tanggal" value="<?= $tanggal ?>">
            
            <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h5 class="fw-bold text-dark m-0"><i class="bi bi-list-check text-primary me-2"></i> Daftar Siswa</h5>
                    <div>
                        <button type="button" class="btn btn-outline-info btn-sm rounded-pill shadow-sm me-2" data-bs-toggle="modal" data-bs-target="#rfidModal">
                            <i class="bi bi-upc-scan"></i> Absen dengan Kartu
                        </button>
                        <button type="button" class="btn btn-outline-success btn-sm rounded-pill shadow-sm" @click="setSemuaHadir()">
                            <i class="bi bi-check-all"></i> Set Semua Hadir
                        </button>
                    </div>
                </div>
                <div class="card-body px-4 pb-4 mt-2">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 text-nowrap">
                            <thead class="table-light">
                                <tr>
                                    <th width="50" class="border-0 rounded-start-2 text-center">No</th>
                                    <th class="border-0">Nama Siswa</th>
                                    <th class="border-0 text-center" width="460">Kehadiran</th>
                                    <th class="border-0 rounded-end-2">Catatan</th>
                                </tr>
                            </thead>
                            <tbody class="border-top-0">
                                <tr v-for="(s, index) in siswaList" :key="s.id">
                                    <td class="text-center text-muted">{{ index + 1 }}</td>
                                    <td class="fw-bold text-dark">
                                        {{ s.nama }} <span class="badge bg-secondary ms-1">{{ s.kelas_siswa }}</span>
                                        <i v-if="s.is_locked" class="bi bi-lock-fill text-danger ms-1" title="Terkunci (Sesuai presensi utama BK)"></i><br>
                                        <small class="text-muted">{{ s.nis }}</small>
                                    </td>
                                    <td class="text-center">
                                        <!-- Hidden inputs to submit standard form -->
                                        <input type="hidden" :name="'status['+s.id+']'" :value="s.status_pelajaran">
                                        
                                        <template v-for="st in statuses" :key="st">
                                            <input type="radio" class="btn-check" :id="'s_'+s.id+'_'+st" :value="st" v-model="s.status_pelajaran" :disabled="s.is_locked && s.status_pelajaran !== st" autocomplete="off">
                                            <label class="btn btn-sm rounded-pill px-3 mx-1" :class="getBtnClass(st, s.status_pelajaran)" :for="'s_'+s.id+'_'+st">
                                                {{ st }}
                                            </label>
                                        </template>
                                    </td>
                                    <td>
                                        <input type="text" class="form-control form-control-sm rounded-3" :name="'catatan['+s.id+']'" v-model="s.catatan" placeholder="Opsional...">
                                    </td>
                                </tr>
                                <tr v-if="siswaList.length === 0">
                                    <td colspan="4" class="text-center py-4 text-muted">Belum ada data siswa di kelas ini.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="text-end mt-4">
                        <button type="submit" class="btn btn-primary rounded-pill px-5 shadow-sm" :disabled="saving">
                            <span v-if="saving" class="spinner-border spinner-border-sm me-1"></span>
                            {{ saving ? 'Menyimpan...' : 'Simpan Absensi' }}
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- RFID Modal -->
    <div class="modal fade" id="rfidModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold"><i class="bi bi-upc-scan text-primary me-2"></i> Tap Kartu RFID</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center pt-2 pb-4">
                    <p class="text-muted small mb-4">Silakan tap kartu siswa pada scanner. Status akan otomatis berubah menjadi Hadir.</p>
                    
                    <input type="text" class="form-control form-control-lg text-center fw-bold bg-light border-0 mb-3" 
                           id="rfidInput" v-model="rfidInput" @keydown.enter.prevent @keyup.enter.prevent="handleRfidTap" 
                           placeholder="Menunggu tap kartu..." autocomplete="off">
                           
                    <div v-if="rfidMessage" :class="rfidMessageType" class="alert py-2 rounded-3 fw-semibold transition-all">
                        {{ rfidMessage }}
                    </div>
                    
                    <button type="button" class="btn btn-light rounded-pill px-4 mt-2" data-bs-dismiss="modal">Selesai</button>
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
            siswaList: <?= json_encode($siswa) ?>,
            statuses: ['Hadir', 'Izin', 'Sakit', 'Pulang', 'Alpa', 'Bolos'],
            saving: false,
            rfidInput: '',
            rfidMessage: '',
            rfidMessageType: '',
            modalInstance: null
        };
    },
    mounted() {
        window.addEventListener('load', () => {
            if (typeof bootstrap !== 'undefined') {
                // Auto focus when modal opens
                document.getElementById('rfidModal').addEventListener('shown.bs.modal', () => {
                    document.getElementById('rfidInput').focus();
                });
                // Clear message when closed
                document.getElementById('rfidModal').addEventListener('hidden.bs.modal', () => {
                    this.rfidMessage = '';
                    this.rfidInput = '';
                });
            }
        });
    },
    methods: {
        onFormSubmit() {
            this.saving = true;
        },
        handleRfidTap() {
            const uid = this.rfidInput.trim();
            if (!uid) return;
            
            // Find student
            const student = this.siswaList.find(s => s.uid_kartu === uid);
            
            if (student) {
                if (student.is_locked) {
                    this.rfidMessage = `Gagal: ${student.nama} sedang berhalangan (${student.status_pelajaran}).`;
                    this.rfidMessageType = 'alert-warning text-dark';
                } else {
                    student.status_pelajaran = 'Hadir';
                    this.rfidMessage = `Berhasil: ${student.nama} (Hadir)`;
                    this.rfidMessageType = 'alert-success text-success';
                }
            } else {
                this.rfidMessage = "Kartu tidak terdaftar di kelas ini!";
                this.rfidMessageType = 'alert-danger text-danger';
            }
            
            // Clear input and maintain focus for next tap
            this.rfidInput = '';
            setTimeout(() => {
                document.getElementById('rfidInput').focus();
            }, 50);
        },
        setSemuaHadir() {
            this.siswaList.forEach(s => {
                if (!s.is_locked) {
                    s.status_pelajaran = 'Hadir';
                }
            });
        },
        getBtnClass(status, currentStatus) {
            if (status !== currentStatus) {
                if (status === 'Hadir') return 'btn-outline-primary';
                if (status === 'Izin') return 'btn-outline-warning';
                if (status === 'Sakit') return 'btn-outline-info';
                if (status === 'Pulang') return 'btn-outline-secondary';
                if (status === 'Alpa') return 'btn-outline-danger';
                if (status === 'Bolos') return 'btn-outline-dark';
            }
            if (status === 'Hadir') return 'btn-primary';
            if (status === 'Izin') return 'btn-warning text-dark';
            if (status === 'Sakit') return 'btn-info text-dark';
            if (status === 'Pulang') return 'btn-secondary text-white';
            if (status === 'Alpa') return 'btn-danger';
            if (status === 'Bolos') return 'btn-dark';
        }
    }
}).mount('#app');
</script>

<?= view('layout/footer') ?>


