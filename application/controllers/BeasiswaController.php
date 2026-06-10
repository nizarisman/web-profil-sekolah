<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class BeasiswaController extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		
		if ($this->session->userdata("logged")<>1) {
	      redirect(site_url('auth'));
	    }

	    $this->load->model('Beasiswa','beasiswa');
	}

	public function index()
	{
		$data = array(
			'title' => 'Beasiswa',
			'item' => $this->beasiswa->getAllData() 
		);
		$this->load->view('layouts/header',$data);
		$this->load->view('beasiswa/index');
		$this->load->view('layouts/footer');
	}

	public function store()
	{
        $data = array(
			'title' => $this->input->post('title'),
			'description' => $this->input->post('description'),
			'organizer' => $this->input->post('organizer'),
			'deadline' => $this->input->post('deadline'),
			'link' => $this->input->post('link')
		);
		$this->beasiswa->insertData($data);

		$this->session->set_flashdata('sukses', 'Disimpan');
		redirect('admin/beasiswa');
	}

	public function update_data()
	{
		$id = $this->input->post('id');
		$data = array(
			'title' => $this->input->post('title'),
			'description' => $this->input->post('description'),
			'organizer' => $this->input->post('organizer'),
			'deadline' => $this->input->post('deadline'),
			'link' => $this->input->post('link')
		);
		unset($data['id']);
		$this->beasiswa->updateData($id,$data);

		$this->session->set_flashdata('sukses', 'Diubah');
		redirect('admin/beasiswa');
	}

	public function destroy($id)
	{
		$id = $this->uri->segment(2);
        $this->beasiswa->deleteData($id);
        $this->session->set_flashdata('sukses', 'Dihapus');
		redirect('admin/beasiswa');
	}

}

/* End of file BeasiswaController.php */
/* Location: ./application/controllers/BeasiswaController.php */