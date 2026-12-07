<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once(dirname(__FILE__)."/Amis_con.php");

class C_report_clg extends Amis_con {
	
	public function __construct(){
		//call parent::__construct() for use $this->load
		parent::__construct();
		//$this->load->model($this->config->item("amp_path_regist")."m_stu_listassess_6","listA");
		//$this->load->model($this->config->item("amp_path_regist")."m_termconfig","tmcon");
		//$this->load->model($this->config->item("amp_path_regist")."m_search_report","m_src");
	}

	function showDfpTeacher(){
		$this->load->model($this->config->item("amp_path")."m_termconfig","tmcon");
		$this->load->model($this->config->item("amp_path")."m_report_clg","m_rclg");
		$data['rs_year'] = $this->tmcon->get_options('','','');
		$data['rs_tm'] = $this->tmcon->get_optionstm('','','');
		if($this->input->post('rs_year')!=NULL){
			$this->m_rclg->year = $data['year'] = $this->input->post('rs_year');
			$this->m_rclg->term = $data['term'] = $this->input->post('rs_tm');
		}else{
			$this->m_rclg->year = $data['year'] = date('Y')+543;
			$this->m_rclg->term = $data['term'] = 1;
		}
		$this->m_rclg->flag = 8;
		$data['result'] = $this->m_rclg->getAfDfpFlag();
		$this->output($this->config->item('amp_path').'v_showDfpTeacher',$data);
	}
	function showDfpCourse(){
		$this->load->model($this->config->item("amp_path")."m_termconfig","tmcon");
		$this->load->model($this->config->item("amp_path")."m_report_clg","m_rclg");
		$data['rs_year'] = $this->tmcon->get_options('','','');
		$data['rs_tm'] = $this->tmcon->get_optionstm('','','');
		if($this->input->post('rs_year')!=NULL){
			$this->m_rclg->year = $data['year'] = $this->input->post('rs_year');
			$this->m_rclg->term = $data['term'] = $this->input->post('rs_tm');
		}else{
			$this->m_rclg->year = $data['year'] = date('Y')+543;
			$this->m_rclg->term = $data['term'] = 1;
		}
		$this->m_rclg->flag = 6;
		$data['result'] = $this->m_rclg->getAfDfpFlag();
		$this->output($this->config->item('amp_path').'v_showDfpCourse',$data);
	}
	function getRsDfpTeacher($year,$term,$af_id,$dfp_id='%'){
		$this->load->model($this->config->item("amp_path")."m_report_clg","m_rclg");
		if($af_id!=NULL){
			$this->m_rclg->year = $year;
			$this->m_rclg->term = $term;
			$this->m_rclg->af_id = $af_id;
			$this->m_rclg->flag = 8;
			$data['detail'] = $this->m_rclg->getDetailAfDfpFlag($dfp_id);
			if($dfp_id=="%"){
				$data['all'] = "ทุกช่วงเวลา";
			}
			$data['year'] = $year;
			$data['term'] = $term;
			$data['dfpId'] = $dfp_id;
			$data['smdt'] = $this->m_rclg->qrySmdtRadio()->result();
			$data['prs'] = $this->m_rclg->qryTeacherPersonOverall()->result();
		}
		$this->output($this->config->item('amp_path').'v_resultDfpTeacher',$data);
	}
	function getRsDfpCourse($year,$term,$af_id,$dfp_id='%'){
		$this->load->model($this->config->item("amp_path")."m_report_clg","m_rclg");
		if($af_id!=NULL){
			$this->m_rclg->year = $year;
			$this->m_rclg->term = $term;
			$this->m_rclg->af_id = $af_id;
			$this->m_rclg->flag = 6;
			$data['detail'] = $this->m_rclg->getDetailAfDfpFlag($dfp_id);
			if($dfp_id=="%"){
				$data['all'] = "ทุกช่วงเวลา";
			}
			$data['year'] = $year;
			$data['term'] = $term;
			$data['dfpId'] = $dfp_id;
			$data['smdt'] = $this->m_rclg->qrySmdtRadio()->result();
			$data['cur'] = $this->m_rclg->qryCurriculumWithNumCourse()->result();
			$data['crs'] = $this->m_rclg->qryCourseOverall()->result();
		}
		$this->output($this->config->item('amp_path').'v_resultDfpCourse',$data);
	}
	
	function getRsDfpQualityTeacher($year,$term,$af_id,$dfp_id='%'){
		$this->load->model($this->config->item("amp_path")."m_report_clg","m_rclg");
		if($af_id!=NULL){
			$this->m_rclg->year = $year;
			$this->m_rclg->term = $term;
			$this->m_rclg->af_id = $af_id;
			$this->m_rclg->flag = 8;
			$data['detail'] = $this->m_rclg->getDetailAfDfpFlag($dfp_id);
			if($dfp_id=="%"){
				$data['all'] = "ทุกช่วงเวลา";
			}
			$data['smdt'] = $this->m_rclg->qrySmdtRadio()->result();
			$data['prs'] = $this->m_rclg->qryTeacherPersonOverall()->result();
		}
		$this->output($this->config->item('amp_path').'v_resultDfpQATeacher',$data);
	}//จำแนกรายวิชา
}