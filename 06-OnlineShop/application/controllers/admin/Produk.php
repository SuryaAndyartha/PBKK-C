<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Controller admin untuk mengelola produk (CRUD + upload gambar).
 *   /admin/produk            -> daftar produk        (Read)
 *   /admin/produk/tambah     -> form tambah produk   (Create)
 *   /admin/produk/edit/3     -> form ubah produk     (Update)
 *   /admin/produk/hapus/3    -> hapus produk         (Delete, hanya lewat POST)
 */
class Produk extends Admin_Controller {

	// Folder penyimpanan gambar produk (relatif terhadap folder utama tokoonline)
	private $folder_gambar = 'assets/uploads/produk/';

	// Pesan error upload terakhir (diisi oleh _upload_gambar)
	private $error_upload = '';

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Produk_model');
		$this->load->library('form_validation');
	}

	// READ: tampilkan semua produk dalam tabel
	public function index()
	{
		$data['judul']  = 'Produk';
		$data['menu']   = 'produk';
		$data['produk'] = $this->Produk_model->get_all();

		$this->load->view('admin/produk/index', $data);
	}

	// CREATE: tampilkan form kosong, lalu simpan produk baru
	public function tambah()
	{
		$this->_aturan_validasi();

		// Form belum dikirim, atau isinya belum benar -> tampilkan form
		if ($this->form_validation->run() === FALSE)
		{
			$this->_tampil_form('Tambah Produk', NULL, 'admin/produk/tambah');
			return;
		}

		// Isi form benar -> proses gambar (boleh tidak memilih gambar)
		$gambar = $this->_upload_gambar();
		if ($gambar === FALSE)
		{
			$this->_tampil_form('Tambah Produk', NULL, 'admin/produk/tambah');
			return;
		}

		$input = $this->_ambil_input();
		if ($gambar !== NULL)
		{
			$input['gambar'] = $gambar;
		}

		$this->Produk_model->insert($input);

		$this->session->set_flashdata('pesan', 'Produk berhasil ditambahkan.');
		redirect('admin/produk');
	}

	// UPDATE: tampilkan form berisi data lama, lalu simpan perubahan
	public function edit($id = 0)
	{
		$produk = $this->Produk_model->get_by_id((int) $id);
		if ( ! $produk)
		{
			show_404();
		}

		$aksi = 'admin/produk/edit/' . $produk->id;
		$this->_aturan_validasi();

		if ($this->form_validation->run() === FALSE)
		{
			$this->_tampil_form('Edit Produk', $produk, $aksi);
			return;
		}

		$gambar = $this->_upload_gambar();
		if ($gambar === FALSE)
		{
			$this->_tampil_form('Edit Produk', $produk, $aksi);
			return;
		}

		$input = $this->_ambil_input();
		if ($gambar !== NULL)
		{
			$input['gambar'] = $gambar;
		}
		elseif ($this->input->post('hapus_gambar') && $produk->gambar)
		{
			// Admin mencentang "Hapus gambar ini" tanpa memilih gambar baru
			$input['gambar'] = NULL;
		}

		$this->Produk_model->update($produk->id, $input);

		// Gambar diganti atau dihapus -> buang file gambar lama
		if (array_key_exists('gambar', $input))
		{
			$this->_hapus_file_gambar($produk->gambar);
		}

		$this->session->set_flashdata('pesan', 'Produk berhasil diperbarui.');
		redirect('admin/produk');
	}

	// DELETE: hapus produk (hanya menerima kiriman form / POST)
	public function hapus($id = 0)
	{
		// Mencegah penghapusan lewat link biasa / mengetik URL di browser
		if ($this->input->method() !== 'post')
		{
			redirect('admin/produk');
		}

		$produk = $this->Produk_model->get_by_id((int) $id);
		if ( ! $produk)
		{
			show_404();
		}

		$this->Produk_model->delete($produk->id);
		$this->_hapus_file_gambar($produk->gambar);

		$this->session->set_flashdata('pesan', 'Produk "' . $produk->nama . '" berhasil dihapus.');
		redirect('admin/produk');
	}

	// ------------------------------------------------------------------
	// Method bantuan (diawali garis bawah = tidak bisa dibuka lewat URL)
	// ------------------------------------------------------------------

	// Tampilkan form tambah/edit
	private function _tampil_form($judul, $produk, $aksi)
	{
		$data['judul']        = $judul;
		$data['menu']         = 'produk';
		$data['produk']       = $produk;              // NULL = form kosong
		$data['aksi']         = $aksi;                // tujuan pengiriman form
		$data['error_upload'] = $this->error_upload;  // pesan error gambar (jika ada)

		$this->load->view('admin/produk/form', $data);
	}

	// Aturan pemeriksaan isi form
	private function _aturan_validasi()
	{
		$this->form_validation->set_rules('nama', 'Nama produk', 'trim|required|max_length[100]');
		$this->form_validation->set_rules('harga', 'Harga', 'trim|required|integer|greater_than_equal_to[0]');
		$this->form_validation->set_rules('stok', 'Stok', 'trim|required|integer|greater_than_equal_to[0]');
		$this->form_validation->set_rules('deskripsi', 'Deskripsi', 'trim');

		// Pesan error dalam bahasa Indonesia
		$this->form_validation->set_message('required', '{field} wajib diisi.');
		$this->form_validation->set_message('integer', '{field} harus berupa angka bulat tanpa titik atau koma.');
		$this->form_validation->set_message('greater_than_equal_to', '{field} tidak boleh kurang dari {param}.');
		$this->form_validation->set_message('max_length', '{field} maksimal {param} karakter.');
	}

	// Ambil isi form yang akan disimpan ke database
	private function _ambil_input()
	{
		return array(
			'nama'      => $this->input->post('nama'),
			'deskripsi' => $this->input->post('deskripsi'),
			'harga'     => (int) $this->input->post('harga'),
			'stok'      => (int) $this->input->post('stok'),
		);
	}

	/**
	 * Proses upload gambar dari kolom "gambar".
	 * Hasil:
	 *   - nama file baru  -> upload berhasil
	 *   - NULL            -> admin tidak memilih file (tidak apa-apa)
	 *   - FALSE           -> upload gagal, alasannya ada di $this->error_upload
	 */
	private function _upload_gambar()
	{
		if (empty($_FILES['gambar']['name']))
		{
			return NULL;
		}

		$config['upload_path']      = FCPATH . $this->folder_gambar;
		$config['allowed_types']    = 'jpg|jpeg|png';
		$config['max_size']         = 2048;   // dalam KB (2 MB)
		$config['encrypt_name']     = TRUE;   // nama file diganti acak, misal 3f9a1c...png
		$config['file_ext_tolower'] = TRUE;   // .JPG -> .jpg

		$this->load->library('upload', $config);

		if ( ! $this->upload->do_upload('gambar'))
		{
			$this->error_upload = $this->upload->display_errors('', '');
			return FALSE;
		}

		return $this->upload->data('file_name');
	}

	// Hapus file gambar dari folder (jika ada)
	private function _hapus_file_gambar($nama_file)
	{
		if (empty($nama_file))
		{
			return;
		}

		$path = FCPATH . $this->folder_gambar . basename($nama_file);
		if (is_file($path))
		{
			unlink($path);
		}
	}
}
