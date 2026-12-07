<?php 
if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once('Sms_controller.php');

class James_show extends Sms_controller{
	
	public function __construct(){
        parent::__construct();
		
	}
	
	public function index(){
		$this->load->model("sam/m_james_show","js");
		$data["rs_js"] = $this->js->show();
		$this->output("sam/info_topic/V_james_show",$data);
	}

	
}

?>