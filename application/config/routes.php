<?php
defined('BASEPATH') or exit('No direct script access allowed');

$route['default_controller'] = 'Controller';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

$route['index'] = 'Controller/index';
$route['logout'] = 'Controller/logout';
$route['menu'] = 'Controller/menu';

$route['topik'] = 'Controller/formTopik';
$route['tambah_topik'] = 'Controller/formTambahTopik';
$route['simpan_topik'] = 'Controller/tambahTopik';
$route['edit_topik/(:num)'] = 'Controller/formEditTopik/$1'; // Route untuk form edit topik
$route['update_topik'] = 'Controller/updateTopik'; // Route untuk proses update top


// Routes untuk halaman penerbit
$route['penerbit'] = 'Controller/formPenerbit';                    // GET - Halaman utama penerbit
$route['Controller/formPenerbit'] = 'Controller/formPenerbit';     // GET - Halaman utama penerbit (explicit)

// Routes untuk tambah penerbit
$route['tambah_penerbit'] = 'Controller/formTambahPenerbit';       // GET - Form tambah penerbit
$route['Controller/formTambahPenerbit'] = 'Controller/formTambahPenerbit'; // GET - Form tambah penerbit (explicit)
$route['Controller/tambahPenerbit'] = 'Controller/tambahPenerbit'; // POST - Proses tambah penerbit

// Routes untuk edit penerbit
$route['edit_penerbit/(:num)'] = 'Controller/formEditPenerbit/$1'; // GET - Form edit penerbit
$route['Controller/formEditPenerbit/(:num)'] = 'Controller/formEditPenerbit/$1'; // GET - Form edit penerbit (explicit)
$route['Controller/updatePenerbit'] = 'Controller/updatePenerbit'; // POST - Proses update penerbit

// Routes untuk AJAX endpoints penerbit
$route['Controller/penerbit'] = 'Controller/penerbit';             // GET - AJAX data penerbit untuk tabel
$route['Controller/getDetailPenerbit'] = 'Controller/getDetailPenerbit'; // GET - AJAX detail penerbit untuk modal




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
$route['cetak_barcode'] = 'Controller/formCetakBarcode';  // Route untuk form cetak barcode

// Routes untuk AJAX calls
$route['Controller/contoh1'] = 'Controller/contoh1';
$route['Controller/contoh2'] = 'Controller/contoh2';
$route['Controller/getDetailBuku'] = 'Controller/getDetailBuku';
$route['Controller/hapusBuku'] = 'Controller/hapusBuku';
