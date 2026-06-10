<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class EduTeacher extends CI_Model {

	public function getAllData($id)
	{
        $this->db->select('*');
        $this->db->from('edu_teachers');
		$this->db->where('teacher_id', $id);
        $query = $this->db->get();
		return $query->result_array();
    }

    public function getDetailData($id)
	{
        $this->db->select('*');
		$this->db->from('edu_teachers');
		$this->db->where('id', $id);
        $query = $this->db->get();
		return $query->result_array();
    }

	public function getSingleData($id)
	{
        $this->db->select('*');
		$this->db->from('edu_teachers');
		$this->db->where('id', $id);
        $query = $this->db->get();
		return $query->row_array();
    }

    public function insertData($data)
	{
		$query = $this->db->insert('edu_teachers', $data);
		return $query;
	}

	public function updateData($id,$data){
        $this->db->where(array('id' => $id));
        $res = $this->db->update('edu_teachers',$data);
        return $res;
    }

    public function deleteData($id)
	{
		$this->db->where(array('id' => $id));
		$res = $this->db->delete("edu_teachers");
		return $res;
	}

}

