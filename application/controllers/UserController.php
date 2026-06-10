<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class UserController extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		
		if ($this->session->userdata("logged")<>1) {
	      redirect(site_url('auth'));
	    }

	    $this->load->model('User','user');
	}

	public function index()
	{
		$data = array(
			'title' => 'User',
			'item' => $this->user->getAllData() 
		);
		$this->load->view('layouts/header',$data);
		$this->load->view('user/index');
		$this->load->view('layouts/footer');
	}

	public function store()
	{
        $data = array(
			'name' => $this->input->post('name'),
			'username' => $this->input->post('username'),
			'password' => sha1($this->input->post('password')),
			'last_login' => date("Y-m-d h:i:s")
		);
		$this->user->insertData($data);

		$this->session->set_flashdata('sukses', 'Disimpan');
		redirect('admin/user');
	}

	public function destroy($id)
	{
		$id = $this->uri->segment(2);
        $this->user->deleteData($id);
        $this->session->set_flashdata('sukses', 'Dihapus');
		redirect('admin/user');
	}

	public function pengaturan()
	{
		$data = array(
			'title' => 'Pengaturan' 
		);
		$this->load->view('layouts/header',$data);
		$this->load->view('pengaturan/index');
		$this->load->view('layouts/footer');
	}

	public function update_data()
	{
		$data = array(
			'name' => $this->input->post('name'),
			'username' => $this->input->post('username')
		);

		$id = $this->session->userdata('id');
		$this->user->updateData($id,$data);
		$this->session->set_userdata($data);
		$this->session->set_flashdata('sukses', 'Diubah');
		redirect('admin/pengaturan');
	}

	public function update_password()
	{
		$this->form_validation->set_rules('password','Password Baru','required|min_length[5]',
			array(
				'required'=>"<p>Password tidak boleh kosong</p>",
				'min_length'=>"<p>Password minimal 5 Karakter</p>"
			)
		);

		if ($this->form_validation->run() != false) {

			$password = $this->input->post('password');
			$password_dua = $this->input->post('password_dua');
			if ($password == $password_dua) {
				
				$data = array(
					'password' => sha1($this->input->post('password'))
				);

				$id = $this->session->userdata('id');
				$query = $this->user->updateData($id,$data);
				if ($query) {
					$this->session->sess_destroy();
					redirect('auth');
				} else {
					$this->session->set_flashdata('gagal', 'Diubah');
					redirect('admin/pengaturan');
				}

			} else {
				$this->session->set_flashdata('gagal_store', 'Password yang anda masukan tidak sama..');
				redirect('admin/pengaturan');
			}	

		}else {
			$data = array(
				'title' => 'Pengaturan' 
			);
			$this->load->view('layouts/header',$data);
			$this->load->view('pengaturan/index');
			$this->load->view('layouts/footer');
		}
	}

}

/* End of file UserController.php */
/* Location: ./application/controllers/UserController.php */