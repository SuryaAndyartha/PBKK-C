<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Controller halaman utama toko.
 * Menjadi default controller (lihat config/routes.php),
 * jadi dipanggil saat membuka http://localhost/tokoonline
 */
class Home extends CI_Controller {

	public function index()
	{
		// Panggil "petugas gudang" produk
		$this->load->model('Produk_model');

		// Siapkan data yang akan dikirim ke view
		$data['judul']  = 'Toko Online';
		$data['pesan']  = 'Selamat datang! Halaman ini dibuat oleh controller Home.';
		$data['produk'] = $this->Produk_model->get_all();

		// Panggil view application/views/home.php dan kirim $data
		$this->load->view('home', $data);
	}
}
