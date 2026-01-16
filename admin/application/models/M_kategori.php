<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_kategori extends CI_Model
{

    public function get_kategori($id_user)
    {
        return $this->db->get_where('kategori_produk', ['id_user' => $id_user])->result_array();
    }

    public function insert($data)
    {
        return $this->db->insert('kategori_produk', $data);
    }

    public function update($id_kategori, $id_user, $data)
    {
        $this->db->where('id_kategori', $id_kategori);
        $this->db->where('id_user', $id_user);
        return $this->db->update('kategori_produk', $data);
    }

    public function delete($id_kategori, $id_user)
    {
        $this->db->where('id_kategori', $id_kategori);
        $this->db->where('id_user', $id_user);
        return $this->db->delete('kategori_produk');
    }

    // Tambahkan fungsi ini di dalam class M_kategori
    public function cek_nama_kategori($nama, $id_user, $id_kategori = null)
    {
        $this->db->where('nama_kategori', $nama);
        $this->db->where('id_user', $id_user);
        // Jika sedang edit, kecualikan ID kategori yang sedang diedit
        if ($id_kategori) {
            $this->db->where('id_kategori !=', $id_kategori);
        }
        return $this->db->get('kategori_produk')->num_rows();
    }
}
