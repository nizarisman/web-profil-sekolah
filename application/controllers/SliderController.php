<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class SliderController extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		
		if ($this->session->userdata("logged")<>1) {
	      redirect(site_url('auth'));
	    }

	    $this->load->model('Slider','slider');
	}

	public function index()
	{
		$data = array(
			'title' => 'Slider',
			'item' => $this->slider->getAllData() 
		);
		$this->load->view('layouts/header',$data);
		$this->load->view('slider/index');
		$this->load->view('layouts/footer');
	}

	public function store()
	{
        $config['upload_path'] = 'src/img/slider/'; 
        $config['allowed_types'] = 'gif|jpg|png|jpeg';  
        $config['encrypt_name'] = TRUE; 

        $this->upload->initialize($config);
        if(!empty($_FILES['picture']['name'])){
 
            if ($this->upload->do_upload('picture')){
                $gbr = $this->upload->data();
                //Compress Image
                $config['image_library']='gd2';
                $config['source_image']='src/img/slider/'.$gbr['file_name'];
                $config['create_thumb']= FALSE;
                $config['maintain_ratio']= FALSE;
                $config['quality']= '60%';
                $config['width']= 1920;
                $config['height']= 776;
                $config['new_image']= 'src/img/slider/'.$gbr['file_name'];
                $this->load->library('image_lib', $config);
                $this->image_lib->resize();

                $data = array(
                	'title' => $this->input->post('title'),
                	'picture' => $gbr['file_name']
                );
                $this->slider->insertData($data);

               	$this->session->set_flashdata('sukses', 'Disimpan');
				redirect('admin/slider');
            }
                      
        }else{
            $this->session->set_flashdata('gagal', 'Disimpan');
			redirect('admin/slider');
        }
	}

	public function update_data()
	{
		$id = $this->input->post('id');
		if ($_FILES['picture']['name']){

			$config['upload_path'] = 'src/img/slider/'; 
			$config['allowed_types'] = 'gif|jpg|png';  
			$config['encrypt_name'] = TRUE;

			$this->upload->initialize($config);
			if ( ! $this->upload->do_upload('picture')){
				$this->session->set_flashdata('gagal', 'Diupload');
				redirect('admin/slider');
			}else{
				$ambildata = $this->slider->getDetailData($id);
				foreach($ambildata as $foto){
					unlink('src/img/slider/'.$foto['picture']);
				}

				$gbr = $this->upload->data();
                $config['image_library']='gd2';
                $config['source_image']='src/img/slider/'.$gbr['file_name'];
                $config['create_thumb']= FALSE;
                $config['maintain_ratio']= FALSE;
                $config['quality']= '60%';
                $config['width']= 1920;
                $config['height']= 776;
                $config['new_image']= 'src/img/slider/'.$gbr['file_name'];
                $this->load->library('image_lib', $config);
                $this->image_lib->resize();

                $data = array(
                	'title' => $this->input->post('title'),
                	'picture' => $gbr['file_name']
                );
                unset($data['id']);
                $this->slider->updateData($id,$data);

               	$this->session->set_flashdata('sukses', 'Diubah');
				redirect('admin/slider');
			}
		}else{ 
            $data['title'] = $this->input->post('title');
			unset($data['id']);
			$this->slider->updateData($id,$data);

            $this->session->set_flashdata('sukses', 'Diubah');
			redirect('admin/slider');
		}
	}

	public function destroy($id)
	{
		$id = $this->uri->segment(2);
        //delete image
        $this->db->where('id',$id);
        $row = $this->db->get('sliders')->row();
        @unlink('src/img/slider/'.$row->picture);
        //delete data
        $this->db->where('id',$id);
        $this->db->delete('sliders');
        $this->session->set_flashdata('sukses', 'Dihapus');
		redirect('admin/slider');
	}

}

/* End of file SliderController.php */
/* Location: ./application/controllers/SliderController.php */