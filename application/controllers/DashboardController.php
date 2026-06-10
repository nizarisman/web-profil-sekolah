<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class DashboardController extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		
		if ($this->session->userdata("logged")<>1) {
	      redirect(site_url('auth'));
	    }
	}

	public function index()
	{
		$data = array(
			'title' => 'Dashboard', 
		);
		$this->load->view('layouts/header',$data);
		$this->load->view('dashboard/index');
		$this->load->view('layouts/footer');
	}

}

/* End of file DashboardController.php */
/* Location: ./application/controllers/DashboardController.php */