<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Model pesanan: mengurus tabel pesanan (kepala nota)
 * dan pesanan_detail (isi nota).
 */
class Pesanan_model extends CI_Model {

	private $table        = 'pesanan';
	private $table_detail = 'pesanan_detail';

	// Status yang boleh dipakai
	public $daftar_status = array('Baru', 'Diproses', 'Selesai');

	/**
	 * Simpan pesanan baru beserta isinya, sekaligus mengurangi stok.
	 * Semua langkah dibungkus TRANSAKSI: berhasil semua, atau batal semua.
	 *
	 * @param array $pembeli  array('nama_pembeli' => ..., 'no_hp' => ..., 'alamat' => ...)
	 * @param array $items    daftar array('id' => id produk, 'qty' => jumlah)
	 * @return array          array('ok' => TRUE, 'id' => id pesanan)
	 *                        atau array('ok' => FALSE, 'error' => pesan)
	 */
	public function buat_pesanan($pembeli, $items)
	{
		$this->db->trans_begin();

		$total  = 0;
		$detail = array();

		foreach ($items as $item)
		{
			$qty    = (int) $item['qty'];
			$produk = $this->db->get_where('produk', array('id' => (int) $item['id']))->row();

			if ( ! $produk)
			{
				$this->db->trans_rollback();
				return array('ok' => FALSE, 'error' => 'Ada produk di keranjang yang sudah tidak dijual.');
			}

			// Kurangi stok HANYA jika stoknya masih cukup:
			// UPDATE produk SET stok = stok - qty WHERE id = ? AND stok >= qty
			$this->db->set('stok', 'stok - ' . $qty, FALSE)
			         ->where('id', $produk->id)
			         ->where('stok >=', $qty)
			         ->update('produk');

			if ($this->db->affected_rows() !== 1)
			{
				$this->db->trans_rollback();
				return array('ok' => FALSE, 'error' => 'Stok "' . $produk->nama . '" tidak cukup. Silakan periksa keranjang.');
			}

			// Nama & harga disalin dari database (bukan dari keranjang)
			$subtotal = $produk->harga * $qty;
			$total   += $subtotal;

			$detail[] = array(
				'produk_id'   => $produk->id,
				'nama_produk' => $produk->nama,
				'harga'       => $produk->harga,
				'qty'         => $qty,
				'subtotal'    => $subtotal,
			);
		}

		// Kepala nota
		$this->db->insert($this->table, array(
			'nama_pembeli' => $pembeli['nama_pembeli'],
			'no_hp'        => $pembeli['no_hp'],
			'alamat'       => $pembeli['alamat'],
			'total'        => $total,
			'status'       => 'Baru',
			'tanggal'      => date('Y-m-d H:i:s'),   // memakai zona waktu Asia/Jakarta (Langkah 2b)
		));
		$pesanan_id = $this->db->insert_id();

		// Isi nota
		foreach ($detail as $baris)
		{
			$baris['pesanan_id'] = $pesanan_id;
			$this->db->insert($this->table_detail, $baris);
		}

		if ($this->db->trans_status() === FALSE)
		{
			$this->db->trans_rollback();
			return array('ok' => FALSE, 'error' => 'Pesanan gagal disimpan. Silakan coba lagi.');
		}

		$this->db->trans_commit();
		return array('ok' => TRUE, 'id' => $pesanan_id);
	}

	// Semua pesanan, yang terbaru di atas
	public function get_all()
	{
		return $this->db->order_by('id', 'DESC')->get($this->table)->result();
	}

	// Satu pesanan (kepala nota)
	public function get_by_id($id)
	{
		return $this->db->get_where($this->table, array('id' => $id))->row();
	}

	// Isi nota sebuah pesanan
	public function get_detail($pesanan_id)
	{
		return $this->db->order_by('id', 'ASC')
		                ->get_where($this->table_detail, array('pesanan_id' => $pesanan_id))
		                ->result();
	}

	// Ubah status pesanan
	public function update_status($id, $status)
	{
		return $this->db->where('id', $id)->update($this->table, array('status' => $status));
	}

	// Hitung pesanan dengan status tertentu (untuk dashboard)
	public function count_by_status($status)
	{
		return $this->db->where('status', $status)->count_all_results($this->table);
	}
}
