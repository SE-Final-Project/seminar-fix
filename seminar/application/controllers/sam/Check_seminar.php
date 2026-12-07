<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once('Sms_controller.php');

class Check_seminar extends Sms_controller
{
	public function __construct(){
        parent::__construct();

    }

	public function index(){
		//echo "Welcom SE-Seminar system";
		//$this->output("UMS/v_home");
		
		
		$this->output($this->config->item("sms_folder")."info_check_seminar/v_info_check_seminar");	
	}
	
}
?>