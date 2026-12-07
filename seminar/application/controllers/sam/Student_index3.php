<?php
/*
* Student_index3
* Show data from database
* @author
* @Create Date 2560-09-11
*/
if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once('Sms_controller.php');
class Student_index3 extends Sms_controller
{
	public function __construct(){
    parent::__construct();
    $this->load->model($this->config->item("sms_folder")."M_student_status","msi");
  }
/*
* index
* Show all data about student
* @input -
* @output All data of student
* @
* @Create Date 2560-09-11
*/
	public function index(){
		$this->output($this->config->item("sms_folder")."index/v_seminar_student_new");
	}//end index()

	/*
* get_ps_details_ajax
* get information details in ajax
* @input -
* @output All data of student
* @
* @Create Date 2560-09-11
*/
  public function get_ps_details_ajax(){
    $session_usId = $this->session->userdata("UsID");
    $qu_ps_detail = $this->msi->get_ps_details($session_usId);
    $qu_ps_detail = $qu_ps_detail->result();
	// pre($qu_ps_detail);
    foreach ($qu_ps_detail as $key => $value) {
      if ($value->ss_date != null) {
				$value->ss_date = fullDateTH3($value->ss_date);
      }
			if ($value->mc_date != null) {
				$value->mc_date = fullDateTH3($value->mc_date);
			}
		}
    echo json_encode($qu_ps_detail);
  }
  
  public function get_ps_details($id){
	 
    
    $qu_ps_detail = $this->msi->get_ps_details($id);
    $qu_ps_detail = $qu_ps_detail->result();
    foreach ($qu_ps_detail as $key => $value) {
      if ($value->ss_date != null) {
				$value->ss_date = fullDateTH3($value->ss_date);
      }
			if ($value->mc_date != null) {
				$value->mc_date = fullDateTH3($value->mc_date);
			}
		}
   
    echo json_encode($qu_ps_detail);
  }
    public function get_ps_details_obj($id){
	 
    
    $qu_ps_detail = $this->msi->get_ps_details($id)->row();
   // $qu_ps_detail = $qu_ps_detail->result();
   /* foreach ($qu_ps_detail as $key => $value) {
      if ($value->ss_date != null) {
				$value->ss_date = fullDateTH3($value->ss_date);
      }
			if ($value->mc_date != null) {
				$value->mc_date = fullDateTH3($value->mc_date);
			}
		}*/
   
    echo json_encode($qu_ps_detail,JSON_NUMERIC_CHECK);
  }
  

}//end class Sms_controller
?>
