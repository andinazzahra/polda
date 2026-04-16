<?php
class Muser extends CI_Model
{
    public function get_by_tracking_id($kode)
    {
        return $this->db->select('pengaduan.*, kategori.nama_kategori as kategori_nama')
            ->from('pengaduan')
            ->join('kategori', 'kategori.id_kategori = pengaduan.kategori_id', 'left')
            ->where('pengaduan.tracking_id', $kode)
            ->get()
            ->row();
    }


    public function get_balasan_by_id($id_pengaduan)
    {
        return $this->db
            ->where('id_pengaduan', $id_pengaduan)
            ->order_by('tanggal_balasan', 'ASC')
            ->get('tanggapan')
            ->result();
    }
    public function get_komentar_by_id($id_pengaduan)
    {
        return $this->db
            ->where('id_pengaduan', $id_pengaduan)
            ->order_by('waktu_kirim', 'ASC')
            ->get('pesan_lanjutan')
            ->result();
    }
    public function get_tracking_id_by_id($id)
    {
        $this->db->select('tracking_id');
        $this->db->from('pengaduan');
        $this->db->where('id', $id);
        $query = $this->db->get()->row();
        return $query ? $query->tracking_id : null;
    }

}
