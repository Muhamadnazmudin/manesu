<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class File_manager extends CI_Controller {

    public function index()
    {
        // Surat Masuk
        $masuk = $this->db
            ->select("no_surat, tgl_surat, file, 'surat_masuk' as folder")
            ->from('tbl_surat_masuk')
            ->where('file IS NOT NULL')
            ->where("TRIM(file) !=", "")
            ->get()
            ->result();

        // Surat Keluar
        $keluar = $this->db
            ->select("no_surat, tgl_surat, file, 'surat_keluar' as folder")
            ->from('tbl_surat_keluar')
            ->where('file IS NOT NULL')
            ->where("TRIM(file) !=", "")
            ->get()
            ->result();

        // Disposisi (ambil file dari surat masuk)
        $disposisi = $this->db
            ->select("
                tbl_surat_masuk.no_surat,
                tbl_disposisi.tgl_disposisi as tgl_surat,
                tbl_surat_masuk.file,
                'surat_masuk' as folder
            ")
            ->from('tbl_disposisi')
            ->join('tbl_surat_masuk', 'tbl_surat_masuk.id_surat = tbl_disposisi.id_surat', 'left')
            ->where('tbl_surat_masuk.file IS NOT NULL')
            ->where("TRIM(tbl_surat_masuk.file) !=", "")
            ->get()
            ->result();

        // Gabungkan semua data
        $files = array_merge($masuk, $keluar, $disposisi);

        // Urutkan berdasarkan tanggal terbaru
        usort($files, function($a, $b){
            return strtotime($b->tgl_surat) - strtotime($a->tgl_surat);
        });

        $data['files'] = $files;
        $data['title'] = 'File Manager';

        // Load view
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('file_manager/index', $data);
        $this->load->view('templates/footer');
    }
}