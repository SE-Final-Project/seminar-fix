<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once(dirname(__FILE__)."/Amis_con.php");

class C_report_TchCourse extends Amis_con {

	public function __construct(){
		//call parent::__construct() for use $this->load
		parent::__construct();
	}

	public function index(){
		$this->load->model($this->config->item("amp_path")."m_search_report","m_src");
		$data['teacher'] = $this->m_src->getTeacherAll()->result_array();
		$data['grid'] = "grid_2_center";  //ปรับclass div เพื่อการแสดงผลให้อยู่กึ่งกลาง
		$this->output($this->config->item('amp_path').'v_showTeacherAll',$data);
	}
	
	public function showAssessByDfp($prsId,$year='',$term='')
	{
		$this->load->model($this->config->item("amp_path")."m_search_report","m_src");
		$this->load->model($this->config->item("amp_path")."m_termconfig","tmcon");
		$data['rs_year'] = $this->tmcon->get_options('','','');
		$data['rs_tm'] = $this->tmcon->get_optionstm('','','');
		if($this->input->post('rs_year')!=NULL){
			$this->m_src->year = $data['year'] = $year;
			$this->m_src->term = $data['term'] = $term;
			$data['result'] = $this->m_src->getBySearch()->result_array();
		}
		$data['prsId'] = $this->m_src->prsId = $prsId;
		$data['year'] = $this->m_src->year = $year;
		$data['term'] = $this->m_src->term = $term;
		$data['flag'] = $this->m_src->flag = 8;
		$data['teacher'] = $this->m_src->getTeacherAll()->result_array();
		$data['tchSearch'] = $this->m_src->getTeacherById();
		$data['assess'] = $this->m_src->getAssessByTeacher()->result_array();
	
		//$data['teacher'] = $this->m_src->getTeacher()->result_array();
		$data['grid'] = 'grid_2';  //ปรับclass div เพื่อการแสดงผลให้ชิดซ้าย
		$this->output($this->config->item('amp_path').'v_showTeacherAll',$data);
	}
	
	function getAssess(){
		$this->load->model($this->config->item("amp_path")."m_search_report","m_src");
		$this->m_src->year = $this->input->post('year');
		$this->m_src->term = $this->input->post('term');
		$this->m_src->prsId = $this->input->post('prsId');
		$this->m_src->flag = 8;
		$data = $this->m_src->getAssessByTeacher()->result();
		echo json_encode($data);
	}
	
	public function showResult()
	{
		$this->load->model($this->config->item("amp_path")."m_search_report","m_src");
		$data['prsId'] = $this->m_src->prsId = $this->input->post('tchId');
		$data['defineId'] = $this->m_src->defineId = $this->input->post('defineId');
		$data['year'] = $this->m_src->year = $this->input->post('year');
		$data['term'] = $this->m_src->term = $this->input->post('term');
		$data['flag'] = $this->m_src->flag = 8;
		$data['afId'] = $this->input->post('afId');

		$data['detail'] = $this->m_src->getDetailRsByTeacher();

		$this->load->model($this->config->item("amp_path")."M_Section_modeltype","smdt");
		$this->load->model($this->config->item("amp_path")."M_rubric","rb");
		$this->load->model($this->config->item("amp_path")."M_section_radio","sro");
		$this->sro->prsId = $data['prsId'];
		$this->sro->dfp_id = $data['defineId'];
		$data['sec'] = $this->sro->qryRsByCrsGsmdt();  //ผลรวมทุกส่วน
		$data['sumCrs'] = $this->sro->qrySumRsByCrs(); //ผลรวมทุกส่วน รายวิชา
		$data['sumAll'] = $this->sro->qrySumRsAllCrsByDfp(); //ผลรวมทุกส่วนทุกวิชา
		$this->output($this->config->item('amp_path').'v_resultRQbyTeacherGroupCrs',$data);
	}

	
	
	
	
	

}
?>