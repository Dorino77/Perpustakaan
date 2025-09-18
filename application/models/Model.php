<?php
class Model extends CI_Model
{
    // contoh login
    public function login()
    {
        $id = $this->input->post('id', TRUE);
        $password = $this->input->post('password', TRUE);

        $user = $this->db->get_where('karyawan', ['idUser' => $id])->row_array();

        if ($user) {
            if (md5($password) == $user['password']) {
                // Simpan user info
                $this->session->set_userdata('id_perpus', $id);
                $this->session->set_userdata('role', $user['role']);

                // Ambil permission sesuai role
                $perm = $this->db->get_where('permissions', ['role' => $user['role']])->row_array();

                if ($perm) {
                    foreach ($perm as $key => $val) {
                        if ($key != 'id' && $key != 'role') {
                            $this->session->set_userdata($key, $val);
                        }
                    }
                }

                $this->session->set_flashdata('type', 'alert-success');
                $this->session->set_flashdata('pesan', '<strong>Sukses!</strong> Anda berhasil login.');
                redirect('menu');
            } else {
                $this->session->set_flashdata('type', 'alert-danger');
                $this->session->set_flashdata('pesan', 'ID atau Password salah');
                redirect();
            }
        } else {
            $this->session->set_flashdata('type', 'alert-danger');
            $this->session->set_flashdata('pesan', 'ID atau Password salah');
            redirect();
        }
    }


    // Method untuk menambahkan buku baru
    public function tambahBuku($data)
    {
        try {
            $query = "INSERT INTO buku (judulBuku, pengarang, penerbit, thnTerbit, cover_buku, pdf_buku) 
                  VALUES (?, ?, ?, ?, ?, ?)";
            $result = $this->db->query($query, array(
                $data['judulBuku'],
                $data['pengarang'],
                $data['penerbit'],
                $data['thnTerbit'],
                $data['cover_buku'],
                $data['pdf_buku'] // Menyimpan PDF dalam bentuk base64
            ));

            if ($result) {
                log_message('info', 'Buku baru berhasil ditambahkan: ' . $data['judulBuku']);
                return true;
            } else {
                log_message('error', 'Gagal menambahkan buku: ' . $this->db->error()['message']);
                return false;
            }
        } catch (Exception $e) {
            log_message('error', 'Error in tambahBuku: ' . $e->getMessage());
            return false;
        }
    }



    // Method untuk update buku berdasarkan ID
    public function updateBuku($idBuku, $data)
    {
        try {
            // Pastikan ID valid
            if (!is_numeric($idBuku)) {
                log_message('error', 'updateBuku: idBuku tidak valid');
                return false;
            }

            $this->db->where('idBuku', (int)$idBuku);
            $ok = $this->db->update('buku', $data); // Update data buku dengan PDF base64

            if ($ok && $this->db->affected_rows() >= 0) {
                log_message('info', 'Buku berhasil diupdate: ID ' . $idBuku);
                return true;
            } else {
                log_message('error', 'Gagal update buku: ' . $this->db->error()['message']);
                return false;
            }
        } catch (Exception $e) {
            log_message('error', 'Error in updateBuku: ' . $e->getMessage());
            return false;
        }
    }


    // Cek duplikat judul+pengarang kecuali record yang sedang diedit
    public function cekBukuDuplikatKecuali($judulBuku, $pengarang, $idExclude)
    {
        try {
            $sql = "SELECT COUNT(*) AS total 
                FROM buku 
                WHERE judulBuku = ? AND pengarang = ? AND idBuku <> ?";
            $row = $this->db->query($sql, array($judulBuku, $pengarang, (int)$idExclude))->row_array();
            return !empty($row) && ((int)$row['total'] > 0);
        } catch (Exception $e) {
            log_message('error', 'Error in cekBukuDuplikatKecuali: ' . $e->getMessage());
            return false;
        }
    }



    // Method untuk menghapus buku berdasarkan ID
    public function hapusBuku($idBuku)
    {
        try {
            // Log untuk audit trail
            $bukuData = $this->getBukuById($idBuku);
            if ($bukuData) {
                log_message('info', 'Attempting to delete book: ' . $bukuData['judulBuku'] . ' (ID: ' . $idBuku . ')');
            }

            $query = "DELETE FROM buku WHERE idBuku = ?";
            $result = $this->db->query($query, array($idBuku));

            if ($result && $this->db->affected_rows() > 0) {
                log_message('info', 'Book successfully deleted with ID: ' . $idBuku);
                return true;
            } else {
                log_message('error', 'Failed to delete book with ID: ' . $idBuku);
                return false;
            }
        } catch (Exception $e) {
            log_message('error', 'Error in hapusBuku: ' . $e->getMessage());
            return false;
        }
    }

    // Method untuk mengambil data buku berdasarkan ID (untuk validasi sebelum hapus)
    public function getBukuById($idBuku)
    {
        try {
            $query = "SELECT * FROM buku WHERE idBuku = ?";
            return $this->db->query($query, array($idBuku))->row_array();
        } catch (Exception $e) {
            log_message('error', 'Error in getBukuById: ' . $e->getMessage());
            return false;
        }
    }

