<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {

	// to access, change the 1st segment to /home/. http://localhost/ci-ao1/home

	public function index()
	{
		$this->load->view('includes/header');
		$this->load->view('home_view');
		$this->load->view('includes/footer');
	}
	// These are accessed from the 2nd segment of the URL.
	// http://localhost/ci-ao1/home/test
	
	public function test()
	{
		$this->load->view('includes/header');
		$this->load->view('test_view');
		$this->load->view('includes/footer');
	}
}
