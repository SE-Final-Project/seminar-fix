 <?php 
	if ( ! defined('BASEPATH')) exit('No direct script access allowed');
	require_once(dirname(__FILE__)."/Amis_con.php");
class C_defineSR extends Amis_con {
	
	function __construct(){
		parent::__construct();
	   $this->load->model($this->config->item("amp_path_regist")."m_gen_model","m_GEN_MTC");
	   $this->load->model($this->config->item("amp_path_regist")."m_gen_level","m_GEN_LTC");
	}
	public function index(){
		//$this->output($this->config->item('amp_path_regist').'v_define',null);
	}
	
	public function addDefine(){
		$this->load->model($this->config->item("amp_path_regist")."m_ami2sr_defind_period","dfp");
		$this->load->model($this->config->item("amp_path_regist")."m_assess_form","ass");
		$this->load->model($this->config->item("amp_path_regist")."m_termconfig","tmcon");
		
		$data['rs_ass'] = $this->ass->get_option_withConfirm('','','');
		$data['rs_year'] = $this->tmcon->get_options('','','');
		$data['rs_tm'] = $this->tmcon->get_optionstm('','','');
		
		$af_id = $this->input->post('af_name');
		$edit = $this->input->post('edit');
		
		if($edit!=''){
			$dfpId = $this->input->post('dfpid');
			$this->dfp->af_id = $af_id;
			$this->dfp->dfpId = $dfpId;
		$qu_ass = $this->dfp->getAssessform();
		foreach($qu_ass->result() as $row){

				list($Y,$m,$d) = explode('-',$row->dfp_date_start);
				$Y = $Y + 543; 
				$row->dfp_date_start = $d."/".$m."/".$Y;
				
				list($a,$b,$c) = explode('-',$row->dfp_date_end);
				$a = $a + 543; 
				$row->dfp_date_end = $c."/".$b."/".$a;
				
				list($a,$b,$c) = explode('-',$row->dfp_date_close);
				$a = $a + 543; 
				$row->dfp_date_close = $c."/".$b."/".$a;					
			}
			$data['qu_ass'] = $qu_ass ;
		}	
		//print_r($data['rs_year']);
		$this->output($this->config->item('amp_path_regist').'v_define_SR',$data);
	}
	
		
	public function saveDefine(){
		$this->load->library('form_validation');
		$this->form_validation->set_error_delimiters('<div class="error">','</div>');
		$this->form_validation->set_rules('af_name',' ','trim|required|xss_clean');
		$this->form_validation->set_rules('selectFlag',' ','trim|required|xss_clean');
		$this->form_validation->set_rules('isPreAssess',' ','trim|required|xss_clean');
		$this->form_validation->set_rules('rs_year',' ','trim|required|xss_clean');
		$this->form_validation->set_rules('rs_tm',' ','trim|required|xss_clean');
		$this->form_validation->set_rules('tmcFrDate',' ','trim|xss_clean');
		$this->form_validation->set_rules('tmcToDate',' ','trim|xss_clean');
		$this->form_validation->set_rules('tmccloseDate',' ','trim|xss_clean');
		
		if($this->form_validation->run() == true) {
		$this->load->model($this->config->item("amp_path_regist")."m_ami2sr_defind_period","dfp");
		$this->load->model($this->config->item("amp_path_regist")."m_search_report","course");
		
		$af_id = $this->input->post('af_name');
		$selectFlag = $this->input->post('selectFlag');
		$isPreAssess = $this->input->post('isPreAssess');
		$rs_year = $this->input->post('rs_year');
		$rs_tm = $this->input->post('rs_tm');
		$edit = $this->input->post('edit');
		$tmcFrDate = splitDateForm3($this->input->post('tmcFrDate'),'-');
		$tmcToDate = splitDateForm3($this->input->post('tmcToDate'),'-');
		$tmccloseDate = splitDateForm3($this->input->post('tmccloseDate'),'-');
	
		$this->dfp->dfp_date_start = $tmcFrDate;
		$this->dfp->dfp_date_end = $tmcToDate;
		$this->dfp->dfp_date_close = $tmccloseDate;
		$this->dfp->dfp_year = $rs_year; 
		$this->dfp->dfp_tm_id = $rs_tm;
		$this->dfp->dfp_flag = $selectFlag;
		$this->dfp->dfp_pre_assess = $isPreAssess;
		$this->dfp->dfp_af_id = $af_id;

		if($edit!=''){
		$dfp_id = $this->input->post('dfpId');
		$af_id = $this->input->post('afId');
		
		$this->dfp->dfp_date_start = $tmcFrDate;
		$this->dfp->dfp_date_end = $tmcToDate;
		$this->dfp->dfp_date_close = $tmccloseDate;
		$this->dfp->dfp_year = $rs_year; 
		$this->dfp->dfp_tm_id = $rs_tm;
		$this->dfp->dfp_flag = $selectFlag;
		$this->dfp->dfp_pre_assess = $isPreAssess;
		$this->dfp->dfp_af_id = $af_id;
		$this->dfp->dfp_id = $dfp_id;
		
		$this->dfp->update();

		redirect('/AMP/regist/c_define_SR/showPeriod/', 'refresh');
		}
		
		$this->dfp->insert();
		
		$lastId = $this->dfp->last_insert_id;
		//$lastId = 301;
		
		$data['lastId'] = $lastId;
		
			if($selectFlag == 6){
				$this->course->year = $rs_year;
				$this->course->term = $rs_tm;
				
				$rs_course = $this->course->getByCourse();
				$i = 0;
				$Arr = array();
				foreach ($rs_course->result() as $row_course) {
					$chk = '';
					$Arr[$i]['chk'] = $chk;
					$Arr[$i]['qu_Sy'] =  $row_course;
					$i++;
				}
				
			$data['rs_course'] = $Arr;
			
			$this->output($this->config->item('amp_path_regist').'v_defineCourse',$data);
			}else if($selectFlag == 7){
				$this->course->year = $rs_year;
				$this->course->term = $rs_tm;
				
				$rs_ta = $this->course->getByTeacher();
				$i = 0;
				$Arr = array();
				foreach ($rs_ta->result() as $row_ta) {
					$chk = '';
					$Arr[$i]['chk'] = $chk;
					$Arr[$i]['qu_Sy'] =  $row_ta;
					$i++;
				}
				$data['rs_ta'] = $Arr;
		
		$this->output($this->config->item('amp_path_regist').'v_defineWeekdate',$data);
				
			}else if($selectFlag == 8){
				$this->course->year = $rs_year;
				$this->course->term = $rs_tm;
	
				$rs_ta = $this->course->getByTeacher();
				$i = 0;
				$Arr = array();
				foreach ($rs_ta->result() as $row_ta) {
					$chk = '';
					$Arr[$i]['chk'] = $chk;
					$Arr[$i]['qu_Sy'] =  $row_ta;
					$i++;
				}
				$data['rs_ta'] = $Arr;
				
				
				$this->output($this->config->item('amp_path_regist').'v_defineTeacher',$data);
					
			}else if($selectFlag == 3){

				$this->course->year = $rs_year;
				$this->course->term = $rs_tm;

				$cur = $this->course->getCurriculum2();
				$cur = $this->course->makeCurOption($cur,"N");
				$data['cur'] = $cur;
				
				$sy = $this->course->getSyInCurriculum();
				$data['sy'] = $sy->result();
				
				$this->output($this->config->item('amp_path_regist').'v_defineCurriculum',$data);
				
			} else if($selectFlag == 2){
				
				$this->course->year = $rs_year;
				$this->course->term = $rs_tm;
				
				$rs_studyyear = $this->course->getStudyYear();
				
				$data['dfpId'] = $lastId;
				$data['rs_studyyear'] = $rs_studyyear;
			
				$this->output($this->config->item('amp_path_regist').'v_defineStudyYear',$data);
			} else if($selectFlag == 9){
				
				$this->course->year = $rs_year;
				$this->course->term = $rs_tm;
				
				$rs_place = $this->course->getPlace();
				
				$data['dfpId'] = $lastId;
				$data['rs_place'] = $rs_place;
			
				$this->output($this->config->item('amp_path_regist').'v_definePlace',$data);
			}
		}else{ 
			redirect('/AMP/regist/c_define_SR/addDefine/', 'refresh');
		}
	}
	
