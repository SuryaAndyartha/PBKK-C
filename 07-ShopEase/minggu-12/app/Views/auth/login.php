<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title) ?></title>
    <link rel="stylesheet" href="<?= base_url('assets/bootstrap/css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/bootstrap-icons/bootstrap-icons.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/shopease.css') ?>">
</head>
<body class="login-body d-flex align-items-center min-vh-100">

<?php $errors = session('errors') ?? []; ?>

<div class="container" style="max-width: 420px;">
    <div class="card border-0 shadow-lg rounded-4">
        <div class="card-body p-4 p-md-5">
            <div class="text-center mb-4">
                <span class="brand-mark mb-2" style="width:48px;height:48px;font-size:1.4rem;"><i class="bi bi-bag-check-fill"></i></span>
                <h1 class="h4 fw-bold mb-0">Shop<span class="text-shop">Ease</span> Admin</h1>
                <div class="small text-muted">Masuk untuk mengelola toko</div>
            </div>

            <?php if (session('success')): ?>
                <div class="alert alert-success py-2"><?= esc(session('success')) ?></div>
            <?php endif; ?>
            <?php if (session('error')): ?>
                <div class="alert alert-danger py-2"><?= esc(session('error')) ?></div>
            <?php endif; ?>

            <form action="<?= url_to('login.attempt') ?>" method="post" novalidate>
                <?= csrf_field() ?>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" id="email" value="<?= esc(old('email'), 'attr') ?>" autofocus autocomplete="username"
                           class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>">
                    <div class="invalid-feedback"><?= esc($errors['email'] ?? '') ?></div>
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label">Password</label>
                    <!-- Password sengaja tidak diisi ulang -->
                    <input type="password" name="password" id="password" autocomplete="current-password"
                           class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>">
                    <div class="invalid-feedback"><?= esc($errors['password'] ?? '') ?></div>
                </div>

                <button type="submit" class="btn btn-shop w-100"><i class="bi bi-box-arrow-in-right me-1"></i>Login</button>
            </form>

            <div class="text-center mt-4">
                <a href="<?= url_to('home') ?>" class="small link-shop"><i class="bi bi-arrow-left"></i> Kembali ke toko</a>
            </div>
        </div>
    </div>
</div>

<script src="<?= base_url('assets/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
</body>
</html>
