<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property M_Biodata $M_Biodata
 */
class Biodata extends CI_Controller {

    private $view = 'v_biodata/';

    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_Biodata');
        $this->load->library('session');
        $this->load->helper('url');
        $this->load->library('form_validation');

        // Proteksi: harus login
        if (!$this->session->userdata('login')) {
            redirect('auth');
        }
    }

    // READ - Tampil semua data
    public function index()
    {
        $data = [
            'judul' => 'Data Biodata',
            'read'  => $this->M_Biodata->GetAll(),
        ];
        $this->load->view($this->view . 'read', $data);
    }

    // CREATE - Form tambah
    public function tambah()
    {
        $this->load->view($this->view . 'tambah', ['judul' => 'Tambah Biodata']);
    }

    // CREATE - Proses simpan
    public function simpan()
    {
        $this->form_validation->set_rules('nama', 'Nama', 'required|trim');
        $this->form_validation->set_rules('jenis_kelamin', 'Jenis Kelamin', 'required');
        $this->form_validation->set_rules('tempat_lahir', 'Tempat Lahir', 'required|trim');
        $this->form_validation->set_rules('tanggal_lahir', 'Tanggal Lahir', 'required');
        $this->form_validation->set_rules('alamat', 'Alamat', 'required|trim');
        $this->form_validation->set_rules('no_telepon', 'No. Telepon', 'required|trim');
        $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('biodata/tambah');
        }

        $data = [
            'nama'          => $this->input->post('nama', TRUE),
            'jenis_kelamin' => $this->input->post('jenis_kelamin', TRUE),
            'tempat_lahir'  => $this->input->post('tempat_lahir', TRUE),
            'tanggal_lahir' => $this->input->post('tanggal_lahir', TRUE),
            'alamat'        => $this->input->post('alamat', TRUE),
            'no_telepon'    => $this->input->post('no_telepon', TRUE),
            'email'         => $this->input->post('email', TRUE),
            'pekerjaan'     => $this->input->post('pekerjaan', TRUE),
        ];

        if ($this->M_Biodata->Insert($data)) {
            $this->session->set_flashdata('success', 'Data biodata berhasil ditambahkan!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menambahkan data!');
        }
        redirect('biodata');
    }

    // UPDATE - Form edit
    public function edit($id)
    {
        $biodata = $this->M_Biodata->GetById($id);
        if (!$biodata) {
            $this->session->set_flashdata('error', 'Data tidak ditemukan!');
            redirect('biodata');
        }
        $data = [
            'judul'   => 'Edit Biodata',
            'biodata' => $biodata,
        ];
        $this->load->view($this->view . 'edit', $data);
    }

    // UPDATE - Proses update
    public function update($id)
    {
        $this->form_validation->set_rules('nama', 'Nama', 'required|trim');
        $this->form_validation->set_rules('jenis_kelamin', 'Jenis Kelamin', 'required');
        $this->form_validation->set_rules('tempat_lahir', 'Tempat Lahir', 'required|trim');
        $this->form_validation->set_rules('tanggal_lahir', 'Tanggal Lahir', 'required');
        $this->form_validation->set_rules('alamat', 'Alamat', 'required|trim');
        $this->form_validation->set_rules('no_telepon', 'No. Telepon', 'required|trim');
        $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('biodata/edit/' . $id);
        }

        $data = [
            'nama'          => $this->input->post('nama', TRUE),
            'jenis_kelamin' => $this->input->post('jenis_kelamin', TRUE),
            'tempat_lahir'  => $this->input->post('tempat_lahir', TRUE),
            'tanggal_lahir' => $this->input->post('tanggal_lahir', TRUE),
            'alamat'        => $this->input->post('alamat', TRUE),
            'no_telepon'    => $this->input->post('no_telepon', TRUE),
            'email'         => $this->input->post('email', TRUE),
            'pekerjaan'     => $this->input->post('pekerjaan', TRUE),
        ];

        if ($this->M_Biodata->Update($id, $data)) {
            $this->session->set_flashdata('success', 'Data biodata berhasil diperbarui!');
        } else {
            $this->session->set_flashdata('error', 'Gagal memperbarui data!');
        }
        redirect('biodata');
    }

    // DELETE
    public function hapus($id)
    {
        if ($this->M_Biodata->Delete($id)) {
            $this->session->set_flashdata('success', 'Data biodata berhasil dihapus!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus data!');
        }
        redirect('biodata');
    }
}
