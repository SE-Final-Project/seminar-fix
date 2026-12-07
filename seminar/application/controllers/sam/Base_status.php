<?php
/* 
* Base_status
* Show base status
* @author Wachiraporn
* @Update Date 2562-01-16
*/
include('Sms_controller.php');


class Base_status extends Sms_controller{

	/*
	* __construct
	* Load tools on m_sms_status
	* @input -
	* @output Show data to view
	* @author Wachiraporn
	* @Update Date 2562-01-16
	*/
	public function __construct(){
		parent::__construct();
		$this->load->model($this->config->item("sms_folder")."m_sms_status", "st");
	}//End __Construct

	/*
	* index
	* Load data to view at v_info_base_status
	* @input -
	* @output Show base status to view
	* @author Wachiraporn
	* @Update Date 2562-01-16
	*/
	public function index(){
		$data["rs_st"] = $this->st->get_all();
		$this->output($this->config->item("sms_folder")."info_base/v_info_base_status",$data);
	}//End index

}//end class Ses_controller

?>
