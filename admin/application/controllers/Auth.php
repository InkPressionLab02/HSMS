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

    public function index() {
        redirect('auth/login');
    }

    // Menampilkan Form Registrasi
    public function registrasi() {
        if ($this->session->userdata('logged_in')) redirect('dashboard');
        $this->load->view('registrasi_view');
    }

    public function registrasi_process() {
        $this->form_validation->set_rules('nama_toko', 'Nama Toko', 'required|trim|min_length[3]');
        $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email|is_unique[user.email_user]'); 
        $this->form_validation->set_rules('nomor_hp', 'Nomor HP', 'required|trim|numeric|is_unique[user.nomor_hp]');
        $this->form_validation->set_rules('username', 'Username', 'required|trim|min_length[4]|is_unique[user.username]');
        $this->form_validation->set_rules('password', 'Password', 'required|trim|min_length[5]');

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('registrasi_view');
        } else {
            $data = [
                'username'      => $this->input->post('username'),
                'password_user' => $this->input->post('password'),
                'email_user'    => $this->input->post('email'), 
                'nomor_hp'      => $this->input->post('nomor_hp'),
                'nama_user'     => $this->input->post('nama_toko') . ' Owner',
                'nama_toko'     => $this->input->post('nama_toko'),
                'role'          => 'owner',
                'status_login'  => 0,
                'is_premium'    => 0,
                'subscription_status' => 'training'
            ];

            if ($this->M_auth->register_user($data)) {
                $this->session->set_flashdata('success', 'Registrasi Berhasil! Silakan Login.');
                redirect('auth/login');
            } else {
                $this->session->set_flashdata('error', 'Gagal mendaftar. Terjadi kesalahan database.');
                redirect('auth/registrasi');
            }
        }
    }

    // Login & Logout disini
    public function login() {
        if ($this->session->userdata('logged_in')) { redirect('dashboard'); }
        $this->form_validation->set_rules('username', 'Username', 'required|trim');
        $this->form_validation->set_rules('password', 'Password', 'required|trim');

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('login_view');
        } else {
            $username = $this->input->post('username');
            $password = $this->input->post('password');
            $user = $this->M_auth->cek_login($username, $password); 
            if ($user) { 
                $session_data = [
                    'id_user'   => $user->id_user,
                    'username'  => $user->username,
                    'nama_user' => $user->nama_user,
                    'role'      => $user->role,
                    'logged_in' => TRUE
                ];
                $this->session->set_userdata($session_data);
                redirect('dashboard');
            } else {
                $this->session->set_flashdata('error', 'Username atau Password Salah!');
                redirect('auth/login');
            }
        }
    }

    public function logout() {
        $this->session->sess_destroy();
        redirect('auth/login');
    }
}