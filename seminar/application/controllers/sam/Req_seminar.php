<?php
if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once('Sms_controller.php'); // เรียกหน้าจอหลัก

class Req_seminar extends Sms_controller{
  public function __construct(){
    parent::__construct();
  }

  public function index(){
    $this->output($this->config->item("sms_folder")."info_req_seminar/v_req_seminar");
  }
}
?>
