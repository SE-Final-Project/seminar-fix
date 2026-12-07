<?php
if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once('Sms_controller.php'); 

class Secure_user extends Sms_controller{
  public function __construct(){
    parent::__construct();
    $this->load->model($this->config->item("sms_folder")."Da_secure","sec");
	$this->load->model($this->config->item("sms_folder")."M_secure","ss");
  }//End __construct

  public function index(){
    $this->output($this->config->item("sms_folder")."info_secure/v_info_user");
  }//End index

} //End class
?>