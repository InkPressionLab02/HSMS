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
        // Menggunakan SHA1 sesuai request sistem Anda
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
     * Sudah termasuk fitur pencarian agar lebih efisien
     */
    public function get_all_produk($id_user)
    {
        $this->db->where('id_user', $id_user); // Filter utama: Kepemilikan

        // Cek jika ada keyword pencarian dari URL
        $keyword = $this->input->get('search');
        if ($keyword) {
            $this->db->group_start(); // (
            $this->db->like('nama_produk', $keyword);
            $this->db->or_like('id_produk', $keyword);
            $this->db->group_end(); // )
        }

        $this->db->order_by('id_produk', 'DESC');
        return $this->db->get('produk')->result_array();
    }

    /**
     * Mengambil satu data produk spesifik
     * Proteksi: id_user harus cocok agar tidak bisa intip produk orang lain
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

    /**
     * Update Produk
     * Proteksi: Memastikan id_produk dan id_user sesuai
     */
    public function update_produk($id_produk, $id_user, $data)
    {
        $this->db->where('id_produk', $id_produk);
        $this->db->where('id_user', $id_user);
        return $this->db->update('produk', $data);
    }

    /**
     * Hapus Produk
     * Proteksi: Memastikan user hanya menghapus miliknya sendiri
     */
    public function delete_produk($id_produk, $id_user)
    {
        $this->db->where('id_produk', $id_produk);
        $this->db->where('id_user', $id_user);
        return $this->db->delete('produk');
    }

    // Ambil Kategori (Umum untuk semua user)
    public function get_kategori()
    {
        return $this->db->get('kategori_produk')->result_array();
    }
}