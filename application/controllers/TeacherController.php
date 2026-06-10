<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class TeacherController extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		
		if ($this->session->userdata("logged")<>1) {
	      redirect(site_url('auth'));
	    }

	    $this->load->model('Teacher','teacher');
	}

	public function index()
	{
		$data = array(
			'title' => 'Tenaga Kependidikan',
			'item' => $this->teacher->getAllData() 
		);
		$this->load->view('layouts/header',$data);
		$this->load->view('teacher/index');
		$this->load->view('layouts/footer');
	}

	public function create()
	{
		$data = array(
			'title' => 'Tenaga Kependidikan' 
		);
		$this->load->view('layouts/header',$data);
		$this->load->view('teacher/create');
		$this->load->view('layouts/footer');
	}

	public function store()
	{
        $config['upload_path'] = 'src/img/teacher/'; 
        $config['allowed_types'] = 'gif|jpg|png|jpeg';  
        $config['encrypt_name'] = TRUE; 

        $this->upload->initialize($config);
        if(!empty($_FILES['picture']['name'])){
 
            if ($this->upload->do_upload('picture')){
                $gbr = $this->upload->data();
                //Compress Image
                $config['image_library']='gd2';
                $config['source_image']='src/img/teacher/'.$gbr['file_name'];
                $config['create_thumb']= FALSE;
                $config['maintain_ratio']= FALSE;
                $config['quality']= '60%';
                $config['width']= 266;
                $config['height']= 359;
                $config['new_image']= 'src/img/teacher/'.$gbr['file_name'];
                $this->load->library('image_lib', $config);
                $this->image_lib->resize();

                $data = array(
                	'nip' => $this->input->post('nip'),
					'nama' => $this->input->post('nama'),
					'jabatan' => $this->input->post('jabatan'),
					'kontak' => $this->input->post('kontak'),
					'alamat' => $this->input->post('alamat'),
					'email' => $this->input->post('email'),
                	'picture' => $gbr['file_name']
                );
                $this->teacher->insertData($data);

               	$this->session->set_flashdata('sukses', 'Disimpan');
				redirect('admin/teachers');
            }
                      
        }else{
            $this->session->set_flashdata('gagal', 'Disimpan');
			redirect('admin/teachers');
        }
	}

	public function edit($id)
	{
		$id = $this->uri->segment(4);
		$data = array(
			'title' => 'Tenaga Kependidikan',
			'item' => $this->teacher->getSingleData($id) 
		);
		$this->load->view('layouts/header',$data);
		$this->load->view('teacher/update');
		$this->load->view('layouts/footer');
	}

	public function update_data()
	{
		$id = $this->input->post('id');
		if ($_FILES['picture']['name']){

			$config['upload_path'] = 'src/img/teacher/'; 
			$config['allowed_types'] = 'gif|jpg|png';  
			$config['encrypt_name'] = TRUE;

			$this->upload->initialize($config);
			if ( ! $this->upload->do_upload('picture')){
				$this->session->set_flashdata('gagal', 'Diupload');
				redirect('admin/teachers');
			}else{
				$ambildata = $this->teacher->getDetailData($id);
				foreach($ambildata as $foto){
					unlink('src/img/teacher/'.$foto['picture']);
				}

				$gbr = $this->upload->data();
                $config['image_library']='gd2';
                $config['source_image']='src/img/teacher/'.$gbr['file_name'];
                $config['create_thumb']= FALSE;
                $config['maintain_ratio']= FALSE;
                $config['quality']= '60%';
                $config['width']= 266;
                $config['height']= 359;
                $config['new_image']= 'src/img/teacher/'.$gbr['file_name'];
                $this->load->library('image_lib', $config);
                $this->image_lib->resize();

                $data = array(
                	'nip' => $this->input->post('nip'),
					'nama' => $this->input->post('nama'),
					'jabatan' => $this->input->post('jabatan'),
					'kontak' => $this->input->post('kontak'),
					'alamat' => $this->input->post('alamat'),
					'email' => $this->input->post('email'),
                	'picture' => $gbr['file_name']
                );
                unset($data['id']);
                $this->teacher->updateData($id,$data);

               	$this->session->set_flashdata('sukses', 'Diubah');
				redirect('admin/teachers');
			}
		}else{ 
            $data = array(
				'nip' => $this->input->post('nip'),
				'nama' => $this->input->post('nama'),
				'jabatan' => $this->input->post('jabatan'),
				'kontak' => $this->input->post('kontak'),
				'alamat' => $this->input->post('alamat'),
				'email' => $this->input->post('email'),
			);
			unset($data['id']);
			$this->teacher->updateData($id,$data);

            $this->session->set_flashdata('sukses', 'Diubah');
			redirect('admin/teachers');
		}
	}

	public function destroy($id)
	{
		$id = $this->uri->segment(2);
        //delete image
        $this->db->where('id',$id);
        $row = $this->db->get('teachers')->row();
        @unlink('src/img/teacher/'.$row->picture);
        //delete data
        $this->db->where('id',$id);
        $this->db->delete('teachers');
        $this->session->set_flashdata('sukses', 'Dihapus');
		redirect('admin/teachers');
	}

}

/* End of file Tenaga KependidikanController.php */
/* Location: ./application/controllers/Tenaga KependidikanController.php */