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
                <h1 class="h3 mb-0 text-gray-800">Penerbit</h1>
            </div>
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <div class="d-flex align-items-center">
                    <button type="button" class="btn btn-primary btn-lm mr-3" id="btnTambahPenerbit" onclick="window.location.href='<?= base_url('tambah/penerbit') ?>'">
                        <i class="fas fa-plus"></i> Tambah Penerbit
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
                                <th>Kode</th>
                                <th>Nama</th>
                                <th>Alamat</th>
                                <th>Kota</th>
                                <th>Provinsi</th>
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

<!-- Modal Detail Penerbit -->
<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="exampleModalLabel">
                    <i class="fas fa-building"></i> Detail Penerbit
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

                <!-- Penerbit Detail Content -->
                <div id="penerbitDetail" style="display: none;">
                    <table class="table table-bordered">
                        <tr>
                            <th style="width: 200px;">Kode Penerbit</th>
                            <td id="detailPnbID"></td>
                        </tr>
                        <tr>
                            <th>Nama</th>
                            <td id="detailPnbNama"></td>
                        </tr>
                        <tr>
                            <th>Alamat</th>
                            <td id="detailPnbAlamat"></td>
                        </tr>
                        <tr>
                            <th>Kota</th>
                            <td id="detailKotaNama"></td>
                        </tr>
                        <tr>
                            <th>Provinsi</th>
                            <td id="detailPropNama"></td>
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

<!-- CKEditor -->
<script src="<?= base_url('vendor/ckeditor/ckeditor.js') ?>"></script>
<script src="<?= base_url('vendor/ckeditor/translations/id.js') ?>"></script>

<!-- xlsx -->
<script type="text/javascript" src="<?= base_url('vendor/xlsx/xlsx.fix.js') ?>"></script>

