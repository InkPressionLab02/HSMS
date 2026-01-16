<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Notifikasi extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model(['M_auth', 'M_notifikasi']);
        if (!$this->session->userdata('id_user')) {
            redirect('auth');
        }
    }

    public function index() {
        $id_user = $this->session->userdata('id_user');
        
        $data['title'] = "Pusat Notifikasi | STORE HSMS";
        $data['stok_notif'] = $this->M_notifikasi->get_stok_peringatan($id_user);

        $this->load->view('layout/header', $data);
        $this->load->view('layout/sidebar');
        $this->load->view('notifikasi_page', $data);
        $this->load->view('layout/footer');
    }
}