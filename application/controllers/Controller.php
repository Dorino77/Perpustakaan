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

        // Method untuk menambahkan buku baru
        public function tambahBuku()
        {
            // Cek session login
            if (!isset($_SESSION["id_perpus"])) {
                $this->session->set_flashdata('type', 'alert-danger');
                $this->session->set_flashdata('pesan', '<strong>Error!</strong> Anda harus login terlebih dahulu');
                redirect();
                exit;
            }

            // Validasi form menggunakan CodeIgniter form validation
            $this->form_validation->set_rules('judulBuku', 'Judul Buku', 'required|trim|max_length[255]');
            $this->form_validation->set_rules('pengarang', 'Pengarang', 'required|trim|max_length[255]');
            $this->form_validation->set_rules('penerbit', 'Penerbit', 'required|trim|max_length[255]');
            $this->form_validation->set_rules('thnTerbit', 'Tahun Terbit', 'required|numeric|greater_than_equal_to[1900]|less_than_equal_to[' . date('Y') . ']');

            if ($this->form_validation->run() == FALSE) {
                // Jika validasi gagal, kembali ke form dengan error
                $this->session->set_flashdata('type', 'alert-danger');
                $this->session->set_flashdata('pesan', '<strong>Error!</strong> ' . validation_errors());
                $this->load->view('tambah');
            } else {
                $config['upload_path']   = './uploads/cover/';  // folder penyimpanan
                $config['allowed_types'] = 'jpg|jpeg|png';
                $config['max_size']      = 2048; // 2MB
                $config['file_name']     = time() . '_cover';

                if (!is_dir($config['upload_path'])) {
                    mkdir($config['upload_path'], 0777, TRUE);
                }

                $this->load->library('upload', $config);

                $coverFile = "";
                if (!$this->upload->do_upload('cover_buku')) {
                    $this->session->set_flashdata('type', 'alert-danger');
                    $this->session->set_flashdata('pesan', '<strong>Gagal!</strong> Upload cover gagal: ' . $this->upload->display_errors());
                    redirect('Controller/formTambahBuku');
                    return;
                } else {
                    $uploadData = $this->upload->data();
                    $coverFile = 'uploads/cover/' . $uploadData['file_name']; // path ke DB
                }

                // Handle file PDF
                $pdfBase64 = '';
                if (!empty($_FILES['pdf_buku']['name'])) {
                    $pdfFile = file_get_contents($_FILES['pdf_buku']['tmp_name']);
                    $pdfBase64 = base64_encode($pdfFile);  // Mengubah file PDF menjadi base64
                }

                $data = array(
                    'judulBuku'  => $this->input->post('judulBuku', TRUE),
                    'pengarang'  => $this->input->post('pengarang', TRUE),
                    'penerbit'   => $this->input->post('penerbit', TRUE),
                    'thnTerbit'  => $this->input->post('thnTerbit', TRUE),
                    'cover_buku' => $coverFile,
                    'pdf_buku'   => $pdfBase64  // Menyimpan PDF dalam bentuk base64
                );

                $result = $this->Model->tambahBuku($data);

                if ($result) {
                    $this->session->set_flashdata('type', 'alert-success');
                    $this->session->set_flashdata('pesan', '<strong>Sukses!</strong> Data buku berhasil ditambahkan.');
                    redirect('menu');
                } else {
                    $this->session->set_flashdata('type', 'alert-danger');
                    $this->session->set_flashdata('pesan', '<strong>Gagal!</strong> Data buku gagal ditambahkan.');
                    redirect('Controller/formTambahBuku');
                }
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
        public function updateBuku()
        {
            // Cek session login
            if (!isset($_SESSION["id_perpus"])) {
                $this->session->set_flashdata('type', 'alert-danger');
                $this->session->set_flashdata('pesan', '<strong>Error!</strong> Anda harus login terlebih dahulu');
                redirect();
                return;
            }

            // Ambil ID dari POST
            $idBuku = $this->input->post('idBuku', TRUE);

            // Validasi form
            $this->form_validation->set_rules('idBuku', 'ID Buku', 'required|integer');
            $this->form_validation->set_rules('judulBuku', 'Judul Buku', 'required|trim|max_length[255]');
            $this->form_validation->set_rules('pengarang', 'Pengarang', 'required|trim|max_length[255]');
            $this->form_validation->set_rules('penerbit', 'Penerbit', 'required|trim|max_length[255]');
            $this->form_validation->set_rules(
                'thnTerbit',
                'Tahun Terbit',
                'required|numeric|greater_than_equal_to[1900]|less_than_equal_to[' . date('Y') . ']'
            );

            if ($this->form_validation->run() == FALSE) {
                $this->session->set_flashdata('type', 'alert-danger');
                $this->session->set_flashdata('pesan', '<strong>Error!</strong> ' . validation_errors());
                redirect('buku/' . $idBuku . '/edit');
                return;
            }

            // Siapkan data dasar (tanpa cover dulu)
            $data = array(
                'judulBuku' => $this->input->post('judulBuku', TRUE),
                'pengarang' => $this->input->post('pengarang', TRUE),
                'penerbit'  => $this->input->post('penerbit', TRUE),
                'thnTerbit' => $this->input->post('thnTerbit', TRUE)
            );

            // Handle Cover Image Upload (optional)
            $coverLama = '';
            $coverFile = '';
            if ($_FILES['cover_buku']['name']) {
                $config['upload_path']   = './uploads/cover/';
                $config['allowed_types'] = 'jpg|jpeg|png';
                $config['max_size']      = 2048; // 2MB
                $config['file_name']     = time() . '_cover_' . $idBuku;
                $this->load->library('upload', $config);

                if (!$this->upload->do_upload('cover_buku')) {
                    $this->session->set_flashdata('type', 'alert-danger');
                    $this->session->set_flashdata('pesan', '<strong>Gagal!</strong> Upload cover gagal: ' . $this->upload->display_errors());
                    redirect('buku/' . $idBuku . '/edit');
                    return;
                } else {
                    $uploadData = $this->upload->data();
                    $coverFile = 'uploads/cover/' . $uploadData['file_name'];
                }
            } else {
                // Jika cover tidak diubah, gunakan cover lama
                $coverFile = $coverLama;
            }

            // Handle PDF File Upload (optional)
            $pdfBase64 = '';
            if ($_FILES['pdf_buku']['name']) {
                $pdfFile = file_get_contents($_FILES['pdf_buku']['tmp_name']);
                $pdfBase64 = base64_encode($pdfFile);
            }

            // Perbarui data buku
            $data['cover_buku'] = $coverFile;
            $data['pdf_buku'] = $pdfBase64;

            $result = $this->Model->updateBuku($idBuku, $data);

            if ($result) {
                $this->session->set_flashdata('type', 'alert-success');
                $this->session->set_flashdata('pesan', '<strong>Sukses!</strong> Data buku berhasil diperbarui.');
                redirect('menu');
            } else {
                $this->session->set_flashdata('type', 'alert-danger');
                $this->session->set_flashdata('pesan', '<strong>Gagal!</strong> Data buku gagal diperbarui.');
                redirect('buku/' . $idBuku . '/edit');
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
        public function contoh1()
        {
            try {
                $result = $this->Model->contoh1();

                if ($result) {
                    $data = array();
                    foreach ($result->result() as $row) {
                        $data[] = array(
                            'idBuku' => $row->idBuku ?? '',
                            'judulBuku' => $row->judulBuku ?? '',
                            'pengarang' => $row->pengarang ?? '',
                            'penerbit' => $row->penerbit ?? '',
                            'thnTerbit' => $row->thnTerbit ?? '',
                            'has_pdf' => !empty($row->pdf_buku)
                        );
                    }

                    header('Content-Type: application/json');
                    echo json_encode($data);
                } else {
                    header('Content-Type: application/json');
                    echo json_encode(array());
                }
            } catch (Exception $e) {
                header('Content-Type: application/json');
                echo json_encode(array('error' => $e->getMessage()));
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
    }
