<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class PengumumanController extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		
		if ($this->session->userdata("logged")<>1) {
	      redirect(site_url('auth'));
	    }

	    $this->load->model('Pengumuman','pengumuman');
	}

	public function index()
	{
		$data = array(
			'title' => 'Pengumuman',
			'item' => $this->pengumuman->getAllData() 
		);
		$this->load->view('layouts/header',$data);
		$this->load->view('pengumuman/index');
		$this->load->view('layouts/footer');
	}

	public function store()
	{
        $data = array(
			'title' => $this->input->post('title'),
			'description' => $this->input->post('description'),
			'created_at' => date("Y-m-d h:i:s")
		);
		$this->pengumuman->insertData($data);

		$this->session->set_flashdata('sukses', 'Disimpan');
		redirect('admin/pengumuman');
	}

	public function update_data()
	{
		$id = $this->input->post('id');
		$data = array(
			'title' => $this->input->post('title'),
			'description' => $this->input->post('description'),
			'created_at' => date("Y-m-d h:i:s")
		);
		unset($data['id']);
		$this->pengumuman->updateData($id,$data);

		$this->session->set_flashdata('sukses', 'Diubah');
		redirect('admin/pengumuman');
	}

	public function destroy($id)
	{
		$id = $this->uri->segment(2);
        $this->pengumuman->deleteData($id);
        $this->session->set_flashdata('sukses', 'Dihapus');
		redirect('admin/pengumuman');
	}

}

/* End of file PengumumanController.php */
/* Location: ./application/controllers/PengumumanController.php */