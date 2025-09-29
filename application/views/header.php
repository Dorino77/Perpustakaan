<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Perpustakaan PT Kanisius</title>
    <link rel="icon" href="<?= base_url('img/icon.png') ?>">

    <link href="<?= base_url('vendor/fontawesome-free/css/all.min.css') ?>" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <link href="<?= base_url('css/sb-admin-2.css') ?>" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('css/modal-login.css') ?>">

    <!-- CSS jika diperlukan -->
    <style>
        textarea {
            resize: none;
        }

        .form-control {
            color: black !important;
            border-color: gray !important;
        }

        .form-group {
            color: black !important;
        }

        .col-form-label {
            color: black !important;
        }

        thead,
        tbody {
            color: black;
        }
    </style>
</head>

<body id="page-top">

    <div id="wrapper">

        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <a class="sidebar-brand d-flex align-items-center justify-content-center">
                <div class="sidebar-brand-icon rotate-n-15">
                    <i class="fas fa-book"></i> <!-- cari ikon di: https://fontawesome.com/v5/search?q=laptop-medical&o=r -->
                </div>
                <div class="sidebar-brand-text mx-3">PERPUSTAKAAN</div>
            </a>

            <hr class="sidebar-divider my-0">

            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseUser"
                    aria-expanded="true" aria-controls="collapseUser" id="menuUser">
                    <i class="fas fa-fw fa-user"></i>
                    <span>Login sebagai <?=
                                        $this->session->userdata('id_perpus') ?
                                            $this->session->userdata('id_perpus') : 'Guest'; ?>
                    </span>
                </a>
                <div id="collapseUser" class="collapse" aria-labelledby="headingOne" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Menu:</h6>
                        <a class="collapse-item" href="<?= base_url('logout') ?>">Logout</a>
                    </div>
                </div>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Menu Buku -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseBuku"
                    aria-expanded="true" aria-controls="collapseBuku" id="menuBuku">
                    <i class="fas fa-list-alt"></i>
                    <span>Menu Buku</span>
                </a>
                <div id="collapseBuku" class="collapse" aria-labelledby="headingBuku" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Buku:</h6>
                        <a class="collapse-item" href="<?= base_url('menu') ?>">Daftar Buku</a>
                        <a class="collapse-item" href="<?= base_url('topik') ?>">Topik Buku</a>
                        <a class="collapse-item" href="<?= base_url('penerbit') ?>">Penerbit</a>
                    </div>
                </div>
            </li>


            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Edit Buku (Hanya Admin) -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseKelolaBuku"
                    aria-expanded="true" aria-controls="collapseKelolaBuku" id="editBuku">
                    <i class="fas fa-edit"></i>
                    <span>Kelola Buku</span>
                </a>
                <div id="collapseKelolaBuku" class="collapse" aria-labelledby="headingEditBuku" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Edit Buku:</h6>
                        <a class="collapse-item" href="<?= base_url('ubah_buku') ?>">Ubah Buku</a>
                        <?php if ($this->session->userdata('role') == 'admin' || 'staff'): ?>
                            <a class="collapse-item" href="<?= base_url('tambah_buku') ?>">Tambah Buku</a>
                        <?php endif; ?>
                        <?php if ($this->session->userdata('role') == 'admin'): ?>
                            <a class="collapse-item" href="<?= base_url('hapus_buku') ?>">Hapus Buku</a>
                        <?php endif; ?>
                    </div>
                </div>
            </li>



            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Menu Labeling  -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseLabel"
                    aria-expanded="true" aria-controls="collapseLabel" id="menuLabel">
                    <i class="fas fa-cogs"></i>
                    <span>Tools</span>
                </a>
                <div id="collapseLabel" class="collapse" aria-labelledby="headingLabel" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Labeling Buku:</h6>
                        <a class="collapse-item" href="<?= base_url('cetak_label') ?>">Cetak label</a>
                        <a class="collapse-item" href="<?= base_url('...') ?>">Cetak QR</a>
                        <a class="collapse-item" href="<?= base_url('cetak_barcode') ?>">Cetak Barcode</a>
                    </div>
                </div>
            </li>


            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Menu Peminjaman -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePinjam"
                    aria-expanded="true" aria-controls="collapsePinjam" id="menuPinjam">
                    <i class="fas fa-fw fa-handshake"></i>
                    <span>Transaksi</span>
                </a>
                <div id="collapsePinjam" class="collapse" aria-labelledby="headingPinjam" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Peminjaman Buku:</h6>
                        <a class="collapse-item" href="<?= base_url('peminjaman') ?>">Daftar Peminjaman</a>
                        <a class="collapse-item" href="<?= base_url('peminjaman/tambah') ?>">Pinjam Buku</a>
                    </div>
                </div>
            </li>

        </ul>

        <script src="<?= base_url('vendor/jquery/jquery.min.js') ?>"></script>
        <script src="<?= base_url('vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
        <script src="<?= base_url('vendor/jquery-easing/jquery.easing.min.js') ?>"></script>
        <script src="<?= base_url('js/sb-admin-2.min.js') ?>"></script>