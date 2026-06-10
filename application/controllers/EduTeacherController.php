<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class EduTeacherController extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		
		if ($this->session->userdata("logged")<>1) {
	      redirect(site_url('auth'));
	    }

	    $this->load->model('EduTeacher','eduteacher');
	}

	public function index($id)
	{
		$id = $this->uri->segment(4);
		$data = array(
			'title' => 'Riwayat Pendidikan',
			'item' => $this->eduteacher->getAllData($id),
			'teacher_id' => $id 
		);
		$this->load->view('layouts/header',$data);
		$this->load->view('eduteacher/index');
		$this->load->view('layouts/footer');
	}

	public function store()
	{
		$teacher_id = $this->input->post('teacher_id');
		$data = array(
            'teacher_id' => $teacher_id,
			'jenjang' => $this->input->post('jenjang'),
			'jurusan' => $this->input->post('jurusan'),
			'perguruan' => $this->input->post('perguruan'),
			'tahun' => $this->input->post('tahun'),
        );
        $this->eduteacher->insertData($data);
        $this->session->set_flashdata('sukses', 'Disimpan');
		redirect('admin/teachers/education/'.$teacher_id);
	}

	public function update_data()
	{
		$id = $this->input->post('id');
        $teacher_id = $this->input->post('teacher_id');
		$data = array(
            'teacher_id' => $teacher_id,
			'jenjang' => $this->input->post('jenjang'),
			'jurusan' => $this->input->post('jurusan'),
			'perguruan' => $this->input->post('perguruan'),
			'tahun' => $this->input->post('tahun'),
        );
        $this->eduteacher->updateData($id,$data);
        $this->session->set_flashdata('sukses', 'Diubah');
		redirect('admin/teachers/education/'.$teacher_id);
	}

	public function destroy($id)
    {
        $id = $this->uri->segment(2);
		$teacher_id = $this->uri->segment(3);
        $this->eduteacher->deleteData($id);
        $this->session->set_flashdata('sukses', 'Dihapus');
		redirect('admin/teachers/education/'.$teacher_id);
    }

}

/* End of file Sambutan KepsekController.php */
/* Location: ./application/controllers/Sambutan KepsekController.php */