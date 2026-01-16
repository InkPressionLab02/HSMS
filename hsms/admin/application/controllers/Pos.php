<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pos extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // Load library dan model yang dibutuhkan
        $this->load->model('M_auth');

        // Proteksi login
        if (!$this->session->userdata('id_user')) {
            $this->session->set_flashdata('error', 'Silahkan login terlebih dahulu');
            redirect('auth');
        }
    }

    // Halaman utama POS
    public function index() { 
        $id_user = $this->session->userdata('id_user'); 
        
        // Ambil produk milik toko ini sesuai database db_hsms
        $data['produk'] = $this->db->get_where('produk', ['id_user' => $id_user])->result_array(); 
        
        // Ambil metode pembayaran aktif
        $data['metode'] = $this->db->get_where('metode_pembayaran', ['id_user' => $id_user, 'is_active' => 1])->result_array(); 

        // Memuat view
        $this->load->view('pos_page', $data); 
    }

    // Fungsi simpan transaksi
    public function simpan_transaksi() { 
        $id_user = $this->session->userdata('id_user'); 
        $total_harga = $this->input->post('total_harga'); 
        $uang_dibayar = $this->input->post('uang_dibayar'); 
        
        // Mengambil data keranjang dari input hidden (format JSON dari JavaScript)
        $cart_data = json_decode($this->input->post('cart_data'), true);

        if (empty($cart_data)) {
            $this->session->set_flashdata('error', 'Keranjang masih kosong!');
            redirect('pos');
        }

        // 1. Simpan Header Transaksi ke tabel 'transaksi'
        $data_transaksi = [ 
            'no_invoice'          => 'INV-' . strtoupper(uniqid()), 
            'id_user'             => $id_user, 
            'total_harga'         => $total_harga, 
            'id_metode'           => $this->input->post('id_metode'), 
            'uang_dibayar'        => $uang_dibayar, 
            'kembalian_transaksi' => $uang_dibayar - $total_harga, 
            'tanggal_transaksi'   => date('Y-m-d H:i:s') 
        ]; 
        $this->db->insert('transaksi', $data_transaksi); 
        $id_transaksi = $this->db->insert_id(); 

        // 2. Simpan Detail & Update Stok
        foreach ($cart_data as $item) { 
            $detail = [ 
                'id_transaksi'       => $id_transaksi, 
                'id_produk'          => $item['id'], 
                'jumlah'             => $item['qty'], 
                'harga_jual_beli'    => $item['harga'], 
                'subtotal_transaksi' => $item['qty'] * $item['harga'] 
            ]; 
            $this->db->insert('detail_transaksi', $detail); 

            // Potong stok produk di tabel produk secara otomatis
            $this->db->set('stok_produk', 'stok_produk - ' . (int)$item['qty'], FALSE); 
            $this->db->where('id_produk', $item['id']); 
            $this->db->update('produk'); 
        } 

        $this->session->set_flashdata('success', 'Transaksi Berhasil Disimpan!');
        redirect('pos/success/' . $id_transaksi); 
    }

    public function success($id_transaksi) {
        $data['transaksi'] = $this->db->get_where('transaksi', ['id_transaksi' => $id_transaksi])->row_array();
        echo "<h3>Transaksi Berhasil!</h3>";
        echo "No. Invoice: " . $data['transaksi']['no_invoice'] . "<br>";
        echo "<a href='".base_url('pos')."'>Kembali ke Kasir</a>";
    }
}