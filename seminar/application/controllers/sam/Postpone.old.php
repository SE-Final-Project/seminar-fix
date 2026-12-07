<?php
/* SE seminar and assess management system
 * Create by: Tidarak Srimek
 * Date: 18-10-2016
 */

if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once('Sms_controller.php');

class Postpone extends Sms_controller
{
	public function __construct(){
        parent::__construct();
		$this->load->model("sam/M_sms_group","group");
		$this->load->model($this->config->item("sms_folder")."m_sms_postpone","postpone");
    }

	public function index(){

		$session_group = $this->session->userdata("GpID");
		$this->config->item("act_advisor");
		$this->config->item("act_seminar");
		$session_usId = $this->session->userdata("UsID");
		$qu_master = $this->group->search_master($session_usId)->row_array();
		$data["rs_ss"] = $this->postpone->get_session($session_usId);
		$data["rs_pp"] = $this->postpone->get_postpone($session_usId);

		foreach($data["rs_ss"] -> result() as $index=>$row){
		$data['date_ss'] = $this->postpone->getdatess($row->ps_gp_id,$row->ps_year);
		}


		$this->output($this->config->item("sms_folder")."index/v_seminar_postpone",$data);

	}//end index fns

	public function insert_reason(){ // ฟังก์ชั่นที่เกี่ยวกับการ insert หรือบันทึกข้อมูลลง database ในสถานะต่างๆ
		$reason = $this->input->post("reason");
		$reasonteacher = $this->input->post("reasonteacher");
		$date = $this->input->post("date");
		$today = $this->input->post("today");
		$session_group = $this->session->userdata("GpID");
		$this->config->item("act_advisor");
		$this->config->item("act_seminar");
		$session_usId = $this->session->userdata("UsID");

		$this->load->model($this->config->item('sms_folder').'M_sms_postpone','pp','ss');


		$this->postpone->pp_comment = $reason;
		$this->postpone->pp_ps_id = $session_usId;
		$this->postpone->pp_ss_id = $date;
		$this->postpone->pp_comment_teacher = $reasonteacher;

		echo $reasonteacher."##pp_comment_teacher##";
		echo $reason."##pp_comment##";
		echo $session_usId."##pp_ps_id##";
		echo $date."##pp_ss_id##";
		echo $today."##ss_date:##";

		$this->ss->ss_dates = $data[0];
		$this->postpone->ss_date = $today;
		$this->postpone->pp_status = 'W';

		//echo $reason."-".$session_usId."-".$date;die;
		$this->postpone->insert_postpone();
		$data = $this->postpone->get_postpone();
		echo json_encode($data->result());
		redirect($this->config->item("sms_folder").'postpone');
 		
	}//end insert_reason fns


}//end class

?>
