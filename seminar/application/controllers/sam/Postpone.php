<?php
/* SE seminar and assess management system 
 * Postpone
 * Create by: Patipan Jeerararunsuk
 * Date: 2560-09-26
 */

if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once('Sms_controller.php');
class Postpone extends Sms_controller
{
	public function __construct(){
    parent::__construct();
		$this->load->model("sam/M_sms_group","group");
		$this->load->model($this->config->item("sms_folder")."m_sms_postpone","msp");
		$session_group = $this->session->userdata("GpID");
		$this->config->item("act_advisor");
		$this->config->item("act_seminar");
		$session_usId = $this->session->userdata("UsID");
  }
  	/* index
		Load data to view
		input : -
		output : Show data to view
		author : Patipan Jeerararunsuk
		date : 2560-09-26
	*/
	public function index(){
		$this->output($this->config->item("sms_folder")."index/v_seminar_postpone");
	}
	/* get_std_session
		Show data student session
		input : -
		output : Show data student
		author : Patipan Jeerararuensuk
		date : 2560-09-26
	*/
  public function get_std_session() {
    $session_usId = $this->session->userdata("UsID");
    $qu_std_ss_date = $this->msp->get_std_session($session_usId)->result();
    foreach ($qu_std_ss_date as $key => $value) {
      $value->ss_date = fullDateTH3($value->ss_date);
    }
    echo json_encode($qu_std_ss_date);
  }
	/* get_all_ps_year
		Show All data ps_year
		input : -
		output : Show data ps_year
		author : Patipan Jeerararuensuk
		date : 2560-09-26
	*/
  public function get_all_session_by_ps_year(){
    $session_usId = $this->session->userdata("UsID");
    $rs_all_session = $this->msp->get_all_session_by_ps_year($session_usId)->result();
    foreach ($rs_all_session as $key => $value) {
      $value->ss_date = fullDateTH3($value->ss_date);
    }
    echo json_encode($rs_all_session);
  }
	//บันทึกข้อความลงdata base
	/* insert_postpone
		Insert data session to Seminar table
		input : pp_ss_id_change , pp_comment
		output : -
		author : Patipan Jeerararunsuk
		date : 2560-09-26
	*/
  public function insert_postpone(){
    $pp_ps_id = $this->input->post('pp_ps_id');
    $pp_ss_id = $this->input->post('pp_ss_id');
    $pp_ss_id_change = $this->input->post('pp_ss_id_change');
    $pp_comment = $this->input->post('pp_comment');
    return $this->msp->insert($pp_ps_id, $pp_ss_id ,$pp_ss_id_change ,$pp_comment);
  }
 /* get_postpone_result
		Show result change_date
		input : -
		output : Show data change_date
		author : Patipan Jeerararuensuk
		date : 2560-09-26
	*/
  public function get_postpone_result(){
    $session_usId = $this->session->userdata("UsID");
    $qu_postpone_result = $this->msp->get_postpone_result($session_usId)->result();
    foreach ($qu_postpone_result as $key => $value) {
      $value->result_pp_ss_date = fullDateTH3($value->result_pp_ss_date);
      $value->result_pp_ss_change_date = fullDateTH3($value->result_pp_ss_change_date);
      if($value->result_pp_status == 'W'){
        $value->result_pp_status = "รออนุมัติ";
      } elseif ($value->result_pp_status == 'Y') {
        $value->result_pp_status = "อนุมัติ";
      } elseif ($value->result_pp_status == 'N') {
        $value->result_pp_status = "ไม่อนุมัติ";
      } elseif ($value->result_pp_status == 'P') {
        $value->result_pp_status = "คำร้องขอถูกยกเลิก";
      }
    }
    echo json_encode($qu_postpone_result);
  }

 /* get_data_by_session
		Show result date seminar
		input : -
		output : Show data date seminar
		author : Patipan Jeerararuensuk
		date : 2560-09-26
	*/
  public function get_data_by_session_usId(){
		$data["rs_ss"] = $this->msp->get_session($session_usId)->result();
		$data["rs_pp"] = $this->msp->get_postpone($session_usId)->result();
		foreach($data["rs_ss"] as $index => $row){
		  $data['date_ss'] = $this->msp->getdatess($row->ps_gp_id,$row->ps_year);
		}
    $data['date_ss'] = $data['date_ss']->result();
    foreach ($data['date_ss'] as $key => $value) {
      if ($value->ss_date != '0000-00-00') {
        $value->ss_date = fullDateTH3($value->ss_date);
      }else {
        $value->ss_date = "ยังไม่กำหนดวันขึ้นสัมมนา";
      }
    }
    echo json_encode($data);
  }

}//end class

?>
