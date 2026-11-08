<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<div class="content-wrapper" id="app">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h3 class="fw-bold m-0"><i class="bi bi-link-45deg text-primary me-2"></i> Pengaturan Integrasi API</h3>
            <p class="text-muted mb-0">Kelola koneksi eksternal: Web Pembayaran SPP (Pesantren Pay) & Dompet Uang Saku (SmartPay).</p>
        </div>
    </div>

    <!-- TAB PILIHAN LAYANAN -->
    <ul class="nav nav-pills mb-4 bg-white p-2 rounded-4 shadow-sm" role="tablist">
        <li class="nav-item me-2" role="presentation">
            <button class="nav-link rounded-pill px-4" :class="activeTab === 1 ? 'active' : ''" @click="activeTab = 1" type="button">
                <i class="bi bi-credit-card-2-front-fill me-2"></i> Pesantren Pay (SPP)
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link rounded-pill px-4" :class="activeTab === 2 ? 'active' : ''" @click="activeTab = 2" type="button">
                <i class="bi bi-wallet2 me-2"></i> SmartPay (Uang Saku Santri)
            </button>
        </li>
    </ul>

    <div class="row g-4">
        <!-- FORM PENGATURAN -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <form @submit.prevent="saveCurrentSettings">
                        <!-- Header Layanan Terpilih -->
                        <div class="d-flex align-items-center gap-2 mb-4 pb-2 border-bottom">
                            <i class="bi fs-4 text-primary" :class="activeTab === 1 ? 'bi-credit-card-2-front-fill' : 'bi-wallet-fill'"></i>
                            <h5 class="fw-bold mb-0">{{ currentForm.nama_layanan }}</h5>
                        </div>

                        <!-- Status Integrasi -->
                        <div class="p-3 mb-4 rounded-3 d-flex align-items-center justify-content-between" :class="currentForm.is_active ? 'bg-success-subtle text-success-emphasis border border-success' : 'bg-secondary-subtle text-secondary-emphasis border border-secondary'">
                            <div class="d-flex align-items-center gap-3">
                                <i class="bi fs-3" :class="currentForm.is_active ? 'bi-check-circle-fill text-success' : 'bi-slash-circle-fill text-secondary'"></i>
                                <div>
                                    <h6 class="fw-bold mb-0">Status Layanan</h6>
                                    <small>{{ currentForm.is_active ? 'Layanan aktif dan dapat diakses santri' : 'Layanan sedang dinonaktifkan sementara (mode pemeliharaan)' }}</small>
                                </div>
                            </div>
                            <div class="form-check form-switch fs-4 mb-0">
                                <input class="form-check-input" type="checkbox" role="switch" v-model="currentForm.is_active" :id="'switchActive_' + activeTab">
                            </div>
                        </div>

                        <!-- Nama Layanan -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">Nama Layanan / Modul</label>
                            <input type="text" class="form-control form-control-lg" v-model="currentForm.nama_layanan" required>
                            <small class="text-muted">Label identifikasi modul untuk keperluan administrasi.</small>
                        </div>

                        <!-- URL Portal Siswa -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">URL Portal Siswa</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-muted"><i class="bi bi-globe"></i></span>
                                <input type="url" class="form-control" v-model="currentForm.portal_url" required>
                            </div>
                            <small class="text-muted" v-if="activeTab === 1">
                                Siswa akan diarahkan ke: <code>{{ (currentForm.portal_url || 'https://...').replace(/\/$/, '') }}/{NIS}</code>
                            </small>
                            <small class="text-muted" v-else>
                                Siswa akan diarahkan ke: <code>{{ (currentForm.portal_url || 'http://...').replace(/\/$/, '') }}/{NIS}</code>
                            </small>
                        </div>

                        <!-- URL API Endpoint -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">URL API Endpoint (REST API)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-muted"><i class="bi bi-hdd-network"></i></span>
                                <input type="url" class="form-control" v-model="currentForm.api_url" placeholder="Opsional (misal: http://.../api/v1)">
                            </div>
                            <small class="text-muted">Alamat endpoint REST API antar server (opsional, jika sinkronisasi data aktif).</small>
                        </div>

                        <!-- API Key -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">API Secret Key</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-muted"><i class="bi bi-key-fill"></i></span>
                                <input :type="showApiKey ? 'text' : 'password'" class="form-control font-monospace" v-model="currentForm.api_key" placeholder="Opsional token rahasia...">
                                <button class="btn btn-outline-secondary" type="button" @click="showApiKey = !showApiKey" title="Tampilkan/Sembunyikan Kunci">
                                    <i class="bi" :class="showApiKey ? 'bi-eye-slash-fill' : 'bi-eye-fill'"></i>
                                </button>
                            </div>
                            <small class="text-muted">Kunci otentikasi header HTTP (<code>X-API-KEY</code>) untuk pertukaran data server.</small>
                        </div>

                        <hr class="my-4">

                        <div class="d-flex justify-content-end align-items-center">
                            <button type="submit" class="btn btn-primary px-5 shadow-sm" :disabled="loading">
                                <span v-if="loading" class="spinner-border spinner-border-sm me-2"></span>
                                <i v-else class="bi bi-check-lg me-2"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- PANDUAN SAMPING -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 mb-4 bg-primary-subtle text-primary-emphasis">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3"><i class="bi bi-shield-lock-fill me-2"></i> Panduan Pengaturan</h5>
                    <div v-if="activeTab === 1">
                        <p class="small mb-2"><strong>Modul Pesantren Pay (SPP):</strong></p>
                        <p class="small text-muted mb-3">Menghubungkan portal keuangan santri untuk pengecekan kartu SPP 12 bulan, tagihan berkala, dan bukti kuitansi resmi.</p>
                        <ul class="small ps-3 mb-0">
                            <li class="mb-2">Menu siswa: <strong>Pembayaran SPP</strong></li>
                            <li class="mb-0">Format akses: <code>{PORTAL_URL}/{NIS}</code></li>
                        </ul>
                    </div>
                    <div v-else>
                        <p class="small mb-2"><strong>Modul SmartPay (Uang Saku):</strong></p>
                        <p class="small text-muted mb-3">Menghubungkan dompet digital uang saku santri untuk pengecekan sisa saldo jajan, mutasi belanja kantin/koperasi, dan histori top-up.</p>
                        <ul class="small ps-3 mb-0">
                            <li class="mb-2">Menu siswa: <strong>Uang Saku & Saldo</strong></li>
                            <li class="mb-0">Format akses: <code>{PORTAL_URL}/{NIS}</code></li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-info-circle-fill text-info me-2"></i> Informasi Sistem</h6>
                    <div class="d-flex flex-column gap-2 small">
                        <div>
                            <span class="text-muted d-block">Tabel Database:</span>
                            <code class="text-dark bg-light px-2 py-1 rounded">tb_pengaturan_api (ID: {{ activeTab }})</code>
                        </div>
                        <div>
                            <span class="text-muted d-block">Mode Pengujian Lokal:</span>
                            <span class="text-success fw-semibold"><i class="bi bi-check-circle me-1"></i> Mendukung http://localhost</span>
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
            loading: false,
            showApiKey: false,
            activeTab: 1,
            forms: {
                1: {
                    id: 1,
                    nama_layanan: `<?= esc($paymentSettings['nama_layanan'] ?? 'Pesantren Pay (Web Pembayaran SPP)') ?>`,
                    portal_url:   `<?= esc($paymentSettings['portal_url'] ?? '') ?>`,
                    api_url:      `<?= esc($paymentSettings['api_url'] ?? '') ?>`,
                    api_key:      `<?= esc($paymentSettings['api_key'] ?? '') ?>`,
                    is_active:    <?= !empty($paymentSettings['is_active']) ? 'true' : 'false' ?>
                },
                2: {
                    id: 2,
                    nama_layanan: `<?= esc($smartpaySettings['nama_layanan'] ?? 'SmartPay (Uang Saku & Saldo Jajan)') ?>`,
                    portal_url:   `<?= esc($smartpaySettings['portal_url'] ?? '') ?>`,
                    api_url:      `<?= esc($smartpaySettings['api_url'] ?? '') ?>`,
                    api_key:      `<?= esc($smartpaySettings['api_key'] ?? '') ?>`,
                    is_active:    <?= !empty($smartpaySettings['is_active']) ? 'true' : 'false' ?>
                }
            }
        };
    },
    computed: {
        currentForm() {
            return this.forms[this.activeTab];
        }
    },
    methods: {
        async saveCurrentSettings() {
            this.loading = true;
            const form = new FormData();
            form.append('id', this.currentForm.id);
            form.append('nama_layanan', this.currentForm.nama_layanan);
            form.append('portal_url', this.currentForm.portal_url);
            form.append('api_url', this.currentForm.api_url);
            form.append('api_key', this.currentForm.api_key);
            if (this.currentForm.is_active) {
                form.append('is_active', '1');
            }

            try {
                const res = await fetch('<?= base_url('admin/pengaturan_api/save') ?>', {
                    method: 'POST',
                    body: form
                });
                const data = await res.json();
                
                if (data.ok) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Tersimpan!',
                        text: data.message,
                        timer: 2000,
                        showConfirmButton: false
                    });
                    setTimeout(() => window.location.reload(), 1500);
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: data.message || 'Terjadi kesalahan sistem'
                    });
                }
            } catch (err) {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: 'Tidak dapat terhubung ke server.'
                });
            } finally {
                this.loading = false;
            }
        }
    }
}).mount('#app');
</script>

<?= view('layout/footer') ?>
