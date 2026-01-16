<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pos extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        // Load model dan library yang dibutuhkan
        $this->load->model('M_auth');
        $this->load->library('session');

        // Proteksi Halaman: Hanya user yang sudah login bisa akses
        if (!$this->session->userdata('id_user')) {
            $this->session->set_flashdata('error', 'Silahkan login terlebih dahulu untuk mengakses fitur Kasir.');
            redirect('auth');
        }
    }

    /**
     * Menampilkan halaman utama Kasir (Point of Sale)
     */
    public function index()
    {
        $id_user = $this->session->userdata('id_user');

        // Mengambil data produk milik user yang sedang login
        $data['produk'] = $this->M_auth->get_all_produk($id_user);

        // Mengambil data metode pembayaran (Tunai, Transfer, dll)
        $data['metode'] = $this->M_auth->get_metode_pembayaran();

        $data['title']  = "Kasir POS | STORE HSMS";

        // Load view secara modular
        $this->load->view('layout/header', $data);
        $this->load->view('layout/sidebar');
        $this->load->view('pos_page', $data);
        $this->load->view('layout/footer');
    }

    /**
     * Memproses penyimpanan transaksi ke Database
     */
    public function simpan_transaksi()
    {
        $id_user      = $this->session->userdata('id_user');
        $id_produk    = $this->input->post('id_produk'); // Array dari view
        $qty_input    = $this->input->post('qty');       // Array dari view
        $total_harga  = $this->input->post('total_harga');
        $uang_dibayar = $this->input->post('uang_dibayar');
        $id_metode    = $this->input->post('id_metode');
        $kembalian    = $uang_dibayar - $total_harga;

        // --- LOGIKA LIMITASI SUBSCRIPTION ---
        $status = $this->M_auth->get_user_subscription($id_user);
        $total_transaksi_hari_ini = $this->M_auth->count_transaksi_hari_ini($id_user);

        if ($status == 'training' && $total_transaksi_hari_ini >= 20) {
            $this->session->set_flashdata('error', 'Batas transaksi harian tercapai (Maks 20 untuk akun Training). Silakan upgrade ke Premium!');
            redirect('pos');
        }
        // --- END LOGIKA LIMITASI ---

        // ... (kode asli simpan_transaksi Anda tetap di bawah ini)
        $id_produk    = $this->input->post('id_produk');
        $qty_input    = $this->input->post('qty');



        // Validasi: Pastikan keranjang tidak kosong
        if (empty($id_produk)) {
            $this->session->set_flashdata('error', 'Transaksi gagal! Keranjang belanja tidak boleh kosong.');
            redirect('pos');
        }

        // --- MULAI DATABASE TRANSACTION ---
        // Menjamin jika satu proses gagal, semua perubahan dibatalkan (Rollback)
        $this->db->trans_start();

        $total_modal_gabungan = 0;
        $data_detail_batch    = [];

        // 1. Loop Data Produk untuk hitung Modal & siapkan Detail Transaksi
        foreach ($id_produk as $key => $id) {
            // Ambil data produk terbaru dari DB untuk harga modal & stok
            $p = $this->db->get_where('produk', ['id_produk' => $id])->row();

            if ($p) {
                $h_modal_satuan = $p->harga_modal;
                $h_jual_satuan  = $p->harga_jual;
                $qty_beli       = $qty_input[$key];

                // Akumulasi modal total untuk transaksi ini
                $total_modal_gabungan += ($h_modal_satuan * $qty_beli);

                // Hitung subtotal dan laba per item
                $subtotal_item = $h_jual_satuan * $qty_beli;
                $laba_item     = ($h_jual_satuan - $h_modal_satuan) * $qty_beli;

                // Masukkan ke array batch untuk detail_transaksi
                $data_detail_batch[] = [
                    'id_produk'          => $id,
                    'qty'                => $qty_beli,
                    'jumlah'             => $qty_beli,
                    'harga_jual_beli'    => $h_jual_satuan,
                    'harga_modal_beli'   => $h_modal_satuan,
                    'subtotal_transaksi' => $subtotal_item,
                    'laba_subtotal'      => $laba_item,
                    'pajak_transaksi'    => 0
                ];
            }
        }

        // 2. Hitung Laba Bersih Transaksi ini
        $laba_bersih_transaksi = $total_harga - $total_modal_gabungan;

        // 3. Simpan ke tabel 'transaksi' (Header)
        $data_transaksi = [
            'no_invoice'          => 'INV-' . date('YmdHis'),
            'id_user'             => $id_user,
            'total_harga'         => $total_harga,
            'total_modal'         => $total_modal_gabungan,
            'laba_bersih'         => $laba_bersih_transaksi,
            'id_metode'           => $id_metode,
            'uang_dibayar'        => $uang_dibayar,
            'kembalian_transaksi' => $kembalian,
            'tanggal_transaksi'   => date('Y-m-d H:i:s')
        ];

        $this->db->insert('transaksi', $data_transaksi);
        $id_transaksi_baru = $this->db->insert_id(); // Ambil ID transaksi yang baru saja masuk

        // 4. Simpan ke tabel 'detail_transaksi' & Update Stok Produk
        foreach ($data_detail_batch as $detail) {
            $detail['id_transaksi'] = $id_transaksi_baru;
            $this->db->insert('detail_transaksi', $detail);

            // Update Stok: Mengurangi stok di tabel produk
            $this->db->set('stok_produk', 'stok_produk - ' . $detail['qty'], FALSE);
            $this->db->where('id_produk', $detail['id_produk']);
            $this->db->update('produk');
        }

        // --- SELESAIKAN TRANSACTION ---
        $this->db->trans_complete();

        // 5. Cek Status Transaksi
        if ($this->db->trans_status() === FALSE) {
            // Jika ada error di salah satu query, tampilkan pesan error
            $this->session->set_flashdata('error', 'Sistem Gagal memproses transaksi. Silahkan coba lagi.');
        } else {
            // Jika sukses semua
            $this->session->set_flashdata('success', 'Transaksi ' . $data_transaksi['no_invoice'] . ' Berhasil Disimpan!');
        }

        redirect('pos');
    }
}
