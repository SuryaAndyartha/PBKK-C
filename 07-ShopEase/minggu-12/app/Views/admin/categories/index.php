<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 fw-bold mb-0">Kategori</h1>
    <a href="<?= url_to('admin.categories.create') ?>" class="btn btn-shop"><i class="bi bi-plus-lg me-1"></i>Tambah Kategori</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width: 70px;">Ikon</th>
                    <th>Nama</th>
                    <th>Slug</th>
                    <th class="text-center" style="width: 120px;">Jumlah Produk</th>
                    <th style="width: 170px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($categories)): ?>
                    <tr><td colspan="5" class="text-center text-muted py-4">Belum ada kategori.</td></tr>
                <?php endif; ?>

                <?php foreach ($categories as $k): ?>
                    <tr>
                        <td><span class="icon-box thumb-<?= esc($k['slug'], 'attr') ?>"><i class="bi <?= esc($k['icon'], 'attr') ?>"></i></span></td>
                        <td>
                            <div class="fw-semibold"><?= esc($k['name']) ?></div>
                            <div class="small text-muted text-truncate" style="max-width: 360px;"><?= esc($k['description']) ?></div>
                        </td>
                        <td><code><?= esc($k['slug']) ?></code></td>
                        <td class="text-center"><?= (int) $k['product_count'] ?></td>
                        <td>
                            <a href="<?= url_to('admin.categories.edit', $k['id']) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i> Edit</a>
                            <!-- Hapus lewat POST + konfirmasi -->
                            <form action="<?= url_to('admin.categories.delete', $k['id']) ?>" method="post" class="d-inline"
                                  onsubmit="return confirm('Hapus kategori ini?');">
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
<p class="small text-muted mt-2">Kategori yang masih memiliki produk tidak dapat dihapus.</p>

<?= $this->endSection() ?>