	public function assignInsert2(){
		$this->load->model($this->config->item("amp_path_regist")."m_ami2sr_defind_period","dfp");
		$this->load->model($this->config->item("amp_path_regist")."m_ami2sr_assign","assign");
		
		$flag = $this->input->post("flag");
		$dfpId = $this->input->post("dfpId");
		
		$sy = $this->input->post("sy");
		if(count($sy) > 0){
			foreach($sy as $r){
				if($flag == 2){
					$this->assign->ag_ssm_sy_id = $r;
					$this->assign->ag_dfp_id = $dfpId;
					$this->assign->insert();
				}
			}
		}
		redirect('/AMP/regist/c_define_SR/showPeriod/', 'refresh');
	}
	
	public function assignInsert(){
		$this->load->model($this->config->item("amp_path_regist")."m_ami2sr_defind_period","dfp");
		$this->load->model($this->config->item("amp_path_regist")."m_ami2sr_assign","assign");
		$cnt = $this->input->post('cnt');

		for ($i = 0; $i < $cnt; $i++) {
			$order = $this->input->post('order'.$i);
					if($order == "Y"){
						$coId = $this->input->post('coId'.$i);
						$curId = $this->input->post('CurId');
						$dpfId = $this->input->post('dpfId');
						$crsId = $this->input->post('crsId'.$i);
		
						$this->assign->ag_dfp_id = $dpfId;
						$this->assign->ag_cur_id = $curId;
						$this->assign->ag_co_id = $coId; 
						$this->assign->ag_crs_id = $crsId;
						$this->assign->insert();
						
					}
		  
		}
		redirect('/AMP/regist/c_define_SR/showPeriod/', 'refresh');
	}
	
