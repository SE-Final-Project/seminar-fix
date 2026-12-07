<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once('Sms_controller.php');

/*
* Appv_byadmin
* 
* @Author Sahadphon Chatthong
* @Create Date 2562-06-12
* @Update Date 
*/

class Appv_byadmin extends Sms_controller
{

	public function __construct(){
        parent::__construct();

    }//end __construct

	/* 
	* index
	* select teacher appv
	* @input -
	* @output 
	* @author Sahadphon Chatthong
	* @Create Date 2562-06-12
	* @Update date -
	*/
	public function index(){
		$this->load->model($this->config->item("sms_folder")."M_sms_group","msg");
		$this->data['rs_master'] = $this->msg->get_master()->result();
		
		// $this->session->userdata("UsID"); = gp_master
		$this->output($this->config->item("sms_folder")."index/v_appv_admin",$this->data);
	}//end index
	
	function get_master_select(){
		$this->load->model($this->config->item("sms_folder")."M_sms_group","msg");
		$rs_master = $this->msg->get_master()->result();
		
		
		// echo json_encode($rs_master);
		
	}
	
	

}//end class Ses_controller

?>
