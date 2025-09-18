<?php
defined('BASEPATH') or exit('No direct script access allowed');

// Cek session login
if (!isset($_SESSION["id_perpus"])) {
    $this->session->set_flashdata('type', 'alert-danger');
    $this->session->set_flashdata('pesan', '<strong>Error!</strong> Anda harus login terlebih dahulu');
    redirect();
    exit;
}

// Cek role, hanya admin yang boleh mengakses halaman ini
if ($this->session->userdata('role') != 'admin') {
    $this->session->set_flashdata('type', 'alert-danger');
    $this->session->set_flashdata('pesan', 'Anda tidak memiliki akses menambah buku');
    redirect('menu'); // Redirect ke menu jika bukan admin
}

?>

<!-- Content continues from header.php -->
<div id="content-wrapper" class="d-flex flex-column">

    <div id="content">

        <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
            <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                <i class="fa fa-bars"></i>
            </button>

            <ul class="navbar-nav ml-auto">
                <img src="img/kanisius.png">
            </ul>
        </nav>

        <div class="container-fluid">
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-gray-800">
                    <i class="fas fa-plus-circle text-primary"></i> Tambah Buku Baru
                </h1>
            </div>

            <?php if ($this->session->flashdata('pesan')) { ?>
                <div class="alert <?= $this->session->flashdata('type') ?> alert-dismissible fade show" role="alert">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <?= $this->session->flashdata('pesan') ?>
                </div>
            <?php } ?>

            <div class="row">
                <div class="col-lg-8">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                            <h6 class="m-0 font-weight-bold text-primary">
                                <i class="fas fa-edit"></i> Form Tambah Buku
                            </h6>
                        </div>
                        <div class="card-body">
                            <form id="formTambahBuku" method="POST" action="<?= base_url('Controller/tambahBuku') ?>" enctype="multipart/form-data">
                                <div class="form-group">
                                    <label for="judulBuku" class="col-form-label font-weight-bold">
                                        <i class="fas fa-book text-primary"></i> Judul Buku <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control <?= form_error('judulBuku') ? 'is-invalid' : '' ?>"
                                        id="judulBuku" name="judulBuku"
                                        placeholder="Masukkan judul buku" required maxlength="255"
                                        value="<?= set_value('judulBuku') ?>">
                                    <small class="form-text text-muted">Maksimal 255 karakter</small>
                                    <?php if (form_error('judulBuku')): ?>
                                        <div class="invalid-feedback"><?= form_error('judulBuku') ?></div>
                                    <?php endif; ?>
                                </div>

                                <div class="form-group">
                                    <label for="pengarang" class="col-form-label font-weight-bold">
                                        <i class="fas fa-user-edit text-info"></i> Pengarang <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control <?= form_error('pengarang') ? 'is-invalid' : '' ?>"
                                        id="pengarang" name="pengarang"
                                        placeholder="Masukkan nama pengarang" required maxlength="255"
                                        value="<?= set_value('pengarang') ?>">
                                    <small class="form-text text-muted">Maksimal 255 karakter</small>
                                    <?php if (form_error('pengarang')): ?>
                                        <div class="invalid-feedback"><?= form_error('pengarang') ?></div>
                                    <?php endif; ?>
                                </div>

                                <div class="form-group">
                                    <label for="penerbit" class="col-form-label font-weight-bold">
                                        <i class="fas fa-building text-warning"></i> Penerbit <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control <?= form_error('penerbit') ? 'is-invalid' : '' ?>"
                                        id="penerbit" name="penerbit"
                                        placeholder="Masukkan nama penerbit" required maxlength="255"
                                        value="<?= set_value('penerbit') ?>">
                                    <small class="form-text text-muted">Maksimal 255 karakter</small>
                                    <?php if (form_error('penerbit')): ?>
                                        <div class="invalid-feedback"><?= form_error('penerbit') ?></div>
                                    <?php endif; ?>
                                </div>

                                <div class="form-group">
                                    <label for="thnTerbit" class="col-form-label font-weight-bold">
                                        <i class="fas fa-calendar-alt text-secondary"></i> Tahun Terbit <span class="text-danger">*</span>
                                    </label>
                                    <input type="number" class="form-control <?= form_error('thnTerbit') ? 'is-invalid' : '' ?>"
                                        id="thnTerbit" name="thnTerbit"
                                        placeholder="Contoh: <?= date('Y') ?>" required min="1900" max="<?= date('Y') ?>"
                                        value="<?= set_value('thnTerbit', date('Y')) ?>">
                                    <?php if (form_error('thnTerbit')): ?>
                                        <div class="invalid-feedback"><?= form_error('thnTerbit') ?></div>
                                    <?php endif; ?>
                                </div>

                                <div class="form-group">
                                    <label for="cover_buku" class="col-form-label font-weight-bold">
                                        <i class="fas fa-image text-success"></i> Cover Buku <span class="text-danger">*</span>
                                    </label>
                                    <input type="file" class="form-control-file" id="cover_buku" name="cover_buku" accept="image/*" required>
                                    <small class="form-text text-muted">Hanya JPG, JPEG, PNG. Maks 2MB.</small>
                                    <br>
                                    <img id="preview_img" src="#" alt="Preview Cover" style="max-width:200px; display:none; margin-top:10px;" />
                                </div>

                                <div class="form-group">
                                    <label for="pdf_buku" class="col-form-label font-weight-bold">
                                        <i class="fas fa-file-pdf text-danger"></i> PDF Buku (Opsional)
                                    </label>
                                    <input type="file" class="form-control-file" id="pdf_buku" name="pdf_buku" accept="application/pdf">
                                    <small class="form-text text-muted">Hanya file PDF yang diperbolehkan.</small>
                                    <br>
                                    <!-- Preview PDF -->
                                    <div id="preview_pdf" style="display:none;">
                                        <embed id="preview_pdf_embed" src="" width="100%" height="400px" type="application/pdf">
                                    </div>
                                </div>


                                <hr class="my-4">
                                <div class="d-flex justify-content-between flex-wrap">
                                    <a href="<?= base_url('menu') ?>" class="btn btn-secondary btn-lg mb-2">
                                        <i class="fas fa-arrow-left"></i> Kembali
                                    </a>
                                    <div class="btn-group">
                                        <button type="reset" class="btn btn-warning btn-lg mb-2 mr-2">
                                            <i class="fas fa-undo"></i> Reset
                                        </button>
                                        <button type="submit" class="btn btn-primary btn-lg mb-2" id="btnSubmit">
                                            <i class="fas fa-save"></i> Simpan Buku
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="sticky-footer bg-white">
        <div class="container my-auto">
            <div class="copyright text-center my-auto">
                <span>© <?php echo date("Y"); ?> PT Kanisius. All Rights Reserved.</span>
            </div>
        </div>
    </footer>

