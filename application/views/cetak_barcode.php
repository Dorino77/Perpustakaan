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
                <img src="img/kanisius.png">
            </ul>
        </nav>

        <div class="container-fluid">
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-gray-800">
                    <i class="fas fa-barcode mr-2"></i>Cetak Barcode ISBN
                </h1>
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
                        <div class="mb-3">
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle mr-2"></i>
                                <strong>Informasi:</strong> Barcode akan dibuat berdasarkan ISBN buku.
                                Buku yang tidak memiliki ISBN akan menggunakan kode otomatis.
                            </div>

                            <button type="button" class="btn btn-primary" onclick="selectAll()">
                                <i class="fas fa-check-square"></i> Pilih Semua
                            </button>
                            <button type="button" class="btn btn-secondary ml-2" onclick="deselectAll()">
                                <i class="fas fa-times"></i> Batal Pilih Semua
                            </button>
                            <button type="button" class="btn btn-success ml-2" onclick="printSelected()">
                                <i class="fas fa-print"></i> Cetak Barcode Terpilih
                            </button>
                            <button type="button" class="btn btn-info ml-2" onclick="previewSelected()">
                                <i class="fas fa-eye"></i> Preview Barcode
                            </button>
                        </div>
                        <table id="tabel" class="display nowrap" style="width:100%">
                            <thead style="color: black;">
                                <tr>
                                    <th style="width:10px">
                                        <input type="checkbox" id="selectAllCheckbox" onchange="toggleAll(this)">
                                    </th>
                                    <th style="width:10px">No</th>
                                    <th>Cover Buku</th>
                                    <th>Nama Buku</th>
                                    <th>Pengarang</th>
                                    <th>Penerbit</th>
                                    <th>Tahun Terbit</th>
                                    <th>ISBN</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="tbody" name="tbody" style="color: black;">
                            </tbody>
                        </table>
                    </div>
                </div>
                <br>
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

