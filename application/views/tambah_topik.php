<?php
defined('BASEPATH') or exit('No direct script access allowed');
?>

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
                <h1 class="h3 mb-0 text-gray-800">Tambah Topik Baru</h1>
                <a href="<?php echo base_url('topik'); ?>" class="btn btn-danger btn-sm shadow-sm">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                            <h6 class="m-0 font-weight-bold text-primary">
                                <i class="fas fa-edit"></i> Form Tambah Buku
                            </h6>
                        </div>
                        <div class="card-body">
                            <?php if (isset($_SESSION["pesan"])) { ?>
                                <div class="alert <?= $_SESSION['type'] ?> alert-dismissible">
                                    <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                                    <?= $_SESSION['pesan'] ?>
                                </div>
                            <?php unset($_SESSION['pesan']);
                            } ?>
                            <form id="formTambahBuku" method="POST" action="<?= base_url('Controller/tambahTopik') ?>" enctype="multipart/form-data" novalidate>


                                <div class="form-group row">
                                    <label for="topikNama" class="col-sm-3 col-form-label font-weight-bold">Nama Topik <span class="text-danger">*</span></label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" id="topikNama" name="topikNama" placeholder="Masukkan nama topik" required maxlength="255">
                                        <small class="form-text text-muted">Maksimal 255 karakter</small>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="topikDiskripsi" class="col-sm-3 col-form-label font-weight-bold">Deskripsi Topik <span class="text-danger">*</span></label>
                                    <div class="col-sm-9">
                                        <textarea class="form-control" id="topikDiskripsi" name="topikDiskripsi" rows="5" placeholder="Masukkan deskripsi topik" required maxlength="1000"></textarea>
                                        <small class="form-text text-muted">Maksimal 1000 karakter</small>
                                    </div>
                                </div>


                                <hr>

                                <div class="form-group text-right">
                                    <button type="reset" class="btn btn-secondary mr-2">
                                        <i class="fas fa-undo"></i> Reset
                                    </button>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save"></i> Simpan Topik
                                    </button>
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
                <span>© <?php echo date("Y"); ?> PT Kanisius.</span>
            </div>
        </div>
    </footer>
</div>

<a class="scroll-to-top rounded" href="#page-top">
    <i class="fas fa-angle-up"></i>
</a>

<!-- JavaScript Libraries -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="vendor/jquery/jquery.min.js"></script>
<script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="vendor/jquery-easing/jquery.easing.min.js"></script>
<script src="js/sb-admin-2.js"></script>

<script>
    $(document).ready(function() {
        // Form validation
        $('#formTambahTopik').on('submit', function(e) {
            var topikNama = $('#topikNama').val().trim();
            var topikDiskripsi = $('#topikDiskripsi').val().trim();

            // Basic validation
            if (topikNama === '') {
                e.preventDefault();
                alert('Nama topik wajib diisi!');
                $('#topikNama').focus();
                return false;
            }

            if (topikDiskripsi === '') {
                e.preventDefault();
                alert('Deskripsi topik wajib diisi!');
                $('#topikDiskripsi').focus();
                return false;
            }

            if (topikNama.length > 255) {
                e.preventDefault();
                alert('Nama topik maksimal 255 karakter!');
                $('#topikNama').focus();
                return false;
            }

            if (topikDiskripsi.length > 1000) {
                e.preventDefault();
                alert('Deskripsi topik maksimal 1000 karakter!');
                $('#topikDiskripsi').focus();
                return false;
            }

            // Show loading state
            $('button[type="submit"]').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Menyimpan...');

            return true;
        });

        // Character count for textarea
        $('#topikDiskripsi').on('input', function() {
            var current = $(this).val().length;
            var max = 1000;
            var remaining = max - current;

            var countText = current + '/' + max + ' karakter';
            if (remaining < 0) {
                countText = '<span class="text-danger">' + countText + '</span>';
            } else if (remaining < 50) {
                countText = '<span class="text-warning">' + countText + '</span>';
            }

            // Update or create counter
            var counter = $(this).parent().find('.char-counter');
            if (counter.length === 0) {
                $(this).parent().append('<small class="char-counter form-text text-muted float-right">' + countText + '</small>');
            } else {
                counter.html(countText);
            }
        });

        // Character count for input
        $('#topikNama').on('input', function() {
            var current = $(this).val().length;
            var max = 255;
            var remaining = max - current;

            var countText = current + '/' + max + ' karakter';
            if (remaining < 0) {
                countText = '<span class="text-danger">' + countText + '</span>';
            } else if (remaining < 25) {
                countText = '<span class="text-warning">' + countText + '</span>';
            }

            // Update or create counter
            var counter = $(this).parent().find('.char-counter');
            if (counter.length === 0) {
                $(this).parent().append('<small class="char-counter form-text text-muted float-right">' + countText + '</small>');
            } else {
                counter.html(countText);
            }
        });

        // Auto-focus on first input
        $('#topikNama').focus();
    });
</script>

</body>

</html>