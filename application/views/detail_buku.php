<?php
defined('BASEPATH') or exit('No direct script access allowed');
?>

<div id="content-wrapper" class="d-flex flex-column">
    <div id="content">
        <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
            <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                <i class="fa fa-bars"></i>
            </button>
            <ul class="navbar-nav ml-auto">
                <img src="<?= base_url('img/kanisius.png') ?>">
            </ul>
        </nav>

        <div class="container-fluid">
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-gray-800">
                    <i class="fas fa-book"></i> Detail Buku
                </h1>
                <button type="button" class="btn btn-secondary" onclick="window.location.href='<?= base_url('buku') ?>'">
                    <i class="fas fa-arrow-left"></i> Kembali
                </button>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3 bg-primary">
                            <h6 class="m-0 font-weight-bold text-white">Informasi Buku</h6>
                        </div>
                        <div class="card-body" style="padding: 2rem;">
                            <div class="form-group row mb-3">
                                <label class="col-sm-3 col-form-label font-weight-bold">Kode Buku</label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control" value="<?= htmlspecialchars($buku['bkKode'] ?? '-', ENT_QUOTES, 'UTF-8') ?>" readonly style="background-color: #f8f9fc; border: 1px solid #d1d3e2;">
                                </div>
                            </div>

                            <div class="form-group row mb-3">
                                <label class="col-sm-3 col-form-label font-weight-bold">Jenis</label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control" value="<?= htmlspecialchars($buku['bkJenis'] ?? '-', ENT_QUOTES, 'UTF-8') ?>" readonly style="background-color: #f8f9fc; border: 1px solid #d1d3e2;">
                                </div>
                            </div>

                            <div class="form-group row mb-3">
                                <label class="col-sm-3 col-form-label font-weight-bold">Judul Buku</label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control" value="<?= htmlspecialchars($buku['bkJudul'] ?? '-', ENT_QUOTES, 'UTF-8') ?>" readonly style="background-color: #f8f9fc; border: 1px solid #d1d3e2;">
                                </div>
                            </div>

                            <div class="form-group row mb-3">
                                <label class="col-sm-3 col-form-label font-weight-bold">Sub Judul</label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control" value="<?= htmlspecialchars($buku['bkSubJudul'] ?? '-', ENT_QUOTES, 'UTF-8') ?>" readonly style="background-color: #f8f9fc; border: 1px solid #d1d3e2;">
                                </div>
                            </div>

                            <div class="form-group row mb-3">
                                <label class="col-sm-3 col-form-label font-weight-bold">Bahasa</label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control" value="<?= htmlspecialchars($buku['bkBahasa'] ?? '-', ENT_QUOTES, 'UTF-8') ?>" readonly style="background-color: #f8f9fc; border: 1px solid #d1d3e2;">
                                </div>
                            </div>

                            <div class="form-group row mb-3">
                                <label class="col-sm-3 col-form-label font-weight-bold">Kode Klasifikasi</label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control" value="<?= htmlspecialchars($buku['bkKodeKlasifiasi'] ?? '-', ENT_QUOTES, 'UTF-8') ?>" readonly style="background-color: #f8f9fc; border: 1px solid #d1d3e2;">
                                </div>
                            </div>

                            <div class="form-group row mb-3">
                                <label class="col-sm-3 col-form-label font-weight-bold">Kode Panggil</label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control" value="<?= htmlspecialchars($buku['bkKodePanggil'] ?? '-', ENT_QUOTES, 'UTF-8') ?>" readonly style="background-color: #f8f9fc; border: 1px solid #d1d3e2;">
                                </div>
                            </div>

                            <div class="form-group row mb-3">
                                <label class="col-sm-3 col-form-label font-weight-bold">ISBN 1</label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control" value="<?= htmlspecialchars($buku['bkISBN1'] ?? '-', ENT_QUOTES, 'UTF-8') ?>" readonly style="background-color: #f8f9fc; border: 1px solid #d1d3e2;">
                                </div>
                            </div>

                            <div class="form-group row mb-3">
                                <label class="col-sm-3 col-form-label font-weight-bold">ISBN 2</label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control" value="<?= htmlspecialchars($buku['bkISBN2'] ?? '-', ENT_QUOTES, 'UTF-8') ?>" readonly style="background-color: #f8f9fc; border: 1px solid #d1d3e2;">
                                </div>
                            </div>

                            <div class="form-group row mb-3">
                                <label class="col-sm-3 col-form-label font-weight-bold">Tahun Terbit</label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control" value="<?= htmlspecialchars($buku['bkTerbit'] ?? '-', ENT_QUOTES, 'UTF-8') ?>" readonly style="background-color: #f8f9fc; border: 1px solid #d1d3e2;">
                                </div>
                            </div>

                            <div class="form-group row mb-3">
                                <label class="col-sm-3 col-form-label font-weight-bold">Edisi</label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control" value="<?= htmlspecialchars($buku['bkEdisi'] ?? '-', ENT_QUOTES, 'UTF-8') ?>" readonly style="background-color: #f8f9fc; border: 1px solid #d1d3e2;">
                                </div>
                            </div>

                            <div class="form-group row mb-3">
                                <label class="col-sm-3 col-form-label font-weight-bold">Halaman</label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control" value="<?= htmlspecialchars($buku['bkHalaman'] ?? '-', ENT_QUOTES, 'UTF-8') ?>" readonly style="background-color: #f8f9fc; border: 1px solid #d1d3e2;">
                                </div>
                            </div>

                            <div class="form-group row mb-3">
                                <label class="col-sm-3 col-form-label font-weight-bold">Format</label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control" value="<?= htmlspecialchars($buku['bkFormat'] ?? '-', ENT_QUOTES, 'UTF-8') ?>" readonly style="background-color: #f8f9fc; border: 1px solid #d1d3e2;">
                                </div>
                            </div>

                            <div class="form-group row mb-3">
                                <label class="col-sm-3 col-form-label font-weight-bold">Penerbit</label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control" value="<?= htmlspecialchars($buku['pnbNama'] ?? '-', ENT_QUOTES, 'UTF-8') ?>" readonly style="background-color: #f8f9fc; border: 1px solid #d1d3e2;">
                                </div>
                            </div>

                            <div class="form-group row mb-3">
                                <label class="col-sm-3 col-form-label font-weight-bold">Topik</label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control" value="<?= htmlspecialchars($buku['topikNama'] ?? '-', ENT_QUOTES, 'UTF-8') ?>" readonly style="background-color: #f8f9fc; border: 1px solid #d1d3e2;">
                                </div>
                            </div>

                            <div class="form-group row mb-3">
                                <label class="col-sm-3 col-form-label font-weight-bold">Sinopsis</label>
                                <div class="col-sm-9">
                                    <textarea class="form-control" rows="5" readonly style="background-color: #f8f9fc; border: 1px solid #d1d3e2;"><?= htmlspecialchars($buku['bkSinopsis'] ?? '-', ENT_QUOTES, 'UTF-8') ?></textarea>
                                </div>
                            </div>

                            <hr>

                            <div class="form-group row mt-4">
                                <div class="col-sm-12 text-center">
                                    <button type="button" class="btn btn-primary btn-lg" onclick="window.location.href='<?= base_url('edit/buku/' . $buku['bkID']) ?>'">
                                        <i class="fas fa-edit"></i> Edit Buku
                                    </button>
                                    <button type="button" class="btn btn-secondary btn-lg ml-2" onclick="window.location.href='<?= base_url('buku') ?>'">
                                        <i class="fas fa-arrow-left"></i> Kembali ke Daftar
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <br>
        </div>
    </div>

    <footer class="sticky-footer bg-white">
        <div class="container my-auto">
            <div class="copyright text-center my-auto">
                <span>© <?php echo date("Y"); ?> PT Kanisius.</span>
            </div>
        </div>
    </footer>
</div>

<a class="scroll-to-top rounded" href="#page-top">
    <i class="fas fa-angle-up"></i>
</a>

<script src="<?= base_url('vendor/jquery/jquery.min.js') ?>"></script>
<script src="<?= base_url('vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= base_url('vendor/jquery-easing/jquery.easing.min.js') ?>"></script>
<script src="<?= base_url('js/sb-admin-2.js') ?>"></script>

<style>
    .card {
        border-radius: 10px;
        box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
    }

    .card-header {
        border-radius: 10px 10px 0 0 !important;
    }

    .form-control[readonly] {
        cursor: default;
    }

    label.font-weight-bold {
        color: #2c3e50;
    }

    @media screen and (max-width: 768px) {

        .col-sm-3,
        .col-sm-9 {
            padding-left: 15px;
            padding-right: 15px;
        }

        label.col-form-label {
            margin-bottom: 0.5rem;
        }
    }
</style>