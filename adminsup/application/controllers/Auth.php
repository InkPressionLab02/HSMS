<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('M_auth');
        $this->load->library('form_validation'); 
        $this->load->library('session'); 
        $this->load->helper('url');
    }

    // Jika akses /auth langsung redirect ke login
    public function index() {
        redirect('login');
    }

    // --- LOGIN ---
    public function login() {
        if ($this->session->userdata('logged_in')) {
            redirect('dashboard');
        }

        $this->form_validation->set_rules('username', 'Username', 'required|trim');
        $this->form_validation->set_rules('password', 'Password', 'required|trim');

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('login_view');
        } else {
            $username = $this->input->post('username');
            $password = $this->input->post('password');

            // Logika cek_login tetap menggunakan username dan password
            $user = $this->M_auth->cek_login($username, $password); 
            
            if ($user) { 
                $session_data = [
                    'id_user'   => $user->id_user,
                    'username'  => $user->username,
                    'nama_user' => $user->nama_user,
                    'logged_in' => TRUE
                ];
                $this->session->set_userdata($session_data);
                $this->session->set_flashdata('success', 'Selamat datang kembali!');
                redirect('dashboard');
            } else {
                $this->session->set_flashdata('error', 'Username atau Password Salah!');
                redirect('login');
            }
        }
    }

    // --- REGISTRASI ---
    public function registrasi() {
        if ($this->session->userdata('logged_in')) {
            redirect('dashboard');
        }

        // --- VALIDASI (DISESUAIKAN DENGAN email_user) ---
        $this->form_validation->set_rules('nama_toko', 'Nama Toko', 'required|trim|min_length[3]');
        
        // PENTING: Cek keunikan menggunakan kolom 'email_user' di tabel 'user'
        $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email|is_unique[user.email_user]'); 
        
        $this->form_validation->set_rules('nomor_hp', 'Nomor HP', 'required|trim|numeric|min_length[10]|max_length[15]|is_unique[user.nomor_hp]');
        $this->form_validation->set_rules('username', 'Username', 'required|trim|min_length[4]|is_unique[user.username]');
        $this->form_validation->set_rules('password', 'Password', 'required|trim|min_length[5]');
        
        $this->form_validation->set_message('is_unique', '%s sudah terdaftar. Silakan gunakan yang lain.');
        $this->form_validation->set_message('valid_email', '%s tidak valid.');


        if ($this->form_validation->run() == FALSE) {
            $this->load->view('registrasi_view');
        } else {
            
            // --- DATA ARRAY (DISESUAIKAN DENGAN email_user) ---
            $data = [
                'username'      => $this->input->post('username'),
                'password_user' => $this->input->post('password'),
                
                // PENTING: Mapping input 'email' ke kolom 'email_user' di DB
                'email_user'    => $this->input->post('email'), 
                
                'nomor_hp'      => $this->input->post('nomor_hp'),
                'nama_user'     => $this->input->post('nama_toko') . ' Owner',
                'nama_toko'     => $this->input->post('nama_toko'),
                'role'          => 'adminsup'
                
            ];

            if ($this->M_auth->register_user($data)) {
                $this->session->set_flashdata('success', 'Registrasi Berhasil! Silakan Login.');
                redirect('login');
            } else {
                $this->session->set_flashdata('error', 'Gagal mendaftar. Silakan coba lagi.');
                redirect('registrasi');
            }
        }
    }

    // --- LOGOUT ---
    public function logout() {
        $this->session->sess_destroy();
        redirect('login');
    }
}