<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class HistoryController extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		
		if ($this->session->userdata("logged")<>1) {
	      redirect(site_url('auth'));
	    }

	    $this->load->model('History','history');
	}

	public function index()
	{
		$data = array(
			'title' => 'Sejarah',
			'item' => $this->history->getSingleData() 
		);
		$this->load->view('layouts/header',$data);
		$this->load->view('history/index');
		$this->load->view('layouts/footer');
	}

	public function update_data()
	{
		$id = $this->input->post('id');
        $data['description'] = $this->input->post('description');
        $this->history->updateData($id,$data);
        $this->session->set_flashdata('sukses', 'Diubah');
		redirect('admin/history');
	}

}

/* End of file SejarahController.php */
/* Location: ./application/controllers/SejarahController.php */