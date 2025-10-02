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
                <h1 class="h3 mb-0 text-gray-800">Tambah Buku</h1>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Form Tambah Buku</h6>
                        </div>
                        <div class="card-body">
                            <form action="<?= base_url('simpan_buku') ?>" method="POST" enctype="multipart/form-data">

                                <!-- Jenis -->
                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label">Jenis <span class="text-danger">*</span></label>
                                    <div class="col-sm-9">
                                        <select class="form-control" name="bkJenis" id="bkJenis" required>
                                            <option value="">-- Pilih Jenis --</option>
                                            <option value="Internal">Internal</option>
                                            <option value="Ekxternal">Eksternal</option>
                                        </select>
                                    </div>
                                </div>

                                <!-- Kode Buku -->
                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label">Kode Buku <span class="text-danger">*</span></label>
                                    <div class="col-sm-9">
                                        <div class="input-group">
                                            <input type="text" class="form-control" name="bkKode" id="bkKode"
                                                placeholder="Pilih jenis terlebih dahulu" required maxlength="15">
                                            <div class="input-group-append">
                                                <button type="button" class="btn btn-info" id="btnPilihBukuInternal" style="display:none;">
                                                    <i class="fas fa-search"></i> Pilih Buku Internal
                                                </button>
                                            </div>
                                        </div>
                                        <small class="form-text text-muted" id="kodeBukuHelp">Pilih jenis terlebih dahulu</small>
                                    </div>
                                </div>

                                <!-- Judul -->
                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label">Judul Buku <span class="text-danger">*</span></label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" name="bkJudul" id="bkJudul"
                                            placeholder="Masukkan judul buku" required maxlength="250">
                                    </div>
                                </div>

                                <!-- Sub Judul -->
                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label">Sub Judul</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" name="bkSubJudul" id="bkSubJudul"
                                            placeholder="Masukkan sub judul" maxlength="250">
                                    </div>
                                </div>

                                <!-- Bahasa -->
                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label">Bahasa</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" name="bkBahasa" id="bkBahasa"
                                            placeholder="Masukkan bahasa" maxlength="20">
                                    </div>
                                </div>

                                <!-- Kode Klasifikasi -->
                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label">Kode Klasifikasi</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" name="bkKodeKlasifiasi" id="bkKodeKlasifiasi"
                                            placeholder="Masukkan kode klasifikasi" maxlength="20">
                                    </div>
                                </div>

                                <!-- Kode Panggil -->
                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label">Kode Panggil</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" name="bkKodePanggil" id="bkKodePanggil"
                                            placeholder="Masukkan kode panggil" maxlength="20">
                                    </div>
                                </div>

                                <!-- ISBN 1 -->
                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label">ISBN 1</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" name="bkISBN1" id="bkISBN1"
                                            placeholder="Masukkan ISBN 1" maxlength="25">
                                    </div>
                                </div>

                                <!-- ISBN 2 -->
                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label">ISBN 2</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" name="bkISBN2" id="bkISBN2"
                                            placeholder="Masukkan ISBN 2" maxlength="25">
                                    </div>
                                </div>

                                <!-- Tahun Terbit -->
                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label">Tahun Terbit</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" name="bkTerbit" id="bkTerbit"
                                            placeholder="Masukkan tahun terbit" maxlength="4">
                                    </div>
                                </div>

                                <!-- Edisi -->
                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label">Edisi</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" name="bkEdisi" id="bkEdisi"
                                            placeholder="Masukkan edisi" maxlength="20">
                                    </div>
                                </div>

                                <!-- Halaman -->
                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label">Halaman</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" name="bkHalaman" id="bkHalaman"
                                            placeholder="Masukkan jumlah halaman" maxlength="10">
                                    </div>
                                </div>

                                <!-- Format -->
                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label">Format</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" name="bkFormat" id="bkFormat"
                                            placeholder="Masukkan format" maxlength="10">
                                    </div>
                                </div>

                                <!-- Penerbit - Akan disembunyikan untuk jenis Internal -->
                                <div class="form-group row" id="rowPenerbit">
                                    <label class="col-sm-3 col-form-label">Penerbit</label>
                                    <div class="col-sm-9">
                                        <select class="form-control" name="bkPenerbit" id="bkPenerbit">
                                            <option value="">-- Pilih Penerbit --</option>
                                            <?php if (!empty($penerbit_list)): ?>
                                                <?php foreach ($penerbit_list as $penerbit): ?>
                                                    <option value="<?= $penerbit['pnbID'] ?>">
                                                        <?= $penerbit['pnbNama'] ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </select>
                                    </div>
                                </div>

                                <!-- Sinopsis -->
                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label">Sinopsis</label>
                                    <div class="col-sm-9">
                                        <textarea class="form-control" name="bkSinopsis" id="bkSinopsis"
                                            rows="4" placeholder="Masukkan sinopsis"></textarea>
                                    </div>
                                </div>

                                <!-- Topik - Akan disembunyikan untuk jenis Internal -->
                                <div class="form-group row" id="rowTopik">
                                    <label class="col-sm-3 col-form-label">Topik</label>
                                    <div class="col-sm-9">
                                        <select class="form-control" name="bkTopik" id="bkTopik">
                                            <option value="">-- Pilih Topik --</option>
                                            <?php if (!empty($topik_list)): ?>
                                                <?php foreach ($topik_list as $topik): ?>
                                                    <option value="<?= $topik['topikID'] ?>">
                                                        <?= $topik['topikNama'] ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </select>
                                    </div>
                                </div>

                                <!-- Buttons -->
                                <div class="form-group row">
                                    <div class="col-sm-9 offset-sm-3">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save"></i> Simpan
                                        </button>
                                        <a href="<?= base_url('buku') ?>" class="btn btn-secondary">
                                            <i class="fas fa-times"></i> Batal
                                        </a>
                                    </div>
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

