<?php
if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once('Sms_controller.php');

/*
* Group
* Base Data of Group to view Group Management
* @author Pitchsirin
* @Create Date 2560-09-05
*/
class Group extends Sms_controller{
	public function __construct(){
    	parent::__construct();
		// menu "กลุ่ม" is given to course manager/admin only
		$this->requireRole(array($this->config->item('act_course')));
		$this->load->model($this->config->item("sms_folder")."Da_sms_group","im_person");
		$this->load->model($this->config->item("sms_folder")."M_sms_group","gp");
	}//End __construct

	/*
	* index
	* Load data to view at v_insert_person
	* @input 	-
	* @output 	Show data to view
	* @author 	Pitchsirin, Kanthamanee
	* @Create Date 	2560-09-05
	* @Update 	2562-01-25
	*/
  	public function index(){
	    $data["rs_master"] = $this->gp->get_master();
	    $data["rs_stu"] = $this->gp->get_student_table();
	    $data["rs_group"] = $this->gp->get_group();
		$type_id = 3;
		HR_gendate_yeartype_date(date("Y-m-d"),$type_id,$start_date,$end_date);

		$number = 5;
		$option = array();
		if($type_id==1 || $type_id==2){
			$start_year = substr($end_date,0,4);
		}else if($type_id==3){
			$start_year = substr($start_date,0,4);
		}
		
		foreach ($data["rs_group"]->result() as $key => $value) {
			$data["rs_student"][$value->gp_master] = $this->gp->get_student($value->gp_master,$start_year);
		}
    	$this->output($this->config->item("sms_folder")."info_group/v_info_group",$data);
  	}

		public function SeminarGroupDataJsonService($gp_master){
			$data["rs_master"] = $this->gp->get_master_by_gp_master($gp_master)->result();
			$data["rs_student"] = $this->gp->get_student($gp_master)->result();
			echo json_encode($data);
		}//End index

  	/*
	* show_group
	* Load data in group to view at v_insert_person
	* @input 	gp_id
	* @output 	Show data to view
	* @author 	Pitchsirin, Kanthamanee
	* @Create Date 	2560-09-05
	* @Update 	2562-01-25
	*/
  	public function show_group($gp_id){
		$data["rs_dt"] = $this->gp->get_detail($gp_id);
		$data["rs_stu"] = $this->gp->get_student_table();
		$data["rs_std"] = $this->gp->get_std_table($gp_id);
		$data["rs_group"] = $this->gp->get_group();
	    $this->output($this->config->item("sms_folder")."info_group/v_insert_person",$data);
  	}//end update group fns

  	/*
	* insert_later
	* Load data in group to view at v_insert_person
	* @input 	ps_gp_id (groupId,themeId)
	* @output 	Update Group
	* @author 	Pitchsirin, Kanthamanee
	* @Create Date 	2560-09-05
	* @Update 	2562-01-25
	*/
  	public function insert_later(){
		$groupId = $this->input->post("groupId");
		$themeId = $this->input->post("themeId");
		$arr_person = $this->input->post("arr_person");

		if(!empty($arr_person)){ //start if : if value not empty in arr_person
	      	$person = array_filter(explode(",",$arr_person[0]), 'ctype_digit');
	      	foreach($person as $ps){ //start foreach : Set person is ps
	        	$this->gp->ps_gp_id = $groupId;
	        	$this->gp->insert_person($groupId,$ps);
	      	}//end foreach
    	}//end if
		redirect($this->config->item("sms_folder").'group');
  	}//end insert later fns

  	/*
	* delete_person
	* Load data in group to view at v_insert_person
	* @input 	ps_gp_id,ps_id
	* @output 	Delete student in Group
	* @author 	Pitchsirin, Kanthamanee
	* @Create Date 	2560-09-05
	* @Update 	2562-01-25
	*/
  	public function delete_person($ps_id,$gp_id){
			$this->gp->delete_person($ps_id);
			redirect($this->config->item("sms_folder").'group');
  	}//end delete person fns

  	/*
	* insert_info
	* Load data in group to view at v_insert_person
	* @input 	masterId, masterName
	* @output 	Show data Seminar group Information
	* @author 	Pitchsirin, Kanthamanee
	* @Create Date 	2560-09-05
	* @Update 	2562-01-25
	*/
  	public function insert_info(){
    	$masterId = $this->input->post("masterId");
    	$masterName = $this->input->post("masterName");
    	$data["rs_group"] = $this->gp->get_group();
    	$this->gp->gp_master = $masterId;
    	$this->gp->gp_master_name = $masterName;
   	 	$this->gp->gp_datetime = date('Y:m:d HH:mm:ss');$i=0;
			$check_master = false;
			foreach ($data["rs_group"]->result() as $key => $value) { //start foreach : get data rs_group as value
				$val = $value->gp_master;
				$gp_master = $this->gp->search_master($val)->row()->gp_master;
				if($masterId ==  $gp_master){
					$gp_id = $this->gp->search_master($val)->row()->gp_id;
					$check_master = true;
					break;
				}
			}//end foreach
			if($check_master){ //start if1 : If masterid=master, just show info master
				$arr_person = $this->input->post("arr_person");
				if(!empty($arr_person)){ //start if2 : If value not empty in arr_person
			  	$person = array_filter(explode(",",$arr_person[0]), 'ctype_digit');
			  	foreach($person as $ps){ //start foreach : person is ps
			  	$this->gp->ps_gp_id = $gp_id;
			  	$this->gp->insert_person($gp_id,$ps);
			  	}//end foreach
			  }//end if2
				redirect($this->config->item("sms_folder").'group');
	    }else{ //start else : else add last group and post in arr_person
	    	$this->gp->insert_group();
			$ps_gp = $this->gp->last_insert_id;
		    $arr_person = $this->input->post("arr_person");
		    if(!empty($arr_person)){ //start if
		    	$person = array_filter(explode(",",$arr_person[0]), 'ctype_digit');
	      		foreach($person as $ps){ //start foreach
	        		$this->gp->ps_id = $ps;
	        		$this->gp->ps_gp_id = $ps_gp;
	        		$this->gp->insert_person($ps_gp,$ps);
	      		}//end foreach
		    }//end if
				redirect($this->config->item("sms_folder").'group');
			}//end else
		}//End insert_group
} //End class
?>
