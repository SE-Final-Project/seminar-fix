<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once(dirname(__FILE__)."/Amis_con.php");

class C_Result extends Amis_con {

	public function __construct(){
		parent::__construct();
	}

	public function showResultByRubricAndData($afId="", $dfpId="", $agId="", $crsId="", $prsId="", $coId=""){
		$data['prsId'] = $prsId;
		$data['crsId'] = $crsId;
		$data['coId'] = $coId;
		
		$this->load->model($this->config->item("amp_path")."M_Assess_form","af");
		$this->af->af_id = $afId;
		$qu = $this->af->qryAFWithTS();
		$data['af'] = $qu->row();

		$this->load->model($this->config->item("amp_path")."M_Section_all","sa");
		$this->sa->sa_af_id = $afId;
		$qu = $this->sa->qrySaByAf();
		$data['sa'] = $qu->result();
		
		$this->load->model($this->config->item("amp_path")."M_Section_modeltype","smdt");

		$this->load->model($this->config->item("amp_path")."M_section_radio","sro");
		$this->load->model($this->config->item("amp_path")."M_section_checkbox","scb");
		$this->load->model($this->config->item("amp_path")."M_section_range","srn");
		$this->load->model($this->config->item("amp_path")."M_section_text","stxt");

		$this->load->model($this->config->item("amp_path")."m_rubric","rb");
		$this->load->model($this->config->item("amp_path")."m_section_scoring","ss");
		
		$data['dfpId'] = $dfpId;
		
		$this->output($this->config->item('amp_path').'v_showResultByRubricAndData',$data);
	}
	public function showResultTaskAndResponsibility(){
		$this->load->model($this->config->item("amp_path")."m_search_report","srp");
		$alluserdata = $this->session->all_userdata("user_data");
		$this->srp->prsId = $alluserdata["UsPsCode"];

		$data["coTask"] = $this->srp->qryTeacherTask()->result();
		$data["coRes"] = $this->srp->qryTeacherCourseResponsibility()->result();
		$data["ps"] = $this->srp->qryTeacherPersonResponsibility()->result();
		
		$this->output($this->config->item('amp_path').'v_showResultTaskAndResponsibility',$data);
	}
	public function showResultCourse($coAcY="",$coTmId="",$coCrsId=""){
		$this->load->model($this->config->item("rg_folder")."mo_rg_courseopen","co");
		$cond = array("coAcY"=>$coAcY,"coTmId"=>$coTmId,"coCrsId"=>$coCrsId);
		$group = array("coCrsId");
		$qu = $this->co->qryCoJoinCrs($cond, "", $group)->row();
		$data['co'] = $qu;

		$this->load->model($this->config->item("amp_path")."m_search_report","srp");
		$this->srp->courseId = $coCrsId;
		$data["prs"] = $this->srp->qryTeacherPersonResponsibility()->result();
		
		$this->load->model($this->config->item("amp_path")."m_ami2sr_assign","ag");
		$this->ag->ag_crs_id = $coCrsId;
		$this->ag->year = $coAcY;
		$this->ag->term = $coTmId;
		$data['cur'] = $this->ag->qryCrsCurInAg()->result();
		//$data['afDfpAg'] = $this->ag->qryAfByCrs("6")->result();
		
		$cond = array("coAcY"=>$coAcY,"coTmId"=>$coTmId,"coCrsId"=>$coCrsId);
		$order = array("coSection"=>"ASC");
		$group = array("coId");
		$data['cosection'] = $this->co->qryCo($cond, "", $group)->result();
		
		$this->output_fancy($this->config->item('amp_path').'v_showResultCourse',$data);
	}
	public function showResultPerson($coAcY="",$coTmId="",$crsId="",$prsId=""){
		$this->load->model($this->config->item("rg_folder")."mo_rg_courseopen","co");
		$cond = array("coAcY"=>$coAcY,"coTmId"=>$coTmId,"coCrsId"=>$crsId);
		$group = array("coCrsId");
		$qu = $this->co->qryCoJoinCrsCur($cond, "", $group)->row();
		$data['co'] = $qu;

		$this->load->model($this->config->item("amp_path")."m_search_report","srp");
		$this->srp->prsId = $prsId;
		$data["prs"] = $this->srp->qryPerson()->row();
		
		$this->load->model($this->config->item("amp_path")."m_ami2sr_assign","ag");
		$this->ag->ag_crs_id = $crsId;
		$this->ag->year = $coAcY;
		$this->ag->term = $coTmId;
		$data['afDfpAg'] = $this->ag->qryAfByCrs("8")->result();
		
		$cond = array("coAcY"=>$coAcY,"coTmId"=>$coTmId,"coCrsId"=>$crsId);
		$order = array("coSection"=>"ASC");
		$group = array("coId");
		$data['cosection'] = $this->co->qryCo($cond, ""/*$order*/, $group)->result();
		
		$this->output_fancy($this->config->item('amp_path').'v_showResultPerson',$data);
	}
}
?>