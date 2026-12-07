<?php
if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once('Sms_controller.php');
/*
* Confirm
* Base Data of info_confirm to view confirm
* @author Palapol Hinsui
* @Create Date 2560-11-10
*/
class Confirm extends Sms_controller
{
	public function __construct(){
        parent::__construct();
    }
    /* index
		Load data to view
		input : -
		output : Show data to view
		author : Palapol Hinsui
		date : 10/12/2560
	*/
	public function index(){
		$this->load->model($this->config->item("sms_folder")."M_sms_professor","ba");
		$this->load->model($this->config->item("sms_folder")."M_sms_confirm","bp");
		$this->load->model("sam/M_sms_group","group");
		$session_group = $this->session->userdata("GpID"); // 57160722 ดึงข้อมูลจาก user ที่ login เข้าใช้งาน
		$this->config->item("act_advisor");  //10006
		$this->config->item("act_seminar");
		if($session_group == $this->config->item("act_advisor"))//check session_group
		{
			$session_usId = $this->session->userdata("UsID");    // = 57160722
			$qu_master = $this->group->search_master($session_usId)->row_array();
			if($session_usId == $qu_master["gp_master"])//check session_usId
			{
				$this->load->model("sam/M_sms_adviser","adviser");
				$this->adviser->get_all($session_usId);
			}
		}
		if($session_group == $this->config->item("act_advisor")){ //Check session_group
			$session_usId = $this->session->userdata("UsID");    // = 57160722
			$qu_master = $this->group->search_master($session_usId)->row_array();
			if ($session_usId == $qu_master["gp_master"]){ //Check session_usId
				$this->load->model("sam/M_sms_adviser","adviser");
				$this->adviser->get_all($session_usId);
				$data["rs_sa"] = $this->ba->get_tap_them($session_usId);
				foreach ($data["rs_sa"]->result() as $key => $value) { // for loop data get_gp_person
					$data["rs_sa2"][$key] = $this->bp->get_gp_person($value->thm_id);
				}
				$data['fcode'] = $this->bp->get_confirm2($session_usId);
				$tu = $data['fcode']->result_array();
				foreach ($data["rs_sa"]->result() as $key => $value) { // for loop data get_confirm2
					$data["rs_sa3"][$value->gp_id] = $this->bp->get_confirm2($session_usId);
				}
				$this->output($this->config->item("sms_folder")."info_base/v_info_confirm",$data);
			}else { //else non teacher
				echo "คุณไม่ใช่ที่ปรึกษา ไม่สามารถเข้าได้";
				}
		}else { // else redirect to view
			redirect('sam/session_index','refresh');
		}
	}
	/* submit_confirm
		Load data from page
		input : -
		output : Show data to view
		author : Palapol Hinsui
		date : 10/12/2560
	*/
  public function submit_confirm($id){
		$this->load->model($this->config->item("sms_folder")."M_sms_professor","ba");
		$this->load->model($this->config->item("sms_folder")."M_sms_confirm","bp");
		$this->load->model("sam/M_sms_group","group");
		$session_group = $this->session->userdata("GpID"); // 57160722 ดึงข้อมูลจาก user ที่ login เข้าใช้งาน
		$this->config->item("act_advisor");  //10006
		$this->config->item("act_seminar");
    $this->load->model($this->config->item("sms_folder")."M_sms_confirm","bp");
    $data['id_ps'] = $id;
    $data['code'] = $this->bp->get_date_postpone($id);
    $this->output($this->config->item("sms_folder")."info_base/v_info_confirm_sub",$data);
  }
 	/* update_submit_confirm
		input data to data base
		input : Information from the approval page.
		output : -
		author : Palapol Hinsui
		date : 10/12/2560
	*/
  public function update_submit_confirm(){
    $this->load->model($this->config->item("sms_folder")."M_sms_confirm","bp");
    $this->load->model($this->config->item("sms_folder")."Da_sms_confirm","da_confirm");
    $this->load->model($this->config->item("sms_folder")."m_sms_ranking", "ss");
    $c_Tcomment =  $this->input->post('Tcomment');
    $c_ps_id = $this->input->post('ps_id_sus');
    $c_id_date_ch = $this->input->post('ss_id_date_ch');
    $c_pp_id = $this->input->post('pp_id');
    $c_pp_ch = $this->input->post('status');
    $this->da_confirm->pp_comment_teacher = $c_Tcomment;
    $this->da_confirm->pp_status = $c_pp_ch;
    $this->da_confirm->pp_id = $c_pp_id;
    $this->da_confirm->ps_id = $c_ps_id;
    $this->da_confirm->ps_ss_id = $c_id_date_ch;
    $this->da_confirm->update_postpone($c_pp_ch,$c_Tcomment,$c_pp_id);
    if($c_pp_ch == 'Y'){
    	$this->da_confirm->update_date_person($c_ps_id,$c_id_date_ch);
    	$data['$psId'] = $this->bp->getpsId($c_ps_id);
    	foreach($data['$psId']->result() as $id){
	    	$post_ps_id = $id->ps_id;
    	}
    	$qu_last_rank = $this->ss->get_last_seminar_rank_by_ss_id($post_ps_id);
		foreach ($qu_last_rank->result() as $key => $value) {
			$last_rank = $value->last_rank;
		}
		if ($last_rank == '') {
			$last_rank = 1;
		}
		$this->ss->update_seminar_session($post_ps_id, $c_id_date_ch, $last_rank);
  	}
      redirect('sam/confirm', 'refresh');
  }
}//end class Confirm
?>
