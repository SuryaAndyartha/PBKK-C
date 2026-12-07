<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="container py-5">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="<?= url_to('home') ?>">Beranda</a></li>
            <li class="breadcrumb-item"><a href="<?= url_to('catalog.category', $product['category_slug']) ?>"><?= esc($product['category_name']) ?></a></li>
            <li class="breadcrumb-item active" aria-current="page"><?= esc($product['name']) ?></li>
        </ol>
    </nav>

    <div class="row g-4 g-lg-5">
        <div class="col-md-6">
            <div class="product-thumb product-thumb-lg thumb-<?= esc($product['category_slug'], 'attr') ?> rounded-4">
                <?php if (! empty($product['image'])): ?>
                    <img src="<?= base_url('uploads/products/' . esc($product['image'], 'url')) ?>" alt="<?= esc($product['name'], 'attr') ?>">
                <?php else: ?>
                    <i class="bi <?= esc($product['category_icon'], 'attr') ?>"></i>
                <?php endif; ?>
            </div>
        </div>

        <div class="col-md-6">
            <a href="<?= url_to('catalog.category', $product['category_slug']) ?>" class="badge text-bg-light text-decoration-none mb-2">
                <?= esc($product['category_name']) ?>
            </a>
            <h1 class="h2 fw-bold"><?= esc($product['name']) ?></h1>
            <div class="text-muted small mb-3"><i class="bi bi-stars me-1"></i><?= (int) $product['sold'] ?> terjual</div>

            <div class="fs-2 fw-bold text-shop mb-3"><?= rupiah($product['price']) ?></div>

            <?php if ($product['stock'] > 0): ?>
                <span class="badge text-bg-success mb-4">Stok tersedia: <?= (int) $product['stock'] ?></span>
            <?php else: ?>
                <span class="badge text-bg-danger mb-4">Stok habis</span>
            <?php endif; ?>

            <h2 class="h6 fw-bold">Deskripsi</h2>
            <p class="text-muted"><?= esc($product['description']) ?></p>

            <div class="d-flex gap-2 mt-4">
                <!-- Fitur keranjang dibuat pada tahap berikutnya -->
                <button type="button" class="btn btn-shop btn-lg" disabled>
                    <i class="bi bi-cart3 me-1"></i> Tambah ke Keranjang
                </button>
                <a href="<?= url_to('catalog') ?>" class="btn btn-outline-secondary btn-lg">Kembali</a>
            </div>
            <div class="small text-muted mt-2">Keranjang belanja akan tersedia pada tahap pengembangan berikutnya.</div>
        </div>
    </div>

    <?php if (! empty($related)): ?>
        <h2 class="h5 fw-bold mt-5 mb-3">Produk Lain di <?= esc($product['category_name']) ?></h2>
        <div class="row row-cols-2 row-cols-lg-4 g-3">
            <?php foreach ($related as $p): ?>
                <div class="col"><?= view('frontend/partials/product_card', ['p' => $p]) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?= $this->endSection() ?>
