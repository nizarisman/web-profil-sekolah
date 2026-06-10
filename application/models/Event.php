<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Event extends CI_Model {

	public function getAllData()
	{
        $this->db->select('*');
        $this->db->from('events');
        $query = $this->db->get();
		return $query->result_array();
    }

	public function getLimitData()
	{
        $this->db->select('*');
        $this->db->from('events');		
		$this->db->limit(4);
		$this->db->order_by('id', 'desc');
        $query = $this->db->get();
		return $query->result_array();
    }

	public function getListData($limit, $start){
    	$this->db->select('*');
		$this->db->from('events');
		$this->db->order_by('id', 'desc');
		$this->db->limit($limit, $start);
        $query = $this->db->get();
        return $query->result_array();
    }

	public function getDetailSlugData($slug)
	{
        $this->db->select('*');
		$this->db->from('events');
		$this->db->where('slug', $slug);
        $query = $this->db->get();
		return $query->row_array();
    }

    public function getDetailData($id)
	{
        $this->db->select('*');
		$this->db->from('events');
		$this->db->where('id', $id);
        $query = $this->db->get();
		return $query->result_array();
    }

	public function getSingleData($id)
	{
        $this->db->select('*');
		$this->db->from('events');
		$this->db->where('id', $id);
        $query = $this->db->get();
		return $query->row_array();
    }

    public function insertData($data)
	{
		$query = $this->db->insert('events', $data);
		return $query;
	}

	public function updateData($id,$data){
        $this->db->where(array('id' => $id));
        $res = $this->db->update('events',$data);
        return $res;
    }

    public function deleteData($id)
	{
		$this->db->where(array('id' => $id));
		$res = $this->db->delete("events");
		return $res;
	}

}

