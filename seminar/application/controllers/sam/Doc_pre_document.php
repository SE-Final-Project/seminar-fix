<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once('Sms_controller.php');

class Doc_pre_document extends Sms_controller
{
	public function __construct(){
        parent::__construct();

    }

	public function index(){
		//echo "Welcom SE-Seminar system";
		//$this->output("UMS/v_home");
		$this->output($this->config->item("sms_folder")."info_doc/v_info_doc_pre_document");
	}

}//end class Ses_controller

?>
