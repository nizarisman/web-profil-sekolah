<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Slider extends CI_Model {

	public function getAllData()
	{
        $this->db->select('*');
        $this->db->from('sliders');
        $query = $this->db->get();
		return $query->result_array();
    }

    public function getDetailData($id)
	{
        $this->db->select('*');
		$this->db->from('sliders');
		$this->db->where('id', $id);
        $query = $this->db->get();
		return $query->result_array();
    }

    public function insertData($data)
	{
		$query = $this->db->insert('sliders', $data);
		return $query;
	}

	public function updateData($id,$data){
        $this->db->where(array('id' => $id));
        $res = $this->db->update('sliders',$data);
        return $res;
    }

    public function deleteData($id)
	{
		$this->db->where(array('id' => $id));
		$res = $this->db->delete("sliders");
		return $res;
	}

}

/* End of file Slider.php */
/* Location: ./application/models/Slider.php */