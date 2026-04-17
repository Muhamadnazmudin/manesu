<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Arsip extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        if (!$this->session->userdata('login')) {
            redirect('auth');
        }

        $this->load->model('M_arsip');
    }

    public function index()
    {
        $data['title'] = 'Arsip Surat';

        $tahun = $this->input->get('tahun');

        $tahun = $this->input->get('tahun');
$data['tahun'] = $tahun;

        $data['tahun'] = $tahun;

        $data['data'] = $this->M_arsip->get_arsip($tahun);

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('arsip/index', $data);
        $this->load->view('templates/footer');
    }
}