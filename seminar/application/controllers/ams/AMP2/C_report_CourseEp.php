<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once(dirname(__FILE__)."/Amis_con.php");

class C_report_CourseEp extends Amis_con {

	public function __construct(){
		//call parent::__construct() for use $this->load
		parent::__construct();
		$this->load->model($this->config->item("amp_path")."m_stu_listassess_6diw","listA");
		$this->load->model($this->config->item("amp_path")."m_termconfig","tmcon");
		$this->load->model($this->config->item("amp_path")."m_search_report","m_src");
	}

	public function index(){
		$data['rs_year'] = $this->tmcon->get_options('','','');
		$data['rs_tm'] = $this->tmcon->get_optionstm('','','');
		if($this->input->post('rs_year')!=NULL){
			$this->m_src->year = $data['year'] = $this->input->post('rs_year');
			$this->m_src->term = $data['term'] = $this->input->post('rs_tm');
			$data['result'] = $this->m_src->getBySearch()->result_array();
		}
		$this->output($this->config->item('amp_path').'v_search_reportCourseEp',$data);
	}
	
	public function showDetailCourseEp($courseId,$year,$term)
	{
		$data['courseId'] = $this->m_src->courseId = $courseId;
		$data['year'] = $this->m_src->year = $year;
		$data['term'] = $this->m_src->term = $term;
		$data['detail'] = $this->m_src->getDetailCourse();
		$data['cur'] = $this->m_src->getCurByCourse()->result_array();
		$data['sec'] = $this->m_src->getSection()->result_array();
		$data['MainExternalPlace'] = $this->m_src->getMainExternalPlace()->result_array();
		$data['teacher'] = $this->m_src->getTeacher()->result_array();
		$this->output($this->config->item('amp_path').'v_showDetailCourseEp',$data);
	}
	
	public function showEp(){
		$mepId = $this->m_src->mepId = $this->input->post('MepId');
		
		$courseId = $this->m_src->courseId = $this->input->post('courseId');
		$year = $this->m_src->yearId = $this->input->post('year');
		$this->m_src->termId = $this->input->post('term');
		$pst = $this->input->post('position');
		$qu = $this->m_src->get_optionsMep($mepId);
		$attr = "class='chzn-select' id='SepSearch$pst' style='width: 280px'";
		$data = form_dropdown("SepSearch",$qu,'',$attr);	
		echo json_encode($data);
	}
	
	public function showDetailFormCourseEp()
	{
		$data['courseId'] = $this->m_src->courseId = $this->input->post('courseId');
		$data['year'] = $this->m_src->year = $this->input->post('year');
		$data['term'] = $this->m_src->term = $this->input->post('term');
		$data['flag'] = $this->m_src->flag = $this->input->post('flag');
		$data['cur'] = $this->m_src->curId = $this->input->post('CurId');
		$data['Mep'] = $this->m_src->mepId =$this->input->post('MepSearch');
		$data['Sep'] = $this->input->post('SepSearch');
		
		//print_r($data);die;
		if($data['Mep']==NULL ){
			$data['Mep']='%';	
		}
		if($data['Sep']==NULL){
			$data['Sep']='%';
		}

		$data['MainExtranal'] = $this->m_src->getPlace2($data['Mep'],$data['Sep'])->result_array();
		
		$data['assess'] = $this->m_src->getAssess()->result_array();
		
		$data['detail'] = $this->m_src->getDetailCourse();
		
		$this->output($this->config->item('amp_path').'v_showDetailFormCourseEp',$data);
	
	}
	
	public function showStdNotAss($year,$term,$cur,$crs,$group,$defineId,$tchId)
	{
		$data['courseId'] = $crs;
		$data['year'] = $year;
		$data['term'] = $term;
		$data['cur'] = $cur;
		$data['group'] = $group;
		$data['defineId'] = $defineId;
		$data['tchId'] = $tchId;
		$data['result'] = $this->m_src->getAllStudentNotAss($data['year'],
													$data['term'],
													$data['courseId'],
													$data['cur'],
													$data['group'],
													$data['defineId'],
													$data['tchId'])->result_array();
	
		$this->output_fancy($this->config->item('amp_path').'v_showStdNotAss',$data);
	}
	
