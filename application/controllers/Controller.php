    <?php
    defined('BASEPATH') or exit('No direct script access allowed');
    header('Access-Control-Allow-Origin: *');
    header("Access-Control-Allow-Methods: GET, POST, OPTIONS");

    class Controller extends CI_Controller
    {

        public function __construct()
        {
            parent::__construct();
            $this->load->library('form_validation');
            $this->load->helper('url');
            $this->load->helper('date');
            $this->load->model("Model");
        }


        public function login()
        {
            $this->Model->login();
        }

        public function logout()
        {
            $this->session->sess_destroy();
            redirect();
        }

        // http://localhost/perpustakaan/
        public function index()
        {
            $this->load->view('login');
        }

        // http://localhost/perpustakaan/menu
        public function menu()
        {
            $this->load->view('header');
            $this->load->view('menu');
        }

        public function formTambahBuku()
        {
            $this->load->view('header');
            $this->load->view('tambah_buku');
        }

        public function formUbahBuku()
        {
            $this->load->view('header');
            $this->load->view('ubah_buku');
        }

        // Method untuk menampilkan halaman hapus buku
        public function formHapusBuku()
        {
            $this->load->view('header');
            $this->load->view('hapus_buku');
        }

        public function formCetakLabel()
        {
            $this->load->view('header');
            $this->load->view('cetak_label');
        }

        // Method untuk menambahkan buku baru
        public function tambahBuku()
        {
            try {
                // Cek session login
                if (!isset($_SESSION["id_perpus"])) {
                    $this->session->set_flashdata('type', 'alert-danger');
                    $this->session->set_flashdata('pesan', '<strong>Error!</strong> Anda harus login terlebih dahulu');
                    redirect();
                    return;
                }

                // Validasi input dasar
                $this->form_validation->set_rules('judulBuku', 'Judul Buku', 'required|trim|max_length[255]');
                $this->form_validation->set_rules('pengarang', 'Pengarang', 'required|trim|max_length[255]');
                $this->form_validation->set_rules('penerbit', 'Penerbit', 'required|trim|max_length[255]');
                $this->form_validation->set_rules('thnTerbit', 'Tahun Terbit', 'required|numeric|greater_than_equal_to[1900]|less_than_equal_to[' . date('Y') . ']');

                if ($this->form_validation->run() == FALSE) {
                    $this->session->set_flashdata('type', 'alert-danger');
                    $this->session->set_flashdata('pesan', '<strong>Error!</strong> ' . validation_errors());
                    redirect('Controller/formTambahBuku');
                    return;
                }

                // Proses Cover Buku
                $coverBase64 = '';
                if (!empty($_FILES['cover_buku']['name'])) {
                    // Validasi file cover
                    if ($_FILES['cover_buku']['error'] === UPLOAD_ERR_OK) {
                        // Validasi ukuran (max 5MB)
                        if ($_FILES['cover_buku']['size'] <= 5 * 1024 * 1024) {
                            // Validasi tipe file
                            $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
                            $fileType = $_FILES['cover_buku']['type'];
                            $fileExt = strtolower(pathinfo($_FILES['cover_buku']['name'], PATHINFO_EXTENSION));

                            if (in_array($fileType, $allowedTypes) && in_array($fileExt, ['jpg', 'jpeg', 'png', 'gif'])) {
                                $coverFile = file_get_contents($_FILES['cover_buku']['tmp_name']);
                                if ($coverFile !== false) {
                                    $coverBase64 = base64_encode($coverFile);
                                }
                            } else {
                                $this->session->set_flashdata('type', 'alert-danger');
                                $this->session->set_flashdata('pesan', '<strong>Error!</strong> Cover harus berformat JPEG, PNG, atau GIF.');
                                redirect('Controller/formTambahBuku');
                                return;
                            }
                        } else {
                            $this->session->set_flashdata('type', 'alert-danger');
                            $this->session->set_flashdata('pesan', '<strong>Error!</strong> Ukuran cover maksimal 5MB.');
                            redirect('Controller/formTambahBuku');
                            return;
                        }
                    } else {
                        $this->session->set_flashdata('type', 'alert-danger');
                        $this->session->set_flashdata('pesan', '<strong>Error!</strong> Gagal upload cover buku.');
                        redirect('Controller/formTambahBuku');
                        return;
                    }
                }

                // Proses PDF Buku
                $pdfBase64 = '';
                if (!empty($_FILES['pdf_buku']['name'])) {
                    // Validasi file PDF
                    if ($_FILES['pdf_buku']['error'] === UPLOAD_ERR_OK) {
                        // Validasi ukuran (max 10MB)
                        if ($_FILES['pdf_buku']['size'] <= 10 * 1024 * 1024) {
                            // Validasi tipe file
                            $fileType = $_FILES['pdf_buku']['type'];
                            $fileExt = strtolower(pathinfo($_FILES['pdf_buku']['name'], PATHINFO_EXTENSION));

                            if ($fileType === 'application/pdf' && $fileExt === 'pdf') {
                                $pdfFile = file_get_contents($_FILES['pdf_buku']['tmp_name']);
                                if ($pdfFile !== false) {
                                    $pdfBase64 = base64_encode($pdfFile);
                                }
                            } else {
                                $this->session->set_flashdata('type', 'alert-danger');
                                $this->session->set_flashdata('pesan', '<strong>Error!</strong> File harus berformat PDF.');
                                redirect('Controller/formTambahBuku');
                                return;
                            }
                        } else {
                            $this->session->set_flashdata('type', 'alert-danger');
                            $this->session->set_flashdata('pesan', '<strong>Error!</strong> Ukuran PDF maksimal 10MB.');
                            redirect('Controller/formTambahBuku');
                            return;
                        }
                    } else {
                        $this->session->set_flashdata('type', 'alert-danger');
                        $this->session->set_flashdata('pesan', '<strong>Error!</strong> Gagal upload file PDF.');
                        redirect('Controller/formTambahBuku');
                        return;
                    }
                }

                // Persiapkan data untuk disimpan
                $data = array(
                    'judulBuku'  => $this->input->post('judulBuku', TRUE),
                    'pengarang'  => $this->input->post('pengarang', TRUE),
                    'penerbit'   => $this->input->post('penerbit', TRUE),
                    'thnTerbit'  => $this->input->post('thnTerbit', TRUE),
                    'cover_buku' => $coverBase64,
                    'pdf_buku'   => $pdfBase64
                );

                // Simpan ke database
                $result = $this->Model->tambahBuku($data);

                if ($result) {
                    $this->session->set_flashdata('type', 'alert-success');
                    $this->session->set_flashdata('pesan', '<strong>Sukses!</strong> Data buku berhasil ditambahkan.');
                    redirect('menu');
                } else {
                    $this->session->set_flashdata('type', 'alert-danger');
                    $this->session->set_flashdata('pesan', '<strong>Gagal!</strong> Data buku gagal ditambahkan ke database.');
                    redirect('formTambahBuku');
                }
            } catch (Exception $e) {
                log_message('error', 'Error in tambahBuku: ' . $e->getMessage());
                $this->session->set_flashdata('type', 'alert-danger');
                $this->session->set_flashdata('pesan', '<strong>Error!</strong> Terjadi kesalahan sistem: ' . $e->getMessage());
                redirect('formTambahBuku');
            }
        }


        // Tampilkan form edit buku
        public function formEditBuku($idBuku = null)
        {
            // Cek session login
            if (!isset($_SESSION["id_perpus"])) {
                $this->session->set_flashdata('type', 'alert-danger');
                $this->session->set_flashdata('pesan', '<strong>Error!</strong> Anda harus login terlebih dahulu');
                redirect();
                return;
            }

            if (!$idBuku || !is_numeric($idBuku)) {
                $this->session->set_flashdata('type', 'alert-danger');
                $this->session->set_flashdata('pesan', 'ID Buku tidak valid');
                redirect('menu');
                return;
            }

            $buku = $this->Model->getDetailBuku((int)$idBuku);
            if (!$buku) {
                $this->session->set_flashdata('type', 'alert-danger');
                $this->session->set_flashdata('pesan', 'Data buku tidak ditemukan');
                redirect('menu');
                return;
            }

            $data['buku'] = $buku;

            // Tambahkan header sebelum edit_buku
            $this->load->view('header');
            $this->load->view('edit_buku', $data);
        }


        // Proses update buku
        // Proses update buku
        public function updateBuku()
        {
            try {
                // Cek session login
                if (!isset($_SESSION["id_perpus"])) {
                    $this->session->set_flashdata('type', 'alert-danger');
                    $this->session->set_flashdata('pesan', '<strong>Error!</strong> Anda harus login terlebih dahulu');
                    redirect();
                    return;
                }

                $idBuku = $this->input->post('idBuku', TRUE);

                // Validasi input dasar
                $this->form_validation->set_rules('idBuku', 'ID Buku', 'required|integer');
                $this->form_validation->set_rules('judulBuku', 'Judul Buku', 'required|trim|max_length[255]');
                $this->form_validation->set_rules('pengarang', 'Pengarang', 'required|trim|max_length[255]');
                $this->form_validation->set_rules('penerbit', 'Penerbit', 'required|trim|max_length[255]');
                $this->form_validation->set_rules('thnTerbit', 'Tahun Terbit', 'required|numeric|greater_than_equal_to[1900]|less_than_equal_to[' . date('Y') . ']');

                if ($this->form_validation->run() == FALSE) {
                    $this->session->set_flashdata('type', 'alert-danger');
                    $this->session->set_flashdata('pesan', '<strong>Error!</strong> ' . validation_errors());
                    redirect('Controller/formEditBuku/' . $idBuku);
                    return;
                }

                // Cek apakah buku dengan ID tersebut ada
                $existingBook = $this->Model->getBukuById($idBuku);
                if (!$existingBook) {
                    $this->session->set_flashdata('type', 'alert-danger');
                    $this->session->set_flashdata('pesan', '<strong>Error!</strong> Data buku tidak ditemukan');
                    redirect('menu');
                    return;
                }

                // Persiapkan data dasar untuk update
                $data = array(
                    'judulBuku' => $this->input->post('judulBuku', TRUE),
                    'pengarang' => $this->input->post('pengarang', TRUE),
                    'penerbit'  => $this->input->post('penerbit', TRUE),
                    'thnTerbit' => $this->input->post('thnTerbit', TRUE)
                );

                // Proses Cover Buku (jika ada file baru)
                if (!empty($_FILES['cover_buku']['name'])) {
                    // Validasi file cover
                    if ($_FILES['cover_buku']['error'] === UPLOAD_ERR_OK) {
                        // Validasi ukuran (max 5MB)
                        if ($_FILES['cover_buku']['size'] <= 5 * 1024 * 1024) {
                            // Validasi tipe file
                            $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
                            $fileType = $_FILES['cover_buku']['type'];
                            $fileExt = strtolower(pathinfo($_FILES['cover_buku']['name'], PATHINFO_EXTENSION));

                            if (in_array($fileType, $allowedTypes) && in_array($fileExt, ['jpg', 'jpeg', 'png', 'gif'])) {
                                $coverFile = file_get_contents($_FILES['cover_buku']['tmp_name']);
                                if ($coverFile !== false) {
                                    $data['cover_buku'] = base64_encode($coverFile);
                                }
                            } else {
                                $this->session->set_flashdata('type', 'alert-danger');
                                $this->session->set_flashdata('pesan', '<strong>Error!</strong> Cover harus berformat JPEG, PNG, atau GIF.');
                                redirect('Controller/formEditBuku/' . $idBuku);
                                return;
                            }
                        } else {
                            $this->session->set_flashdata('type', 'alert-danger');
                            $this->session->set_flashdata('pesan', '<strong>Error!</strong> Ukuran cover maksimal 5MB.');
                            redirect('Controller/formEditBuku/' . $idBuku);
                            return;
                        }
                    } else {
                        $this->session->set_flashdata('type', 'alert-danger');
                        $this->session->set_flashdata('pesan', '<strong>Error!</strong> Gagal upload cover buku.');
                        redirect('Controller/formEditBuku/' . $idBuku);
                        return;
                    }
                }

                // Proses PDF Buku (jika ada file baru)
                if (!empty($_FILES['pdf_buku']['name'])) {
                    // Validasi file PDF
                    if ($_FILES['pdf_buku']['error'] === UPLOAD_ERR_OK) {
                        // Validasi ukuran (max 10MB)
                        if ($_FILES['pdf_buku']['size'] <= 10 * 1024 * 1024) {
                            // Validasi tipe file
                            $fileType = $_FILES['pdf_buku']['type'];
                            $fileExt = strtolower(pathinfo($_FILES['pdf_buku']['name'], PATHINFO_EXTENSION));

                            if ($fileType === 'application/pdf' && $fileExt === 'pdf') {
                                $pdfFile = file_get_contents($_FILES['pdf_buku']['tmp_name']);
                                if ($pdfFile !== false) {
                                    $data['pdf_buku'] = base64_encode($pdfFile);
                                }
                            } else {
                                $this->session->set_flashdata('type', 'alert-danger');
                                $this->session->set_flashdata('pesan', '<strong>Error!</strong> File harus berformat PDF.');
                                redirect('Controller/formEditBuku/' . $idBuku);
                                return;
                            }
                        } else {
                            $this->session->set_flashdata('type', 'alert-danger');
                            $this->session->set_flashdata('pesan', '<strong>Error!</strong> Ukuran PDF maksimal 10MB.');
                            redirect('Controller/formEditBuku/' . $idBuku);
                            return;
                        }
                    } else {
                        $this->session->set_flashdata('type', 'alert-danger');
                        $this->session->set_flashdata('pesan', '<strong>Error!</strong> Gagal upload file PDF.');
                        redirect('Controller/formEditBuku/' . $idBuku);
                        return;
                    }
                }

                // Update data ke database
                $result = $this->Model->updateBuku($idBuku, $data);

                if ($result) {
                    $this->session->set_flashdata('type', 'alert-success');
                    $this->session->set_flashdata('pesan', '<strong>Sukses!</strong> Data buku berhasil diperbarui.');
                    redirect('menu');
                } else {
                    $this->session->set_flashdata('type', 'alert-danger');
                    $this->session->set_flashdata('pesan', '<strong>Gagal!</strong> Data buku gagal diperbarui.');
                    redirect('Controller/formEditBuku/' . $idBuku);
                }
            } catch (Exception $e) {
                log_message('error', 'Error in updateBuku: ' . $e->getMessage());
                $this->session->set_flashdata('type', 'alert-danger');
                $this->session->set_flashdata('pesan', '<strong>Error!</strong> Terjadi kesalahan sistem: ' . $e->getMessage());
                redirect('Controller/formEditBuku/' . $idBuku);
            }
        }



        public function getQRCode($idBuku = null)
        {
            header('Content-Type: application/json');

            try {
                // Ambil idBuku dari parameter GET/POST jika belum ada
                if (empty($idBuku)) {
                    $idBuku = $this->input->get('idBuku', TRUE);
                    if (empty($idBuku)) {
                        $idBuku = $this->input->post('idBuku', TRUE);
                    }
                }

                // Validasi idBuku
                if (empty($idBuku) || !is_numeric($idBuku)) {
                    echo json_encode([
                        'status' => 'error',
                        'message' => 'ID Buku tidak valid'
                    ]);
                    return;
                }

                // Ambil data buku dari Model
                $buku = $this->Model->getBukuById($idBuku);
                if (!$buku) {
                    echo json_encode([
                        'status' => 'error',
                        'message' => 'Buku tidak ditemukan'
                    ]);
                    return;
                }

                // Generate QR Code (base64 image)
                $base64QRCode = $this->Model->generateQRCode($idBuku);

                if ($base64QRCode) {
                    echo json_encode([
                        'status' => 'success',
                        'message' => 'QR Code berhasil dibuat',
                        'qrcode' => $base64QRCode,   // base64 image
                        'data'   => [                // JSON detail buku
                            "id"        => $buku['idBuku'],
                            "judul"     => $buku['judulBuku'],
                            "pengarang" => $buku['pengarang'],
                            "penerbit"  => $buku['penerbit'],
                            "tahun"     => $buku['thnTerbit']
                        ]
                    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
                } else {
                    echo json_encode([
                        'status' => 'error',
                        'message' => 'Gagal membuat QR Code'
                    ]);
                }
            } catch (Exception $e) {
                log_message('error', 'Error generating QR Code: ' . $e->getMessage());
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Terjadi kesalahan sistem: ' . $e->getMessage()
                ]);
            }
        }



        public function getPDFBuku()
        {
            try {
                $idBuku = $this->input->get('idBuku', TRUE);

                // Ambil data buku berdasarkan ID
                $buku = $this->db->get_where('buku', ['idBuku' => $idBuku])->row_array();

                if ($buku && !empty($buku['pdf_buku'])) {
                    // Jika ada PDF, kirimkan dalam bentuk base64
                    echo json_encode(['status' => 'success', 'pdf_buku' => $buku['pdf_buku']]);
                } else {
                    echo json_encode(['status' => 'error', 'message' => 'PDF tidak ditemukan']);
                }
            } catch (Exception $e) {
                log_message('error', 'Error in getPDFBuku: ' . $e->getMessage());
                echo json_encode(['status' => 'error', 'message' => 'Terjadi kesalahan saat mengambil PDF']);
            }
        }

        // Method untuk menghapus buku via AJAX
        public function hapusBuku()
        {
            try {
                // Cek session login
                if (!isset($_SESSION["id_perpus"])) {
                    header('Content-Type: application/json');
                    echo json_encode(array(
                        'status' => 'error',
                        'message' => 'Anda harus login terlebih dahulu'
                    ));
                    return;
                }

                $idBuku = $this->input->post('idBuku', TRUE);

                if ($idBuku && is_numeric($idBuku)) {
                    // Cek apakah buku ada sebelum dihapus
                    $bukuExist = $this->Model->getBukuById($idBuku);

                    if ($bukuExist) {
                        $result = $this->Model->hapusBuku($idBuku);

                        if ($result) {
                            header('Content-Type: application/json');
                            echo json_encode(array(
                                'status' => 'success',
                                'message' => 'Buku "' . $bukuExist['judulBuku'] . '" berhasil dihapus'
                            ));
                        } else {
                            header('Content-Type: application/json');
                            echo json_encode(array(
                                'status' => 'error',
                                'message' => 'Gagal menghapus data buku. Silakan coba lagi'
                            ));
                        }
                    } else {
                        header('Content-Type: application/json');
                        echo json_encode(array(
                            'status' => 'error',
                            'message' => 'Data buku tidak ditemukan'
                        ));
                    }
                } else {
                    header('Content-Type: application/json');
                    echo json_encode(array(
                        'status' => 'error',
                        'message' => 'ID Buku tidak valid'
                    ));
                }
            } catch (Exception $e) {
                header('Content-Type: application/json');
                echo json_encode(array(
                    'status' => 'error',
                    'message' => 'Terjadi kesalahan sistem: ' . $e->getMessage()
                ));
            }
        }

        // Method untuk AJAX - ambil data buku
        // Method untuk AJAX - ambil data buku (UPDATED)
        // Method untuk AJAX - ambil data buku (DIPERBAIKI)
        public function contoh1()
        {
            try {
                // Pastikan query mengambil semua kolom termasuk cover_buku dan pdf_buku
                $this->db->select('idBuku, judulBuku, pengarang, penerbit, thnTerbit, cover_buku, pdf_buku');
                $this->db->from('buku');
                $this->db->order_by('idBuku', 'DESC'); // Urutkan dari yang terbaru
                $result = $this->db->get();

                if ($result && $result->num_rows() > 0) {
                    $data = array();
                    foreach ($result->result() as $row) {

                        // Debug log untuk setiap buku
                        log_message('debug', 'Processing book ID: ' . $row->idBuku .
                            ', Cover length: ' . (isset($row->cover_buku) ? strlen($row->cover_buku) : 'NULL'));

                        // Process cover - handle base64 data
                        $cover_data = '';
                        if (isset($row->cover_buku) && !empty($row->cover_buku) && $row->cover_buku !== null) {
                            $cover_raw = $row->cover_buku;

                            // Cek apakah ini base64 valid
                            if (base64_decode($cover_raw, true) !== false && strlen($cover_raw) > 50) {
                                // It's valid base64, use it directly
                                $cover_data = $cover_raw;
                            } else if (file_exists($cover_raw)) {
                                // It might be a file path, convert to base64
                                $imageData = file_get_contents($cover_raw);
                                if ($imageData !== false) {
                                    $cover_data = base64_encode($imageData);
                                }
                            }
                        }

                        // Process PDF indicator
                        $has_pdf = false;
                        if (isset($row->pdf_buku) && !empty($row->pdf_buku) && $row->pdf_buku !== null) {
                            $has_pdf = true;
                        }

                        $data[] = array(
                            'idBuku'     => $row->idBuku ?? '',
                            'judulBuku'  => $row->judulBuku ?? '',
                            'pengarang'  => $row->pengarang ?? '',
                            'penerbit'   => $row->penerbit ?? '',
                            'thnTerbit'  => $row->thnTerbit ?? '',
                            'cover_buku' => $cover_data,        // base64 data atau kosong
                            'has_pdf'    => $has_pdf
                        );
                    }

                    // Debug log total
                    log_message('debug', 'Total books with cover: ' .
                        count(array_filter($data, function ($item) {
                            return !empty($item['cover_buku']);
                        })));

                    $this->output
                        ->set_content_type('application/json')
                        ->set_output(json_encode($data, JSON_UNESCAPED_UNICODE));
                } else {
                    log_message('debug', 'No books found in database');
                    $this->output
                        ->set_content_type('application/json')
                        ->set_output(json_encode([]));
                }
            } catch (Exception $e) {
                log_message('error', 'Error in contoh1: ' . $e->getMessage());
                $this->output
                    ->set_content_type('application/json')
                    ->set_output(json_encode(['error' => $e->getMessage()]));
            }
        }


        // Method untuk mengambil detail buku via AJAX (tidak digunakan lagi karena modal detail dihapus)
        public function getDetailBuku()
        {
            try {
                $idBuku = $this->input->get('idBuku', TRUE);

                if ($idBuku) {
                    $result = $this->Model->getDetailBuku($idBuku);

                    if ($result) {
                        header('Content-Type: application/json');
                        echo json_encode(array(
                            'status' => 'success',
                            'data' => $result
                        ));
                    } else {
                        header('Content-Type: application/json');
                        echo json_encode(array(
                            'status' => 'error',
                            'message' => 'Data tidak ditemukan'
                        ));
                    }
                } else {
                    header('Content-Type: application/json');
                    echo json_encode(array(
                        'status' => 'error',
                        'message' => 'ID Buku tidak valid'
                    ));
                }
            } catch (Exception $e) {
                header('Content-Type: application/json');
                echo json_encode(array(
                    'status' => 'error',
                    'message' => $e->getMessage()
                ));
            }
        }

        public function peminjaman()
        {
            $tanggalAwal  = $this->input->post('tanggalAwal');
            $tanggalAkhir = $this->input->post('tanggalAkhir');

            $this->db->select('p.id_pinjam, m.id_member, m.nama_member, b.idBuku, b.judulBuku, 
                        p.tglPinjam, p.tglKembali, p.status');
            $this->db->from('peminjaman p');
            $this->db->join('member m', 'm.id_member = p.id_member', 'left');
            $this->db->join('buku b', 'b.idBuku = p.id_buku', 'left');

            // Jika ada filter tanggal
            if (!empty($tanggalAwal) && !empty($tanggalAkhir)) {
                $this->db->where('p.tglPinjam >=', $tanggalAwal . " 00:00:00");
                $this->db->where('p.tglPinjam <=', $tanggalAkhir . " 23:59:59");
            }

            $query = $this->db->get();

            // Jika request dari AJAX (filter)
            if ($this->input->is_ajax_request()) {
                $output = '';
                foreach ($query->result() as $row) {
                    $output .= "
                    <tr>
                        <td>{$row->id_pinjam}</td>
                        <td>{$row->nama_member}</td>
                        <td>{$row->judulBuku}</td>
                        <td>{$row->tglPinjam}</td>
                        <td>{$row->tglKembali}</td>
                        <td>{$row->status}</td>
                    </tr>
                ";
                }
                echo $output;
                return;
            }

            // Jika bukan AJAX (halaman utama)
            $data['peminjam'] = $query->result();
            $this->load->view('header');
            $this->load->view('daftar_peminjam', $data);
        }


        public function printLabels()
        {
            // Cek apakah user sudah login
            if (!isset($_SESSION["id_perpus"])) {
                $this->session->set_flashdata('type', 'alert-danger');
                $this->session->set_flashdata('pesan', '<strong>Error!</strong> Anda harus login terlebih dahulu');
                redirect();
                return;
            }

            // Ambil data buku yang dipilih dari POST
            $selected_books_json = $this->input->post('selected_books');

            if (!$selected_books_json) {
                $this->session->set_flashdata('type', 'alert-danger');
                $this->session->set_flashdata('pesan', '<strong>Error!</strong> Tidak ada data buku yang dipilih');
                redirect('Controller/formCetakLabel');
                return;
            }

            $selected_books = json_decode($selected_books_json, true);

            if (empty($selected_books) || !is_array($selected_books)) {
                $this->session->set_flashdata('type', 'alert-danger');
                $this->session->set_flashdata('pesan', '<strong>Error!</strong> Data buku tidak valid');
                redirect('Controller/formCetakLabel');
                return;
            }

            // Ambil data lengkap buku dari database berdasarkan ID
            $book_ids = array_column($selected_books, 'id');
            $books_data = $this->getBooksForLabels($book_ids);

            if (empty($books_data)) {
                $this->session->set_flashdata('type', 'alert-danger');
                $this->session->set_flashdata('pesan', '<strong>Error!</strong> Data buku tidak ditemukan di database');
                redirect('Controller/formCetakLabel');
                return;
            }

            // Load view untuk cetak label (tanpa header)
            $data['books'] = $books_data;
            $this->load->view('print_labels', $data);
        }

        private function getBooksForLabels($book_ids)
        {
            try {
                // Validasi input
                if (empty($book_ids) || !is_array($book_ids)) {
                    return array();
                }

                // Sanitize book IDs
                $clean_ids = array_map('intval', $book_ids);
                $clean_ids = array_filter($clean_ids, function ($id) {
                    return $id > 0;
                });

                if (empty($clean_ids)) {
                    return array();
                }

                // Query untuk mengambil data buku lengkap
                $this->db->select('
            idBuku,
            judulBuku,
            pengarang,
            penerbit,
            thnTerbit
        ');
                $this->db->from('buku');
                $this->db->where_in('idBuku', $clean_ids);
                $this->db->order_by('judulBuku', 'ASC');

                $query = $this->db->get();

                if ($query && $query->num_rows() > 0) {
                    return $query->result_array();
                }

                return array();
            } catch (Exception $e) {
                log_message('error', 'Error in getBooksForLabels: ' . $e->getMessage());
                return array();
            }
        }
    }
