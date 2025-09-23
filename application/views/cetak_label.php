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
                <h1 class="h3 mb-0 text-gray-800">Cetak Label</h1>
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
                            <button type="button" class="btn btn-primary" onclick="selectAll()">
                                <i class="fas fa-check-square"></i> Pilih Semua
                            </button>
                            <button type="button" class="btn btn-secondary ml-2" onclick="deselectAll()">
                                <i class="fas fa-square"></i> Batal Pilih Semua
                            </button>
                            <button type="button" class="btn btn-success ml-2" onclick="printSelected()">
                                <i class="fas fa-print"></i> Cetak Label Terpilih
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
                            html += 'data-year="' + (data[i].thnTerbit || '') + '">';
                        }
                        html += '</td>';

                        html += '<td>' + no + '</td>';

                        // Cover Buku
                        html += '<td style="text-align: center;">';
                        if (data[i].cover_buku && data[i].cover_buku.trim() !== '') {
                            html += '<img src="data:image/jpeg;base64,' + data[i].cover_buku + '" ';
                            html += 'alt="Cover ' + (data[i].judulBuku || 'Buku') + '" ';
                            html += 'class="img-thumbnail" ';
                            html += 'style="max-width: 80px; max-height: 100px; object-fit: cover; border: 1px solid #ddd;" ';
                            html += 'onerror="this.style.display=\'none\'; this.nextElementSibling.style.display=\'block\';">';

                            // Fallback text jika gambar error
                            html += '<div style="display:none; color:#dc3545; font-size:11px; padding:5px;">';
                            html += '<i class="fas fa-exclamation-triangle"></i><br>Image Error';
                            html += '</div>';
                        } else {
                            html += '<div style="color:#6c757d; font-style:italic; font-size:12px; padding:10px;">';
                            html += '<i class="fas fa-image" style="font-size:24px; opacity:0.5;"></i><br>';
                            html += 'No Cover';
                            html += '</div>';
                        }
                        html += '</td>';

                        // Data buku lainnya
                        html += '<td>' + (data[i].judulBuku || '-') + '</td>';
                        html += '<td>' + (data[i].pengarang || '-') + '</td>';
                        html += '<td>' + (data[i].penerbit || '-') + '</td>';
                        html += '<td>' + (data[i].thnTerbit || '-') + '</td>';

                        html += '</tr>';
                        no++;
                    }
                } else {
                    html += '<tr><td colspan="7" class="text-center text-muted">Tidak ada data buku</td></tr>';
                }

                $("#tbody").html(html);
                console.log('Table updated successfully');
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', status, error);
                $("#tbody").html('<tr><td colspan="7" class="text-center text-danger"><i class="fas fa-exclamation-triangle"></i> Error memuat data</td></tr>');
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

    // Replace the printSelected() function in your cetak_label.php with this version:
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
                    year: checkboxes[i].getAttribute('data-year') || ''
                });
            }
        }

        if (selectedBooks.length === 0) {
            alert('Silakan pilih minimal satu buku untuk dicetak labelnya.');
            return;
        }

        console.log('Selected books for printing:', selectedBooks);

        // Buat form data untuk dikirim ke server
        var form = document.createElement('form');
        form.method = 'POST';
        form.action = '<?php echo base_url("Controller/printLabels"); ?>';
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

        // Optional: Show success message
        setTimeout(function() {
            alert('Label untuk ' + selectedBooks.length + ' buku sedang dipersiapkan untuk dicetak.');
        }, 100);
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

    // Function helper untuk format angka
    function number_format(number) {
        return new Intl.NumberFormat('id-ID').format(number);
    }

    // Function dengan input user (contoh)
    function getContoh2() {
        var test = 'test';
        var url = "<?php echo base_url('Controller/contoh2?'); ?>";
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
                    html += '<td><input type="checkbox" class="book-checkbox" value="' + (data[i].id || i) + '"></td>';
                    html += '<td>' + no + '</td>';
                    html += '<td></td>';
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
</script>

</body>

</html>