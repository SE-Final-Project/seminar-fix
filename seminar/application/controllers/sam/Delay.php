<?php
if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once('Sms_controller.php'); // เรียกหน้าจอหลัก

class Delay extends Sms_controller{
  public function __construct(){
    parent::__construct();
  }//End constant

  public function index(){
    $this->output($this->config->item("sms_folder")."info_delay/v_info_delay");
  }//End index
}//End class
