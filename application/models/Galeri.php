<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Galeri extends CI_Model {

	public function getAllData()
	{
        $this->db->select('*');
        $this->db->from('galeri');
        $query = $this->db->get();
		return $query->result_array();
    }

    public function getDetailData($id)
	{
        $this->db->select('*');
		$this->db->from('galeri');
		$this->db->where('id', $id);
        $query = $this->db->get();
		return $query->result_array();
    }

	public function getListData($limit, $start){
    	$this->db->select('*');
		$this->db->from('galeri');
		$this->db->order_by('id', 'desc');
		$this->db->limit($limit, $start);
        $query = $this->db->get();
        return $query->result_array();
    }

    public function insertData($data)
	{
		$query = $this->db->insert('galeri', $data);
		return $query;
	}

	public function updateData($id,$data){
        $this->db->where(array('id' => $id));
        $res = $this->db->update('galeri',$data);
        return $res;
    }

    public function deleteData($id)
	{
		$this->db->where(array('id' => $id));
		$res = $this->db->delete("galeri");
		return $res;
	}

}

/* End of file Slider.php */
/* Location: ./application/models/Slider.php */