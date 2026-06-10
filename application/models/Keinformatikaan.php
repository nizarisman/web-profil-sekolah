<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Keinformatikaan extends CI_Model {

	public function getAllData()
	{
        $this->db->select('*');
        $this->db->from('keinformatikaan');
        $query = $this->db->get();
		return $query->result_array();
    }

	public function getDetailSlugData($slug)
	{
        $this->db->select('*');
		$this->db->from('keinformatikaan');
		$this->db->where('slug', $slug);
        $query = $this->db->get();
		return $query->row_array();
    }

    public function getDetailData($id)
	{
        $this->db->select('*');
		$this->db->from('keinformatikaan');
		$this->db->where('id', $id);
        $query = $this->db->get();
		return $query->result_array();
    }

	public function getSingleData($id)
	{
        $this->db->select('*');
		$this->db->from('keinformatikaan');
		$this->db->where('id', $id);
        $query = $this->db->get();
		return $query->row_array();
    }

    public function insertData($data)
	{
		$query = $this->db->insert('keinformatikaan', $data);
		return $query;
	}

	public function updateData($id,$data){
        $this->db->where(array('id' => $id));
        $res = $this->db->update('keinformatikaan',$data);
        return $res;
    }

    public function deleteData($id)
	{
		$this->db->where(array('id' => $id));
		$res = $this->db->delete("keinformatikaan");
		return $res;
	}

}

