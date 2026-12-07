<?php


class Login extends CI_Controller{
  public function __construct(){
    parent::__construct();
  }//End __construct

  public function index(){
    $this->output($this->config->item("sms_folder")."info_secure/v_login");
  }//End index
}
  
?>