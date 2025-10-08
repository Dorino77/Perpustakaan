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
                    <button type="button" class="btn btn-primary btn-lm mr-3"
                        onclick="window.location.href='<?= base_url('tambah/buku') ?>'">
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
                <div class="col-12">
                    <div class="table-responsive">
                        <table id="tabel" class="display nowrap" style="width:100%">
                            <thead>
                                <tr>
                                    <th>ID Buku</th>
                                    <th>Kode</th>
                                    <th>Jenis</th>
                                    <th>Judul</th>
                                    <th>ISBN</th>
                                    <th>Bahasa</th>
                                    <th>Terbit</th>
                                    <th>Edisi</th>
                                    <th>Topik</th>
                                    <th>Detail</th>
                                    <th>Edit</th>
                                </tr>
                            </thead>
                            <tbody id="tbody" name="tbody">
                            </tbody>
                        </table>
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

<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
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
                <div id="loadingSpinner" style="text-align: center; display: none;">
                    <div class="spinner-border text-primary" role="status">
                        <span class="sr-only">Loading...</span>
                    </div>
                    <p class="mt-2">Mengambil data...</p>
                </div>

                <div id="errorMessage" class="alert alert-danger" style="display: none;">
                    <i class="fas fa-exclamation-triangle"></i>
                    <span id="errorText">Terjadi kesalahan saat memuat data.</span>
                </div>

                <div id="bukuDetail" style="display: none;">
                    <div class="card">
                        <div class="card-body" style="padding: 2rem;">
                            <div class="form-group row mb-3">
                                <label class="col-sm-2 col-form-label">Kode Buku</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" id="detailbkKode" readonly
                                        style="background-color: #f8f9fc; border: 1px solid #d1d3e2;">
                                </div>
                            </div>

                            <div class="form-group row mb-3">
                                <label class="col-sm-2 col-form-label">Jenis</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" id="detailbkJenis" readonly
                                        style="background-color: #f8f9fc; border: 1px solid #d1d3e2;">
                                </div>
                            </div>

                            <div class="form-group row mb-3">
                                <label class="col-sm-2 col-form-label">Judul Buku</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" id="detailbkJudul" readonly
                                        style="background-color: #f8f9fc; border: 1px solid #d1d3e2;">
                                </div>
                            </div>

                            <div class="form-group row mb-3">
                                <label class="col-sm-2 col-form-label">Sub Judul</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" id="detailbkSubJudul" readonly
                                        style="background-color: #f8f9fc; border: 1px solid #d1d3e2;">
                                </div>
                            </div>

                            <div class="form-group row mb-3">
                                <label class="col-sm-2 col-form-label">Bahasa</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" id="detailbkBahasa" readonly
                                        style="background-color: #f8f9fc; border: 1px solid #d1d3e2;">
                                </div>
                            </div>

                            <div class="form-group row mb-3">
                                <label class="col-sm-2 col-form-label">Kode Klasifikasi</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" id="detailbkKodeKlasifiasi" readonly
                                        style="background-color: #f8f9fc; border: 1px solid #d1d3e2;">
                                </div>
                            </div>

                            <div class="form-group row mb-3">
                                <label class="col-sm-2 col-form-label">Kode Panggil</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" id="detailbkKodePanggil" readonly
                                        style="background-color: #f8f9fc; border: 1px solid #d1d3e2;">
                                </div>
                            </div>

                            <div class="form-group row mb-3">
                                <label class="col-sm-2 col-form-label">ISBN 1</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" id="detailbkISBN1" readonly
                                        style="background-color: #f8f9fc; border: 1px solid #d1d3e2;">
                                </div>
                            </div>

                            <div class="form-group row mb-3">
                                <label class="col-sm-2 col-form-label">ISBN 2</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" id="detailbkISBN2" readonly
                                        style="background-color: #f8f9fc; border: 1px solid #d1d3e2;">
                                </div>
                            </div>

                            <div class="form-group row mb-3">
                                <label class="col-sm-2 col-form-label">Tahun Terbit</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" id="detailbkTerbit" readonly
                                        style="background-color: #f8f9fc; border: 1px solid #d1d3e2;">
                                </div>
                            </div>

                            <div class="form-group row mb-3">
                                <label class="col-sm-2 col-form-label">Edisi</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" id="detailbkEdisi" readonly
                                        style="background-color: #f8f9fc; border: 1px solid #d1d3e2;">
                                </div>
                            </div>

                            <div class="form-group row mb-3">
                                <label class="col-sm-2 col-form-label">Halaman</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" id="detailbkHalaman" readonly
                                        style="background-color: #f8f9fc; border: 1px solid #d1d3e2;">
                                </div>
                            </div>

                            <div class="form-group row mb-3">
                                <label class="col-sm-2 col-form-label">Format</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" id="detailbkFormat" readonly
                                        style="background-color: #f8f9fc; border: 1px solid #d1d3e2;">
                                </div>
                            </div>

                            <div class="form-group row mb-3">
                                <label class="col-sm-2 col-form-label">Penerbit</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" id="detailbkPenerbit" readonly
                                        style="background-color: #f8f9fc; border: 1px solid #d1d3e2;">
                                </div>
                            </div>

                            <div class="form-group row mb-3">
                                <label class="col-sm-2 col-form-label">Topik</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" id="detailbkTopik" readonly
                                        style="background-color: #f8f9fc; border: 1px solid #d1d3e2;">
                                </div>
                            </div>

                            <div class="form-group row mb-3">
                                <label class="col-sm-2 col-form-label">Sinopsis</label>
                                <div class="col-sm-10">
                                    <textarea class="form-control" id="detailbkSinopsis" rows="4" readonly
                                        style="background-color: #f8f9fc; border: 1px solid #d1d3e2;"></textarea>
                                </div>
                            </div>
                        </div>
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

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= base_url('vendor/jquery/jquery.min.js') ?>"></script>
<script src="<?= base_url('vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= base_url('vendor/jquery-easing/jquery.easing.min.js') ?>"></script>
<script src="<?= base_url('js/sb-admin-2.js') ?>"></script>

