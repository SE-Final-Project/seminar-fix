<!--
* Seminar_adviser
* Base Data of Position Management
* @author Siwakorn Yomsatienkul
* @Create Date 2560-08-12
-->
<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once('Sms_controller.php');


class Seminar_adviser extends Sms_controller
{
	public function __construct(){
		parent::__construct();

	}
/*
* index()
* Query out student data
* @input -
* @output load up page and send login data for reference.
* @author Siwakorn Yomsatienkul
* @Create Date 2560-9-28
*/
	public function index(){
		$this->load->model("sam/M_sms_group","group");
		$this->load->model("sam/M_sms_adviser","adviser");
		$this->load->model($this->config->item("sms_folder")."M_sms_adviser", "sa");
		
		$session_group = $this->session->userdata("GpID");
		$date_now = date('Y-m-d');
		HR_gendate_yeartype_date($date_now,3,$start_date,$end_date);
		list($year_edu,$month_edu,$day_edu) = explode('-',$start_date);
		$data['data_years'] = $year_edu+543;
		$this->config->item("act_advisor");
		$this->config->item("act_seminar");
		if($session_group == $this->config->item("act_advisor")){
			$session_usId = $this->session->userdata("UsID");
			$qu_master = $this->group->search_master($session_usId)->row_array();
			if ($session_usId == $qu_master["gp_master"]){
				
				$this->adviser->get_all($session_usId);
				
				$data["rs_sa"] = $this->group->search_master($session_usId);
				foreach ($data["rs_sa"]->result() as $key => $value) {
					$data["rs_sa3"][$value->gp_id] = $this->sa->get_all_by_gpId($session_usId,$value->gp_id);
					//echo $this->sa->db_SMS->last_query(); echo "<br>";
				}
				//$data["rs_sa2"] = $this->sa->join_psfw();
				//$data["rs_sa3"] = $this->sa->get_all($session_usId);
				$this->output($this->config->item("sms_folder")."index/v_seminar_adviser",$data);
			}else{
				echo "ยังไม่ได้เพิ่มนักเรียนในการดูแล";
				//redirect($this->config->item("sms_folder").'Session_index/index','refresh');
			}

		}else {
		redirect($this->config->item("sms_folder").'Session_index/index','refresh');
		}
	}
}
