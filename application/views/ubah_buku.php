<?php
defined('BASEPATH') or exit('No direct script access allowed');
?>
<!-- untuk daftar menu dst, cek header.php-->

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
                <h1 class="h3 mb-0 text-gray-800">Daftar Menu atau Tabel</h1>
            </div>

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
            <!-- Sudah Login -->
            <?php if (isset($_SESSION["id_perpus"])) { ?>
                <div class="row">
                    <div class="col">
                        <table id="tabel" class="display nowrap" style="width:100%">
                            <thead style="color: black;">
                                <tr>
                                    <th style="width:10px">No</th>
                                    <th style="width:80px">Cover</th>
                                    <th>Nama Buku</th>
                                    <th>Pengarang</th>
                                    <th>Penerbit</th>
                                    <th>Tahun Terbit</th>
                                    <th>Aksi</th>

                                </tr>
                            </thead>
                            <tbody id="tbody" name="tbody" style="color: black;">
                            </tbody>
                        </table>
                    </div>
                </div>
                <br>
                <!-- Belum Login -->
            <?php } else { ?>
                <div class="row">
                    <div class="col">
                        <h3>Anda harus login terlebih dahulu</h3>
                    </div>
                </div>
                <br>
            <?php } ?>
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

</div>

<a class="scroll-to-top rounded" href="#page-top">
    <i class="fas fa-angle-up"></i>
</a>

<!-- Modal Detail Buku -->
<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="exampleModalLabel">
                    <i class="fas fa-book"></i> Detail Buku
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <!-- Loading Spinner -->
                <div id="loadingSpinner" style="text-align: center; display: none;">
                    <div class="spinner-border text-primary" role="status">
                        <span class="sr-only">Loading...</span>
                    </div>
                    <p class="mt-2">Mengambil data...</p>
                </div>

                <!-- Error Message -->
                <div id="errorMessage" class="alert alert-danger" style="display: none;">
                    <i class="fas fa-exclamation-triangle"></i>
                    <span id="errorText">Terjadi kesalahan saat memuat data.</span>
                </div>

                <!-- Book Detail Content -->
                <div id="bookDetail" style="display: none;">
                    <table class="table table-bordered">
                        <tr>
                            <th style="width: 200px;">ID Buku</th>
                            <td id="detailIdBuku"></td>
                        </tr>
                        <tr>
                            <th>Judul Buku</th>
                            <td id="detailJudulBuku"></td>
                        </tr>
                        <tr>
                            <th>Pengarang</th>
                            <td id="detailPengarang"></td>
                        </tr>
                        <tr>
                            <th>Penerbit</th>
                            <td id="detailPenerbit"></td>
                        </tr>
                        <tr>
                            <th>Tahun Terbit</th>
                            <td id="detailThnTerbit"></td>
                        </tr>
                        <tr>
                            <th>Cover Buku</th>
                            <td>
                                <img id="detailCover" src="" alt="Cover Buku" class="img-thumbnail" style="max-height:200px; display:none;">
                                <div id="noCover" style="display:none;">
                                    <i class="fas fa-image"></i> Tidak ada cover
                                </div>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    <i class="fas fa-times"></i> Tutup
                </button>
            </div>

        </div>
    </div>
</div>

