<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Awasi_langganan extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_auth');
        $this->load->library('session');

        // Proteksi: Jika bukan admin, tendang ke dashboard
        if ($this->session->userdata('role') !== 'admin') {
            redirect('dashboard');
        }
    }

    public function index()
    {
        $data['title'] = "Monitoring Langganan";

        // Query untuk mengambil owner dan bukti pembayaran TERBARU
        $this->db->select('u.*, p.bukti_langganan, p.status_pembayaran');
        $this->db->from('user u'); // Nama tabel user Anda adalah 'user'

        // JOIN ke tabel pembayaran, tapi hanya ambil ID pembayaran yang paling besar (terbaru)
        $this->db->join('(SELECT id_user, bukti_langganan, status_pembayaran 
                      FROM pembayaran_langganan 
                      WHERE id_bayar IN (SELECT MAX(id_bayar) FROM pembayaran_langganan GROUP BY id_user)
                     ) p', 'u.id_user = p.id_user', 'left');

        $this->db->where('u.role', 'owner');
        $data['owners'] = $this->db->get()->result();

        $this->load->view('layout/header', $data);
        $this->load->view('layout/sidebar');
        $this->load->view('awasi_view', $data);
        $this->load->view('layout/footer');
    }

    // Fungsi Aktifkan Premium Manual
    public function aktifkan_premium()
    {
        $id_user = $this->input->post('id_user');
        $bulan   = $this->input->post('paket'); // Mengambil 1, 3, atau 12

        // Hitung tanggal berakhir dari sekarang
        $tgl_berakhir = date('Y-m-d H:i:s', strtotime("+$bulan months"));

        $data = [
            'subscription_status' => 'premium',
            'subscription_until'  => $tgl_berakhir
        ];

        $this->db->where('id_user', $id_user);
        if ($this->db->update('user', $data)) {
            $this->session->set_flashdata('success', 'Akses Premium berhasil diaktifkan selama ' . $bulan . ' bulan.');
        } else {
            $this->session->set_flashdata('error', 'Gagal memperbarui status.');
        }
        redirect('awasi_langganan');
    }

    public function matikan_premium($id_user)
    {
        $data = [
            'subscription_status' => 'training', // Kembali ke mode training (terbatas)
            'subscription_until'  => NULL
        ];

        $this->db->where('id_user', $id_user);
        $this->db->update('user', $data);
        $this->session->set_flashdata('success', 'Status Premium telah dicabut.');
        redirect('awasi_langganan');
    }
}
