<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ekskul extends CI_Model {

	public function getAllData()
	{
        $this->db->select('*');
        $this->db->from('ekskul');
		$this->db->order_by('id', 'desc');
        $query = $this->db->get();
		return $query->result_array();
    }

	public function getListData($limit, $start){
    	$this->db->select('*');
		$this->db->from('ekskul');
		$this->db->limit($limit, $start);
        $query = $this->db->get();
        return $query->result_array();
    }

    public function getDetailData($id)
	{
        $this->db->select('*');
		$this->db->from('ekskul');
		$this->db->where('id', $id);
        $query = $this->db->get();
		return $query->result_array();
    }

	public function getSingleData($id)
	{
        $this->db->select('*');
		$this->db->from('ekskul');
		$this->db->where('id', $id);
        $query = $this->db->get();
		return $query->row_array();
    }

    public function insertData($data)
	{
		$query = $this->db->insert('ekskul', $data);
		return $query;
	}

	public function updateData($id,$data){
        $this->db->where(array('id' => $id));
        $res = $this->db->update('ekskul',$data);
        return $res;
    }

    public function deleteData($id)
	{
		$this->db->where(array('id' => $id));
		$res = $this->db->delete("ekskul");
		return $res;
	}

}

