<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php $this->load->view('templates/header'); ?>

<div class="container py-5">

	<!-- Breadcrumb: penunjuk posisi halaman -->
	<nav aria-label="breadcrumb">
		<ol class="breadcrumb">
			<li class="breadcrumb-item"><a href="<?= site_url() ?>">Beranda</a></li>
			<li class="breadcrumb-item active" aria-current="page"><?= html_escape($produk->nama) ?></li>
		</ol>
	</nav>

	<!-- Pesan jika jumlah yang diminta melebihi stok -->
	<?php if ($this->session->flashdata('error')): ?>
		<div class="alert alert-warning"><?= html_escape($this->session->flashdata('error')) ?></div>
	<?php endif; ?>

	<div class="row g-4">
		<!-- Kolom kiri: gambar produk -->
		<div class="col-md-5">
			<?php if ($produk->gambar): ?>
				<img src="<?= base_url('assets/uploads/produk/' . html_escape($produk->gambar)) ?>"
					 class="img-fluid rounded w-100 shadow-sm" alt="<?= html_escape($produk->nama) ?>"
					 style="height: 320px; object-fit: cover;">
			<?php else: ?>
				<div class="bg-secondary-subtle text-muted rounded d-flex align-items-center justify-content-center" style="height: 320px;">
					Belum ada gambar
				</div>
			<?php endif; ?>
		</div>

		<!-- Kolom kanan: informasi produk -->
		<div class="col-md-7">
			<h1 class="h2 fw-bold"><?= html_escape($produk->nama) ?></h1>
			<p class="fs-3 fw-bold text-primary">Rp <?= number_format($produk->harga, 0, ',', '.') ?></p>

			<p>
				<?php if ($produk->stok > 0): ?>
					<span class="badge text-bg-success">Stok: <?= (int) $produk->stok ?></span>
				<?php else: ?>
					<span class="badge text-bg-danger">Stok habis</span>
				<?php endif; ?>
			</p>

			<h2 class="h6 text-muted mt-4">Deskripsi</h2>
			<p><?= nl2br(html_escape($produk->deskripsi)) ?></p>

			<?php if ($produk->stok > 0): ?>
				<!-- Form tambah ke keranjang -->
				<?= form_open('keranjang/tambah', array('class' => 'd-flex gap-2 mt-4')) ?>
					<input type="hidden" name="produk_id" value="<?= (int) $produk->id ?>">
					<input type="number" name="qty" value="1" min="1" max="<?= (int) $produk->stok ?>"
						   class="form-control" style="width: 90px;" aria-label="Jumlah">
					<button type="submit" class="btn btn-primary">Tambah ke Keranjang</button>
				<?= form_close() ?>
			<?php endif; ?>

			<a href="<?= site_url() ?>" class="btn btn-outline-secondary mt-3">&larr; Kembali ke Beranda</a>
		</div>
	</div>

</div>

<?php $this->load->view('templates/footer'); ?>
