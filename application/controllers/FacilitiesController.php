<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class FacilitiesController extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		
		if ($this->session->userdata("logged")<>1) {
	      redirect(site_url('auth'));
	    }

	    $this->load->model('Facilities','facilities');
	}

	public function index()
	{
		$data = array(
			'title' => 'Fasilitas',
			'item' => $this->facilities->getAllData() 
		);
		$this->load->view('layouts/header',$data);
		$this->load->view('facilities/index');
		$this->load->view('layouts/footer');
	}

	public function store()
	{
        $config['upload_path'] = 'src/img/facilities/'; 
        $config['allowed_types'] = 'gif|jpg|png|jpeg';  
        $config['encrypt_name'] = TRUE; 

        $this->upload->initialize($config);
        if(!empty($_FILES['picture']['name'])){
 
            if ($this->upload->do_upload('picture')){
                $gbr = $this->upload->data();
                //Compress Image
                $config['image_library']='gd2';
                $config['source_image']='src/img/facilities/'.$gbr['file_name'];
                $config['create_thumb']= FALSE;
                $config['maintain_ratio']= FALSE;
                $config['quality']= '60%';
                $config['width']= 271;
                $config['height']= 281;
                $config['new_image']= 'src/img/facilities/'.$gbr['file_name'];
                $this->load->library('image_lib', $config);
                $this->image_lib->resize();

                $data = array(
                	'title' => $this->input->post('title'),
                	'picture' => $gbr['file_name']
                );
                $this->facilities->insertData($data);

               	$this->session->set_flashdata('sukses', 'Disimpan');
				redirect('admin/facilities');
            }
                      
        }else{
            $this->session->set_flashdata('gagal', 'Disimpan');
			redirect('admin/facilities');
        }
	}

	public function update_data()
	{
		$id = $this->input->post('id');
		if ($_FILES['picture']['name']){

			$config['upload_path'] = 'src/img/facilities/'; 
			$config['allowed_types'] = 'gif|jpg|png';  
			$config['encrypt_name'] = TRUE;

			$this->upload->initialize($config);
			if ( ! $this->upload->do_upload('picture')){
				$this->session->set_flashdata('gagal', 'Diupload');
				redirect('admin/facilities');
			}else{
				$ambildata = $this->facilities->getDetailData($id);
				foreach($ambildata as $foto){
					unlink('src/img/facilities/'.$foto['picture']);
				}

				$gbr = $this->upload->data();
                $config['image_library']='gd2';
                $config['source_image']='src/img/facilities/'.$gbr['file_name'];
                $config['create_thumb']= FALSE;
                $config['maintain_ratio']= FALSE;
                $config['quality']= '60%';
                $config['width']= 271;
                $config['height']= 281;
                $config['new_image']= 'src/img/facilities/'.$gbr['file_name'];
                $this->load->library('image_lib', $config);
                $this->image_lib->resize();

                $data = array(
                	'title' => $this->input->post('title'),
                	'picture' => $gbr['file_name']
                );
                unset($data['id']);
                $this->facilities->updateData($id,$data);

               	$this->session->set_flashdata('sukses', 'Diubah');
				redirect('admin/facilities');
			}
		}else{ 
            $data['title'] = $this->input->post('title');
			unset($data['id']);
			$this->facilities->updateData($id,$data);

            $this->session->set_flashdata('sukses', 'Diubah');
			redirect('admin/facilities');
		}
	}

	public function destroy($id)
	{
		$id = $this->uri->segment(2);
        //delete image
        $this->db->where('id',$id);
        $row = $this->db->get('facilities')->row();
        @unlink('src/img/facilities/'.$row->picture);
        //delete data
        $this->db->where('id',$id);
        $this->db->delete('facilities');
        $this->session->set_flashdata('sukses', 'Dihapus');
		redirect('admin/facilities');
	}

}

/* End of file FasilitasController.php */
/* Location: ./application/controllers/FasilitasController.php */