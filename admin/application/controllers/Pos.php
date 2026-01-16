<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pos extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_auth');
        if (!$this->session->userdata('id_user')) {
            redirect('auth');
        }
    }

    public function index()
    {
        $id_user = $this->session->userdata('id_user');
        $data['produk'] = $this->M_auth->get_all_produk($id_user);
        $data['metode'] = $this->M_auth->get_metode_pembayaran($id_user);
        $data['kategori'] = $this->M_auth->get_kategori($id_user);
        $data['title']  = "Kasir POS | STORE HSMS";

        $this->load->view('layout/header', $data);
        $this->load->view('layout/sidebar');
        $this->load->view('pos_page', $data);
        $this->load->view('layout/footer');
    }

    public function generate_qris()
    {
        $id_user = $this->session->userdata('id_user');
        $user = $this->db->get_where('user', ['id_user' => $id_user])->row();

        if (!$user || !$user->midtrans_server_key) {
            echo json_encode(['status' => 'error', 'message' => 'Server Key tidak ditemukan.']);
            return;
        }

        \Midtrans\Config::$serverKey = $user->midtrans_server_key;
        \Midtrans\Config::$isProduction = false;
        \Midtrans\Config::$isSanitized = true;
        \Midtrans\Config::$is3ds = true;

        $total_bayar = $this->input->post('total_bayar');
        $order_id = 'SBX-HSMS-' . time();

        $params = [
            'payment_type' => 'gopay',
            'transaction_details' => [
                'order_id' => $order_id,
                'gross_amount' => (int)$total_bayar,
            ],
        ];

        try {
            $response = \Midtrans\CoreApi::charge($params);
            echo json_encode($response);
        } catch (Exception $e) {
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
        }
    }

    public function cek_status($order_id)
    {
        $id_user = $this->session->userdata('id_user');
        $user = $this->db->get_where('user', ['id_user' => $id_user])->row();

        \Midtrans\Config::$serverKey = $user->midtrans_server_key;
        \Midtrans\Config::$isProduction = false; // SANDBOX MODE

        try {
            $status = \Midtrans\Transaction::status($order_id);
            echo json_encode(['status' => $status->transaction_status]);
        } catch (Exception $e) {
            echo json_encode(['status' => 'error']);
        }
    }

    // --- LOGIKA SIMPAN TRANSAKSI KE DATABASE ---
    public function simpan_transaksi()
    {
        $id_user      = $this->session->userdata('id_user');
        $id_produk    = $this->input->post('id_produk');
        $qty_input    = $this->input->post('qty');
        $total_harga  = $this->input->post('total_harga');
        $uang_dibayar = $this->input->post('uang_dibayar');
        $id_metode    = $this->input->post('id_metode');

        if (empty($id_produk)) {
            $this->session->set_flashdata('error', 'Keranjang kosong!');
            redirect('pos');
        }

        $this->db->trans_start();

        $total_modal = 0;
        $detail_batch = [];

        foreach ($id_produk as $key => $id) {
            $p = $this->db->get_where('produk', ['id_produk' => $id])->row();
            if ($p) {
                $qty = $qty_input[$key];
                $total_modal += ($p->harga_modal * $qty);
                $detail_batch[] = [
                    'id_produk' => $id,
                    'qty' => $qty,
                    'harga_jual_beli' => $p->harga_jual,
                    'harga_modal_beli' => $p->harga_modal,
                    'subtotal_transaksi' => ($p->harga_jual * $qty),
                    'laba_subtotal' => ($p->harga_jual - $p->harga_modal) * $qty
                ];
            }
        }

        $data_transaksi = [
            'no_invoice' => 'INV-' . date('YmdHis'),
            'id_user' => $id_user,
            'total_harga' => $total_harga,
            'total_modal' => $total_modal,
            'laba_bersih' => ($total_harga - $total_modal),
            'id_metode' => $id_metode,
            'uang_dibayar' => $uang_dibayar,
            'kembalian_transaksi' => ($uang_dibayar - $total_harga),
            'tanggal_transaksi' => date('Y-m-d H:i:s')
        ];

        $this->db->insert('transaksi', $data_transaksi);
        $ins_id = $this->db->insert_id();

        foreach ($detail_batch as $d) {
            $d['id_transaksi'] = $ins_id;
            $this->db->insert('detail_transaksi', $d);

            // Potong Stok
            $this->db->set('stok_produk', 'stok_produk - ' . $d['qty'], FALSE);
            $this->db->where('id_produk', $d['id_produk']);
            $this->db->update('produk');
        }

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            $this->session->set_flashdata('error', 'Gagal memproses transaksi.');
        } else {
            $this->session->set_flashdata('success', 'Transaksi Berhasil Disimpan!');
        }
        redirect('pos');
    }
}
