<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Aduan_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
    }

    public function simpan_aduan($data)
    {
        $prefix = 'LAP' . date('Ymd');
        $random = str_pad(mt_rand(0, 9999), 4, '0', STR_PAD_LEFT);
        $tracking_id = $prefix . $random;

        while ($this->db->get_where('pengaduan', ['tracking_id' => $tracking_id])->num_rows() > 0) {
            $random = str_pad(mt_rand(0, 9999), 4, '0', STR_PAD_LEFT);
            $tracking_id = $prefix . $random;
        }
        $cluster = $this->klasifikasi_cluster($data['judul'], $data['deskripsi']);

        $insert = [
            'tracking_id' => $tracking_id,
            'judul' => $data['judul'],
            'deskripsi' => $data['deskripsi'],
            'kategori_id' => $data['kategori'],
            'wilayah' => $data['wilayah'],
            'latitude' => $data['lat'] ?? null,
            'longitude' => $data['lng'] ?? null,
            'nama' => $data['nama'] ?? null,
            'status' => $data['status'] ?? 'Masuk',
            'status_aduan' => 'Terkirim',
            'lampiran' => $data['lampiran'] ?? null,
            'whatsapp' => password_hash($data['whatsapp'], PASSWORD_DEFAULT),
            'kode_verifikasi' => password_hash($data['kode_verifikasi'], PASSWORD_DEFAULT),
            'tanggal_kejadian' => $data['tanggal_kejadian'],
            'tanggal' => date('Y-m-d H:i:s'),
            'cluster' => $cluster
        ];

        $this->db->insert('pengaduan', $insert);
        return $tracking_id;
    }

    private function klasifikasi_cluster($judul, $deskripsi)
    {
        $keywords = [
            0 => ['curanmor', 'korupsi', 'dicuri', 'pelanggaran etik petugas', 'layanan buruk', 'gangguan', 'ganggu', 'hipnotis', 'tikus', 'seksual', 'tawuran', 'konflik', 'tikus kantor', 'Pungli', 'teroris', 'terorisme', 'radikalisme', 'pungli', 'pungutan liar', 'hacker', 'hack', 'retasan', 'peretasan', 'pembobolan', 'bobol', 'maling', 'klitih', 'gondes', 'penipuan', 'serangan', 'kdrt', 'pengeroyokan', 'pemukulan', 'pukul', 'pencurian', 'pencuri', 'perampokan', 'perampok', 'penipuan', 'penipu', 'penodongan', 'pemalakan', 'pemerasan', 'penganiayaan', 'kekerasan', 'pembunuhan', 'pembegal', 'begal', 'kejahatan', 'kriminal', 'penjarahan', 'penggelapan', 'pembakaran', 'pemerkosaan', 'perkosaan', 'penculikan'],
            1 => ['kecelakaan', 'tabrakan', 'nabrak', 'ditabrak', 'laka lantas', 'macet', 'kemacetan', 'jalan rusak', 'jalan berlubang', 'jalan licin', 'lampu lalu lintas', 'lampu merah', 'jalan tol', 'kendaraan terguling', 'ban pecah', 'rem blong', 'mobil mogok', 'jalur padat', 'truk oleng', 'lakalantas', 'serempet', 'jalan raya'],
            2 => ['narkoba', 'narkotika', 'sabu', 'obat terlarang', 'obat-obatan', 'psikotropika', 'ganja', 'ekstasi', 'minuman keras', 'miras', 'alkohol', 'pesta miras', 'pemabuk', 'pemakai', 'pengedar', 'pecandu', 'botol miras', 'ngebut mabuk', 'fly', 'nge-fly', 'ngefly', 'teler', 'barang haram', 'bawa sabu', 'razia miras']
        ];

        $text = strtolower($judul . ' ' . $deskripsi);
        $score = [0, 0, 0];

        foreach ($keywords as $cluster => $list) {
            foreach ($list as $keyword) {
                if (strpos($text, $keyword) !== false) {
                    $score[$cluster] += substr_count($text, $keyword);
                }
            }
        }

        $max_score = max($score);
        if ($max_score === 0) {
            return 3;
        }
        return array_search($max_score, $score);
    }
    public function insert_komentar($data)
    {
        return $this->db->insert('pesan_lanjutan', $data);
    }
    public function cek_aduan_belum_selesai($nomor_plain)
    {
        $this->db->where('status_aduan !=', 'selesai');
        $query = $this->db->get('pengaduan');

        foreach ($query->result() as $aduan) {
            if (password_verify($nomor_plain, $aduan->whatsapp)) {
                return true;
            }
        }

        return false;
    }

}
