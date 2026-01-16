<?php
defined('BASEPATH') or exit('No direct script access allowed');

// Memanggil Library Midtrans
$midtrans_loader = APPPATH . 'third_party/Midtrans/Midtrans.php';
if (file_exists($midtrans_loader)) {
    require_once($midtrans_loader);
}

use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Notification;

class Langganan extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_auth');
        $this->load->library('upload');

        // Proteksi Login
        if (!$this->session->userdata('id_user')) {
            redirect('auth');
        }

        // Konfigurasi Midtrans
        Config::$serverKey = getenv('env'); // GANTI DENGAN SERVER KEY ANDA
        Config::$isProduction = false;
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    // 1. Menampilkan Halaman Pilih Paket
    public function index()
    {
        $data['title'] = "Berlangganan Premium | HSMS";
        $this->load->view('layout/header', $data);
        $this->load->view('layout/sidebar');
        // Pastikan nama file view Anda adalah 'langganan_view.php'
        $this->load->view('langganan_view', $data);
        $this->load->view('layout/footer');
    }

    // --- BAGIAN A: FITUR OTOMATIS (MIDTRANS) ---

    public function token_midtrans()
    {
        $id_user = $this->session->userdata('id_user');
        $user = $this->db->get_where('user', ['id_user' => $id_user])->row();

        $paket_bulan = $this->input->post('paket'); // Ambil angka (1, 3, atau 12)
        $harga = 0;
        if ($paket_bulan == 1) $harga = 16000;
        elseif ($paket_bulan == 3) $harga = 40000;
        elseif ($paket_bulan == 12) $harga = 177000;

        $order_id = 'SUB-' . time() . '-' . $id_user;

        // Simpan log awal ke database
        $this->db->insert('pembayaran_langganan', [
            'id_user' => $id_user,
            'paket' => $paket_bulan . ' Bulan',
            'metode_bayar' => 'Otomatis (Midtrans)',
            'total_harga' => $harga,
            'status_pembayaran' => 'pending',
            'tanggal_request' => date('Y-m-d H:i:s'),
            'bukti_langganan' => $order_id // Gunakan order_id di kolom ini untuk tracking webhook
        ]);

        $params = [
            'transaction_details' => ['order_id' => $order_id, 'gross_amount' => (int)$harga],
            'customer_details' => ['first_name' => $user->nama_user, 'email' => $user->email_user]
        ];

        echo json_encode(['token' => Snap::getSnapToken($params)]);
    }

    public function notification()
    {
        $notif = new Notification();
        if ($notif->transaction_status == 'settlement' || $notif->transaction_status == 'capture') {
            $order_id = $notif->order_id;
            $pembayaran = $this->db->get_where('pembayaran_langganan', ['bukti_langganan' => $order_id])->row();

            if ($pembayaran && $pembayaran->status_pembayaran == 'pending') {
                $this->db->update('pembayaran_langganan', ['status_pembayaran' => 'success'], ['id_bayar' => $pembayaran->id_bayar]);

                // Aktifkan Premium
                $bulan = (int)$pembayaran->paket;
                $tgl_akhir = date('Y-m-d H:i:s', strtotime("+$bulan months"));
                $this->db->update('user', [
                    'subscription_status' => 'premium',
                    'subscription_until' => $tgl_akhir,
                    'is_premium' => 1,
                    'subscription_end' => date('Y-m-d', strtotime($tgl_akhir))
                ], ['id_user' => $pembayaran->id_user]);
            }
        }
    }

    // --- BAGIAN B: FITUR MANUAL (PROSES LAMA ANDA) ---

    public function proses_bayar_manual()
    {
        $id_user = $this->session->userdata('id_user');
        $paket = $this->input->post('paket');
        $metode = $this->input->post('metode');

        $harga = 0;
        if ($paket == 1) $harga = 16000;
        elseif ($paket == 3) $harga = 40000;
        elseif ($paket == 12) $harga = 177000;

        $data_bayar = [
            'id_user' => $id_user,
            'paket' => $paket . ' Bulan',
            'metode_bayar' => $metode,
            'total_harga' => $harga,
            'status_pembayaran' => 'pending',
            'tanggal_request' => date('Y-m-d H:i:s')
        ];

        $this->db->insert('pembayaran_langganan', $data_bayar);
        redirect('langganan/konfirmasi/' . $this->db->insert_id());
    }

    public function konfirmasi($id)
    {
        $data['bayar'] = $this->db->get_where('pembayaran_langganan', ['id_bayar' => $id])->row();
        $data['title'] = "Instruksi Pembayaran | HSMS";
        if (!$data['bayar']) redirect('langganan');

        $this->load->view('layout/header', $data);
        $this->load->view('layout/sidebar');
        $this->load->view('konfirmasi_view', $data);
        $this->load->view('layout/footer');
    }

    public function upload_bukti()
    {
        $id_bayar = $this->input->post('id_bayar');
        $config['upload_path']   = './assets/img/bukti_bayar/';
        $config['allowed_types'] = 'gif|jpg|png|jpeg';
        $config['max_size']      = 2048;
        $config['file_name']     = 'bukti_' . $id_bayar . '_' . time();

        $this->upload->initialize($config);
        if (!$this->upload->do_upload('bukti_langganan')) {
            $this->session->set_flashdata('error', $this->upload->display_errors());
            redirect('langganan/konfirmasi/' . $id_bayar);
        } else {
            $file_data = $this->upload->data();
            $this->db->update('pembayaran_langganan', [
                'bukti_langganan' => $file_data['file_name']
            ], ['id_bayar' => $id_bayar]);

            $this->session->set_flashdata('success', 'Bukti berhasil dikirim!');
            redirect('langganan/konfirmasi/' . $id_bayar);
        }
    }

    public function sukses_bayar($order_id)
    {
        // Cari data pembayaran berdasarkan Order ID
        $pembayaran = $this->db->get_where('pembayaran_langganan', ['bukti_langganan' => $order_id])->row();

        if ($pembayaran && $pembayaran->status_pembayaran == 'pending') {
            // 1. Update status pembayaran
            $this->db->update('pembayaran_langganan', [
                'status_pembayaran' => 'success'
            ], ['id_bayar' => $pembayaran->id_bayar]);

            // 2. Aktifkan Premium pada tabel User
            $jml_bulan = (int) filter_var($pembayaran->paket, FILTER_SANITIZE_NUMBER_INT);
            $tgl_berakhir = date('Y-m-d H:i:s', strtotime("+$jml_bulan months"));

            $this->db->update('user', [
                'subscription_status' => 'premium',
                'is_premium'          => 1,
                'subscription_end'    => date('Y-m-d', strtotime($tgl_berakhir))
            ], ['id_user' => $pembayaran->id_user]);

            $this->session->set_flashdata('success', 'Selamat! Akun Anda kini Premium.');
        }
        redirect('dashboard');
    }
}
