<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once(dirname(__FILE__)."/Amis_con.php");

class C_report extends Amis_con {

	public function __construct(){
		//call parent::__construct() for use $this->load
		parent::__construct();
		
	}

	public function index(){
		$this->load->model($this->config->item("amp_path")."m_search_report","m_src");
		$this->load->model($this->config->item("amp_path")."m_termconfig","tmcon");
		$data['rs_year'] = $this->tmcon->get_options('','','');
		$data['rs_tm'] = $this->tmcon->get_optionstm('','','');
		if($this->input->post('rs_year')!=NULL){
			$this->m_src->year = $data['year'] = $this->input->post('rs_year');
			$this->m_src->term = $data['term'] = $this->input->post('rs_tm');
			$data['result'] = $this->m_src->getBySearch()->result_array();
		}
		$this->output($this->config->item('amp_path').'v_search_report',$data);
	}
	public function showTeacherReportCourse(){
		$this->load->model($this->config->item("amp_path")."m_search_report","m_src");
		$this->load->model($this->config->item("amp_path")."m_termconfig","tmcon");
		$data['rs_year'] = $this->tmcon->get_options('','','');
		$data['rs_tm'] = $this->tmcon->get_optionstm('','','');
		if($this->input->post('rs_year')!=NULL){
			$data['year'] = $this->m_src->year = $this->input->post('rs_year');
			$data['term'] = $this->m_src->term = $this->input->post('rs_tm');
			$data['result'] = $this->m_src->getBySearch()->result_array();
		}
		$this->output($this->config->item('amp_path').'v_showTeacherReportCourse',$data);
	}
	public function showDetailTeachCourse($courseId,$year,$term)
	{
		$this->load->model($this->config->item("amp_path")."m_search_report","m_src");
		$data['courseId'] = $this->m_src->courseId = $courseId;
		$data['year'] = $this->m_src->year = $year;
		$data['term'] = $this->m_src->term = $term;
		$data['detail'] = $this->m_src->getDetailCourse();
		$data['cur'] = $this->m_src->getCurByCourse()->result_array();
		//$data['sec'] = $this->m_src->getSection()->result_array();
		//$data['teacher'] = $this->m_src->getTeacher()->result_array();
		$this->output($this->config->item('amp_path').'v_showDetailTeachCourse',$data);
	}
	public function showCourseReportByTeacher($coAcY="",$coTmId="",$coCrsId="")
	{
		$this->load->model($this->config->item("rg_folder")."mo_rg_courseopen","co");
		$cond = array("coAcY"=>$coAcY,"coTmId"=>$coTmId,"coCrsId"=>$coCrsId);
		$group = array("coCrsId");
		$qu = $this->co->qryCoJoinCrsCur($cond, "", $group)->row();
		$data['co'] = $qu;

		$this->load->model($this->config->item("amp_path")."m_search_report","srp");
		$this->srp->courseId = $coCrsId;
		$data["prs"] = $this->srp->qryTeacherPersonResponsibility()->result();
		
		$this->load->model($this->config->item("amp_path")."m_ami2sr_assign","ag");
		$this->ag->ag_crs_id = $coCrsId;
		$this->ag->year = $coAcY;
		$this->ag->term = $coTmId;
		$data['afDfpAg'] = $this->ag->qryAfByCrs("6")->result();
		
		$cond = array("coAcY"=>$coAcY,"coTmId"=>$coTmId,"coCrsId"=>$coCrsId);
		$order = array("coSection"=>"ASC");
		$group = array("coId");
		$data['cosection'] = $this->co->qryCo($cond, ""/*$order*/, $group)->result();

		$this->output($this->config->item('amp_path').'v_showCourseReportByTeacher',$data);
	}
	public function showStdNotAss($year,$term,$cur,$crs,$group,$defineId,$tchId)
	{
		$this->load->model($this->config->item("amp_path")."m_search_report","m_src");
		$data['courseId'] = $this->m_src->courseId = $crs;
		$data['year'] = $this->m_src->year = $year;
		$data['term'] = $this->m_src->term = $term;
		$data['cur'] = $this->m_src->curId = $cur;
		$data['group'] = $this->m_src->coId = $group;
		$data['defineId'] = $this->m_src->defineId = $defineId;
		$data['tchId'] = $this->m_src->tchId = $tchId;
		$data['result'] = $this->m_src->getAllStudentNotAss()->result_array();
	
		$this->output_fancy($this->config->item('amp_path').'v_showStdNotAss',$data);
	}
	
