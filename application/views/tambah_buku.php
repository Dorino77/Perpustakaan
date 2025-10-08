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
                            <form action="<?= base_url('Controller/tambahBukuRef') ?>" method="POST" enctype="multipart/form-data">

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

                                <!-- Kode Buku untuk Eksternal (posisi normal) -->
                                <div class="form-group row" id="rowKodeBukuNormal">
                                    <label class="col-sm-3 col-form-label">Kode Buku <span class="text-danger">*</span></label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" name="bkKode" id="bkKodeNormal"
                                            placeholder="Pilih jenis terlebih dahulu" required maxlength="15" readonly>
                                        <small class="form-text text-muted">Pilih jenis terlebih dahulu</small>
                                    </div>
                                </div>
                                <!-- Kode Buku untuk Internal (posisi bawah dengan tabel) -->
                                <div id="rowKodeBukuInternal" style="display: none;">
                                    <div class="form-group row">
                                        <label class="col-sm-3 col-form-label">Cari Kode Buku <span class="text-danger">*</span></label>
                                        <div class="col-sm-9">
                                            <div class="input-group">
                                                <input type="text" class="form-control" id="searchBukuInternal"
                                                    placeholder="No Buku atau Judul">
                                                <div class="input-group-append">
                                                    <button type="button" class="btn btn-primary" id="btnSearchBuku">
                                                        <i class="fas fa-search"></i> Cari
                                                    </button>
                                                </div>
                                            </div>
                                            <small class="form-text text-muted">Klik dan tekan tombol cari / enter untuk cari buku</small>
                                        </div>
                                    </div>

                                    <!-- Tabel hasil pencarian -->
                                    <div class="form-group row">
                                        <div class="col-sm-12">
                                            <div class="table-responsive" id="tableBukuContainer" style="display: none;">
                                                <table class="table table-bordered table-hover table-sm" id="tableBukuInternal" style="font-size: 11px;">
                                                    <thead class="thead-light">
                                                        <tr>
                                                            <th style="width: 100px;">Prod ID</th>
                                                            <th style="width: 100px;">Seri</th>
                                                            <th style="min-width: 250px;">Judul</th>
                                                            <th style="width: 130px;">ISBN</th>
                                                            <th style="width: 80px;">Format</th>
                                                            <th style="width: 70px;">Hal</th>
                                                            <th style="width: 70px;">Aksi</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <div id="loadingBuku" style="display: none; text-align: center; padding: 20px;">
                                                <div class="spinner-border text-primary" role="status">
                                                    <span class="sr-only">Loading...</span>
                                                </div>
                                                <p>Memuat data...</p>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Hidden input untuk menyimpan kode buku yang dipilih -->
                                    <input type="hidden" name="bkKode" id="bkKodeInternal">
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

<!-- JavaScript -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

<style>
    input[readonly] {
        background-color: #e9ecef !important;
        cursor: not-allowed;
    }

    input:not([readonly]) {
        background-color: #ffffff !important;
        cursor: text;
    }

    #tableBukuInternal tbody tr {
        cursor: pointer;
    }

    #tableBukuInternal tbody tr:hover {
        background-color: #f8f9fa;
    }

    .table-selected {
        background-color: #d4edda !important;
    }
</style>

