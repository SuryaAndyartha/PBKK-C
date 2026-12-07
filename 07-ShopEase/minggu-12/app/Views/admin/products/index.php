<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 fw-bold mb-0">Produk</h1>
    <a href="<?= url_to('admin.products.create') ?>" class="btn btn-shop"><i class="bi bi-plus-lg me-1"></i>Tambah Produk</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width: 80px;">Gambar</th>
                    <th>Produk</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th class="text-center">Stok</th>
                    <th>Status</th>
                    <th style="width: 210px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($products)): ?>
                    <tr><td colspan="7" class="text-center text-muted py-4">Belum ada produk.</td></tr>
                <?php endif; ?>

                <?php foreach ($products as $p): ?>
                    <tr>
                        <td>
                            <?php if (! empty($p['image'])): ?>
                                <img src="<?= base_url('uploads/products/' . esc($p['image'], 'url')) ?>" alt="" class="admin-thumb">
                            <?php else: ?>
                                <span class="admin-thumb admin-thumb-empty"><i class="bi bi-image"></i></span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="fw-semibold"><?= esc($p['name']) ?></div>
                            <code class="small"><?= esc($p['slug']) ?></code>
                        </td>
                        <td><?= esc($p['category_name']) ?></td>
                        <td><?= rupiah($p['price']) ?></td>
                        <td class="text-center">
                            <?= (int) $p['stock'] > 0 ? (int) $p['stock'] : '<span class="badge text-bg-danger">Habis</span>' ?>
                        </td>
                        <td><?= view('admin/partials/status_badge', ['status' => $p['status']]) ?></td>
                        <td>
                            <?php if ($p['status'] === 'active'): ?>
                                <a href="<?= url_to('product.detail', $p['slug']) ?>" target="_blank" class="btn btn-sm btn-outline-secondary" title="Lihat di toko"><i class="bi bi-eye"></i></a>
                            <?php endif; ?>
                            <a href="<?= url_to('admin.products.edit', $p['id']) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i> Edit</a>
                            <form action="<?= url_to('admin.products.delete', $p['id']) ?>" method="post" class="d-inline"
                                  onsubmit="return confirm('Hapus produk ini? Gambar produk juga akan dihapus.');">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i> Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php if ($pager->getPageCount() > 1): ?>
    <div class="mt-3"><?= $pager->links('default', 'bootstrap') ?></div>
<?php endif; ?>

<?= $this->endSection() ?>
