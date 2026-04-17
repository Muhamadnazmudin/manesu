<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Klasifikasi extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        if (!$this->session->userdata('login')) {
            redirect('auth');
        }

        $this->load->model('M_klasifikasi');
    }

    public function index()
    {
        $data['title'] = 'Klasifikasi Surat';
        $data['data'] = $this->M_klasifikasi->get_all();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('klasifikasi/index', $data);
        $this->load->view('templates/footer');
    }

    public function tambah()
    {
        $data['title'] = 'Tambah Klasifikasi';

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('klasifikasi/tambah');
        $this->load->view('templates/footer');
    }

    public function simpan()
    {
        $kode = $this->input->post('kode');
        $nama = $this->input->post('nama');

        // VALIDASI
        if (empty($kode) || empty($nama)) {
            $this->session->set_flashdata('error', 'Kode dan Nama wajib diisi');
            redirect('klasifikasi/tambah');
        }

        // CEK DUPLIKAT
        if ($this->M_klasifikasi->cek_kode($kode)) {
            $this->session->set_flashdata('error', 'Kode sudah digunakan');
            redirect('klasifikasi/tambah');
        }

        $data = [
            'kode' => $kode,
            'nama' => $nama,
            'uraian' => $this->input->post('uraian'),
            'id_user' => $this->session->userdata('id_user')
        ];

        $this->M_klasifikasi->insert($data);

        $this->session->set_flashdata('success', 'Data berhasil disimpan');
        redirect('klasifikasi');
    }

    public function edit($id)
    {
        $data['title'] = 'Edit Klasifikasi';
        $data['row'] = $this->M_klasifikasi->get_by_id($id);

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('klasifikasi/edit', $data);
        $this->load->view('templates/footer');
    }

    public function update()
    {
        $id = $this->input->post('id');

        $data = [
            'kode' => $this->input->post('kode'),
            'nama' => $this->input->post('nama'),
            'uraian' => $this->input->post('uraian')
        ];

        $this->M_klasifikasi->update($id, $data);

        $this->session->set_flashdata('success', 'Data berhasil diupdate');
        redirect('klasifikasi');
    }

    public function hapus($id)
    {
        $this->M_klasifikasi->delete($id);

        $this->session->set_flashdata('success', 'Data berhasil dihapus');
        redirect('klasifikasi');
    }
}