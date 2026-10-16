<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Nurul Iman Alhasanah Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="<?= base_url('css/bootstrap.min.css') ?>" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="<?= base_url('css/bootstrap-icons.css') ?>">
    <!-- Custom CSS with Cache Buster -->
    <?php 
    $cssFile = FCPATH . 'css/modern-style.css';
    $cssVer  = file_exists($cssFile) ? filemtime($cssFile) : time();
    ?>
    <link rel="stylesheet" href="<?= base_url('css/modern-style.css?v=' . $cssVer) ?>">
    <!-- SweetAlert2 -->
    <script src="<?= base_url('js/sweetalert2.min.js') ?>"></script>

    <style>
        body {
            overflow-x: hidden;
            background-color: var(--bg-light);
        }

        /* Top Navbar Customization */
        .dashboard-navbar {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.05);
            padding: 12px 24px;
        }

        .navbar-brand {
            color: var(--text-main) !important;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 6px 16px;
            background: var(--bg-light);
            border-radius: 50px;
            border: 1px solid rgba(0,0,0,0.05);
            color: var(--text-main);
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .user-profile:hover {
            background: white;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        .user-profile i {
            font-size: 20px;
            color: var(--primary-color);
        }

        /* Content wrapper supaya tidak ketutup sidebar */
        .content-wrapper {
            margin-left: 280px;
            padding: 30px;
            transition: 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            flex: 1;
        }

        /* Card styling inside dashboard */
        .card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, .03);
            transition: transform 0.3s ease;
        }

        /* Responsive */
        @media (max-width: 991px) {
            .content-wrapper {
                margin-left: 0;
                padding: 10px;
            }
            /* Global mobile spacing fix */
            .p-4, .px-4, .card-body.p-4, .card-header.px-4, .card-body.px-4 {
                padding-left: 12px !important;
                padding-right: 12px !important;
            }
            .pt-4, .card-header.pt-4 {
                padding-top: 15px !important;
            }
            .pb-4, .card-body.pb-4 {
                padding-bottom: 15px !important;
            }
            .dashboard-navbar {
                padding: 12px 15px;
            }
            .user-profile .profile-name {
                font-size: 13px !important;
                max-width: 90px;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }
            .user-profile .profile-role {
                font-size: 10px !important;
            }
        }
    </style>
    <!-- PWA Setup -->
    <link rel="manifest" href="<?= base_url('manifest.json') ?>">
    <meta name="theme-color" content="#007bff">
    <script>
      if ('serviceWorker' in navigator) {
        window.addEventListener('load', function() {
          navigator.serviceWorker.register('<?= base_url('service-worker.js?v=2.1') ?>').then(function(registration) {
            console.log('ServiceWorker registration successful with scope: ', registration.scope);
          }, function(err) {
            console.log('ServiceWorker registration failed: ', err);
          });
        });
      }
    </script>
</head>
<body>

<!-- TOP NAVBAR -->
<nav class="navbar navbar-expand-lg dashboard-navbar fixed-top">

    <!-- Toggle button (HP) -->
    <button class="btn btn-light d-lg-none me-3 border-0 shadow-sm" onclick="toggleSidebar()">
        <i class="bi bi-list fs-5"></i>
    </button>

    <div class="ms-auto d-flex align-items-center gap-3">

        <?php
        $db = \Config\Database::connect();
        $allTahun = $db->table('tb_tahun_ajaran')->orderBy('id', 'DESC')->get()->getResultArray();
        $activeTahun = null;
        foreach($allTahun as $t) {
            if ($t['is_active']) $activeTahun = $t;
        }
        $currentViewTahunId = session('view_tahun_ajaran_id') ?: ($activeTahun ? $activeTahun['id'] : 0);
        ?>
        <div class="d-none d-md-block me-2">
            <form action="<?= base_url('set_view_tahun') ?>" method="post" id="formViewTahun">
                <select name="view_tahun_ajaran_id" class="form-select form-select-sm rounded-pill" onchange="document.getElementById('formViewTahun').submit()" style="background-color: var(--bg-light); border: 1px solid rgba(0,0,0,0.05); font-weight: 500; cursor: pointer;">
                    <?php foreach($allTahun as $t): ?>
                        <option value="<?= $t['id'] ?>" <?= $t['id'] == $currentViewTahunId ? 'selected' : '' ?>>
                            <?= esc($t['nama_tahun']) ?> (<?= esc($t['semester']) ?>) <?= $t['is_active'] ? ' - Aktif' : '' ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </form>
        </div>

        <div class="user-profile">
            <i class="bi bi-person-circle"></i>
            <div class="profile-text text-start">
                <div class="profile-name fw-bold" style="font-size: 14px; line-height: 1.2; color: var(--text-main);">
                    <?= esc(session('nama') ?? '') ?>
                </div>
                <div class="profile-role text-muted" style="font-size: 12px; line-height: 1;">
                    <?php if (session('role') === 'siswa' && session('kelas')): ?>
                        <?= esc(session('kelas')) ?>
                    <?php else: ?>
                        <?= esc(ucfirst((string) (session('role') ?? ''))) ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <a href="<?= base_url('logout') ?>" class="btn btn-light text-danger border-0 shadow-sm hover-lift" title="Logout">
            <i class="bi bi-box-arrow-right"></i>
        </a>

    </div>
</nav>

<!-- Spacer for fixed top navbar -->
<div style="height: 70px;"></div>

<script>
function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('show');
}

// Auto-close sidebar on mobile ketika klik di luar kotak menu
document.addEventListener('click', function(event) {
    const sidebar = document.getElementById('sidebar');
    const toggler = document.querySelector('button[onclick="toggleSidebar()"]');
    
    if (sidebar && sidebar.classList.contains('show')) {
        // Jika yang diklik BUKAN sidebar dan BUKAN tombol hamburger
        if (!sidebar.contains(event.target) && !toggler.contains(event.target)) {
            sidebar.classList.remove('show');
        }
    }
});
</script>
