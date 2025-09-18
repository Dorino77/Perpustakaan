    <?php
    defined('BASEPATH') OR exit('No direct script access allowed');

    // Cek session login
    if (!isset($_SESSION["id_perpus"])) {
        $this->session->set_flashdata('type', 'alert-danger');
        $this->session->set_flashdata('pesan', '<strong>Error!</strong> Anda harus login terlebih dahulu');
        redirect();
        exit;
    }

    ?>


    <div class="container-fluid">
        <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                        <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                            <i class="fa fa-bars"></i>
                        </button>

                        <ul class="navbar-nav ml-auto">
                            <img src="img/kanisius.png">
                        </ul>
                    </nav>

        <!-- Page Heading -->
        <h1 class="h3 mb-4 text-gray-800">Daftar Peminjaman</h1>

        <!-- Filter tanggal -->
        <form method="POST" id="filterForm">
            <div class="row mb-3">
                <div class="col-md-3">
                    <label>Dari Tanggal</label>
                    <input type="date" id="tanggalAwal" name="tanggalAwal" class="form-control" 
                        value="<?= isset($tanggalAwal) ? $tanggalAwal : '' ?>">
                </div>
                <div class="col-md-3">
                    <label>Sampai Tanggal</label>
                    <input type="date" id="tanggalAkhir" name="tanggalAkhir" class="form-control" 
                        value="<?= isset($tanggalAkhir) ? $tanggalAkhir : '' ?>">
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" id="btnFilter" class="btn btn-primary me-2">Filter</button>
                    <button type="reset" class="btn btn-secondary" 
                            onclick="window.location.href='<?= base_url('peminjaman')?>'">Reset</button>
                </div>
            </div>
        </form>

        <!-- Tabel -->
       <div class="card shadow mb-4">
    <div class="card-body">
        <div class="table-responsive">
            <table id="tabel" class="table table-bordered" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>ID Pinjam</th>
                        <th>Nama Peminjam</th>
                        <th>Judul Buku</th>
                        <th>Tanggal Pinjam</th>
                        <th>Tanggal Kembali</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody id="tabelData">
                    <?php foreach ($peminjam as $row): ?>
                        <tr>
                            <td><?= $row->id_pinjam ?></td>
                            <td><?= $row->nama_member ?></td> <!-- Menggunakan nama_member -->
                            <td><?= $row->judulBuku ?></td>
                            <td><?= $row->tglPinjam ?></td>
                            <td><?= $row->tglKembali ?></td>
                            <td>
                                <?php
                                $statusClass = '';
                                switch(strtolower($row->status)) {
                                    case 'dikembalikan':
                                        $statusClass = 'badge bg-success';
                                        break;
                                    case 'dipinjam':
                                        $statusClass = 'badge bg-warning';
                                        break;
                                    case 'terlambat':
                                        $statusClass = 'badge bg-danger';
                                        break;
                                    default:
                                        $statusClass = 'badge bg-secondary';
                                }
                                ?>
                                <span class="<?= $statusClass ?>"><?= $row->status ?></span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>


    <!-- jQuery and DataTables Scripts -->
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script>
        // Initialize DataTable
        var table = $('#tabel').DataTable();

        // Handle filter form submit (AJAX)
        $('#filterForm').submit(function(e) {
            e.preventDefault();

            var tanggalAwal = $('#tanggalAwal').val();
            var tanggalAkhir = $('#tanggalAkhir').val();

            if ($.fn.dataTable.isDataTable('#tabel')) {
                $('#tabel').DataTable().destroy();
            }

            $.ajax({
                url: "<?= base_url('peminjaman')?>",
                type: "POST",
                data: { 
                    tanggalAwal: tanggalAwal, 
                    tanggalAkhir: tanggalAkhir 
                },
                success: function(response) {
                    $('#tabelData').html(response);

                    $('#tabel').DataTable({
                        "processing": true,
                        "serverSide": false,
                        "paging": true,
                        "searching": true,
                        "order": [[0, 'desc']]
                    });
                }
            });
        });

        // Reset filter
        $('button[type="reset"]').click(function() {
            $('#tanggalAwal').val('');
            $('#tanggalAkhir').val('');
            location.href = "<?= base_url('peminjaman')?>";
        });
    </script>
