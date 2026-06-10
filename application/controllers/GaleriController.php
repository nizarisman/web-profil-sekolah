<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class GaleriController extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		
		if ($this->session->userdata("logged")<>1) {
	      redirect(site_url('auth'));
	    }

	    $this->load->model('Galeri','galeri');
	}

	public function index()
	{
		$data = array(
			'title' => 'Galeri',
			'item' => $this->galeri->getAllData() 
		);
		$this->load->view('layouts/header',$data);
		$this->load->view('galeri/index');
		$this->load->view('layouts/footer');
	}

	public function store()
	{
        $config['upload_path'] = 'src/img/galeri/'; 
        $config['allowed_types'] = 'gif|jpg|png|jpeg';  
        $config['encrypt_name'] = TRUE; 

        $this->upload->initialize($config);
        if(!empty($_FILES['picture']['name'])){
 
            if ($this->upload->do_upload('picture')){
                $gbr = $this->upload->data();
                //Compress Image
                $config['image_library']='gd2';
                $config['source_image']='src/img/galeri/'.$gbr['file_name'];
                $config['create_thumb']= FALSE;
                $config['maintain_ratio']= FALSE;
                $config['quality']= '60%';
                $config['width']= 330;
                $config['height']= 229;
                $config['new_image']= 'src/img/galeri/'.$gbr['file_name'];
                $this->load->library('image_lib', $config);
                $this->image_lib->resize();

                $data = array(
                	'title' => $this->input->post('title'),
                	'picture' => $gbr['file_name'],
					'created_at' => date("Y-m-d")
                );
                $this->galeri->insertData($data);

               	$this->session->set_flashdata('sukses', 'Disimpan');
				redirect('admin/galeri');
            }
                      
        }else{
            $this->session->set_flashdata('gagal', 'Disimpan');
			redirect('admin/galeri');
        }
	}

	public function update_data()
	{
		$id = $this->input->post('id');
		if ($_FILES['picture']['name']){

			$config['upload_path'] = 'src/img/galeri/'; 
			$config['allowed_types'] = 'gif|jpg|png';  
			$config['encrypt_name'] = TRUE;

			$this->upload->initialize($config);
			if ( ! $this->upload->do_upload('picture')){
				$this->session->set_flashdata('gagal', 'Diupload');
				redirect('admin/galeri');
			}else{
				$ambildata = $this->galeri->getDetailData($id);
				foreach($ambildata as $foto){
					unlink('src/img/galeri/'.$foto['picture']);
				}

				$gbr = $this->upload->data();
                $config['image_library']='gd2';
                $config['source_image']='src/img/galeri/'.$gbr['file_name'];
                $config['create_thumb']= FALSE;
                $config['maintain_ratio']= FALSE;
                $config['quality']= '60%';
                $config['width']= 330;
                $config['height']= 229;
                $config['new_image']= 'src/img/galeri/'.$gbr['file_name'];
                $this->load->library('image_lib', $config);
                $this->image_lib->resize();

                $data = array(
                	'title' => $this->input->post('title'),
                	'picture' => $gbr['file_name'],
					'created_at' => date("Y-m-d")
                );
                unset($data['id']);
                $this->galeri->updateData($id,$data);

               	$this->session->set_flashdata('sukses', 'Diubah');
				redirect('admin/galeri');
			}
		}else{ 
            $data['title'] = $this->input->post('title');
			$data['created_at'] = date("Y-m-d");
			unset($data['id']);
			$this->galeri->updateData($id,$data);

            $this->session->set_flashdata('sukses', 'Diubah');
			redirect('admin/galeri');
		}
	}

	public function destroy($id)
	{
		$id = $this->uri->segment(2);
        //delete image
        $this->db->where('id',$id);
        $row = $this->db->get('galeri')->row();
        @unlink('src/img/galeri/'.$row->picture);
        //delete data
        $this->db->where('id',$id);
        $this->db->delete('galeri');
        $this->session->set_flashdata('sukses', 'Dihapus');
		redirect('admin/galeri');
	}

}

/* End of file GaleriController.php */
/* Location: ./application/controllers/GaleriController.php */