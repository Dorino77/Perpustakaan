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
        <!-- untuk daftar menu dst, cek header.php-->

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
                            <i class="fas fa-trash"></i> Hapus Buku 
                        </h1>
                    </div>
                    
                    <div class="form-group row">
                        <div class="col-sm-12">
                            <?php if(isset($_SESSION["pesan"])){ ?>
                            <div class="alert <?= $_SESSION['type']?> alert-dismissible">
                                <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                                <?= $_SESSION['pesan']?>

                            </div>
                            <?php unset($_SESSION['pesan']); } ?>
                        </div>
                    </div>
                   <!-- Sudah Login -->
                   <?php if(isset($_SESSION["id_perpus"])){ ?> 
                    <div class="row">
                        <div class="col">
                            <table id="tabel" class="display nowrap" style="width:100%">
                                <thead style="color: black;">
                                    <tr>
                                        <th style="width:10px">No</th>
                                        <th>Nama Buku</th>
                                        <th>Pengarang</th>
                                        <th>Penerbit</th>
                                        <th>Tahun Terbit</th>
                                        <th>Aksi</th>
                                        
                                    </tr>
                                </thead>
                                <tbody id="tbody" name="tbody" style="color: black;">
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <br>
                    <!-- Belum Login -->
                  <?php }else{ ?>  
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

    </div>

    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Modal Konfirmasi Hapus -->
    <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="deleteModalLabel">
                        <i class="fas fa-exclamation-triangle"></i> Konfirmasi Hapus
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="text-center">
                        <i class="fas fa-exclamation-triangle fa-3x text-danger mb-3"></i>
                        <h5>Apakah Anda yakin ingin menghapus buku ini?</h5>
                        <p class="mb-3" id="bookToDelete">Judul buku akan ditampilkan di sini</p>
                        <p class="text-muted small">Data yang sudah dihapus tidak dapat dikembalikan!</p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fas fa-times"></i> Batal
                    </button>
                    <button type="button" class="btn btn-danger" id="confirmDelete">
                        <i class="fas fa-trash"></i> Hapus Buku
                    </button>
                </div>
            </div>
        </div>
    </div>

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
    
    <!-- SweetAlert2 untuk notifikasi yang lebih baik (opsional) -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
        // gunakan Javascript dan jQuery
        var currentIdBuku = null; // Variable untuk menyimpan ID buku yang akan dihapus
		
        $(document).ready(function() { // jika halaman web selesai diload, maka jalankan script ini
            $('#menuMenu').trigger('click');
            
            getContoh1();
            
            $('#tabel').DataTable({
                "scrollX": true,
                "select": true,
                "bSort": false,
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json"
                }
            });
        });
        
        // Event handler untuk tombol hapus
        $(document).on('click', '.btn-delete', function(){
            currentIdBuku = $(this).data('id');
            var judulBuku = $(this).data('judul');
            
            $('#bookToDelete').html('<strong>' + judulBuku + '</strong>');
            $('#deleteModal').modal('show');
        });
        
        // Event handler untuk konfirmasi hapus
        $('#confirmDelete').on('click', function(){
            if(currentIdBuku) {
                hapusBuku(currentIdBuku);
            }
        });
        
        // menggunakan AJAX untuk membuat tabel dari data tabel
        // AJAX (View) -> Controller -> Model -> dapat hasil
        function getContoh1(){
            var html = '';
            var no = 1;
            
            $.ajax({
                url: "<?php echo base_url('Controller/contoh1'); ?>", // Sesuaikan dengan controller Anda
                method: "GET",
                dataType: "JSON",
                async : false,
                success: function(data) {
                    for (var i = 0; i < data.length; i++) {
                        
                        html += '<tr>';
                        html += '<td>'+no+'</td>'; // nomor urut
                        html += '<td>'+ data[i].judulBuku +'</td>'; // kolom judul
                        html += '<td>'+ data[i].pengarang +'</td>';// kolom pengarang
                        html += '<td>'+ data[i].penerbit +'</td>';// kolom penerbit
                        html += '<td>'+ data[i].thnTerbit +'</td>';// kolom tahun

                        // Kolom tombol dengan styling yang lebih baik
                        html += '<td>';
                        html += '<div class="btn-group" role="group">';
                        html += '<button type="button" class="btn btn-danger btn-sm shadow-sm btn-delete" data-id="'+ data[i].idBuku +'" data-judul="'+ data[i].judulBuku +'" title="Hapus Buku">';
                        html += '<i class="fas fa-trash"></i> Hapus';
                        html += '</button>';
                        html += '</div>';
                        html += '</td>';

                        html += '</tr>';

                        no++;
                    }
                    $("#tbody").html(html);
                    $.fn.dataTable.tables({api: true}).columns.adjust();
                },
                error: function(xhr, status, error) {
                    console.error('Error loading data:', error);
                    $("#tbody").html('<tr><td colspan="6" class="text-center text-danger">Gagal memuat data</td></tr>');
                }
            });
        }

        // Function untuk hapus buku via AJAX
        function hapusBuku(idBuku) {
            // Tampilkan loading pada tombol
            $('#confirmDelete').html('<i class="fas fa-spinner fa-spin"></i> Menghapus...').prop('disabled', true);
            
            $.ajax({
                url: "<?php echo base_url('Controller/hapusBuku'); ?>",
                method: "POST",
                data: {
                    idBuku: idBuku
                },
                dataType: "JSON",
                success: function(response) {
                    $('#confirmDelete').html('<i class="fas fa-trash"></i> Hapus Buku').prop('disabled', false);
                    $('#deleteModal').modal('hide');
                    
                    if(response.status === 'success') {
                        // Tampilkan notifikasi sukses
                        Swal.fire({
                            title: 'Berhasil!',
                            text: response.message,
                            icon: 'success',
                            timer: 2000,
                            showConfirmButton: false
                        });
                        
                        // Refresh tabel
                        refreshTable();
                    } else {
                        // Tampilkan notifikasi error
                        Swal.fire({
                            title: 'Gagal!',
                            text: response.message,
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    }
                },
                error: function(xhr, status, error) {
                    $('#confirmDelete').html('<i class="fas fa-trash"></i> Hapus Buku').prop('disabled', false);
                    $('#deleteModal').modal('hide');
                    
                    var errorMessage = 'Terjadi kesalahan saat menghapus data.';
                    if(xhr.status === 404) {
                        errorMessage = 'Data tidak ditemukan.';
                    } else if(xhr.status === 500) {
                        errorMessage = 'Terjadi kesalahan server.';
                    }
                    
                    Swal.fire({
                        title: 'Error!',
                        text: errorMessage,
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                }
            });
        }
		
        // kalau butuh input dari user
        function getContoh2(){
            var test = 'test';
            // var test = $('#nama_input_id').val();

            var url = "<?php echo base_url('Controller/contoh2?'); ?>"; // Perbaiki URL controller
            var urlBaru = url + "inputAjax="+test;

            var html = '';
            var no = 1;
			
            $.ajax({
                url: urlBaru,
                method: "POST",
                dataType: "JSON",
                async : false,
                success: function(data) {
                    for (var i = 0; i < data.length; i++) {
                        
                        html += '<tr>';
                        html += '<td>'+no+'</td>';
                        html += '<td></td>';
                        html += '<td></td>';
                        html += '<td></td>';
                        html += '</tr>';

                        no++;
                    }
                    $("#tbody").html(html);
                    $.fn.dataTable.tables({api: true}).columns.adjust();
                },
                error: function(xhr, status, error) {
                    console.error('Error in getContoh2:', error);
                }
            });
        }
        
        // Helper function untuk format angka
        function number_format(number) {
            return new Intl.NumberFormat('id-ID').format(number);
        }
        
        // Function untuk refresh data tabel
        function refreshTable() {
            $('#tabel').DataTable().destroy();
            getContoh1();
            $('#tabel').DataTable({
                "scrollX": true,
                "select": true,
                "bSort": false,
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json"
                }
            });
        }
    </script>

</body>

</html>