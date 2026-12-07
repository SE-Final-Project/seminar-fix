<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once(dirname(__FILE__)."/../UMS_Controller.php");

class C_topic_approve extends Sms_controller
{
	public function __construct(){
        parent::__construct();

    }

	public function index(){
		//echo "Welcom SE-Seminar system";
		$this->output("UMS/v_home");
	}

}//end class Ses_controller

?>
