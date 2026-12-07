<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Controller halaman Dashboard admin.
 * URL: http://localhost/tokoonline/admin  (lihat route 'admin' di config/routes.php)
 *  atau http://localhost/tokoonline/admin/dashboard
 */
class Dashboard extends Admin_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Produk_model');
		$this->load->model('Pesanan_model');
	}

	public function index()
	{
		$data['judul'] = 'Dashboard';
		$data['menu']  = 'dashboard';   // menandai menu sidebar yang sedang aktif

		// Ringkasan angka untuk kartu statistik
		$data['jumlah_produk'] = $this->Produk_model->count_all();
		$data['total_stok']    = $this->Produk_model->total_stok();
		$data['stok_habis']    = $this->Produk_model->count_stok_habis();
		$data['pesanan_baru']  = $this->Pesanan_model->count_by_status('Baru');

		$this->load->view('admin/dashboard', $data);
	}
}
