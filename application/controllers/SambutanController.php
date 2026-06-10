<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class SambutanController extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		
		if ($this->session->userdata("logged")<>1) {
	      redirect(site_url('auth'));
	    }

	    $this->load->model('Sambutan','sambutan');
	}

	public function index()
	{
		$data = array(
			'title' => 'Sambutan Kepsek',
			'item' => $this->sambutan->getSingleData() 
		);
		$this->load->view('layouts/header',$data);
		$this->load->view('sambutan/index');
		$this->load->view('layouts/footer');
	}

	public function update_data()
	{
		$id = $this->input->post('id');
        $data['description'] = $this->input->post('description');
        $this->sambutan->updateData($id,$data);
        $this->session->set_flashdata('sukses', 'Diubah');
		redirect('admin/sambutan');
	}

}

/* End of file Sambutan KepsekController.php */
/* Location: ./application/controllers/Sambutan KepsekController.php */