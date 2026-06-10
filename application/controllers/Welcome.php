<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends CI_Controller {

	public function not_found()
	{
		$data = array(
            'title' => '404 Not Found'
        );
        $this->load->view('main/header', $data);
        $this->load->view('ekstra/not_found');
        $this->load->view('main/footer');
	}
}
