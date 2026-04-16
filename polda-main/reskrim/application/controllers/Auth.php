<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

	public function akun()
	{
		$this->load->view('auth/akun');
	}
    public function logout()
	{
		$this->load->view('auth/login');
	}
}