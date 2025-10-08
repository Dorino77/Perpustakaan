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
            $this->db->from('klasifiasi_ddc');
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

    // Method untuk menampilkan form tambah buku ref_buku
    public function formTambahBukuRef()
    {
        $data['penerbit_list'] = $this->Model->getPenerbitList();
        $data['topik_list'] = $this->Model->getTopikList();

        $this->load->view('header');
        $this->load->view('tambah_buku', $data);
    }

    // Method untuk menambahkan buku ke ref_buku
    // Update method tambahBukuRef() di Controller.php

    public function tambahBukuRef()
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
            $this->form_validation->set_rules('bkKode', 'Kode Buku', 'required|trim|max_length[15]');
            $this->form_validation->set_rules('bkJudul', 'Judul Buku', 'required|trim|max_length[250]');

            if ($this->form_validation->run() == FALSE) {
                $this->session->set_flashdata('type', 'alert-danger');
                $this->session->set_flashdata('pesan', '<strong>Error!</strong> ' . validation_errors());
                redirect('Controller/formTambahBukuRef');
                return;
            }

            // Cek duplikasi kode buku
            $bkKode = $this->input->post('bkKode', TRUE);
            if ($this->Model->cekKodeBukuExist($bkKode)) {
                $this->session->set_flashdata('type', 'alert-danger');
                $this->session->set_flashdata('pesan', '<strong>Error!</strong> Kode buku sudah ada. Gunakan kode yang berbeda.');
                redirect('Controller/formTambahBukuRef');
                return;
            }

            // Persiapkan data untuk disimpan
            $data = array(
                'bkKode'            => $this->input->post('bkKode', TRUE),
                'bkJenis'           => $this->input->post('bkJenis', TRUE),
                'bkJudul'           => $this->input->post('bkJudul', TRUE),
                'bkSubJudul'        => $this->input->post('bkSubJudul', TRUE),
                'bkBahasa'          => $this->input->post('bkBahasa', TRUE),
                'bkKodeKlasifiasi' => $this->input->post('bkKodeKlasifiasi', TRUE),
                'bkKodePanggil'     => $this->input->post('bkKodePanggil', TRUE),
                'bkISBN1'           => $this->input->post('bkISBN1', TRUE),
                'bkISBN2'           => $this->input->post('bkISBN2', TRUE),
                'bkTerbit'          => $this->input->post('bkTerbit', TRUE),
                'bkEdisi'           => $this->input->post('bkEdisi', TRUE),
                'bkHalaman'         => $this->input->post('bkHalaman', TRUE),
                'bkFormat'          => $this->input->post('bkFormat', TRUE),
                'bkPenerbit'        => $this->input->post('bkPenerbit', TRUE),
                'bkSinopsis'        => $this->input->post('bkSinopsis', TRUE),
                'bkTopik'           => $this->input->post('bkTopik', TRUE)
            );

            // Simpan ke database
            $result = $this->Model->tambahBukuRef($data);

            if ($result) {
                $this->session->set_flashdata('type', 'alert-success');
                $this->session->set_flashdata('pesan', '<strong>Sukses!</strong> Data buku berhasil ditambahkan.');
                redirect('Controller/formBuku'); // DIUBAH: redirect ke formBuku (buku.php)
            } else {
                $this->session->set_flashdata('type', 'alert-danger');
                $this->session->set_flashdata('pesan', '<strong>Gagal!</strong> Data buku gagal ditambahkan ke database.');
                redirect('Controller/formBuku'); // DIUBAH: redirect ke formBuku (buku.php)
            }
        } catch (Exception $e) {
            log_message('error', 'Error in tambahBukuRef: ' . $e->getMessage());
            $this->session->set_flashdata('type', 'alert-danger');
            $this->session->set_flashdata('pesan', '<strong>Error!</strong> Terjadi kesalahan sistem: ' . $e->getMessage());
            redirect('Controller/formBuku'); // DIUBAH: redirect ke formBuku (buku.php)
        }
    }

    // Method untuk mengambil data buku ref_buku via AJAX
    public function bukuRef()
    {
        try {
            header('Content-Type: application/json');

            $result = $this->Model->getBukuRef();

            if ($result && $result->num_rows() > 0) {
                $data = array();
                foreach ($result->result() as $row) {
                    $data[] = array(
                        'bkID'       => $row->bkID ?? '',
                        'bkKode'     => $row->bkKode ?? '-',
                        'bkJenis'    => $row->bkJenis ?? '-',
                        'bkJudul'    => $row->bkJudul ?? '-',
                        'bkBahasa'   => $row->bkBahasa ?? '-',
                        'bkTerbit'   => $row->bkTerbit ?? '-',
                        'bkEdisi'    => $row->bkEdisi ?? '-',
                        'bkISBN1'    => $row->bkISBN1 ?? '-',
                        'topikNama'  => $row->topikNama ?? '-'
                    );
                }

                echo json_encode($data, JSON_UNESCAPED_UNICODE);
            } else {
                echo json_encode([]);
            }
        } catch (Exception $e) {
            log_message('error', 'Error mengambil buku ref: ' . $e->getMessage());
            echo json_encode([]);
        }
    }

    // Method untuk mengambil detail buku ref_buku via AJAX
    public function getDetailBukuRef()
    {
        try {
            header('Content-Type: application/json');

            $bkID = $this->input->get('bkID', TRUE);

            if (empty($bkID)) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Buku ID tidak ditemukan'
                ]);
                return;
            }

            $detail = $this->Model->getDetailBukuRef($bkID);

            if ($detail) {
                echo json_encode([
                    'status' => 'success',
                    'data' => $detail
                ], JSON_UNESCAPED_UNICODE);
            } else {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Data buku tidak ditemukan'
                ]);
            }
        } catch (Exception $e) {
            log_message('error', 'Error in getDetailBukuRef: ' . $e->getMessage());
            echo json_encode([
                'status' => 'error',
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ]);
        }
    }


    // Method untuk proses update buku ref_buku
    public function updateBukuRef()
    {
        try {
            // if (!isset($_SESSION["id_perpus"])) {
            //     $this->session->set_flashdata('type', 'alert-danger');
            //     $this->session->set_flashdata('pesan', '<strong>Error!</strong> Anda harus login terlebih dahulu');
            //     redirect();
            //     return;
            // }

            $bkID = $this->input->post('bkID', TRUE);

            // Validasi input
            $this->form_validation->set_rules('bkID', 'ID Buku', 'required|integer');
            $this->form_validation->set_rules('bkKode', 'Kode Buku', 'required|trim|max_length[15]');
            $this->form_validation->set_rules('bkJudul', 'Judul Buku', 'required|trim|max_length[250]');

            if ($this->form_validation->run() == FALSE) {
                $this->session->set_flashdata('type', 'alert-danger');
                $this->session->set_flashdata('pesan', '<strong>Error!</strong> ' . validation_errors());
                redirect('edit/buku/' . $bkID);
                return;
            }

            // Cek apakah buku dengan ID tersebut ada
            $existingBook = $this->Model->getDetailBukuRef($bkID);
            if (!$existingBook) {
                $this->session->set_flashdata('type', 'alert-danger');
                $this->session->set_flashdata('pesan', '<strong>Error!</strong> Data buku tidak ditemukan');
                redirect('buku');
                return;
            }

            // Cek duplikasi kode buku (kecuali buku yang sedang diedit)
            $bkKode = $this->input->post('bkKode', TRUE);
            if ($this->Model->cekKodeBukuExistKecuali($bkKode, $bkID)) {
                $this->session->set_flashdata('type', 'alert-danger');
                $this->session->set_flashdata('pesan', '<strong>Error!</strong> Kode buku sudah digunakan oleh buku lain.');
                redirect('edit/buku/' . $bkID);
                return;
            }

            // Persiapkan data untuk update
            $data = array(
                'bkKode'            => $this->input->post('bkKode', TRUE),
                'bkJenis'           => $this->input->post('bkJenis', TRUE),
                'bkJudul'           => $this->input->post('bkJudul', TRUE),
                'bkSubJudul'        => $this->input->post('bkSubJudul', TRUE),
                'bkBahasa'          => $this->input->post('bkBahasa', TRUE),
                'bkKodeKlasifiasi' => $this->input->post('bkKodeKlasifiasi', TRUE),
                'bkKodePanggil'     => $this->input->post('bkKodePanggil', TRUE),
                'bkISBN1'           => $this->input->post('bkISBN1', TRUE),
                'bkISBN2'           => $this->input->post('bkISBN2', TRUE),
                'bkTerbit'          => $this->input->post('bkTerbit', TRUE),
                'bkEdisi'           => $this->input->post('bkEdisi', TRUE),
                'bkHalaman'         => $this->input->post('bkHalaman', TRUE),
                'bkFormat'          => $this->input->post('bkFormat', TRUE),
                'bkPenerbit'        => $this->input->post('bkPenerbit', TRUE),
                'bkSinopsis'        => $this->input->post('bkSinopsis', TRUE),
                'bkTopik'           => $this->input->post('bkTopik', TRUE)
            );

            // Update data ke database
            $result = $this->Model->updateBukuRef($bkID, $data);

            if ($result) {
                $this->session->set_flashdata('type', 'alert-success');
                $this->session->set_flashdata('pesan', '<strong>Sukses!</strong> Data buku berhasil diperbarui.');
                redirect('buku');
            } else {
                $this->session->set_flashdata('type', 'alert-danger');
                $this->session->set_flashdata('pesan', '<strong>Gagal!</strong> Data buku gagal diperbarui.');
                redirect('edit/buku/' . $bkID);
            }
        } catch (Exception $e) {
            log_message('error', 'Error in updateBukuRef: ' . $e->getMessage());
            $this->session->set_flashdata('type', 'alert-danger');
            $this->session->set_flashdata('pesan', '<strong>Error!</strong> Terjadi kesalahan sistem: ' . $e->getMessage());
            redirect('edit/buku/' . $bkID);
        }
    }

    // Method untuk membuat halaman utama buku (formBuku)
    public function formBuku()
    {
        $this->load->view('header');
        $this->load->view('buku');
    }


    // Method untuk mengambil data buku internal via AJAX
    public function bukuInternal()
    {
        try {
            header('Content-Type: application/json');

            $result = $this->Model->getBukuInternal();

            if ($result && $result->num_rows() > 0) {
                $data = array();
                foreach ($result->result() as $row) {
                    $data[] = array(
                        'prodID'     => $row->prodID,
                        'prodSeri'   => $row->prodSeri ?? '-',
                        'prodDesc3'  => $row->prodDesc3 ?? '-',
                        'prodKet'    => $row->prodKet ?? '-',
                        'prodISBN'   => $row->prodISBN ?? '-',
                        'prodUkuran' => $row->prodUkuran ?? '-',
                        'prodFormat' => $row->prodFormat ?? '-',
                        'prodHalaman' => $row->prodHalaman ?? '-',
                        'prodTerbit' => $row->prodTerbit ?? '-'
                    );
                }

                echo json_encode($data, JSON_UNESCAPED_UNICODE);
            } else {
                echo json_encode([]);
            }
        } catch (Exception $e) {
            log_message('error', 'Error mengambil buku internal: ' . $e->getMessage());
            echo json_encode([]);
        }
    }

    // Method untuk mengambil detail buku internal via AJAX
    // Update atau tambahkan method ini di Controller.php

    public function getDetailBukuInternal()
    {
        try {
            header('Content-Type: application/json');

            // Terima parameter 'id' atau 'prodID'
            $prodID = $this->input->get('id', TRUE);
            if (empty($prodID)) {
                $prodID = $this->input->get('prodID', TRUE);
            }

            if (empty($prodID)) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Produk ID tidak ditemukan'
                ]);
                return;
            }

            // Gunakan method dari Model
            $detail = $this->Model->getDetailBukuInternal($prodID);

            if ($detail) {
                echo json_encode([
                    'status' => 'success',
                    'data' => $detail
                ], JSON_UNESCAPED_UNICODE);
            } else {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Data buku tidak ditemukan'
                ]);
            }
        } catch (Exception $e) {
            log_message('error', 'Error in getDetailBukuInternal: ' . $e->getMessage());
            echo json_encode([
                'status' => 'error',
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ]);
        }
    }

    public function ajaxBukuInternalServerSide()
    {
        try {
            if (!$this->input->is_ajax_request()) {
                show_error('No direct script access allowed', 403);
                return;
            }

            header('Content-Type: application/json');

            $params = array(
                'draw' => $this->input->post('draw'),
                'start' => $this->input->post('start'),
                'length' => $this->input->post('length'),
                'search' => array(
                    'value' => $this->input->post('search')['value'] ?? ''
                ),
                'order' => $this->input->post('order'),
                'columns' => $this->input->post('columns')
            );

            if (!isset($params['draw']) || !is_numeric($params['draw'])) {
                echo json_encode(array(
                    'draw' => 0,
                    'recordsTotal' => 0,
                    'recordsFiltered' => 0,
                    'data' => array(),
                    'error' => 'Invalid request parameters'
                ));
                return;
            }

            $result = $this->Model->getBukuInternalServerSide($params);
            echo json_encode($result);
        } catch (Exception $e) {
            log_message('error', 'Error in ajaxBukuInternalServerSide: ' . $e->getMessage());
            echo json_encode(array(
                'draw' => $this->input->post('draw') ?? 0,
                'recordsTotal' => 0,
                'recordsFiltered' => 0,
                'data' => array(),
                'error' => 'Server error: ' . $e->getMessage()
            ));
        }
    }

    // Tambahkan method ini di Controller.php

    public function search_buku_internal()
    {
        try {
            header('Content-Type: application/json');

            $keyword = $this->input->get('keyword');

            // Query sesuai dengan kolom di vkbs_invtf
            $this->db->select('prodID, prodSeri, prodDesc3, prodKet, prodISBN, prodUkuran, prodFormat, prodHalaman, prodTerbit');
            $this->db->from('vkbs_invtf');

            // Filter berdasarkan prodID atau prodDesc3 (judul)
            if (!empty($keyword)) {
                $this->db->group_start();
                $this->db->like('prodID', $keyword);
                $this->db->or_like('prodDesc3', $keyword);
                $this->db->group_end();
            }

            $this->db->limit(100); // Batasi hasil untuk performa
            $this->db->order_by('prodID', 'DESC');

            $query = $this->db->get();

            if ($query && $query->num_rows() > 0) {
                $data = array();
                foreach ($query->result() as $row) {
                    $data[] = array(
                        'prodID'     => $row->prodID,
                        'prodSeri'   => $row->prodSeri ?? '-',
                        'prodDesc3'  => $row->prodDesc3 ?? '-',
                        'prodKet'    => $row->prodKet ?? '-',
                        'prodISBN'   => $row->prodISBN ?? '-',
                        'prodUkuran' => $row->prodUkuran ?? '-',
                        'prodFormat' => $row->prodFormat ?? '-',
                        'prodHalaman' => $row->prodHalaman ?? '-',
                        'prodTerbit' => $row->prodTerbit ?? '-'
                    );
                }

                echo json_encode($data, JSON_UNESCAPED_UNICODE);
            } else {
                echo json_encode([]);
            }
        } catch (Exception $e) {
            log_message('error', 'Error in search_buku_internal: ' . $e->getMessage());
            echo json_encode([]);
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
    public function formEditBukuRef($bkID = null)
    {
        // if (!isset($_SESSION["id_perpus"])) {
        //     $this->session->set_flashdata('type', 'alert-danger');
        //     $this->session->set_flashdata('pesan', '<strong>Error!</strong> Anda harus login terlebih dahulu');
        //     redirect();
        //     return;
        // }

        if (!$bkID || !is_numeric($bkID)) {
            $this->session->set_flashdata('type', 'alert-danger');
            $this->session->set_flashdata('pesan', '<strong>Error!</strong> ID Buku tidak valid');
            redirect('buku');
            return;
        }

        // Ambil data buku berdasarkan ID
        $buku = $this->Model->getDetailBukuRef((int)$bkID);
        if (!$buku) {
            $this->session->set_flashdata('type', 'alert-danger');
            $this->session->set_flashdata('pesan', '<strong>Error!</strong> Data buku tidak ditemukan');
            redirect('buku');
            return;
        }

        $data['buku'] = $buku;

        // Load data untuk dropdown
        $data['penerbit_list'] = $this->Model->getPenerbitList();
        $data['topik_list'] = $this->Model->getTopikList();

        // Load view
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

            // Simpan ke database (topikID akan auto-generate)
            $result = $this->Model->tambahTopik($data);

            if ($result) {
                $this->session->set_flashdata('type', 'alert-success');
                $this->session->set_flashdata('pesan', '<strong>Sukses!</strong> Topik baru berhasil ditambahkan dengan ID: ' . $result);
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
