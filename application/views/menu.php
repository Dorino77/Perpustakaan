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
        <h1 class="h3 mb-0 text-gray-800">Daftar Menu atau Tabel</h1>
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
            <table id="tabel" class="display nowrap" style="width:100%">
              <thead style="color: black;">
                <tr>
                  <th style="width:10px">No</th>
                  <th>Cover Buku</th>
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

<!-- Modal Detail Buku -->
<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="exampleModalLabel">
          <i class="fas fa-book"></i> Detail Buku
        </h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body">
        <!-- Loading Spinner -->
        <div id="loadingSpinner" style="text-align: center; display: none;">
          <div class="spinner-border text-primary" role="status">
            <span class="sr-only">Loading...</span>
          </div>
          <p class="mt-2">Mengambil data...</p>
        </div>

        <!-- Error Message -->
        <div id="errorMessage" class="alert alert-danger" style="display: none;">
          <i class="fas fa-exclamation-triangle"></i>
          <span id="errorText">Terjadi kesalahan saat memuat data.</span>
        </div>

        <!-- Book Detail Content -->
        <div id="bookDetail" style="display: none;">
          <table class="table table-bordered">
            <tr>
              <th style="width: 200px;">ID Buku</th>
              <td id="detailIdBuku"></td>
            </tr>
            <tr>
              <th>Judul Buku</th>
              <td id="detailJudulBuku"></td>
            </tr>
            <tr>
              <th>Pengarang</th>
              <td id="detailPengarang"></td>
            </tr>
            <tr>
              <th>Penerbit</th>
              <td id="detailPenerbit"></td>
            </tr>
            <tr>
              <th>Tahun Terbit</th>
              <td id="detailThnTerbit"></td>
            </tr>
            <tr>
              <th>Cover Buku</th>
              <td>
                <img id="detailCover" src="" alt="Cover Buku" class="img-thumbnail" style="max-height:200px; display:none;">
                <div id="noCover" style="display:none;">
                  <i class="fas fa-image"></i> Tidak ada cover
                </div>
              </td>
            </tr>
            <tr>
              <th>QR Code</th>
              <td id="detailQRCode"></td>
            </tr>
            <tr>
              <th>PDF Buku</th>
              <td id="detailPDFBuku">
                <div id="pdfButtons" style="display: none;">
                  <button id="viewPDFBtn" class="btn btn-success btn-sm mr-2" onclick="viewPDF();">
                    <i class="fas fa-file-pdf"></i> Lihat PDF
                  </button>
                  <button id="downloadPDFBtn" class="btn btn-primary btn-sm" onclick="downloadPDF();">
                    <i class="fas fa-download"></i> Unduh PDF
                  </button>
                </div>
                <div id="noPDF" style="display: none;">
                  <i class="fas fa-file"></i> Tidak ada PDF
                </div>
              </td>
            </tr>
          </table>

          <!-- Additional Fields -->
          <div id="additionalFields" style="display: none;">
            <table class="table table-bordered">
              <tr id="detailISBN" style="display: none;">
                <th style="width: 200px;">ISBN</th>
                <td id="detailISBNValue"></td>
              </tr>
            </table>
          </div>

          <!-- Description Field -->
          <div id="detailDeskripsi" style="display: none;">
            <h6><strong>Deskripsi:</strong></h6>
            <p id="detailDeskripsiText"></p>
          </div>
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
  // Variable global untuk menyimpan data PDF
  var currentPdfBlob = null;
  var currentPdfUrl = null;
  var currentBookTitle = '';

  $(document).ready(function() {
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

  // Event handler untuk tombol detail modal
  $(document).on('click', '[data-target="#myModal"]', function(e) {
    e.preventDefault();
    var idBuku = $(this).data('id');

    if (!idBuku) {
      alert('ID Buku tidak ditemukan!');
      return;
    }

    // Reset modal content
    resetModalContent();

    // Tampilkan loading
    $('#loadingSpinner').show();
    $('#bookDetail').hide();
    $('#errorMessage').hide();

    // AJAX call untuk mengambil detail buku
    $.ajax({
      url: "<?php echo base_url('Controller/getDetailBuku'); ?>",
      method: "GET",
      data: {
        idBuku: idBuku
      },
      dataType: "JSON",
      timeout: 10000,
      success: function(response) {
        console.log('Response:', response);
        $('#loadingSpinner').hide();

        if (response && response.status === 'success' && response.data) {
          var data = response.data;

          // Simpan judul buku untuk nama file
          currentBookTitle = data.judulBuku || 'Buku_' + idBuku;

          // Populate modal dengan data
          populateModalData(data, idBuku);

          // Load QR Code
          loadQRCode(idBuku);

          // Load PDF
          loadPDFData(idBuku);

          $('#bookDetail').fadeIn();
        } else {
          showError(response.message || 'Data buku tidak ditemukan atau format response tidak valid.');
        }
      },
      error: function(xhr, status, error) {
        console.error('AJAX Error:', status, error, xhr);
        $('#loadingSpinner').hide();
        showError(getErrorMessage(xhr, status));
      }
    });

    $('#myModal').modal('show');
  });

  // Function untuk reset modal content
  function resetModalContent() {
    // Reset PDF data
    currentPdfBlob = null;
    if (currentPdfUrl) {
      URL.revokeObjectURL(currentPdfUrl);
      currentPdfUrl = null;
    }

    // Reset UI elements
    $('#pdfButtons').hide();
    $('#noPDF').hide();
    $('#additionalFields').hide();
    $('#detailDeskripsi').hide();

    // Reset semua field detail
    $('#detailIdBuku, #detailJudulBuku, #detailPengarang, #detailPenerbit, #detailThnTerbit').text('');
    $('#detailCover').hide().attr('src', '');
    $('#noCover').hide();
    $('#detailQRCode').html('');
  }

  // Function untuk populate data modal (UPDATED)
  function populateModalData(data, idBuku) {
    $('#detailIdBuku').text(data.idBuku || idBuku);
    $('#detailJudulBuku').text(data.judulBuku || '-');
    $('#detailPengarang').text(data.pengarang || '-');
    $('#detailPenerbit').text(data.penerbit || '-');
    $('#detailThnTerbit').text(data.thnTerbit || '-');

    // Cover buku - Updated untuk handle base64
    if (data.cover_buku && data.cover_buku.trim() !== '') {
      // Check if it's base64 data or file path
      if (data.cover_buku.startsWith('/') || data.cover_buku.startsWith('./') || data.cover_buku.startsWith('uploads/')) {
        // It's a file path
        var coverUrl = "<?= base_url(); ?>" + data.cover_buku.replace('./', '');
        $('#detailCover').attr('src', coverUrl).show();
      } else {
        // It's base64 data
        $('#detailCover').attr('src', 'data:image/jpeg;base64,' + data.cover_buku).show();
      }
      $('#noCover').hide();
    } else {
      $('#detailCover').hide();
      $('#noCover').show();
    }

    // Field opsional
    var hasAdditionalFields = false;
    if (data.isbn && data.isbn.trim() !== '') {
      $('#detailISBNValue').text(data.isbn);
      $('#detailISBN').show();
      hasAdditionalFields = true;
    }

    if (data.deskripsi && data.deskripsi.trim() !== '') {
      $('#detailDeskripsiText').text(data.deskripsi);
      $('#detailDeskripsi').show();
    }

    if (hasAdditionalFields) {
      $('#additionalFields').show();
    }
  }

  // Function untuk load QR Code
  function loadQRCode(idBuku) {
    $.ajax({
      url: "<?php echo base_url('Controller/getQRCode'); ?>",
      method: "GET",
      data: {
        idBuku: idBuku
      },
      dataType: "JSON",
      timeout: 15000,
      success: function(qrResponse) {
        if (qrResponse && qrResponse.status === 'success' && qrResponse.qrcode) {
          var qrImage = '<img src="data:image/png;base64,' + qrResponse.qrcode + '" alt="QR Code" class="img-thumbnail" style="max-width: 200px; max-height: 200px;" />';
          qrImage += '<br><small class="text-muted mt-2">Scan untuk melihat detail buku</small>';
          $('#detailQRCode').html(qrImage);
        } else {
          $('#detailQRCode').html('<p class="text-danger"><i class="fas fa-exclamation-triangle"></i> Gagal memuat QR Code</p>');
        }
      },
      error: function(xhr, status, error) {
        $('#detailQRCode').html('<p class="text-warning"><i class="fas fa-exclamation-triangle"></i> Gagal memuat QR Code</p>');
      }
    });
  }

  // Function untuk load PDF data
  function loadPDFData(idBuku) {
    $.ajax({
      url: "<?php echo base_url('Controller/getPDFBuku'); ?>",
      method: "GET",
      data: {
        idBuku: idBuku
      },
      dataType: "JSON",
      timeout: 30000, // 30 detik untuk PDF yang besar
      success: function(pdfResponse) {
        console.log('PDF Response status:', pdfResponse.status);

        if (pdfResponse.status === 'success' && pdfResponse.pdf_buku) {
          try {
            // Convert base64 to blob dengan error handling
            var base64Data = pdfResponse.pdf_buku;

            // Hapus prefix data URL jika ada
            if (base64Data.includes(',')) {
              base64Data = base64Data.split(',')[1];
            }

            var binaryString = atob(base64Data);
            var bytes = new Uint8Array(binaryString.length);

            for (var i = 0; i < binaryString.length; i++) {
              bytes[i] = binaryString.charCodeAt(i);
            }

            currentPdfBlob = new Blob([bytes], {
              type: 'application/pdf'
            });

            // Buat URL object
            if (currentPdfUrl) {
              URL.revokeObjectURL(currentPdfUrl);
            }
            currentPdfUrl = URL.createObjectURL(currentPdfBlob);

            // Tampilkan tombol PDF
            $('#pdfButtons').show();
            $('#noPDF').hide();

            console.log('PDF berhasil diload, size:', currentPdfBlob.size, 'bytes');

          } catch (error) {
            console.error('Error processing PDF:', error);
            $('#pdfButtons').hide();
            $('#noPDF').show();
          }
        } else {
          console.log('No PDF data found');
          $('#pdfButtons').hide();
          $('#noPDF').show();
        }
      },
      error: function(xhr, status, error) {
        console.error('PDF AJAX Error:', status, error);
        $('#pdfButtons').hide();
        $('#noPDF').show();
      }
    });
  }

  // Function untuk melihat PDF
  function viewPDF() {
    if (currentPdfUrl) {
      window.open(currentPdfUrl, '_blank');
    } else {
      alert('PDF tidak tersedia atau sedang dimuat. Silakan coba lagi.');
    }
  }

  // Function untuk download PDF
  function downloadPDF() {
    if (currentPdfBlob && currentPdfUrl) {
      try {
        // Buat element anchor untuk download
        var link = document.createElement('a');
        link.href = currentPdfUrl;

        // Format nama file
        var fileName = sanitizeFileName(currentBookTitle) + '.pdf';
        link.download = fileName;

        // Trigger download
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);

        console.log('PDF downloaded as:', fileName);

      } catch (error) {
        console.error('Error downloading PDF:', error);
        alert('Terjadi kesalahan saat mengunduh PDF. Silakan coba lagi.');
      }
    } else {
      alert('PDF tidak tersedia atau sedang dimuat. Silakan coba lagi.');
    }
  }

  // Function untuk sanitize nama file
  function sanitizeFileName(fileName) {
    // Hapus karakter yang tidak diizinkan dalam nama file
    return fileName.replace(/[<>:"\/\\|?*\x00-\x1f]/g, '').substring(0, 100);
  }

  // Function untuk menampilkan error
  function showError(message) {
    $('#errorText').text(message);
    $('#errorMessage').show();
  }

  // Function untuk mendapatkan pesan error
  function getErrorMessage(xhr, status) {
    if (status === 'timeout') {
      return 'Koneksi timeout. Silakan coba lagi.';
    } else if (xhr.status === 404) {
      return 'Data tidak ditemukan atau URL tidak valid.';
    } else if (xhr.status === 500) {
      return 'Terjadi kesalahan server internal.';
    } else if (xhr.status === 0) {
      return 'Tidak dapat terhubung ke server. Periksa koneksi internet.';
    }
    return 'Terjadi kesalahan koneksi.';
  }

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
            console.log('Cover data length:', data[i].cover_buku ? data[i].cover_buku.length : 0);

            html += '<tr>';
            html += '<td>' + no + '</td>';

            // Cover Buku - FIXED untuk base64
            html += '<td style="text-align: center;">';
            if (data[i].cover_buku && data[i].cover_buku.trim() !== '') {
              console.log('Creating base64 image for item ' + i);
              // Format base64 image yang benar
              html += '<img src="data:image/jpeg;base64,' + data[i].cover_buku + '" ';
              html += 'alt="Cover ' + (data[i].judulBuku || 'Buku') + '" ';
              html += 'class="img-thumbnail" ';
              html += 'style="max-width: 80px; max-height: 100px; object-fit: cover; border: 1px solid #ddd; cursor: pointer;" ';
              html += 'onerror="console.error(\'Error loading base64 image for: ' + (data[i].judulBuku || 'Unknown') + '\'); this.style.display=\'none\'; this.nextElementSibling.style.display=\'block\';" ';
              html += 'onload="console.log(\'Successfully loaded image for: ' + (data[i].judulBuku || 'Unknown') + '\');" ';
              html += 'title="Klik untuk memperbesar">';

              // Fallback text jika gambar error
              html += '<div style="display:none; color:#dc3545; font-size:11px; padding:5px;">';
              html += '<i class="fas fa-exclamation-triangle"></i><br>Image Error';
              html += '</div>';
            } else {
              console.log('No cover data for item ' + i);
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

            // Aksi buttons
            html += '<td>';
            if (data[i].idBuku) {
              html += '<div class="btn-group" role="group">';

              // Detail button
              html += '<button type="button" class="btn btn-primary btn-sm shadow-sm mr-1" ';
              html += 'data-toggle="modal" data-target="#myModal" data-id="' + data[i].idBuku + '" ';
              html += 'title="Lihat Detail Buku">';
              html += '<i class="fas fa-eye"></i> Detail';
              html += '</button>';
              html += '</div>';
            }
            html += '</td>';

            html += '</tr>';
            no++;
          }
        } else {
          html += '<tr><td colspan="7" class="text-center text-muted">Tidak ada data buku</td></tr>';
          console.log('Data kosong atau tidak ada');
        }

        $("#tbody").html(html);
        console.log('Table updated successfully');
      },
      error: function(xhr, status, error) {
        console.error('AJAX Error:');
        console.error('Status:', status);
        console.error('Error:', error);
        console.error('Response Text:', xhr.responseText);

        $("#tbody").html('<tr><td colspan="7" class="text-center text-danger"><i class="fas fa-exclamation-triangle"></i> Error memuat data</td></tr>');
      }
    });
  }




  // Function untuk handle error gambar cover di tabel
  function handleCoverError(imgElement) {
    console.error('Error loading image:', imgElement.src);

    // Hide the broken image
    imgElement.style.display = 'none';

    // Show fallback
    var fallback = imgElement.nextElementSibling;
    if (fallback && fallback.classList.contains('cover-fallback')) {
      fallback.style.display = 'block';
    }
  }

  // Event handler untuk klik pada cover di tabel (opsional - untuk memperbesar)
  $(document).on('click', '.table-cover-img', function() {
    var bookId = $(this).data('book-id');
    if (bookId) {
      // Trigger modal detail
      $('[data-target="#myModal"][data-id="' + bookId + '"]').click();
    }
  });



  // Event handler untuk cleanup saat modal ditutup
  $('#myModal').on('hidden.bs.modal', function() {
    // Cleanup PDF URL untuk mencegah memory leak
    if (currentPdfUrl) {
      URL.revokeObjectURL(currentPdfUrl);
      currentPdfUrl = null;
    }
    currentPdfBlob = null;
    currentBookTitle = '';
  });

  // Error handler untuk gambar
  $(document).on('error', '#detailCover, #previewCover', function() {
    $(this).hide();
    if ($(this).attr('id') === 'detailCover') {
      $('#noCover').show();
    }
  });

  // Function untuk refresh table
  function refreshTable() {
    if ($.fn.DataTable.isDataTable('#tabel')) {
      $('#tabel').DataTable().destroy();
    }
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
          html += '<td>' + no + '</td>';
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