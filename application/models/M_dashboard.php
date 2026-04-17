<?php
class M_dashboard extends CI_Model {

    // TOTAL DATA
    public function count_surat_masuk($tahun = null)
{
    if ($tahun) {
        $this->db->where('YEAR(tgl_surat)', $tahun);
    }

    return $this->db->count_all_results('tbl_surat_masuk');
}

    public function count_surat_keluar($tahun = null)
{
    $this->db->from('tbl_surat_keluar');

    // 🔥 FILTER SOFT DELETE
    $this->db->where('deleted_at', NULL);

    if ($tahun) {
        $this->db->where('YEAR(tgl_surat)', $tahun);
    }

    return $this->db->count_all_results();
}

    public function count_disposisi($tahun = null)
{
    $this->db->from('tbl_disposisi');
    $this->db->join('tbl_surat_masuk', 'tbl_surat_masuk.id_surat = tbl_disposisi.id_surat');

    if ($tahun) {
        $this->db->where('YEAR(tbl_surat_masuk.tgl_surat)', $tahun);
    }

    return $this->db->count_all_results();
}

    public function count_user()
    {
        return $this->db->count_all('tbl_user');
    }

    // DATA BULANAN (GRAFIK)
    public function grafik_surat($tahun = null)
{
    $data = [];

    for ($i = 1; $i <= 12; $i++) {

        // SURAT MASUK
        $this->db->where('MONTH(tgl_surat)', $i);
        if ($tahun) {
            $this->db->where('YEAR(tgl_surat)', $tahun);
        }
        $masuk = $this->db->count_all_results('tbl_surat_masuk');

        // SURAT KELUAR
        $this->db->where('MONTH(tgl_surat)', $i);
        $this->db->where('deleted_at', NULL); // 🔥 WAJIB
        if ($tahun) {
            $this->db->where('YEAR(tgl_surat)', $tahun);
        }
        $keluar = $this->db->count_all_results('tbl_surat_keluar');

        $data[] = [
            'bulan' => $i,
            'masuk' => $masuk,
            'keluar' => $keluar
        ];
    }

    return $data;
}

    // SURAT TERBARU
    public function surat_terbaru($tahun = null)
{
    if ($tahun) {
        $this->db->where('YEAR(tgl_surat)', $tahun);
    }

    return $this->db
        ->order_by('id_surat', 'DESC')
        ->limit(5)
        ->get('tbl_surat_masuk')
        ->result();
}

    // DISPOSISI TERBARU
    public function disposisi_terbaru($tahun = null)
{
    $this->db->select('tbl_disposisi.*, tbl_surat_masuk.tgl_surat');
    $this->db->from('tbl_disposisi');
    $this->db->join('tbl_surat_masuk', 'tbl_surat_masuk.id_surat = tbl_disposisi.id_surat');

    if ($tahun) {
        $this->db->where('YEAR(tbl_surat_masuk.tgl_surat)', $tahun);
    }

    $this->db->order_by('tbl_disposisi.id_disposisi', 'DESC');
    $this->db->limit(5);

    return $this->db->get()->result();
}

    // LOG TERBARU
    public function log_terbaru($tahun = null)
{
    if ($tahun) {
        $this->db->where('YEAR(tanggal)', $tahun);
    }

    return $this->db
        ->order_by('id_log', 'DESC')
        ->limit(5)
        ->get('tbl_log')
        ->result();
}
}