	public function showDetailFormCourse()
	{
		$data['courseId'] = $this->m_src->courseId = $this->input->post('courseId');
		$data['year'] = $this->m_src->year = $this->input->post('acd');
		$data['term'] = $this->m_src->term = $this->input->post('sem');
		$data['flag'] = $this->m_src->flag = $this->input->post('flag');
		$data['cur'] = $this->input->post('CurId');
		$data['group'] = $this->input->post('groupSearch');
		$data['tchId'] = $this->input->post('teacherSearch');
		
		if($data['tchId']==NULL){
			$data['tchId']='%';
		}

		$data['teacher'] = $this->m_src->getTeacher()->result_array();
		$data['assess'] = $this->m_src->getAssess()->result_array();

		$data['detail'] = $this->m_src->getDetailCourseByGroup($data['year'],
																$data['term'],
																$data['courseId'],
																$data['cur'],
																$data['group'],
																$data['tchId'],
																$data['flag']);
																
		if($data['detail']->num_rows()==0){
			$data['detail'] = $this->m_src->getDetailCourseByGroupTypeNoAssign($data['year'],
																$data['term'],
																$data['courseId'],
																$data['cur'],
																$data['group'],
																$data['tchId']);
		}
		if($data['group']=="%"&&$data['detail']->num_rows()!=0){
			$data['check'] = "ทุกกลุ่ม";
		}
		
		$this->output($this->config->item('amp_path').'v_showDetailFormCourse',$data);
	}
	
	public function showDetailFormCourseFlag6()
	{
		$data['courseId'] = $this->m_src->courseId = $this->input->post('courseId');
		$data['year'] = $this->m_src->year = $this->input->post('acd');
		$data['term'] = $this->m_src->term = $this->input->post('sem');
		$data['flag'] = $this->m_src->flag = $this->input->post('flag');
		$data['cur'] = $this->input->post('CurId');
		$data['group'] = $this->input->post('groupSearch');
		$data['tchId'] = $this->input->post('teacherSearch');
		if($data['tchId']==NULL){
			$data['tchId']='%';
		}

		$data['teacher'] = $this->m_src->getTeacher()->result_array();
		$data['assess'] = $this->m_src->getAssess()->result_array();

		$data['detail'] = $this->m_src->getDetailCourseByGroup($data['year'],
																$data['term'],
																$data['courseId'],
																$data['cur'],
																$data['group'],
																$data['tchId'],
																$data['flag']);
																
		if($data['detail']->num_rows()==0){
			$data['detail'] = $this->m_src->getDetailCourseByGroupTypeNoAssign($data['year'],
																$data['term'],
																$data['courseId'],
																$data['cur'],
																$data['group'],
																$data['tchId']);
		}//แสดงรายละเอียดราชวิชากรณีที่**ยังไม่จัดตารางสอน

		if($data['group']=="%"&&$data['detail']->num_rows()!=0){
			$data['check'] = "ทุกกลุ่ม";
		}	
		$this->output($this->config->item('amp_path').'v_showDetailFormCourseFlag6',$data);
	}
	
	
	
	
	public function showSummaryFlag6()
	{
		$data['courseId'] = $this->m_src->courseId = $this->input->post('courseId');
		$data['year'] = $this->m_src->year = $this->input->post('acd');
		$data['term'] = $this->m_src->term = $this->input->post('sem');
		$data['flag'] = $this->m_src->flag = $this->input->post('flag');
		$data['cur'] = $this->input->post('CurId');
		$data['group'] = $this->input->post('groupSearch');
		$data['tchId'] = $this->input->post('teacherSearch');
		$data['defineId'] = $this->m_src->defineId = $this->input->post('defineId');
		$data['assId'] = $this->m_src->assId = $this->input->post('assId');
		if($data['tchId']==NULL){
			$data['tchId']='%';
		}
		
		$data['sum2'] = $this->m_src->getSumAssessor($data['defineId'],
													$data['group'],
													$data['courseId'],
													$data['tchId']);
		
		$data['teacher'] = $this->m_src->getTeacher()->result_array();
		$data['detail'] = $this->m_src->getDetailCourseByGroup($data['year'],
																$data['term'],
																$data['courseId'],
																$data['cur'],
																$data['group'],
																$data['tchId'],
																$data['flag']);
		
		if($data['detail']->num_rows()==0){
			$data['detail'] = $this->m_src->getDetailCourseByGroupTypeNoAssign($data['year'],
																$data['term'],
																$data['courseId'],
																$data['cur'],
																$data['group'],
																$data['tchId']);
		}
		
		$data['secAll'] = $this->listA->getSecAllbyModelType($data['assId'],1);
		$data['rubric'] = $this->listA->getRubric($data['assId']);
		//$data['tt'] = $this->m_src->getSumDataByTeacher(319,3089,2.5,3140,1,28)->result_array();
		//print_r($data['tt']); die;
		$this->output($this->config->item('amp_path').'v_resultRQbyTeacher',$data);
	}
	
