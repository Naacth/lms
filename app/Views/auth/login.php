<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - LMS CBT</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="/assets/css/style.css" rel="stylesheet">
</head>
<body class="login-body min-vh-100 d-flex align-items-center justify-content-center py-5">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="text-center mb-4">
                    <div class="sidebar-brand-icon mx-auto mb-3" style="width: 60px; height: 60px; font-size: 1.8rem; border-radius: 16px;">
                        <i class="bi bi-rocket-takeoff-fill"></i>
                    </div>
                    <h2 class="fw-extrabold text-white m-0">LMS <span class="text-gradient-primary">CBT</span></h2>
                    <p class="text-secondary small">Learning Management System & Computer Based Test</p>
                </div>

                <div class="card card-premium login-card p-4">
                    <h4 class="fw-bold text-white mb-4 text-center">Masuk ke Akun Anda</h4>

                    <?php if (session()->getFlashdata('error')): ?>
                        <div class="alert alert-premium alert-premium-danger alert-dismissible fade show mb-4" role="alert">
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-exclamation-triangle-fill text-danger"></i>
                                <div style="font-size: 0.85rem;"><?= session()->getFlashdata('error') ?></div>
                            </div>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <?php if (session()->getFlashdata('success')): ?>
                        <div class="alert alert-premium alert-premium-success alert-dismissible fade show mb-4" role="alert">
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-check-circle-fill text-success"></i>
                                <div style="font-size: 0.85rem;"><?= session()->getFlashdata('success') ?></div>
                            </div>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <form action="/login" method="POST">
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <label for="email" class="form-label text-secondary small fw-semibold">Alamat Email</label>
                            <div class="input-group">
                                <span class="input-group-text bg-black border-secondary text-secondary"><i class="bi bi-envelope-fill"></i></span>
                                <input type="email" name="email" id="email" class="form-control form-control-premium" placeholder="name@lms.com" required value="<?= old('email') ?>">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label text-secondary small fw-semibold">Kata Sandi</label>
                            <div class="input-group">
                                <span class="input-group-text bg-black border-secondary text-secondary"><i class="bi bi-lock-fill"></i></span>
                                <input type="password" name="password" id="password" class="form-control form-control-premium" placeholder="••••••••" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-premium w-100 py-3">
                            <i class="bi bi-box-arrow-in-right"></i> Masuk Sekarang
                        </button>
                    </form>
                </div>

                <div class="text-center mt-4">
                    <p class="text-secondary small">Demo Akun:<br>
                        Admin: <span class="text-white">admin@lms.com</span> (pwd: admin123)<br>
                        Guru: <span class="text-white">guru@lms.com</span> (pwd: guru123)<br>
                        Siswa: <span class="text-white">siswa@lms.com</span> (pwd: siswa123)
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
