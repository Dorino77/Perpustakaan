<?php
defined('BASEPATH') or exit('No direct script access allowed');

$route['default_controller'] = 'Controller';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

$route['index'] = 'Controller/index';
$route['logout'] = 'Controller/logout';
$route['menu'] = 'Controller/menu';

// Routes untuk buku
$route['tambah_buku'] = 'Controller/formTambahBuku';
$route['ubah_buku'] = 'Controller/formUbahBuku';
$route['buku/(:num)/edit'] = 'Controller/formEditBuku/$1';  // Route untuk form edit
$route['buku/update'] = 'Controller/updateBuku';           // Route untuk proses update

// Route untuk form hapus buku
$route['hapus_buku'] = 'Controller/formHapusBuku';
$route['proses_hapus_buku'] = 'Controller/hapusBuku';

$route['peminjaman'] = 'Controller/peminjaman';

$route['cetak_label'] = 'Controller/formCetakLabel';  // Route untuk form cetak label

// Routes untuk AJAX calls
$route['Controller/contoh1'] = 'Controller/contoh1';
$route['Controller/contoh2'] = 'Controller/contoh2';
$route['Controller/getDetailBuku'] = 'Controller/getDetailBuku';
$route['Controller/hapusBuku'] = 'Controller/hapusBuku';
