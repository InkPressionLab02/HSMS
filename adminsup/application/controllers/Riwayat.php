<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Riwayat extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        // 1. Proteksi Login (Konsisten dengan controller Pos)
        if (!$this->session->userdata('id_user')) {
            $this->session->set_flashdata('error', 'Silahkan login terlebih dahulu');
            redirect('auth'); // Sesuaikan dengan nama controller login Anda (auth/login)
        }

        // 2. Load Model
        $this->load->model('M_auth');
    }

    /**
     * Menampilkan daftar semua transaksi
     */
    public function index()
    {
        $id_user = $this->session->userdata('id_user');

        // Ambil input tanggal dari form filter (jika ada)
        $tgl_mulai = $this->input->get('tgl_mulai');
        $tgl_selesai = $this->input->get('tgl_selesai');

        if ($tgl_mulai && $tgl_selesai) {
            // Jika user memfilter tanggal
            $this->db->where('DATE(tanggal_transaksi) >=', $tgl_mulai);
            $this->db->where('DATE(tanggal_transaksi) <=', $tgl_selesai);
        } else {
            // Default: Tampilkan transaksi bulan ini saja agar tidak terlalu banyak
            $this->db->where('MONTH(tanggal_transaksi)', date('m'));
            $this->db->where('YEAR(tanggal_transaksi)', date('Y'));
        }

        $data['riwayat'] = $this->M_auth->get_riwayat_penjualan($id_user);
        $data['title']   = "Riwayat Penjualan | STORE HSMS";

        $this->load->view('layout/header', $data);
        $this->load->view('layout/sidebar');
        $this->load->view('riwayat_penjualan', $data);
        $this->load->view('layout/footer');
    }

    /**
     * Menampilkan rincian item dalam satu transaksi
     */
    public function detail($id_transaksi)
    {
        $id_user = $this->session->userdata('id_user');

        // 1. Ambil Header Transaksi (Proteksi: harus milik user yang login)
        $transaksi = $this->M_auth->get_transaksi_by_id($id_transaksi, $id_user);

        if (!$transaksi) {
            $this->session->set_flashdata('error', 'Data transaksi tidak ditemukan.');
            redirect('riwayat');
        }

        // 2. Ambil List Produk yang terjual
        $data['transaksi'] = $transaksi;
        $data['detail']    = $this->M_auth->get_detail_transaksi($id_transaksi);
        $data['title']     = "Detail " . $transaksi->no_invoice;

        // 3. Memanggil layout lengkap agar CSS & Sidebar muncul
        $this->load->view('layout/header', $data);
        $this->load->view('layout/sidebar');
        $this->load->view('detail_riwayat', $data);
        $this->load->view('layout/footer');
    }
}
