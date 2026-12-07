<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
 * Pesan error library Upload dalam bahasa Indonesia.
 * File ini menimpa pesan bawaan (system/language/english/upload_lang.php)
 * karena aplikasi memakai bahasa default "english" (config.php).
 * Hanya pesan yang mungkin muncul di aplikasi ini yang diterjemahkan.
 */
$lang['upload_file_exceeds_limit']    = 'Ukuran file melebihi batas yang diizinkan PHP.';
$lang['upload_file_exceeds_form_limit'] = 'Ukuran file melebihi batas yang diizinkan form.';
$lang['upload_file_partial']          = 'File hanya terunggah sebagian. Silakan coba lagi.';
$lang['upload_no_temp_directory']     = 'Folder sementara untuk upload tidak ditemukan.';
$lang['upload_unable_to_write_file']  = 'File gagal disimpan ke folder tujuan.';
$lang['upload_invalid_filetype']      = 'Tipe file tidak diizinkan. Gunakan gambar JPG atau PNG.';
$lang['upload_invalid_filesize']      = 'Ukuran gambar terlalu besar. Maksimal 2 MB.';
$lang['upload_destination_error']     = 'Gambar gagal dipindahkan ke folder tujuan.';
$lang['upload_no_filepath']           = 'Folder tujuan upload tidak ditemukan.';
$lang['upload_not_writable']          = 'Folder tujuan upload tidak bisa ditulisi. Periksa izin folder assets/uploads/produk.';