<script>
    $(document).ready(function() {
        // Trigger menu
        if ($('#menuMenu').length > 0) {
            $('#menuMenu').trigger('click');
        }

        // Load data penerbit
        getPenerbit();
    });

    // Function untuk truncate text
    function truncateText(text, maxLength) {
        if (!text) return '-';
        text = String(text);
        if (text.length <= maxLength) return text;
        return text.substring(0, maxLength) + '...';
    }

    // Function untuk mengambil data penerbit
    function getPenerbit() {
        var html = '';
        var no = 1;

        // Destroy existing DataTable if exists
        if ($.fn.DataTable.isDataTable('#tabel')) {
            $('#tabel').DataTable().destroy();
        }

        $.ajax({
            url: "<?= base_url('Controller/penerbit') ?>",
            method: "GET",
            dataType: "json",
            timeout: 30000,
            beforeSend: function() {
                // Show loading in table
                $("#tbody").html('<tr><td colspan="7" class="text-center"><div class="spinner-border text-primary" role="status"><span class="sr-only">Loading...</span></div></td></tr>');
            },
            success: function(response) {
                console.log('Response dari server:', response);
                html = ''; // Reset HTML

                // Handle different response formats
                var data = response;

                // Check if response has wrapper (status/data format)
                if (response && response.status === 'success' && response.data) {
                    data = response.data;
                } else if (response && response.status === 'error') {
                    console.error('Server error:', response.message);
                    $("#tbody").html('<tr><td colspan="7" class="text-center text-danger"><i class="fas fa-exclamation-triangle"></i> ' + response.message + '</td></tr>');
                    initializeDataTable();
                    return;
                }

                if (data && Array.isArray(data) && data.length > 0) {
                    $.each(data, function(index, item) {
                        console.log('Processing item ' + index + ':', item);

                        html += '<tr>';
                        html += '<td>' + (item.pnbID || '-') + '</td>';
                        html += '<td title="' + (item.pnbNama || '') + '">' + truncateText(item.pnbNama, 30) + '</td>';
                        html += '<td title="' + (item.pnbAlamat || '') + '">' + truncateText(item.pnbAlamat, 40) + '</td>';
                        html += '<td title="' + (item.kotaNama || '') + '">' + truncateText(item.kotaNama, 20) + '</td>';
                        html += '<td title="' + (item.propNama || '') + '">' + truncateText(item.propNama, 20) + '</td>';

                        // Detail button
                        html += '<td>';
                        if (item.pnbID) {
                            html += '<button type="button" class="btn btn-primary btn-sm shadow-sm btn-detail" ';
                            html += 'data-id="' + item.pnbID + '" title="Lihat Detail Penerbit">';
                            html += '<i class="fas fa-eye"></i> Detail';
                            html += '</button>';
                        } else {
                            html += '-';
                        }
                        html += '</td>';

                        // Edit button
                        html += '<td>';
                        if (item.pnbID) {
                            html += '<button type="button" class="btn btn-warning btn-sm shadow-sm btn-edit" ';
                            html += 'data-id="' + item.pnbID + '" title="Edit Penerbit">';
                            html += '<i class="fas fa-edit"></i> Edit';
                            html += '</button>';
                        } else {
                            html += '-';
                        }
                        html += '</td>';

                        html += '</tr>';
                    });
                } else {
                    html += '<tr><td colspan="7" class="text-center text-muted">Tidak ada data penerbit</td></tr>';
                    console.log('Data kosong atau tidak ada');
                }

                $("#tbody").html(html);
                console.log('Table updated successfully');

                // Initialize DataTable setelah data dimuat
                initializeDataTable();
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:');
                console.error('Status:', status);
                console.error('Error:', error);
                console.error('Response Text:', xhr.responseText);
                console.error('Response Status:', xhr.status);

                var errorMsg = 'Error memuat data';
                if (xhr.status === 404) {
                    errorMsg = 'URL tidak ditemukan (404)';
                } else if (xhr.status === 500) {
                    errorMsg = 'Server error (500)';
                } else if (status === 'timeout') {
                    errorMsg = 'Request timeout';
                } else if (status === 'parsererror') {
                    errorMsg = 'Error parsing JSON response';
                }

                $("#tbody").html('<tr><td colspan="7" class="text-center text-danger"><i class="fas fa-exclamation-triangle"></i> ' + errorMsg + '</td></tr>');

                // Initialize DataTable even on error
                initializeDataTable();
            }
        });
    }

    // Function untuk initialize DataTable
    function initializeDataTable() {
        $('#tabel').DataTable({
            "scrollX": true,
            "select": true,
            "bSort": false,
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json"
            },
            "drawCallback": function(settings) {
                // Re-bind event handlers setelah DataTable di-draw
                bindEventHandlers();
            }
        });

        // Bind event handlers untuk pertama kali
        bindEventHandlers();
    }

    // Function untuk bind event handlers
    function bindEventHandlers() {
        // Event handler untuk tombol detail
        $(document).off('click', '.btn-detail').on('click', '.btn-detail', function(e) {
            e.preventDefault();
            var pnbID = $(this).data('id');
            showPenerbitDetail(pnbID);
        });

        // Event handler untuk tombol edit
        $(document).off('click', '.btn-edit').on('click', '.btn-edit', function(e) {
            e.preventDefault();
            var pnbID = $(this).data('id');
            editPenerbit(pnbID);
        });
    }

    // Function untuk menampilkan detail penerbit
    function showPenerbitDetail(pnbID) {
        if (!pnbID) {
            alert('ID Penerbit tidak ditemukan!');
            return;
        }

        console.log('Opening modal for penerbit ID:', pnbID);

        // Reset modal content
        resetModalContent();

        // Tampilkan modal
        $('#myModal').modal('show');

        // Tampilkan loading
        $('#loadingSpinner').show();
        $('#penerbitDetail').hide();
        $('#errorMessage').hide();

        // AJAX call untuk mengambil detail penerbit
        $.ajax({
            url: "<?= base_url('Controller/getDetailPenerbit') ?>",
            method: "GET",
            data: {
                pnbID: pnbID
            },
            dataType: "json",
            timeout: 10000,
            success: function(response) {
                console.log('Response detail dari server:', response);
                $('#loadingSpinner').hide();

                // Handle different response formats
                var penerbitData = null;

                if (response) {
                    if (response.status === 'success' && response.data) {
                        // Format: {status: 'success', data: {...}}
                        penerbitData = Array.isArray(response.data) ? response.data[0] : response.data;
                    } else if (response.pnbID || response.pnbNama) {
                        // Format: direct object
                        penerbitData = response;
                    } else if (Array.isArray(response) && response.length > 0) {
                        // Format: array of objects
                        penerbitData = response[0];
                    }
                }

                if (penerbitData) {
                    // Populate modal dengan data
                    $('#detailPnbID').text(penerbitData.pnbID || '-');
                    $('#detailPnbNama').text(penerbitData.pnbNama || '-');
                    $('#detailPnbAlamat').text(penerbitData.pnbAlamat || '-');
                    $('#detailKotaNama').text(penerbitData.kotaNama || '-');
                    $('#detailPropNama').text(penerbitData.propNama || '-');

                    $('#penerbitDetail').show();
                } else {
                    showError('Data penerbit tidak ditemukan');
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', status, error, xhr);
                $('#loadingSpinner').hide();

                var errorMsg = 'Terjadi kesalahan saat memuat data';
                if (xhr.status === 404) {
                    errorMsg = 'Data tidak ditemukan (404)';
                } else if (xhr.status === 500) {
                    errorMsg = 'Server error (500)';
                } else if (status === 'timeout') {
                    errorMsg = 'Request timeout';
                }

                showError(errorMsg + ': ' + error);
            }
        });
    }

    // Function untuk reset modal content
    function resetModalContent() {
        $('#detailPnbID, #detailPnbNama, #detailPnbAlamat, #detailKotaNama, #detailPropNama').text('');
    }

    // Function untuk show error
    function showError(message) {
        $('#errorText').text(message);
        $('#errorMessage').show();
        $('#penerbitDetail').hide();
    }

    // Function untuk edit penerbit
    function editPenerbit(pnbID) {
        if (!pnbID) {
            alert('ID Penerbit tidak valid!');
            return;
        }

        console.log('Edit penerbit ID:', pnbID);

        // Redirect ke halaman edit penerbit
        window.location.href = "<?= base_url('edit_penerbit/') ?>" + pnbID;
    }

    // Function untuk refresh data
    function refreshData() {
        getPenerbit();
    }

    // Function untuk add new penerbit
    function addPenerbit() {
        window.location.href = "<?= base_url('tambah_penerbit') ?>";
    }

    // Function untuk handle modal close
    $('#myModal').on('hidden.bs.modal', function() {
        resetModalContent();
        $('#loadingSpinner').hide();
        $('#errorMessage').hide();
    });
</script>

</body>

</html>