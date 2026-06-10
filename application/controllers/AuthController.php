<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class AuthController extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		
		$this->load->model('ModelAuth','auth');
	}

	public function index()
	{
		$this->load->view('auth/login');
	}

	public function login()
	{
		$this->form_validation->set_rules('username','Username','required|min_length[5]',
			array(
				'required'=>"<p class='text-danger'>Username tidak boleh kosong</p>",
				'min_length'=>"<p class='text-danger'>Username minimal 5 Karakter</p>"
			)
		);
		$this->form_validation->set_rules('password','Password','required|min_length[5]',
			array(
				'required'=>"<p class='text-danger'>Password tidak boleh kosong</p>",
				'min_length'=>"<p class='text-danger'>Password minimal 5 Karakter</p>"
			)
		);

		if ($this->form_validation->run() != false) {
			$username = $this->input->post('username');
			$password = $this->input->post('password');

			$cek = $this->auth->cekDataLogin($username,sha1($password));
			if ($cek == 1) {

				$row = $this->auth->getDataLogin($username,sha1($password));
				$data = array(
					'logged' => TRUE,
					'id' => $row->id,
					'name' => $row->name,
					'username' => $row->username
				);
				$this->session->set_userdata($data);

				redirect('admin/dashboard');
			} else {
				$this->session->set_flashdata('gagal_login', 'Username atau Password Salah');
				redirect('auth');
			}
		} else {
			$this->load->view('auth/login');
		}
	}

	public function logout()
	{
		$this->session->sess_destroy();
		redirect('auth');
	}

}

/* End of file LoginController.php */
/* Location: ./application/controllers/LoginController.php */