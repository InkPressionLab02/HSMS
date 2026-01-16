<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Mlanding extends CI_Model
{

    // TIDAK ADA LAGI get_profil_hsms(). Kita ambil data dari user dan settings.

    // Mengambil data user (data toko) dari user id 1
    public function get_user_profile_data()
    {
        // Tambahkan alamat_toko dan deskripsi_toko ke dalam SELECT
        $this->db->select('nama_toko, deskripsi_website, email_toko, nomor_hp, foto_profil, alamat_toko, deskripsi_toko');
        $this->db->where('id_user', 1);
        return $this->db->get('user')->row();
    }

    // Mengambil data settings (untuk Header/SEO)
    public function get_settings()
    {
        return $this->db->get('settings')->row();
    }

    // Mengambil 3 artikel terbaru untuk Landing Page
    public function get_recent_blogs($limit = 3)
    {
        $this->db->limit($limit);
        $this->db->order_by('tanggal_blog', 'DESC');
        return $this->db->get('blog')->result();
    }


    // Tambahkan fungsi ini di dalam class Mlanding
    public function get_all_blogs()
    {
        $this->db->order_by('tanggal_blog', 'DESC');
        return $this->db->get('blog')->result();
    }
}
