<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<h1 class="h3 fw-bold mb-4">Dashboard</h1>

<div class="row row-cols-2 row-cols-xl-4 g-3 mb-4">
    <div class="col">
        <div class="stat-card"><i class="bi bi-tags"></i><div><div class="small text-muted">Kategori</div><div class="fs-4 fw-bold"><?= (int) $stats['categories'] ?></div></div></div>
    </div>
    <div class="col">
        <div class="stat-card"><i class="bi bi-box-seam"></i><div><div class="small text-muted">Total Produk</div><div class="fs-4 fw-bold"><?= (int) $stats['products'] ?></div></div></div>
    </div>
    <div class="col">
        <div class="stat-card"><i class="bi bi-eye"></i><div><div class="small text-muted">Produk Aktif</div><div class="fs-4 fw-bold"><?= (int) $stats['active'] ?></div></div></div>
    </div>
    <div class="col">
        <div class="stat-card stat-danger"><i class="bi bi-exclamation-triangle"></i><div><div class="small text-muted">Stok Habis</div><div class="fs-4 fw-bold"><?= (int) $stats['soldOut'] ?></div></div></div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <span class="fw-semibold">Produk Terbaru Ditambahkan</span>
        <a href="<?= url_to('admin.products.create') ?>" class="btn btn-shop btn-sm"><i class="bi bi-plus-lg me-1"></i>Tambah Produk</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light"><tr><th>Produk</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Status</th></tr></thead>
            <tbody>
                <?php foreach ($recent as $p): ?>
                    <tr>
                        <td><a href="<?= url_to('admin.products.edit', $p['id']) ?>" class="text-reset"><?= esc($p['name']) ?></a></td>
                        <td><?= esc($p['category_name']) ?></td>
                        <td><?= rupiah($p['price']) ?></td>
                        <td><?= (int) $p['stock'] ?></td>
                        <td><?= view('admin/partials/status_badge', ['status' => $p['status']]) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