    // Method untuk mengecek apakah buku sudah ada berdasarkan judul dan pengarang
    public function cekBukuExist($judulBuku, $pengarang)
    {
        try {
            $query = "SELECT COUNT(*) as total FROM buku WHERE judulBuku = ? AND pengarang = ?";
            $result = $this->db->query($query, array($judulBuku, $pengarang))->row_array();
            return $result['total'] > 0;
        } catch (Exception $e) {
            log_message('error', 'Error in cekBukuExist: ' . $e->getMessage());
            return false;
        }
    }

    // contoh query biasa - DIPERBAIKI
    public function contoh1()
    {
        try {
            // Pastikan tabel 'buku' ada dan memiliki kolom idBuku
            $query = "SELECT idBuku, judulBuku, pengarang, penerbit, thnTerbit FROM buku ORDER BY idBuku DESC";
            return $this->db->query($query);
        } catch (Exception $e) {
            log_message('error', 'Error in contoh1: ' . $e->getMessage());
            return false;
        }
    }

    // Method untuk mengambil detail buku berdasarkan ID
    public function getDetailBuku($idBuku)
    {
        try {
            $query = "SELECT * FROM buku WHERE idBuku = ?";
            return $this->db->query($query, array($idBuku))->row_array();
        } catch (Exception $e) {
            log_message('error', 'Error in getDetailBuku: ' . $e->getMessage());
            return false;
        }
    }

    // Method untuk mengambil statistik buku
    public function getBookStats()
    {
        try {
            $query = "SELECT COUNT(*) as total FROM buku";
            $result = $this->db->query($query)->row_array();
            return array(
                'total' => $result['total'],
                'available' => $result['total'] // Asumsi semua buku tersedia
            );
        } catch (Exception $e) {
            log_message('error', 'Error in getBookStats: ' . $e->getMessage());
            return array('total' => 0, 'available' => 0);
        }
    }

    //contoh query dengan input dari AJAX
    public function contoh2($inputAjax)
    {
        try {
            $query = "SELECT kolom FROM tabel WHERE kolom = ?";
            return $this->db->query($query, array($inputAjax));
        } catch (Exception $e) {
            log_message('error', 'Error in contoh2: ' . $e->getMessage());
            return false;
        }
    }

    // Existing method to get all peminjam records
    public function getAllPeminjam()
    {
        $query = "SELECT p.id_pinjam, m.id_member, m.nama_member, b.idBuku, b.judulBuku, 
                     p.tglPinjam, p.tglKembali, p.status 
              FROM peminjaman p
              JOIN member m ON p.id_member = m.id_member
              JOIN buku b ON p.id_buku = b.idBuku
              ORDER BY p.tglPinjam DESC";  // Anda bisa mengganti kolom 'tglPinjam' sesuai kebutuhan

        return $this->db->query($query)->result();
    }


    // New method to get peminjam records with date filter
    public function getPeminjamByDateRange($tanggalAwal, $tanggalAkhir)
    {
        $query = "SELECT p.id_pinjam, m.id_member, m.nama_member, b.idBuku, b.judulBuku, 
                     p.tglPinjam, p.tglKembali, p.status
              FROM peminjaman p
              JOIN member m ON p.id_member = m.id_member
              JOIN buku b ON b.idBuku = p.id_buku
              WHERE p.tglPinjam BETWEEN ? AND ?
              ORDER BY p.id_pinjam DESC";

        return $this->db->query($query, array($tanggalAwal, $tanggalAkhir))->result();
    }

    public function generateQRCode($idBuku)
    {
        $CI = &get_instance();
        $CI->load->library('ciqrcode');

        // Pastikan folder ada
        $qr_dir = './assets/images/qr/';
        if (!is_dir($qr_dir)) {
            mkdir($qr_dir, 0755, true);
        }

        // Konfigurasi QR Code
        $config['cacheable']    = true;
        $config['cachedir']     = './assets/';
        $config['errorlog']     = './assets/';
        $config['imagedir']     = $qr_dir;
        $config['quality']      = true;
        $config['size']         = '1024';
        $config['black']        = [0, 0, 0];      // Warna hitam normal
        $config['white']        = [255, 255, 255]; // Warna putih normal

        $CI->ciqrcode->initialize($config);

        // Nama file QR code
        $image_name = 'qr_book_' . $idBuku . '_' . time() . '.png';
        $save_path  = $qr_dir . $image_name;

        // Data untuk QR Code (URL detail buku)
        $qr_data = base_url('Controller/detailBuku/' . $idBuku);

        $params['data'] = $qr_data;
        $params['level'] = 'H';
        $params['size'] = 200; // Ukuran pixel
        $params['savename'] = $save_path;

        // Generate QR Code
        $result = $CI->ciqrcode->generate($params);

        if ($result && file_exists($save_path)) {
            // Convert ke base64
            $imageData = file_get_contents($save_path);
            $base64 = base64_encode($imageData);

            // Hapus file fisik (optional, untuk menghemat space)
            // unlink($save_path);

            return $base64;
        }

        // Fallback: return null jika gagal
        return null;
    }
}
