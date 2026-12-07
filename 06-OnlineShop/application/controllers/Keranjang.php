<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Controller keranjang belanja & checkout untuk pengunjung.
 *   /keranjang                -> isi keranjang
 *   /keranjang/tambah         -> masukkan produk      (POST)
 *   /keranjang/ubah           -> ubah jumlah          (POST)
 *   /keranjang/hapus/<rowid>  -> keluarkan produk     (POST)
 *   /keranjang/checkout       -> isi data & buat pesanan
 *   /keranjang/sukses         -> nota pesanan terakhir
 *
 * Library "cart" dimuat otomatis (config/autoload.php) dan
 * menyimpan isi keranjang di session masing-masing pengunjung.
 */
class Keranjang extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Produk_model');
		$this->load->model('Pesanan_model');
		$this->load->library('form_validation');

		// Izinkan nama produk berisi karakter apa pun (misal "&", "(", "/")
		$this->cart->product_name_safe = FALSE;
	}

	// Tampilkan isi keranjang
	public function index()
	{
		$data['judul']      = 'Keranjang - Toko Online';
		$data['peringatan'] = $this->_sinkron_keranjang();
		$data['isi']        = $this->cart->contents();

		$this->load->view('keranjang/index', $data);
	}

	// Masukkan produk ke keranjang
	public function tambah()
	{
		if ($this->input->method() !== 'post')
		{
			redirect('keranjang');
		}

		$produk = $this->Produk_model->get_by_id((int) $this->input->post('produk_id'));
		if ( ! $produk)
		{
			show_404();
		}

		$qty = max(1, (int) $this->input->post('qty'));
		$sudah_ada = $this->_qty_di_keranjang($produk->id);

		// Jumlah di keranjang tidak boleh melebihi stok
		if ($sudah_ada + $qty > $produk->stok)
		{
			$this->session->set_flashdata('error',
				'Stok "' . $produk->nama . '" tidak cukup. Tersisa ' . (int) $produk->stok
				. ', di keranjang sudah ada ' . $sudah_ada . '.');
			redirect('produk/detail/' . $produk->id);
		}

		$this->cart->insert(array(
			'id'    => $produk->id,
			'qty'   => $qty,
			'price' => $produk->harga,
			'name'  => $produk->nama,
		));

		$this->session->set_flashdata('pesan', '"' . $produk->nama . '" dimasukkan ke keranjang.');
		redirect('keranjang');
	}

	// Ubah jumlah beberapa produk sekaligus (tombol "Perbarui Keranjang")
	public function ubah()
	{
		if ($this->input->method() !== 'post')
		{
			redirect('keranjang');
		}

		$qty_baru   = (array) $this->input->post('qty');
		$peringatan = array();

		foreach ($this->cart->contents() as $item)
		{
			if ( ! isset($qty_baru[$item['rowid']]))
			{
				continue;
			}

			$qty = (int) $qty_baru[$item['rowid']];

			// 0 atau kurang -> keluarkan dari keranjang
			if ($qty <= 0)
			{
				$this->cart->remove($item['rowid']);
				continue;
			}

			// Lebih dari stok -> dibatasi sebanyak stok
			$produk = $this->Produk_model->get_by_id($item['id']);
			if ($produk && $qty > $produk->stok)
			{
				$qty = (int) $produk->stok;
				$peringatan[] = 'Jumlah "' . $item['name'] . '" dibatasi sesuai stok tersisa (' . $qty . ').';
			}

			$this->cart->update(array('rowid' => $item['rowid'], 'qty' => $qty));
		}

		if ($peringatan)
		{
			$this->session->set_flashdata('error', implode(' ', $peringatan));
		}
		$this->session->set_flashdata('pesan', 'Keranjang diperbarui.');
		redirect('keranjang');
	}

	// Keluarkan satu produk dari keranjang
	public function hapus($rowid = '')
	{
		if ($this->input->method() === 'post' && $this->cart->get_item($rowid))
		{
			$this->cart->remove($rowid);
			$this->session->set_flashdata('pesan', 'Produk dikeluarkan dari keranjang.');
		}
		redirect('keranjang');
	}

	// Isi data pembeli lalu buat pesanan
	public function checkout()
	{
		if ($this->cart->total_items() <= 0)
		{
			$this->session->set_flashdata('error', 'Keranjang masih kosong.');
			redirect('keranjang');
		}

		// Cocokkan lagi dengan database. Ada yang berubah -> kembali ke keranjang dulu
		$peringatan = $this->_sinkron_keranjang();
		if ($peringatan)
		{
			$this->session->set_flashdata('error', implode(' ', $peringatan));
			redirect('keranjang');
		}

		$this->form_validation->set_rules('nama_pembeli', 'Nama', 'trim|required|max_length[100]');
		$this->form_validation->set_rules('no_hp', 'No. HP', 'trim|required|regex_match[/^\+?[0-9]{8,15}$/]');
		$this->form_validation->set_rules('alamat', 'Alamat', 'trim|required');

		$this->form_validation->set_message('required', '{field} wajib diisi.');
		$this->form_validation->set_message('max_length', '{field} maksimal {param} karakter.');
		$this->form_validation->set_message('regex_match', '{field} harus berupa angka 8-15 digit (boleh diawali +).');

		$data['judul'] = 'Checkout - Toko Online';
		$data['error'] = '';

		if ($this->form_validation->run() === TRUE)
		{
			$items = array();
			foreach ($this->cart->contents() as $item)
			{
				$items[] = array('id' => $item['id'], 'qty' => $item['qty']);
			}

			$hasil = $this->Pesanan_model->buat_pesanan(array(
				'nama_pembeli' => $this->input->post('nama_pembeli'),
				'no_hp'        => $this->input->post('no_hp'),
				'alamat'       => $this->input->post('alamat'),
			), $items);

			if ($hasil['ok'])
			{
				$this->cart->destroy();                                    // kosongkan keranjang
				$this->session->set_userdata('pesanan_terakhir', $hasil['id']);
				redirect('keranjang/sukses');
			}

			$data['error'] = $hasil['error'];
		}

		$data['isi'] = $this->cart->contents();
		$this->load->view('keranjang/checkout', $data);
	}

	// Nota pesanan yang barusan dibuat (hanya milik pengunjung ini)
	public function sukses()
	{
		$id      = (int) $this->session->userdata('pesanan_terakhir');
		$pesanan = $id ? $this->Pesanan_model->get_by_id($id) : NULL;

		if ( ! $pesanan)
		{
			redirect('');
		}

		$data['judul']   = 'Pesanan Berhasil - Toko Online';
		$data['pesanan'] = $pesanan;
		$data['detail']  = $this->Pesanan_model->get_detail($pesanan->id);

		$this->load->view('keranjang/sukses', $data);
	}

	// ------------------------------------------------------------------
	// Method bantuan
	// ------------------------------------------------------------------

	// Berapa jumlah produk tertentu yang sudah ada di keranjang
	private function _qty_di_keranjang($produk_id)
	{
		foreach ($this->cart->contents() as $item)
		{
			if ((int) $item['id'] === (int) $produk_id)
			{
				return (int) $item['qty'];
			}
		}
		return 0;
	}

	/**
	 * Cocokkan isi keranjang dengan data terbaru di database:
	 * produk dihapus/stok habis -> dikeluarkan, jumlah > stok -> dibatasi,
	 * harga berubah -> diperbarui. Hasilnya daftar pesan peringatan.
	 */
	private function _sinkron_keranjang()
	{
		$peringatan = array();

		foreach ($this->cart->contents() as $item)
		{
			$produk = $this->Produk_model->get_by_id($item['id']);

			if ( ! $produk || $produk->stok <= 0)
			{
				$this->cart->remove($item['rowid']);
				$peringatan[] = '"' . $item['name'] . '" sudah tidak tersedia dan dikeluarkan dari keranjang.';
				continue;
			}

			$perubahan = array('rowid' => $item['rowid']);

			if ($item['qty'] > $produk->stok)
			{
				$perubahan['qty'] = (int) $produk->stok;
				$peringatan[] = 'Jumlah "' . $item['name'] . '" disesuaikan dengan stok tersisa (' . (int) $produk->stok . ').';
			}

			if ((int) $item['price'] !== (int) $produk->harga)
			{
				$perubahan['price'] = $produk->harga;
				$peringatan[] = 'Harga "' . $item['name'] . '" berubah menjadi Rp ' . number_format($produk->harga, 0, ',', '.') . '.';
			}

			if (count($perubahan) > 1)
			{
				$this->cart->update($perubahan);
			}
		}

		return $peringatan;
	}
}
