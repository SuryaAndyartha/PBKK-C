<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<title>Login Admin - Toko Online</title>

	<!-- Memakai CSS template SB Admin 2 yang sama dengan halaman admin -->
	<link rel="stylesheet" href="<?= base_url('assets/sb-admin-2/vendor/fontawesome-free/css/all.min.css') ?>">
	<link rel="stylesheet" href="<?= base_url('assets/sb-admin-2/css/sb-admin-2.min.css') ?>">
</head>
<body class="bg-gradient-primary">

<div class="container">
	<div class="row justify-content-center">
		<div class="col-xl-5 col-lg-6 col-md-8">

			<div class="card o-hidden border-0 shadow-lg my-5">
				<div class="card-body p-5">

					<div class="text-center mb-4">
						<i class="fas fa-store fa-3x text-primary mb-3"></i>
						<h1 class="h4 text-gray-900">Login Admin Toko</h1>
					</div>

					<!-- Pesan dari halaman lain (misalnya setelah logout) -->
					<?php if ($this->session->flashdata('pesan')): ?>
						<div class="alert alert-success"><?= html_escape($this->session->flashdata('pesan')) ?></div>
					<?php endif; ?>

					<!-- Pesan "Silakan login terlebih dahulu" dari Admin_Controller -->
					<?php if ($this->session->flashdata('error')): ?>
						<div class="alert alert-warning"><?= html_escape($this->session->flashdata('error')) ?></div>
					<?php endif; ?>

					<!-- Pesan "Username atau password salah" -->
					<?php if ($error): ?>
						<div class="alert alert-danger"><?= html_escape($error) ?></div>
					<?php endif; ?>

					<?= form_open('login') ?>

						<div class="form-group">
							<label for="username" class="small">Username</label>
							<input type="text" name="username" id="username" autocomplete="username"
								   class="form-control <?= form_error('username') ? 'is-invalid' : '' ?>"
								   value="<?= set_value('username') ?>" autofocus>
							<?= form_error('username', '<div class="invalid-feedback">', '</div>') ?>
						</div>

						<div class="form-group">
							<label for="password" class="small">Password</label>
							<!-- Password sengaja TIDAK diisi ulang dengan set_value -->
							<input type="password" name="password" id="password" autocomplete="current-password"
								   class="form-control <?= form_error('password') ? 'is-invalid' : '' ?>">
							<?= form_error('password', '<div class="invalid-feedback">', '</div>') ?>
						</div>

						<button type="submit" class="btn btn-primary btn-block">
							<i class="fas fa-sign-in-alt"></i> Login
						</button>

					<?= form_close() ?>

					<hr>
					<div class="text-center">
						<a class="small" href="<?= site_url() ?>">&larr; Kembali ke Toko</a>
					</div>

				</div>
			</div>

		</div>
	</div>
</div>

</body>
</html>
