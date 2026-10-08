<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= base_url('css/public-dark.css') ?>">

<!-- Ambient Orbs and Grid Background (Shared across public pages) -->
<div class="orbs">
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>
</div>
<div class="grid-overlay"></div>

<nav class="navbar navbar-expand-lg fixed-top shadow-sm navbar-glass-dark py-3">
    <div class="container">
        <a class="navbar-brand navbar-brand-glow" href="<?= base_url('/') ?>">
            <i class="bi bi-book-half me-2 text-indigo"></i>Nurul Iman Alhasanah
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <i class="bi bi-list text-light fs-2"></i>
        </button>

        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('/') ?>">Beranda</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                        aria-expanded="false">
                        Perpustakaan
                    </a>
                    <ul class="dropdown-menu border-0 shadow glass-panel">
                        <li><a class="dropdown-item text-light hover-bg-surface" href="<?= base_url('buku') ?>">Buku</a></li>
                        <li><a class="dropdown-item text-light hover-bg-surface" href="<?= base_url('pdf') ?>">PDF</a></li>
                    </ul>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                        aria-expanded="false">
                        Info
                    </a>
                    <ul class="dropdown-menu border-0 shadow glass-panel">
                        <li><a class="dropdown-item text-light hover-bg-surface" href="<?= base_url('presensi') ?>">Presensi Guru</a></li>
                        <li><a class="dropdown-item text-light hover-bg-surface" href="<?= base_url('presensi_siswa') ?>">Presensi Siswa</a></li>
                        <li><a class="dropdown-item text-light hover-bg-surface" href="<?= base_url('mading') ?>">E-Mading</a></li>
                    </ul>
                </li>
                <li class="nav-item ms-lg-4 mt-3 mt-lg-0">
                    <a class="btn-glass" href="<?= base_url('login') ?>">
                        <i class="bi bi-person-circle text-indigo"></i> Login
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<style>
/* Additional dropdown specific styles */
.dropdown-menu.glass-panel .dropdown-item {
    color: var(--text);
    transition: all 0.2s ease;
}
.dropdown-menu.glass-panel .dropdown-item:hover {
    background: var(--surface-hover);
    color: #fff !important;
}
</style>

<script>
// Auto-close navbar on mobile when clicking outside
document.addEventListener('click', function (event) {
    const navbar = document.getElementById('navMenu');
    const toggler = document.querySelector('.navbar-toggler');
    
    if (navbar && navbar.classList.contains('show')) {
        if (!navbar.contains(event.target) && !toggler.contains(event.target)) {
            const bsCollapse = new bootstrap.Collapse(navbar, {toggle: false});
            bsCollapse.hide();
        }
    }
});
</script>
