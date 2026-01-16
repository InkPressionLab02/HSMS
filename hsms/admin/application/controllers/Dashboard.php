<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->library('session');
        $this->load->model('M_auth'); // Pastikan M_auth dimuat
        $this->load->helper('url');

        // PENGAMAN DASHBOARD: Cek Sesi
        if ($this->session->userdata('logged_in') != TRUE) {
            $this->session->set_flashdata('error', 'Silahkan login untuk mengakses Dashboard.');
            redirect(site_url('login'));
        }
    }

    public function index() {
        // 1. Ambil ID User dari Sesi
        $id_user = $this->session->userdata('id_user');

        // 2. Ambil Data User Lengkap dari Model
        $profil_lengkap = $this->M_auth->get_user_by_id($id_user);
        
        // Data Dummy Statistik (Hanya untuk tampilan)
        $stat = (object)[
            'pendapatan' => 1920000,
            'terjual'    => 60,
            'transaksi'  => 20
        ];

        // 3. Kirim Data ke View
        $data = array(
            'title'  => 'Dashboard Owner',
            'profil' => $profil_lengkap, // Data user lengkap yang diambil dari DB
            'stat'   => $stat            // Data statistik
        );

        $this->load->view('dashboard_view', $data); 
    }
}