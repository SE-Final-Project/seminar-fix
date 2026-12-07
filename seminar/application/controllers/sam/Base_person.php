<?php
/*
 @Author :
 @Date :
 @Detail:
 @parameter:
*/

if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once('Sms_controller.php');

class Base_person extends Sms_controller
{
	public function __construct(){
        parent::__construct();

    }

	public function index(){
		//$this->load->model($this->config->item('sms_folder').'m_status', 'st');
		//$data['rs_st'] = $this->st->get_all();
		$this->output($this->config->item("sms_folder")."info_base/v_info_base_person");
	}

	public function insert_status(){

	}

	public function update($st_id){

	}

	public function delete($st_id){

	}


}//end class Ses_controller

?>
