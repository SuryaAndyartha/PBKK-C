<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="bg-shop-soft py-5">
    <div class="container text-center" style="max-width: 760px;">
        <span class="badge rounded-pill text-bg-light mb-3">Tentang Kami</span>
        <h1 class="h2 fw-bold">Belanja online yang terasa mudah</h1>
        <p class="lead text-muted mb-0">ShopEase hadir untuk membantu siapa pun menemukan produk kebutuhan harian dengan cepat, jelas, dan aman.</p>
    </div>
</section>

<section class="container py-5">
    <div class="row g-4 align-items-center">
        <div class="col-lg-6">
            <h2 class="h4 fw-bold">Cerita ShopEase</h2>
            <p class="text-muted">ShopEase dimulai dari keinginan sederhana: membuat pengalaman belanja online tidak lagi membingungkan. Produk ditata per kategori, informasi harga dan stok ditampilkan dengan jelas, dan setiap pesanan dapat dipantau statusnya.</p>
            <p class="text-muted mb-0">Kami bekerja sama dengan penjual terpilih agar setiap produk yang tampil di katalog layak untuk dibeli.</p>
        </div>
        <div class="col-lg-6">
            <div class="row g-3 text-center">
                <div class="col-4">
                    <div class="stat-box"><div class="fs-3 fw-bold text-shop"><?= (int) $totalProducts ?></div><div class="small text-muted">Produk</div></div>
                </div>
                <div class="col-4">
                    <div class="stat-box"><div class="fs-3 fw-bold text-shop"><?= (int) $totalCategory ?></div><div class="small text-muted">Kategori</div></div>
                </div>
                <div class="col-4">
                    <div class="stat-box"><div class="fs-3 fw-bold text-shop">24/7</div><div class="small text-muted">Toko buka</div></div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="container pb-5">
    <h2 class="h4 fw-bold text-center mb-4">Nilai yang Kami Pegang</h2>
    <div class="row row-cols-1 row-cols-md-3 g-4">
        <div class="col">
            <div class="value-card h-100">
                <i class="bi bi-lightning-charge"></i>
                <h3 class="h6 fw-bold mt-3">Mudah</h3>
                <p class="text-muted small mb-0">Navigasi sederhana, dari beranda ke katalog hingga detail produk hanya beberapa klik.</p>
            </div>
        </div>
        <div class="col">
            <div class="value-card h-100">
                <i class="bi bi-shield-check"></i>
                <h3 class="h6 fw-bold mt-3">Aman</h3>
                <p class="text-muted small mb-0">Data pelanggan dan transaksi dijaga dengan serius.</p>
            </div>
        </div>
        <div class="col">
            <div class="value-card h-100">
                <i class="bi bi-people"></i>
                <h3 class="h6 fw-bold mt-3">Ramah</h3>
                <p class="text-muted small mb-0">Layanan pelanggan siap membantu bila ada pertanyaan.</p>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
