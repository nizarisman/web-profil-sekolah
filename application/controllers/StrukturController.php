<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class StrukturController extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		
		if ($this->session->userdata("logged")<>1) {
	      redirect(site_url('auth'));
	    }

	    $this->load->model('Struktur','struktur');
	}

	public function index()
	{
		$data = array(
			'title' => 'Struktur Organisasi',
			'item' => $this->struktur->getSingleData() 
		);
		$this->load->view('layouts/header',$data);
		$this->load->view('struktur/index');
		$this->load->view('layouts/footer');
	}

	public function update_data()
	{
		$id = $this->input->post('id');
        $data['description'] = $this->input->post('description');
        $this->struktur->updateData($id,$data);
        $this->session->set_flashdata('sukses', 'Diubah');
		redirect('admin/struktur');
	}

}
