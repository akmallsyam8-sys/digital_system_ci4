<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Sistem - Nurul Iman Alhasanah</title>

    <link href="<?= base_url('css/bootstrap.min.css') ?>" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('css/bootstrap-icons.css') ?>">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('css/public-dark.css') ?>">

    <style>
        body {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-wrapper {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 450px;
            padding: 20px;
        }

        .login-card {
            padding: 40px;
        }

        .form-floating .form-control {
            background: rgba(255,255,255,0.05);
            border: 1px solid var(--border);
            color: var(--text);
            border-radius: 12px;
        }
        
        .form-floating .form-control:focus {
            background: rgba(255,255,255,0.1);
            border-color: var(--indigo);
            box-shadow: 0 0 0 4px rgba(99,102,241,0.15);
            color: var(--text);
        }

        .form-floating label {
            color: var(--muted);
        }

        .form-floating .form-control:focus ~ label,
        .form-floating .form-control:not(:placeholder-shown) ~ label {
            color: var(--indigo);
            transform: scale(0.85) translateY(-0.5rem) translateX(0.15rem);
            background: transparent;
        }

        .btn-login {
            padding: 12px;
            font-size: 16px;
            width: 100%;
            margin-top: 10px;
        }

        .back-link {
            display: inline-block;
            margin-top: 20px;
            color: var(--muted);
            text-decoration: none;
            font-size: 14px;
            transition: color 0.3s;
        }

        .back-link:hover {
            color: var(--text);
        }

        .logo-icon {
            width: 64px;
            height: 64px;
            background: linear-gradient(135deg, var(--indigo), #4f46e5);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            color: white;
            margin: 0 auto 20px;
            box-shadow: 0 10px 20px rgba(99,102,241,0.3);
        }
    </style>

    <!-- PWA Setup -->
    <link rel="manifest" href="<?= base_url('manifest.json') ?>">
    <meta name="theme-color" content="#007bff">
    <script>
      if ('serviceWorker' in navigator) {
        window.addEventListener('load', function() {
          navigator.serviceWorker.register('<?= base_url('service-worker.js') ?>').then(function(registration) {
            console.log('ServiceWorker registration successful with scope: ', registration.scope);
          }, function(err) {
            console.log('ServiceWorker registration failed: ', err);
          });
        });
      }
    </script>
</head>

<body>

<!-- Ambient Orbs -->
<div class="orbs">
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>
</div>
<div class="grid-overlay"></div>

<div class="login-wrapper">
    <div class="glass-panel login-card text-center">
        
        <div class="logo-icon">
            <i class="bi bi-fingerprint"></i>
        </div>
        
        <h3 class="fw-bold mb-1">Selamat Datang</h3>
        <p class="text-muted mb-4" style="font-size: 14px;">Silakan login untuk mengakses sistem</p>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger rounded-3 text-start" style="background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.3); color: #fca5a5;">
                <i class="bi bi-exclamation-triangle-fill me-2"></i><?= esc(session()->getFlashdata('error')) ?>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('login/process') ?>" method="POST" class="text-start">

            <div class="form-floating mb-3">
                <input type="text" name="username" class="form-control" id="floatingInput" placeholder="Username / NIP / NIS" required>
                <label for="floatingInput"><i class="bi bi-person me-2"></i>Username / NIP / NIS</label>
            </div>

            <div class="form-floating mb-4">
                <input type="password" name="password" class="form-control" id="floatingPassword" placeholder="Password" required>
                <label for="floatingPassword"><i class="bi bi-lock me-2"></i>Password</label>
            </div>

            <button class="btn btn-primary-glow btn-login rounded-3">
                Masuk Sistem <i class="bi bi-box-arrow-in-right ms-2"></i>
            </button>

        </form>

        <a href="<?= base_url('/') ?>" class="back-link">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Beranda
        </a>

    </div>
</div>

<script src="<?= base_url('js/bootstrap.bundle.min.js') ?>"></script>
</body>
</html>
