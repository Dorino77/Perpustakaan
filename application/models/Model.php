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



    public function updateTopik($topikID, $data)
    {
        // Ensure the topic ID is valid
        if (empty($topikID) || !is_numeric($topikID)) {
            return false;
        }

        // Perform the update
        $this->db->where('topikID', $topikID);
        $result = $this->db->update('ref_bk_topik', $data);
        return $result;
    }

    // Method to check if a topic name already exists (excluding the current topic ID)
    public function cekTopikExistKecuali($topikNama, $topikID)
    {
        $this->db->select('topikID');
        $this->db->from('ref_bk_topik');
        $this->db->where('topikNama', $topikNama);
        $this->db->where('topikID !=', $topikID);
        $query = $this->db->get();
        return $query->num_rows() > 0;
    }


    // Method untuk menambahkan buku baru ke ref_buku
    public function tambahBukuRef($data)
    {
        try {
            // Validasi data yang diperlukan
            $required_fields = ['bkKode', 'bkJudul', 'bkJenis']; // TAMBAHKAN bkJenis di sini
            foreach ($required_fields as $field) {
                if (!isset($data[$field]) || empty($data[$field])) {
                    log_message('error', "Missing required field: {$field}");
                    return false;
                }
            }

            // Sanitize data - UBAH cara handle bkJenis
            $insert_data = array(
                'bkKode'            => trim($data['bkKode']),
                'bkJenis'           => trim($data['bkJenis']), // LANGSUNG TRIM, TIDAK DICEK EMPTY
                'bkJudul'           => trim($data['bkJudul']),
                'bkSubJudul'        => !empty($data['bkSubJudul']) ? trim($data['bkSubJudul']) : null,
                'bkBahasa'          => !empty($data['bkBahasa']) ? trim($data['bkBahasa']) : null,
                'bkKodeKlasifiasi'  => !empty($data['bkKodeKlasifiasi']) ? trim($data['bkKodeKlasifiasi']) : null,
                'bkKodePanggil'     => !empty($data['bkKodePanggil']) ? trim($data['bkKodePanggil']) : null,
                'bkISBN1'           => !empty($data['bkISBN1']) ? trim($data['bkISBN1']) : null,
                'bkISBN2'           => !empty($data['bkISBN2']) ? trim($data['bkISBN2']) : null,
                'bkTerbit'          => !empty($data['bkTerbit']) ? trim($data['bkTerbit']) : null,
                'bkEdisi'           => !empty($data['bkEdisi']) ? trim($data['bkEdisi']) : null,
                'bkHalaman'         => !empty($data['bkHalaman']) ? trim($data['bkHalaman']) : null,
                'bkFormat'          => !empty($data['bkFormat']) ? trim($data['bkFormat']) : null,
                'bkPenerbit'        => !empty($data['bkPenerbit']) && is_numeric($data['bkPenerbit']) ? (int)$data['bkPenerbit'] : null,
                'bkSinopsis'        => !empty($data['bkSinopsis']) ? trim($data['bkSinopsis']) : null,
                'bkTopik'           => !empty($data['bkTopik']) && is_numeric($data['bkTopik']) ? (int)$data['bkTopik'] : null
            );

            // LOG untuk debugging
            log_message('debug', 'Insert data bkJenis: ' . $insert_data['bkJenis']);

            // Insert ke database
            $result = $this->db->insert('ref_buku', $insert_data);

            if ($result) {
                log_message('info', 'Book successfully added with ID: ' . $this->db->insert_id());
                return $this->db->insert_id();
            } else {
                log_message('error', 'Failed to insert book: ' . $this->db->error()['message']);
                return false;
            }
        } catch (Exception $e) {
            log_message('error', 'Error in tambahBukuRef: ' . $e->getMessage());
            return false;
        }
    }

    // Method untuk cek duplikasi kode buku
    public function cekKodeBukuExist($bkKode)
    {
        try {
            $query = "SELECT COUNT(*) as total FROM ref_buku WHERE bkKode = ?";
            $result = $this->db->query($query, array($bkKode))->row_array();
            return $result['total'] > 0;
        } catch (Exception $e) {
            log_message('error', 'Error in cekKodeBukuExist: ' . $e->getMessage());
            return false;
        }
    }

    // Method untuk mengambil daftar buku dari ref_buku
    public function getBukuRef()
    {
        try {
            $query = "SELECT 
                rb.bkID,
                rb.bkJenis,
                rb.bkKode,
                rb.bkJudul,
                rb.bkBahasa,
                rb.bkTerbit,
                rb.bkEdisi,
                rb.bkISBN1,
                COALESCE(t.topikNama, '-') as topikNama
              FROM ref_buku rb
              LEFT JOIN ref_bk_topik t ON t.topikID = rb.bkTopik
              ORDER BY rb.bkID DESC";

            $result = $this->db->query($query);

            if ($result) {
                return $result;
            } else {
                log_message('error', 'Query failed in getBukuRef(): ' . $this->db->error()['message']);
                return false;
            }
        } catch (Exception $e) {
            log_message('error', 'Error in getBukuRef(): ' . $e->getMessage());
            return false;
        }
    }

    // Method untuk mengambil data buku internal dari vkbs_invtf
    public function getBukuInternal()
    {
        try {
            $query = "SELECT prodID, prodSeri, prodDesc3, prodKet, prodISBN, 
                         prodUkuran, prodFormat, prodHalaman, prodTerbit 
                  FROM vkbs_invtf 
                  ORDER BY prodID DESC";
            $result = $this->db->query($query);

            if ($result) {
                return $result;
            } else {
                log_message('error', 'Query failed in getBukuInternal(): ' . $this->db->error()['message']);
                return false;
            }
        } catch (Exception $e) {
            log_message('error', 'Error in getBukuInternal(): ' . $e->getMessage());
            return false;
        }
    }

    // Method untuk mengambil detail buku internal berdasarkan prodID
    public function getDetailBukuInternal($prodID)
    {
        try {
            if (empty($prodID)) {
                return false;
            }

            $query = "SELECT prodID, prodSeri, prodDesc3, prodKet, prodISBN, 
                         prodUkuran, prodFormat, prodHalaman, prodTerbit 
                  FROM vkbs_invtf 
                  WHERE prodID = ?";
            $result = $this->db->query($query, array($prodID));

            if ($result && $result->num_rows() > 0) {
                return $result->row_array();
            } else {
                log_message('debug', 'No internal book found with prodID: ' . $prodID);
                return false;
            }
        } catch (Exception $e) {
            log_message('error', 'Error in 
            BukuInternal: ' . $e->getMessage());
            return false;
        }
    }

    // Method untuk mengambil detail buku dari ref_buku
    // Method untuk mengambil detail buku dari ref_buku dengan LEFT JOIN (UPDATED)
    public function getDetailBukuRef($bkID)
    {
        try {
            if (empty($bkID)) {
                return false;
            }

            $query = "SELECT 
                    rb.*,
                    p.pnbNama,
                    t.topikNama
                  FROM ref_buku rb
                  LEFT JOIN ref_bk_penerbit p ON rb.bkPenerbit = p.pnbID
                  LEFT JOIN ref_bk_topik t ON rb.bkTopik = t.topikID
                  WHERE rb.bkID = ?";

            $result = $this->db->query($query, array($bkID));

            if ($result && $result->num_rows() > 0) {
                return $result->row_array();
            } else {
                log_message('debug', 'No book found with ID: ' . $bkID);
                return false;
            }
        } catch (Exception $e) {
            log_message('error', 'Error in getDetailBukuRef: ' . $e->getMessage());
            return false;
        }
    }


    // Method untuk update buku ref_buku
    public function updateBukuRef($bkID, $data)
    {
        try {
            if (empty($bkID) || !is_numeric($bkID)) {
                return false;
            }

            // Validasi data yang diperlukan
            $required_fields = ['bkKode', 'bkJudul', 'bkJenis'];
            foreach ($required_fields as $field) {
                if (!isset($data[$field]) || empty($data[$field])) {
                    log_message('error', "Missing required field for update: {$field}");
                    return false;
                }
            }

            // Sanitize data - HAPUS escape_str()
            $update_data = array(
                'bkKode'            => trim($data['bkKode']),
                'bkJenis'           => trim($data['bkJenis']),
                'bkJudul'           => trim($data['bkJudul']),
                'bkSubJudul'        => !empty($data['bkSubJudul']) ? trim($data['bkSubJudul']) : null,
                'bkBahasa'          => !empty($data['bkBahasa']) ? trim($data['bkBahasa']) : null,
                'bkKodeKlasifiasi'  => !empty($data['bkKodeKlasifiasi']) ? trim($data['bkKodeKlasifiasi']) : null,
                'bkKodePanggil'     => !empty($data['bkKodePanggil']) ? trim($data['bkKodePanggil']) : null,
                'bkISBN1'           => !empty($data['bkISBN1']) ? trim($data['bkISBN1']) : null,
                'bkISBN2'           => !empty($data['bkISBN2']) ? trim($data['bkISBN2']) : null,
                'bkTerbit'          => !empty($data['bkTerbit']) ? trim($data['bkTerbit']) : null,
                'bkEdisi'           => !empty($data['bkEdisi']) ? trim($data['bkEdisi']) : null,
                'bkHalaman'         => !empty($data['bkHalaman']) ? trim($data['bkHalaman']) : null,
                'bkFormat'          => !empty($data['bkFormat']) ? trim($data['bkFormat']) : null,
                'bkPenerbit'        => !empty($data['bkPenerbit']) && is_numeric($data['bkPenerbit']) ? (int)$data['bkPenerbit'] : null,
                'bkSinopsis'        => !empty($data['bkSinopsis']) ? trim($data['bkSinopsis']) : null,
                'bkTopik'           => !empty($data['bkTopik']) && is_numeric($data['bkTopik']) ? (int)$data['bkTopik'] : null
            );

            // Update database
            $this->db->where('bkID', (int)$bkID);
            $result = $this->db->update('ref_buku', $update_data);

            if ($result) {
                log_message('info', 'Book successfully updated with ID: ' . $bkID);
                return true;
            } else {
                log_message('error', 'Failed to update book: ' . $this->db->error()['message']);
                return false;
            }
        } catch (Exception $e) {
            log_message('error', 'Error in updateBukuRef: ' . $e->getMessage());
            return false;
        }
    }

    // Method untuk cek duplikasi kode buku kecuali ID tertentu
    public function cekKodeBukuExistKecuali($bkKode, $bkID)
    {
        try {
            $this->db->select('bkID');
            $this->db->from('ref_buku');
            $this->db->where('bkKode', $bkKode);
            $this->db->where('bkID !=', $bkID);
            $query = $this->db->get();
            return $query->num_rows() > 0;
        } catch (Exception $e) {
            log_message('error', 'Error in cekKodeBukuExistKecuali: ' . $e->getMessage());
            return false;
        }
    }




    public function topik()
    {
        try {
            $query = "SELECT topikID, topikNama, topikDiskripsi FROM ref_bk_topik ORDER BY topikID DESC";
            $result = $this->db->query($query);

            if ($result) {
                return $result;
            } else {
                log_message('error', 'Query failed in topik(): ' . $this->db->error()['message']);
                return false;
            }
        } catch (Exception $e) {
            log_message('error', 'Error in topik(): ' . $e->getMessage());
            return false;
        }
    }

    // Method untuk mengambil list penerbit untuk dropdown
    public function getPenerbitList()
    {
        try {
            $query = "SELECT pnbID, pnbNama FROM ref_bk_penerbit ORDER BY pnbNama ASC";
            $result = $this->db->query($query);

            if ($result && $result->num_rows() > 0) {
                return $result->result_array();
            }

            return array();
        } catch (Exception $e) {
            log_message('error', 'Error in getPenerbitList: ' . $e->getMessage());
            return array();
        }
    }

    // Method untuk mengambil list topik untuk dropdown
    public function getTopikList()
    {
        try {
            $query = "SELECT topikID, topikNama FROM ref_bk_topik ORDER BY topikNama ASC";
            $result = $this->db->query($query);

            if ($result && $result->num_rows() > 0) {
                return $result->result_array();
            }

            return array();
        } catch (Exception $e) {
            log_message('error', 'Error in getTopikList: ' . $e->getMessage());
            return array();
        }
    }

    // Method untuk menambahkan topik baru
    public function tambahTopik($data)
    {
        try {
            // Insert ke database
            $result = $this->db->insert('ref_bk_topik', $data);

            if ($result) {
                $insert_id = $this->db->insert_id();
                log_message('info', 'Topik successfully added with ID: ' . $insert_id);
                return $insert_id;
            } else {
                log_message('error', 'Failed to insert topik: ' . $this->db->error()['message']);
                return false;
            }
        } catch (Exception $e) {
            log_message('error', 'Error in tambahTopik: ' . $e->getMessage());
            return false;
        }
    }

    public function getDetailTopik($topikID)
    {
        try {
            if (empty($topikID)) {
                return false;
            }

            $query = "SELECT topikID, topikNama, topikDiskripsi FROM ref_bk_topik WHERE topikID = ?";
            $result = $this->db->query($query, array($topikID));

            if ($result && $result->num_rows() > 0) {
                return $result->row_array();
            } else {
                log_message('debug', 'No topik found with ID: ' . $topikID);
                return false;
            }
        } catch (Exception $e) {
            log_message('error', 'Error in getDetailTopik: ' . $e->getMessage());
            return false;
        }
    }

    public function getLastTopikID()
    {
        // Ambil topikID terakhir dari tabel ref_bk_topik
        $this->db->select('topikID');
        $this->db->order_by('topikID', 'DESC');
        $this->db->limit(1);
        $query = $this->db->get('ref_bk_topik');

        if ($query->num_rows() > 0) {
            // Ambil topikID terakhir dan ambil angka setelah angka 2
            $row = $query->row();
            return (int)substr($row->topikID, 1); // Menghilangkan angka 2 di depan
        } else {
            return 0; // Jika belum ada data, mulai dari 0
        }
    }



    // Method untuk mengecek apakah nama topik sudah ada
    public function cekTopikExist($topikNama)
    {
        try {
            $query = "SELECT COUNT(*) as total FROM ref_bk_topik WHERE topikNama = ?";
            $result = $this->db->query($query, array($topikNama))->row_array();
            return $result['total'] > 0;
        } catch (Exception $e) {
            log_message('error', 'Error in cekTopikExist: ' . $e->getMessage());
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


    public function getPenerbit()
    {
        try {
            $query = "SELECT pnbID, pnbNama, pnbAlamat, kotaNama, propNama 
                  FROM ref_bk_penerbit 
                  LEFT JOIN vKota ON pnbKota = kotaKode 
                  ORDER BY pnbID DESC";
            $result = $this->db->query($query);

            if ($result) {
                return $result;
            } else {
                log_message('error', 'Query failed in getPenerbit(): ' . $this->db->error()['message']);
                return false;
            }
        } catch (Exception $e) {
            log_message('error', 'Error in getPenerbit(): ' . $e->getMessage());
            return false;
        }
    }

    // Method untuk mengambil detail penerbit berdasarkan ID
    public function getDetailPenerbit($pnbID)
    {
        try {
            if (empty($pnbID)) {
                return false;
            }

            $query = "SELECT pnbID, pnbNama, pnbAlamat, kotaNama, propNama, pnbKota
                  FROM ref_bk_penerbit 
                  LEFT JOIN vKota ON pnbKota = kotaKode 
                  WHERE pnbID = ?";
            $result = $this->db->query($query, array($pnbID));

            if ($result && $result->num_rows() > 0) {
                return $result->row_array();
            } else {
                log_message('debug', 'No penerbit found with ID: ' . $pnbID);
                return false;
            }
        } catch (Exception $e) {
            log_message('error', 'Error in getDetailPenerbit: ' . $e->getMessage());
            return false;
        }
    }

    // Method untuk menambahkan penerbit baru
    public function tambahPenerbit($data)
    {
        try {
            // Insert ke database
            $result = $this->db->insert('ref_bk_penerbit', $data);

            if ($result) {
                $insert_id = $this->db->insert_id();
                log_message('info', 'Penerbit successfully added with ID: ' . $insert_id);
                return $insert_id;
            } else {
                log_message('error', 'Failed to insert penerbit: ' . $this->db->error()['message']);
                return false;
            }
        } catch (Exception $e) {
            log_message('error', 'Error in tambahPenerbit: ' . $e->getMessage());
            return false;
        }
    }

    // Method untuk mengecek apakah nama penerbit sudah ada
    public function cekPenerbitExist($pnbNama)
    {
        try {
            $query = "SELECT COUNT(*) as total FROM ref_bk_penerbit WHERE pnbNama = ?";
            $result = $this->db->query($query, array($pnbNama))->row_array();
            return $result['total'] > 0;
        } catch (Exception $e) {
            log_message('error', 'Error in cekPenerbitExist: ' . $e->getMessage());
            return false;
        }
    }

    // Method untuk update penerbit
    public function updatePenerbit($pnbID, $data)
    {
        try {
            // Ensure the penerbit ID is valid
            if (empty($pnbID) || !is_numeric($pnbID)) {
                return false;
            }

            // Perform the update
            $this->db->where('pnbID', $pnbID);
            $result = $this->db->update('ref_bk_penerbit', $data);
            return $result;
        } catch (Exception $e) {
            log_message('error', 'Error in updatePenerbit: ' . $e->getMessage());
            return false;
        }
    }

    // Method untuk cek penerbit exist kecuali ID tertentu (untuk edit)
    public function cekPenerbitExistKecuali($pnbNama, $pnbID)
    {
        try {
            $this->db->select('pnbID');
            $this->db->from('ref_bk_penerbit');
            $this->db->where('pnbNama', $pnbNama);
            $this->db->where('pnbID !=', $pnbID);
            $query = $this->db->get();
            return $query->num_rows() > 0;
        } catch (Exception $e) {
            log_message('error', 'Error in cekPenerbitExistKecuali: ' . $e->getMessage());
            return false;
        }
    }

    // Method untuk mengambil data kota untuk dropdown
    public function getKotaList()
    {
        try {
            $query = "SELECT kotaKode, kotaNama, propNama FROM vKota ORDER BY kotaNama ASC";
            $result = $this->db->query($query);

            if ($result && $result->num_rows() > 0) {
                return $result->result_array();
            }

            return array();
        } catch (Exception $e) {
            log_message('error', 'Error in getKotaList: ' . $e->getMessage());
            return array();
        }
    }

    // Method untuk mengambil ID penerbit terakhir
    public function getLastPenerbitID()
    {
        try {
            $this->db->select('pnbID');
            $this->db->order_by('pnbID', 'DESC');
            $this->db->limit(1);
            $query = $this->db->get('ref_bk_penerbit');

            if ($query->num_rows() > 0) {
                $row = $query->row();
                return (int)$row->pnbID;
            } else {
                return 0; // Jika belum ada data, mulai dari 0
            }
        } catch (Exception $e) {
            log_message('error', 'Error in getLastPenerbitID: ' . $e->getMessage());
            return 0;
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
        // Ambil data buku
        $buku = $this->getBukuById($idBuku);
        if (!$buku) {
            return null;
        }

        // Buat konten JSON untuk QR
        $qrContent = json_encode([
            "id"        => $buku['idBuku'],
            "judul"     => $buku['judulBuku'],
            "pengarang" => $buku['pengarang'],
            "penerbit"  => $buku['penerbit'],
            "tahun"     => $buku['thnTerbit'],
            "isbn"      => $buku['isbn'],
            "klasifikasi" => $buku['
            
            ']
        ], JSON_UNESCAPED_UNICODE);

        // Generate QR (pakai library CI3 ciqrcode)
        $this->load->library('ciqrcode');
        $params['data'] = $qrContent;
        $params['level'] = 'H';
        $params['size'] = 10;
        $params['savename'] = FCPATH . 'uploads/qrcode/qrcode_' . $idBuku . '.png';

        if ($this->ciqrcode->generate($params)) {
            // Convert ke base64 biar bisa dikirim AJAX
            return base64_encode(file_get_contents($params['savename']));
        }

        return null;
    }

    public function generateBarcode($barcode_data)
    {
        try {
            // Clean barcode data (remove any formatting)
            $clean_barcode = preg_replace('/[^0-9]/', '', $barcode_data);

            // Validate barcode length
            if (strlen($clean_barcode) !== 13) {
                log_message('error', 'Invalid barcode length for EAN-13 generation: ' . $barcode_data);
                return null;
            }

            // Create barcode directory if it doesn't exist
            $barcode_dir = FCPATH . 'uploads/barcodes/';
            if (!is_dir($barcode_dir)) {
                mkdir($barcode_dir, 0755, true);
            }

            // Generate filename
            $filename = 'barcode_' . $clean_barcode . '.png';
            $filepath = $barcode_dir . $filename;

            // Generate EAN-13 barcode for any 13-digit number
            $barcode_image = $this->generateEAN13Barcode($clean_barcode, $filepath);

            if ($barcode_image && file_exists($filepath)) {
                // Convert to base64
                $barcode_base64 = base64_encode(file_get_contents($filepath));
                // Clean up file after a short delay (optional, for debugging you might want to keep files)
                // unlink($filepath);
                return $barcode_base64;
            }

            return null;
        } catch (Exception $e) {
            log_message('error', 'Error generating EAN-13 barcode: ' . $e->getMessage());
            return null;
        }
    }

    // Generate EAN-13 barcode for any 13-digit number (not just ISBN)
    private function generateEAN13Barcode($barcode_number, $filepath)
    {
        try {
            // EAN-13 patterns for digits
            $left_odd = array(
                '0' => '0001101',
                '1' => '0011001',
                '2' => '0010011',
                '3' => '0111101',
                '4' => '0100011',
                '5' => '0110001',
                '6' => '0101111',
                '7' => '0111011',
                '8' => '0110111',
                '9' => '0001011'
            );

            $left_even = array(
                '0' => '0100111',
                '1' => '0110011',
                '2' => '0011011',
                '3' => '0100001',
                '4' => '0011101',
                '5' => '0111001',
                '6' => '0000101',
                '7' => '0010001',
                '8' => '0001001',
                '9' => '0010111'
            );

            $right = array(
                '0' => '1110010',
                '1' => '1100110',
                '2' => '1101100',
                '3' => '1000010',
                '4' => '1011100',
                '5' => '1001110',
                '6' => '1010000',
                '7' => '1000100',
                '8' => '1001000',
                '9' => '1110100'
            );

            // Pattern for first digit (determines left side encoding)
            $first_digit_patterns = array(
                '0' => 'OOOOOO',
                '1' => 'OOEOEE',
                '2' => 'OOEEOE',
                '3' => 'OOEEEO',
                '4' => 'OEOOEE',
                '5' => 'OEEOOE',
                '6' => 'OEEEOO',
                '7' => 'OEOEOE',
                '8' => 'OEOEEO',
                '9' => 'OEEOEO'
            );

            // Build barcode pattern
            $barcode_pattern = '101'; // Start guard

            $first_digit = $barcode_number[0];
            $pattern = $first_digit_patterns[$first_digit];

            // Left side (6 digits)
            for ($i = 1; $i <= 6; $i++) {
                $digit = $barcode_number[$i];
                if ($pattern[$i - 1] == 'O') {
                    $barcode_pattern .= $left_odd[$digit];
                } else {
                    $barcode_pattern .= $left_even[$digit];
                }
            }

            $barcode_pattern .= '01010'; // Center guard

            // Right side (6 digits)
            for ($i = 7; $i <= 12; $i++) {
                $barcode_pattern .= $right[$barcode_number[$i]];
            }

            $barcode_pattern .= '101'; // End guard

            // Create image
            return $this->createBarcodeImage($barcode_number, $barcode_pattern, $filepath);
        } catch (Exception $e) {
            log_message('error', 'Error generating EAN-13 barcode: ' . $e->getMessage());
            return false;
        }
    }

    // Create the actual barcode image with flexible formatting (clean, no red lines)
    private function createBarcodeImage($barcode_number, $pattern, $filepath)
    {
        try {
            $bar_width = 2; // Width of each bar
            $height = 100;   // Height of barcode
            $text_height = 30; // Height for text area
            $total_width = strlen($pattern) * $bar_width;
            $total_height = $height + $text_height;

            // Create image with white background only
            $image = imagecreate($total_width + 40, $total_height); // Add padding

            // Colors - only black and white, no red
            $white = imagecolorallocate($image, 255, 255, 255);
            $black = imagecolorallocate($image, 0, 0, 0);

            // Fill background with pure white
            imagefill($image, 0, 0, $white);

            // Draw clean barcode bars - only black vertical lines
            $x = 20; // Start position with padding
            for ($i = 0; $i < strlen($pattern); $i++) {
                if ($pattern[$i] == '1') {
                    // Draw only vertical black bars, no additional lines
                    imagefilledrectangle($image, $x, 10, $x + $bar_width - 1, $height, $black);
                }
                $x += $bar_width;
            }

            // Determine what type of barcode this is and format accordingly
            $display_text = $this->formatBarcodeForDisplay($barcode_number);

            // Add clean text below barcode - no lines or decorations
            imagestring($image, 3, 25, $height + 5, $display_text['main'], $black);
            imagestring($image, 2, 30, $height + 18, $barcode_number, $black);

            // Save image as clean PNG
            $result = imagepng($image, $filepath);
            imagedestroy($image);

            return $result;
        } catch (Exception $e) {
            log_message('error', 'Error creating barcode image: ' . $e->getMessage());
            return false;
        }
    }

    // Format barcode number for display based on prefix
    private function formatBarcodeForDisplay($barcode_number)
    {
        $prefix = substr($barcode_number, 0, 3);

        // Check if it's an ISBN (starts with 978 or 979)
        if ($prefix === '978' || $prefix === '979') {
            $formatted = 'ISBN ' . substr($barcode_number, 0, 3) . '-' . substr($barcode_number, 3, 1) . '-' .
                substr($barcode_number, 4, 6) . '-' . substr($barcode_number, 10, 2) . '-' . substr($barcode_number, 12, 1);
        }
        // Check if it's internal use (200-209)
        elseif ($prefix >= '200' && $prefix <= '209') {
            $formatted = 'INTERNAL ' . substr($barcode_number, 0, 3) . '-' . substr($barcode_number, 3, 4) . '-' .
                substr($barcode_number, 7, 5) . '-' . substr($barcode_number, 12, 1);
        }
        // Other country codes
        else {
            $country = $this->getCountryByPrefix($prefix);
            $formatted = $country . ' ' . substr($barcode_number, 0, 3) . '-' . substr($barcode_number, 3, 4) . '-' .
                substr($barcode_number, 7, 5) . '-' . substr($barcode_number, 12, 1);
        }

        return array(
            'main' => $formatted,
            'type' => $this->getBarcodeType($prefix)
        );
    }

    // Get country/type by prefix
    private function getCountryByPrefix($prefix)
    {
        $countries = array(
            '690' => 'CHINA',
            '691' => 'CHINA',
            '692' => 'CHINA',
            '693' => 'CHINA',
            '694' => 'CHINA',
            '695' => 'CHINA',
            '880' => 'KOREA',
            '885' => 'KOREA',
            '899' => 'INDONESIA',
            '471' => 'TAIWAN',
            '489' => 'HONG KONG',
            '600' => 'S.AFRICA',
            '601' => 'S.AFRICA'
        );

        return isset($countries[$prefix]) ? $countries[$prefix] : 'ISBN';
    }

    // Get barcode type by prefix  
    private function getBarcodeType($prefix)
    {
        if ($prefix === '978' || $prefix === '979') {
            return 'ISBN';
        } elseif ($prefix >= '200' && $prefix <= '209') {
            return 'INTERNAL';
        } else {
            return 'EAN-13';
        }
    }

    // Generate a simple pattern for barcode (replace with proper barcode algorithm)
    private function generateBarcodePattern($data)
    {
        $pattern = '';

        // Simple pattern generation based on ASCII values
        foreach (str_split($data) as $char) {
            $ascii = ord($char);
            $binary = str_pad(decbin($ascii % 16), 4, '0', STR_PAD_LEFT);
            $pattern .= $binary;
        }

        // Ensure minimum length
        while (strlen($pattern) < 80) {
            $pattern .= '0101';
        }

        return substr($pattern, 0, 120); // Limit length
    }

    // Alternative method using external barcode library (recommended)
    public function generateBarcodeWithLibrary($data, $type = 'CODE128')
    {
        try {
            // If you install a barcode library like php-barcode-generator
            // composer require picqer/php-barcode-generator

            /*
        $generator = new \Picqer\Barcode\BarcodeGeneratorPNG();
        $barcode_image = $generator->getBarcode($data, $generator::TYPE_CODE_128);
        return base64_encode($barcode_image);
        */

            // For now, use the simple method
            return $this->generateBarcode($data);
        } catch (Exception $e) {
            log_message('error', 'Error generating barcode with library: ' . $e->getMessage());
            return null;
        }
    }

    // Method to get barcode data for a book (prioritize ISBN or generate random)
    public function getBarcodeDataForBook($bookId)
    {
        try {
            $book = $this->getBukuById($bookId);
            if (!$book) {
                return null;
            }

            // Check if book has ISBN
            if (!empty($book['isbn'])) {
                // Clean ISBN (remove hyphens/spaces if any)
                $isbn = preg_replace('/[^0-9]/', '', $book['isbn']);

                // Validate ISBN length (should be 13 digits for EAN-13)
                if (strlen($isbn) === 13) {
                    return $isbn;
                } elseif (strlen($isbn) === 10) {
                    // Convert ISBN-10 to ISBN-13 if needed
                    return $this->convertISBN10to13($isbn);
                }
            }

            // Generate random 13-digit barcode (not restricted to 978)
            return $this->generateRandomBarcode($bookId);
        } catch (Exception $e) {
            log_message('error', 'Error getting barcode data for book: ' . $e->getMessage());
            return null;
        }
    }

    // Generate random 13-digit barcode with various prefixes
    private function generateRandomBarcode($bookId)
    {
        // Various country/product codes for different types
        $prefixes = [
            '200',
            '201',
            '202',
            '203',
            '204',
            '205',
            '206',
            '207',
            '208',
            '209', // Internal use
            '690',
            '691',
            '692',
            '693',
            '694',
            '695',  // China
            '880',
            '885',  // South Korea  
            '899',         // Indonesia
            '471',         // Taiwan
            '489',         // Hong Kong
            '600',
            '601'   // South Africa
        ];

        // Select random prefix
        $prefix = $prefixes[array_rand($prefixes)];

        // Generate middle part (book ID + random)
        $middle = str_pad($bookId, 4, '0', STR_PAD_LEFT);
        $random = str_pad(mt_rand(0, 99999), 5, '0', STR_PAD_LEFT);

        // Combine prefix + middle + random (12 digits total)
        $barcode_12 = $prefix . $middle . $random;

        // Calculate check digit for EAN-13
        $checkDigit = $this->calculateEAN13CheckDigit($barcode_12);

        return $barcode_12 . $checkDigit;
    }

    // Calculate EAN-13 check digit
    private function calculateEAN13CheckDigit($barcode_12)
    {
        $sum = 0;
        for ($i = 0; $i < 12; $i++) {
            $digit = (int)$barcode_12[$i];
            if ($i % 2 == 0) {
                $sum += $digit;
            } else {
                $sum += $digit * 3;
            }
        }

        $checkDigit = (10 - ($sum % 10)) % 10;
        return $checkDigit;
    }

    // Convert ISBN-10 to ISBN-13
    private function convertISBN10to13($isbn10)
    {
        // Remove check digit and add 978 prefix
        $isbn13 = '978' . substr($isbn10, 0, 9);

        // Calculate new check digit
        $sum = 0;
        for ($i = 0; $i < 12; $i++) {
            $sum += $isbn13[$i] * (($i % 2 == 0) ? 1 : 3);
        }
        $checkDigit = (10 - ($sum % 10)) % 10;

        return $isbn13 . $checkDigit;
    }
}
