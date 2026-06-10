<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class KeinformatikaanController extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		
		if ($this->session->userdata("logged")<>1) {
	      redirect(site_url('auth'));
	    }

	    $this->load->model('Keinformatikaan','keinformatikaan');
	}

	public function index()
	{
		$data = array(
			'title' => 'Keinformatikaan',
			'item' => $this->keinformatikaan->getAllData() 
		);
		$this->load->view('layouts/header',$data);
		$this->load->view('keinformatikaan/index');
		$this->load->view('layouts/footer');
	}

	public function create()
	{
		$data = array(
			'title' => 'Keinformatikaan' 
		);
		$this->load->view('layouts/header',$data);
		$this->load->view('keinformatikaan/create');
		$this->load->view('layouts/footer');
	}

	public function store()
	{
        $config['upload_path'] = 'src/img/keinformatikaan/'; 
        $config['allowed_types'] = 'gif|jpg|png|jpeg';  
        $config['encrypt_name'] = TRUE; 

        $this->upload->initialize($config);
        if(!empty($_FILES['picture']['name'])){
 
            if ($this->upload->do_upload('picture')){
                $gbr = $this->upload->data();
                //Compress Image
                $config['image_library']='gd2';
                $config['source_image']='src/img/keinformatikaan/'.$gbr['file_name'];
                $config['create_thumb']= FALSE;
                $config['maintain_ratio']= FALSE;
                $config['quality']= '60%';
                $config['width']= 845;
                $config['height']= 533;
                $config['new_image']= 'src/img/keinformatikaan/'.$gbr['file_name'];
                $this->load->library('image_lib', $config);
                $this->image_lib->resize();

                $data = array(
                	'title' => $this->input->post('title'),
					'description' => $this->input->post('description'),
					'tag' => $this->input->post('tag'),
					'slug' => slug($this->input->post('title')),
                	'picture' => $gbr['file_name']
                );
                $this->keinformatikaan->insertData($data);

               	$this->session->set_flashdata('sukses', 'Disimpan');
				redirect('admin/keinformatikaan');
            }
                      
        }else{
            $this->session->set_flashdata('gagal', 'Disimpan');
			redirect('admin/keinformatikaan');
        }
	}

	public function edit($id)
	{
		$id = $this->uri->segment(4);
		$data = array(
			'title' => 'Keinformatikaan',
			'item' => $this->keinformatikaan->getSingleData($id) 
		);
		$this->load->view('layouts/header',$data);
		$this->load->view('keinformatikaan/update');
		$this->load->view('layouts/footer');
	}

	public function update_data()
	{
		$id = $this->input->post('id');
		if ($_FILES['picture']['name']){

			$config['upload_path'] = 'src/img/keinformatikaan/'; 
			$config['allowed_types'] = 'gif|jpg|png';  
			$config['encrypt_name'] = TRUE;

			$this->upload->initialize($config);
			if ( ! $this->upload->do_upload('picture')){
				$this->session->set_flashdata('gagal', 'Diupload');
				redirect('admin/keinformatikaan');
			}else{
				$ambildata = $this->keinformatikaan->getDetailData($id);
				foreach($ambildata as $foto){
					unlink('src/img/keinformatikaan/'.$foto['picture']);
				}

				$gbr = $this->upload->data();
                $config['image_library']='gd2';
                $config['source_image']='src/img/keinformatikaan/'.$gbr['file_name'];
                $config['create_thumb']= FALSE;
                $config['maintain_ratio']= FALSE;
                $config['quality']= '60%';
                $config['width']= 845;
                $config['height']= 533;
                $config['new_image']= 'src/img/keinformatikaan/'.$gbr['file_name'];
                $this->load->library('image_lib', $config);
                $this->image_lib->resize();

                $data = array(
                	'title' => $this->input->post('title'),
					'description' => $this->input->post('description'),
					'tag' => $this->input->post('tag'),
					'slug' => slug($this->input->post('title')),
                	'picture' => $gbr['file_name']
                );
                unset($data['id']);
                $this->keinformatikaan->updateData($id,$data);

               	$this->session->set_flashdata('sukses', 'Diubah');
				redirect('admin/keinformatikaan');
			}
		}else{ 
            $data = array(
				'title' => $this->input->post('title'),
				'description' => $this->input->post('description'),
				'tag' => $this->input->post('tag'),
				'slug' => slug($this->input->post('title'))
			);
			unset($data['id']);
			$this->keinformatikaan->updateData($id,$data);

            $this->session->set_flashdata('sukses', 'Diubah');
			redirect('admin/keinformatikaan');
		}
	}

	public function destroy($id)
	{
		$id = $this->uri->segment(2);
        //delete image
        $this->db->where('id',$id);
        $row = $this->db->get('keinformatikaan')->row();
        @unlink('src/img/keinformatikaan/'.$row->picture);
        //delete data
        $this->db->where('id',$id);
        $this->db->delete('keinformatikaan');
        $this->session->set_flashdata('sukses', 'Dihapus');
		redirect('admin/keinformatikaan');
	}

}

/* End of file KeinformatikaanController.php */
/* Location: ./application/controllers/KeinformatikaanController.php */