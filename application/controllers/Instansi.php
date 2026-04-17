<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Instansi extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        // 🔐 CEK LOGIN (WAJIB)
        if (!$this->session->userdata('login')) {
            redirect('auth');
        }

        // LOAD MODEL
        $this->load->model('Instansi_model');
        $this->load->library('upload');
    }

    public function index()
    {
        $data['title'] = 'Pengaturan Instansi';
        $data['row']   = $this->Instansi_model->get();

        // LOAD VIEW (SAMA PERSIS STYLE DASHBOARD)
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('instansi/index', $data);
        $this->load->view('templates/footer');
    }

    public function save()
    {
        $row = $this->Instansi_model->get();

        $data = [
            'institusi' => $this->input->post('institusi'),
            'nama'      => $this->input->post('nama'),
            'status'    => $this->input->post('status'),
            'alamat'    => $this->input->post('alamat'),
            'kepsek'    => $this->input->post('kepsek'),
            'nip'       => $this->input->post('nip'),
            'website'   => $this->input->post('website'),
            'email'     => $this->input->post('email'),
            'id_user'   => $this->session->userdata('id_user'), // 🔥 dinamis
            'created_at'=> date('Y-m-d H:i:s')
        ];

        // 🔽 UPLOAD LOGO
        if (!empty($_FILES['logo']['name'])) {

            $config['upload_path']   = './uploads/logo/';
            $config['allowed_types'] = 'jpg|jpeg|png';
            $config['max_size']      = 2048;
            $config['file_name']     = 'logo_' . time();

            $this->upload->initialize($config);

            if ($this->upload->do_upload('logo')) {

                // hapus logo lama
                if ($row && $row->logo && file_exists('./uploads/logo/'.$row->logo)) {
                    unlink('./uploads/logo/'.$row->logo);
                }

                $upload = $this->upload->data();
                $data['logo'] = $upload['file_name'];

            } else {
                // kalau error upload (opsional debug)
                // echo $this->upload->display_errors();
            }
        }

        // 🔁 INSERT / UPDATE
        if ($row) {
            $this->Instansi_model->update($row->id_instansi, $data);
        } else {
            $this->Instansi_model->insert($data);
        }

        // 🔔 FLASH MESSAGE (optional tapi bagus)
        $this->session->set_flashdata('success', 'Data instansi berhasil disimpan');

        redirect('instansi');
    }
}