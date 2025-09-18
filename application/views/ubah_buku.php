<?php
defined('BASEPATH') or exit('No direct script access allowed');

//if (!isset($_SESSION["id_perpus"])) { //jika tidak ada id
//    $this->session->set_flashdata('type', 'alert-danger');
//    $this->session->set_flashdata('pesan', '<strong>Error!</strong> Anda harus login terlebih dahulu');
//    redirect();
//    exit;
//}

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

<!-- Modal Detail Buku - PERBAIKAN ID DAN STRUKTUR -->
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

                    <!-- Additional Fields (Optional) -->
                    <div id="additionalFields" style="display: none;">
                        <table class="table table-bordered">
                            <tr id="detailISBN" style="display: none;">
                                <th style="width: 200px;">ISBN</th>
                                <td id="detailISBNValue"></td>
                            </tr>
                        </table>
                    </div>

                    <!-- Description Field -->
                    <div id="detailDeskripsi" style="display: none;">
                        <h6><strong>Deskripsi:</strong></h6>
                        <p id="detailDeskripsiText"></p>
                    </div>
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



<!-- Modal Edit Buku -->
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

            <!-- ⚡️ enctype wajib supaya bisa upload file -->
            <form id="formEditBuku" method="post" action="<?= site_url('buku/update'); ?>" enctype="multipart/form-data">
                <div class="modal-body">
                    <input type="hidden" name="idBuku" id="editIdBuku">

                    <div class="form-group">
                        <label for="editJudulBuku">Judul Buku</label>
                        <input type="text" class="form-control" name="judulBuku" id="editJudulBuku" required maxlength="255">
                    </div>

                    <div class="form-group">
                        <label for="editPengarang">Pengarang</label>
                        <input type="text" class="form-control" name="pengarang" id="editPengarang" required maxlength="255">
                    </div>

                    <div class="form-group">
                        <label for="editPenerbit">Penerbit</label>
                        <input type="text" class="form-control" name="penerbit" id="editPenerbit" required maxlength="255">
                    </div>

                    <div class="form-group">
                        <label for="editThnTerbit">Tahun Terbit</label>
                        <input type="number" class="form-control" name="thnTerbit" id="editThnTerbit" required min="1900" max="<?= date('Y'); ?>">
                    </div>

                    <!-- Tambahan untuk Cover Buku -->
                    <div class="form-group">
                        <label for="editCover">Cover Buku</label><br>
                        <img id="previewCover" src="" alt="Cover lama" class="img-thumbnail mb-2" style="max-height:150px; display:none;">
                        <input type="file" class="form-control-file" name="cover_buku" id="editCover" accept="image/*">
                        <small class="text-muted">Kosongkan jika tidak ingin mengganti cover</small>
                    </div>
                    <div class="form-group">
                        <label for="editPDFBuku">PDF Buku (Opsional)</label><br>
                        <input type="file" class="form-control-file" name="pdf_buku" id="editPDFBuku" accept="application/pdf">
                        <small class="text-muted">Hanya file PDF yang diperbolehkan.</small>
                        <!-- Display the current PDF if exists -->
                        <div id="previewPDF" style="margin-top: 10px; display: none;">
                            <embed id="previewPDFEmbed" src="" width="100%" height="400px" type="application/pdf">
                        </div>
                    </div>


                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">
                            <i class="fas fa-times"></i> Batal
                        </button>
                        <button type="submit" class="btn btn-warning text-white">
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
    // gunakan Javascript dan jQuery

    $(document).ready(function() { // jika halaman web selesai diload, maka jalankan script ini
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

    // PERBAIKAN Event handler untuk tombol detail modal
    $(document).on('click', '[data-target="#myModal"]', function(e) {
        e.preventDefault(); // Mencegah default behavior

        var idBuku = $(this).data('id');
        console.log('ID Buku:', idBuku); // Debug log

        // Pastikan ID buku ada
        if (!idBuku) {
            alert('ID Buku tidak ditemukan!');
            return;
        }

        // Reset modal content dan tampilkan loading
        $('#loadingSpinner').show();
        $('#bookDetail').hide();
        $('#errorMessage').hide();
        $('#additionalFields').hide();
        $('#detailDeskripsi').hide();

        // Reset semua field detail
        $('#detailIdBuku').text('');
        $('#detailJudulBuku').text('');
        $('#detailPengarang').text('');
        $('#detailPenerbit').text('');
        $('#detailThnTerbit').text('');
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
            timeout: 10000, // timeout 10 detik
            success: function(response) {
                console.log('Response:', response); // Debug log
                $('#loadingSpinner').hide();

                if (response && response.status === 'success' && response.data) {
                    var data = response.data;

                    // Populate modal dengan data wajib
                    $('#detailIdBuku').text(data.idBuku || idBuku);
                    $('#detailJudulBuku').text(data.judulBuku || '-');
                    $('#detailPengarang').text(data.pengarang || '-');
                    $('#detailPenerbit').text(data.penerbit || '-');
                    $('#detailThnTerbit').text(data.thnTerbit || '-');

                    // Menampilkan Cover Buku jika ada
                    if (data.cover_buku && data.cover_buku.trim() !== '') {
                        var coverUrl = "<?= base_url(); ?>" + data.cover_buku;
                        $('#detailCover').attr('src', coverUrl).show();
                        $('#noCover').hide();
                    } else {
                        $('#detailCover').hide();
                        $('#noCover').show();
                    }

                    // Tampilkan field opsional jika ada datanya
                    var hasAdditionalFields = false;
                    if (data.isbn && data.isbn.trim() !== '') {
                        $('#detailISBNValue').text(data.isbn);
                        $('#detailISBN').show();
                        hasAdditionalFields = true;
                    } else {
                        $('#detailISBN').hide();
                    }

                    // Tampilkan deskripsi jika ada
                    if (data.deskripsi && data.deskripsi.trim() !== '') {
                        $('#detailDeskripsiText').text(data.deskripsi);
                        $('#detailDeskripsi').show();
                    }

                    // Tampilkan tabel field tambahan jika ada data
                    if (hasAdditionalFields) {
                        $('#additionalFields').show();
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
                console.error('AJAX Error:', status, error, xhr); // Debug log
                $('#loadingSpinner').hide();

                var errorMessage = 'Terjadi kesalahan koneksi.';
                if (status === 'timeout') {
                    errorMessage = 'Koneksi timeout. Silakan coba lagi.';
                } else if (xhr.status === 404) {
                    errorMessage = 'Data tidak ditemukan atau URL tidak valid.';
                } else if (xhr.status === 500) {
                    errorMessage = 'Terjadi kesalahan server internal.';
                } else if (xhr.status === 0) {
                    errorMessage = 'Tidak dapat terhubung ke server. Periksa koneksi internet.';
                }

                $('#errorText').text(errorMessage);
                $('#errorMessage').show();
            }
        });

        // Tampilkan modal
        $('#myModal').modal('show');
    });

    // Event handler untuk tombol Edit
    $(document).on('click', '[data-target="#editModal"]', function(e) {
        e.preventDefault();

        var idBuku = $(this).data('id');

        if (!idBuku) {
            alert('ID Buku tidak ditemukan!');
            return;
        }

        // Reset form dulu
        $('#formEditBuku')[0].reset();
        $('#previewCover').hide();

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
                    $('#editIdBuku').val(data.idBuku || idBuku);
                    $('#editJudulBuku').val(data.judulBuku || '');
                    $('#editPengarang').val(data.pengarang || '');
                    $('#editPenerbit').val(data.penerbit || '');
                    $('#editThnTerbit').val(data.thnTerbit || '');

                    // preview cover lama
                    // Setelah data buku diambil melalui AJAX
                    if (data.cover_buku && data.cover_buku.trim() !== '') {
                        $('#previewCover').attr('src', "<?= base_url(); ?>" + data.cover_buku).show();
                    } else {
                        $('#previewCover').hide();
                    }


                    // Tampilkan modal edit
                    $('#editModal').modal('show');
                } else {
                    var errorMsg = "Gagal mengambil data buku";
                    if (response && response.message) {
                        errorMsg += ": " + response.message;
                    }
                    alert(errorMsg);
                }
            },
            error: function(xhr, status, error) {
                console.error('Edit AJAX Error:', status, error);
                alert("Terjadi kesalahan koneksi saat mengambil data untuk edit.");
            }
        });
    });


    // PERBAIKAN menggunakan AJAX untuk membuat tabel dari data tabel
    // AJAX (View) -> Controller -> Model -> dapat hasil
    function getContoh1() {
        var html = '';
        var no = 1;

        $.ajax({
            url: "<?php echo base_url('Controller/contoh1'); ?>", // Sesuaikan dengan controller Anda
            method: "GET",
            dataType: "JSON",
            async: false,
            success: function(data) {
                console.log('Data loaded:', data); // Debug log

                if (data && data.length > 0) {
                    for (var i = 0; i < data.length; i++) {

                        html += '<tr>';
                        html += '<td>' + no + '</td>'; // nomor urut
                        html += '<td>' + (data[i].judulBuku || '-') + '</td>'; // kolom judul
                        html += '<td>' + (data[i].pengarang || '-') + '</td>'; // kolom pengarang
                        html += '<td>' + (data[i].penerbit || '-') + '</td>'; // kolom penerbit
                        html += '<td>' + (data[i].thnTerbit || '-') + '</td>'; // kolom tahun

                        // Kolom tombol modal dengan idBuku dan styling yang lebih baik
                        html += '<td>';

                        // Pastikan idBuku ada sebelum membuat tombol
                        if (data[i].idBuku) {
                            html += '<button type="button" class="btn btn-primary btn-sm shadow-sm mr-1" ';
                            html += 'data-toggle="modal" data-target="#myModal" data-id="' + data[i].idBuku + '" ';
                            html += 'title="Lihat Detail Buku">';
                            html += '<i class="fas fa-eye"></i> Detail';
                            html += '</button>';

                            // Tombol Edit (hanya untuk admin)
                            <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
                                html += ' <button type="button" class="btn btn-warning btn-sm shadow-sm text-white" ';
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
                    html = '<tr><td colspan="6" class="text-center text-muted">Tidak ada data buku</td></tr>';
                }

                $("#tbody").html(html);

                // Refresh DataTables setelah data dimuat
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


    // kalau butuh input dari user
    function getContoh2() {
        var test = 'test';
        // var test = $('#nama_input_id').val();

        var url = "<?php echo base_url('Controller/contoh2?'); ?>"; // Perbaiki URL controller
        var urlBaru = url + "inputAjax=" + test;

        var html = '';
        var no = 1;

        $.ajax({
            url: urlBaru,
            method: "POST",
            dataType: "JSON",
            async: false,
            success: function(data) {
                for (var i = 0; i < data.length; i++) {

                    html += '<tr>';
                    html += '<td>' + no + '</td>';
                    html += '<td></td>';
                    html += '<td></td>';
                    html += '<td></td>';
                    html += '</tr>';

                    no++;
                }
                $("#tbody").html(html);
                $.fn.dataTable.tables({
                    api: true
                }).columns.adjust();
            },
            error: function(xhr, status, error) {
                console.error('Error in getContoh2:', error);
            }
        });
    }

    // Helper function untuk format angka
    function number_format(number) {
        return new Intl.NumberFormat('id-ID').format(number);
    }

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

    // Event handler untuk error gambar cover
    $(document).on('error', '#detailCover, #previewCover', function() {
        $(this).hide();
        if ($(this).attr('id') === 'detailCover') {
            $('#noCover').show();
        }
    });

    // Event handler untuk memilih file cover buku dan menampilkan preview
    $(document).ready(function() {
        // Menambahkan event listener untuk input file
        $('#editCover').on('change', function(event) {
            // Ambil file yang dipilih
            var file = event.target.files[0];

            // Jika ada file yang dipilih
            if (file) {
                var reader = new FileReader();

                // Setelah file dibaca, tampilkan preview
                reader.onload = function(e) {
                    $('#previewCover').attr('src', e.target.result).show(); // Set src dan tampilkan gambar
                };

                // Baca file gambar sebagai URL
                reader.readAsDataURL(file);
            } else {
                // Jika tidak ada file yang dipilih, sembunyikan preview
                $('#previewCover').hide();
            }
        });
    });

    // Event handler untuk memilih file PDF dan menampilkan preview
    $('#editPDFBuku').on('change', function(event) {
        var file = event.target.files[0];

        // Jika ada file yang dipilih
        if (file) {
            var reader = new FileReader();

            // Setelah file dibaca, tampilkan preview
            reader.onload = function(e) {
                $('#previewPDFEmbed').attr('src', e.target.result);
                $('#previewPDF').show(); // Menampilkan preview PDF
            };

            // Baca file PDF sebagai URL
            reader.readAsDataURL(file);
        } else {
            // Jika tidak ada file yang dipilih, sembunyikan preview
            $('#previewPDF').hide();
        }
    });
</script>

</body>

</html>