	public function showDetailFormCourse()
	{
		$this->load->model($this->config->item("amp_path")."m_search_report","m_src");
		$this->load->model($this->config->item("amp_path")."m_search_report","m_src");
		$data['courseId'] = $this->m_src->courseId = $this->input->post('courseId');
		$data['year'] = $this->m_src->year = $this->input->post('acd');
		$data['term'] = $this->m_src->term = $this->input->post('sem');
		$data['flag'] = $this->m_src->flag = $this->input->post('flag');
		$data['cur'] = $this->m_src->curId = $this->input->post('CurId');
		$data['group'] = $this->m_src->coId = $this->input->post('groupSearch');
		$data['tchId'] = $this->m_src->tchId = $this->input->post('teacherSearch');
		
		if($data['tchId']==NULL){
			$data['tchId']='%';
		}

		$data['teacher'] = $this->m_src->getTeacher()->result_array();
	
		$data['assess'] = $this->m_src->getAssess()->result_array();
		
		$data['detail'] = $this->m_src->getDetailCourseByGroup($data['group'],$data['tchId']);
																
		/*if($data['detail']->num_rows()==0){
			$data['detail'] = $this->m_src->getDetailCourseByGroupViewReport($data['year'],
																$data['term'],
																$data['courseId'],
																$data['cur'],
																$data['group'],
																$data['tchId']);
		}*/
		if($data['group']=="%"&&$data['detail']->num_rows()!=0){
			$data['check'] = "ทุกกลุ่ม";
		}
		//echo count($data['detail']->result()); die; 
		//print_r($data['detail']->result());
		$this->output($this->config->item('amp_path').'v_showDetailFormCourse',$data);
	}
	
	public function showDetailFormCourseFlag8()
	{
		$this->load->model($this->config->item("amp_path")."m_search_report","m_src");
		$this->load->model($this->config->item("amp_path")."m_search_report","m_src");
		$data['courseId'] = $this->m_src->courseId = $this->input->post('courseId');
		$data['year'] = $this->m_src->year = $this->input->post('acd');
		$data['term'] = $this->m_src->term = $this->input->post('sem');
		$data['flag'] = $this->m_src->flag = $this->input->post('flag');
		$data['cur'] = $this->m_src->curId = $this->input->post('CurId');
		$data['group'] = $this->m_src->coId = $this->input->post('groupSearch');
		$data['tchId'] = $this->m_src->tchId = $this->input->post('teacherSearch');
		//$data['afId'] = $this->input->post('afId');
		if($data['tchId']==NULL){
			$data['tchId']='%';
		}

		$data['teacher'] = $this->m_src->getTeacher()->result_array();
		$data['assess'] = $this->m_src->getAssess()->result_array();

		$data['detail'] = $this->m_src->getDetailCourseByGroup($data['group'],$data['tchId']);
																
		/*if($data['detail']->num_rows()==0){
			$data['detail'] = $this->m_src->getDetailCourseByGroupViewReport($data['year'],
																$data['term'],
																$data['courseId'],
																$data['cur'],
																$data['group'],
																$data['tchId']);
		}//แสดงรายละเอียดราชวิชากรณีที่**ยังไม่จัดตารางสอน*/

		if($data['group']=="%"&&$data['detail']->num_rows()!=0){
			$data['check'] = "ทุกกลุ่ม";
		}	
		$this->output($this->config->item('amp_path').'v_showDetailFormCourseFlag8',$data);
	}
	
