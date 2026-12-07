<?php
/*
* Student_index2
* Show data from database
* @author Pimsiri Tiposod
* @Create Date 2560-09-11
*/
if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once('Sms_controller.php');
class Student_index2 extends Sms_controller
{
	public function __construct(){
        parent::__construct();
		$this->load->model($this->config->item("sms_folder")."M_student_index2","group");
		$this->load->model($this->config->item("sms_folder")."M_student_index2","student");
		$this->load->model($this->config->item("sms_folder")."M_student_index2", "std");
		$this->load->model($this->config->item("sms_folder")."M_sms_measurement","msm");
    }

	/*
* index
* Show all data about student
* @input -
* @output All data of student
* @Pimsiri Tiposod
* @Create Date 2560-09-11
*/
	public function index(){
		$session_group = $this->session->userdata("GpID");
		$this->config->item("act_seminar");
		if($session_group == $this->config->item("act_seminar")){
			$session_usId = $this->session->userdata("UsID");
			$qu_master = $this->group->search_student($session_usId)->row_array();
			if ($session_usId == $qu_master["ps_person_id"]){
				$data["rs_stdd"] = $this->student->get_alldata($session_usId);
				$data["rs_std"] = $this->student->search_student($session_usId);
				$data["rs_msm"] = $this->msm->get_m_all();
				$data["rs_flow"] = $this->student->get_all();
				//$data["rs_pro"] = $this->student->get_proceeding_doc();
				
				$this->output($this->config->item("sms_folder")."index/v_seminar_student2",$data);
			}
		}else{
			$this->output($this->config->item("sms_folder")."index/v_seminar_student3");
			//echo "NO";
		}
	}//end index()
	
	/*
* get_status
* Get_status about student
* @input session_usId, status
* @output All data of student (pre_title, pre_comment)
* @Pimsiri Tiposod
* @Create Date 2560-09-11
*/
	public function get_status(){
		$status = $this->input->post('status');
		$session_usId = $this->session->userdata("UsID");
		$data = $this->std->get_status($session_usId,$status);
 		foreach($data->result() as $row){
			echo '<tr><td>'.$row->pre_title.'</td>';
			echo '<td>'.$row->pre_comment.'</td></tr>';	
		}
	}//end get_status()

}//end class Sms_controller
?>
