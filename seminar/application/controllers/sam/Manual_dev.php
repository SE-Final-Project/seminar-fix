<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once('Sms_controller.php');

class Manual_dev extends Sms_controller {
	function __construct(){
  	parent::__construct();
  }

	public function index(){
		$this->output($this->config->item("sms_folder")."manual_dev/v_manual_dev");
	}
}//end class Ses_controller
?>
