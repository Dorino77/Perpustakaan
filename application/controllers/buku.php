<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Buku extends CI_Controller {

    public function index()
    {
        $this->load->model('Buku_model');
        $data['daftar_buku'] = $this->Buku_model->getAll();
        $this->load->view('buku_view', $data);
    }
}