<!-- Modal Pilih Buku Internal -->
<div class="modal fade" id="modalBukuInternal" tabindex="-1" role="dialog" aria-labelledby="modalBukuInternalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document" style="max-width: 95%;">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title" id="modalBukuInternalLabel">
                    <i class="fas fa-book"></i> Pilih Buku Internal
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <!-- Loading Spinner -->
                <div id="loadingBukuInternal" style="text-align: center; display: none;">
                    <div class="spinner-border text-info" role="status">
                        <span class="sr-only">Loading...</span>
                    </div>
                    <p class="mt-2">Memuat data buku internal...</p>
                </div>

                <!-- Tabel Buku Internal -->
                <div id="tableBukuInternalContainer" style="display: none; overflow-x: auto;">
                    <table id="tabelBukuInternal" class="display table table-striped table-bordered table-sm" style="width:100%; font-size: 13px;">
                        <thead>
                            <tr>
                                <th style="width: 80px">Prod ID</th>
                                <th style="width: 120px">Seri</th>
                                <th style="min-width: 250px">Judul</th>
                                <th style="width: 130px">ISBN</th>
                                <th style="width: 70px">Format</th>
                                <th style="width: 60px">Hal</th>
                                <th style="width: 90px">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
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

<!-- JavaScript -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- DataTables -->
<link rel="stylesheet" type="text/css" href="<?= base_url('vendor/datatables/jquery.dataTables.min.css') ?>">
<script type="text/javascript" charset="utf8" src="<?= base_url('vendor/datatables/jquery.dataTables.min.js') ?>"></script>

<style>
    /* Pastikan field readonly terlihat berbeda */
    input[readonly] {
        background-color: #e9ecef !important;
        cursor: not-allowed;
    }

    /* Field yang bisa diisi harus terlihat normal */
    input:not([readonly]) {
        background-color: #ffffff !important;
        cursor: text;
    }
</style>

