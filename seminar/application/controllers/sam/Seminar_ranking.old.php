<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once('Sms_controller.php');
class Seminar_ranking extends Sms_controller{

	public function __construct(){
    parent::__construct();
		$this->load->model($this->config->item("sms_folder")."m_sms_ranking", "ss");
  }

	public function index(){
		$data["rs_ss"] = $this->ss->get_tech();
		$data["rs_thm"] = $this->ss->get_all_theme();
		$data["rs_group"] = $this->ss->get_group();
		//$data["rs_stu"] = $this->ss->get_student_table();
		//echo $this->ss->db_SMS->last_query();
		$this->output($this->config->item("sms_folder")."info_seminar/v_info_data_session", $data);
	}

	public function check(){
		$date = $this->input->post('date');
		$part = explode('-',$date);
		$date_ss = "$part[0]-$part[1]-$part[2]";
		$this->ss->ss_date = $date_ss;
		$rs_sq = $this->ss->get_group();
		/*foreach ($rs_sq->result() as $key => $value) {
			$this->ss->date_ss = $value;
			$ssId = $this->ss->search_session($date_ss)->row()->ss_id;
		}*/
		$gp_master_name = '';
		$i = 0;
		foreach($rs_sq->result() as $key => $row){
			if($row->ss_date == $date_ss && $key == 0){
			   	$master_name = $row->gp_master_name;
				$gp_master_name = $gp_master_name.''.$master_name;
			}else{
			   	$master_name = $row->gp_master_name;
				$gp_master_name = $gp_master_name.','.$master_name;
			}
			$ss_id = $row->sg_ss_id;
		}
		$this->ss->ps_ss_id = $ss_id;
		$rs_ct = $this->ss->count_session();

		foreach($rs_ct->result() as $key => $rows){
				$cnt = $rows->cnt;
		}
		echo json_encode(array("data1" => $gp_master_name,"data2" => $cnt));
	}

	public function check_person(){
		$date = $this->input->post("date");
		$part = explode('-',$date);
		$date_ss = "$part[0]-$part[1]-$part[2]";
		$this->ss->ss_date = $date_ss;
		//$data = $this->ss->get_person_group($date_ss);
		$rs_sq = $this->ss->get_group();
		$gp_master_name = '';
		$i = 0;
		foreach($rs_sq->result() as $key => $row){
			if($row->ss_date == $date_ss && $key == 0){
			   	$master_name = $row->gp_master_name;
				$gp_master_name = $gp_master_name.''.$master_name;
			}else{
			   	$master_name = $row->gp_master_name;
				$gp_master_name = $gp_master_name.','.$master_name;
			}
		}
		//echo $gp_master_name;die;
		//$this->ss->gp_master_name = $gp_master_name;
		$data = $this->ss->get_person_group($gp_master_name);
		echo json_encode($data->result());
	}

	public function insert_person(){
		//$rank_status = 'W';
		//$rank_seq = 0;
		$date = $this->input->post('date');
		//$part = explode('-',$date);
		//$date_ss = "$part[0]-$part[1]-$part[2]";
		$data["rs_group"] = $this->ss->get_all_s();
		$this->ss->ss_date = $date;
		$val = $this->ss->ss_date;
		foreach ($data["rs_group"]->result() as $value) {
			//$val = $value->date;
			//$master = $this->g->search_master($value)->row()->gp_master;
			$session = $this->ss->search_session($val)->row()->ss_id;
			//echo $groupId." ";
			//echo $value->ss_date." = ";
		}
		//echo $session;
		//die;
		$ps_gp = $this->da_ss->last_insert_id;
		$person = $this->input->post('person');
		for($i=0;$i<100;$i++){
			$this->da_ss->rank_ps_id = $person[$i] ;
			$this->da_ss->rank_status = 'W';
	        $this->da_ss->rank_seq = 0;
	        $this->da_ss->rank_ss_id = $session;
	        $this->da_ss->update_session($person[$i],$session);
			$this->da_ss->insert_person();
		}
	}//end fns

	public function update_data(){
		$list = $this->input->post('list');
		$seq = 1; //ลำดับการสัมมนา
		foreach($list as $person){
				$ps_id = $person;
				$this->ss->update_d($ps_id,$seq);
				$this->ss->update_seq($ps_id,$seq);
				$seq++;
		}
		redirect($this->config->item("sms_folder")."seminar_ranking","refresh");
	}

	public function check_data(){
		$date = $this->input->post('date');
		$group = $this->input->post('gp_id');
		$data["rs_ss"] = $this->ss->get_all_s();
		$parts = explode('-',$date);
		$this->ss->ss_date = $date;
		$data["rs_cd"] = $this->ss->check_group();
		$data["a"] = $date;
		//echo $this->ss->db_SMS->last_query();die;
		/*
		echo '<pre>';
		print_r($data["rs_cd"]->result());
		echo '</pre>';die;
		*/
		$this->output($this->config->item("sms_folder")."info_seminar/v_info_check_session",$data);
	}

	public function delete_ps($ps_id){
		$this->da_ss->delete_person($ps_id);
		$this->da_ss->delete_seq($ps_id);
		redirect($this->config->item("sms_folder").'seminar_ranking');
	}//end delete person fns

	public function postpone($ps_id){
		$this->da_ss->delete_person($ps_id);
		$this->da_ss->postpone_seq($ps_id);
		redirect($this->config->item("sms_folder").'seminar_ranking');
	}//end delete person fns


}//end class Ses_controller

?>
