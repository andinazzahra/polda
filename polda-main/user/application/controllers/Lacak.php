<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Lacak extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Muser');
        $this->load->helper(['form', 'url']);
        $this->load->library(['form_validation', 'session']);
    }

    public function index()
    {
        $kode = $this->input->get('kode', true);

        if (!$kode) {
            $this->session->set_flashdata('error', 'Silakan masukkan ID Aduan.');
            redirect('homepage');
            return;
        }

        $aduan = $this->Muser->get_by_tracking_id($kode);
        if (!$aduan) {
            $this->session->set_flashdata('error', 'Data aduan tidak ditemukan.');
            redirect('homepage');
            return;
        }

        $this->load->view("header");
        $data['aduan'] = $aduan;
        $data['balasan'] = $this->Muser->get_balasan_by_id($aduan->id);
        $this->load->view('lacak', $data);
    }

    public function balas($id)
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $isi_balasan = $this->input->post('isi_balasan');
            $tanggal = date('Y-m-d H:i:s');
            $pengirim = 'user';

            $lampiran = null;
            $config['upload_path'] = '../assets/lampiran/';
            $config['allowed_types'] = 'jpg|jpeg|png|gif';
            $config['max_size'] = 2048;
            $config['encrypt_name'] = TRUE;

            $this->load->library('upload', $config);

            if (!empty($_FILES['lampiran']['name'])) {
                if ($this->upload->do_upload('lampiran')) {
                    $uploadData = $this->upload->data();
                    $lampiran = $uploadData['file_name'];
                } else {
                    $this->session->set_flashdata('error', $this->upload->display_errors());
                    redirect('lacak/detail/' . $id);
                    return;
                }
            }
            $data = [
                'id_pengaduan' => $id,
                'isi_balasan' => $isi_balasan,
                'lampiran' => $lampiran,
                'tanggal_balasan' => $tanggal,
                'pengirim' => $pengirim
            ];
            $this->db->insert('tanggapan', $data);
            $this->session->set_flashdata('success', 'Balasan berhasil dikirim.');
            $kode = $this->Muser->get_tracking_id_by_id($id);
            redirect('lacak?kode=' . $kode);

        } else {
            show_404();
        }
    }

}
