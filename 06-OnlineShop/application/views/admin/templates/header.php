<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<title><?= isset($judul) ? html_escape($judul) . ' - ' : '' ?>Admin Toko Online</title>

	<!-- Ikon Font Awesome dan CSS template SB Admin 2 (file lokal) -->
	<link rel="stylesheet" href="<?= base_url('assets/sb-admin-2/vendor/fontawesome-free/css/all.min.css') ?>">
	<link rel="stylesheet" href="<?= base_url('assets/sb-admin-2/css/sb-admin-2.min.css') ?>">
</head>
<body id="page-top">

<!-- Pembungkus seluruh halaman admin -->
<div id="wrapper">

	<!-- ================= SIDEBAR (menu kiri) ================= -->
	<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

		<!-- Logo / nama aplikasi -->
		<a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?= site_url('admin') ?>">
			<div class="sidebar-brand-icon">
				<i class="fas fa-store"></i>
			</div>
			<div class="sidebar-brand-text mx-3">Admin Toko</div>
		</a>

		<hr class="sidebar-divider my-0">

		<!-- Menu: Dashboard -->
		<li class="nav-item <?= (isset($menu) && $menu === 'dashboard') ? 'active' : '' ?>">
			<a class="nav-link" href="<?= site_url('admin') ?>">
				<i class="fas fa-fw fa-tachometer-alt"></i>
				<span>Dashboard</span>
			</a>
		</li>

		<!-- Menu: Produk -->
		<li class="nav-item <?= (isset($menu) && $menu === 'produk') ? 'active' : '' ?>">
			<a class="nav-link" href="<?= site_url('admin/produk') ?>">
				<i class="fas fa-fw fa-box"></i>
				<span>Produk</span>
			</a>
		</li>

		<!-- Menu: Pesanan -->
		<li class="nav-item <?= (isset($menu) && $menu === 'pesanan') ? 'active' : '' ?>">
			<a class="nav-link" href="<?= site_url('admin/pesanan') ?>">
				<i class="fas fa-fw fa-shopping-cart"></i>
				<span>Pesanan</span>
			</a>
		</li>

		<hr class="sidebar-divider">

		<!-- Menu: kembali ke tampilan toko (dibuka di tab baru) -->
		<li class="nav-item">
			<a class="nav-link" href="<?= site_url() ?>" target="_blank">
				<i class="fas fa-fw fa-external-link-alt"></i>
				<span>Lihat Toko</span>
			</a>
		</li>

		<hr class="sidebar-divider d-none d-md-block">

		<!-- Tombol untuk mengecilkan/membesarkan sidebar -->
		<div class="text-center d-none d-md-inline">
			<button class="rounded-circle border-0" id="sidebarToggle"></button>
		</div>

	</ul>
	<!-- ================= AKHIR SIDEBAR ================= -->

	<!-- Area kanan: topbar + isi halaman + footer -->
	<div id="content-wrapper" class="d-flex flex-column">
		<div id="content">

			<!-- ================= TOPBAR (bar atas) ================= -->
			<nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

				<!-- Tombol buka/tutup sidebar (hanya muncul di layar kecil) -->
				<button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
					<i class="fa fa-bars"></i>
				</button>

				<ul class="navbar-nav ml-auto align-items-center">
					<!-- Nama admin yang sedang login (diambil dari session) -->
					<li class="nav-item">
						<span class="nav-link">
							<span class="mr-2 d-none d-lg-inline text-gray-600 small"><?= html_escape($this->session->userdata('nama')) ?></span>
							<i class="fas fa-user-circle fa-2x text-gray-400"></i>
						</span>
					</li>

					<div class="topbar-divider d-none d-sm-block"></div>

					<!-- Tombol logout (dikirim lewat POST) -->
					<li class="nav-item">
						<?= form_open('logout', array(
							'class'    => 'd-inline',
							'onsubmit' => "return confirm('Yakin ingin logout?');"
						)) ?>
							<button type="submit" class="btn btn-sm btn-outline-danger">
								<i class="fas fa-sign-out-alt fa-sm"></i> Logout
							</button>
						<?= form_close() ?>
					</li>
				</ul>

			</nav>
			<!-- ================= AKHIR TOPBAR ================= -->

			<!-- Isi halaman dimulai di sini, ditutup di footer.php -->
			<div class="container-fluid">
