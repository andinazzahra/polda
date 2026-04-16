<?php
defined('BASEPATH') or exit('No direct script access allowed');

class User extends CI_Controller
{
    public function index()
    {
        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            echo json_encode([
                'status' => false,
                'message' => 'Hanya metode POST yang diizinkan'
            ]);
            return;
        }

        $kategori = $this->input->post('kategori');
        $lokasi = $this->input->post('lokasi');
        $nama = $this->input->post('nama');

        echo json_encode([
            'status' => true,
            'message' => 'Data berhasil disimpan',
            'data' => compact('kategori', 'lokasi', 'nama')
        ]);
    }

    function masuk()
    {

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $data['error']   = $this->session->flashdata('error');
            $data['success'] = $this->session->flashdata('success');
            $this->load->view('header');
            $this->load->view('masuk', $data);
            $this->load->view('footer');
            return;
        }

        $recaptcha_response = $this->input->post('g-recaptcha-response');

        if (empty($recaptcha_response)) {
            $this->session->set_flashdata('error', 'Harap verifikasi CAPTCHA.');
            redirect('User/masuk');
            return;
        }

        $secret_key = '6LeVh2orAAAAAAyHVFbpTcXjJI1ex8IVtshlq596';
        $verify = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret=$secret_key&response=$recaptcha_response");
        $captcha_result = json_decode($verify);

        if (!$captcha_result->success) {
            $this->session->set_flashdata('error', 'Verifikasi CAPTCHA gagal.');
            redirect('User/masuk');
            return;
        }

      
    }


    // function daftar_akun()
    // {
    //     $data['error']   = $this->session->flashdata('error');
    //     $data['success'] = $this->session->flashdata('success');

    //     // Jika submit form
    //     if ($this->input->post()) {

    //         // Validasi Recaptcha
    //         $recaptcha = $this->input->post('g-recaptcha-response');
    //         $secretKey = "6LeVh2orAAAAAAyHVFbpTcXjJI1ex8IVtshlq596"; 
    //         $verifyResponse = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret={$secretKey}&response={$recaptcha}");
    //         $responseData = json_decode($verifyResponse);

    //         if (!$responseData->success) {
    //             $this->session->set_flashdata('error', 'Verifikasi CAPTCHA gagal! Silakan coba lagi.');
    //             redirect('User/daftar_akun');
    //         }

    //         // Jika form valid
    //         if ($this->form_validation->run() == TRUE) {

    //             $dataUser = [
    //                 'nama'     => $this->input->post('nama'),
    //                 'email'    => $this->input->post('email'),
    //                 'password' => password_hash($this->input->post('password'), PASSWORD_BCRYPT),
    //                 'created_at' => date('Y-m-d H:i:s')
    //             ];

    //             if ($this->Muser->insert($dataUser)) {
    //                 $this->session->set_flashdata('success', 'Akun berhasil dibuat! Silakan login.');
    //                 redirect('User/masuk');
    //             } else {
    //                 $this->session->set_flashdata('error', 'Terjadi kesalahan saat menyimpan data.');
    //             }
    //         }
    //     }

    //     $this->load->view('daftar_akun', $data);

    // }
}
