<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_Biodata extends CI_Model
{
    private $table = 'biodata';

    public function GetAll()
    {
        return $this->db->order_by('id', 'DESC')->get($this->table)->result();
    }

    public function GetById($id)
    {
        return $this->db->get_where($this->table, ['id' => $id])->row();
    }

    public function Count()
    {
        return $this->db->count_all($this->table);
    }

    public function Insert($data)
    {
        return $this->db->insert($this->table, $data);
    }

    public function Update($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update($this->table, $data);
    }

    public function Delete($id)
    {
        return $this->db->delete($this->table, ['id' => $id]);
    }
}
