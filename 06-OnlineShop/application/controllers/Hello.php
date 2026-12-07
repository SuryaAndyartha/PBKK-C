<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Controller latihan: Hello World.
 * Tujuannya hanya untuk memahami hubungan URL -> controller -> method.
 */
class Hello extends CI_Controller {

	// URL: http://localhost/tokoonline/hello
	public function index()
	{
		echo 'Hello World dari CodeIgniter!';
	}

	// URL: http://localhost/tokoonline/hello/nama/Surya
	// Segmen ketiga URL ("Surya") otomatis masuk ke parameter $nama.
	public function nama($nama = 'Tamu')
	{
		echo 'Halo, ' . html_escape($nama) . '! Selamat datang di Toko Online.';
	}
}
