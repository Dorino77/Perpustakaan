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
            <!-- Page Heading -->
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-gray-800">Dashboard Perpustakaan</h1>
            </div>

            <!-- Content Row - Statistik Cards -->
            <div class="row">
                <!-- Card Buku -->
                <div class="col-xl-4 col-md-6 mb-4">
                    <a href="<?= base_url('buku') ?>" style="text-decoration: none;">
                        <div class="card border-left-primary shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                            Total Buku
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800" id="totalBuku">
                                            <div class="spinner-border spinner-border-sm text-primary" role="status">
                                                <span class="sr-only">Loading...</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-book fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Card Topik -->
                <div class="col-xl-4 col-md-6 mb-4">
                    <a href="<?= base_url('topik') ?>" style="text-decoration: none;">
                        <div class="card border-left-success shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                            Total Topik
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800" id="totalTopik">
                                            <div class="spinner-border spinner-border-sm text-success" role="status">
                                                <span class="sr-only">Loading...</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-tags fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Card Penerbit -->
                <div class="col-xl-4 col-md-6 mb-4">
                    <a href="<?= base_url('penerbit') ?>" style="text-decoration: none;">
                        <div class="card border-left-info shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                            Total Penerbit
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800" id="totalPenerbit">
                                            <div class="spinner-border spinner-border-sm text-info" role="status">
                                                <span class="sr-only">Loading...</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-building fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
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

<!-- JavaScript Libraries -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
    $(document).ready(function() {
        // Load statistik dashboard
        loadDashboardStats();
    });

    function loadDashboardStats() {
        // AJAX untuk mengambil statistik
        $.ajax({
            url: "<?php echo base_url('Controller/getDashboardStats'); ?>",
            method: "GET",
            dataType: "json",
            timeout: 10000,
            success: function(response) {
                console.log('Dashboard stats response:', response);

                if (response && response.status === 'success') {
                    // Update Total Buku
                    $('#totalBuku').html(response.data.totalBuku || 0);

                    // Update Total Topik
                    $('#totalTopik').html(response.data.totalTopik || 0);

                    // Update Total Penerbit
                    $('#totalPenerbit').html(response.data.totalPenerbit || 0);
                } else {
                    // Tampilkan error
                    $('#totalBuku').html('<span class="text-danger">Error</span>');
                    $('#totalTopik').html('<span class="text-danger">Error</span>');
                    $('#totalPenerbit').html('<span class="text-danger">Error</span>');

                    console.error('Error loading dashboard stats:', response.message);
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', status, error);

                // Tampilkan error message
                $('#totalBuku').html('<span class="text-danger">Error</span>');
                $('#totalTopik').html('<span class="text-danger">Error</span>');
                $('#totalPenerbit').html('<span class="text-danger">Error</span>');
            }
        });
    }

    // Refresh data setiap 5 menit
    setInterval(function() {
        loadDashboardStats();
    }, 300000); // 300000 ms = 5 menit
</script>

</body>

</html>