	public function showSummaryFlag8()
	{
		$this->load->model($this->config->item("amp_path")."m_search_report","m_src");
		$data['courseId'] = $this->m_src->courseId = $this->input->post('courseId');
		$data['year'] = $this->m_src->year = $this->input->post('acd');
		$data['term'] = $this->m_src->term = $this->input->post('sem');
		$data['flag'] = $this->m_src->flag = $this->input->post('flag');
		$data['cur'] = $this->m_src->curId = $this->input->post('CurId');
		$data['group'] = $this->input->post('groupSearch');
		$data['tchId'] = $this->input->post('teacherSearch');
		$data['defineId'] = $this->m_src->defineId = $this->input->post('defineId');
		$data['afId'] = $this->input->post('assfromId');
		//print_r($data['afId']);
		if($data['tchId']==NULL){
			$data['tchId']='%';
		}
		
		//$data['sum2'] = $this->m_src->getSumAssessor($data['group'],$data['tchId']);
		//print_r($data['sum2']->result_array()); 
		$data['teacher'] = $this->m_src->getTeacher()->result_array();

		$data['detail'] = $this->m_src->getDetailCourseByGroupViewReport($data['group'],$data['tchId']);
		//}
		/*$this->load->model($this->config->item("amp_path")."M_Section_all","sa");
		$this->sa->sa_af_id = $data['afId'];
		$qu = $this->sa->qrySaByAf();
		$data['sa'] = $qu->result();*/
		$this->load->model($this->config->item("amp_path")."M_Section_modeltype","smdt");
		$this->load->model($this->config->item("amp_path")."M_rubric","rb");
		$this->load->model($this->config->item("amp_path")."M_section_radio","sro");
		$this->sro->year = $data['year'];
		$this->sro->term = $data['term'];
		$this->sro->dfp_id = $data['defineId'];
		$this->sro->crsId = $data['courseId'];
		$this->sro->curId = $data['cur'];
		
		$this->rb->af_id = $data['afId'];
		$point = $this->rb->getBetterPoint()->row(); // หาค่าดีขึ้นไป
		$data['point'] = $point->point;
		$data['sec'] = $this->sro->qryRsByTeacher($data['point']);  //ผลรวมแต่ละส่วนของอาจารย์แต่ละคน
		$data['sumTch'] = $this->sro->qryRsSumGroupByTeacher($data['point']); //ผลรวมทุกส่วนของอาจารย์แต่ละคน
		$data['sumSec'] = $this->sro->qryRsTeacherSumBySec($data['point']);  //ผลรวมส่วนของอาจารย์ทุกคน
		$data['sumAll'] = $this->sro->qryRsTeacherSumByDfp($data['point']); //ผลรวมทุกส่วนของอาจารย์ทุกคน
		$this->output($this->config->item('amp_path').'v_resultRQbyTeacher',$data);
	}
	
	public function showSummary()
	{
		$this->load->model($this->config->item("amp_path")."m_search_report","m_src");
		$data['courseId'] = $this->m_src->courseId = $this->input->post('courseId');
		$data['year'] = $this->m_src->year = $this->input->post('acd');
		$data['term'] = $this->m_src->term = $this->input->post('sem');
		$data['flag'] = $this->m_src->flag = $this->input->post('flag');
		$data['cur'] = $this->m_src->curId = $this->input->post('CurId');
		$data['group'] = $this->input->post('groupSearch');
		$data['tchId'] = $this->input->post('teacherSearch');
		
		$data['defineId'] = $this->m_src->defineId = $this->input->post('defineId');
		$data['afId'] = $this->input->post('afId');
		$data['Percent'] = $this->input->post('Percent');
		$view = "v_resultRQCourseTe";
		if($data['Percent']!="ON"){
			$view = "v_resultRQCourseTeNoPercent";
		}
		if($data['tchId']==NULL){
			$data['tchId']='%';
		}

		$data['teacher'] = $this->m_src->getTeacher()->result_array();

		$data['sum1'] = $this->m_src->getSumStudent($data['group']);
		//ผลรวมนักศึกษาที่ลงทะเบียนเรียน

		$data['sum2'] = $this->m_src->getSumAssessor($data['group'],$data['tchId']);
		//ผลรวมนักศึกษาที่เข้ามาประเมิน

		//$data['detail'] = $this->m_src->getDetailCourseByGroup($data['group'],$data['tchId']);
		
		//if($data['detail']->num_rows()==0){
			$data['detail'] = $this->m_src->getDetailCourseByGroupViewReport($data['group'],$data['tchId']);
		//}
		

		/* qweqwwe */
		$this->load->model($this->config->item("amp_path")."M_Assess_form","af");
		$this->af->af_id = $data['afId'];
		$qu = $this->af->qryAFWithTS();
		$data['af'] = $qu->row();


		$this->load->model($this->config->item("amp_path")."M_Section_all","sa");
		$this->sa->sa_af_id = $data['afId'];
		$qu = $this->sa->qrySaByAf();
		$data['sa'] = $qu->result();

		$this->load->model($this->config->item("amp_path")."M_Section_modeltype","smdt");

		$this->load->model($this->config->item("amp_path")."M_section_radio","sro");
		$this->load->model($this->config->item("amp_path")."M_section_checkbox","scb");
		$this->load->model($this->config->item("amp_path")."M_section_range","srn");
		$this->load->model($this->config->item("amp_path")."M_section_text","stxt");
		/* qweqwwe */
		
		$this->load->model($this->config->item("amp_path")."m_section_scoring","ss");
		$this->load->model($this->config->item("amp_path")."m_rubric","rb");
		
		$this->load->model($this->config->item("amp_path")."m_search_report","srp");
		$this->output($this->config->item('amp_path').$view,$data);
	}
	
