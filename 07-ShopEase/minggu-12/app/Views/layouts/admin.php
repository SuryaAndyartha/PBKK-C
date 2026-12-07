<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Admin ShopEase') ?></title>
    <link rel="stylesheet" href="<?= base_url('assets/bootstrap/css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/bootstrap-icons/bootstrap-icons.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/shopease.css') ?>">
</head>
<body class="admin-body">

<?php $menu = $menu ?? ''; ?>
<div class="d-flex">

    <!-- ===== Sidebar (di HP berubah menjadi panel geser) ===== -->
    <aside class="offcanvas-lg offcanvas-start admin-sidebar" tabindex="-1" id="adminSidebar">
        <div class="offcanvas-header d-lg-none">
            <span class="fw-bold text-white">Menu Admin</span>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" data-bs-target="#adminSidebar" aria-label="Tutup"></button>
        </div>
        <div class="d-flex flex-column p-3 h-100">
            <a href="<?= url_to('admin.dashboard') ?>" class="d-flex align-items-center gap-2 text-white text-decoration-none fw-bold fs-5 mb-4">
                <span class="brand-mark"><i class="bi bi-bag-check-fill"></i></span>
                <span>Shop<span class="text-shop-light">Ease</span></span>
            </a>
            <ul class="nav nav-pills flex-column gap-1">
                <li><a href="<?= url_to('admin.dashboard') ?>" class="nav-link <?= $menu === 'dashboard' ? 'active' : '' ?>"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
                <li><a href="<?= url_to('admin.categories') ?>" class="nav-link <?= $menu === 'categories' ? 'active' : '' ?>"><i class="bi bi-tags me-2"></i>Kategori</a></li>
                <li><a href="<?= url_to('admin.products') ?>" class="nav-link <?= $menu === 'products' ? 'active' : '' ?>"><i class="bi bi-box-seam me-2"></i>Produk</a></li>
            </ul>
            <hr class="border-secondary">
            <a href="<?= url_to('home') ?>" target="_blank" class="nav-link px-3"><i class="bi bi-shop me-2"></i>Lihat Toko</a>
        </div>
    </aside>

    <!-- ===== Area utama ===== -->
    <div class="flex-grow-1 d-flex flex-column min-vh-100 admin-main">
        <header class="admin-topbar bg-white border-bottom d-flex align-items-center px-3 py-2">
            <button class="btn btn-outline-secondary btn-sm d-lg-none me-2" type="button"
                    data-bs-toggle="offcanvas" data-bs-target="#adminSidebar" aria-controls="adminSidebar" aria-label="Buka menu">
                <i class="bi bi-list"></i>
            </button>
            <div class="ms-auto d-flex align-items-center gap-3">
                <span class="small text-muted"><i class="bi bi-person-circle me-1"></i><?= esc(session('name')) ?></span>
                <!-- Logout lewat POST (dengan token CSRF) -->
                <form action="<?= url_to('logout') ?>" method="post" class="m-0" onsubmit="return confirm('Yakin ingin logout?');">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-box-arrow-right me-1"></i>Logout</button>
                </form>
            </div>
        </header>

        <main class="flex-grow-1 p-3 p-lg-4">
            <!-- Pesan berhasil / gagal dari controller (flashdata) -->
            <?php if (session('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-1"></i><?= esc(session('success')) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            <?php endif; ?>
            <?php if (session('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle me-1"></i><?= esc(session('error')) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            <?php endif; ?>

            <?= $this->renderSection('content') ?>
        </main>

        <footer class="small text-muted text-center py-3">&copy; <?= date('Y') ?> ShopEase &middot; Halaman Admin</footer>
    </div>
</div>

<script src="<?= base_url('assets/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
</body>
</html>
