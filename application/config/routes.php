<?php
defined('BASEPATH') or exit('No direct script access allowed');

$route['default_controller'] = 'Controller';
$route['404_override']        = '';
$route['translate_uri_dashes'] = FALSE;

$route['index']   = 'Controller/index';
$route['logout']  = 'Controller/logout';
$route['menu']    = 'Controller/menu';

$route['topik']             = 'Controller/formTopik';
$route['tambah/topik']      = 'Controller/formTambahTopik';
$route['simpan_topik']      = 'Controller/tambahTopik';
$route['edit/topik/(:num)'] = 'Controller/formEditTopik/$1'; // Form edit topik
$route['update_topik']      = 'Controller/updateTopik';      // Proses update topik

$route['penerbit']                   = 'Controller/formPenerbit';            // Halaman utama penerbit
$route['tambah/penerbit']            = 'Controller/formTambahPenerbit';      // Form tambah penerbit
$route['simpan_penerbit']            = 'Controller/tambahPenerbit';          // Proses tambah penerbit
$route['edit/penerbit/(:num)']       = 'Controller/formEditPenerbit/$1';     // Form edit penerbit
$route['update_penerbit']            = 'Controller/updatePenerbit';          // Proses update penerbit

// AJAX endpoints penerbit
$route['ajax/penerbit']              = 'Controller/penerbit';
$route['ajax/detail_penerbit']       = 'Controller/getDetailPenerbit';

// Routes untuk ref_buku
$route['buku']                       = 'Controller/formBuku';              // Halaman utama buku
$route['tambah/buku']                = 'Controller/formTambahBukuRef';     // Form tambah buku
$route['simpan_buku']                = 'Controller/tambahBukuRef';         // Proses tambah buku
$route['edit/buku/(:num)']           = 'Controller/formEditBukuRef/$1';    // Form edit buku
$route['update_buku']                = 'Controller/updateBukuRef';         // Proses update buku
$route['ajax/buku_internal'] = 'Controller/bukuInternal';
$route['ajax/detail_buku_internal'] = 'Controller/getDetailBukuInternal';
// AJAX Routes untuk Buku Internal
$route['ajax/buku_internal_server_side'] = 'Controller/ajaxBukuInternalServerSide';
$route['ajax/buku_internal'] = 'Controller/bukuInternal';
$route['ajax/detail_buku_internal'] = 'Controller/getDetailBukuInternal';

// AJAX endpoints ref_buku
$route['ajax/buku_ref']              = 'Controller/bukuRef';
$route['ajax/detail_buku_ref']       = 'Controller/getDetailBukuRef';

$route['peminjaman']                 = 'Controller/peminjaman';
$route['cetak_label']                = 'Controller/formCetakLabel';
$route['cetak_barcode']              = 'Controller/formCetakBarcode';
