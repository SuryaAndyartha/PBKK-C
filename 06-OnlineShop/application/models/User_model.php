<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Model user: mengambil data akun admin dari tabel user.
 */
class User_model extends CI_Model {

	private $table = 'user';

	/**
	 * Ambil SATU user berdasarkan username.
	 * SQL-nya kira-kira: SELECT * FROM user WHERE username = ?
	 * Hasilnya NULL kalau username tidak ditemukan.
	 */
	public function get_by_username($username)
	{
		return $this->db->get_where($this->table, array('username' => $username))
		                ->row();
	}
}
