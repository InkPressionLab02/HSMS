<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_auth extends CI_Model
{
    // ==========================================
    // 1. OTENTIKASI & USER
    // ==========================================

    public function cek_login($username, $password)
    {
        return $this->db->get_where('user', [
            'username' => $username,
            'password_user' => sha1($password)
        ])->row();
    }

    public function get_user_by_id($id_user)
    {
        return $this->db->get_where('user', ['id_user' => $id_user])->row();
    }

    public function register_user($data)
    {
        if (isset($data['password_user'])) {
            $data['password_user'] = sha1($data['password_user']);
        }
        return $this->db->insert('user', $data);
    }

    // ==========================================
    // 2. MANAJEMEN PRODUK & KATEGORI
    // ==========================================

    public function get_produk_by_id($id_produk, $id_user)
    {
        return $this->db->get_where('produk', [
            'id_produk' => $id_produk,
            'id_user' => $id_user
        ])->row_array();
    }

    public function get_kategori($id_user)
    {
        return $this->db->get_where('kategori_produk', ['id_user' => $id_user])->result_array();
    }

    public function insert_produk($data)
    {
        return $this->db->insert('produk', $data);
    }

    public function update_produk($id_produk, $id_user, $data)
    {
        return $this->db->where(['id_produk' => $id_produk, 'id_user' => $id_user])->update('produk', $data);
    }

    public function delete_produk($id_produk, $id_user)
    {
        return $this->db->where(['id_produk' => $id_produk, 'id_user' => $id_user])->delete('produk');
    }

    public function count_produk_user($id_user)
    {
        $this->db->where('id_user', $id_user);
        return $this->db->count_all_results('produk');
    }

    public function cek_nama_produk($nama_produk, $id_user, $id_produk_ignore = null)
    {
        $this->db->where('nama_produk', $nama_produk);
        $this->db->where('id_user', $id_user);
        // Jika sedang update, abaikan ID produk yang sedang diedit
        if ($id_produk_ignore) {
            $this->db->where('id_produk !=', $id_produk_ignore);
        }
        return $this->db->get('produk')->num_rows();
    }



    public function get_all_produk($id_user)
    {
        $this->db->select('produk.*, kategori_produk.nama_kategori');
        $this->db->from('produk');
        $this->db->join('kategori_produk', 'kategori_produk.id_kategori = produk.id_kategori', 'left');
        $this->db->where('produk.id_user', $id_user);

        $keyword = $this->input->get('search');
        if ($keyword) {
            $this->db->group_start()
                ->like('nama_produk', $keyword)
                ->or_like('id_produk', $keyword)
                ->group_end();
        }

        $this->db->order_by('id_produk', 'DESC');
        return $this->db->get()->result_array();
    }

    

    // ==========================================
    // 3. KASIR & TRANSAKSI
    // ==========================================

    public function get_transaksi_by_id($id_transaksi, $id_user)
    {
        $this->db->select('transaksi.*, metode_pembayaran.nama_metode');
        $this->db->from('transaksi');
        $this->db->join('metode_pembayaran', 'metode_pembayaran.id_metode = transaksi.id_metode', 'left');
        $this->db->where('transaksi.id_transaksi', $id_transaksi);
        $this->db->where('transaksi.id_user', $id_user);
        return $this->db->get()->row();
    }

    public function get_detail_transaksi($id_transaksi)
    {
        $this->db->select('dt.*, p.nama_produk');
        $this->db->from('detail_transaksi dt');
        $this->db->join('produk p', 'p.id_produk = dt.id_produk', 'left');
        $this->db->where('dt.id_transaksi', $id_transaksi);
        return $this->db->get()->result();
    }

    public function get_metode_pembayaran($id_user)
    {
        $this->db->where('id_user', $id_user);
        return $this->db->get('metode_pembayaran')->result_array();
    }

    public function count_transaksi_hari_ini($id_user)
    {
        $this->db->where('id_user', $id_user);
        $this->db->where('DATE(tanggal_transaksi)', date('Y-m-d'));
        return $this->db->count_all_results('transaksi');
    }

    public function get_riwayat_penjualan($id_user)
    {
        $this->db->select('transaksi.*, metode_pembayaran.nama_metode');
        $this->db->from('transaksi');
        $this->db->join('metode_pembayaran', 'metode_pembayaran.id_metode = transaksi.id_metode', 'left');
        $this->db->where('transaksi.id_user', $id_user);

        $tgl_mulai = $this->input->get('tgl_mulai');
        $tgl_selesai = $this->input->get('tgl_selesai');
        if ($tgl_mulai && $tgl_selesai) {
            $this->db->where('DATE(tanggal_transaksi) >=', $tgl_mulai);
            $this->db->where('DATE(tanggal_transaksi) <=', $tgl_selesai);
        }

        $this->db->order_by('transaksi.tanggal_transaksi', 'DESC');
        return $this->db->get()->result();
    }

    // ==========================================
    // 4. STATISTIK DASHBOARD
    // ==========================================


    public function count_all_users()
    {
        return $this->db->count_all('user');
    }

    public function get_total_transaksi($id_user)
    {
        $this->db->where(['id_user' => $id_user, 'MONTH(tanggal_transaksi)' => date('m'), 'YEAR(tanggal_transaksi)' => date('Y')]);
        return $this->db->count_all_results('transaksi');
    }

    public function get_total_pendapatan($id_user)
    {
        $this->db->select_sum('total_harga');
        $this->db->where(['id_user' => $id_user, 'MONTH(tanggal_transaksi)' => date('m'), 'YEAR(tanggal_transaksi)' => date('Y')]);
        return $this->db->get('transaksi')->row()->total_harga ?? 0;
    }

    public function get_total_terjual($id_user)
    {
        $this->db->select_sum('dt.qty');
        $this->db->from('detail_transaksi dt');
        $this->db->join('transaksi t', 't.id_transaksi = dt.id_transaksi');
        $this->db->where(['t.id_user' => $id_user, 'MONTH(t.tanggal_transaksi)' => date('m'), 'YEAR(t.tanggal_transaksi)' => date('Y')]);
        return $this->db->get()->row()->qty ?? 0;
    }

    public function get_growth_persentase($id_user)
    {
        // Pendapatan Bulan Ini
        $this->db->select_sum('total_harga');
        $this->db->where(['id_user' => $id_user, 'MONTH(tanggal_transaksi)' => date('m'), 'YEAR(tanggal_transaksi)' => date('Y')]);
        $curr = $this->db->get('transaksi')->row()->total_harga ?? 0;

        // Pendapatan Bulan Lalu
        $last_m = date('m', strtotime('-1 month'));
        $last_y = date('Y', strtotime('-1 month'));
        $this->db->select_sum('total_harga');
        $this->db->where(['id_user' => $id_user, 'MONTH(tanggal_transaksi)' => $last_m, 'YEAR(tanggal_transaksi)' => $last_y]);
        $prev = $this->db->get('transaksi')->row()->total_harga ?? 0;

        if ($prev <= 0) return ($curr > 0) ? 100 : 0;
        return round((($curr - $prev) / $prev) * 100, 1);
    }

    public function get_top_produk($id_user)
    {
        $this->db->select('p.nama_produk, SUM(dt.qty) as total_terjual');
        $this->db->from('detail_transaksi dt');
        $this->db->join('transaksi t', 't.id_transaksi = dt.id_transaksi');
        $this->db->join('produk p', 'p.id_produk = dt.id_produk');
        $this->db->where('t.id_user', $id_user);
        $this->db->group_by('dt.id_produk');
        $this->db->order_by('total_terjual', 'DESC')->limit(5);
        return $this->db->get()->result();
    }

    public function get_grafik_harian($id_user)
    {
        $this->db->select('HOUR(tanggal_transaksi) as jam, SUM(total_harga) as total');
        $this->db->from('transaksi');
        $this->db->where(['id_user' => $id_user, 'DATE(tanggal_transaksi)' => date('Y-m-d')]);
        $this->db->group_by('HOUR(tanggal_transaksi)');
        return $this->db->get()->result_array();
    }

    public function get_user_subscription($id_user)
    {
        $user = $this->db->select('subscription_status, subscription_until')
            ->get_where('user', ['id_user' => $id_user])->row();

        if ($user && $user->subscription_status == 'premium' && !empty($user->subscription_until)) {
            if (strtotime($user->subscription_until) < time()) {
                $this->db->where('id_user', $id_user)->update('user', ['subscription_status' => 'training']);
                return 'training';
            }
        }
        return $user->subscription_status ?? 'training';
    }

    public function get_all_owners()
    {
        $this->db->select('users.*, pembayaran_langganan.bukti_langganan');
        $this->db->from('users');

        // Menghubungkan tabel users dengan tabel pembayaran berdasarkan id_user
        $this->db->join('pembayaran_langganan', 'users.id_user = pembayaran_langganan.id_user', 'left');

        $this->db->where('users.role', 'owner');

        // Supaya jika user bayar berkali-kali, yang muncul tetap 1 data terbaru
        $this->db->group_by('users.id_user');
        $this->db->order_by('pembayaran_langganan.id_bayar', 'DESC');

        return $this->db->get()->result();
    }
}
