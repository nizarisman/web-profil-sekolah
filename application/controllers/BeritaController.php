<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class BeritaController extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		
		if ($this->session->userdata("logged")<>1) {
	      redirect(site_url('auth'));
	    }

	    $this->load->model('News','news');
	}

	public function index()
	{
		$data = array(
			'title' => 'Berita',
			'item' => $this->news->getAllData() 
		);
		$this->load->view('layouts/header',$data);
		$this->load->view('berita/index');
		$this->load->view('layouts/footer');
	}

	public function create()
	{
		$data = array(
			'title' => 'Berita' 
		);
		$this->load->view('layouts/header',$data);
		$this->load->view('berita/create');
		$this->load->view('layouts/footer');
	}

	public function store()
	{
        $config['upload_path'] = 'src/img/news/'; 
        $config['allowed_types'] = 'gif|jpg|png|jpeg';  
        $config['encrypt_name'] = TRUE; 

        $this->upload->initialize($config);
        if(!empty($_FILES['picture']['name'])){
 
            if ($this->upload->do_upload('picture')){
                $gbr = $this->upload->data();
                //Compress Image
                $config['image_library']='gd2';
                $config['source_image']='src/img/news/'.$gbr['file_name'];
                $config['create_thumb']= FALSE;
                $config['maintain_ratio']= FALSE;
                $config['quality']= '60%';
                $config['width']= 771;
                $config['height']= 439;
                $config['new_image']= 'src/img/news/'.$gbr['file_name'];
                $this->load->library('image_lib', $config);
                $this->image_lib->resize();

				$random = randomtext(10);

                $data = array(
                	'title' => $this->input->post('title'),
					'description' => $this->input->post('description'),
					'author' => $this->input->post('author'),
                	'picture' => $gbr['file_name'],
					'slug' => slug($this->input->post('title').'-'.$random),
					'created_at' => date("Y-m-d")
                );
                $this->news->insertData($data);

               	$this->session->set_flashdata('sukses', 'Disimpan');
				redirect('admin/news');
            }
                      
        }else{
            $this->session->set_flashdata('gagal', 'Disimpan');
			redirect('admin/news');
        }
	}

	public function edit($id)
	{
		$id = $this->uri->segment(4);
		$data = array(
			'title' => 'Berita',
			'item' => $this->news->getSingleData($id) 
		);
		$this->load->view('layouts/header',$data);
		$this->load->view('berita/update');
		$this->load->view('layouts/footer');
	}

	public function update_data()
	{
		$id = $this->input->post('id');
		$random = randomtext(10);
		if ($_FILES['picture']['name']){

			$config['upload_path'] = 'src/img/news/'; 
			$config['allowed_types'] = 'gif|jpg|png';  
			$config['encrypt_name'] = TRUE;

			$this->upload->initialize($config);
			if ( ! $this->upload->do_upload('picture')){
				$this->session->set_flashdata('gagal', 'Diupload');
				redirect('admin/news');
			}else{
				$ambildata = $this->news->getDetailData($id);
				foreach($ambildata as $foto){
					unlink('src/img/news/'.$foto['picture']);
				}

				$gbr = $this->upload->data();
                $config['image_library']='gd2';
                $config['source_image']='src/img/news/'.$gbr['file_name'];
                $config['create_thumb']= FALSE;
                $config['maintain_ratio']= FALSE;
                $config['quality']= '60%';
                $config['width']= 771;
                $config['height']= 439;
                $config['new_image']= 'src/img/news/'.$gbr['file_name'];
                $this->load->library('image_lib', $config);
                $this->image_lib->resize();

                $data = array(
                	'title' => $this->input->post('title'),
					'description' => $this->input->post('description'),
					'author' => $this->input->post('author'),
                	'picture' => $gbr['file_name'],
					'slug' => slug($this->input->post('title').'-'.$random),
					'created_at' => date("Y-m-d")
                );
                unset($data['id']);
                $this->news->updateData($id,$data);

               	$this->session->set_flashdata('sukses', 'Diubah');
				redirect('admin/news');
			}
		}else{ 
            $data = array(
				'title' => $this->input->post('title'),
				'description' => $this->input->post('description'),
				'author' => $this->input->post('author'),
				'slug' => slug($this->input->post('title').'-'.$random),
				'created_at' => date("Y-m-d")
			);
			unset($data['id']);
			$this->news->updateData($id,$data);

            $this->session->set_flashdata('sukses', 'Diubah');
			redirect('admin/news');
		}
	}

	public function destroy($id)
	{
		$id = $this->uri->segment(2);
        //delete image
        $this->db->where('id',$id);
        $row = $this->db->get('news')->row();
        @unlink('src/img/news/'.$row->picture);
        //delete data
        $this->db->where('id',$id);
        $this->db->delete('news');
        $this->session->set_flashdata('sukses', 'Dihapus');
		redirect('admin/news');
	}

}

/* End of file BeritaController.php */
/* Location: ./application/controllers/BeritaController.php */