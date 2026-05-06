<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->helper('url');
        $this->load->model('M_Biodata');
        $this->load->model('User_model');

        if (!$this->session->userdata('login')) {
            redirect('auth');
        }
    }

    public function index()
    {
        $data = [
            'judul'          => 'Dashboard',
            'total_biodata'  => $this->M_Biodata->Count(),
            'total_users'    => $this->User_model->count_users(),
            'username'       => $this->session->userdata('username'),
            'nama_lengkap'   => $this->session->userdata('nama_lengkap'),
            'role'           => $this->session->userdata('role'),
        ];
        $this->load->view('dashboard', $data);
    }
}