	public function showSummary()
	{
		$data['courseId'] = $this->m_src->courseId = $this->input->post('courseId');
		$data['year'] = $this->m_src->year = $this->input->post('acd');
		$data['term'] = $this->m_src->term = $this->input->post('sem');
		$data['flag'] = $this->m_src->flag = $this->input->post('flag');
		$data['cur'] = $this->input->post('CurId');
		$data['group'] = $this->input->post('groupSearch');
		$data['tchId'] = $this->input->post('teacherSearch');
		$data['defineId'] = $this->m_src->defineId = $this->input->post('defineId');
		$data['assId'] = $this->m_src->assId = $this->input->post('assId');
		if($data['tchId']==NULL){
			$data['tchId']='%';
		}

		$data['teacher'] = $this->m_src->getTeacher()->result_array();

		$data['sum1'] = $this->m_src->getSumStudent($data['year'],
													$data['term'],
													$data['courseId'],
													$data['cur'],
													$data['group']);
		//ผลรวมนักศึกษาที่ลงทะเบียนเรียน

		$data['sum2'] = $this->m_src->getSumAssessor($data['defineId'],
													$data['group'],
													$data['courseId'],
													$data['tchId']);
		//ผลรวมนักศึกษาที่เข้ามาประเมิน

		$data['detail'] = $this->m_src->getDetailCourseByGroup($data['year'],
																$data['term'],
																$data['courseId'],
																$data['cur'],
																$data['group'],
																$data['tchId'],
																$data['flag']);
		
		if($data['detail']->num_rows()==0){
			$data['detail'] = $this->m_src->getDetailCourseByGroupTypeNoAssign($data['year'],
																$data['term'],
																$data['courseId'],
																$data['cur'],
																$data['group'],
																$data['tchId']);
		}
		
		$data['secAll'] = $this->listA->getSecAllbyModelType($data['assId'],1);
		$data['secAll2'] = $this->listA->getSecAllbyModelType($data['assId'],2);

		$data['rubric'] = $this->listA->getRubric($data['assId']);


		$data['question'] = $this->listA->getQust($data['assId'])->result();

		$this->output($this->config->item('amp_path').'v_resultRQCourseTe',$data);
	}
	