	public function showSummaryByQT()
	{
		$this->load->model($this->config->item("amp_path")."m_search_report","m_src");
		$data['courseId'] = $this->m_src->courseId = $this->input->post('courseId'); //วิชา
		$data['year'] = $this->m_src->year = $this->input->post('acd');
		$data['term'] = $this->m_src->term = $this->input->post('sem');
		$data['flag'] = $this->m_src->flag = $this->input->post('flag');
		$data['cur'] = $this->m_src->curId = $this->input->post('CurId');
		$data['group'] = $this->input->post('groupSearch'); //กลุ่มเรียน
		$data['tchId'] = $this->input->post('teacherSearch');
		$data['defineId'] = $this->m_src->defineId = $this->input->post('defineId');
		$data['afId'] = $this->input->post('afId');
		//print_r($data);
		if($data['tchId']==NULL){
			$data['tchId']='%';
		}
		
		$data['teacher'] = $this->m_src->getTeacher()->result_array();
		
		$data['sum1'] = $this->m_src->getSumStudent($data['group']);
		//ผลรวมนักศึกษาที่ลงทะเบียนเรียน

		$data['sum2'] = $this->m_src->getSumAssessor($data['group'],$data['tchId']);
		//ผลรวมนักศึกษาที่เข้ามาประเมิน

		//$data['detail'] = $this->m_src->getDetailCourseByGroup($data['group'],$data['tchId']);
		
		//if($data['detail']->num_rows()==0){
			$data['detail'] = $this->m_src->getDetailCourseByGroupViewReport($data['group'],$data['tchId']);
		//}
		$this->load->model($this->config->item("amp_path")."M_Assess_form","af");
		$this->af->af_id = $data['afId'];
		$qu = $this->af->qryAFWithTS();
		$data['af'] = $qu->row();
		
		$this->load->model($this->config->item("amp_path")."M_Section_all","sa");
		$this->sa->sa_af_id = $data['afId'];
		$qu = $this->sa->qrySaByAf();
		$data['sa'] = $qu->result();

		$this->load->model($this->config->item("amp_path")."M_Section_modeltype","smdt");

		$this->load->model($this->config->item("amp_path")."M_section_radio","sro");
		$this->load->model($this->config->item("amp_path")."M_section_checkbox","scb");
		$this->load->model($this->config->item("amp_path")."M_section_range","srn");
		$this->load->model($this->config->item("amp_path")."M_section_text","stxt");
		/* qweqwwe */
		
		$this->load->model($this->config->item("amp_path")."m_section_scoring","ss");
		$this->load->model($this->config->item("amp_path")."m_rubric","rb");
		
		$this->load->model($this->config->item("amp_path")."m_search_report","srp");
		$this->output($this->config->item('amp_path').'v_resultRQbyQT',$data);
	}
	
	public function showSummaryByQTReport($year,$term,$cur,$crs,$sum1,$defineId,$sum2,$flag,$afId,$group,$tchId)
	{
		$this->load->model($this->config->item("amp_path")."m_search_report","m_src");
		$data['courseId'] = $this->m_src->courseId = $crs; //วิชา
		$data['year'] = $this->m_src->year = $year;
		$data['term'] = $this->m_src->term = $term;
		$data['flag'] = $this->m_src->flag = $flag;
		$data['cur'] = $this->m_src->curId = $cur;
		$data['sum1'] = $sum1; 
		$data['sum2'] = $sum2;
		$data['group'] = $group; //กลุ่มเรียน
		$data['tchId'] = $tchId;
		$data['defineId'] = $this->m_src->defineId = $defineId;
		$data['afId'] = $afId;
		
		if($data['tchId']=='all'){
			$data['tchId']='%';
		}
		if($data['group']=='all'){
			$data['group']='%';
		}
		//print_r($data);die;
		$data['teacher'] = $this->m_src->getTeacher()->result_array();


		//$data['detail'] = $this->m_src->getDetailCourseByGroup($data['group'],$data['tchId']);
		
		//if($data['detail']->num_rows()==0){
			$data['detail'] = $this->m_src->getDetailCourseByGroupViewReport($data['group'],$data['tchId']);
		//}
		$this->load->model($this->config->item("amp_path")."M_Assess_form","af");
		$this->af->af_id = $data['afId'];
		$qu = $this->af->qryAFWithTS();
		$data['af'] = $qu->row();
		
		$this->load->model($this->config->item("amp_path")."M_Section_all","sa");
		$this->sa->sa_af_id = $data['afId'];
		$qu = $this->sa->qrySaByAf();
		$data['sa'] = $qu->result();

		$this->load->model($this->config->item("amp_path")."M_Section_modeltype","smdt");

		$this->load->model($this->config->item("amp_path")."M_section_radio","sro");
		$this->load->model($this->config->item("amp_path")."M_section_checkbox","scb");
		$this->load->model($this->config->item("amp_path")."M_section_range","srn");
		$this->load->model($this->config->item("amp_path")."M_section_text","stxt");
		/* qweqwwe */
		
		$this->load->model($this->config->item("amp_path")."m_section_scoring","ss");
		$this->load->model($this->config->item("amp_path")."m_rubric","rb");
		
		$this->load->model($this->config->item("amp_path")."m_search_report","srp");
		$this->load->view($this->config->item('amp_path').'v_resultRQbyQTReport',$data);
	}
	
