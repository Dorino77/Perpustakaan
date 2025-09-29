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
                <h1 class="h3 mb-0 text-gray-800">Tambah Penerbit</h1>
                <div class="d-flex">
                    <a href="<?php echo base_url('penerbit'); ?>" class="btn btn-danger mr-2">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>

            <!-- Flash Messages -->
            <div class="form-group row">
                <div class="col-sm-12">
                    <?php if (isset($_SESSION["pesan"])) { ?>
                        <div class="alert <?= $_SESSION['type'] ?> alert-dismissible">
                            <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                            <?= $_SESSION['pesan'] ?>
                        </div>
                    <?php unset($_SESSION['pesan']);
                    } ?>
                </div>
            </div>

            <!-- Form Tambah Penerbit -->
            <div class="row">
                <div class="col-lg-12">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                            <!-- <h6 class="m-0 font-weight-bold text-primary">
                                <i class="fas fa-edit"></i> Form Tambah Buku
                            </h6> -->
                        </div>
                        <div class="card-body">
                            <form action="<?php echo base_url('Controller/tambahPenerbit'); ?>" method="post" id="formTambahPenerbit">

                                <!-- Nama Penerbit -->
                                <div class="form-group row">
                                    <label for="pnbNama" class="col-sm-2 col-form-label">
                                        <strong>Nama Penerbit <span class="text-danger">*</span></strong>
                                    </label>
                                    <div class="col-sm-10">
                                        <input type="text"
                                            class="form-control"
                                            id="pnbNama"
                                            name="pnbNama"
                                            placeholder="Masukkan nama penerbit"
                                            value="<?php echo set_value('pnbNama'); ?>"
                                            required>
                                        <small class="form-text text-muted">
                                            <i class="fas fa-info-circle"></i> Nama lengkap penerbit (maksimal 255 karakter)
                                        </small>
                                    </div>
                                </div>

                                <!-- Alamat Penerbit -->
                                <div class="form-group row">
                                    <label for="pnbAlamat" class="col-sm-2 col-form-label">
                                        <strong>Alamat <span class="text-danger">*</span></strong>
                                    </label>
                                    <div class="col-sm-10">
                                        <textarea class="form-control"
                                            id="pnbAlamat"
                                            name="pnbAlamat"
                                            rows="3"
                                            placeholder="Masukkan alamat lengkap penerbit"
                                            required><?php echo set_value('pnbAlamat'); ?></textarea>
                                        <small class="form-text text-muted">
                                            <i class="fas fa-info-circle"></i> Alamat lengkap penerbit (maksimal 500 karakter)
                                        </small>
                                    </div>
                                </div>

                                <!-- Kota -->
                                <div class="form-group row">
                                    <label for="pnbKota" class="col-sm-2 col-form-label">
                                        <strong>Kota <span class="text-danger">*</span></strong>
                                    </label>
                                    <div class="col-sm-10">
                                        <select class="form-control"
                                            id="pnbKota"
                                            name="pnbKota"
                                            required>
                                            <option value="">-- Pilih Kota --</option>
                                            <?php if (isset($kota_list) && !empty($kota_list)): ?>
                                                <?php foreach ($kota_list as $kota): ?>
                                                    <option value="<?= htmlspecialchars($kota['kotaKode']) ?>"
                                                        <?= set_select('pnbKota', $kota['kotaKode']); ?>>
                                                        <?= htmlspecialchars($kota['kotaNama'] . ' - ' . $kota['propNama']) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <option value="" disabled>Tidak ada data kota tersedia</option>
                                            <?php endif; ?>
                                        </select>
                                        <small class="form-text text-muted">
                                            <i class="fas fa-info-circle"></i> Pilih kota tempat penerbit berada
                                        </small>
                                    </div>
                                </div>

                                <hr>

                                <!-- Buttons -->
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
        $('#formTambahPenerbit').on('submit', function(e) {
            var isValid = true;
            var errorMessage = '';

            // Reset previous error states
            $('.form-control').removeClass('is-invalid');

            // Validate Nama Penerbit
            var pnbNama = $('#pnbNama').val().trim();
            if (pnbNama === '') {
                $('#pnbNama').addClass('is-invalid');
                errorMessage += 'Nama penerbit harus diisi.\n';
                isValid = false;
            } else if (pnbNama.length > 255) {
                $('#pnbNama').addClass('is-invalid');
                errorMessage += 'Nama penerbit maksimal 255 karakter.\n';
                isValid = false;
            }

            // Validate Alamat
            var pnbAlamat = $('#pnbAlamat').val().trim();
            if (pnbAlamat === '') {
                $('#pnbAlamat').addClass('is-invalid');
                errorMessage += 'Alamat harus diisi.\n';
                isValid = false;
            } else if (pnbAlamat.length > 500) {
                $('#pnbAlamat').addClass('is-invalid');
                errorMessage += 'Alamat maksimal 500 karakter.\n';
                isValid = false;
            }

            // Validate Kota
            var pnbKota = $('#pnbKota').val();
            if (pnbKota === '' || pnbKota === null) {
                $('#pnbKota').addClass('is-invalid');
                errorMessage += 'Kota harus dipilih.\n';
                isValid = false;
            }

            if (!isValid) {
                e.preventDefault();
                alert('Terjadi kesalahan:\n\n' + errorMessage);
                return false;
            }

            // Show loading on submit
            $('#btnSubmit').html('<i class="fas fa-spinner fa-spin"></i> Menyimpan...').prop('disabled', true);
        });

        // Reset button functionality
        $('#btnReset').on('click', function() {
            if (confirm('Apakah Anda yakin ingin mengosongkan semua field?')) {
                $('#formTambahPenerbit')[0].reset();
                $('.form-control').removeClass('is-invalid is-valid');
            }
        });

        // Real-time validation feedback
        $('#pnbNama').on('blur', function() {
            var value = $(this).val().trim();
            if (value !== '' && value.length <= 255) {
                $(this).removeClass('is-invalid').addClass('is-valid');
            } else {
                $(this).removeClass('is-valid').addClass('is-invalid');
            }
        });

        $('#pnbAlamat').on('blur', function() {
            var value = $(this).val().trim();
            if (value !== '' && value.length <= 500) {
                $(this).removeClass('is-invalid').addClass('is-valid');
            } else {
                $(this).removeClass('is-valid').addClass('is-invalid');
            }
        });

        $('#pnbKota').on('change', function() {
            var value = $(this).val();
            if (value !== '' && value !== null) {
                $(this).removeClass('is-invalid').addClass('is-valid');
            } else {
                $(this).removeClass('is-valid').addClass('is-invalid');
            }
        });

        // Character counter
        $('#pnbNama').on('input', function() {
            var current = $(this).val().length;
            var max = 255;
            var remaining = max - current;

            if (remaining < 0) {
                $(this).addClass('is-invalid');
            } else {
                $(this).removeClass('is-invalid');
            }
        });

        $('#pnbAlamat').on('input', function() {
            var current = $(this).val().length;
            var max = 500;
            var remaining = max - current;

            if (remaining < 0) {
                $(this).addClass('is-invalid');
            } else {
                $(this).removeClass('is-invalid');
            }
        });
    });
</script>

</body>

</html>