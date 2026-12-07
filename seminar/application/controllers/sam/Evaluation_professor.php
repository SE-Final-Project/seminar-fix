<?php
/* SE seminar and assess management system
 * Create by: 
 * Date: 
 */
 
if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once('Sms_controller.php');

class Evaluation_professor extends Sms_controller
{
	public function __construct(){
        parent::__construct();
    }
	
	public function index(){
		$this->output($this->config->item("sms_folder")."info_ev_seminar/v_info_ev_professor");
	}
	
}//end class
 
?>