	public function showSummaryData()
	{
		$this->load->model($this->config->item("amp_path")."m_search_report","m_src");
		$data['courseId'] = $this->m_src->courseId = $this->input->post('courseId'); // วิชา
		$data['year'] = $this->m_src->year = $this->input->post('acd');
		$data['term'] = $this->m_src->term = $this->input->post('sem');
		$data['flag'] = $this->m_src->flag = $this->input->post('flag');
		$data['cur'] = $this->m_src->curId = $this->input->post('CurId');
		$data['group'] = $this->input->post('groupSearch'); //กลุ่มเรียน
		$data['tchId'] = $this->input->post('teacherSearch');
		$data['defineId'] = $this->m_src->defineId = $this->input->post('defineId');
		$data['assId'] = $this->m_src->assId = $this->input->post('assId');
		$data['afId'] = $this->input->post('afId');
		
		if($data['tchId']==NULL){
			$data['tchId']='%';
		}
				
		$data['teacher'] = $this->m_src->getTeacher()->result_array();
		
		$data['sum1'] = $this->m_src->getSumStudent($data['group']);
		//ผลรวมนักศึกษาที่ลงทะเบียนเรียน

		$data['sum2'] = $this->m_src->getSumAssessor($data['group'],$data['tchId']);
		//ผลรวมนักศึกษาที่เข้ามาประเมิน
		//$data['Ass'] = $this->m_src->getAssessor($data['defineId'],
		//											$data['group'],
		//											$data['courseId'],
		//											$data['year'],
		//											$data['term'],
		//											$data['tchId'])->result_array();
													
		//$data['detail'] = $this->m_src->getDetailCourseByGroup($data['group'],$data['tchId']);
		
		//if($data['detail']->num_rows()==0){
			$data['detail'] = $this->m_src->getDetailCourseByGroupViewReport($data['group'],$data['tchId']);
		//}
		$this->load->model($this->config->item("amp_path")."M_Assess_form","af");
		$this->af->af_id = $data['afId'];
		$qu = $this->af->qryAFWithTS();
		$data['af'] = $qu->row();
		
		$this->load->model($this->config->item("amp_path")."M_Section_all","sa");
		$this->sa->sa_af_id = $data['afId'];
		$qu = $this->sa->qrySaByAf();
		$data['sa'] = $qu->result();

		$this->load->model($this->config->item("amp_path")."M_Section_modeltype","smdt");

		$this->load->model($this->config->item("amp_path")."M_section_radio","sro");
		$this->load->model($this->config->item("amp_path")."M_section_checkbox","scb");
		$this->load->model($this->config->item("amp_path")."M_section_range","srn");
		$this->load->model($this->config->item("amp_path")."M_section_text","stxt");
		/* qweqwwe */
		
		$this->load->model($this->config->item("amp_path")."m_section_scoring","ss");
		$this->load->model($this->config->item("amp_path")."m_rubric","rb");
		
		$this->load->model($this->config->item("amp_path")."m_search_report","srp");
		
		$this->output($this->config->item('amp_path').'v_resultRQdata',$data);
	}
	
	public function showSection(){
		$this->load->model($this->config->item("amp_path")."m_search_report","m_src");
		$this->m_src->courseId = $this->input->post('courseId');
		$this->m_src->year = $this->input->post('year');
		$this->m_src->term = $this->input->post('term');
		$this->m_src->curId = $this->input->post('cur');
		$tchId = $this->input->post('personId');
		$pst = $this->input->post('position');
		$qu = $this->m_src->get_options($tchId);
		$attr = " class='chzn-select' id='groupSearch$pst' style='width: 280px'";
		$data = form_dropdown("groupSearch",$qu,'',$attr);	
		echo json_encode($data);
	}
	
	
	
	

}
?>