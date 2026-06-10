<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class VisiMisiController extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		
		if ($this->session->userdata("logged")<>1) {
	      redirect(site_url('auth'));
	    }

	    $this->load->model('VisiMisi','vm');
	}

	public function index()
	{
		$data = array(
			'title' => 'Visi dan Misi',
			'item' => $this->vm->getSingleData() 
		);
		$this->load->view('layouts/header',$data);
		$this->load->view('visi-misi/index');
		$this->load->view('layouts/footer');
	}

	public function update_data()
	{
		$id = $this->input->post('id');
        $data['description'] = $this->input->post('description');
        $this->vm->updateData($id,$data);
        $this->session->set_flashdata('sukses', 'Diubah');
		redirect('admin/visi-misi');
	}

}
