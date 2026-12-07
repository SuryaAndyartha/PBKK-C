<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="container py-5">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="<?= url_to('home') ?>">Beranda</a></li>
            <?php if ($active): ?>
                <li class="breadcrumb-item"><a href="<?= url_to('catalog') ?>">Katalog</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?= esc($active['name']) ?></li>
            <?php else: ?>
                <li class="breadcrumb-item active" aria-current="page">Katalog</li>
            <?php endif; ?>
        </ol>
    </nav>

    <h1 class="h3 fw-bold mb-1"><?= $active ? esc($active['name']) : 'Katalog Produk' ?></h1>
    <p class="text-muted"><?= $active ? esc($active['description']) : 'Semua produk yang tersedia di ShopEase.' ?></p>

    <!-- Filter kategori: setiap tombol adalah route /catalog/{slug} -->
    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="<?= url_to('catalog') ?>" class="btn btn-sm <?= $active ? 'btn-outline-shop' : 'btn-shop' ?>">Semua</a>
        <?php foreach ($categories as $k): ?>
            <a href="<?= url_to('catalog.category', $k['slug']) ?>"
               class="btn btn-sm <?= ($active && $active['slug'] === $k['slug']) ? 'btn-shop' : 'btn-outline-shop' ?>">
                <i class="bi <?= esc($k['icon'], 'attr') ?> me-1"></i><?= esc($k['name']) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <div class="small text-muted mb-3"><?= count($products) ?> produk</div>

    <?php if (empty($products)): ?>
        <div class="alert alert-info">Belum ada produk di kategori ini.</div>
    <?php else: ?>
        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3">
            <?php foreach ($products as $p): ?>
                <div class="col"><?= view('frontend/partials/product_card', ['p' => $p]) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?= $this->endSection() ?>
