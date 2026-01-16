<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Langganan extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('M_auth');
        if (!$this->session->userdata('logged_in')) redirect('auth');
    }

    public function index() {
        $data['title'] = "Berlangganan Premium | HSMS";
        $this->load->view('layout/header', $data);
        $this->load->view('layout/sidebar');
        $this->load->view('langganan_view', $data);
        $this->load->view('layout/footer');
    }

    public function proses_bayar() {
        $id_user = $this->session->userdata('id_user');
        $paket = $this->input->post('paket'); // 1, 3, 12 bulan
        $metode = $this->input->post('metode');

        // Simulasi Harga
        $harga = 0;
        if($paket == 1) $harga = 50000;
        elseif($paket == 3) $harga = 135000;
        elseif($paket == 12) $harga = 480000;

        // 1. Simpan Riwayat Pembayaran
        $data_bayar = [
            'id_user' => $id_user,
            'paket' => $paket . ' Bulan',
            'metode_bayar' => $metode,
            'total_harga' => $harga,
            'status_pembayaran' => 'success' // Kita buat otomatis success untuk simulasi
        ];
        $this->db->insert('pembayaran_langganan', $data_bayar);

        // 2. AKTIVASI OTOMATIS: Update Status User
        if ($this->M_auth->aktivasi_premium($id_user, $paket)) {
            $this->session->set_flashdata('success', 'Pembayaran Berhasil! Akun Anda kini Premium selama '.$paket.' bulan.');
            redirect('dashboard');
        }
    }
}