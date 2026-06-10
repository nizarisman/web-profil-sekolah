<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class EkskulController extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		
		if ($this->session->userdata("logged")<>1) {
	      redirect(site_url('auth'));
	    }

	    $this->load->model('Ekskul','ekskul');
	}

	public function index()
	{
		$data = array(
			'title' => 'Ekstrakurikuler',
			'item' => $this->ekskul->getAllData() 
		);
		$this->load->view('layouts/header',$data);
		$this->load->view('ekskul/index');
		$this->load->view('layouts/footer');
	}

	public function store()
	{
        $config['upload_path'] = 'src/img/ekskul/'; 
        $config['allowed_types'] = 'gif|jpg|png|jpeg';  
        $config['encrypt_name'] = TRUE; 

        $this->upload->initialize($config);
        if(!empty($_FILES['picture']['name'])){
 
            if ($this->upload->do_upload('picture')){
                $gbr = $this->upload->data();
                //Compress Image
                $config['image_library']='gd2';
                $config['source_image']='src/img/ekskul/'.$gbr['file_name'];
                $config['create_thumb']= FALSE;
                $config['maintain_ratio']= FALSE;
                $config['quality']= '60%';
                $config['width']= 271;
                $config['height']= 281;
                $config['new_image']= 'src/img/ekskul/'.$gbr['file_name'];
                $this->load->library('image_lib', $config);
                $this->image_lib->resize();

                $data = array(
                	'title' => $this->input->post('title'),
					'link' => $this->input->post('link'),
                	'picture' => $gbr['file_name']
                );
                $this->ekskul->insertData($data);

               	$this->session->set_flashdata('sukses', 'Disimpan');
				redirect('admin/ekskul');
            }
                      
        }else{
            $this->session->set_flashdata('gagal', 'Disimpan');
			redirect('admin/ekskul');
        }
	}

	public function update_data()
	{
		$id = $this->input->post('id');
		if ($_FILES['picture']['name']){

			$config['upload_path'] = 'src/img/ekskul/'; 
			$config['allowed_types'] = 'gif|jpg|png';  
			$config['encrypt_name'] = TRUE;

			$this->upload->initialize($config);
			if ( ! $this->upload->do_upload('picture')){
				$this->session->set_flashdata('gagal', 'Diupload');
				redirect('admin/ekskul');
			}else{
				$ambildata = $this->ekskul->getDetailData($id);
				foreach($ambildata as $foto){
					unlink('src/img/ekskul/'.$foto['picture']);
				}

				$gbr = $this->upload->data();
                $config['image_library']='gd2';
                $config['source_image']='src/img/ekskul/'.$gbr['file_name'];
                $config['create_thumb']= FALSE;
                $config['maintain_ratio']= FALSE;
                $config['quality']= '60%';
                $config['width']= 271;
                $config['height']= 281;
                $config['new_image']= 'src/img/ekskul/'.$gbr['file_name'];
                $this->load->library('image_lib', $config);
                $this->image_lib->resize();

                $data = array(
                	'title' => $this->input->post('title'),
					'link' => $this->input->post('link'),
                	'picture' => $gbr['file_name']
                );
                unset($data['id']);
                $this->ekskul->updateData($id,$data);

               	$this->session->set_flashdata('sukses', 'Diubah');
				redirect('admin/ekskul');
			}
		}else{ 
            $data['title'] = $this->input->post('title');
			$data['link'] = $this->input->post('link');
			unset($data['id']);
			$this->ekskul->updateData($id,$data);

            $this->session->set_flashdata('sukses', 'Diubah');
			redirect('admin/ekskul');
		}
	}

	public function destroy($id)
	{
		$id = $this->uri->segment(2);
        //delete image
        $this->db->where('id',$id);
        $row = $this->db->get('ekskul')->row();
        @unlink('src/img/ekskul/'.$row->picture);
        //delete data
        $this->db->where('id',$id);
        $this->db->delete('ekskul');
        $this->session->set_flashdata('sukses', 'Dihapus');
		redirect('admin/ekskul');
	}

}

/* End of file EkstrakurikulerController.php */
/* Location: ./application/controllers/EkstrakurikulerController.php */