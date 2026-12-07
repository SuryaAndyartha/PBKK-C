<?php /** Kartu produk. Data: $p (satu baris dari ProductModel, sudah JOIN kategori) */ ?>
<div class="card product-card h-100 border-0 shadow-sm">
    <a href="<?= url_to('product.detail', $p['slug']) ?>" class="product-thumb thumb-<?= esc($p['category_slug'], 'attr') ?>">
        <?php if (! empty($p['image'])): ?>
            <img src="<?= base_url('uploads/products/' . esc($p['image'], 'url')) ?>" alt="<?= esc($p['name'], 'attr') ?>">
        <?php else: ?>
            <i class="bi <?= esc($p['category_icon'], 'attr') ?>"></i>
        <?php endif; ?>
        <?php if ($p['stock'] <= 0): ?>
            <span class="badge text-bg-dark position-absolute top-0 start-0 m-2">Stok habis</span>
        <?php endif; ?>
    </a>
    <div class="card-body d-flex flex-column">
        <div class="small text-muted mb-1"><?= esc($p['category_name']) ?></div>
        <h3 class="h6 card-title mb-2">
            <a href="<?= url_to('product.detail', $p['slug']) ?>" class="stretched-link text-reset text-decoration-none"><?= esc($p['name']) ?></a>
        </h3>
        <div class="mt-auto d-flex justify-content-between align-items-end">
            <span class="fw-bold text-shop"><?= rupiah($p['price']) ?></span>
            <span class="small text-muted"><?= (int) $p['sold'] ?> terjual</span>
        </div>
    </div>
</div>
