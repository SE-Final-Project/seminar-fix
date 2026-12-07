<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once('Sms_controller.php');

class Base_confirm extends Sms_controller
{
	function __construct(){
        parent::__construct();

    }

	public function index(){
		$this->load->model($this->config->item("sms_folder")."M_sms_professor","bp");
		$data["rs_bp2"] = $this->bp->get_person2();
		$this->output($this->config->item("sms_folder")."info_base/v_info_base_professor2",$data);
		//$this->output($this->config->item("sms_folder")."info_base/v_info_base_professor2",$data);
	}



}//end class Ses_controller

?>