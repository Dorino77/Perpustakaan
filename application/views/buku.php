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
                <h1 class="h3 mb-0 text-gray-800">Daftar Buku</h1>
            </div>
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <div class="d-flex align-items-center">
                    <button type="button" class="btn btn-primary btn-lm mr-3" onclick="window.location.href='<?= base_url('tambah/buku') ?>'">
                        <i class="fas fa-plus"></i> Tambah Buku
                    </button>
                </div>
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

            <div class="row">
                <div class="col">
                    <table id="tabel" class="display nowrap" style="width:100%">
                        <thead style="color: black;">
                            <tr>
                                <th>ID Buku</th>
                                <th>Kode</th>
                                <th>Jenis</th>
                                <th>Judul</th>
                                <th>Bahasa</th>
                                <th>Terbit</th>
                                <th>Edisi</th>
                                <th>ISBN</th>
                                <th>Topik</th>
                                <th>Detail</th>
                                <th>Edit</th>
                            </tr>
                        </thead>
                        <tbody id="tbody" name="tbody" style="color: black;">
                        </tbody>
                    </table>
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

                <!-- Buku Detail Content -->
                <div id="bukuDetail" style="display: none;">
                    <table class="table table-bordered">
                        <tr>
                            <th style="width: 200px;">Kode Buku</th>
                            <td id="detailbkKode"></td>
                        </tr>
                        <tr>
                            <th>Jenis</th>
                            <td id="detailbkJenis"></td>
                        </tr>
                        <tr>
                            <th>Judul</th>
                            <td id="detailbkJudul"></td>
                        </tr>
                        <tr>
                            <th>Sub Judul</th>
                            <td id="detailbkSubJudul"></td>
                        </tr>
                        <tr>
                            <th>Bahasa</th>
                            <td id="detailbkBahasa"></td>
                        </tr>
                        <tr>
                            <th>Kode Klasifikasi</th>
                            <td id="detailbkKodeKlasifiasi"></td>
                        </tr>
                        <tr>
                            <th>Kode Panggil</th>
                            <td id="detailbkKodePanggil"></td>
                        </tr>
                        <tr>
                            <th>ISBN 1</th>
                            <td id="detailbkISBN1"></td>
                        </tr>
                        <tr>
                            <th>ISBN 2</th>
                            <td id="detailbkISBN2"></td>
                        </tr>
                        <tr>
                            <th>Tahun Terbit</th>
                            <td id="detailbkTerbit"></td>
                        </tr>
                        <tr>
                            <th>Edisi</th>
                            <td id="detailbkEdisi"></td>
                        </tr>
                        <tr>
                            <th>Halaman</th>
                            <td id="detailbkHalaman"></td>
                        </tr>
                        <tr>
                            <th>Format</th>
                            <td id="detailbkFormat"></td>
                        </tr>
                        <tr>
                            <th>Penerbit</th>
                            <td id="detailbkPenerbit"></td>
                        </tr>
                        <tr>
                            <th>Sinopsis</th>
                            <td id="detailbkSinopsis"></td>
                        </tr>
                        <tr>
                            <th>Topik</th>
                            <td id="detailbkTopik"></td>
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

<!-- JavaScript Libraries -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= base_url('vendor/jquery/jquery.min.js') ?>"></script>
<script src="<?= base_url('vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= base_url('vendor/jquery-easing/jquery.easing.min.js') ?>"></script>
<script src="<?= base_url('js/sb-admin-2.js') ?>"></script>

<!-- DataTables -->
<link rel="stylesheet" type="text/css" href="<?= base_url('vendor/datatables/jquery.dataTables.min.css') ?>">
<script type="text/javascript" charset="utf8" src="<?= base_url('vendor/datatables/jquery.dataTables.min.js') ?>"></script>
<script type="text/javascript" charset="utf8" src="<?= base_url('vendor/datatables/dataTables.select.min.js') ?>"></script>

<!-- Custom CSS for Truncate -->
<style>
    .truncate {
        max-width: 200px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        cursor: pointer;
    }

    .truncate:hover {
        overflow: visible;
        white-space: normal;
        background-color: #f8f9fa;
        position: relative;
        z-index: 10;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }
</style>

