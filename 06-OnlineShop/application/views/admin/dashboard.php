<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php $this->load->view('admin/templates/header'); ?>

<!-- Judul halaman -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
	<h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
</div>

<!-- Kartu statistik -->
<div class="row">

	<!-- Jumlah produk -->
	<div class="col-xl-3 col-md-6 mb-4">
		<div class="card border-left-primary shadow h-100 py-2">
			<div class="card-body">
				<div class="row no-gutters align-items-center">
					<div class="col mr-2">
						<div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Jumlah Produk</div>
						<div class="h5 mb-0 font-weight-bold text-gray-800"><?= (int) $jumlah_produk ?></div>
					</div>
					<div class="col-auto">
						<i class="fas fa-box fa-2x text-gray-300"></i>
					</div>
				</div>
			</div>
		</div>
	</div>

	<!-- Total stok semua produk -->
	<div class="col-xl-3 col-md-6 mb-4">
		<div class="card border-left-success shadow h-100 py-2">
			<div class="card-body">
				<div class="row no-gutters align-items-center">
					<div class="col mr-2">
						<div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Stok</div>
						<div class="h5 mb-0 font-weight-bold text-gray-800"><?= number_format($total_stok, 0, ',', '.') ?></div>
					</div>
					<div class="col-auto">
						<i class="fas fa-cubes fa-2x text-gray-300"></i>
					</div>
				</div>
			</div>
		</div>
	</div>

	<!-- Produk yang stoknya habis -->
	<div class="col-xl-3 col-md-6 mb-4">
		<div class="card border-left-danger shadow h-100 py-2">
			<div class="card-body">
				<div class="row no-gutters align-items-center">
					<div class="col mr-2">
						<div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Stok Habis</div>
						<div class="h5 mb-0 font-weight-bold text-gray-800"><?= (int) $stok_habis ?></div>
					</div>
					<div class="col-auto">
						<i class="fas fa-exclamation-triangle fa-2x text-gray-300"></i>
					</div>
				</div>
			</div>
		</div>
	</div>

	<!-- Pesanan yang belum diproses -->
	<div class="col-xl-3 col-md-6 mb-4">
		<div class="card border-left-warning shadow h-100 py-2">
			<div class="card-body">
				<div class="row no-gutters align-items-center">
					<div class="col mr-2">
						<div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
							<a href="<?= site_url('admin/pesanan') ?>" class="text-warning">Pesanan Baru</a>
						</div>
						<div class="h5 mb-0 font-weight-bold text-gray-800"><?= (int) $pesanan_baru ?></div>
					</div>
					<div class="col-auto">
						<i class="fas fa-shopping-cart fa-2x text-gray-300"></i>
					</div>
				</div>
			</div>
		</div>
	</div>

</div>

<!-- Kartu sambutan -->
<div class="card shadow mb-4">
	<div class="card-header py-3">
		<h6 class="m-0 font-weight-bold text-primary">Selamat Datang</h6>
	</div>
	<div class="card-body">
		Ini adalah halaman admin Toko Online. Dari sini admin akan mengelola produk dan melihat pesanan yang masuk.
	</div>
</div>

<?php $this->load->view('admin/templates/footer'); ?>
