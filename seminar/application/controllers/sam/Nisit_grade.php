<!--
* Nisit_Grade
* Load login data
* @author Siwakorn Yomsatienkul
* @Create Date 2561-2-06
-->

<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once('Sms_controller.php');

class Nisit_Grade extends Sms_controller
{
	public function __construct(){
		parent::__construct();
	}

/*
* index()
* Borrow data from other file
* @input -
* @output load up page and check permission of that login data.
* @author Siwakorn Yomsatienkul
* @Create Date 2561-2-06
*/

	public function index(){
		$this->load->model($this->config->item("sms_folder")."M_student_index2","group");
		$this->load->model($this->config->item("sms_folder")."M_student_index2","student");
		$this->load->model($this->config->item("sms_folder")."M_student_index2","std");
		$this->load->model($this->config->item("sms_folder")."m_sms_measurement","msm");
		$this->load->model($this->config->item("sms_folder")."m_sms_person","ev");
		$this->load->model($this->config->item("sms_folder")."M_student_index3","msi");
		$session_group = $this->session->userdata("GpID");
		$this->config->item("act_seminar");



		if($session_group == $this->config->item("act_seminar")){
			$session_usId = $this->session->userdata("UsID");
			$qu_master = $this->group->search_student($session_usId)->row_array();
			$data["qu_ps_detail"] = $this->msi->get_ps_details($session_usId);
			// echo "<pre>";
			// print_r($data["qu_ps_detail"]->result());
			// echo "</pre>";
			if ($session_usId == $qu_master["ps_person_id"]){

				$data["rs_stdd"] = $this->student->get_alldata($session_usId);


				$data["rs_std"] = $this->student->search_student($session_usId);

				$data["rs_msm"] = $this->msm->get_m_all();
				$data["rs_ev"] = $this->ev->get_student($session_usId);
				$this->output($this->config->item("sms_folder")."info_evaluation/v_info_grade",$data);
			}
		}
		else{
			redirect('sam/session_index','refresh');
		}
	}
}	//end class Ses_controller