<link rel="stylesheet" type="text/css" href="<?= base_url('vendor/datatables/jquery.dataTables.min.css') ?>">
<script type="text/javascript" charset="utf8"
    src="<?= base_url('vendor/datatables/jquery.dataTables.min.js') ?>"></script>
<script type="text/javascript" charset="utf8"
    src="<?= base_url('vendor/datatables/dataTables.select.min.js') ?>"></script>

<style>
    /* Responsive table wrapper */
    .table-responsive {
        display: block;
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    /* Styling untuk DataTable */
    #tabel {
        font-size: 0.9rem;
        width: 100% !important;
        margin-bottom: 1rem;
        border-collapse: collapse;
    }

    #tabel thead th {
        background-color: #007bff !important;
        color: white !important;
        font-weight: bold;
        border: 1px solid #dddddd;
        padding: 10px 15px;
        vertical-align: middle;
        text-align: center;
        white-space: nowrap;
    }

    #tabel tbody td {
        padding: 10px 15px;
        vertical-align: middle;
        border: 1px solid #dddddd;
        text-align: center;
    }

    #tabel tbody tr:nth-child(even) {
        background-color: #f9f9f9;
    }

    #tabel tbody tr:hover {
        background-color: #f1f1f1;
    }

    /* Responsive styling untuk kolom judul */
    #tabel tbody td:nth-child(4) {
        max-width: 200px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    /* Button styling */
    .btn-sm {
        padding: 0.25rem 0.5rem;
        font-size: 0.875rem;
        white-space: nowrap;
    }

    .btn-edit {
        background-color: #ffc107;
        color: black;
    }

    .btn-edit:hover {
        background-color: #e0a800;
    }

    /* Media queries untuk responsive */
    @media screen and (max-width: 768px) {
        #tabel {
            font-size: 0.8rem;
        }

        #tabel thead th,
        #tabel tbody td {
            padding: 8px 10px;
        }

        .btn-sm {
            padding: 0.2rem 0.4rem;
            font-size: 0.75rem;
        }

        .btn-sm i {
            font-size: 0.7rem;
        }
    }

    @media screen and (max-width: 576px) {
        #tabel {
            font-size: 0.75rem;
        }

        #tabel thead th,
        #tabel tbody td {
            padding: 6px 8px;
        }

        h1.h3 {
            font-size: 1.5rem;
        }
    }

    /* DataTables responsive styling */
    .dataTables_wrapper {
        width: 100%;
    }

    .dataTables_length,
    .dataTables_filter {
        margin-bottom: 1rem;
    }

    @media screen and (max-width: 768px) {

        .dataTables_length,
        .dataTables_filter,
        .dataTables_info,
        .dataTables_paginate {
            text-align: center;
            margin-top: 0.5rem;
        }
    }
</style>

<script>
    $(document).ready(function() {
        var table = $('#tabel').DataTable({
            "processing": true,
            "serverSide": false,
            "responsive": true,
            "scrollX": true,
            "autoWidth": false,
            "ajax": {
                "url": "<?= base_url('ajax/buku_ref') ?>",
                "type": "GET",
                "dataSrc": "",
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
                    "width": "8%"
                },
                {
                    "data": "bkJudul",
                    "width": "20%"
                },
                {
                    "data": "bkISBN1",
                    "width": "10%"
                },
                {
                    "data": "bkBahasa",
                    "width": "8%"
                },
                {
                    "data": "bkTerbit",
                    "width": "7%"
                },
                {
                    "data": "bkEdisi",
                    "width": "7%"
                },
                {
                    "data": "topikNama",
                    "width": "12%"
                },
                {
                    "data": null,
                    "width": "7%",
                    "orderable": false,
                    "render": function(data, type, row) {
                        return '<button class="btn btn-primary btn-sm btn-detail" data-id="' + row.bkID + '">' +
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
            "columnDefs": [{
                "className": "text-center",
                "targets": "_all"
            }]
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
                        // Helper function untuk menampilkan data atau '-' jika kosong
                        function displayValue(value) {
                            return (value && value !== '' && value !== null && value !== 'null') ? value : '-';
                        }

                        // Populate detail dengan format input readonly
                        $('#detailbkKode').val(displayValue(data.bkKode));
                        $('#detailbkJenis').val(displayValue(data.bkJenis));
                        $('#detailbkJudul').val(displayValue(data.bkJudul));
                        $('#detailbkSubJudul').val(displayValue(data.bkSubJudul));
                        $('#detailbkBahasa').val(displayValue(data.bkBahasa));
                        $('#detailbkKodeKlasifiasi').val(displayValue(data.bkKodeKlasifiasi));
                        $('#detailbkKodePanggil').val(displayValue(data.bkKodePanggil));
                        $('#detailbkISBN1').val(displayValue(data.bkISBN1));
                        $('#detailbkISBN2').val(displayValue(data.bkISBN2));
                        $('#detailbkTerbit').val(displayValue(data.bkTerbit));
                        $('#detailbkEdisi').val(displayValue(data.bkEdisi));
                        $('#detailbkHalaman').val(displayValue(data.bkHalaman));
                        $('#detailbkFormat').val(displayValue(data.bkFormat));
                        $('#detailbkPenerbit').val(displayValue(data.pnbNama));
                        $('#detailbkTopik').val(displayValue(data.topikNama));
                        $('#detailbkSinopsis').val(displayValue(data.bkSinopsis));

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