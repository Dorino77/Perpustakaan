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
                <img src="<?php echo base_url('img/kanisius.png'); ?>">
            </ul>
        </nav>

        <div class="container-fluid">
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-gray-800">Edit Topik Buku</h1>
                <a href="<?php echo base_url('topik'); ?>" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Kembali ke Daftar Topik
                </a>
            </div>

            <div class="row">
                <div class="col-lg-8 col-md-10">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">
                                <i class="fas fa-edit"></i> Form Edit Topik
                            </h6>
                        </div>
                        <div class="card-body">
                            <!-- Flash Messages -->
                            <div class="form-group">
                                <?php if (isset($_SESSION["pesan"])) { ?>
                                    <div class="alert <?= $_SESSION['type'] ?> alert-dismissible">
                                        <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                                        <?= $_SESSION['pesan'] ?>
                                    </div>
                                <?php unset($_SESSION['pesan']);
                                } ?>
                            </div>

                            <!-- Form Edit Topik -->
                            <form action="<?php echo base_url('Controller/updateTopik'); ?>" method="post" id="formEditTopik">
                                <input type="hidden" name="topikID" value="<?php echo isset($topik['topikID']) ? $topik['topikID'] : ''; ?>">

                                <div class="form-group">
                                    <label for="topikNama" class="form-label">
                                        <strong>Nama Topik <span class="text-danger">*</span></strong>
                                    </label>
                                    <input type="text"
                                        class="form-control"
                                        id="topikNama"
                                        name="topikNama"
                                        placeholder="Masukkan nama topik..."
                                        value="<?php echo isset($topik['topikNama']) ? htmlspecialchars($topik['topikNama']) : ''; ?>"
                                        maxlength="255"
                                        required>
                                    <small class="form-text text-muted">Maksimal 255 karakter</small>
                                </div>

                                <div class="form-group">
                                    <label for="topikDiskripsi" class="form-label">
                                        <strong>Deskripsi Topik <span class="text-danger">*</span></strong>
                                    </label>
                                    <textarea class="form-control"
                                        id="topikDiskripsi"
                                        name="topikDiskripsi"
                                        rows="5"
                                        placeholder="Masukkan deskripsi topik..."
                                        maxlength="1000"
                                        required><?php echo isset($topik['topikDiskripsi']) ? htmlspecialchars($topik['topikDiskripsi']) : ''; ?></textarea>
                                    <small class="form-text text-muted">
                                        Maksimal 1000 karakter.
                                        <span id="charCount">0</span>/1000
                                    </small>
                                </div>

                                <div class="form-group">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <button type="submit" class="btn btn-success btn-block" id="btnSimpan">
                                                <i class="fas fa-save"></i> Simpan Perubahan
                                            </button>
                                        </div>
                                        <div class="col-md-6">
                                            <a href="<?php echo base_url('topik'); ?>" class="btn btn-secondary btn-block">
                                                <i class="fas fa-times"></i> Batal
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Info Card -->
                <div class="col-lg-4 col-md-12">
                    <div class="card border-left-info shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                        Informasi
                                    </div>
                                    <div class="h6 mb-0 text-gray-800">
                                        <i class="fas fa-info-circle"></i> Panduan Pengisian
                                    </div>
                                    <div class="mt-3">
                                        <ul class="list-unstyled">
                                            <li><i class="fas fa-check text-success"></i> Nama topik harus unik</li>
                                            <li><i class="fas fa-check text-success"></i> Deskripsi menjelaskan cakupan topik</li>
                                            <li><i class="fas fa-check text-success"></i> Semua field wajib diisi</li>
                                            <li><i class="fas fa-check text-success"></i> Data akan langsung tersimpan</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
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
        // Character counter for description
        $('#topikDiskripsi').on('input', function() {
            var length = $(this).val().length;
            $('#charCount').text(length);

            if (length >= 950) {
                $('#charCount').removeClass('text-muted').addClass('text-warning');
            } else if (length >= 1000) {
                $('#charCount').removeClass('text-warning').addClass('text-danger');
            } else {
                $('#charCount').removeClass('text-warning text-danger').addClass('text-muted');
            }
        });

        // Initialize character count
        $('#topikDiskripsi').trigger('input');

        // Form validation
        $('#formEditTopik').on('submit', function(e) {
            var topikNama = $('#topikNama').val().trim();
            var topikDiskripsi = $('#topikDiskripsi').val().trim();

            if (!topikNama || !topikDiskripsi) {
                e.preventDefault();
                alert('Semua field harus diisi!');
                return false;
            }

            if (topikNama.length > 255) {
                e.preventDefault();
                alert('Nama topik maksimal 255 karakter!');
                return false;
            }

            if (topikDiskripsi.length > 1000) {
                e.preventDefault();
                alert('Deskripsi topik maksimal 1000 karakter!');
                return false;
            }

            // Disable submit button to prevent double submission
            $('#btnSimpan').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Menyimpan...');
        });

        // Auto focus on first input
        $('#topikNama').focus();
    });
</script>

</body>

</html>