<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once('Sms_controller.php');

class Seminar_session extends Sms_controller
{
	public function __construct(){
        parent::__construct();
		$this->load->model($this->config->item("sms_folder")."m_sms_session", "ss");
		$this->load->model($this->config->item("sms_folder")."da_sms_session", "da_ss");
    }

	public function index(){
		$data["rs_ss"] = $this->ss->get_all_s();
		$data["rs_thm"] = $this->ss->get_all_theme();
		$data['qu_ss'] = $this->ss->get_by_key();
		$data['gp_sms'] = $this->ss->get_all_gp();
		$this->output($this->config->item("sms_folder")."info_seminar/v_info_seminar_session",$data);
	
	}

	public function insert_ss(){

		$ss_date = $this->input->post('date');
		$parts = explode('/',$ss_date);
		$ss_date = "$parts[2]-$parts[0]-$parts[1]";
		$ss_gp_id = $this->input->post('group');
		$ss_id = $this->input->post('ss_id');
		
		$this->ss->ss_year = date("Y")-1;
		$this->ss->ss_date = $ss_date;
		$this->ss->ss_datetime = date("Y-m-d h:i:sa");
		$gp_master_name = $this->input->post('gp_master_name');
		$temp = explode(",",$gp_master_name);
		
		$data["ss"] = $this->ss->get_ss();
		
		if($ss_id != 0){
			$this->ss->ss_id = $ss_id;
			$this->ss->update();
			$this->index();
			
		}else{
			$this->ss->insert();
			foreach ($data["ss"]->result() as $key => $value){
			$this->ss->ss_date = $value;
			$date = $this->ss->search_date($ss_date)->row()->ss_date;
			$datee = $this->ss->search_date($ss_date)->row()->ss_id;
			$this->ss->sg_ss_id = $datee;
			
			}
			foreach($temp as $key => $value){	
				$this->ss->gp_master_name = $value;
				$gp_id = $this->ss->str_search()->row()->gp_id;
				$this->ss->sg_gp_id = $gp_id;
			}
			 	
			$this->ss->ss_year = date("Y")-1;
			$this->ss->ss_date = $ss_date;
			$sg_ss_id = $this->ss->last_insert_id;
			foreach($temp as $key => $value){
					
				$this->ss->gp_master_name = $value;
				$gp_id = $this->ss->str_search()->row()->gp_id;
				$this->ss->sg_gp_id = $gp_id;
				$this->ss->sg_ss_id = $sg_ss_id;
				$this->ss->inserts();
			}$data["rs_stu"] =  $this->ss->get_person($gp_master_name);
			echo $this->ss->db_SMS->last_query().'<br>'; 
			redirect($this->config->item("sms_folder").'seminar_session');
			//$this->output($this->config->item("sms_folder")."info_seminar/v_info_seminar_session",$data);
		}
		
			
		/*foreach($temp as $key => $value){	
			$this->ss->gp_master_name = $value;
			$gp_master = $this->ss->str_search()->row()->gp_id;
			
			
		}*/
			
			
	}

	public function insert_person(){
		$session = $this->input->post("sessionId");
		$arr_person = $this->input->post("arr_person");
		$ps_gp_id = $this->input->post('group');
		if(!empty($arr_person)){
	      $person = explode(",",$arr_person[0]);


	      //foreach ($person as $key => $ps) {
	      	
	      //}
	      foreach($person as $key => $ps){
	        $this->ss->ps_ss_id = $session;
			$this->ss->ps_gp_id = $ps_gp_id;
	        $this->ss->insert_person($session,$ps);
	      }//foreach
	    }//if
			redirect($this->config->item("sms_folder").'seminar_session');
	}

	public function update($ss_id,$sg_gp_id){
		$data['rs_ss'] = $this->ss->get_all_s();
		$data["rs_thm"] = $this->ss->get_all_theme();
		
		if ($ss_id) {
			$this->ss->ss_id = $ss_id;
			//$this->ss->sg_ss_id = $ss_id;
			$this->ss->sg_gp_id = $sg_gp_id;
			$data['qu_ss'] = $this->ss->get_by_key();
			echo $this->ss->db_SMS->last_query();
			
		}
		$this->output($this->config->item("sms_folder")."info_seminar/v_info_seminar_session",$data);
	}

	public function delete($sg_id,$ss_id){
		$this->ss->ss_id = $ss_id;
		$this->ss->sg_id = $sg_id;
		$num = $this->ss->count_session($ss_id)->row()->session;
		
		//echo $num;die;
		if($num > 1){
			$this->ss->del($ss_id);
			$this->ss->delete_ss();
			
		}else{
			$this->ss->del($ss_id);
			$this->ss->delete_ss();
			$this->ss->delete();
		} 
		
		redirect($this->config->item("sms_folder").'seminar_session'); //ชื่อ controller/ชื่อ fn ที่ต้องการเรียก
	}

}//end class Ses_controller
