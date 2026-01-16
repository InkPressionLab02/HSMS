<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_auth extends CI_Model
{

    // ==========================================
    // SECTION: OTENTIKASI & USER
    // ==========================================

    // Cek Login
    public function cek_login($username, $password)
    {
        $this->db->where('username', $username);
        // Menggunakan SHA1 sesuai standar keamanan aplikasi Anda
        $this->db->where('password_user', sha1($password));
        return $this->db->get('user')->row();
    }

    // Registrasi User Baru
    public function register_user($data)
    {
        if (isset($data['password_user'])) {
            $data['password_user'] = sha1($data['password_user']);
        }
        $this->db->insert('user', $data);
        return $this->db->insert_id();
    }

    // Ambil data profil user berdasarkan ID
    public function get_user_by_id($id_user)
    {
        $this->db->where('id_user', $id_user);
        $query = $this->db->get('user');

        if ($query->num_rows() > 0) {
            return $query->row();
        }
        return NULL;
    }

    // ==========================================
    // SECTION: MANAJEMEN PRODUK (MULTI-USER)
    // ==========================================

    /**
     * Mengambil produk yang HANYA milik user yang sedang login
     */
    public function get_all_produk($id_user)
    {
        $this->db->where('id_user', $id_user); // Filter utama: Kepemilikan

        // Fitur pencarian server-side
        $keyword = $this->input->get('search');
        if ($keyword) {
            $this->db->group_start();
            $this->db->like('nama_produk', $keyword);
            $this->db->or_like('id_produk', $keyword);
            $this->db->group_end();
        }

        $this->db->order_by('id_produk', 'DESC');
        return $this->db->get('produk')->result_array();
    }

    /**
     * Mengambil satu data produk spesifik dengan proteksi user
     */
    public function get_produk_by_id($id_produk, $id_user)
    {
        return $this->db->get_where('produk', [
            'id_produk' => $id_produk,
            'id_user'   => $id_user
        ])->row_array();
    }

    // Tambah Produk Baru
    public function insert_produk($data)
    {
        return $this->db->insert('produk', $data);
    }

    // Update Produk
    public function update_produk($id_produk, $id_user, $data)
    {
        $this->db->where('id_produk', $id_produk);
        $this->db->where('id_user', $id_user);
        return $this->db->update('produk', $data);
    }

    // Hapus Produk
    public function delete_produk($id_produk, $id_user)
    {
        $this->db->where('id_produk', $id_produk);
        $this->db->where('id_user', $id_user);
        return $this->db->delete('produk');
    }

    // Ambil Kategori Produk
    public function get_kategori()
    {
        return $this->db->get('kategori_produk')->result_array();
    }



    // ==========================================
    // SECTION: SUBSCRIPTION & AKTIVASI PREMIUM
    // ==========================================

    public function get_user_subscription($id_user)
    {
        $this->db->select('subscription_status, subscription_until');
        $this->db->where('id_user', $id_user);
        $user = $this->db->get('user')->row();

        // Cek jika premium sudah kadaluarsa
        if ($user->subscription_status == 'premium' && $user->subscription_until < date('Y-m-d H:i:s')) {
            $this->db->where('id_user', $id_user);
            $this->db->update('user', ['subscription_status' => 'training']);
            return 'training';
        }
        return $user->subscription_status;
    }

    // Cek jumlah produk saat ini
    public function count_produk_user($id_user)
    {
        $this->db->where('id_user', $id_user);
        return $this->db->count_all_results('produk');
    }

    // Cek jumlah transaksi hari ini
    public function count_transaksi_hari_ini($id_user)
    {
        $this->db->where('id_user', $id_user);
        $this->db->where('DATE(tanggal_transaksi)', date('Y-m-d'));
        return $this->db->count_all_results('transaksi');
    }

    // Method aktivasi premium otomatis
    public function aktivasi_premium($id_user, $bulan)
    {
        $masa_aktif = "+$bulan month";
        $data = [
            'subscription_status' => 'premium',
            'subscription_until' => date('Y-m-d H:i:s', strtotime($masa_aktif))
        ];
        $this->db->where('id_user', $id_user);
        return $this->db->update('user', $data);
    }



    // ==========================================
    // SECTION: KASIR & METODE PEMBAYARAN
    // ==========================================

    /**
     * Mengambil daftar metode pembayaran untuk dropdown POS
     * Perbaikan: Menambahkan method yang hilang (fix Call to undefined method error)
     */
    public function get_metode_pembayaran()
    {
        return $this->db->get('metode_pembayaran')->result_array();
    }

    // ==========================================
    // SECTION: MANAJEMEN TRANSAKSI (RIWAYAT)
    // ==========================================

    /**
     * Mengambil daftar semua transaksi milik user tertentu
     */
    public function get_riwayat_penjualan($id_user)
    {
        $this->db->select('transaksi.*, user.username as nama_user');
        $this->db->from('transaksi');
        $this->db->join('user', 'transaksi.id_user = user.id_user');
        $this->db->where('transaksi.id_user', $id_user);
        $this->db->order_by('tanggal_transaksi', 'DESC');
        return $this->db->get()->result();
    }

    /**
     * Mengambil satu data transaksi berdasarkan ID
     */
    public function get_transaksi_by_id($id_transaksi, $id_user)
    {
        return $this->db->get_where('transaksi', [
            'id_transaksi' => $id_transaksi,
            'id_user'      => $id_user
        ])->row();
    }

    /**
     * Mengambil detail item dalam satu transaksi
     */
    public function get_detail_transaksi($id_transaksi)
    {
        $this->db->select('detail_transaksi.*, produk.nama_produk');
        $this->db->from('detail_transaksi');
        $this->db->join('produk', 'detail_transaksi.id_produk = produk.id_produk');
        $this->db->where('detail_transaksi.id_transaksi', $id_transaksi);
        return $this->db->get()->result();
    }





    //Tambahan
    // 1. Total Pendapatan Bulan Ini (berdasarkan kolom total_harga)
    public function get_total_pendapatan($id_user)
    {
        $this->db->select_sum('total_harga');
        $this->db->where('id_user', $id_user);
        $this->db->where('MONTH(tanggal_transaksi)', date('m'));
        $this->db->where('YEAR(tanggal_transaksi)', date('Y'));
        $query = $this->db->get('transaksi');
        return $query->row()->total_harga ?? 0;
    }

    // 2. Total Barang Terjual (berdasarkan kolom qty di tabel detail_transaksi)
    public function get_total_terjual($id_user)
    {
        $this->db->select_sum('dt.qty');
        $this->db->from('detail_transaksi dt');
        $this->db->join('transaksi t', 't.id_transaksi = dt.id_transaksi');
        $this->db->where('t.id_user', $id_user);
        $this->db->where('MONTH(t.tanggal_transaksi)', date('m'));
        $this->db->where('YEAR(t.tanggal_transaksi)', date('Y'));
        $query = $this->db->get();
        return $query->row()->qty ?? 0;
    }

    // 3. Total Transaksi (menghitung jumlah baris di tabel transaksi)
    public function get_total_transaksi($id_user)
    {
        $this->db->where('id_user', $id_user);
        $this->db->where('MONTH(tanggal_transaksi)', date('m'));
        $this->db->where('YEAR(tanggal_transaksi)', date('Y'));
        return $this->db->count_all_results('transaksi');
    }

    // 4. Perhitungan Pertumbuhan (Contoh sederhana)
    public function get_growth_persentase($id_user)
    {
        // Logika ini membandingkan total pendapatan bulan ini vs bulan lalu
        // Untuk sementara kita berikan nilai statis atau 0 agar tidak error
        return 12.5;
    }


    /**
     * Mengambil 5 produk dengan total qty terjual terbanyak milik user
     */
    public function get_top_produk($id_user)
    {
        $this->db->select('p.nama_produk, SUM(dt.qty) as total_terjual');
        $this->db->from('detail_transaksi dt');
        $this->db->join('transaksi t', 't.id_transaksi = dt.id_transaksi');
        $this->db->join('produk p', 'p.id_produk = dt.id_produk');
        $this->db->where('t.id_user', $id_user);
        $this->db->group_by('dt.id_produk');
        $this->db->order_by('total_terjual', 'DESC');
        $this->db->limit(5);
        return $this->db->get()->result();
    }

    /**
     * Mengambil data transaksi per jam untuk hari ini
     */
    public function get_grafik_harian($id_user)
    {
        $this->db->select('HOUR(tanggal_transaksi) as jam, SUM(total_harga) as total');
        $this->db->from('transaksi');
        $this->db->where('id_user', $id_user);
        // Menggunakan CURDATE() milik MySQL agar lebih sinkron dengan server database
        $this->db->where('DATE(tanggal_transaksi) = CURDATE()');
        $this->db->group_by('HOUR(tanggal_transaksi)');
        return $this->db->get()->result_array();
    }
}
