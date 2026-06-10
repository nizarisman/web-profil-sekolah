<?php 

defined('BASEPATH') OR exit('No direct script access allowed');

class MainController extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        
        $this->load->model('Slider','slider');
        $this->load->model('Keinformatikaan','keinformatikaan');
        $this->load->model('News','news');
        $this->load->model('Event','event');
        $this->load->model('History','sejarah');
        $this->load->model('Sambutan','sambutan');
        $this->load->model('VisiMisi','vm');
        $this->load->model('Struktur','struktur');
        $this->load->model('Facilities','facilities');
        $this->load->model('Teacher','teacher');
        $this->load->model('Achievement','achievement');
        $this->load->model('Ekskul','ekskul');
        $this->load->model('Beasiswa','beasiswa');
        $this->load->model('Berkas','berkas');
        $this->load->model('Galeri','galeri');
        $this->load->model('Pengumuman','pengumuman');
    }    

    public function index()
    {
        $data = array(
            'title' => 'Beranda',
            'sliders' => $this->slider->getAllData(),
            'keinformatikaan' => $this->keinformatikaan->getAllData(),
            'news' => $this->news->getLimitData(),
            'event' => $this->event->getLimitData(), 
        );
        $this->load->view('main/header', $data);
        $this->load->view('main/index');
        $this->load->view('main/footer');       
    }

    public function detail_keinformatikaan($slug)
    {
        $slug = $this->uri->segment(2);
        $data = array(
            'title' => 'Keinformatikaan',
            'keinformatikaan' => $this->keinformatikaan->getAllData(),
            'item' => $this->keinformatikaan->getDetailSlugData($slug) 
        );
        $this->load->view('main/header', $data);
        $this->load->view('keinformatikaan/detail');
        $this->load->view('main/footer'); 
    }

    public function berita()
    {
        //konfigurasi pagination
        $config['base_url'] = base_url('berita'); //site url
        $config['total_rows'] = $this->db->count_all('news'); //total row
        $config['per_page'] = 9;  //show record per halaman
        $config["uri_segment"] = 2;  // uri parameter
        $choice = $config["total_rows"] / $config["per_page"];
        $config["num_links"] = floor($choice);

        // Membuat Style pagination untuk BootStrap v4
        $config['first_link']       = 'First';
        $config['last_link']        = 'Last';
        $config['next_link']        = 'Next';
        $config['prev_link']        = 'Prev';
        $config['full_tag_open']    = '<div class="pagging"><nav><ul class="pagination">';
        $config['full_tag_close']   = '</ul></nav></div>';
        $config['num_tag_open']     = '<li class="page-item"><span class="page-link">';
        $config['num_tag_close']    = '</span></li>';
        $config['cur_tag_open']     = '<li class="page-item active"><span class="page-link">';
        $config['cur_tag_close']    = '<span class="sr-only">(current)</span></span></li>';
        $config['next_tag_open']    = '<li class="page-item"><span class="page-link">';
        $config['next_tagl_close']  = '<span aria-hidden="true">&raquo;</span></span></li>';
        $config['prev_tag_open']    = '<li class="page-item"><span class="page-link">';
        $config['prev_tagl_close']  = '</span>Next</li>';
        $config['first_tag_open']   = '<li class="page-item"><span class="page-link">';
        $config['first_tagl_close'] = '</span></li>';
        $config['last_tag_open']    = '<li class="page-item"><span class="page-link">';
        $config['last_tagl_close']  = '</span></li>';

        $this->pagination->initialize($config);
        $data['page'] = ($this->uri->segment(2)) ? $this->uri->segment(2) : 0;

        $data = array(
            'title' => 'Berita',
            'news' => $this->news->getListData($config["per_page"], $data['page']),
            'pagination' => $this->pagination->create_links(),
        );
        $this->load->view('main/header', $data);
        $this->load->view('berita/home');
        $this->load->view('main/footer'); 
    }

    public function detail_berita($slug)
    {
        $slug = $this->uri->segment(3);
        $data = array(
            'title' => 'Berita',
            'item' => $this->news->getDetailSlugData($slug),
            'news' => $this->news->getLimitData()  
        );
        $this->load->view('main/header', $data);
        $this->load->view('berita/detail');
        $this->load->view('main/footer'); 
    }

    public function acara()
    {
        //konfigurasi pagination
        $config['base_url'] = base_url('acara'); //site url
        $config['total_rows'] = $this->db->count_all('news'); //total row
        $config['per_page'] = 12;  //show record per halaman
        $config["uri_segment"] = 2;  // uri parameter
        $choice = $config["total_rows"] / $config["per_page"];
        $config["num_links"] = floor($choice);

        // Membuat Style pagination untuk BootStrap v4
        $config['first_link']       = 'First';
        $config['last_link']        = 'Last';
        $config['next_link']        = 'Next';
        $config['prev_link']        = 'Prev';
        $config['full_tag_open']    = '<div class="pagging"><nav><ul class="pagination">';
        $config['full_tag_close']   = '</ul></nav></div>';
        $config['num_tag_open']     = '<li class="page-item"><span class="page-link">';
        $config['num_tag_close']    = '</span></li>';
        $config['cur_tag_open']     = '<li class="page-item active"><span class="page-link">';
        $config['cur_tag_close']    = '<span class="sr-only">(current)</span></span></li>';
        $config['next_tag_open']    = '<li class="page-item"><span class="page-link">';
        $config['next_tagl_close']  = '<span aria-hidden="true">&raquo;</span></span></li>';
        $config['prev_tag_open']    = '<li class="page-item"><span class="page-link">';
        $config['prev_tagl_close']  = '</span>Next</li>';
        $config['first_tag_open']   = '<li class="page-item"><span class="page-link">';
        $config['first_tagl_close'] = '</span></li>';
        $config['last_tag_open']    = '<li class="page-item"><span class="page-link">';
        $config['last_tagl_close']  = '</span></li>';

        $this->pagination->initialize($config);
        $data['page'] = ($this->uri->segment(2)) ? $this->uri->segment(2) : 0;

        $data = array(
            'title' => 'Acara',
            'event' => $this->event->getListData($config["per_page"], $data['page']),
            'pagination' => $this->pagination->create_links(),
        );
        $this->load->view('main/header', $data);
        $this->load->view('event/home');
        $this->load->view('main/footer'); 
    }

    public function detail_acara($slug)
    {
        $slug = $this->uri->segment(3);
        $data = array(
            'title' => 'Acara',
            'item' => $this->event->getDetailSlugData($slug) 
        );
        $this->load->view('main/header', $data);
        $this->load->view('event/detail');
        $this->load->view('main/footer'); 
    }

    public function sejarah()
    {
        $data = array(
            'title' => 'Sejarah',
            'item' => $this->sejarah->getSingleData()  
        );
        $this->load->view('main/header', $data);
        $this->load->view('history/home');
        $this->load->view('main/footer'); 
    }

    public function sambutan()
    {
        $data = array(
            'title' => 'Sambutan Kepsek',
            'item' => $this->sambutan->getSingleData()  
        );
        $this->load->view('main/header', $data);
        $this->load->view('sambutan/home');
        $this->load->view('main/footer'); 
    }

    public function visi_misi()
    {
        $data = array(
            'title' => 'Visi Misi',
            'item' => $this->vm->getSingleData()  
        );
        $this->load->view('main/header', $data);
        $this->load->view('visi-misi/home');
        $this->load->view('main/footer'); 
    }

    public function struktur()
    {
        $data = array(
            'title' => 'Struktur Organisasi',
            'item' => $this->struktur->getSingleData()  
        );
        $this->load->view('main/header', $data);
        $this->load->view('struktur/home');
        $this->load->view('main/footer'); 
    }

    public function fasilitas()
    {
        //konfigurasi pagination
        $config['base_url'] = base_url('fasilitas'); //site url
        $config['total_rows'] = $this->db->count_all('facilities'); //total row
        $config['per_page'] = 12;  //show record per halaman
        $config["uri_segment"] = 2;  // uri parameter
        $choice = $config["total_rows"] / $config["per_page"];
        $config["num_links"] = floor($choice);

        // Membuat Style pagination untuk BootStrap v4
        $config['first_link']       = 'First';
        $config['last_link']        = 'Last';
        $config['next_link']        = 'Next';
        $config['prev_link']        = 'Prev';
        $config['full_tag_open']    = '<div class="pagging"><nav><ul class="pagination">';
        $config['full_tag_close']   = '</ul></nav></div>';
        $config['num_tag_open']     = '<li class="page-item"><span class="page-link">';
        $config['num_tag_close']    = '</span></li>';
        $config['cur_tag_open']     = '<li class="page-item active"><span class="page-link">';
        $config['cur_tag_close']    = '<span class="sr-only">(current)</span></span></li>';
        $config['next_tag_open']    = '<li class="page-item"><span class="page-link">';
        $config['next_tagl_close']  = '<span aria-hidden="true">&raquo;</span></span></li>';
        $config['prev_tag_open']    = '<li class="page-item"><span class="page-link">';
        $config['prev_tagl_close']  = '</span>Next</li>';
        $config['first_tag_open']   = '<li class="page-item"><span class="page-link">';
        $config['first_tagl_close'] = '</span></li>';
        $config['last_tag_open']    = '<li class="page-item"><span class="page-link">';
        $config['last_tagl_close']  = '</span></li>';

        $this->pagination->initialize($config);
        $data['page'] = ($this->uri->segment(2)) ? $this->uri->segment(2) : 0;

        $data = array(
            'title' => 'Fasilitas',
            'facilities' => $this->facilities->getListData($config["per_page"], $data['page']),
            'pagination' => $this->pagination->create_links(),
        );
        $this->load->view('main/header', $data);
        $this->load->view('facilities/home');
        $this->load->view('main/footer'); 
    }

    public function guru()
    {
        //konfigurasi pagination
        $config['base_url'] = base_url('guru'); //site url
        $config['total_rows'] = $this->db->count_all('teachers'); //total row
        $config['per_page'] = 9;  //show record per halaman
        $config["uri_segment"] = 2;  // uri parameter
        $choice = $config["total_rows"] / $config["per_page"];
        $config["num_links"] = floor($choice);

        // Membuat Style pagination untuk BootStrap v4
        $config['first_link']       = 'First';
        $config['last_link']        = 'Last';
        $config['next_link']        = 'Next';
        $config['prev_link']        = 'Prev';
        $config['full_tag_open']    = '<div class="pagging"><nav><ul class="pagination">';
        $config['full_tag_close']   = '</ul></nav></div>';
        $config['num_tag_open']     = '<li class="page-item"><span class="page-link">';
        $config['num_tag_close']    = '</span></li>';
        $config['cur_tag_open']     = '<li class="page-item active"><span class="page-link">';
        $config['cur_tag_close']    = '<span class="sr-only">(current)</span></span></li>';
        $config['next_tag_open']    = '<li class="page-item"><span class="page-link">';
        $config['next_tagl_close']  = '<span aria-hidden="true">&raquo;</span></span></li>';
        $config['prev_tag_open']    = '<li class="page-item"><span class="page-link">';
        $config['prev_tagl_close']  = '</span>Next</li>';
        $config['first_tag_open']   = '<li class="page-item"><span class="page-link">';
        $config['first_tagl_close'] = '</span></li>';
        $config['last_tag_open']    = '<li class="page-item"><span class="page-link">';
        $config['last_tagl_close']  = '</span></li>';

        $this->pagination->initialize($config);
        $data['page'] = ($this->uri->segment(2)) ? $this->uri->segment(2) : 0;

        $data = array(
            'title' => 'Tenaga Kependidikan',
            'teacher' => $this->teacher->getListData($config["per_page"], $data['page']),
            'pagination' => $this->pagination->create_links(),
        );
        $this->load->view('main/header', $data);
        $this->load->view('teacher/home');
        $this->load->view('main/footer'); 
    }

    public function detail_guru($id)
    {
        $id = $this->uri->segment(3);
        $data = array(
            'title' => 'Detail Guru',
            'item' => $this->teacher->getSingleData($id),
            'edu' => $this->teacher->getJoinData($id) 
        );
        $this->load->view('main/header', $data);
        $this->load->view('teacher/detail');
        $this->load->view('main/footer'); 
    }

    public function prestasi()
    {
        //konfigurasi pagination
        $config['base_url'] = base_url('prestasi'); //site url
        $config['total_rows'] = $this->db->count_all('achievements'); //total row
        $config['per_page'] = 6;  //show record per halaman
        $config["uri_segment"] = 2;  // uri parameter
        $choice = $config["total_rows"] / $config["per_page"];
        $config["num_links"] = floor($choice);

        // Membuat Style pagination untuk BootStrap v4
        $config['first_link']       = 'First';
        $config['last_link']        = 'Last';
        $config['next_link']        = 'Next';
        $config['prev_link']        = 'Prev';
        $config['full_tag_open']    = '<div class="pagging"><nav><ul class="pagination">';
        $config['full_tag_close']   = '</ul></nav></div>';
        $config['num_tag_open']     = '<li class="page-item"><span class="page-link">';
        $config['num_tag_close']    = '</span></li>';
        $config['cur_tag_open']     = '<li class="page-item active"><span class="page-link">';
        $config['cur_tag_close']    = '<span class="sr-only">(current)</span></span></li>';
        $config['next_tag_open']    = '<li class="page-item"><span class="page-link">';
        $config['next_tagl_close']  = '<span aria-hidden="true">&raquo;</span></span></li>';
        $config['prev_tag_open']    = '<li class="page-item"><span class="page-link">';
        $config['prev_tagl_close']  = '</span>Next</li>';
        $config['first_tag_open']   = '<li class="page-item"><span class="page-link">';
        $config['first_tagl_close'] = '</span></li>';
        $config['last_tag_open']    = '<li class="page-item"><span class="page-link">';
        $config['last_tagl_close']  = '</span></li>';

        $this->pagination->initialize($config);
        $data['page'] = ($this->uri->segment(2)) ? $this->uri->segment(2) : 0;

        $data = array(
            'title' => 'Prestasi',
            'achievement' => $this->achievement->getListData($config["per_page"], $data['page']),
            'pagination' => $this->pagination->create_links(),
        );
        $this->load->view('main/header', $data);
        $this->load->view('achievement/home');
        $this->load->view('main/footer'); 
    }

    public function ekstrakurikuler()
    {
        //konfigurasi pagination
        $config['base_url'] = base_url('ekstrakurikuler'); //site url
        $config['total_rows'] = $this->db->count_all('ekskul'); //total row
        $config['per_page'] = 12;  //show record per halaman
        $config["uri_segment"] = 2;  // uri parameter
        $choice = $config["total_rows"] / $config["per_page"];
        $config["num_links"] = floor($choice);

        // Membuat Style pagination untuk BootStrap v4
        $config['first_link']       = 'First';
        $config['last_link']        = 'Last';
        $config['next_link']        = 'Next';
        $config['prev_link']        = 'Prev';
        $config['full_tag_open']    = '<div class="pagging"><nav><ul class="pagination">';
        $config['full_tag_close']   = '</ul></nav></div>';
        $config['num_tag_open']     = '<li class="page-item"><span class="page-link">';
        $config['num_tag_close']    = '</span></li>';
        $config['cur_tag_open']     = '<li class="page-item active"><span class="page-link">';
        $config['cur_tag_close']    = '<span class="sr-only">(current)</span></span></li>';
        $config['next_tag_open']    = '<li class="page-item"><span class="page-link">';
        $config['next_tagl_close']  = '<span aria-hidden="true">&raquo;</span></span></li>';
        $config['prev_tag_open']    = '<li class="page-item"><span class="page-link">';
        $config['prev_tagl_close']  = '</span>Next</li>';
        $config['first_tag_open']   = '<li class="page-item"><span class="page-link">';
        $config['first_tagl_close'] = '</span></li>';
        $config['last_tag_open']    = '<li class="page-item"><span class="page-link">';
        $config['last_tagl_close']  = '</span></li>';

        $this->pagination->initialize($config);
        $data['page'] = ($this->uri->segment(2)) ? $this->uri->segment(2) : 0;

        $data = array(
            'title' => 'Ekstrakurikuler',
            'ekskul' => $this->ekskul->getListData($config["per_page"], $data['page']),
            'pagination' => $this->pagination->create_links(),
        );
        $this->load->view('main/header', $data);
        $this->load->view('ekskul/home');
        $this->load->view('main/footer'); 
    }

    public function beasiswa()
    {
        $data = array(
            'title' => 'Beasiswa',
            'beasiswa' => $this->beasiswa->getAllData()  
        );
        $this->load->view('main/header', $data);
        $this->load->view('beasiswa/home');
        $this->load->view('main/footer'); 
    }

    public function berkas()
    {
        $data = array(
            'title' => 'Berkas',
            'berkas' => $this->berkas->getAllData()  
        );
        $this->load->view('main/header', $data);
        $this->load->view('berkas/home');
        $this->load->view('main/footer'); 
    }

    public function galeri()
    {
        //konfigurasi pagination
        $config['base_url'] = base_url('galeri'); //site url
        $config['total_rows'] = $this->db->count_all('galeri'); //total row
        $config['per_page'] = 9;  //show record per halaman
        $config["uri_segment"] = 2;  // uri parameter
        $choice = $config["total_rows"] / $config["per_page"];
        $config["num_links"] = floor($choice);

        // Membuat Style pagination untuk BootStrap v4
        $config['first_link']       = 'First';
        $config['last_link']        = 'Last';
        $config['next_link']        = 'Next';
        $config['prev_link']        = 'Prev';
        $config['full_tag_open']    = '<div class="pagging"><nav><ul class="pagination">';
        $config['full_tag_close']   = '</ul></nav></div>';
        $config['num_tag_open']     = '<li class="page-item"><span class="page-link">';
        $config['num_tag_close']    = '</span></li>';
        $config['cur_tag_open']     = '<li class="page-item active"><span class="page-link">';
        $config['cur_tag_close']    = '<span class="sr-only">(current)</span></span></li>';
        $config['next_tag_open']    = '<li class="page-item"><span class="page-link">';
        $config['next_tagl_close']  = '<span aria-hidden="true">&raquo;</span></span></li>';
        $config['prev_tag_open']    = '<li class="page-item"><span class="page-link">';
        $config['prev_tagl_close']  = '</span>Next</li>';
        $config['first_tag_open']   = '<li class="page-item"><span class="page-link">';
        $config['first_tagl_close'] = '</span></li>';
        $config['last_tag_open']    = '<li class="page-item"><span class="page-link">';
        $config['last_tagl_close']  = '</span></li>';

        $this->pagination->initialize($config);
        $data['page'] = ($this->uri->segment(2)) ? $this->uri->segment(2) : 0;

        $data = array(
            'title' => 'Galeri',
            'galeri' => $this->galeri->getListData($config["per_page"], $data['page']),
            'pagination' => $this->pagination->create_links(),
        );
        $this->load->view('main/header', $data);
        $this->load->view('galeri/home');
        $this->load->view('main/footer'); 
    }

    public function pengumuman()
    {
        //konfigurasi pagination
        $config['base_url'] = base_url('pengumuman'); //site url
        $config['total_rows'] = $this->db->count_all('pengumuman'); //total row
        $config['per_page'] = 9;  //show record per halaman
        $config["uri_segment"] = 2;  // uri parameter
        $choice = $config["total_rows"] / $config["per_page"];
        $config["num_links"] = floor($choice);

        // Membuat Style pagination untuk BootStrap v4
        $config['first_link']       = 'First';
        $config['last_link']        = 'Last';
        $config['next_link']        = 'Next';
        $config['prev_link']        = 'Prev';
        $config['full_tag_open']    = '<div class="pagging"><nav><ul class="pagination">';
        $config['full_tag_close']   = '</ul></nav></div>';
        $config['num_tag_open']     = '<li class="page-item"><span class="page-link">';
        $config['num_tag_close']    = '</span></li>';
        $config['cur_tag_open']     = '<li class="page-item active"><span class="page-link">';
        $config['cur_tag_close']    = '<span class="sr-only">(current)</span></span></li>';
        $config['next_tag_open']    = '<li class="page-item"><span class="page-link">';
        $config['next_tagl_close']  = '<span aria-hidden="true">&raquo;</span></span></li>';
        $config['prev_tag_open']    = '<li class="page-item"><span class="page-link">';
        $config['prev_tagl_close']  = '</span>Next</li>';
        $config['first_tag_open']   = '<li class="page-item"><span class="page-link">';
        $config['first_tagl_close'] = '</span></li>';
        $config['last_tag_open']    = '<li class="page-item"><span class="page-link">';
        $config['last_tagl_close']  = '</span></li>';

        $this->pagination->initialize($config);
        $data['page'] = ($this->uri->segment(2)) ? $this->uri->segment(2) : 0;

        $data = array(
            'title' => 'Galeri',
            'pengumuman' => $this->pengumuman->getListData($config["per_page"], $data['page']),
            'pagination' => $this->pagination->create_links(),
        );
        $this->load->view('main/header', $data);
        $this->load->view('pengumuman/home');
        $this->load->view('main/footer'); 
    }

    public function kontak()
    {
        $data = array(
            'title' => 'Kontak'
        );
        $this->load->view('main/header', $data);
        $this->load->view('kontak/index');
        $this->load->view('main/footer');
    }

    public function kebijakan_pengguna()
    {
        $data = array(
            'title' => 'Kebijakan Pengguna'
        );
        $this->load->view('main/header', $data);
        $this->load->view('kebijakan/index');
        $this->load->view('main/footer');
    }
    
}

/* End of file MainController.php */