	public function showPeriod(){
		$this->load->model($this->config->item("amp_path_regist")."m_ami2sr_defind_period","dfp");
		
		$data['assessor'] = $this->dfp->CheckAsssesor();
		$data['period'] = $this->dfp->getPeriodAll();
		
		$this->output($this->config->item('amp_path_regist').'v_define_show',$data);
	}
	
	public function chooseTeacher(){
		$this->load->model($this->config->item("amp_path_regist")."m_search_report","course");
		$this->load->model($this->config->item("amp_path_regist")."m_ami2sr_defind_period","dfp");	
			
			$rs_year = $this->input->post('rs_year');
			$rs_tm = $this->input->post('rs_tm');
			$rs_co = $this->input->post('rs_co');
			
			$dpfId = $this->input->post('dpfId');
			$data['lastId'] = $dpfId;
			$this->course->year = $rs_year;
			$this->course->term = $rs_tm;
			$this->course->course = $rs_co;
			

			
			$rs_ta = $this->course->getTeacherByCourse();
			$i = 0;
			$Arr = array();
			foreach ($rs_ta->result() as $row_ta) {
				$chk = '';
				$Arr[$i]['chk'] = $chk;
				$Arr[$i]['qu_Sy'] =  $row_ta;
				$i++;
			}
			$data['rs_ta'] = $Arr;
			
			$this->output($this->config->item('amp_path_regist').'v_definechooseTeacher',$data);		
	}
	
	
	public function chooseWeekdate(){
		$this->load->model($this->config->item("amp_path_regist")."m_search_report","course");
		//$this->load->model($this->config->item("amp_path_regist")."m_ami2sr_defind_period","dfp");	
			
			$rs_year = $this->input->post('rs_year');
			$rs_tm = $this->input->post('rs_tm');
			$rs_co = $this->input->post('rs_co');
			
			$dpfId = $this->input->post('dpfId');
			$data['lastId'] = $dpfId;
			
			$this->course->year = $rs_year;
			$this->course->term = $rs_tm;
			$this->course->course = $rs_co;
			
			$rs_ta = $this->course->getWeekByCouse();
			$i = 0;
			$Arr = array();
			foreach ($rs_ta->result() as $row_ta) {
				$chk = '';
				$Arr[$i]['chk'] = $chk;
				$Arr[$i]['qu_Sy'] =  $row_ta;
				$i++;
			}
			$data['rs_ta'] = $Arr;

			$this->output($this->config->item('amp_path_regist').'v_definechooseWeek',$data);		
	}
	
		public function assignTeacherInsert(){
		$this->load->model($this->config->item("amp_path_regist")."m_ami2sr_assign","assign");
		$cnt = $this->input->post('cnt');
		$dpfId = $this->input->post('dpfId');
		$year = $this->input->post('coAcY');
		$tm = $this->input->post('coTmId');
		for ($i = 0; $i < $cnt; $i++) {
			$order = $this->input->post('order'.$i);
					if($order == "Y"){
						$prsId = $this->input->post('prsId'.$i);
						$curId = $this->input->post('CurId');
						$crsId = $this->input->post('crsId'.$i);
						$ttId = $this->input->post('ttId');
						$coId = $this->input->post('coId');
						
						$this->assign->ag_dfp_id = $dpfId;
						$this->assign->ag_cur_id = $curId;
						$this->assign->ag_co_id = $coId;
						$this->assign->ag_tt_id = $ttId;												
						$this->assign->ag_prs_id = $prsId;
						$this->assign->ag_crs_id = $crsId;
						
						$this->assign->insert();
						
					}
		  
		}
		redirect('/AMP/regist/c_define_SR/selectFlag8/'.$year.'/'.$tm.'/'.$dpfId, 'refresh');
	}
	
	
	
