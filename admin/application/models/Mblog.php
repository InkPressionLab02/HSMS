<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Mblog extends CI_Model {

    // Ambil semua artikel untuk halaman list
    public function get_all_blog() {
        $this->db->order_by('tanggal_blog', 'DESC');
        return $this->db->get('blog')->result();
    }

    // Ambil detail artikel berdasarkan slug (untuk SEO Friendly URL)
    public function get_blog_by_slug($slug) {
        $this->db->where('slug', $slug);
        return $this->db->get('blog')->row();
    }

    // Ambil artikel terbaru lainnya (untuk sidebar/rekomendasi di halaman detail)
    public function get_recent_blogs($limit = 5, $exclude_id = null) {
        $this->db->order_by('tanggal_blog', 'DESC');
        $this->db->limit($limit);
        if ($exclude_id) {
            $this->db->where('id_artikel !=', $exclude_id);
        }
        return $this->db->get('blog')->result();
    }
}