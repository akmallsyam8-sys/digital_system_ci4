<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<div class="content-wrapper" id="app">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h3 class="fw-bold m-0"><i class="bi bi-window-desktop text-primary me-2"></i> Pengaturan Beranda</h3>
            <p class="text-muted mb-0">Ubah tampilan pahlawan (hero) pada halaman utama website.</p>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <form @submit.prevent="saveSettings" enctype="multipart/form-data">
                <div class="row g-4">
                    <div class="col-md-7">
                        <div class="mb-4">
                            <label class="form-label fw-bold">Judul Halaman (Hero Title)</label>
                            <input type="text" class="form-control form-control-lg" v-model="form.hero_title" placeholder="Masukkan judul sambutan...">
                            <small class="text-muted">Gunakan &lt;span class="text-gradient"&gt;Teks&lt;/span&gt; untuk memberikan warna gradasi.</small>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold">Sub-judul Halaman (Hero Subtitle)</label>
                            <textarea class="form-control" v-model="form.hero_subtitle" rows="4" placeholder="Masukkan deskripsi singkat atau visi misi..."></textarea>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div class="mb-4">
                            <label class="form-label fw-bold">Gambar Hero (Ilustrasi)</label>
                            <div class="text-center mb-3 p-3 bg-light rounded-4" style="border: 2px dashed #cbd5e1;">
                                <img v-if="previewImage" :src="previewImage" class="img-fluid rounded-3" style="max-height: 200px;">
                                <div v-else class="text-muted py-5">
                                    <i class="bi bi-image fs-1 opacity-50"></i>
                                    <p class="mb-0 mt-2">Belum ada gambar baru</p>
                                </div>
                            </div>
                            <input type="file" class="form-control" @change="onImageChange" accept="image/*">
                            <small class="text-muted">Format: JPG, PNG, WEBP. Maks: 2MB.</small>
                            <div v-if="currentImage" class="mt-2">
                                <small>Gambar saat ini: <a :href="baseUrl + 'uploads/landing/' + currentImage" target="_blank">{{ currentImage }}</a></small>
                            </div>
                        </div>
                    </div>
                </div>

                <hr class="my-4">
                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-elegant px-5 shadow-sm" :disabled="loading">
                        <span v-if="loading" class="spinner-border spinner-border-sm me-2"></span>
                        <i v-else class="bi bi-save me-2"></i> Simpan Pengaturan
                    </button>
                </div>
            </form>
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
            loading: false,
            currentImage: '<?= esc($settings['hero_image'] ?? '') ?>',
            form: {
                hero_title: `<?= $settings['hero_title'] ?? '' ?>`,
                hero_subtitle: `<?= $settings['hero_subtitle'] ?? '' ?>`,
                hero_image: null
            },
            previewImage: null
        };
    },
    methods: {
        onImageChange(e) {
            const file = e.target.files[0];
            if (file) {
                this.form.hero_image = file;
                this.previewImage = URL.createObjectURL(file);
            } else {
                this.form.hero_image = null;
                this.previewImage = null;
            }
        },
        async saveSettings() {
            this.loading = true;
            const form = new FormData();
            form.append('hero_title', this.form.hero_title);
            form.append('hero_subtitle', this.form.hero_subtitle);
            if (this.form.hero_image) {
                form.append('hero_image', this.form.hero_image);
            }

            try {
                const res = await fetch('<?= base_url('admin/landing_settings/save') ?>', {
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
                    setTimeout(() => window.location.reload(), 2000);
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

