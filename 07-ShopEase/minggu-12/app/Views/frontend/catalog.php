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

    <!-- Pencarian & urutan (dikirim lewat URL: ?q=...&sort=...) -->
    <form method="get" action="<?= current_url() ?>" class="row g-2 mb-3">
        <div class="col-md-7">
            <div class="input-group">
                <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                <input type="search" name="q" value="<?= esc($keyword, 'attr') ?>" class="form-control"
                       placeholder="Cari nama produk<?= $active ? ' di ' . esc($active['name'], 'attr') : '' ?>...">
            </div>
        </div>
        <div class="col-8 col-md-3">
            <select name="sort" class="form-select" aria-label="Urutkan">
                <?php foreach ($sortOptions as $value => $label): ?>
                    <option value="<?= esc($value, 'attr') ?>" <?= $sort === $value ? 'selected' : '' ?>><?= esc($label) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-4 col-md-2 d-grid">
            <button type="submit" class="btn btn-shop">Terapkan</button>
        </div>
    </form>

    <div class="small text-muted mb-3">
        <?= $pager->getTotal() ?> produk
        <?php if ($keyword !== ''): ?>
            untuk pencarian "<strong><?= esc($keyword) ?></strong>"
            &middot; <a href="<?= current_url() ?>" class="link-shop">hapus pencarian</a>
        <?php endif; ?>
    </div>

    <?php if (empty($products)): ?>
        <div class="alert alert-info">Produk tidak ditemukan.</div>
    <?php else: ?>
        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3">
            <?php foreach ($products as $p): ?>
                <div class="col"><?= view('frontend/partials/product_card', ['p' => $p]) ?></div>
            <?php endforeach; ?>
        </div>

        <!-- Pagination: hanya tampil jika lebih dari satu halaman -->
        <?php if ($pager->getPageCount() > 1): ?>
            <div class="mt-4"><?= $pager->links('default', 'bootstrap') ?></div>
        <?php endif; ?>
    <?php endif; ?>
</section>

<?= $this->endSection() ?>
