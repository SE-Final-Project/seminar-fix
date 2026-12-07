<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once('Sms_controller.php');

class Evaluation1 extends Sms_controller
{
	public function __construct(){
        parent::__construct();

    }

	public function index(){
		$this->load->model($this->config->item("sms_folder")."m_sms_evaluation","ev");
		$this->data["rs_ev"] = $this->ev->get_ps();	
		//echo "Welcom SE-Seminar system";
		//$this->output("UMS/v_home");
		$this->output($this->config->item("sms_folder")."info_evaluation/v_info_evaluation1",$this->data);
	}

}//end class Ses_controller
?>