<script>
    $(document).ready(function() {
        var bukuInternalTable = null;

        // Set initial state - field readonly sampai jenis dipilih
        $('#bkKode').prop('readonly', true);
        $('#bkKode').css('background-color', '#e9ecef');

        // Event handler untuk perubahan Jenis
        $('#bkJenis').change(function() {
            var jenis = $(this).val();

            if (jenis === 'Internal') {
                // Tampilkan tombol pilih buku internal
                $('#btnPilihBukuInternal').show();
                $('#bkKode').attr('readonly', true);
                $('#bkKode').attr('placeholder', 'Klik tombol untuk memilih buku');
                $('#kodeBukuHelp').text('Klik tombol untuk memilih buku internal');

                // Sembunyikan field Penerbit dan Topik
                $('#rowPenerbit').hide();
                $('#rowTopik').hide();

                // Reset nilai Penerbit dan Topik
                $('#bkPenerbit').val('');
                $('#bkTopik').val('');

            } else if (jenis === 'Ekxternal') {
                // Sembunyikan tombol pilih buku internal
                $('#btnPilihBukuInternal').hide();
                $('#bkKode').attr('readonly', false);
                $('#bkKode').attr('placeholder', 'Masukkan kode buku');
                $('#kodeBukuHelp').text('Masukkan kode buku manual');

                // Tampilkan field Penerbit dan Topik
                $('#rowPenerbit').show();
                $('#rowTopik').show();

                // Reset form kecuali field yang sudah diisi manual
                $('#bkKode').val('');

            } else {
                // Reset semua
                $('#btnPilihBukuInternal').hide();
                $('#bkKode').attr('readonly', false);
                $('#bkKode').attr('placeholder', 'Masukkan kode buku');
                $('#kodeBukuHelp').text('Pilih jenis terlebih dahulu');
                $('#rowPenerbit').show();
                $('#rowTopik').show();
                $('#bkKode').val('');
            }
        });

        // Event handler untuk tombol Pilih Buku Internal
        $('#btnPilihBukuInternal').click(function() {
            $('#modalBukuInternal').modal('show');
            loadBukuInternal();
        });

        // Function untuk memuat data buku internal
        function loadBukuInternal() {
            $('#loadingBukuInternal').show();
            $('#tableBukuInternalContainer').hide();

            // Destroy existing DataTable if exists
            if (bukuInternalTable !== null) {
                bukuInternalTable.destroy();
            }

            $.ajax({
                url: "<?= base_url('ajax/buku_internal') ?>",
                type: "GET",
                dataType: "json",
                success: function(response) {
                    $('#loadingBukuInternal').hide();
                    $('#tableBukuInternalContainer').show();

                    // Initialize DataTable
                    bukuInternalTable = $('#tabelBukuInternal').DataTable({
                        data: response,
                        columns: [{
                                data: "prodID"
                            },
                            {
                                data: "prodSeri"
                            },
                            {
                                data: "prodDesc3",
                                render: function(data, type, row) {
                                    if (type === 'display' && data && data.length > 60) {
                                        return '<span title="' + data + '">' + data.substr(0, 60) + '...</span>';
                                    }
                                    return data || '-';
                                }
                            },
                            {
                                data: "prodISBN"
                            },
                            {
                                data: "prodFormat"
                            },
                            {
                                data: "prodHalaman"
                            },
                            {
                                data: null,
                                orderable: false,
                                render: function(data, type, row) {
                                    return '<button class="btn btn-sm btn-success btn-pilih-internal" ' +
                                        'data-prodid="' + row.prodID + '">' +
                                        '<i class="fas fa-check"></i> Pilih</button>';
                                }
                            }
                        ],
                        language: {
                            url: "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json"
                        },
                        pageLength: 10,
                        scrollX: true,
                        autoWidth: false,
                        columnDefs: [{
                                width: "10%",
                                targets: 0
                            },
                            {
                                width: "10%",
                                targets: 1
                            },
                            {
                                width: "40%",
                                targets: 2
                            },
                            {
                                width: "15%",
                                targets: 3
                            },
                            {
                                width: "8%",
                                targets: 4
                            },
                            {
                                width: "7%",
                                targets: 5
                            },
                            {
                                width: "10%",
                                targets: 6
                            }
                        ]
                    });
                },
                error: function(xhr, status, error) {
                    $('#loadingBukuInternal').hide();
                    alert('Terjadi kesalahan saat memuat data: ' + error);
                }
            });
        }

        // Event handler untuk tombol Pilih di dalam modal
        $(document).on('click', '.btn-pilih-internal', function() {
            var prodID = $(this).data('prodid');

            // Ambil detail buku internal
            $.ajax({
                url: "<?= base_url('ajax/detail_buku_internal') ?>",
                type: "GET",
                data: {
                    prodID: prodID
                },
                dataType: "json",
                success: function(response) {
                    if (response.status === 'success') {
                        var data = response.data;

                        // Isi field form
                        $('#bkKode').val(data.prodID);
                        $('#bkJudul').val(data.prodDesc3 || '');
                        $('#bkSinopsis').val(data.prodKet || '');
                        $('#bkISBN1').val(data.prodISBN || '');
                        $('#bkFormat').val(data.prodFormat || '');
                        $('#bkHalaman').val(data.prodHalaman || '');
                        $('#bkTerbit').val(data.prodTerbit || '');

                        // Tutup modal
                        $('#modalBukuInternal').modal('hide');

                        // Tampilkan notifikasi sukses
                        alert('Data buku berhasil dipilih!');
                    } else {
                        alert('Gagal mengambil detail buku: ' + response.message);
                    }
                },
                error: function(xhr, status, error) {
                    alert('Terjadi kesalahan saat mengambil detail: ' + error);
                }
            });
        });

        // Reset modal ketika ditutup
        $('#modalBukuInternal').on('hidden.bs.modal', function() {
            if (bukuInternalTable !== null) {
                bukuInternalTable.destroy();
                bukuInternalTable = null;
            }
            $('#tableBukuInternalContainer').hide();
        });
    });
</script>

</body>

</html>