<!-- Modal Edit Buku - PERBAIKAN ACTION FORM -->
<div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">

            <div class="modal-header bg-warning text-white">
                <h5 class="modal-title" id="editModalLabel">
                    <i class="fas fa-edit"></i> Edit Buku
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <!-- ⚡️ PERBAIKAN: Action form menuju updateBuku method yang sudah diperbaiki -->
            <form id="formEditBuku" method="post" action="<?= site_url('Controller/updateBuku'); ?>" enctype="multipart/form-data">
                <div class="modal-body">
                    <input type="hidden" name="idBuku" id="editIdBuku">

                    <div class="form-group">
                        <label for="editJudulBuku">Judul Buku <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="judulBuku" id="editJudulBuku" required maxlength="255">
                    </div>

                    <div class="form-group">
                        <label for="editPengarang">Pengarang <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="pengarang" id="editPengarang" required maxlength="255">
                    </div>

                    <div class="form-group">
                        <label for="editPenerbit">Penerbit <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="penerbit" id="editPenerbit" required maxlength="255">
                    </div>

                    <div class="form-group">
                        <label for="editThnTerbit">Tahun Terbit <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" name="thnTerbit" id="editThnTerbit" required min="1900" max="<?= date('Y'); ?>">
                    </div>

                    <!-- Cover Buku dengan Validasi -->
                    <div class="form-group">
                        <label for="editCover">Cover Buku</label><br>
                        <img id="previewCover" src="" alt="Cover lama" class="img-thumbnail mb-2" style="max-height:150px; display:none;">
                        <input type="file" class="form-control-file" name="cover_buku" id="editCover" accept="image/jpeg,image/jpg,image/png,image/gif">
                        <small class="text-muted">Format: JPEG, PNG, GIF. Maksimal 5MB. Kosongkan jika tidak ingin mengganti.</small>
                    </div>

                    <!-- PDF Buku dengan Validasi -->
                    <div class="form-group">
                        <label for="editPDFBuku">PDF Buku</label><br>
                        <div id="currentPDFInfo" style="display: none;" class="alert alert-info">
                            <i class="fas fa-file-pdf"></i> PDF saat ini tersedia
                        </div>
                        <input type="file" class="form-control-file" name="pdf_buku" id="editPDFBuku" accept="application/pdf">
                        <small class="text-muted">Format: PDF. Maksimal 10MB. Kosongkan jika tidak ingin mengganti.</small>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fas fa-times"></i> Batal
                    </button>
                    <button type="submit" class="btn btn-warning text-white" id="submitEditBtn">
                        <i class="fas fa-save"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- JavaScript Libraries -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="vendor/jquery/jquery.min.js"></script>
<script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="vendor/jquery-easing/jquery.easing.min.js"></script>
<script src="js/sb-admin-2.js"></script>

<!-- DataTables -->
<link rel="stylesheet" type="text/css" href="vendor/datatables/jquery.dataTables.min.css">
<script type="text/javascript" charset="utf8" src="vendor/datatables/jquery.dataTables.min.js"></script>
<script type="text/javascript" charset="utf8" src="vendor/datatables/dataTables.select.min.js"></script>

<!-- CKEditor -->
<script src="vendor/ckeditor/ckeditor.js"></script>
<script src="vendor/ckeditor/translations/id.js"></script>

<!-- xlsx -->
<script type="text/javascript" src="vendor/xlsx/xlsx.fix.js"></script>

