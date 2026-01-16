<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Manajemen_user extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // Cek apakah sudah login DAN apakah role-nya admin
        if (!$this->session->userdata('logged_in') || $this->session->userdata('role') !== 'admin') {
            // Jika bukan admin, tendang ke dashboard atau tampilkan Error 404
            $this->session->set_flashdata('error', 'Anda tidak memiliki akses ke halaman tersebut!');
            redirect('dashboard');
        }
    }

    public function index() {
        // Tampilkan data semua user/owner dan status langganannya
        $data['users'] = $this->db->get_where('user', ['role' => 'owner'])->result();
        $this->load->view('admin/manajemen_user_view', $data);
    }
}