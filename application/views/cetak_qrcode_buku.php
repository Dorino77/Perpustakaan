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
            <!-- Alert Messages -->
            <?php if ($this->session->flashdata('pesan')): ?>
                <div class="alert <?= $this->session->flashdata('type') ?> alert-dismissible fade show" role="alert">
                    <?= $this->session->flashdata('pesan') ?>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            <?php endif; ?>

            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-gray-800">
                    <i class="fas fa-qrcode"></i> Cetak QR Code Buku
                </h1>
            </div>

            <div class="card shadow mb-4">
                <div class="card-header py-3 bg-primary">
                    <h6 class="m-0 font-weight-bold text-white">Pilih Buku untuk Dicetak</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <button type="button" class="btn btn-success" id="btnCetakQRCode" disabled>
                            <i class="fas fa-print"></i> Cetak QR Code (<span id="countSelected">0</span> buku dipilih)
                        </button>
                        <button type="button" class="btn btn-info" id="btnSelectAll">
                            <i class="fas fa-check-square"></i> Pilih Semua
                        </button>
                        <button type="button" class="btn btn-secondary" id="btnDeselectAll">
                            <i class="fas fa-times"></i> Batal Pilih Semua
                        </button>
                    </div>

                    <div class="table-responsive">
                        <table id="tabelBuku" class="display nowrap" style="width:100%">
                            <thead>
                                <tr>
                                    <th width="5%">
                                        <input type="checkbox" id="checkAll">
                                    </th>
                                    <th>ID</th>
                                    <th>Kode</th>
                                    <th>Judul</th>
                                    <th>ISBN</th>
                                    <th>Bahasa</th>
                                    <th>Terbit</th>
                                    <th>Topik</th>
                                </tr>
                            </thead>
                            <tbody id="tbodyBuku">
                            </tbody>
                        </table>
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

<!-- Form hidden untuk submit -->
<form id="formCetakQRCode" method="POST" action="<?= base_url('cetak/qrcode/buku') ?>" target="_blank">
    <input type="hidden" name="selected_books" id="selectedBooksInput">
</form>

<script src="<?= base_url('vendor/jquery/jquery.min.js') ?>"></script>
<script src="<?= base_url('vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= base_url('vendor/jquery-easing/jquery.easing.min.js') ?>"></script>
<script src="<?= base_url('js/sb-admin-2.js') ?>"></script>

<link rel="stylesheet" type="text/css" href="<?= base_url('vendor/datatables/jquery.dataTables.min.css') ?>">
<script type="text/javascript" charset="utf8" src="<?= base_url('vendor/datatables/jquery.dataTables.min.js') ?>"></script>

<style>
    .table-responsive {
        display: block;
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    #tabelBuku {
        font-size: 0.9rem;
        width: 100% !important;
    }

    #tabelBuku thead th {
        background-color: #007bff !important;
        color: white !important;
        font-weight: bold;
        border: 1px solid #dddddd;
        padding: 10px 15px;
        vertical-align: middle;
        text-align: center;
    }

    #tabelBuku tbody td {
        padding: 10px 15px;
        vertical-align: middle;
        border: 1px solid #dddddd;
        text-align: center;
    }

    #tabelBuku tbody tr:hover {
        background-color: #f1f1f1;
    }

    .checkbox-cell {
        text-align: center;
        vertical-align: middle;
    }

    input[type="checkbox"] {
        width: 18px;
        height: 18px;
        cursor: pointer;
    }

    #btnCetakQRCode:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    .alert {
        animation: slideDown 0.3s ease-out;
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

<script>
    $(document).ready(function() {
        var selectedBooks = [];
        var table = null;

        // Initialize DataTable
        try {
            table = $('#tabelBuku').DataTable({
                "processing": true,
                "serverSide": false,
                "responsive": true,
                "scrollX": true,
                "ajax": {
                    "url": "<?= base_url('ajax/buku_ref') ?>",
                    "type": "GET",
                    "dataSrc": "",
                    "error": function(xhr, error, thrown) {
                        console.error('Error loading data:', error);
                        alert('Gagal memuat data buku. Silakan refresh halaman.');
                    }
                },
                "columns": [{
                        "data": null,
                        "orderable": false,
                        "render": function(data, type, row) {
                            return '<input type="checkbox" class="checkbox-buku" data-id="' + row.bkID +
                                '" data-judul="' + escapeHtml(row.bkJudul) +
                                '" data-isbn="' + (row.bkISBN1 || row.bkISBN2 || '-') + '">';
                        }
                    },
                    {
                        "data": "bkID"
                    },
                    {
                        "data": "bkKode"
                    },
                    {
                        "data": "bkJudul"
                    },
                    {
                        "data": "bkISBN1",
                        "defaultContent": "-"
                    },
                    {
                        "data": "bkBahasa",
                        "defaultContent": "-"
                    },
                    {
                        "data": "bkTerbit",
                        "defaultContent": "-"
                    },
                    {
                        "data": "topikNama",
                        "defaultContent": "-"
                    }
                ],
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json"
                }
            });
        } catch (error) {
            console.error('Error initializing DataTable:', error);
            alert('Gagal menginisialisasi tabel. Silakan refresh halaman.');
        }

        // Function untuk escape HTML
        function escapeHtml(text) {
            if (!text) return '';
            var map = {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            };
            return String(text).replace(/[&<>"']/g, function(m) {
                return map[m];
            });
        }

        // Check All checkbox
        $('#checkAll').on('click', function() {
            var isChecked = $(this).prop('checked');
            $('.checkbox-buku').prop('checked', isChecked);
            updateSelectedBooks();
        });

        // Individual checkbox change
        $('#tabelBuku tbody').on('change', '.checkbox-buku', function() {
            updateSelectedBooks();

            // Update checkAll status
            var totalCheckboxes = $('.checkbox-buku').length;
            var checkedCheckboxes = $('.checkbox-buku:checked').length;
            $('#checkAll').prop('checked', totalCheckboxes === checkedCheckboxes);
        });

        // Select All button
        $('#btnSelectAll').on('click', function() {
            $('.checkbox-buku').prop('checked', true);
            $('#checkAll').prop('checked', true);
            updateSelectedBooks();
        });

        // Deselect All button
        $('#btnDeselectAll').on('click', function() {
            $('.checkbox-buku').prop('checked', false);
            $('#checkAll').prop('checked', false);
            updateSelectedBooks();
        });

        // Update selected books array
        function updateSelectedBooks() {
            selectedBooks = [];
            $('.checkbox-buku:checked').each(function() {
                selectedBooks.push({
                    id: $(this).data('id'),
                    judul: $(this).data('judul'),
                    isbn: $(this).data('isbn')
                });
            });

            // Update counter
            $('#countSelected').text(selectedBooks.length);

            // Enable/disable print button
            $('#btnCetakQRCode').prop('disabled', selectedBooks.length === 0);
        }

        // Cetak QR Code button
        $('#btnCetakQRCode').on('click', function() {
            if (selectedBooks.length === 0) {
                alert('Silakan pilih minimal 1 buku untuk dicetak!');
                return;
            }

            // Konfirmasi
            if (!confirm('Cetak QR Code untuk ' + selectedBooks.length + ' buku?')) {
                return;
            }

            // Set selected books to hidden input
            $('#selectedBooksInput').val(JSON.stringify(selectedBooks));

            // Submit form
            $('#formCetakQRCode').submit();
        });

        // Auto dismiss alerts after 5 seconds
        setTimeout(function() {
            $('.alert').fadeOut('slow');
        }, 5000);
    });
</script>