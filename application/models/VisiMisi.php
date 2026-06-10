<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class VisiMisi extends CI_Model {

	public function getSingleData()
	{
        $this->db->select('*');
		$this->db->from('visi_misi');
        $query = $this->db->get();
		return $query->row_array();
    }

	public function updateData($id,$data){
        $this->db->where(array('id' => $id));
        $res = $this->db->update('visi_misi',$data);
        return $res;
    }

}

