<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Controller halaman produk untuk pengunjung toko.
 */
class Produk extends CI_Controller {

	// Dijalankan otomatis setiap kali controller ini dipanggil
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Produk_model');
	}

	// URL: /produk  -> tidak ada daftar terpisah, arahkan ke beranda
	public function index()
	{
		redirect('');
	}

	// URL: /produk/detail/3  -> tampilkan produk dengan id 3
	public function detail($id = 0)
	{
		$produk = $this->Produk_model->get_by_id((int) $id);

		// Produk tidak ada di database -> tampilkan halaman 404
		if ( ! $produk)
		{
			show_404();
		}

		$data['judul']  = $produk->nama . ' - Toko Online';
		$data['produk'] = $produk;

		$this->load->view('produk/detail', $data);
	}
}
