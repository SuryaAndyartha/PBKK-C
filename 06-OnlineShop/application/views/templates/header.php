<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?= isset($judul) ? html_escape($judul) : 'Toko Online' ?></title>

	<!-- CSS Bootstrap (file lokal di folder assets) -->
	<link rel="stylesheet" href="<?= base_url('assets/bootstrap/css/bootstrap.min.css') ?>">
</head>
<body class="d-flex flex-column min-vh-100 bg-light">

<!-- Navbar: menu di bagian atas, tampil di semua halaman toko -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
	<div class="container">
		<a class="navbar-brand fw-bold" href="<?= site_url() ?>">Toko Online</a>

		<!-- Tombol menu (hanya muncul di layar kecil / HP) -->
		<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuUtama"
				aria-controls="menuUtama" aria-expanded="false" aria-label="Buka menu">
			<span class="navbar-toggler-icon"></span>
		</button>

		<div class="collapse navbar-collapse" id="menuUtama">
			<ul class="navbar-nav ms-auto">
				<?php $halaman = $this->uri->segment(1); // segmen pertama URL, misal "keranjang" ?>
				<li class="nav-item">
					<a class="nav-link <?= $halaman !== 'keranjang' ? 'active' : '' ?>" href="<?= site_url() ?>">Beranda</a>
				</li>
				<li class="nav-item">
					<a class="nav-link <?= $halaman === 'keranjang' ? 'active' : '' ?>" href="<?= site_url('keranjang') ?>">
						Keranjang
						<span class="badge rounded-pill text-bg-light"><?= (int) $this->cart->total_items() ?></span>
					</a>
				</li>
			</ul>
		</div>
	</div>
</nav>

<!-- Isi utama halaman dimulai di sini, ditutup di footer.php -->
<main class="flex-grow-1">
