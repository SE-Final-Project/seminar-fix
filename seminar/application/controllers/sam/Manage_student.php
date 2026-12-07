<?php
if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once('Sms_controller.php'); // เรียกหน้าจอหลัก

class Manage_student extends Sms_controller{
  public function __construct(){
    parent::__construct();
  }

  public function index(){
    $this->load->model($this->config->item("sms_folder")."m_manage_student","ms");
    $data['rs_ms'] = $this->ms->get_all();
    $data['rs_g'] = $this->ms->get_group();
    $this->output($this->config->item("sms_folder")."info_manage_student/v_manage_student",$data);
  }
}
?>