<!-- Custom Script -->
<script>
    $(document).ready(function() {
        // Fungsi helper untuk truncate text
        function truncateText(text, maxLength) {
            if (!text || text === '-') return text;
            if (text.length <= maxLength) return text;
            return '<span class="truncate" title="' + text + '">' +
                text.substring(0, maxLength) + '...</span>';
        }

        // Inisialisasi DataTable
        var table = $('#tabel').DataTable({
            "processing": true,
            "serverSide": false,
            "ajax": {
                "url": "<?= base_url('ajax/buku_ref') ?>",
                "type": "GET",
                "dataSrc": "",
                "error": function(xhr, error, code) {
                    console.log('AJAX Error:', error);
                    console.log('Status:', xhr.status);
                    console.log('Response:', xhr.responseText);
                    alert('Error loading data. Check console for details.');
                }
            },
            "columns": [{
                    "data": "bkID",
                    "width": "5%"
                },
                {
                    "data": "bkKode",
                    "width": "8%"
                },
                {
                    "data": "bkJenis",
                    "width": "8%",
                    "render": function(data, type, row) {
                        if (type === 'display') {
                            return truncateText(data, 15);
                        }
                        return data;
                    }
                },
                {
                    "data": "bkJudul",
                    "width": "25%",
                    "render": function(data, type, row) {
                        if (type === 'display') {
                            return truncateText(data, 50);
                        }
                        return data;
                    }
                },
                {
                    "data": "bkBahasa",
                    "width": "8%"
                },
                {
                    "data": "bkTerbit",
                    "width": "6%"
                },
                {
                    "data": "bkEdisi",
                    "width": "6%"
                },
                {
                    "data": "bkISBN1",
                    "width": "10%"
                },
                {
                    "data": "topikNama",
                    "width": "10%",
                    "render": function(data, type, row) {
                        if (type === 'display') {
                            return truncateText(data, 20);
                        }
                        return data;
                    }
                },
                {
                    "data": null,
                    "width": "7%",
                    "orderable": false,
                    "render": function(data, type, row) {
                        return '<button class="btn btn-info btn-sm btn-detail" data-id="' + row.bkID + '">' +
                            '<i class="fas fa-eye"></i> Detail</button>';
                    }
                },
                {
                    "data": null,
                    "width": "7%",
                    "orderable": false,
                    "render": function(data, type, row) {
                        return '<button class="btn btn-warning btn-sm btn-edit" data-id="' + row.bkID + '">' +
                            '<i class="fas fa-edit"></i> Edit</button>';
                    }
                }
            ],
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json"
            },
            "order": [
                [0, "desc"]
            ],
            "scrollX": true,
            "autoWidth": false
        });

        // Event handler untuk tombol Detail
        $('#tabel tbody').on('click', '.btn-detail', function() {
            var bkID = $(this).data('id');
            showDetail(bkID);
        });

        // Event handler untuk tombol Edit
        $('#tabel tbody').on('click', '.btn-edit', function() {
            var bkID = $(this).data('id');
            window.location.href = "<?= base_url('edit/buku/') ?>" + bkID;
        });

        // Function untuk menampilkan detail
        function showDetail(bkID) {
            $('#myModal').modal('show');
            $('#loadingSpinner').show();
            $('#errorMessage').hide();
            $('#bukuDetail').hide();

            $.ajax({
                url: "<?= base_url('ajax/detail_buku_ref') ?>",
                type: "GET",
                data: {
                    bkID: bkID
                },
                dataType: "json",
                success: function(response) {
                    $('#loadingSpinner').hide();

                    if (response.status === 'success') {
                        var data = response.data;

                        // Populate detail
                        $('#detailbkKode').text(data.bkKode || '-');
                        $('#detailbkJenis').text(data.bkJenis || '-');
                        $('#detailbkJudul').text(data.bkJudul || '-');
                        $('#detailbkSubJudul').text(data.bkSubJudul || '-');
                        $('#detailbkBahasa').text(data.bkBahasa || '-');
                        $('#detailbkKodeKlasifiasi').text(data.bkKodeKlasifiasi || '-');
                        $('#detailbkKodePanggil').text(data.bkKodePanggil || '-');
                        $('#detailbkISBN1').text(data.bkISBN1 || '-');
                        $('#detailbkISBN2').text(data.bkISBN2 || '-');
                        $('#detailbkTerbit').text(data.bkTerbit || '-');
                        $('#detailbkEdisi').text(data.bkEdisi || '-');
                        $('#detailbkHalaman').text(data.bkHalaman || '-');
                        $('#detailbkFormat').text(data.bkFormat || '-');
                        $('#detailbkPenerbit').text(data.pnbNama || '-');
                        $('#detailbkSinopsis').text(data.bkSinopsis || '-');
                        $('#detailbkTopik').text(data.topikNama || '-');

                        $('#bukuDetail').show();
                    } else {
                        $('#errorText').text(response.message);
                        $('#errorMessage').show();
                    }
                },
                error: function(xhr, status, error) {
                    $('#loadingSpinner').hide();
                    $('#errorText').text('Terjadi kesalahan saat mengambil data: ' + error);
                    $('#errorMessage').show();
                }
            });
        }
    });
</script>

</body>

</html>