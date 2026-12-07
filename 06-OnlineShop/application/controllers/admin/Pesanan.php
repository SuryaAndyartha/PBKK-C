<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Controller admin untuk melihat pesanan dan mengubah statusnya.
 *   /admin/pesanan            -> daftar pesanan
 *   /admin/pesanan/detail/3   -> isi pesanan nomor 3
 *   /admin/pesanan/status/3   -> ubah status pesanan 3 (POST)
 */
class Pesanan extends Admin_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Pesanan_model');
	}

	public function index()
	{
		$data['judul']   = 'Pesanan';
		$data['menu']    = 'pesanan';
		$data['pesanan'] = $this->Pesanan_model->get_all();

		$this->load->view('admin/pesanan/index', $data);
	}

	public function detail($id = 0)
	{
		$pesanan = $this->Pesanan_model->get_by_id((int) $id);
		if ( ! $pesanan)
		{
			show_404();
		}

		$data['judul']         = 'Pesanan #' . $pesanan->id;
		$data['menu']          = 'pesanan';
		$data['pesanan']       = $pesanan;
		$data['detail']        = $this->Pesanan_model->get_detail($pesanan->id);
		$data['daftar_status'] = $this->Pesanan_model->daftar_status;

		$this->load->view('admin/pesanan/detail', $data);
	}

	public function status($id = 0)
	{
		if ($this->input->method() !== 'post')
		{
			redirect('admin/pesanan');
		}

		$pesanan = $this->Pesanan_model->get_by_id((int) $id);
		if ( ! $pesanan)
		{
			show_404();
		}

		// Hanya status yang ada di daftar yang boleh disimpan
		$status = $this->input->post('status');
		if (in_array($status, $this->Pesanan_model->daftar_status, TRUE))
		{
			$this->Pesanan_model->update_status($pesanan->id, $status);
			$this->session->set_flashdata('pesan', 'Status pesanan #' . $pesanan->id . ' diubah menjadi "' . $status . '".');
		}

		redirect('admin/pesanan/detail/' . $pesanan->id);
	}
}
