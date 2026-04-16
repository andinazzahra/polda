<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

	public function index()
	{
		
		$this->load->view('admin/index');
	}
    public function tambah()
	{
		$this->load->view('admin/tambah');
	}
    public function edit()
	{
		$this->load->view('admin/edit');
	}
	public function simpan()
	{
		$data['tambah'] = ($this->input->method() == 'post');
		$this->load->view('admin/index', $data);
	}

	public function update()
	{
		$data['update'] = ($this->input->method() == 'post');
		$this->load->view('admin/index', $data);
	}
}
