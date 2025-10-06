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
                <h1 class="h3 mb-0 text-gray-800">Edit Buku</h1>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Form Edit Buku</h6>
                        </div>
                        <div class="card-body">
                            <form action="<?= base_url('update_buku') ?>" method="POST">

                                <!-- Hidden Field untuk bkID -->
                                <input type="hidden" name="bkID" value="<?= isset($buku['bkID']) ? $buku['bkID'] : '' ?>">

                                <!-- Kode Buku -->
                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label">Kode Buku <span class="text-danger">*</span></label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" name="bkKode" id="bkKode"
                                            value="<?= isset($buku['bkKode']) ? htmlspecialchars($buku['bkKode']) : '' ?>"
                                            placeholder="Masukkan kode buku" required maxlength="15">
                                    </div>
                                </div>

                                <!-- Jenis -->
                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label">Jenis <span class="text-danger">*</span></label>
                                    <div class="col-sm-9">
                                        <select class="form-control" name="bkJenis" id="bkJenis" required disabled>
                                            <option value="">-- Pilih Jenis --</option>
                                            <option value="Internal" <?= (isset($buku['bkJenis']) && $buku['bkJenis'] == 'Internal') ? 'selected' : '' ?>>Internal</option>
                                            <option value="Ekxternal" <?= (isset($buku['bkJenis']) && $buku['bkJenis'] == 'Ekxternal') ? 'selected' : '' ?>>Ekxternal</option>
                                        </select>
                                    </div>
                                </div>


                                <!-- Judul -->
                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label">Judul Buku <span class="text-danger">*</span></label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" name="bkJudul" id="bkJudul"
                                            value="<?= isset($buku['bkJudul']) ? htmlspecialchars($buku['bkJudul']) : '' ?>"
                                            placeholder="Masukkan judul buku" required maxlength="250">
                                    </div>
                                </div>

                                <!-- Sub Judul -->
                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label">Sub Judul</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" name="bkSubJudul" id="bkSubJudul"
                                            value="<?= isset($buku['bkSubJudul']) ? htmlspecialchars($buku['bkSubJudul']) : '' ?>"
                                            placeholder="Masukkan sub judul" maxlength="250">
                                    </div>
                                </div>

                                <!-- Bahasa -->
                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label">Bahasa</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" name="bkBahasa" id="bkBahasa"
                                            value="<?= isset($buku['bkBahasa']) ? htmlspecialchars($buku['bkBahasa']) : '' ?>"
                                            placeholder="Masukkan bahasa" maxlength="20">
                                    </div>
                                </div>

                                <!-- Kode Klasifikasi - PENTING -->
                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label">Kode Klasifikasi</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" name="bkKodeKlasifiasi" id="bkKodeKlasifiasi"
                                            value="<?= isset($buku['bkKodeKlasifiasi']) ? htmlspecialchars($buku['bkKodeKlasifiasi']) : '' ?>"
                                            placeholder="Masukkan kode klasifikasi" maxlength="20">
                                    </div>
                                </div>

                                <!-- Kode Panggil -->
                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label">Kode Panggil</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" name="bkKodePanggil" id="bkKodePanggil"
                                            value="<?= isset($buku['bkKodePanggil']) ? htmlspecialchars($buku['bkKodePanggil']) : '' ?>"
                                            placeholder="Masukkan kode panggil" maxlength="20">
                                    </div>
                                </div>

                                <!-- ISBN 1 -->
                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label">ISBN 1</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" name="bkISBN1" id="bkISBN1"
                                            value="<?= isset($buku['bkISBN1']) ? htmlspecialchars($buku['bkISBN1']) : '' ?>"
                                            placeholder="Masukkan ISBN 1" maxlength="25">
                                    </div>
                                </div>

                                <!-- ISBN 2 -->
                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label">ISBN 2</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" name="bkISBN2" id="bkISBN2"
                                            value="<?= isset($buku['bkISBN2']) ? htmlspecialchars($buku['bkISBN2']) : '' ?>"
                                            placeholder="Masukkan ISBN 2" maxlength="25">
                                    </div>
                                </div>

                                <!-- Tahun Terbit -->
                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label">Tahun Terbit</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" name="bkTerbit" id="bkTerbit"
                                            value="<?= isset($buku['bkTerbit']) ? htmlspecialchars($buku['bkTerbit']) : '' ?>"
                                            placeholder="Masukkan tahun terbit" maxlength="4">
                                    </div>
                                </div>

                                <!-- Edisi -->
                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label">Edisi</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" name="bkEdisi" id="bkEdisi"
                                            value="<?= isset($buku['bkEdisi']) ? htmlspecialchars($buku['bkEdisi']) : '' ?>"
                                            placeholder="Masukkan edisi" maxlength="20">
                                    </div>
                                </div>

                                <!-- Halaman -->
                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label">Halaman</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" name="bkHalaman" id="bkHalaman"
                                            value="<?= isset($buku['bkHalaman']) ? htmlspecialchars($buku['bkHalaman']) : '' ?>"
                                            placeholder="Masukkan jumlah halaman" maxlength="10">
                                    </div>
                                </div>

                                <!-- Format -->
                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label">Format</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" name="bkFormat" id="bkFormat"
                                            value="<?= isset($buku['bkFormat']) ? htmlspecialchars($buku['bkFormat']) : '' ?>"
                                            placeholder="Masukkan format" maxlength="10">
                                    </div>
                                </div>

                                <!-- Penerbit -->
                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label">Penerbit</label>
                                    <div class="col-sm-9">
                                        <select class="form-control" name="bkPenerbit" id="bkPenerbit">
                                            <option value="">-- Pilih Penerbit --</option>
                                            <?php if (!empty($penerbit_list)): ?>
                                                <?php foreach ($penerbit_list as $penerbit): ?>
                                                    <option value="<?= $penerbit['pnbID'] ?>"
                                                        <?= (isset($buku['bkPenerbit']) && $buku['bkPenerbit'] == $penerbit['pnbID']) ? 'selected' : '' ?>>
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
                                            rows="4" placeholder="Masukkan sinopsis"><?= isset($buku['bkSinopsis']) ? htmlspecialchars($buku['bkSinopsis']) : '' ?></textarea>
                                    </div>
                                </div>

                                <!-- Topik -->
                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label">Topik</label>
                                    <div class="col-sm-9">
                                        <select class="form-control" name="bkTopik" id="bkTopik">
                                            <option value="">-- Pilih Topik --</option>
                                            <?php if (!empty($topik_list)): ?>
                                                <?php foreach ($topik_list as $topik): ?>
                                                    <option value="<?= $topik['topikID'] ?>"
                                                        <?= (isset($buku['bkTopik']) && $buku['bkTopik'] == $topik['topikID']) ? 'selected' : '' ?>>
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
                                            <i class="fas fa-save"></i> Update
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

</body>

</html>