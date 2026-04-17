<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        if (!$this->session->userdata('login')) {
            redirect('auth');
        }

        $this->load->model('M_dashboard');
        $this->load->model('Instansi_model');
        $this->load->helper('tanggal');
    }

    public function index()
{
    $data['title'] = 'Dashboard';

    $tahun = $this->input->get('tahun');
    $data['instansi'] = $this->Instansi_model->get();

if ($tahun === null) {
    $tahun = date('Y'); // hanya default kalau benar2 tidak ada parameter
}

$data['tahun'] = $tahun;

    // Statistik (pakai filter tahun)
    $data['masuk'] = $this->M_dashboard->count_surat_masuk($tahun);
    $data['keluar'] = $this->M_dashboard->count_surat_keluar($tahun);
    $data['disposisi'] = $this->M_dashboard->count_disposisi($tahun);
    $data['user'] = $this->M_dashboard->count_user();

    // Data
    $data['grafik'] = $this->M_dashboard->grafik_surat($tahun);
    $data['surat'] = $this->M_dashboard->surat_terbaru($tahun);
    $data['disposisi_list'] = $this->M_dashboard->disposisi_terbaru($tahun);
    $data['log'] = $this->M_dashboard->log_terbaru();

    $this->load->view('templates/header', $data);
    $this->load->view('templates/sidebar');
    $this->load->view('templates/topbar');
    $this->load->view('dashboard', $data);
    $this->load->view('templates/footer');
}
}