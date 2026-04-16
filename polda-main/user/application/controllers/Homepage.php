<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Homepage extends CI_Controller {
	
	public function __construct()
	{
		parent::__construct();
		$this->load->library('session');
		$this->load->model('Laporan_model');
	}

	public function index()
	{
		$data['aduan'] = $this->Laporan_model->get_all_laporan();
		$this->load->view("header");
		$this->load->view("homepage", $data);
		$this->load->view("footer");
	}
}
