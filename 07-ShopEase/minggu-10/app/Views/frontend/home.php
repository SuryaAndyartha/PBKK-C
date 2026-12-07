<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- ============ BANNER PROMOSI (carousel) ============ -->
<section class="container pt-4">
    <div id="bannerPromo" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <?php foreach ($banners as $i => $b): ?>
                <button type="button" data-bs-target="#bannerPromo" data-bs-slide-to="<?= $i ?>"
                        class="<?= $i === 0 ? 'active' : '' ?>" aria-label="Banner <?= $i + 1 ?>"
                        <?= $i === 0 ? 'aria-current="true"' : '' ?>></button>
            <?php endforeach; ?>
        </div>

        <div class="carousel-inner rounded-4">
            <?php foreach ($banners as $i => $b): ?>
                <div class="carousel-item <?= $i === 0 ? 'active' : '' ?>">
                    <div class="banner <?= esc($b['variant'], 'attr') ?>">
                        <div class="row align-items-center g-0 w-100">
                            <div class="col-md-7 p-4 p-lg-5">
                                <span class="badge rounded-pill text-bg-light mb-3"><?= esc($b['label']) ?></span>
                                <h1 class="display-6 fw-bold text-white"><?= esc($b['heading']) ?></h1>
                                <p class="lead text-white-50 mb-4"><?= esc($b['text']) ?></p>
                                <a href="<?= esc($b['link'], 'attr') ?>" class="btn btn-light btn-lg fw-semibold">
                                    <?= esc($b['button']) ?> <i class="bi bi-chevron-right"></i>
                                </a>
                            </div>
                            <div class="col-md-5 d-none d-md-flex justify-content-center">
                                <i class="bi <?= esc($b['icon'], 'attr') ?> banner-icon"></i>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#bannerPromo" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Sebelumnya</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#bannerPromo" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Berikutnya</span>
        </button>
    </div>
</section>

<!-- ============ KATEGORI ============ -->
<section class="container py-5">
    <div class="d-flex justify-content-between align-items-end mb-3">
        <h2 class="h4 fw-bold mb-0">Kategori Pilihan</h2>
        <a href="<?= url_to('catalog') ?>" class="link-shop">Semua produk <i class="bi bi-chevron-right"></i></a>
    </div>
    <div class="row row-cols-2 row-cols-md-4 g-3">
        <?php foreach ($categories as $k): ?>
            <div class="col">
                <a href="<?= url_to('catalog.category', $k['slug']) ?>" class="category-card thumb-<?= esc($k['slug'], 'attr') ?>">
                    <i class="bi <?= esc($k['icon'], 'attr') ?>"></i>
                    <span class="fw-semibold"><?= esc($k['name']) ?></span>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- ============ PRODUK TERBARU ============ -->
<section class="container pb-5">
    <div class="d-flex justify-content-between align-items-end mb-3">
        <div>
            <h2 class="h4 fw-bold mb-0">Produk Terbaru</h2>
            <div class="text-muted small">Baru saja hadir di ShopEase</div>
        </div>
        <a href="<?= url_to('catalog') ?>" class="link-shop">Lihat katalog <i class="bi bi-chevron-right"></i></a>
    </div>
    <div class="row row-cols-2 row-cols-lg-4 g-3">
        <?php foreach ($latest as $p): ?>
            <div class="col"><?= view('frontend/partials/product_card', ['p' => $p]) ?></div>
        <?php endforeach; ?>
    </div>
</section>

<!-- ============ PRODUK TERLARIS ============ -->
<section class="bg-shop-soft py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-3">
            <div>
                <h2 class="h4 fw-bold mb-0">Produk Terlaris</h2>
                <div class="text-muted small">Paling banyak dibeli pelanggan</div>
            </div>
            <a href="<?= url_to('catalog') ?>" class="link-shop">Lihat katalog <i class="bi bi-chevron-right"></i></a>
        </div>
        <div class="row row-cols-2 row-cols-lg-4 g-3">
            <?php foreach ($bestSellers as $p): ?>
                <div class="col"><?= view('frontend/partials/product_card', ['p' => $p]) ?></div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============ KEUNGGULAN ============ -->
<section class="container py-5">
    <div class="row row-cols-1 row-cols-md-3 g-4 text-center">
        <div class="col">
            <div class="feature-icon"><i class="bi bi-truck"></i></div>
            <h3 class="h6 fw-bold mt-3">Pengiriman ke Seluruh Indonesia</h3>
            <p class="text-muted small mb-0">Pesanan dikemas rapi dan dikirim melalui kurir terpercaya.</p>
        </div>
        <div class="col">
            <div class="feature-icon"><i class="bi bi-shield-check"></i></div>
            <h3 class="h6 fw-bold mt-3">Transaksi Aman</h3>
            <p class="text-muted small mb-0">Setiap pesanan tercatat dan dapat dipantau statusnya.</p>
        </div>
        <div class="col">
            <div class="feature-icon"><i class="bi bi-headset"></i></div>
            <h3 class="h6 fw-bold mt-3">Layanan Pelanggan</h3>
            <p class="text-muted small mb-0">Tim kami siap membantu melalui halaman kontak.</p>
        </div>
    </div>
</section>

<!-- ============ AJAKAN KE KATALOG ============ -->
<section class="container">
    <div class="cta-band rounded-4 p-4 p-lg-5 d-md-flex justify-content-between align-items-center">
        <div class="mb-3 mb-md-0">
            <h2 class="h4 fw-bold text-white mb-1">Siap berbelanja?</h2>
            <p class="text-white-50 mb-0">Lihat semua produk ShopEase dan temukan yang kamu butuhkan.</p>
        </div>
        <a href="<?= url_to('catalog') ?>" class="btn btn-light btn-lg fw-semibold">Buka Katalog</a>
    </div>
</section>

<?= $this->endSection() ?>