	public function assignWeekInsert(){
		$this->load->model($this->config->item("amp_path_regist")."m_ami2sr_assign","assign");
		$cnt = $this->input->post('cnt');
		$dpfId = $this->input->post('dpfId');
		$year = $this->input->post('coAcY');
		$tm = $this->input->post('coTmId');
		for ($i = 0; $i < $cnt; $i++) {
			$order = $this->input->post('order'.$i);
					if($order == "Y"){
						$ttId = $this->input->post('ttId'.$i);
						$curId = $this->input->post('CurId');
						//$ttId = $this->input->post('ttId');
						$coId = $this->input->post('coId');
						
						$this->assign->ag_dfp_id = $dpfId;
						$this->assign->ag_cur_id = $curId;
						$this->assign->ag_co_id = $coId;
						$this->assign->ag_tt_id = $ttId;												
						
						$this->assign->insert();
						
					}
		  
		}
		redirect('/AMP/regist/c_define_SR/selectFlag8/'.$year.'/'.$tm.'/'.$dpfId, 'refresh');
	}
	
	
	public function selectFlag8($year,$tm,$dpfId){
		$this->load->model($this->config->item("amp_path_regist")."m_search_report","course");
			$this->course->year = $year;
			$this->course->term = $tm;
			
			$this->course->lastId = $dpfId;
			$data['lastId'] = $dpfId;
			
			$rs_ta = $this->course->getByTeacher();
			$i = 0;
			$Arr = array();
			foreach ($rs_ta->result() as $row_ta) {
				$chk = '';
				$Arr[$i]['chk'] = $chk;
				$Arr[$i]['qu_Sy'] =  $row_ta;
				$i++;
			}
			$data['rs_ta'] = $Arr;
			
			$this->output($this->config->item('amp_path_regist').'v_defineTeacher',$data);
		
	}
	
	
	public function selectFlag7($year,$tm,$dpfId){
		$this->load->model($this->config->item("amp_path_regist")."m_search_report","course");
			$this->course->year = $year;
			$this->course->term = $tm;
			
			$this->course->lastId = $dpfId;
			$data['lastId'] = $dpfId;
			
			$rs_ta = $this->course->getByTeacher();
			$i = 0;
			$Arr = array();
			foreach ($rs_ta->result() as $row_ta) {
				$chk = '';
				$Arr[$i]['chk'] = $chk;
				$Arr[$i]['qu_Sy'] =  $row_ta;
				$i++;
			}
			$data['rs_ta'] = $Arr;
			
			$this->output($this->config->item('amp_path_regist').'v_defineWeekdate',$data);
		
	}
	
	public function assignCurriculumInsert(){
		$this->load->model($this->config->item("amp_path_regist")."m_ami2sr_assign","assign");
		$sy = $this->input->post('sy');
		$cur = $this->input->post('cur');
		$dpfId = $this->input->post('dpfId');
		
		foreach($sy as $k=>$r){
			$this->assign->ag_dfp_id = $dpfId;
			$this->assign->ag_cur_id = $cur[$k];
			$this->assign->ag_ssm_sy_id = $r;
			
			$this->assign->insert();
		}

			redirect('/AMP/regist/c_define_SR/showPeriod/', 'refresh');
	}
	
	public function assignExternalPlaceInsert(){
		$this->load->model($this->config->item("amp_path_regist")."m_ami2sr_assign","assign");
		$mep = $this->input->post('mep');
		$sep = $this->input->post('sep');
		$dfpId = $this->input->post('dfpId');
		
		$co = $this->input->post('coId');
		$crs = $this->input->post('crsId');
		$cur = $this->input->post('curId');
		
		foreach($mep as $k=>$r){
			$this->assign->ag_dfp_id = $dfpId;
			$this->assign->ag_mep_id = $r;
			$this->assign->ag_sep_id = $sep[$k];
			
			$this->assign->ag_cur_id = $cur[$k];
			$this->assign->ag_co_id = $co[$k];
			$this->assign->ag_crs_id = $crs[$k];
			
			$this->assign->insert();
		}

			redirect('/AMP2/regist/c_define_SR/showPeriod/', 'refresh');
	}
	
	public function dfp_delete(){
		$this->load->model($this->config->item("amp_path_regist")."m_ami2sr_assign","assign");
		$this->load->model($this->config->item("amp_path_regist")."m_ami2sr_defind_period","dfp");	
		
		
		$dfpId = $this->input->post('dfpId');
		
		$this->dfp->dfp_id = $dfpId;
		$this->assign->ag_dfp_id = $dfpId;
		
		$this->assign->delete();
		$this->dfp->delete();
		
		
		redirect('/AMP2/regist/c_define_SR/showPeriod/', 'refresh');
	}
	
}
?>