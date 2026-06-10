<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class BerkasController extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		
		if ($this->session->userdata("logged")<>1) {
	      redirect(site_url('auth'));
	    }

	    $this->load->model('Berkas','berkas');
	}

	public function index()
	{
		$data = array(
			'title' => 'Berkas',
			'item' => $this->berkas->getAllData() 
		);
		$this->load->view('layouts/header',$data);
		$this->load->view('berkas/index');
		$this->load->view('layouts/footer');
	}

	public function store()
	{
        $config['upload_path'] = 'src/file/berkas/'; 
        $config['allowed_types'] = 'pdf|doc|docx';  
        $config['encrypt_name'] = TRUE; 

        $this->upload->initialize($config);
        if(!empty($_FILES['file']['name'])){
 
            if ($this->upload->do_upload('file')){
                $gbr = $this->upload->data();
                //Compress Image
                $config['image_library']='gd2';
                $config['source_image']='src/file/berkas/'.$gbr['file_name'];
                $config['create_thumb']= FALSE;
                $config['maintain_ratio']= FALSE;
                $config['new_image']= 'src/file/berkas/'.$gbr['file_name'];
                $this->load->library('image_lib', $config);
                $this->image_lib->resize();

                $data = array(
                	'title' => $this->input->post('title'),
					'created_at' => date("Y-m-d"),
                	'file' => $gbr['file_name']
                );
                $this->berkas->insertData($data);

               	$this->session->set_flashdata('sukses', 'Disimpan');
				redirect('admin/berkas');
            }
                      
        }else{
            $this->session->set_flashdata('gagal', 'Disimpan');
			redirect('admin/berkas');
        }
	}

	public function update_data()
	{
		$id = $this->input->post('id');
		if ($_FILES['file']['name']){

			$config['upload_path'] = 'src/file/berkas/'; 
			$config['allowed_types'] = 'pdf|doc|docx';  
			$config['encrypt_name'] = TRUE;

			$this->upload->initialize($config);
			if ( ! $this->upload->do_upload('file')){
				$this->session->set_flashdata('gagal', 'Diupload');
				redirect('admin/berkas');
			}else{
				$ambildata = $this->berkas->getDetailData($id);
				foreach($ambildata as $foto){
					unlink('src/file/berkas/'.$foto['file']);
				}

				$gbr = $this->upload->data();
                $config['image_library']='gd2';
                $config['source_image']='src/file/berkas/'.$gbr['file_name'];
                $config['create_thumb']= FALSE;
                $config['maintain_ratio']= FALSE;
                $config['new_image']= 'src/file/berkas/'.$gbr['file_name'];
                $this->load->library('image_lib', $config);
                $this->image_lib->resize();

                $data = array(
                	'title' => $this->input->post('title'),
					'created_at' => date("Y-m-d"),
                	'file' => $gbr['file_name']
                );
                unset($data['id']);
                $this->berkas->updateData($id,$data);

               	$this->session->set_flashdata('sukses', 'Diubah');
				redirect('admin/berkas');
			}
		}else{ 
            $data = array(
				'title' => $this->input->post('title'),
				'created_at' => date("Y-m-d")
			);
			unset($data['id']);
			$this->berkas->updateData($id,$data);

            $this->session->set_flashdata('sukses', 'Diubah');
			redirect('admin/berkas');
		}
	}

	public function destroy($id)
	{
		$id = $this->uri->segment(2);
        //delete image
        $this->db->where('id',$id);
        $row = $this->db->get('berkas')->row();
        @unlink('src/file/berkas/'.$row->file);
        //delete data
        $this->db->where('id',$id);
        $this->db->delete('berkas');
        $this->session->set_flashdata('sukses', 'Dihapus');
		redirect('admin/berkas');
	}

}

/* End of file BerkasController.php */
/* Location: ./application/controllers/BerkasController.php */