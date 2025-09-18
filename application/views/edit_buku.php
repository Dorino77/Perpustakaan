<!-- application/views/edit_buku.php -->
<div id="content-wrapper" class="d-flex flex-column">

    <div id="content">

        <!-- Navbar -->
        <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
            <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                <i class="fa fa-bars"></i>
            </button>
            <ul class="navbar-nav ml-auto">
                <img src="<?= base_url('img/kanisius.png'); ?>" alt="Logo" height="40">
            </ul>
        </nav>

        <!-- Page Content -->
        <div class="container-fluid">
            <h3 class="mb-4">Edit Buku</h3>

            <?php if ($this->session->flashdata('pesan')): ?>
                <div class="alert <?= $this->session->flashdata('type'); ?>">
                    <?= $this->session->flashdata('pesan'); ?>
                </div>
            <?php endif; ?>

            <form action="<?= site_url('buku/update'); ?>" method="post" autocomplete="off" class="card shadow p-4">
                <!-- ID buku hidden -->
                <input type="hidden" name="idBuku" value="<?= htmlspecialchars($buku['idBuku'], ENT_QUOTES); ?>">

                <div class="form-group mb-3">
                    <label for="judulBuku">Judul Buku</label>
                    <input type="text" name="judulBuku" id="judulBuku" class="form-control"
                           value="<?= htmlspecialchars($buku['judulBuku'], ENT_QUOTES); ?>" required maxlength="255">
                </div>

                <div class="form-group mb-3">
                    <label for="pengarang">Pengarang</label>
                    <input type="text" name="pengarang" id="pengarang" class="form-control"
                           value="<?= htmlspecialchars($buku['pengarang'], ENT_QUOTES); ?>" required maxlength="255">
                </div>

                <div class="form-group mb-3">
                    <label for="penerbit">Penerbit</label>
                    <input type="text" name="penerbit" id="penerbit" class="form-control"
                           value="<?= htmlspecialchars($buku['penerbit'], ENT_QUOTES); ?>" required maxlength="255">
                </div>

                <div class="form-group mb-3">
                    <label for="thnTerbit">Tahun Terbit</label>
                    <input type="number" name="thnTerbit" id="thnTerbit" class="form-control"
                           value="<?= htmlspecialchars($buku['thnTerbit'], ENT_QUOTES); ?>" required min="1900" max="<?= date('Y'); ?>">
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan Perubahan
                    </button>
                    <a href="<?= site_url('menu'); ?>" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>

    </div>

    <!-- Footer -->
    <footer class="sticky-footer bg-white mt-4">
        <div class="container my-auto">
            <div class="copyright text-center my-auto">
                <span>© <?= date("Y"); ?> PT Kanisius.</span>
            </div>
        </div>
    </footer>

</div>
