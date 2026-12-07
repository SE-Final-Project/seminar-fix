<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once('Sms_controller.php');

class Student_index extends Sms_controller
{
	public function __construct(){
        parent::__construct();
    }

	public function index(){

		//echo "Welcom SE-Seminar system";
		//$this->output("UMS/v_home");
		$this->output($this->config->item("sms_folder")."index/v_seminar_student");
	}
	function getGroup()
	{}

}//end class Sms_controller

?>