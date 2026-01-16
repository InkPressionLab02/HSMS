<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Landing extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Mlanding');
        $this->load->helper('text');
    }

    public function index() {
        // 1. Ambil data dari tabel settings
        $settings = $this->Mlanding->get_settings(); 
        
        // 2. Ambil data Toko dari tabel user (user_id 1)
        $profil_toko = $this->Mlanding->get_user_profile_data(); 
        
        // 3. Ambil data blog
        $blogs = $this->Mlanding->get_recent_blogs(3);

        // Data Fallback (Penting untuk menghindari Undefined Property jika query NULL)
        if (!$settings) $settings = (object)['site_name' => 'HSMS', 'site_tagline' => 'Kasir'];
        
        // Menggabungkan data penting (Jika data toko tidak ada, gunakan default)
        if (!$profil_toko) {
            $profil_toko = (object)[
                'nama_toko' => $settings->site_name,
                'deskripsi_website' => $settings->site_tagline,
                'email_toko' => 'info@example.com'
            ];
        }

        $data = [
            'title' => $settings->site_name . ' | ' . $settings->site_tagline,
            'settings' => $settings,
            'profil' => $profil_toko, // Nama variabel di view tetap 'profil'
            'blogs' => $blogs
        ];

        $this->load->view('landing_view', $data);
    }
}