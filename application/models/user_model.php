<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

    public function get_user($username)
    {
        return $this->db->get_where('users', ['username' => $username])->row();
    }

    public function count_users()
    {
        return $this->db->count_all('users');
    }
}
