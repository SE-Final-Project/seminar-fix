<?php
if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once('Sms_controller.php'); // เรียกหน้าจอหลัก

   class C_ev_seminar extends Sms_controller{
     public function __construct(){
	    parent::__construct();
     }
   
	public function index(){
		$this->load->model($this->config->item("sms_folder")."m_sms_person","ev");
		 //print_r($this->session->all_userdata()); 
		$this->load->model("sam/M_sms_group","group");
		$session_group = $this->session->userdata("GpID");
		// echo $this->session->userdata("GpID")."///////".$this->config->item("act_advisor");
		$this->config->item("act_advisor");
		$this->config->item("act_seminar");
		
		if($session_group == $this->config->item("act_advisor")){
			$session_usId = $this->session->userdata("UsID");
			$qu_master = $this->group->search_master($session_usId)->row_array();
			/*if(!empty($qu_master["gp_master"])){
			echo $qu_master["gp_master"];
			echo $qu_master["gp_master_name"];
		}*/
		//print_r($qu_master);
			$today = date("Y-m-d"); 
		
			if ($session_usId == $qu_master["gp_master"]){
				$this->load->model("sam/M_sms_adviser","adviser");
				$this->adviser->get_all($session_usId);
				$this->load->model($this->config->item("sms_folder")."M_sms_adviser", "sa");
				$data["rs_sa"] = $this->group->search_master($session_usId);
				foreach ($data["rs_sa"]->result() as $key => $value) {
					$data["rs_sa3"][$value->gp_id] = $this->sa->get_all_by_gpId($session_usId,$value->gp_id);
					$data['rs_ev'] = $this->ev->show_studentts($value->gp_id,$today);//get_all();
					//echo $this->sa->db_SMS->last_query(); echo "<br>";
				}
				//$data["rs_sa2"] = $this->sa->join_psfw();
				//$data["rs_sa3"] = $this->sa->get_all($session_usId);
				
				$this->output($this->config->item("sms_folder")."info_ev_seminar/v_info_ev_seminar",$data);
			}else {
				echo "ไม่มีผู้สัมมนาที่ขึ้นสัมมนาในวันนี้";
				//redirect($this->config->item("sms_folder").'Session_index/index','refresh');
			}

		}else {
		//redirect($this->config->item("sms_folder").'Session_index/index','refresh');
			echo "No";
		}	
	
		 
		
	}//หน้าจอหลัก

	public function update_status_pass($ps_id){
		$this->load->model($this->config->item("sms_folder")."m_person","st1");
		$this->st1->up_pass_status($ps_id);
		redirect($this->config->item("sms_folder").'c_ev_seminar');
	}//End update_status
	 
	 public function update_status_unpass($ps_id){
		 $this->load->model($this->config->item("sms_folder")."m_person","st2");
		 $this->st2->up_unpass_status($ps_id);
		 redirect($this->config->item("sms_folder").'c_ev_seminar');
	 }//End update_status_nopass
	 
   }//class
?>