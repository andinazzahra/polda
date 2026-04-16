<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Simulasi extends CI_Controller
{



    public function aduan()
    {
        $this->load->config('maps');
        $data['google_maps_key'] = $this->config->item('google_maps_key');

        if ($this->input->post() && !$this->input->post('g-recaptcha-response')) {
            $this->session->set_flashdata(
                'error',
                'Silakan verifikasi CAPTCHA terlebih dahulu.'
            );
        }
        $data['nama'] = $this->input->post('nama');
        $data['nik'] = $this->input->post('nik');
        $data['wa'] = $this->input->post('wa');
        $this->load->view('header');
        $this->load->view('buat_aduan', $data);
        $this->load->view('footer');
    }

    public function pengaduan()
    {

        $this->load->view('header');
        $this->load->view('home');
        $this->load->view('footer');
    }

    public function detail_aduan()
    {

        $this->load->view('header');
        $this->load->view('detail_aduan_baru');
        $this->load->view('footer');
    }
    public function ubah_aduan()
    {

        $this->load->view('header');
        $this->load->view('ubah_aduan');
        $this->load->view('footer');
    }
    public function chat()
    {

        $this->load->view('header');
        $this->load->view('chat_petugas');
        $this->load->view('footer');
    }






}
