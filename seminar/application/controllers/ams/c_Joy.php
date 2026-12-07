<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require(dirname(__FILE__).'/../Main_Controller.php');
class c_Joy extends Main_Controller {
	function __construct(){
		parent::__construct();
	}

	public function Test(){
		$this->load->view("sam/example/v_Joy");
	}
	
}
