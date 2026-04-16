<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

	public function index()
	{

		$data['login'] = ($this->input->method() == 'post');
		$this->load->view('dashboard', $data);
	}
}
