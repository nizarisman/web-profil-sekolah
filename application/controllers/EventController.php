<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class EventController extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		
		if ($this->session->userdata("logged")<>1) {
	      redirect(site_url('auth'));
	    }

	    $this->load->model('Event','event');
	}

	public function index()
	{
		$data = array(
			'title' => 'Acara',
			'item' => $this->event->getAllData() 
		);
		$this->load->view('layouts/header',$data);
		$this->load->view('event/index');
		$this->load->view('layouts/footer');
	}

	public function create()
	{
		$data = array(
			'title' => 'Acara' 
		);
		$this->load->view('layouts/header',$data);
		$this->load->view('event/create');
		$this->load->view('layouts/footer');
	}

	public function store()
	{
        $config['upload_path'] = 'src/img/event/'; 
        $config['allowed_types'] = 'gif|jpg|png|jpeg';  
        $config['encrypt_name'] = TRUE; 

        $this->upload->initialize($config);
        if(!empty($_FILES['picture']['name'])){
 
            if ($this->upload->do_upload('picture')){
                $gbr = $this->upload->data();
                //Compress Image
                $config['image_library']='gd2';
                $config['source_image']='src/img/event/'.$gbr['file_name'];
                $config['create_thumb']= FALSE;
                $config['maintain_ratio']= FALSE;
                $config['quality']= '60%';
                $config['width']= 771;
                $config['height']= 439;
                $config['new_image']= 'src/img/event/'.$gbr['file_name'];
                $this->load->library('image_lib', $config);
                $this->image_lib->resize();

				$random = randomtext(10);

                $data = array(
                	'title' => $this->input->post('title'),
					'place' => $this->input->post('place'),
					'date' => $this->input->post('date'),
					'time' => $this->input->post('time'),
					'seat' => $this->input->post('seat'),
					'description' => $this->input->post('description'),
					'slug' => slug($this->input->post('title').'-'.$random),
                	'picture' => $gbr['file_name']
                );
                $this->event->insertData($data);

               	$this->session->set_flashdata('sukses', 'Disimpan');
				redirect('admin/event');
            }
                      
        }else{
            $this->session->set_flashdata('gagal', 'Disimpan');
			redirect('admin/event');
        }
	}

	public function edit($id)
	{
		$id = $this->uri->segment(4);
		$data = array(
			'title' => 'Acara',
			'item' => $this->event->getSingleData($id) 
		);
		$this->load->view('layouts/header',$data);
		$this->load->view('event/update');
		$this->load->view('layouts/footer');
	}

	public function update_data()
	{
		$id = $this->input->post('id');
		$random = randomtext(10);
		if ($_FILES['picture']['name']){

			$config['upload_path'] = 'src/img/event/'; 
			$config['allowed_types'] = 'gif|jpg|png';  
			$config['encrypt_name'] = TRUE;

			$this->upload->initialize($config);
			if ( ! $this->upload->do_upload('picture')){
				$this->session->set_flashdata('gagal', 'Diupload');
				redirect('admin/event');
			}else{
				$ambildata = $this->event->getDetailData($id);
				foreach($ambildata as $foto){
					unlink('src/img/event/'.$foto['picture']);
				}

				$gbr = $this->upload->data();
                $config['image_library']='gd2';
                $config['source_image']='src/img/event/'.$gbr['file_name'];
                $config['create_thumb']= FALSE;
                $config['maintain_ratio']= FALSE;
                $config['quality']= '60%';
                $config['width']= 771;
                $config['height']= 439;
                $config['new_image']= 'src/img/event/'.$gbr['file_name'];
                $this->load->library('image_lib', $config);
                $this->image_lib->resize();

                $data = array(
                	'title' => $this->input->post('title'),
					'place' => $this->input->post('place'),
					'date' => $this->input->post('date'),
					'time' => $this->input->post('time'),
					'seat' => $this->input->post('seat'),
					'description' => $this->input->post('description'),
					'slug' => slug($this->input->post('title').'-'.$random),
                	'picture' => $gbr['file_name']
                );
                unset($data['id']);
                $this->event->updateData($id,$data);

               	$this->session->set_flashdata('sukses', 'Diubah');
				redirect('admin/event');
			}
		}else{ 
            $data = array(
				'title' => $this->input->post('title'),
				'place' => $this->input->post('place'),
				'date' => $this->input->post('date'),
				'time' => $this->input->post('time'),
				'seat' => $this->input->post('seat'),
				'description' => $this->input->post('description'),
				'slug' => slug($this->input->post('title').'-'.$random)
			);
			unset($data['id']);
			$this->event->updateData($id,$data);

            $this->session->set_flashdata('sukses', 'Diubah');
			redirect('admin/event');
		}
	}

	public function destroy($id)
	{
		$id = $this->uri->segment(2);
        //delete image
        $this->db->where('id',$id);
        $row = $this->db->get('events')->row();
        @unlink('src/img/event/'.$row->picture);
        //delete data
        $this->db->where('id',$id);
        $this->db->delete('events');
        $this->session->set_flashdata('sukses', 'Dihapus');
		redirect('admin/event');
	}

}

/* End of file AcaraController.php */
/* Location: ./application/controllers/AcaraController.php */