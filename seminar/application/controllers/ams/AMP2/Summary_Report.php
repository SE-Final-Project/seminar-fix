<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');
require_once(dirname(__FILE__)."/Amis_con.php");

class Summary_Report extends Amis_con {
	
	public function __construct(){
		parent::__construct();
		$this->load->model($this->config->item("amp_path")."M_sms_summary","sm");
	
	}// function

	public function index(){
		//$data["rs_nm"] = $this->sm->get_name();
		//$data["rs_md"] = $this->sm->get_model();
		//$data["rs_sa"] = $this->sm->get_question();
		//$data['psId'] = $psId; // Id นิสิต
		$afId = 126;
		$data['afId'] = $afId; // Id ประเมิน
		//$this->get_student_adv();
		//$this->load->model($this->config->item("sms_folder")."M_sms_evaluation","idtu");
		//$idname = $this->idtu->search_studen_by_id($psId)->row()->ps_code;
		//$name = $this->idtu->search_studen_by_id($psId)->row()->ps_name;
		//$data['idname'] = $idname;
		//$data['name'] = $name;
		
		
		$this->load->model($this->config->item("amp_path")."M_ami2sr_defind_period","dfp");
		$this->dfp->dfp_af_id = $afId;
		$qu = $this->dfp->checkAsssesor2();
		$data['cnfm'] = $qu;

		$this->load->model($this->config->item("amp_path")."M_assess_form","af");
		$this->af->af_id = $afId;
		$qu = $this->af->qryAFWithTS();
		$data['af'] = $qu->row();
		
		$qu = $this->af->getSsByAf();
		$data['ss'] = $qu->result();
		
		$qu = $this->af->getRbByAf();
		$data['rb'] = $qu->result();
		
		$this->load->model($this->config->item("amp_path")."M_section_all","sa");
		$this->sa->sa_af_id = $afId;
		$qu = $this->sa->qrySaByAf();
		$data['sa'] = $qu->result();
		
		$this->load->model($this->config->item("amp_path")."M_section_modeltype","smdt");

		$this->load->model($this->config->item("amp_path")."M_section_radio","sro");
		$this->load->model($this->config->item("amp_path")."M_section_checkbox","scb");
		$this->load->model($this->config->item("amp_path")."M_section_range","srn");
		$this->load->model($this->config->item("amp_path")."M_section_text","stxt");
		$data['st_ad']= $this->sm->get_student_adv();
		
		//$this->output($this->config->item('amp_path').'v_pramern',$data);
		$this->output($this->config->item('amp_path')."v_info_summary",$data);
	}
	public function get_student_adv(){
	$data['st_ad']= $this->sm->get_student_adv();
	/*
		$score = array();
		for($i=0; $i<$count; $i++){
				array_push($score, $this->input->post('radio'.$i));
				echo $i." คะแนน ".$score[$i];echo '<br>'; //คะแนน
		}
		*/
	}
}//end class
?>