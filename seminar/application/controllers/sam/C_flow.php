<?php
if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once('Sms_controller.php'); // เรียกหน้าจอหลัก

   class C_flow extends Sms_controller{
     public function __construct(){
	    parent::__construct();
     }
   
     public function index(){
	 $this->load->model($this->config->item("sms_folder")."m_sms_flow","fl");
	 $data['rs_fl'] = $this->fl->get_all();
	 $this->output($this->config->item("sms_folder")."info_flow/v_info_flow",$data);
	 }//หน้าจอหลัก
	 
	 public function insert(){
       $f_id = $this->input->post("fw_id");
	   $f_title = $this->input->post("fw_title");
	   $f_seq = $this->input->post("fw_seq");
       $f_active = $this->input->post("fw_active");
	   $f_ref = $this->input->post("fw_ref");
       $f_datetime = $this->input->post("fw_datetime");
	   //$f_ref = date();
	   
	   $this->load->model($this->config->item("sms_folder")."m_sms_flow","f");
	   $this->f->fw_id = $f_id;
	   $this->f->fw_title = $f_title;
	   $this->f->fw_seq = $f_seq;
	   $this->f->fw_active = $f_active;
	   $this->f->fw_ref = $f_ref;
	   $this->f->fw_datetime = $f_datetime;
	   $this->f->insert();
	   
	   redirect($this->config->item("sms_folder")."c_flow");
	 }//End insert_add_data
	 
   }
?>