<script>
    $(document).ready(function() {
        $('#menuMenu').trigger('click');
        getContoh1();

        $('#tabel').DataTable({
            "scrollX": true,
            "select": true,
            "bSort": false,
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json"
            }
        });
    });

    // Event handler untuk tombol detail modal
    $(document).on('click', '[data-target="#myModal"]', function(e) {
        e.preventDefault();

        var idBuku = $(this).data('id');
        console.log('ID Buku:', idBuku);

        if (!idBuku) {
            alert('ID Buku tidak ditemukan!');
            return;
        }

        // Reset modal content dan tampilkan loading
        $('#loadingSpinner').show();
        $('#bookDetail').hide();
        $('#errorMessage').hide();

        // Reset semua field detail
        $('#detailIdBuku, #detailJudulBuku, #detailPengarang, #detailPenerbit, #detailThnTerbit').text('');
        $('#detailCover').hide();
        $('#noCover').hide();

        // AJAX call untuk mengambil detail buku
        $.ajax({
            url: "<?php echo base_url('Controller/getDetailBuku'); ?>",
            method: "GET",
            data: {
                idBuku: idBuku
            },
            dataType: "JSON",
            timeout: 10000,
            success: function(response) {
                console.log('Response:', response);
                $('#loadingSpinner').hide();

                if (response && response.status === 'success' && response.data) {
                    var data = response.data;

                    $('#detailIdBuku').text(data.idBuku || idBuku);
                    $('#detailJudulBuku').text(data.judulBuku || '-');
                    $('#detailPengarang').text(data.pengarang || '-');
                    $('#detailPenerbit').text(data.penerbit || '-');
                    $('#detailThnTerbit').text(data.thnTerbit || '-');

                    // Menampilkan Cover Buku jika ada (BASE64)
                    if (data.cover_buku && data.cover_buku.trim() !== '') {
                        // Jika base64
                        if (data.cover_buku.indexOf('data:') === -1) {
                            $('#detailCover').attr('src', 'data:image/jpeg;base64,' + data.cover_buku).show();
                        } else {
                            $('#detailCover').attr('src', data.cover_buku).show();
                        }
                        $('#noCover').hide();
                    } else {
                        $('#detailCover').hide();
                        $('#noCover').show();
                    }

                    $('#bookDetail').fadeIn();
                } else {
                    var errorMsg = 'Data buku tidak ditemukan atau format response tidak valid.';
                    if (response && response.message) {
                        errorMsg = response.message;
                    }
                    $('#errorText').text(errorMsg);
                    $('#errorMessage').show();
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', status, error, xhr);
                $('#loadingSpinner').hide();

                var errorMessage = 'Terjadi kesalahan koneksi.';
                if (status === 'timeout') {
                    errorMessage = 'Koneksi timeout. Silakan coba lagi.';
                } else if (xhr.status === 404) {
                    errorMessage = 'Data tidak ditemukan atau URL tidak valid.';
                } else if (xhr.status === 500) {
                    errorMessage = 'Terjadi kesalahan server internal.';
                }

                $('#errorText').text(errorMessage);
                $('#errorMessage').show();
            }
        });

        $('#myModal').modal('show');
    });

    // Event handler untuk tombol Edit - PERBAIKAN
    $(document).on('click', '[data-target="#editModal"]', function(e) {
        e.preventDefault();

        var idBuku = $(this).data('id');

        if (!idBuku) {
            alert('ID Buku tidak ditemukan!');
            return;
        }

        // Reset form dan preview
        $('#formEditBuku')[0].reset();
        $('#previewCover').hide();
        $('#currentPDFInfo').hide();

        // Ambil data buku via AJAX
        $.ajax({
            url: "<?= base_url('Controller/getDetailBuku'); ?>",
            method: "GET",
            data: {
                idBuku: idBuku
            },
            dataType: "JSON",
            success: function(response) {
                if (response && response.status === 'success' && response.data) {
                    var data = response.data;

                    // Populate form fields
                    $('#editIdBuku').val(data.idBuku || idBuku);
                    $('#editJudulBuku').val(data.judulBuku || '');
                    $('#editPengarang').val(data.pengarang || '');
                    $('#editPenerbit').val(data.penerbit || '');
                    $('#editThnTerbit').val(data.thnTerbit || '');

                    // Preview cover lama (BASE64)
                    if (data.cover_buku && data.cover_buku.trim() !== '') {
                        if (data.cover_buku.indexOf('data:') === -1) {
                            $('#previewCover').attr('src', 'data:image/jpeg;base64,' + data.cover_buku).show();
                        } else {
                            $('#previewCover').attr('src', data.cover_buku).show();
                        }
                    }

                    // Info PDF yang ada
                    if (data.pdf_buku && data.pdf_buku.trim() !== '') {
                        $('#currentPDFInfo').show();
                    }

                    $('#editModal').modal('show');
                } else {
                    alert("Gagal mengambil data buku: " + (response.message || "Unknown error"));
                }
            },
            error: function(xhr, status, error) {
                console.error('Edit AJAX Error:', status, error);
                alert("Terjadi kesalahan koneksi saat mengambil data untuk edit.");
            }
        });
    });

    // AJAX untuk mengisi tabel
    function getContoh1() {
        var html = '';
        var no = 1;

        $.ajax({
            url: "<?php echo base_url('Controller/contoh1'); ?>",
            method: "GET",
            dataType: "JSON",
            async: false,
            success: function(data) {
                console.log('Data loaded:', data);

                if (data && data.length > 0) {
                    for (var i = 0; i < data.length; i++) {
                        html += '<tr>';
                        html += '<td>' + no + '</td>';

                        // Kolom Cover Buku
                        html += '<td>';
                        if (data[i].cover_buku && data[i].cover_buku.trim() !== '') {
                            // Jika base64
                            var coverSrc = '';
                            if (data[i].cover_buku.indexOf('data:') === -1) {
                                coverSrc = 'data:image/jpeg;base64,' + data[i].cover_buku;
                            } else {
                                coverSrc = data[i].cover_buku;
                            }
                            html += '<img src="' + coverSrc + '" class="img-thumbnail" style="max-height:50px; max-width:40px; object-fit:cover;" alt="Cover">';
                        } else {
                            html += '<div class="text-center text-muted" style="font-size:12px;"><i class="fas fa-image"></i><br>No Cover</div>';
                        }
                        html += '</td>';

                        html += '<td>' + (data[i].judulBuku || '-') + '</td>';
                        html += '<td>' + (data[i].pengarang || '-') + '</td>';
                        html += '<td>' + (data[i].penerbit || '-') + '</td>';
                        html += '<td>' + (data[i].thnTerbit || '-') + '</td>';

                        // Kolom tombol
                        html += '<td>';

                        if (data[i].idBuku) {
                            html += '<button type="button" class="btn btn-primary btn-sm shadow-sm mr-1" ';
                            html += 'data-toggle="modal" data-target="#myModal" data-id="' + data[i].idBuku + '" ';
                            html += 'title="Lihat Detail Buku">';
                            html += '<i class="fas fa-eye"></i> Detail';
                            html += '</button>';

                            // Tombol Edit
                            <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
                                html += ' <button type="button" class="btn btn-warning btn-sm shadow-sm text-white mr-1" ';
                                html += 'data-toggle="modal" data-target="#editModal" data-id="' + data[i].idBuku + '" ';
                                html += 'title="Edit Buku">';
                                html += '<i class="fas fa-edit"></i> Edit</button>';
                            <?php endif; ?>
                        } else {
                            html += '<span class="text-muted">Aksi tidak tersedia</span>';
                        }

                        html += '</td>';
                        html += '</tr>';
                        no++;
                    }
                } else {
                    html = '<tr><td colspan="7" class="text-center text-muted">Tidak ada data buku</td></tr>';
                }

                $("#tbody").html(html);

                if ($.fn.DataTable.isDataTable('#tabel')) {
                    $('#tabel').DataTable().columns.adjust().draw();
                }
            },
            error: function(xhr, status, error) {
                console.error('Error loading data:', status, error, xhr);
                $("#tbody").html('<tr><td colspan="6" class="text-center text-danger">Gagal memuat data. Silakan refresh halaman.</td></tr>');
            }
        });
    }

    // Preview file yang dipilih untuk cover
    $('#editCover').on('change', function(event) {
        var file = event.target.files[0];

        if (file) {
            // Validasi tipe file
            var allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
            if (!allowedTypes.includes(file.type)) {
                alert('Format file harus JPEG, PNG, atau GIF!');
                $(this).val('');
                $('#previewCover').hide();
                return;
            }

            // Validasi ukuran (5MB)
            if (file.size > 5 * 1024 * 1024) {
                alert('Ukuran file maksimal 5MB!');
                $(this).val('');
                $('#previewCover').hide();
                return;
            }

            var reader = new FileReader();
            reader.onload = function(e) {
                $('#previewCover').attr('src', e.target.result).show();
            };
            reader.readAsDataURL(file);
        } else {
            $('#previewCover').hide();
        }
    });

    // Validasi file PDF
    $('#editPDFBuku').on('change', function(event) {
        var file = event.target.files[0];

        if (file) {
            // Validasi tipe file
            if (file.type !== 'application/pdf') {
                alert('File harus berformat PDF!');
                $(this).val('');
                return;
            }

            // Validasi ukuran (10MB)
            if (file.size > 10 * 1024 * 1024) {
                alert('Ukuran file PDF maksimal 10MB!');
                $(this).val('');
                return;
            }
        }
    });

    // Validasi form sebelum submit
    $('#formEditBuku').on('submit', function(e) {
        var judulBuku = $('#editJudulBuku').val().trim();
        var pengarang = $('#editPengarang').val().trim();
        var penerbit = $('#editPenerbit').val().trim();
        var thnTerbit = $('#editThnTerbit').val();

        if (!judulBuku || !pengarang || !penerbit || !thnTerbit) {
            e.preventDefault();
            alert('Semua field wajib harus diisi!');
            return false;
        }

        if (thnTerbit < 1900 || thnTerbit > <?= date('Y'); ?>) {
            e.preventDefault();
            alert('Tahun terbit harus antara 1900 dan <?= date('Y'); ?>!');
            return false;
        }

        // Disable submit button to prevent double submission
        $('#submitEditBtn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Menyimpan...');
    });

    // Error handler untuk gambar
    $(document).on('error', '#detailCover, #previewCover', function() {
        $(this).hide();
        if ($(this).attr('id') === 'detailCover') {
            $('#noCover').show();
        }
    });

    // Function untuk refresh data tabel
    function refreshTable() {
        if ($.fn.DataTable.isDataTable('#tabel')) {
            $('#tabel').DataTable().destroy();
        }
        getContoh1();
        $('#tabel').DataTable({
            "scrollX": true,
            "select": true,
            "bSort": false,
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json"
            }
        });
    }
</script>

</body>

</html>