<script>
    $(document).ready(function() {
        // Event handler untuk perubahan Jenis
        $('#bkJenis').change(function() {
            var jenis = $(this).val();

            if (jenis === 'Internal') {
                // Sembunyikan field kode buku normal
                $('#rowKodeBukuNormal').hide();
                $('#bkKodeNormal').prop('required', false);

                // Tampilkan section pencarian buku internal di bawah
                $('#rowKodeBukuInternal').show();
                $('#bkKodeInternal').prop('required', true);

                // Sembunyikan field Penerbit dan Topik
                $('#rowPenerbit').hide();
                $('#rowTopik').hide();
                $('#bkPenerbit').val('');
                $('#bkTopik').val('');

                // Reset pencarian
                $('#searchBukuInternal').val('');
                $('#tableBukuContainer').hide();
                $('#tableBukuInternal tbody').empty();

            } else if (jenis === 'Ekxternal') {
                // Tampilkan field kode buku normal
                $('#rowKodeBukuNormal').show();
                $('#bkKodeNormal').prop('readonly', false);
                $('#bkKodeNormal').prop('required', true);
                $('#bkKodeNormal').attr('placeholder', 'Masukkan kode buku');

                // Sembunyikan section pencarian internal
                $('#rowKodeBukuInternal').hide();
                $('#bkKodeInternal').prop('required', false);

                // Tampilkan field Penerbit dan Topik
                $('#rowPenerbit').show();
                $('#rowTopik').show();

                // Reset nilai
                $('#bkKodeNormal').val('');

            } else {
                // Reset semua
                $('#rowKodeBukuNormal').show();
                $('#bkKodeNormal').prop('readonly', true);
                $('#bkKodeNormal').prop('required', true);
                $('#rowKodeBukuInternal').hide();
                $('#rowPenerbit').show();
                $('#rowTopik').show();
            }
        });

        // Event handler untuk tombol pencarian
        $('#btnSearchBuku').click(function() {
            searchBukuInternal();
        });

        // Event handler untuk enter di search box
        $('#searchBukuInternal').keypress(function(e) {
            if (e.which == 13) {
                e.preventDefault();
                searchBukuInternal();
            }
        });

        // Function untuk mencari buku internal
        function searchBukuInternal() {
            var keyword = $('#searchBukuInternal').val().trim();

            $('#loadingBuku').show();
            $('#tableBukuContainer').hide();
            $('#tableBukuInternal tbody').empty();

            $.ajax({
                url: "<?= base_url('Controller/search_buku_internal') ?>",
                type: "GET",
                data: {
                    keyword: keyword
                },
                dataType: "json",
                success: function(response) {
                    $('#loadingBuku').hide();

                    if (response && response.length > 0) {
                        $('#tableBukuContainer').show();

                        $.each(response, function(index, item) {
                            var judul = item.prodDesc3 || '-';
                            var judulShort = judul.length > 60 ? judul.substring(0, 60) + '...' : judul;

                            var row = '<tr data-prodid="' + (item.prodID || '') + '" ' +
                                'data-prodseri="' + (item.prodSeri || '') + '" ' +
                                'data-judul="' + (item.prodDesc3 || '') + '" ' +
                                'data-isbn="' + (item.prodISBN || '') + '" ' +
                                'data-format="' + (item.prodFormat || '') + '" ' +
                                'data-halaman="' + (item.prodHalaman || '') + '" ' +
                                'data-terbit="' + (item.prodTerbit || '') + '" ' +
                                'data-keterangan="' + (item.prodKet || '') + '" ' +
                                'data-ukuran="' + (item.prodUkuran || '') + '" ' +
                                'class="buku-row">' +
                                '<td>' + (item.prodID || '-') + '</td>' +
                                '<td>' + (item.prodSeri || '-') + '</td>' +
                                '<td title="' + judul + '">' + judulShort + '</td>' +
                                '<td>' + (item.prodISBN || '-') + '</td>' +
                                '<td>' + (item.prodFormat || '-') + '</td>' +
                                '<td class="text-center">' + (item.prodHalaman || '-') + '</td>' +
                                '<td class="text-center">' +
                                '<button type="button" class="btn btn-sm btn-success btn-pilih-buku">' +
                                '<i class="fas fa-check"></i> Pilih</button></td>' +
                                '</tr>';
                            $('#tableBukuInternal tbody').append(row);
                        });
                    } else {
                        $('#tableBukuContainer').show();
                        $('#tableBukuInternal tbody').append(
                            '<tr><td colspan="7" class="text-center">Data tidak ditemukan</td></tr>'
                        );
                    }
                },
                error: function(xhr, status, error) {
                    $('#loadingBuku').hide();
                    alert('Terjadi kesalahan: ' + error);
                }
            });
        }

        // Event handler untuk memilih buku
        $(document).on('click', '.btn-pilih-buku', function() {
            var row = $(this).closest('tr');
            var prodID = row.data('prodid');
            var prodSeri = row.data('prodseri');
            var judul = row.data('judul');
            var isbn = row.data('isbn');
            var format = row.data('format');
            var halaman = row.data('halaman');
            var terbit = row.data('terbit');
            var keterangan = row.data('keterangan');
            var ukuran = row.data('ukuran');

            // Highlight row yang dipilih
            $('.buku-row').removeClass('table-selected');
            row.addClass('table-selected');

            // Isi form dengan data dari tabel
            $('#bkKodeInternal').val(prodID);
            $('#bkJudul').val(judul);
            $('#bkISBN1').val(isbn);
            $('#bkFormat').val(format);
            $('#bkHalaman').val(halaman);
            $('#bkTerbit').val(terbit);
            $('#bkSinopsis').val(keterangan);

            alert('Data buku berhasil dipilih! Prod ID: ' + prodID);
        });

        // Helper function untuk format rupiah (tidak digunakan lagi, tapi tetap ada jika diperlukan)
        function formatRupiah(angka) {
            if (!angka) return '-';
            return parseInt(angka).toLocaleString('id-ID');
        }
    });
</script>

</body>

</html>