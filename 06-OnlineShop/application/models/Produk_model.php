<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Model produk: satu-satunya bagian yang "berbicara" dengan tabel produk.
 * Controller cukup memanggil method di sini, tanpa perlu tahu query SQL-nya.
 */
class Produk_model extends CI_Model {

	// Nama tabel di database
	private $table = 'produk';

	/**
	 * Ambil SEMUA produk, yang terbaru di atas.
	 * SQL-nya kira-kira: SELECT * FROM produk ORDER BY id DESC
	 */
	public function get_all()
	{
		return $this->db->order_by('id', 'DESC')
		                ->get($this->table)
		                ->result();
	}

	/**
	 * Ambil SATU produk berdasarkan id.
	 * SQL-nya kira-kira: SELECT * FROM produk WHERE id = ?
	 * Hasilnya NULL kalau produk tidak ditemukan.
	 */
	public function get_by_id($id)
	{
		return $this->db->get_where($this->table, array('id' => $id))
		                ->row();
	}

	/**
	 * Hitung jumlah produk.
	 * SQL-nya kira-kira: SELECT COUNT(*) FROM produk
	 */
	public function count_all()
	{
		return $this->db->count_all($this->table);
	}

	/**
	 * Jumlahkan stok semua produk.
	 * SQL-nya kira-kira: SELECT SUM(stok) AS stok FROM produk
	 */
	public function total_stok()
	{
		$hasil = $this->db->select_sum('stok')->get($this->table)->row();
		return (int) $hasil->stok;
	}

	/**
	 * Hitung produk yang stoknya habis (stok = 0).
	 * SQL-nya kira-kira: SELECT COUNT(*) FROM produk WHERE stok = 0
	 */
	public function count_stok_habis()
	{
		return $this->db->where('stok', 0)->count_all_results($this->table);
	}

	/**
	 * Simpan produk baru.
	 * SQL-nya kira-kira: INSERT INTO produk (nama, deskripsi, harga, stok) VALUES (...)
	 */
	public function insert($data)
	{
		return $this->db->insert($this->table, $data);
	}

	/**
	 * Ubah data produk berdasarkan id.
	 * SQL-nya kira-kira: UPDATE produk SET nama = ..., harga = ... WHERE id = ?
	 */
	public function update($id, $data)
	{
		return $this->db->where('id', $id)->update($this->table, $data);
	}

	/**
	 * Hapus produk berdasarkan id.
	 * SQL-nya kira-kira: DELETE FROM produk WHERE id = ?
	 */
	public function delete($id)
	{
		return $this->db->where('id', $id)->delete($this->table);
	}
}
