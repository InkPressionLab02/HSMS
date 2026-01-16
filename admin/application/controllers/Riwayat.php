<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Riwayat extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('id_user')) {
            $this->session->set_flashdata('error', 'Silahkan login terlebih dahulu');
            redirect('auth');
        }
        $this->load->model('M_auth');
    }

    public function index()
    {
        $id_user = $this->session->userdata('id_user');
        $tgl_mulai = $this->input->get('tgl_mulai');
        $tgl_selesai = $this->input->get('tgl_selesai');

        if ($tgl_mulai && $tgl_selesai) {
            $this->db->where('DATE(tanggal_transaksi) >=', $tgl_mulai);
            $this->db->where('DATE(tanggal_transaksi) <=', $tgl_selesai);
        } else {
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

    public function detail($id_transaksi)
    {
        $id_user = $this->session->userdata('id_user');
        $transaksi = $this->M_auth->get_transaksi_by_id($id_transaksi, $id_user);

        if (!$transaksi) {
            $this->session->set_flashdata('error', 'Data transaksi tidak ditemukan.');
            redirect('riwayat');
        }

        $data['transaksi'] = $transaksi;
        $data['detail']    = $this->M_auth->get_detail_transaksi($id_transaksi);
        $data['title']     = "Detail " . $transaksi->no_invoice;

        $this->load->view('layout/header', $data);
        $this->load->view('layout/sidebar');
        $this->load->view('detail_riwayat', $data);
        $this->load->view('layout/footer');
    }

    public function cetak_struk($id_transaksi)
    {
        $id_user = $this->session->userdata('id_user');
        $transaksi = $this->M_auth->get_transaksi_by_id($id_transaksi, $id_user);

        if (!$transaksi) {
            echo "Data tidak ditemukan.";
            return;
        }

        $data['transaksi'] = $transaksi;
        $data['detail']    = $this->M_auth->get_detail_transaksi($id_transaksi);
        $this->load->view('riwayat_cetak_struk', $data);
    }
}