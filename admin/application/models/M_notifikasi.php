<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_notifikasi extends CI_Model {

    public function get_stok_peringatan($id_user) {
        $threshold = 10; // Angka stok menipis
        $this->db->select('id_produk, nama_produk, stok_produk');
        $this->db->from('produk');
        $this->db->where('id_user', $id_user);
        $this->db->where('stok_produk <=', $threshold);
        $this->db->order_by('stok_produk', 'ASC');
        return $this->db->get()->result_array();
    }

    public function count_total_notif($id_user) {
        $threshold = 10;
        $this->db->where('id_user', $id_user);
        $this->db->where('stok_produk <=', $threshold);
        return $this->db->count_all_results('produk');
    }
}