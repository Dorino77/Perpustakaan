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

    public function formTopik()
    {
        $this->load->view('header');
        $this->load->view('topik');
    }
    /*************  ✨ Windsurf Command ⭐  *************/
    /**
     * Method untuk menampilkan halaman form Penerbit
     *
     * @return void
     */
    /*******  60576f12-9ed1-44c3-9c5f-57e21c199157  *******/
    public function formPenerbit()
    {
        $this->load->view('header');
        $this->load->view('penerbit');
    }
    public function formtambahTopik()
    {
        $this->load->view('header');
        $this->load->view('tambah_topik');
    }


    public function formTambahBuku()
    {
        // Load data klasifikasi DDC untuk dropdown
        $data['klasifikasi_list'] = $this->getKlasifikasiDDC();
        $this->load->view('header');
        $this->load->view('tambah_buku', $data);
    }

    public function formUbahBuku()
    {
        // Load data klasifikasi DDC untuk dropdown
        $data['klasifikasi_list'] = $this->getKlasifikasiDDC();
        $this->load->view('header');
        $this->load->view('ubah_buku', $data);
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
    public function formCetakBarcode()
    {
        $this->load->view('header');
        $this->load->view('cetak_barcode');
    }


    private function getKlasifikasiDDC()
    {
        try {
            $this->db->select('kode, deskripsi');
            $this->db->from('klasifikasi_ddc');
            $this->db->order_by('kode', 'ASC');
            $query = $this->db->get();

            if ($query && $query->num_rows() > 0) {
                return $query->result_array();
            }

            return array();
        } catch (Exception $e) {
            log_message('error', 'Error getting klasifikasi DDC: ' . $e->getMessage());
            return array();
        }
    }

    // Method untuk menampilkan halaman form tambah penerbit
    public function formTambahPenerbit()
    {
        // Load data kota untuk dropdown
        $data['kota_list'] = $this->Model->getKotaList();
        $this->load->view('header');
        $this->load->view('tambah_penerbit', $data);
    }

    // Method untuk mengambil data penerbit via AJAX
    public function penerbit()
    {
        try {
            // Set header untuk JSON response
            header('Content-Type: application/json');

            // Gunakan method dari Model
            $result = $this->Model->getPenerbit();

            if ($result && $result->num_rows() > 0) {
                $data = array();
                foreach ($result->result() as $row) {
                    $data[] = array(
                        'pnbID'       => $row->pnbID,
                        'pnbNama'     => $row->pnbNama,
                        'pnbAlamat'   => $row->pnbAlamat,
                        'kotaNama'    => $row->kotaNama ?? '-',
                        'propNama'    => $row->propNama ?? '-'
                    );
                }

                // Return array langsung (bukan wrapped dalam status/data)
                echo json_encode($data, JSON_UNESCAPED_UNICODE);
            } else {
                // Return empty array jika tidak ada data
                echo json_encode([]);
            }
        } catch (Exception $e) {
            log_message('error', 'Error mengambil penerbit: ' . $e->getMessage());
            echo json_encode([]);
        }
    }

    // Method untuk mengambil detail penerbit via AJAX
    public function getDetailPenerbit()
    {
        try {
            header('Content-Type: application/json');

            $pnbID = $this->input->get('pnbID', TRUE);

            if (empty($pnbID)) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Penerbit ID tidak ditemukan'
                ]);
                return;
            }

            // Gunakan method dari Model
            $detail = $this->Model->getDetailPenerbit($pnbID);

            if ($detail) {
                echo json_encode([
                    'status' => 'success',
                    'data' => $detail
                ], JSON_UNESCAPED_UNICODE);
            } else {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Data penerbit tidak ditemukan'
                ]);
            }
        } catch (Exception $e) {
            log_message('error', 'Error in getDetailPenerbit: ' . $e->getMessage());
            echo json_encode([
                'status' => 'error',
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ]);
        }
    }

    // Method untuk menambahkan penerbit baru
    public function tambahPenerbit()
    {
        try {
            // Cek session login
            // if (!isset($_SESSION["id_perpus"])) {
            //     $this->session->set_flashdata('type', 'alert-danger');
            //     $this->session->set_flashdata('pesan', '<strong>Error!</strong> Anda harus login terlebih dahulu');
            //     redirect();
            //     return;
            // }

            // Validasi input
            $this->form_validation->set_rules('pnbNama', 'Nama Penerbit', 'required|trim|max_length[255]');
            $this->form_validation->set_rules('pnbAlamat', 'Alamat Penerbit', 'required|trim|max_length[500]');
            $this->form_validation->set_rules('pnbKota', 'Kota', 'required');

            if ($this->form_validation->run() == FALSE) {
                $this->session->set_flashdata('type', 'alert-danger');
                $this->session->set_flashdata('pesan', '<strong>Error!</strong> ' . validation_errors());
                redirect('Controller/formTambahPenerbit');
                return;
            }

            // Siapkan data untuk disimpan
            $data = array(
                'pnbNama' => $this->input->post('pnbNama', TRUE),
                'pnbAlamat' => $this->input->post('pnbAlamat', TRUE),
                'pnbKota' => $this->input->post('pnbKota', TRUE)
            );

            // Cek apakah nama penerbit sudah ada
            if ($this->Model->cekPenerbitExist($data['pnbNama'])) {
                $this->session->set_flashdata('type', 'alert-danger');
                $this->session->set_flashdata('pesan', '<strong>Error!</strong> Nama penerbit sudah ada. Gunakan nama yang berbeda.');
                redirect('Controller/formTambahPenerbit');
                return;
            }

            // Generate ID baru
            $lastID = $this->Model->getLastPenerbitID();
            $newID = $lastID + 1;
            $data['pnbID'] = $newID;

            // Simpan ke database
            $result = $this->Model->tambahPenerbit($data);

            if ($result) {
                $this->session->set_flashdata('type', 'alert-success');
                $this->session->set_flashdata('pesan', '<strong>Sukses!</strong> Penerbit baru berhasil ditambahkan.');
                redirect('penerbit');
            } else {
                $this->session->set_flashdata('type', 'alert-danger');
                $this->session->set_flashdata('pesan', '<strong>Gagal!</strong> Data penerbit gagal disimpan ke database.');
                redirect('Controller/formTambahPenerbit');
            }
        } catch (Exception $e) {
            log_message('error', 'Error in tambahPenerbit: ' . $e->getMessage());
            $this->session->set_flashdata('type', 'alert-danger');
            $this->session->set_flashdata('pesan', '<strong>Error!</strong> Terjadi kesalahan sistem: ' . $e->getMessage());
            redirect('Controller/formTambahPenerbit');
        }
    }

    // Method untuk menampilkan form edit penerbit
    public function formEditPenerbit($pnbID = null)
    {
        // Cek session login
        // if (!isset($_SESSION["id_perpus"])) {
        //     $this->session->set_flashdata('type', 'alert-danger');
        //     $this->session->set_flashdata('pesan', '<strong>Error!</strong> Anda harus login terlebih dahulu');
        //     redirect();
        //     return;
        // }

        if (!$pnbID || !is_numeric($pnbID)) {
            $this->session->set_flashdata('type', 'alert-danger');
            $this->session->set_flashdata('pesan', '<strong>Error!</strong> ID Penerbit tidak valid');
            redirect('Controller/formPenerbit');
            return;
        }

        // Ambil data penerbit berdasarkan ID
        $penerbit = $this->Model->getDetailPenerbit((int)$pnbID);
        if (!$penerbit) {
            $this->session->set_flashdata('type', 'alert-danger');
            $this->session->set_flashdata('pesan', '<strong>Error!</strong> Data penerbit tidak ditemukan');
            redirect('Controller/formPenerbit');
            return;
        }

        $data['penerbit'] = $penerbit;
        $data['kota_list'] = $this->Model->getKotaList();

        // Load view
        $this->load->view('header');
        $this->load->view('edit_penerbit', $data);
    }

    // Method untuk proses update penerbit
    public function updatePenerbit()
    {
        try {
            // Cek session login
            // if (!isset($_SESSION["id_perpus"])) {
            //     $this->session->set_flashdata('type', 'alert-danger');
            //     $this->session->set_flashdata('pesan', '<strong>Error!</strong> Anda harus login terlebih dahulu');
            //     redirect();
            //     return;
            // }

            $pnbID = $this->input->post('pnbID', TRUE);

            // Validasi input
            $this->form_validation->set_rules('pnbID', 'ID Penerbit', 'required|integer');
            $this->form_validation->set_rules('pnbNama', 'Nama Penerbit', 'required|trim|max_length[255]');
            $this->form_validation->set_rules('pnbAlamat', 'Alamat Penerbit', 'required|trim|max_length[500]');
            $this->form_validation->set_rules('pnbKota', 'Kota', 'required');

            if ($this->form_validation->run() == FALSE) {
                $this->session->set_flashdata('type', 'alert-danger');
                $this->session->set_flashdata('pesan', '<strong>Error!</strong> ' . validation_errors());
                redirect('edit_penerbit/' . $pnbID);
                return;
            }

            // Cek apakah penerbit dengan ID tersebut ada
            $existingPenerbit = $this->Model->getDetailPenerbit($pnbID);
            if (!$existingPenerbit) {
                $this->session->set_flashdata('type', 'alert-danger');
                $this->session->set_flashdata('pesan', '<strong>Error!</strong> Data penerbit tidak ditemukan');
                redirect('Controller/formPenerbit');
                return;
            }

            // Siapkan data untuk update
            $data = array(
                'pnbNama' => $this->input->post('pnbNama', TRUE),
                'pnbAlamat' => $this->input->post('pnbAlamat', TRUE),
                'pnbKota' => $this->input->post('pnbKota', TRUE)
            );

            // Cek apakah nama penerbit sudah digunakan oleh penerbit lain (kecuali penerbit yang sedang diedit)
            if ($this->Model->cekPenerbitExistKecuali($data['pnbNama'], $pnbID)) {
                $this->session->set_flashdata('type', 'alert-danger');
                $this->session->set_flashdata('pesan', '<strong>Error!</strong> Nama penerbit sudah digunakan oleh penerbit lain. Gunakan nama yang berbeda.');
                redirect('Controller/formEditPenerbit/' . $pnbID);
                return;
            }

            // Update ke database
            $result = $this->Model->updatePenerbit($pnbID, $data);

            if ($result) {
                $this->session->set_flashdata('type', 'alert-success');
                $this->session->set_flashdata('pesan', '<strong>Sukses!</strong> Data penerbit berhasil diperbarui.');
                redirect('penerbit');
            } else {
                $this->session->set_flashdata('type', 'alert-danger');
                $this->session->set_flashdata('pesan', '<strong>Gagal!</strong> Data penerbit gagal diperbarui.');
                redirect('Controller/formEditPenerbit/' . $pnbID);
            }
        } catch (Exception $e) {
            log_message('error', 'Error in updatePenerbit: ' . $e->getMessage());
            $this->session->set_flashdata('type', 'alert-danger');
            $this->session->set_flashdata('pesan', '<strong>Error!</strong> Terjadi kesalahan sistem: ' . $e->getMessage());
            redirect('Controller/formEditPenerbit/' . $pnbID);
        }
    }


    // Method untuk menambahkan buku baru (UPDATED - Added ISBN validation)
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

            // Validasi input dasar (termasuk ISBN yang harus tepat 13 digit)
            $this->form_validation->set_rules('judulBuku', 'Judul Buku', 'required|trim|max_length[255]');
            $this->form_validation->set_rules('pengarang', 'Pengarang', 'required|trim|max_length[255]');
            $this->form_validation->set_rules('penerbit', 'Penerbit', 'required|trim|max_length[255]');
            $this->form_validation->set_rules('thnTerbit', 'Tahun Terbit', 'required|numeric|greater_than_equal_to[1900]|less_than_equal_to[' . date('Y') . ']');
            $this->form_validation->set_rules('klasifikasi', 'Klasifikasi', 'required');
            $this->form_validation->set_rules('isbn', 'ISBN', 'required|trim|exact_length[13]|numeric');

            if ($this->form_validation->run() == FALSE) {
                // Jika validasi gagal, tampilkan pesan error
                $this->session->set_flashdata('type', 'alert-danger');
                $this->session->set_flashdata('pesan', '<strong>Error!</strong> ' . validation_errors());
                redirect('Controller/formTambahBuku');
                return;
            }

            // Ambil nilai ISBN dari input
            $isbn = $this->input->post('isbn', TRUE);

            // Cek apakah ISBN sudah ada di database (duplikasi ISBN)
            if ($this->Model->isISBNDuplicate($isbn)) {
                $this->session->set_flashdata('type', 'alert-danger');
                $this->session->set_flashdata('pesan', '<strong>Error!</strong> ISBN sudah digunakan oleh buku lain.');
                redirect('Controller/formTambahBuku');
                return;
            }

            // Validasi apakah klasifikasi yang dipilih ada di database
            $klasifikasi_code = $this->input->post('klasifikasi', TRUE);
            $klasifikasi_exists = $this->db->get_where('klasifikasi_ddc', ['kode' => $klasifikasi_code])->row();

            if (!$klasifikasi_exists) {
                $this->session->set_flashdata('type', 'alert-danger');
                $this->session->set_flashdata('pesan', '<strong>Error!</strong> Klasifikasi yang dipilih tidak valid.');
                redirect('Controller/formTambahBuku');
                return;
            }

            // Proses Cover Buku (validasi dan encode ke base64)
            $coverBase64 = '';
            if (!empty($_FILES['cover_buku']['name'])) {
                if ($_FILES['cover_buku']['error'] === UPLOAD_ERR_OK) {
                    if ($_FILES['cover_buku']['size'] <= 5 * 1024 * 1024) {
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

            // Proses PDF Buku (validasi dan encode ke base64)
            $pdfBase64 = '';
            if (!empty($_FILES['pdf_buku']['name'])) {
                if ($_FILES['pdf_buku']['error'] === UPLOAD_ERR_OK) {
                    if ($_FILES['pdf_buku']['size'] <= 10 * 1024 * 1024) {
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
                'isbn'       => $isbn,
                'klasifikasi' => $klasifikasi_code,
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
                redirect('Controller/formTambahBuku');
            }
        } catch (Exception $e) {
            log_message('error', 'Error in tambahBuku: ' . $e->getMessage());
            $this->session->set_flashdata('type', 'alert-danger');
            $this->session->set_flashdata('pesan', '<strong>Error!</strong> Terjadi kesalahan sistem: ' . $e->getMessage());
            redirect('Controller/formTambahBuku');
        }
    }


    // Proses update buku (UPDATED - Added ISBN validation)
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

            // Validasi input dasar (UPDATED - Added ISBN)
            $this->form_validation->set_rules('idBuku', 'ID Buku', 'required|integer');
            $this->form_validation->set_rules('judulBuku', 'Judul Buku', 'required|trim|max_length[255]');
            $this->form_validation->set_rules('pengarang', 'Pengarang', 'required|trim|max_length[255]');
            $this->form_validation->set_rules('penerbit', 'Penerbit', 'required|trim|max_length[255]');
            $this->form_validation->set_rules('thnTerbit', 'Tahun Terbit', 'required|numeric|greater_than_equal_to[1900]|less_than_equal_to[' . date('Y') . ']');
            $this->form_validation->set_rules('klasifikasi', 'Klasifikasi', 'required');
            $this->form_validation->set_rules('isbn', 'ISBN', 'required|trim');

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

            // Cek duplikasi ISBN
            if ($this->isISBNDuplicate($isbn)) {
                $this->session->set_flashdata('type', 'alert-danger');
                $this->session->set_flashdata('pesan', '<strong>Error!</strong> ISBN sudah digunakan oleh buku lain.');
                redirect('Controller/formTambahBuku');
                return;
            }

            // Validasi apakah klasifikasi yang dipilih ada di database
            $klasifikasi_code = $this->input->post('klasifikasi', TRUE);
            $klasifikasi_exists = $this->db->get_where('klasifikasi_ddc', ['kode' => $klasifikasi_code])->row();

            if (!$klasifikasi_exists) {
                $this->session->set_flashdata('type', 'alert-danger');
                $this->session->set_flashdata('pesan', '<strong>Error!</strong> Klasifikasi yang dipilih tidak valid.');
                redirect('Controller/formEditBuku/' . $idBuku);
                return;
            }

            // Persiapkan data dasar untuk update (UPDATED - Added ISBN)
            $data = array(
                'judulBuku' => $this->input->post('judulBuku', TRUE),
                'pengarang' => $this->input->post('pengarang', TRUE),
                'penerbit'  => $this->input->post('penerbit', TRUE),
                'thnTerbit' => $this->input->post('thnTerbit', TRUE),
                'isbn'      => $isbn,
                'klasifikasi' => $klasifikasi_code
            );

            // Proses Cover Buku (jika ada file baru) - existing code remains the same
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

            // Proses PDF Buku (jika ada file baru) - existing code remains the same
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


    // Method untuk menampilkan form edit topik
    public function formEditTopik($topikID = null)
    {
        // Cek session login
        // if (!isset($_SESSION["id_perpus"])) {
        //     $this->session->set_flashdata('type', 'alert-danger');
        //     $this->session->set_flashdata('pesan', '<strong>Error!</strong> Anda harus login terlebih dahulu');
        //     redirect();
        //     return;
        // }

        if (!$topikID || !is_numeric($topikID)) {
            $this->session->set_flashdata('type', 'alert-danger');
            $this->session->set_flashdata('pesan', '<strong>Error!</strong> ID Topik tidak valid');
            redirect('Controller/formTopik');
            return;
        }

        // Ambil data topik berdasarkan ID
        $topik = $this->Model->getDetailTopik((int)$topikID);
        if (!$topik) {
            $this->session->set_flashdata('type', 'alert-danger');
            $this->session->set_flashdata('pesan', '<strong>Error!</strong> Data topik tidak ditemukan');
            redirect('Controller/formTopik');
            return;
        }

        $data['topik'] = $topik;

        // Load view
        $this->load->view('header');
        $this->load->view('edit_topik', $data);
    }

    // Method untuk proses update topik
    public function updateTopik()
    {
        try {
            // Cek session login
            // if (!isset($_SESSION["id_perpus"])) {
            //     $this->session->set_flashdata('type', 'alert-danger');
            //     $this->session->set_flashdata('pesan', '<strong>Error!</strong> Anda harus login terlebih dahulu');
            //     redirect();
            //     return;
            // }

            $topikID = $this->input->post('topikID', TRUE);

            // Validasi input
            $this->form_validation->set_rules('topikID', 'ID Topik', 'required|integer');
            $this->form_validation->set_rules('topikNama', 'Nama Topik', 'required|trim|max_length[255]');
            $this->form_validation->set_rules('topikDiskripsi', 'Deskripsi Topik', 'required|trim|max_length[1000]');

            if ($this->form_validation->run() == FALSE) {
                $this->session->set_flashdata('type', 'alert-danger');
                $this->session->set_flashdata('pesan', '<strong>Error!</strong> ' . validation_errors());
                redirect('Controller/formEditTopik/' . $topikID);
                return;
            }

            // Cek apakah topik dengan ID tersebut ada
            $existingTopik = $this->Model->getDetailTopik($topikID);
            if (!$existingTopik) {
                $this->session->set_flashdata('type', 'alert-danger');
                $this->session->set_flashdata('pesan', '<strong>Error!</strong> Data topik tidak ditemukan');
                redirect('Controller/formTopik');
                return;
            }

            // Siapkan data untuk update
            $data = array(
                'topikNama' => $this->input->post('topikNama', TRUE),
                'topikDiskripsi' => $this->input->post('topikDiskripsi', TRUE)
            );

            // Cek apakah nama topik sudah digunakan oleh topik lain (kecuali topik yang sedang diedit)
            if ($this->Model->cekTopikExistKecuali($data['topikNama'], $topikID)) {
                $this->session->set_flashdata('type', 'alert-danger');
                $this->session->set_flashdata('pesan', '<strong>Error!</strong> Nama topik sudah digunakan oleh topik lain. Gunakan nama yang berbeda.');
                redirect('Controller/formEditTopik/' . $topikID);
                return;
            }

            // Update ke database
            $result = $this->Model->updateTopik($topikID, $data);

            if ($result) {
                $this->session->set_flashdata('type', 'alert-success');
                $this->session->set_flashdata('pesan', '<strong>Sukses!</strong> Data topik berhasil diperbarui.');
                redirect('topik');
            } else {
                $this->session->set_flashdata('type', 'alert-danger');
                $this->session->set_flashdata('pesan', '<strong>Gagal!</strong> Data topik gagal diperbarui.');
                redirect('Controller/formEditTopik/' . $topikID);
            }
        } catch (Exception $e) {
            log_message('error', 'Error in updateTopik: ' . $e->getMessage());
            $this->session->set_flashdata('type', 'alert-danger');
            $this->session->set_flashdata('pesan', '<strong>Error!</strong> Terjadi kesalahan sistem: ' . $e->getMessage());
            redirect('Controller/formEditTopik/' . $topikID);
        }
    }



    public function printBarcodes() // Changed from printLabels
    {
        // Check if user is logged in
        if (!isset($_SESSION["id_perpus"])) {
            $this->session->set_flashdata('type', 'alert-danger');
            $this->session->set_flashdata('pesan', '<strong>Error!</strong> Anda harus login terlebih dahulu');
            redirect();
            return;
        }

        // Get selected books data from POST
        $selected_books_json = $this->input->post('selected_books');

        if (!$selected_books_json) {
            $this->session->set_flashdata('type', 'alert-danger');
            $this->session->set_flashdata('pesan', '<strong>Error!</strong> Tidak ada data buku yang dipilih');
            redirect('Controller/formCetakBarcode'); // Updated redirect
            return;
        }

        $selected_books = json_decode($selected_books_json, true);

        if (empty($selected_books) || !is_array($selected_books)) {
            $this->session->set_flashdata('type', 'alert-danger');
            $this->session->set_flashdata('pesan', '<strong>Error!</strong> Data buku tidak valid');
            redirect('Controller/formCetakBarcode'); // Updated redirect
            return;
        }

        // Get complete book data from database based on IDs
        $book_ids = array_column($selected_books, 'id');
        $books_data = $this->getBooksForBarcodes($book_ids); // Updated method name

        if (empty($books_data)) {
            $this->session->set_flashdata('type', 'alert-danger');
            $this->session->set_flashdata('pesan', '<strong>Error!</strong> Data buku tidak ditemukan di database');
            redirect('Controller/formCetakBarcode'); // Updated redirect
            return;
        }

        // Load view for printing barcodes (without header)
        $data['books'] = $books_data;
        $this->load->view('print_barcodes', $data); // Changed from print_labels
    }

    private function getBooksForBarcodes($book_ids) // Updated method name
    {
        try {
            // Input validation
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

            // Query to get complete book data including ISBN for barcode generation
            $this->db->select('
            idBuku,
            judulBuku,
            pengarang,
            penerbit,
            thnTerbit,
            isbn,
            klasifikasi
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
            log_message('error', 'Error in getBooksForBarcodes: ' . $e->getMessage());
            return array();
        }
    }

    // Add method to generate barcode for individual book using ISBN
    public function generateBarcode($bookId = null)
    {
        header('Content-Type: application/json');

        try {
            if (empty($bookId)) {
                $bookId = $this->input->get('bookId', TRUE);
            }

            if (empty($bookId) || !is_numeric($bookId)) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'ID Buku tidak valid'
                ]);
                return;
            }

            $book = $this->Model->getBukuById($bookId);
            if (!$book) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Buku tidak ditemukan'
                ]);
                return;
            }

            // Get ISBN for barcode generation
            $isbn = $this->Model->getBarcodeDataForBook($bookId);

            if (empty($isbn)) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'ISBN tidak ditemukan untuk buku ini'
                ]);
                return;
            }

            // Generate barcode using ISBN
            $barcode_base64 = $this->Model->generateBarcode($isbn);

            if ($barcode_base64) {
                echo json_encode([
                    'status' => 'success',
                    'barcode' => $barcode_base64,
                    'isbn' => $isbn,
                    'formatted_isbn' => $this->formatISBN($isbn),
                    'book' => [
                        'id' => $book['idBuku'],
                        'title' => $book['judulBuku'],
                        'author' => $book['pengarang'],
                        'publisher' => $book['penerbit'],
                        'year' => $book['thnTerbit']
                    ]
                ]);
            } else {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Gagal membuat barcode ISBN'
                ]);
            }
        } catch (Exception $e) {
            log_message('error', 'Error generating ISBN barcode: ' . $e->getMessage());
            echo json_encode([
                'status' => 'error',
                'message' => 'Terjadi kesalahan sistem: ' . $e->getMessage()
            ]);
        }
    }

    // Method to format ISBN for display
    private function formatISBN($isbn)
    {
        if (strlen($isbn) === 13) {
            return 'ISBN ' . substr($isbn, 0, 3) . '-' . substr($isbn, 3, 1) . '-' .
                substr($isbn, 4, 6) . '-' . substr($isbn, 10, 2) . '-' . substr($isbn, 12, 1);
        }
        return 'ISBN ' . $isbn;
    }

    // Tampilkan form edit buku (UPDATED)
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
        $data['klasifikasi_list'] = $this->getKlasifikasiDDC(); // Load klasifikasi list

        // Tambahkan header sebelum edit_buku
        $this->load->view('header');
        $this->load->view('edit_buku', $data);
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
                        "tahun"     => $buku['thnTerbit'],
                        "isbn"      => isset($buku['isbn']) ? $buku['isbn'] : ''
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


    public function topik()
    {
        try {
            // Set header untuk JSON response
            header('Content-Type: application/json');

            // Gunakan method dari Model
            $result = $this->Model->topik();

            if ($result && $result->num_rows() > 0) {
                $data = array();
                foreach ($result->result() as $row) {
                    $data[] = array(
                        'topikID'       => $row->topikID,
                        'topikNama'     => $row->topikNama,
                        'topikDiskripsi' => $row->topikDiskripsi
                    );
                }

                // Return array langsung (bukan wrapped dalam status/data)
                echo json_encode($data, JSON_UNESCAPED_UNICODE);
            } else {
                // Return empty array jika tidak ada data
                echo json_encode([]);
            }
        } catch (Exception $e) {
            log_message('error', 'Error mengambil topik: ' . $e->getMessage());
            echo json_encode([]);
        }
    }

    public function getDetailTopik()
    {
        try {
            header('Content-Type: application/json');

            $topikID = $this->input->get('topikID', TRUE);

            if (empty($topikID)) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Topik ID tidak ditemukan'
                ]);
                return;
            }

            // Gunakan method dari Model
            $detail = $this->Model->getDetailTopik($topikID);

            if ($detail) {
                echo json_encode([
                    'status' => 'success',
                    'data' => $detail
                ], JSON_UNESCAPED_UNICODE);
            } else {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Data topik tidak ditemukan'
                ]);
            }
        } catch (Exception $e) {
            log_message('error', 'Error in getDetailTopik: ' . $e->getMessage());
            echo json_encode([
                'status' => 'error',
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ]);
        }
    }



    // Method untuk menambahkan topik baru
    public function tambahTopik()
    {
        try {
            // Validasi input
            $this->form_validation->set_rules('topikNama', 'Nama Topik', 'required|trim|max_length[255]');
            $this->form_validation->set_rules('topikDiskripsi', 'Deskripsi Topik', 'required|trim|max_length[1000]');

            if ($this->form_validation->run() == FALSE) {
                $this->session->set_flashdata('type', 'alert-danger');
                $this->session->set_flashdata('pesan', '<strong>Error!</strong> ' . validation_errors());
                redirect('Controller/formTambahTopik');
                return;
            }

            // Siapkan data untuk disimpan
            $data = array(
                'topikNama' => $this->input->post('topikNama', TRUE),
                'topikDiskripsi' => $this->input->post('topikDiskripsi', TRUE)
            );

            // Cek apakah nama topik sudah ada
            if ($this->Model->cekTopikExist($data['topikNama'])) {
                $this->session->set_flashdata('type', 'alert-danger');
                $this->session->set_flashdata('pesan', '<strong>Error!</strong> Nama topik sudah ada. Gunakan nama yang berbeda.');
                redirect('Controller/formTambahTopik');
                return;
            }

            // Ambil topikID terakhir dan hitung ID baru
            $lastTopikID = $this->Model->getLastTopikID(); // Fungsi untuk ambil topikID terakhir
            $newTopikID = $lastTopikID + 1; // Increment ID terakhir
            $formattedTopikID = '2' . $newTopikID; // Format ID dengan angka 2 di depan (contoh: 21, 22, 23)

            // Tambahkan topikID ke dalam data untuk disimpan
            $data['topikID'] = $formattedTopikID;

            // Simpan ke database
            $result = $this->Model->tambahTopik($data);

            if ($result) {
                $this->session->set_flashdata('type', 'alert-success');
                $this->session->set_flashdata('pesan', '<strong>Sukses!</strong> Topik baru berhasil ditambahkan.');
                redirect('topik');
            } else {
                $this->session->set_flashdata('type', 'alert-danger');
                $this->session->set_flashdata('pesan', '<strong>Gagal!</strong> Data topik gagal disimpan ke database.');
                redirect('Controller/formTambahTopik');
            }
        } catch (Exception $e) {
            log_message('error', 'Error in tambahTopik: ' . $e->getMessage());
            $this->session->set_flashdata('type', 'alert-danger');
            $this->session->set_flashdata('pesan', '<strong>Error!</strong> Terjadi kesalahan sistem: ' . $e->getMessage());
            redirect('Controller/formTambahTopik');
        }
    }


    // Method untuk AJAX - ambil data buku (UPDATED - Added ISBN)
    public function contoh1()
    {
        try {
            // Pastikan query mengambil semua kolom termasuk ISBN, cover_buku dan pdf_buku
            $this->db->select('idBuku, judulBuku, pengarang, penerbit, thnTerbit, isbn, cover_buku, pdf_buku');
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
                        'isbn'       => $row->isbn ?? '', // ADDED ISBN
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

    // Method untuk mengambil detail buku via AJAX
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

            // Query untuk mengambil data buku lengkap (UPDATED - Added ISBN)
            $this->db->select('
                idBuku,
                judulBuku,
                pengarang,
                penerbit,
                thnTerbit,
                isbn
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