<!-- Modal Preview Barcode -->
<div class="modal fade" id="barcodePreviewModal" tabindex="-1" role="dialog" aria-labelledby="barcodePreviewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="barcodePreviewModalLabel">
                    <i class="fas fa-barcode mr-2"></i>Preview Barcode ISBN
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="barcodePreviewContent">
                <!-- Preview content will be loaded here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-primary" onclick="printFromPreview()">
                    <i class="fas fa-print"></i> Cetak Barcode Ini
                </button>
            </div>
        </div>
    </div>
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
            "select": false,
            "bSort": false,
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json"
            }
        });
    });

    // Function untuk membuat tabel dari data
    function getContoh1() {
        var html = '';
        var no = 1;

        $.ajax({
            url: "<?php echo base_url('Controller/contoh1'); ?>",
            method: "GET",
            dataType: "JSON",
            async: false,
            success: function(data) {
                console.log('Response dari server:', data);

                if (data && data.length > 0) {
                    for (var i = 0; i < data.length; i++) {
                        console.log('Processing item ' + i + ':', data[i]);

                        html += '<tr>';

                        // Checkbox
                        html += '<td style="text-align: center;">';
                        if (data[i].idBuku) {
                            html += '<input type="checkbox" class="book-checkbox" value="' + data[i].idBuku + '" ';
                            html += 'data-title="' + (data[i].judulBuku || '') + '" ';
                            html += 'data-author="' + (data[i].pengarang || '') + '" ';
                            html += 'data-publisher="' + (data[i].penerbit || '') + '" ';
                            html += 'data-year="' + (data[i].thnTerbit || '') + '" ';
                            html += 'data-isbn="' + (data[i].isbn || '') + '">';
                        }
                        html += '</td>';

                        html += '<td>' + no + '</td>';

                        // Cover Buku
                        html += '<td style="text-align: center;">';
                        if (data[i].cover_buku && data[i].cover_buku.trim() !== '') {
                            html += '<img src="data:image/jpeg;base64,' + data[i].cover_buku + '" ';
                            html += 'alt="Cover ' + (data[i].judulBuku || 'Buku') + '" ';
                            html += 'class="img-thumbnail" ';
                            html += 'style="max-width: 60px; max-height: 80px; object-fit: cover; border: 1px solid #ddd;" ';
                            html += 'onerror="this.style.display=\'none\'; this.nextElementSibling.style.display=\'block\';">';

                            // Fallback text jika gambar error
                            html += '<div style="display:none; color:#dc3545; font-size:10px; padding:3px;">';
                            html += '<i class="fas fa-exclamation-triangle"></i><br>Image Error';
                            html += '</div>';
                        } else {
                            html += '<div style="color:#6c757d; font-style:italic; font-size:11px; padding:8px;">';
                            html += '<i class="fas fa-image" style="font-size:20px; opacity:0.5;"></i><br>';
                            html += 'No Cover';
                            html += '</div>';
                        }
                        html += '</td>';

                        // Data buku lainnya
                        html += '<td>' + (data[i].judulBuku || '-') + '</td>';
                        html += '<td>' + (data[i].pengarang || '-') + '</td>';
                        html += '<td>' + (data[i].penerbit || '-') + '</td>';
                        html += '<td>' + (data[i].thnTerbit || '-') + '</td>';

                        // ISBN dengan styling khusus
                        html += '<td>';
                        if (data[i].isbn && data[i].isbn.trim() !== '') {
                            html += '<span class="badge badge-success">' + data[i].isbn + '</span>';
                        } else {
                            html += '<span class="badge badge-warning">Tidak Ada ISBN</span>';
                        }
                        html += '</td>';

                        // Aksi
                        html += '<td style="text-align: center;">';
                        html += '<button type="button" class="btn btn-sm btn-info mr-1" onclick="previewBarcode(' + data[i].idBuku + ')" title="Preview Barcode">';
                        html += '<i class="fas fa-eye"></i>';
                        html += '</button>';
                        html += '</td>';

                        html += '</tr>';
                        no++;
                    }
                } else {
                    html += '<tr><td colspan="9" class="text-center text-muted">Tidak ada data buku</td></tr>';
                }

                $("#tbody").html(html);
                console.log('Table updated successfully');
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', status, error);
                $("#tbody").html('<tr><td colspan="9" class="text-center text-danger"><i class="fas fa-exclamation-triangle"></i> Error memuat data</td></tr>');
            }
        });
    }

    // Function untuk toggle semua checkbox dari header
    function toggleAll(source) {
        var checkboxes = document.getElementsByClassName('book-checkbox');
        for (var i = 0; i < checkboxes.length; i++) {
            checkboxes[i].checked = source.checked;
        }
    }

    // Function untuk pilih semua
    function selectAll() {
        var checkboxes = document.getElementsByClassName('book-checkbox');
        var headerCheckbox = document.getElementById('selectAllCheckbox');

        for (var i = 0; i < checkboxes.length; i++) {
            checkboxes[i].checked = true;
        }
        headerCheckbox.checked = true;
    }

    // Function untuk batal pilih semua
    function deselectAll() {
        var checkboxes = document.getElementsByClassName('book-checkbox');
        var headerCheckbox = document.getElementById('selectAllCheckbox');

        for (var i = 0; i < checkboxes.length; i++) {
            checkboxes[i].checked = false;
        }
        headerCheckbox.checked = false;
    }

    // Function untuk cetak barcode yang dipilih
    function printSelected() {
        var selectedBooks = [];
        var checkboxes = document.getElementsByClassName('book-checkbox');

        for (var i = 0; i < checkboxes.length; i++) {
            if (checkboxes[i].checked) {
                selectedBooks.push({
                    id: checkboxes[i].value,
                    title: checkboxes[i].getAttribute('data-title') || '',
                    author: checkboxes[i].getAttribute('data-author') || '',
                    publisher: checkboxes[i].getAttribute('data-publisher') || '',
                    year: checkboxes[i].getAttribute('data-year') || '',
                    isbn: checkboxes[i].getAttribute('data-isbn') || ''
                });
            }
        }

        if (selectedBooks.length === 0) {
            alert('Silakan pilih minimal satu buku untuk dicetak barcodenya.');
            return;
        }

        console.log('Selected books for barcode printing:', selectedBooks);

        // Buat form data untuk dikirim ke server
        var form = document.createElement('form');
        form.method = 'POST';
        form.action = '<?php echo base_url("Controller/printBarcodes"); ?>';
        form.target = '_blank'; // Buka di tab baru

        // Tambahkan data buku yang dipilih
        var input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'selected_books';
        input.value = JSON.stringify(selectedBooks);
        form.appendChild(input);

        // Submit form
        document.body.appendChild(form);
        form.submit();
        document.body.removeChild(form);

        // Show success message
        setTimeout(function() {
            alert('Barcode untuk ' + selectedBooks.length + ' buku sedang dipersiapkan untuk dicetak.');
        }, 100);
    }

    // Function untuk preview barcode yang dipilih
    function previewSelected() {
        var selectedBooks = [];
        var checkboxes = document.getElementsByClassName('book-checkbox');

        for (var i = 0; i < checkboxes.length; i++) {
            if (checkboxes[i].checked) {
                selectedBooks.push({
                    id: checkboxes[i].value,
                    title: checkboxes[i].getAttribute('data-title') || '',
                    isbn: checkboxes[i].getAttribute('data-isbn') || ''
                });
            }
        }

        if (selectedBooks.length === 0) {
            alert('Silakan pilih minimal satu buku untuk preview barcode.');
            return;
        }

        // Show loading
        $('#barcodePreviewContent').html('<div class="text-center"><i class="fas fa-spinner fa-spin"></i> Generating preview...</div>');
        $('#barcodePreviewModal').modal('show');

        // Generate preview untuk semua buku yang dipilih
        generateMultipleBarcodePreview(selectedBooks);
    }

    // Function untuk preview barcode satu buku
    function previewBarcode(bookId) {
        $('#barcodePreviewContent').html('<div class="text-center"><i class="fas fa-spinner fa-spin"></i> Generating barcode...</div>');
        $('#barcodePreviewModal').modal('show');

        $.ajax({
            url: '<?php echo base_url("Controller/generateBarcode/"); ?>' + bookId,
            method: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    var content = '<div class="text-center">';
                    content += '<h5>' + response.book.title + '</h5>';
                    content += '<p><strong>Pengarang:</strong> ' + response.book.author + '</p>';
                    content += '<p><strong>ISBN:</strong> ' + response.formatted_isbn + '</p>';
                    content += '<div class="barcode-container mt-3 mb-3">';
                    content += '<img src="data:image/png;base64,' + response.barcode + '" alt="Barcode" class="img-fluid" style="max-width: 400px;">';
                    content += '</div>';
                    content += '<p class="text-muted">Barcode berdasarkan ISBN: ' + response.isbn + '</p>';
                    content += '</div>';
                    $('#barcodePreviewContent').html(content);
                } else {
                    $('#barcodePreviewContent').html('<div class="alert alert-danger"><i class="fas fa-exclamation-triangle"></i> ' + response.message + '</div>');
                }
            },
            error: function(xhr, status, error) {
                $('#barcodePreviewContent').html('<div class="alert alert-danger"><i class="fas fa-exclamation-triangle"></i> Terjadi kesalahan saat generate barcode</div>');
            }
        });
    }

    // Function untuk generate preview multiple barcodes
    function generateMultipleBarcodePreview(selectedBooks) {
        var content = '<div class="row">';
        var completed = 0;
        var total = selectedBooks.length;

        selectedBooks.forEach(function(book, index) {
            $.ajax({
                url: '<?php echo base_url("Controller/generateBarcode/"); ?>' + book.id,
                method: 'GET',
                dataType: 'json',
                success: function(response) {
                    completed++;
                    if (response.status === 'success') {
                        content += '<div class="col-md-6 mb-4">';
                        content += '<div class="card">';
                        content += '<div class="card-body text-center">';
                        content += '<h6 class="card-title">' + book.title + '</h6>';
                        content += '<p class="card-text"><small class="text-muted">' + response.formatted_isbn + '</small></p>';
                        content += '<img src="data:image/png;base64,' + response.barcode + '" alt="Barcode" class="img-fluid mb-2" style="max-width: 250px;">';
                        content += '</div>';
                        content += '</div>';
                        content += '</div>';
                    } else {
                        content += '<div class="col-md-6 mb-4">';
                        content += '<div class="card border-danger">';
                        content += '<div class="card-body text-center">';
                        content += '<h6 class="card-title">' + book.title + '</h6>';
                        content += '<p class="text-danger"><i class="fas fa-exclamation-triangle"></i> ' + response.message + '</p>';
                        content += '</div>';
                        content += '</div>';
                        content += '</div>';
                    }

                    if (completed === total) {
                        content += '</div>';
                        $('#barcodePreviewContent').html(content);
                    }
                },
                error: function() {
                    completed++;
                    content += '<div class="col-md-6 mb-4">';
                    content += '<div class="card border-danger">';
                    content += '<div class="card-body text-center">';
                    content += '<h6 class="card-title">' + book.title + '</h6>';
                    content += '<p class="text-danger"><i class="fas fa-exclamation-triangle"></i> Error generating barcode</p>';
                    content += '</div>';
                    content += '</div>';
                    content += '</div>';

                    if (completed === total) {
                        content += '</div>';
                        $('#barcodePreviewContent').html(content);
                    }
                }
            });
        });
    }

    // Function untuk print dari preview
    function printFromPreview() {
        var selectedBooks = [];
        var checkboxes = document.getElementsByClassName('book-checkbox');

        for (var i = 0; i < checkboxes.length; i++) {
            if (checkboxes[i].checked) {
                selectedBooks.push({
                    id: checkboxes[i].value,
                    title: checkboxes[i].getAttribute('data-title') || '',
                    author: checkboxes[i].getAttribute('data-author') || '',
                    publisher: checkboxes[i].getAttribute('data-publisher') || '',
                    year: checkboxes[i].getAttribute('data-year') || '',
                    isbn: checkboxes[i].getAttribute('data-isbn') || ''
                });
            }
        }

        if (selectedBooks.length === 0) {
            alert('Tidak ada buku yang dipilih.');
            return;
        }

        // Tutup modal
        $('#barcodePreviewModal').modal('hide');

        // Panggil function print
        printSelected();
    }

    // Function untuk refresh table
    function refreshTable() {
        if ($.fn.DataTable.isDataTable('#tabel')) {
            $('#tabel').DataTable().destroy();
        }
        getContoh1();
        $('#tabel').DataTable({
            "scrollX": true,
            "select": false,
            "bSort": false,
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json"
            }
        });
    }

    // Event listener untuk update header checkbox ketika individual checkbox berubah
    $(document).on('change', '.book-checkbox', function() {
        var totalCheckboxes = $('.book-checkbox').length;
        var checkedCheckboxes = $('.book-checkbox:checked').length;
        var headerCheckbox = $('#selectAllCheckbox')[0];

        if (checkedCheckboxes === 0) {
            headerCheckbox.indeterminate = false;
            headerCheckbox.checked = false;
        } else if (checkedCheckboxes === totalCheckboxes) {
            headerCheckbox.indeterminate = false;
            headerCheckbox.checked = true;
        } else {
            headerCheckbox.indeterminate = true;
        }
    });
</script>

</body>

</html>