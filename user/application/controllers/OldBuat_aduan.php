<?php
class Buat_aduan extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Aduan_model');
        $this->load->model('Laporan_model');
        $this->load->model('Otp_model');
        $this->load->helper(['form', 'url']);
        $this->load->library(['form_validation', 'session']);
    }
    public function index()
    {
        $data['kategori'] = $this->Laporan_model->get_kategori();

        if ($this->input->post()) {
            $this->form_validation->set_rules('judul', 'Judul Aduan', 'required|max_length[100]');
            $this->form_validation->set_rules('deskripsi', 'Deskripsi Kejadian', 'required|max_length[1000]');
            $this->form_validation->set_rules('tanggal_kejadian', 'Tanggal Kejadian', 'required');
            $this->form_validation->set_rules('kategori', 'Kategori Aduan', 'required|numeric');
            $this->form_validation->set_rules('wilayah', 'Wilayah', 'required|in_list[bantul,gunungkidul,kulonprogo,sleman,yogyakarta]');
            $this->form_validation->set_rules('whatsapp', 'No WhatsApp', 'required|numeric|min_length[10]');
            $this->form_validation->set_rules('kode_verifikasi', 'Kode Verifikasi', 'required|numeric|exact_length[6]');
            $this->form_validation->set_rules('status', 'Status', 'in_list[anonim,rahasia]');
            $this->form_validation->set_rules('lat', 'Latitude', 'required|numeric');
            $this->form_validation->set_rules('lng', 'Longitude', 'required|numeric');

            // Validasi CAPTCHA
            $recaptcha_response = $this->input->post('g-recaptcha-response');
            if (empty($recaptcha_response)) {
                $this->form_validation->set_rules('g-recaptcha-response', 'CAPTCHA', 'required', [
                    'required' => 'Harap verifikasi bahwa Anda bukan robot.'
                ]);
            }

            if ($this->form_validation->run() === FALSE) {

                $this->load->view("header");
                $this->load->view("buat_aduan", $data);
                $this->load->view("footer");
                return;
            }

            $secret_key = '6LeVh2orAAAAAAyHVFbpTcXjJI1ex8IVtshlq596';
            $verify = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret=$secret_key&response=$recaptcha_response");
            $captcha_result = json_decode($verify);
            if (!$captcha_result->success) {
                $this->session->set_flashdata('error', 'Verifikasi CAPTCHA gagal.');
                redirect('buat_aduan');
                return;
            }

            $nomor = $this->input->post('whatsapp');
            if ($this->Aduan_model->cek_aduan_belum_selesai($nomor)) {
                $this->session->set_flashdata('error', 'Nomor WhatsApp ini sudah memiliki aduan yang belum selesai. Harap tunggu hingga aduan tersebut selesai diproses.');
                redirect('buat_aduan');
                return;
            }
            $kode = $this->input->post('kode_verifikasi');
            if (!$this->Otp_model->cek_otp($nomor, $kode)) {
                $this->session->set_flashdata('error', 'Kode verifikasi salah atau sudah kadaluarsa.');
                redirect('buat_aduan');
                return;
            }
            $postData = $this->input->post();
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
                    redirect('buat_aduan/index/');
                    return;
                }
            }
            $postData['lampiran'] = $lampiran;
            $tracking_id = $this->Aduan_model->simpan_aduan($postData);
            $this->kirim_tracking_id(
                $postData['whatsapp'],
                $tracking_id,
                $postData['nama'] ?? 'Anonim',
                $postData['wilayah'],
                $postData['judul']
            );

            $this->session->set_flashdata('success', true);
            redirect('homepage');
        }

        $this->load->config('maps');
        $data['google_maps_key'] = $this->config->item('google_maps_key');

        $this->load->view("buat_aduan", $data);
    }

   

    private function kirim_tracking_id($nomor, $tracking_id, $nama, $wilayah, $judul)
    {
        $apiKey = 'JheTqqMiACGE2IOWVkPim5YhUYZvur'; // ganti
        $sender = '6289507703541'; //ganti
        $endpoint = 'https://app.mpwa.net/send-message';

        $pesan = "*[Polda DIY]*\n\n"
            . "Terima kasih *$nama* telah mengirimkan aduan Anda.\n\n"
            . "*Judul Aduan:* $judul\n"
            . "*Wilayah:* $wilayah\n"
            . "*Tracking ID:* *$tracking_id*\n\n"
            . "Gunakan Tracking ID ini untuk memantau status laporan Anda.\n"
            . "Kami akan memproses aduan Anda secepatnya.\n\n"
            . "_Hormat kami,_\n_Admin Layanan Pengaduan Polda DIY_";

        $payload = [
            'api_key' => $apiKey,
            'sender' => $sender,
            'number' => $nomor,
            'message' => $pesan,
            'footer' => "Layanan Pengaduan Polda DIY"
        ];

        $ch = curl_init($endpoint);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        curl_exec($ch);
        curl_close($ch);
    }



    public function verifikasi_otp()
    {
        $nomor = $this->input->post('whatsapp');
        $kode = $this->input->post('kode_verifikasi');

        if ($this->Otp_model->cek_otp($nomor, $kode)) {
            echo json_encode(['status' => true]);
        } else {
            echo json_encode(['status' => false, 'message' => 'Kode verifikasi tidak valid atau kadaluarsa.']);
        }
    }

    public function kirim_otp()
    {
        $this->load->library('session');

        $nomor = $this->input->post('whatsapp');
        if (!$nomor) {
            echo json_encode(['status' => false, 'message' => 'Nomor WhatsApp tidak valid.']);
            return;
        }
        $otp = rand(100000, 999999);
        $this->Otp_model->simpan_otp($nomor, $otp);
        $apiKey = 'JheTqqMiACGE2IOWVkPim5YhUYZvur'; //ganti
        $sender = '6289507703541'; //ganti
        $endpoint = 'https://app.mpwa.net/send-message';

        $payload = [
            'api_key' => $apiKey,
            'sender' => $sender,
            'number' => $nomor,
            'message' => "Kode verifikasi Anda adalah *$otp*. Jangan bagikan ke siapa pun.",
            'footer' => "Layanan Pengaduan Polda DIY"
        ];

        $ch = curl_init($endpoint);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));

        $result = curl_exec($ch);
        $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        // Decode hasil response dari MPWA
        $response = json_decode($result, true);

        if ($httpcode == 200 && isset($response['status']) && $response['status'] == true) {
            echo json_encode([
                'status' => true,
                'message' => 'Kode OTP berhasil dikirim ke WhatsApp Anda.'
            ]);
        } else {
            log_message('error', 'Gagal kirim OTP: ' . $result);
            echo json_encode([
                'status' => false,
                'message' => "Gagal mengirim OTP ke $nomor",
                'error_detail' => $response ?? $result  // bisa kamu hapus kalau mau disembunyikan
            ]);
        }
    }

    public function sukses()
    {
        $this->session->set_flashdata('success', true);
        redirect('homepage');
    }
    public function kirim_komentar($id = null)
    {
        if ($this->input->method() === 'post') {
            $isi_pesan = trim($this->input->post('isi_pesan'));
            $pengirim = 'Warga' . rand(1000, 9999);
            $waktu = date('Y-m-d H:i:s');

            if (!$id || $isi_pesan === '') {
                $this->session->set_flashdata('error', 'Komentar tidak boleh kosong.');
                redirect('detail_aduan/index/' . $id);
            }

            $data = [
                'id_pengaduan' => $id,
                'pengirim' => $pengirim,
                'isi_pesan' => $isi_pesan,
                'waktu_kirim' => $waktu
            ];
            $this->Aduan_model->insert_komentar($data);

            $this->session->set_flashdata('success', 'Komentar berhasil dikirim.');
            redirect('detail_aduan/index/' . $id);
        }
    }
}
