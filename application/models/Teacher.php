<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Teacher extends CI_Model {

	public function getAllData()
	{
        $this->db->select('*');
        $this->db->from('teachers');
        $query = $this->db->get();
		return $query->result_array();
    }

    public function getDetailData($id)
	{
        $this->db->select('*');
		$this->db->from('teachers');
		$this->db->where('id', $id);
        $query = $this->db->get();
		return $query->result_array();
    }

	public function getSingleData($id)
	{
        $this->db->select('*');
		$this->db->from('teachers');
		$this->db->where('id', $id);
        $query = $this->db->get();
		return $query->row_array();
    }

	public function getListData($limit, $start){
    	$this->db->select('*');
		$this->db->from('teachers');
		$this->db->limit($limit, $start);
        $query = $this->db->get();
        return $query->result_array();
    }

	public function getJoinData($id)
	{
        $this->db->select('*');
		$this->db->from('teachers a');
		$this->db->join('edu_teachers b', 'b.teacher_id = a.id');
		$this->db->where('a.id', $id);
        $query = $this->db->get();
		return $query->result_array();
    }

    public function insertData($data)
	{
		$query = $this->db->insert('teachers', $data);
		return $query;
	}

	public function updateData($id,$data){
        $this->db->where(array('id' => $id));
        $res = $this->db->update('teachers',$data);
        return $res;
    }

    public function deleteData($id)
	{
		$this->db->where(array('id' => $id));
		$res = $this->db->delete("teachers");
		return $res;
	}

}

