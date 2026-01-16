<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_kategori extends CI_Model {

    public function get_kategori($id_user) {
        return $this->db->get_where('kategori_produk', ['id_user' => $id_user])->result_array();
    }

    public function insert($data) {
        return $this->db->insert('kategori_produk', $data);
    }

    public function update($id_kategori, $id_user, $data) {
        $this->db->where('id_kategori', $id_kategori);
        $this->db->where('id_user', $id_user);
        return $this->db->update('kategori_produk', $data);
    }

    public function delete($id_kategori, $id_user) {
        $this->db->where('id_kategori', $id_kategori);
        $this->db->where('id_user', $id_user);
        return $this->db->delete('kategori_produk');
    }
}