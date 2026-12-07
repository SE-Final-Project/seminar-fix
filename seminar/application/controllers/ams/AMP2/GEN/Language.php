<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Language extends CI_Controller {

	public function index()
	{
		
	}
	
	public function Th()
	{
	$this->session->set_userdata('LANGUAGE','TH');
	$this->config->load("amp_lang_thai");
	redirect($this->session->userdata('LASTURL'));
	}
	
	public function En()
	{
	$this->session->set_userdata('LANGUAGE','EN');
	$this->config->load("amp_lang_eng");
	redirect($this->session->userdata('LASTURL'));
	}
}

/* End of file welcome.php */
/* Location: ./application/controllers/welcome.php */