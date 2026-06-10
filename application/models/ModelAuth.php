<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class ModelAuth extends CI_Model {

	public function cekDataLogin($username,$password) {
		$this->db->where('username', $username);
		$this->db->where('password', $password);
		$query =  $this->db->get('users');
		return $query->num_rows();
	}

	public function getDataLogin($username,$password) {
		$this->db->where('username', $username);
		$this->db->where('password', $password);
		return $this->db->get('users')->row();
	}

}

/* End of file ModelAuth.php */
/* Location: ./application/models/ModelAuth.php */