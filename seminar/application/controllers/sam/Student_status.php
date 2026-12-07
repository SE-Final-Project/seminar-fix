<?php
/*
 * Student_status
 * Show data from database
 * @author Khemjira Sirikeasaechon
 * @Create Date 2560-09-11
 * @Update Date 2562-01-11
*/
if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once('Sms_controller.php');
class Student_status extends Sms_controller
{
	public function __construct(){
    parent::__construct();
    $this->load->model($this->config->item("sms_folder")."M_student_status","mss");
  }
/*
 * index
 * Show all data about student
 * @input -
 * @output v_seminar_student_status
 * @author Khemjira Sirikeasaechon
 * @Create Date 2560-09-11
 * @Update Date 2562-01-09
*/
	public function index(){
		$this->load->model($this->config->item("sms_folder")."m_sms_theme", "mst");
		$data["rs_thm"] = $this->mst->get_all();
		$data['session_usId'] = ($this->input->post('student_id')) ? $this->input->post('student_id') : $this->session->userdata("UsID");
		$data['student_code'] = $this->mss->get_person_details($data['session_usId'])->row()->ps_code;
		// pre($data["rs_thm"]->result());
		$this->output($this->config->item("sms_folder")."index/v_seminar_student_status",$data);
	}//end index()

/*
 * get_person_details_for_ajax
 * get information details in ajax
 * @input  usID
 * @output All data of student
 * @author Khemjira Sirikeasaechon
 * @Create Date 2560-09-11
 * @Update Date 2562-01-09
*/
  public function get_person_details_for_ajax(){
    $session_usId = ($this->input->post('student_id')) ? $this->input->post('student_id') : $this->session->userdata("UsID");
    $qu_ps_detail = $this->mss->get_person_details($session_usId);
	// pre( $qu_ps_detail->result());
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
/*
 * get_person_details
 * get information details
 * @input Data of session (ss_date,mc_date)
 * @output All data of session
 * @author Khemjira Sirikeasaechon
 * @Create Date 2560-09-11
 * @Update Date 2562-01-09
*/
  public function get_person_details($id){
    $qu_ps_detail = $this->mss->get_person_details($id);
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
/*
 * get_ps_details_obj
 * get data details
 * @input Person id
 * @output All Data Person Details by Persion id
 * @author Khemjira Sirikeasaechon
 * @Create Date 2560-09-11
 * @Update Date 2562-01-09
*/
  public function get_ps_details_obj($id){
    $qu_ps_detail = $this->mss->get_person_details($id)->row();
    echo json_encode($qu_ps_detail,JSON_NUMERIC_CHECK);
  }
	/*
	 * edit_theme
	 * edit theme seminar
	 * @input ps_id
	 * @output update theme success
	 * @author Khemjira Sirikeasaechon
	 * @Create Date 2560-02-11
	*/

	public function edit_theme()
	{
		$theme = $this->input->post('select_theme');
		$ps_id = $this->input->post('ps_id');
		$this->mss->ps_thm_id = $theme;
		$this->mss->ps_id = $ps_id;
		$this->mss->edit_theme();
		redirect('/'.$this->config->item('sms_folder').$this->view.'Student_status');
	}
}//end class Sms_controller
?>
