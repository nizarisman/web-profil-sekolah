<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class AchievementController extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		
		if ($this->session->userdata("logged")<>1) {
	      redirect(site_url('auth'));
	    }

	    $this->load->model('Achievement','achievement');
	}

	public function index()
	{
		$data = array(
			'title' => 'Prestasi',
			'item' => $this->achievement->getAllData() 
		);
		$this->load->view('layouts/header',$data);
		$this->load->view('achievement/index');
		$this->load->view('layouts/footer');
	}

	public function store()
	{
        $config['upload_path'] = 'src/img/achievement/'; 
        $config['allowed_types'] = 'gif|jpg|png|jpeg';  
        $config['encrypt_name'] = TRUE; 

        $this->upload->initialize($config);
        if(!empty($_FILES['picture']['name'])){
 
            if ($this->upload->do_upload('picture')){
                $gbr = $this->upload->data();
                //Compress Image
                $config['image_library']='gd2';
                $config['source_image']='src/img/achievement/'.$gbr['file_name'];
                $config['create_thumb']= FALSE;
                $config['maintain_ratio']= FALSE;
                $config['quality']= '60%';
                $config['width']= 320;
                $config['height']= 300;
                $config['new_image']= 'src/img/achievement/'.$gbr['file_name'];
                $this->load->library('image_lib', $config);
                $this->image_lib->resize();

                $data = array(
                	'title' => $this->input->post('title'),
					'level' => $this->input->post('level'),
					'team' => $this->input->post('team'),
					'year' => $this->input->post('year'),
                	'picture' => $gbr['file_name']
                );
                $this->achievement->insertData($data);

               	$this->session->set_flashdata('sukses', 'Disimpan');
				redirect('admin/achievement');
            }
                      
        }else{
            $this->session->set_flashdata('gagal', 'Disimpan');
			redirect('admin/achievement');
        }
	}

	public function update_data()
	{
		$id = $this->input->post('id');
		if ($_FILES['picture']['name']){

			$config['upload_path'] = 'src/img/achievement/'; 
			$config['allowed_types'] = 'gif|jpg|png';  
			$config['encrypt_name'] = TRUE;

			$this->upload->initialize($config);
			if ( ! $this->upload->do_upload('picture')){
				$this->session->set_flashdata('gagal', 'Diupload');
				redirect('admin/achievement');
			}else{
				$ambildata = $this->achievement->getDetailData($id);
				foreach($ambildata as $foto){
					unlink('src/img/achievement/'.$foto['picture']);
				}

				$gbr = $this->upload->data();
                $config['image_library']='gd2';
                $config['source_image']='src/img/achievement/'.$gbr['file_name'];
                $config['create_thumb']= FALSE;
                $config['maintain_ratio']= FALSE;
                $config['quality']= '60%';
                $config['width']= 320;
                $config['height']= 300;
                $config['new_image']= 'src/img/achievement/'.$gbr['file_name'];
                $this->load->library('image_lib', $config);
                $this->image_lib->resize();

                $data = array(
                	'title' => $this->input->post('title'),
					'level' => $this->input->post('level'),
					'team' => $this->input->post('team'),
					'year' => $this->input->post('year'),
                	'picture' => $gbr['file_name']
                );
                unset($data['id']);
                $this->achievement->updateData($id,$data);

               	$this->session->set_flashdata('sukses', 'Diubah');
				redirect('admin/achievement');
			}
		}else{ 
			$data = array(
				'title' => $this->input->post('title'),
				'level' => $this->input->post('level'),
				'team' => $this->input->post('team'),
				'year' => $this->input->post('year')
			);
			unset($data['id']);
			$this->achievement->updateData($id,$data);

            $this->session->set_flashdata('sukses', 'Diubah');
			redirect('admin/achievement');
		}
	}

	public function destroy($id)
	{
		$id = $this->uri->segment(2);
        //delete image
        $this->db->where('id',$id);
        $row = $this->db->get('achievements')->row();
        @unlink('src/img/achievement/'.$row->picture);
        //delete data
        $this->db->where('id',$id);
        $this->db->delete('achievements');
        $this->session->set_flashdata('sukses', 'Dihapus');
		redirect('admin/achievement');
	}

}

/* End of file PrestasiController.php */
/* Location: ./application/controllers/PrestasiController.php */