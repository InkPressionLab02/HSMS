<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Blog extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Mblog');
        $this->load->helper(['text', 'url']);
    }

    // Tampilan Daftar Blog
    public function index() {
        $data['title'] = 'Blog & Berita | STORE HSMS';
        $data['blogs'] = $this->Mblog->get_all_blog();
        

        $this->load->view('blog_view', $data);
    }

    // Tampilan Detail Isi Artikel
    public function detail($slug = NULL) {
        if ($slug == NULL) {
            redirect('blog');
        }

        $artikel = $this->Mblog->get_blog_by_slug($slug);

        if (!$artikel) {
            show_404();
        }

        $data['title'] = $artikel->judul_blog;
        $data['blog']  = $artikel;
        $data['recent'] = $this->Mblog->get_recent_blogs(5, $artikel->id_artikel);

        $this->load->view('blog_detail', $data);
    }
    
}