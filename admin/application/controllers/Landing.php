<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Landing extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Mlanding');
        $this->load->helper('text');
    }

    public function index()
    {
        $settings = $this->Mlanding->get_settings();
        $profil_toko = $this->Mlanding->get_user_profile_data();
        $blogs = $this->Mlanding->get_recent_blogs(3);

        // Fallback Settings
        if (!$settings) $settings = (object)['site_name' => 'HSMS', 'site_tagline' => 'Sistem Kasir'];

        // FIX: Pastikan semua properti yang dipanggil di View ada di sini
        if (!$profil_toko) {
            $profil_toko = (object)[
                'nama_toko'      => $settings->site_name,
                'deskripsi_toko' => $settings->site_tagline, // Sesuaikan nama dengan view
                'deskripsi_website' => $settings->site_tagline,
                'email_toko'     => 'info@example.com',
                'nomor_hp'       => '08123456789',           // Tambahkan ini
                'alamat_toko'    => 'Alamat belum diatur',    // Tambahkan ini
                'foto_toko'      => 'default.jpg'            // Opsional jika ada foto
            ];
        } else {
            // Jika data ada di DB, tapi takut ada kolom yang kosong, 
            // pastikan properti deskripsi_toko ada (tadi di fallback Anda menulis deskripsi_website)
            if (!isset($profil_toko->deskripsi_toko)) {
                $profil_toko->deskripsi_toko = $settings->site_tagline;
            }
        }

        $data = [
            'title'    => $settings->site_name . ' | ' . $settings->site_tagline,
            'settings' => $settings,
            'profil'   => $profil_toko,
            'blogs'    => $blogs
        ];

        $this->load->view('landing_view', $data);
    }


    // Tambahkan fungsi ini di dalam class Landing (application/controllers/Landing.php)
    public function blog()
    {
        $settings = $this->Mlanding->get_settings();
        $profil_toko = $this->Mlanding->get_user_profile_data();

        // Kita ambil semua blog (bukan cuma 3) untuk halaman khusus blog
        $this->db->order_by('tanggal_blog', 'DESC');
        $blogs = $this->db->get('blog')->result();

        // Fallback data jika database kosong
        if (!$settings) $settings = (object)['site_name' => 'HSMS', 'site_tagline' => 'Sistem Kasir'];
        if (!$profil_toko) {
            $profil_toko = (object)[
                'nama_toko' => $settings->site_name,
                'deskripsi_toko' => $settings->site_tagline,
                'deskripsi_website' => $settings->site_tagline,
                'email_toko' => 'info@example.com',
                'nomor_hp' => '08123456789',
                'alamat_toko' => 'Alamat belum diatur'
            ];
        }

        $data = [
            'title'    => 'Blog & Berita - ' . $settings->site_name,
            'settings' => $settings,
            'profil'   => $profil_toko,
            'blogs'    => $blogs
        ];

        // Kita akan membuat file ini di application/views/blog_page.php
        $this->load->view('blog_page', $data);
    }
}
