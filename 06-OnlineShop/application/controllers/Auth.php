<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Controller login & logout admin.
 *   /login   -> form login     (lihat route 'login' di config/routes.php)
 *   /logout  -> keluar         (hanya lewat POST)
 *
 * Sengaja TIDAK memakai Admin_Controller, karena halaman login
 * harus bisa dibuka oleh orang yang belum login.
 */
class Auth extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('User_model');
		$this->load->library('form_validation');
	}

	public function index()
	{
		redirect('login');
	}

	// Tampilkan form login, lalu periksa username & password
	public function login()
	{
		// Sudah login -> tidak perlu login lagi
		if ($this->session->userdata('logged_in'))
		{
			redirect('admin');
		}

		$this->form_validation->set_rules('username', 'Username', 'trim|required');
		$this->form_validation->set_rules('password', 'Password', 'required');
		$this->form_validation->set_message('required', '{field} wajib diisi.');

		$data['error'] = '';

		if ($this->form_validation->run() === TRUE)
		{
			$username = $this->input->post('username');
			$password = $this->input->post('password');

			$user = $this->User_model->get_by_username($username);

			// Cocokkan password yang diketik dengan hash di database
			if ($user && password_verify($password, $user->password))
			{
				// Ganti nomor session (mencegah pembajakan session)
				$this->session->sess_regenerate(TRUE);

				// Simpan "kartu tanda masuk" di session
				$this->session->set_userdata(array(
					'logged_in' => TRUE,
					'user_id'   => $user->id,
					'username'  => $user->username,
					'nama'      => $user->nama,
				));

				redirect('admin');
			}

			// Sengaja tidak memberi tahu mana yang salah (username atau password)
			$data['error'] = 'Username atau password salah.';
		}

		$this->load->view('auth/login', $data);
	}

	// Keluar: hapus "kartu tanda masuk" dari session
	public function logout()
	{
		if ($this->input->method() !== 'post')
		{
			redirect('admin');
		}

		$this->session->unset_userdata(array('logged_in', 'user_id', 'username', 'nama'));
		$this->session->sess_regenerate(TRUE);

		$this->session->set_flashdata('pesan', 'Anda telah logout.');
		redirect('login');
	}
}
