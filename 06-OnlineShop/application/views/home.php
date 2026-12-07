<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php $this->load->view('templates/header'); ?>

<!-- Bagian sambutan (hero) -->
<section class="bg-white border-bottom">
	<div class="container py-5 text-center">
		<h1 class="display-5 fw-bold"><?= html_escape($judul) ?></h1>
		<p class="lead text-muted mb-0"><?= html_escape($pesan) ?></p>
	</div>
</section>

<!-- Daftar produk dari database (dikirim controller Home sebagai $produk) -->
<section class="container py-5">
	<h2 class="h4 mb-4">Produk Kami</h2>

	<?php if (empty($produk)): ?>
		<div class="alert alert-info">Belum ada produk.</div>
	<?php else: ?>

		<!-- row-cols: 1 kolom di HP, 2 kolom di tablet, 3 kolom di laptop -->
		<div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4">

			<?php foreach ($produk as $p): ?>
			<!-- Cetakan kartu: diulang sekali untuk setiap produk -->
			<div class="col">
				<div class="card h-100 shadow-sm">
					<?php if ($p->gambar): ?>
						<img src="<?= base_url('assets/uploads/produk/' . html_escape($p->gambar)) ?>"
							 class="card-img-top" alt="<?= html_escape($p->nama) ?>"
							 style="height: 180px; object-fit: cover;">
					<?php else: ?>
						<div class="bg-secondary-subtle text-muted d-flex align-items-center justify-content-center" style="height: 180px;">
							Belum ada gambar
						</div>
					<?php endif; ?>
					<div class="card-body">
						<h3 class="card-title h5"><?= html_escape($p->nama) ?></h3>
						<p class="card-text text-muted"><?= html_escape($p->deskripsi) ?></p>
					</div>
					<div class="card-footer bg-white border-0 pb-3 d-flex justify-content-between align-items-center">
						<span class="fw-bold text-primary">Rp <?= number_format($p->harga, 0, ',', '.') ?></span>
						<a href="<?= site_url('produk/detail/' . $p->id) ?>" class="btn btn-sm btn-outline-primary">Lihat Detail</a>
					</div>
				</div>
			</div>
			<?php endforeach; ?>

		</div>

	<?php endif; ?>
</section>

<?php $this->load->view('templates/footer'); ?>