</div>

</div>

<a class="scroll-to-top rounded" href="#page-top">
    <i class="fas fa-angle-up"></i>
</a>

<script src="vendor/jquery/jquery.min.js"></script>
<script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="vendor/jquery-easing/jquery.easing.min.js"></script>
<script src="js/sb-admin-2.min.js"></script>

<script>
    $(document).ready(function() {
        // Trigger menu buku untuk highlight navigation
        $('#menuBuku').trigger('click');
    });
</script>

<script>
    document.getElementById("cover_buku").onchange = function() {
        if (this.files[0].size > 2097152) { // >2MB
            alert("Ukuran gambar terlalu besar! Maks 2MB.");
            this.value = "";
        } else {
            readURL(this);
        }
    };

    function readURL(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('preview_img').style.display = 'block';
                document.getElementById('preview_img').src = e.target.result;
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    // Menampilkan preview PDF
    $('#pdf_buku').on('change', function(event) {
        var file = event.target.files[0];

        // Jika ada file yang dipilih
        if (file) {
            var reader = new FileReader();

            // Setelah file dibaca, tampilkan preview
            reader.onload = function(e) {
                $('#preview_pdf_embed').attr('src', e.target.result);
                $('#preview_pdf').show(); // Menampilkan preview PDF
            };

            // Baca file PDF sebagai URL
            reader.readAsDataURL(file);
        } else {
            // Jika tidak ada file yang dipilih, sembunyikan preview
            $('#preview_pdf').hide();
        }
    });
</script>

</body>

</html>