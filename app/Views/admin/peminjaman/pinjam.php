<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<div class="content-wrapper" id="app">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h3 class="fw-bold m-0"><i class="bi bi-journal-plus text-primary me-2"></i> Form Peminjaman Buku</h3>
            <p class="text-muted mb-0">Scan kartu RFID atau cari data siswa secara manual.</p>
        </div>
        <a href="<?= base_url('admin/peminjaman') ?>" class="btn btn-light shadow-sm fw-medium rounded-3">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
        </a>
    </div>

    <div class="row g-4 mb-5">
        <!-- 1. CARI BUKU -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-3 px-4">
                    <h5 class="fw-bold text-dark mb-0"><span class="badge bg-primary rounded-circle me-2 p-2">1</span> Cari Buku</h5>
                </div>
                <div class="card-body px-4 pb-4">
                    <div class="input-group mb-4 shadow-sm rounded-3">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" class="form-control border-start-0 ps-0 py-2" 
                               placeholder="Cari Judul atau Kode Buku (B-xx)..."
                               v-model="searchKeyword" @input="searchBuku">
                    </div>
                    
                    <div class="list-group rounded-3 shadow-sm border-0 gap-2">
                        <button v-for="b in books" :key="b.id"
                                type="button" 
                                class="list-group-item list-group-item-action d-flex align-items-center border rounded-3 p-3 transition-all"
                                @click="selectBuku(b)"
                                :class="selectedBuku.id === b.id ? 'active bg-primary border-primary text-white shadow' : 'bg-white text-dark hover-lift'">
                            <div class="me-3">
                                <code class="px-2 py-1 rounded" :class="selectedBuku.id === b.id ? 'bg-white text-primary fw-bold' : 'bg-light text-dark'">{{ b.kode_buku }}</code>
                            </div>
                            <div class="flex-grow-1">
                                <div class="fw-bold fs-6 mb-1">{{ b.judul }}</div>
                                <div :class="selectedBuku.id === b.id ? 'text-white-50' : 'text-muted'" style="font-size: 0.85rem;">
                                    <i class="bi bi-box-seam me-1"></i> Stok Tersedia: <strong>{{ b.stok }}</strong>
                                </div>
                            </div>
                            <div v-if="selectedBuku.id === b.id" class="ms-3">
                                <i class="bi bi-check-circle-fill fs-4 text-white"></i>
                            </div>
                        </button>
                    </div>
                    <div v-if="books.length === 0 && searchKeyword !== ''" class="text-center mt-4 text-muted p-4 bg-light rounded-3">
                        <i class="bi bi-journal-x fs-2 mb-2"></i>
                        <p class="mb-0 fw-medium">Buku tidak ditemukan.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. IDENTITAS PEMINJAM -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-3 px-4">
                    <h5 class="fw-bold text-dark mb-0"><span class="badge bg-success rounded-circle me-2 p-2">2</span> Identitas Peminjam</h5>
                </div>
                <div class="card-body px-4 pb-4">
                    <div v-if="!selectedBuku.id" class="alert alert-warning border-0 bg-warning bg-opacity-10 text-dark p-4 rounded-3 d-flex align-items-center">
                        <i class="bi bi-exclamation-circle-fill fs-3 text-warning me-3"></i>
                        <div>
                            <strong class="d-block mb-1">Pilih Buku Dulu</strong>
                            <span class="small">Silakan pilih buku yang ingin dipinjam pada kolom sebelah kiri terlebih dahulu.</span>
                        </div>
                    </div>
                    
                    <div v-else class="animate__animated animate__fadeIn">
                        <!-- OPSI RFID -->
                        <div class="mb-4">
                            <label class="form-label fw-bold text-muted small"><i class="bi bi-credit-card-2-front me-1"></i> Opsi A: Tap Kartu RFID</label>
                            <input type="text" class="form-control form-control-lg text-center rounded-3 shadow-sm border-0 bg-light py-3 fs-5" 
                                   id="rfid_input"
                                   placeholder="Tempelkan kartu di sini..."
                                   v-model="rfid_code" @input="handleRfid"
                                   autofocus>
                        </div>

                        <div v-if="rfidError" class="alert alert-danger border-0 bg-danger bg-opacity-10 text-danger rounded-3 py-2 px-3 d-flex align-items-center">
                            <i class="bi bi-exclamation-octagon-fill me-2 fs-5"></i> 
                            <span class="fw-medium">Kartu RFID tidak terdaftar di sistem!</span>
                        </div>

                        <div class="position-relative text-center my-4">
                            <hr class="text-muted opacity-25">
                            <span class="position-absolute top-50 start-50 translate-middle bg-white px-3 fw-bold text-muted small rounded-pill border shadow-sm">ATAU</span>
                        </div>

                        <!-- OPSI CARI NAMA -->
                        <div class="mb-4">
                            <label class="form-label fw-bold text-muted small"><i class="bi bi-search me-1"></i> Opsi B: Cari Nama Siswa Manual</label>
                            <div class="input-group shadow-sm rounded-3">
                                <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-person"></i></span>
                                <input type="text" class="form-control border-start-0 ps-0 py-2" 
                                       placeholder="Ketik nama siswa..."
                                       v-model="studentSearchKeyword" @input="searchSiswaManual">
                            </div>
                            
                            <div v-if="manualStudents.length > 0" class="list-group mt-2 border-0 shadow-sm rounded-3 overflow-hidden" style="max-height: 200px; overflow-y: auto;">
                                <button v-for="s in manualStudents" :key="s.id"
                                        type="button"
                                        class="list-group-item list-group-item-action py-3 px-3 d-flex justify-content-between align-items-center flex-wrap gap-2 border-bottom"
                                        @click="selectSiswaManual(s)">
                                    <div>
                                        <div class="fw-bold text-dark mb-1">{{ s.nama }}</div>
                                        <div class="text-muted small"><i class="bi bi-mortarboard me-1"></i> {{ s.kelas }}</div>
                                    </div>
                                    <i class="bi bi-chevron-right text-muted"></i>
                                </button>
                            </div>
                        </div>

                        <div v-if="selectedSiswa.id">
                            <!-- PROFIL TERPILIH -->
                            <div class="card bg-primary bg-opacity-10 border-primary border-opacity-25 rounded-4 shadow-sm mb-4">
                                <div class="card-body d-flex align-items-center p-3">
                                    <img v-if="selectedSiswa.gambar" :src="'<?= base_url('uploads/siswa') ?>/' + selectedSiswa.gambar" 
                                         style="width:55px; height:55px; object-fit:cover;" class="rounded-circle me-3 shadow-sm border border-white border-2">
                                    <div v-else class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3 shadow-sm" style="width:55px; height:55px;">
                                        <i class="bi bi-person-fill fs-3"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1 fw-bold text-dark">{{ selectedSiswa.nama }}</h6>
                                        <span class="badge bg-primary bg-opacity-25 text-primary border border-primary border-opacity-25 px-2 py-1"><i class="bi bi-mortarboard-fill me-1"></i> {{ selectedSiswa.kelas }}</span>
                                    </div>
                                    <button class="btn btn-light btn-sm rounded-circle shadow-sm text-danger" @click="selectedSiswa = {}" title="Ganti Siswa">
                                        <i class="bi bi-x-lg"></i>
                                    </button>
                                </div>
                            </div>

                            <button @click="prosesPinjam"
                                    class="btn btn-elegant btn-lg w-100 shadow-sm py-3 rounded-4 fw-bold fs-5 d-flex justify-content-center align-items-center"
                                    :disabled="isSubmitting">
                                <span v-if="isSubmitting">
                                    <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Memproses...
                                </span>
                                <span v-else>
                                    <i class="bi bi-check-circle-fill me-2"></i> Konfirmasi Peminjaman
                                </span>
                            </button>
                        </div>
                    </div>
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
            searchKeyword: '',
            books: [],
            selectedBuku: {},
            
            rfid_code: '',
            studentSearchKeyword: '',
            manualStudents: [],
            selectedSiswa: {},
            rfidError: false,
            isSubmitting: false
        }
    },
    methods: {
        searchBuku() {
            if (this.searchKeyword.length < 1) {
                this.books = [];
                return;
            }
            fetch('<?= base_url('admin/peminjaman/searchBuku') ?>?keyword=' + this.searchKeyword)
                .then(res => res.json())
                .then(data => {
                    this.books = data;
                });
        },
        selectBuku(b) {
            this.selectedBuku = b;
            this.rfid_code = '';
            this.selectedSiswa = {};
            this.rfidError = false;
            this.studentSearchKeyword = '';
            this.manualStudents = [];
            setTimeout(() => {
                document.getElementById('rfid_input').focus();
            }, 100);
        },
        handleRfid() {
            if (this.rfid_code.length >= 8) {
                this.fetchSiswa();
            } else {
                this.rfidError = false;
            }
        },
        fetchSiswa() {
            fetch('<?= base_url('admin/peminjaman/searchSiswa') ?>?rfid=' + this.rfid_code)
                .then(res => res.json())
                .then(res => {
                    if (res.status === 'success') {
                        this.selectedSiswa = res.data;
                        this.rfidError = false;
                    } else {
                        this.selectedSiswa = {};
                        this.rfidError = true;
                    }
                });
        },
        searchSiswaManual() {
            if (this.studentSearchKeyword.length < 2) {
                this.manualStudents = [];
                return;
            }
            fetch('<?= base_url('admin/peminjaman/searchSiswaManual') ?>?keyword=' + this.studentSearchKeyword)
                .then(res => res.json())
                .then(data => {
                    this.manualStudents = data;
                });
        },
        selectSiswaManual(s) {
            this.selectedSiswa = s;
            this.manualStudents = [];
            this.studentSearchKeyword = '';
            this.rfidError = false;
            this.rfid_code = '';
        },
        prosesPinjam() {
            this.isSubmitting = true;
            let formData = new FormData();
            formData.append('id_siswa', this.selectedSiswa.id);
            formData.append('id_buku', this.selectedBuku.id);

            fetch('<?= base_url('admin/peminjaman/prosesPinjam') ?>', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(res => {
                if (res.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: 'Peminjaman buku telah berhasil dicatat.',
                        showConfirmButton: false,
                        timer: 2000
                    }).then(() => {
                        window.location.href = '<?= base_url('admin/peminjaman') ?>';
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: res.message
                    });
                    this.isSubmitting = false;
                }
            })
            .catch(err => {
                Swal.fire({
                    icon: 'error',
                    title: 'Kesalahan Sistem',
                    text: err
                });
                this.isSubmitting = false;
            });
        }
    }
}).mount('#app');
</script>

<?= view('layout/footer') ?>

