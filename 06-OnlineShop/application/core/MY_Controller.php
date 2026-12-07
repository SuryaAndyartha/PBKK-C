<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * File ini dimuat otomatis oleh CodeIgniter (awalan "MY_" di config.php).
 * Isinya class induk khusus untuk semua controller halaman admin.
 */
class Admin_Controller extends CI_Controller {

	public function __construct()
	{
		parent::__construct();

		// Satpam: belum login -> arahkan ke halaman login
		if ( ! $this->session->userdata('logged_in'))
		{
			$this->session->set_flashdata('error', 'Silakan login terlebih dahulu.');
			redirect('login');
		}
	}
}