	public function showSummaryByQT()
	{
		$data['courseId'] = $this->m_src->courseId = $this->input->post('courseId');
		$data['year'] = $this->m_src->year = $this->input->post('acd');
		$data['term'] = $this->m_src->term = $this->input->post('sem');
		$data['flag'] = $this->m_src->flag = $this->input->post('flag');
		$data['cur'] = $this->input->post('CurId');
		$data['group'] = $this->input->post('groupSearch');
		$data['tchId'] = $this->input->post('teacherSearch');
		$data['defineId'] = $this->m_src->defineId = $this->input->post('defineId');
		$data['assId'] = $this->m_src->assId = $this->input->post('assId');
		//print_r($data);
		if($data['tchId']==NULL){
			$data['tchId']='%';
		}
				
		$data['teacher'] = $this->m_src->getTeacher()->result_array();
		
		$data['sum1'] = $this->m_src->getSumStudent($data['year'],
													$data['term'],
													$data['courseId'],
													$data['cur'],
													$data['group']);
		//ผลรวมนักศึกษาที่ลงทะเบียนเรียน

		$data['sum2'] = $this->m_src->getSumAssessor($data['defineId'],
														$data['group'],
														$data['courseId'],
														$data['tchId']);
		//ผลรวมนักศึกษาที่เข้ามาประเมิน
	
		$data['scoring'] = $this->listA->getScor($data['assId']);
		$data['detail'] = $this->m_src->getDetailCourseByGroup($data['year'],
																$data['term'],
																$data['courseId'],
																$data['cur'],
																$data['group'],
																$data['tchId'],
																$data['flag']);
		
		if($data['detail']->num_rows()==0){
			$data['detail'] = $this->m_src->getDetailCourseByGroupTypeNoAssign($data['year'],
																$data['term'],
																$data['courseId'],
																$data['cur'],
																$data['group'],
																$data['tchId']);
		}
		
		$data['secAll'] = $this->listA->getSecAllbyModelType($data['assId'],1);

		$data['question'] = $this->listA->getQust($data['assId'])->result();
		$this->output($this->config->item('amp_path').'v_resultRQbyQT',$data);
	}
	
	public function showSummaryData()
	{
		$data['courseId'] = $this->m_src->courseId = $this->input->post('courseId');
		$data['year'] = $this->m_src->year = $this->input->post('acd');
		$data['term'] = $this->m_src->term = $this->input->post('sem');
		$data['flag'] = $this->m_src->flag = $this->input->post('flag');
		$data['cur'] = $this->input->post('CurId');
		$data['Mep'] = $this->m_src->mepId =$this->input->post('MepSearch');
		$data['Sep'] = $this->input->post('SepSearch');
		$data['defineId'] = $this->m_src->defineId = $this->input->post('defineId');
		$data['assId'] = $this->m_src->assId = $this->input->post('assId');
	
		
		if($data['Mep']==NULL){
			$data['Mep']='%';
			$data['Sep']='%';
		}
		print_r($data);die;
		$data['teacher'] = $this->m_src->getTeacher()->result_array();
		
		$data['sum1'] = $this->m_src->getSumStudent($data['year'],
													$data['term'],
													$data['courseId'],
													$data['cur'],
													$data['group']);
		//ผลรวมนักศึกษาที่ลงทะเบียนเรียน

		$data['sum2'] = $this->m_src->getSumAssessor($data['defineId'],
													$data['group'],
													$data['courseId'],
													$data['tchId']);
		//ผลรวมนักศึกษาที่เข้ามาประเมิน
		$data['Ass'] = $this->m_src->getAssessor($data['defineId'],
													$data['group'],
													$data['courseId'],
													$data['year'],
													$data['term'],
													$data['tchId'])->result_array();
													
		$data['Dat'] = $this->m_src->getDataResult($data['defineId'],
													$data['group'],
													$data['courseId'],
													$data['tchId'])->result_array();											
		//print_r($data['Dat']); die;
		$data['detail'] = $this->m_src->getDetailCourseByGroup($data['year'],
																$data['term'],
																$data['courseId'],
																$data['cur'],
																$data['group'],
																$data['tchId'],
																$data['flag']);
		
		if($data['detail']->num_rows()==0){
			$data['detail'] = $this->m_src->getDetailCourseByGroupTypeNoAssign($data['year'],
																$data['term'],
																$data['courseId'],
																$data['cur'],
																$data['group'],
																$data['tchId']);
		}
		
		$data['secAll'] = $this->listA->getSecAllbyModelType($data['assId'],1);
		$data['question'] = $this->listA->getQust($data['assId'])->result();

		$this->output($this->config->item('amp_path').'v_resultRQdata',$data);
	}
	
	public function showSection(){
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