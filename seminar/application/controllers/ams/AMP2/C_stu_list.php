<?php
	if ( ! defined('BASEPATH')) exit('No direct script access allowed');
	require_once(dirname(__FILE__)."/Amis_con.php");
class C_stu_list extends Amis_con {
	private $stdCode;
	private $nameAss;

	function __construct(){
		parent::__construct();
		$this->load->model($this->config->item("amp_path")."M_stu_listassess_6","list6");
		// $this->load->model($this->config->item("amp_path")."m_stu_listassess_8","list8");
		// $this->load->model($this->config->item("amp_path")."m_stu_listassess_3","list3");
		// $this->load->model($this->config->item("amp_path")."m_stu_listassess_2","list2");
		// $this->load->model($this->config->item("amp_path")."m_stu_listassess_7","list7");
		// $this->load->model($this->config->item("amp_path")."m_stu_listassess_9","list9");

		// $this->load->model($this->config->item("amp_path")."m_stu_listassess_0","list0");
		// $this->load->model($this->config->item("amp_path")."m_stu_listassess_5","list5");
		$this->db2 = $this->load->database('sam' , TRUE);
		$this->stdCode = 309;// $this->session->userdata('UsID');
		//print_r($this->session->all_userdata());
	}
	public function showAssessInDefinePeriod(){

		$this->load->model($this->config->item("amp_path")."m_ami2sr_defind_period","dfp");
		$this->dfp->stdCode = "572001116";
		//$this->dfp->stdCode = $this->stdCode;
		$data['afInDfp'] = $this->dfp->forceAssess("2557", "1", "572001116");

		$this->output($this->config->item('amp_path').'v_stu_showAfInDfp',$data);
	}
	public function index(){
		$orid =  $this->session->userdata('OrId');

		$today = date('Y-m-d');
		//$data['ma_array'] = $this->db2->query("SELECT * FROM co_manager ");
		//$data['stdCode'] = $this->stdCode = ($this->input->post('manager_id') ? $this->input->post('manager_id') : 16);

		$data['list6'] = $this->list6->getPeriod($this->stdCode);
		//print_r($data['list6']->result());

		// echo"<pre>";
		// print_r($this->session->all_userdata());
		// echo"</pre>";
		pre($data['list6']->result());
		$this->output($this->config->item('amp_path').'v_stu_showlist',$data);
	}

	public function assess_org(){
		$this->stdCode = 2;
		$today = date('Y-m-d');
		//$data['ma_array'] = $this->db2->query("SELECT * FROM co_manager ");
		//$data['stdCode'] = $this->stdCode = ($this->input->post('manager_id') ? $this->input->post('manager_id') : 16);

		$data['list6'] = $this->list6->getPeriod_org($this->stdCode);
		//print_r($data['list6']->result());


		$this->output($this->config->item('amp_path').'v_stu_showlist',$data);
	}

	public function listShow0_crs($dfp_id, $af_id, $dfp_year, $dfp_tm){
		$data['asse'] = $this->list0->getCrs($this->stdCode, $dfp_id, $dfp_year, $dfp_tm);
		$data['af_id'] = $af_id;
		$data['dfp_id'] = $dfp_id;
		//print_r($data['asse']->result());
		$this->output($this->config->item('amp_path').'v_stu_listCrs_0',$data);
	}
	public function listShow0_teach($coId, $dfp_id, $af_id){
		$data['asse'] = $this->list0->getAll($this->stdCode, $coId, $dfp_id);
		$data['af_id'] = $af_id;
		$data['dfp_id'] = $dfp_id;
		$this->output($this->config->item('amp_path').'v_stu_listTeach_0',$data);
	}

	public function listShow5($dfp_id, $af_id, $dfp_year, $dfp_tm){
		$data['asse'] = $this->list5->getAll($this->stdCode, $dfp_id, $dfp_year, $dfp_tm);
		$data['af_id'] = $af_id;
		$data['dfp_id'] = $dfp_id;
		//print_r($data['asse']->result());
		$this->output($this->config->item('amp_path').'v_stu_listEdu_5',$data);
	}

	public function listShow6($dfp_id, $af_id, $dfp_pre_assess){
		$this->load->model($this->config->item("amp_path")."m_ami2sr_defind_period","dfp");
		$this->dfp->dfp_id = $dfp_id;
		$temp = $this->dfp->get_by_key();
		$dfp_ob = $temp->row();
		//print_r($dfp_ob);
		if($dfp_pre_assess == 0){
			//echo $dfp_pre_assess;
			if($dfp_ob->dfp_flag == 1){
					$data['asse'] = $this->list6->getAllEnd1($this->stdCode, $dfp_id);
					$data['af_id'] = $af_id;
			}else if($dfp->dfp_flag == 2){

			}else if($dfp->dfp_flag == 3){

			}

			//print_r($data['asse']->result());
			$this->output($this->config->item('amp_path').'v_stu_listEdu',$data);
		}
	}

	public function listShow7_crs($dfp_id, $af_id){
		$data['asse'] = $this->list7->getCrs($this->stdCode, $dfp_id);
		$data['af_id'] = $af_id;
		$this->output($this->config->item('amp_path').'v_stu_listCrsW',$data);
	}

	public function listShow7_week($ag_co_id, $dfp_id, $af_id){
		$data['asse'] = $this->list7->getAll($this->stdCode,$ag_co_id, $dfp_id);
		$data['af_id'] = $af_id;
		$this->output($this->config->item('amp_path').'v_stu_listWeek',$data);
	}

	public function listShow8_crs($dfp_id, $af_id, $dfp_pre_assess){
		//echo $dfp_pre_assess;

		if($dfp_pre_assess == 1){
			//echo $dfp_pre_assess;
			$data['asse'] = $this->list8->getCrs($this->stdCode, $dfp_id);
			$data['af_id'] = $af_id;
			$data['dfp_pre_assess'] = $dfp_pre_assess;
			$this->output($this->config->item('amp_path').'v_stu_listCrs',$data);
		}else if($dfp_pre_assess == 0){
			//echo $dfp_pre_assess;
			$data['asse'] = $this->list8->getCrsEnd($this->stdCode, $dfp_id);
			$data['af_id'] = $af_id;
			$data['dfp_pre_assess'] = $dfp_pre_assess;
			$this->output($this->config->item('amp_path').'v_stu_listCrs',$data);
		}
		//$data['asse'] = $this->list8->getCrs($this->stdCode, $dfp_id);
		//$data['af_id'] = $af_id;
		//$this->output($this->config->item('amp_path').'v_stu_listCrs',$data);
	}

	public function listShow8_teach($coId, $dfp_id, $af_id){
		$data['asse'] = $this->list8->getAll($this->stdCode, $coId, $dfp_id);
		$data['af_id'] = $af_id;
		$this->output($this->config->item('amp_path').'v_stu_listTeach',$data);
	}

	public function listShow9_crs($dfp_id, $af_id){
		$data['asse'] = $this->list9->getCrs($this->stdCode, $dfp_id);
		$data['af_id'] = $af_id;
		$this->output($this->config->item('amp_path').'v_stu_listCrsM',$data);
	}

	public function listShow9_mep($coId, $dfp_id, $af_id){
		$data['asse'] = $this->list9->getAll($this->stdCode, $coId, $dfp_id);
		$data['af_id'] = $af_id;
		$this->output($this->config->item('amp_path').'v_stu_listMep',$data);
	}

	public function assessForm_0($af_id, $dfp_id, $curId, $coId, $prsId, $stdId, $crsId){
		$data['flag'] = '0';

		$data['dfp_id'] 	= $dfp_id;
		$data['curId'] 		= $curId;
		$data['coId'] 		= $coId;
		$data['prsId'] 		= $prsId;
		$data['crsId'] 		= $crsId;
		$data['stdId'] 		= $stdId;
		//$data['data'] = $this->list0->getByData($this->stdCode, $ag_id);

		$this->load->model($this->config->item("amp_path")."M_Assess_form","af");
		$this->af->af_id = $af_id;
		$data['af'] = $this->af->qryAFWithTS()->row();

		$this->load->model($this->config->item("amp_path")."M_Section_all","sa");
		$this->sa->sa_af_id = $af_id;
		$data['sa'] = $this->sa->qrySaByAf()->result();

		$data['rubric'] = $this->list0->getRubric($af_id);
		$data['scoring'] = $this->list0->getScor($af_id);

		$this->load->model($this->config->item("amp_path")."M_Section_modeltype","smdt");

		$this->load->model($this->config->item("amp_path")."M_section_radio","sro");
		$this->load->model($this->config->item("amp_path")."M_section_checkbox","scb");
		$this->load->model($this->config->item("amp_path")."M_section_range","srn");
		$this->load->model($this->config->item("amp_path")."M_section_text","stxt");

		$this->output($this->config->item('amp_path').'v_stu_assessForm',$data);
	}

	public function assessForm_2($ag_id, $af_id){
		$data['flag'] = '2';

		$data['data'] = $this->list2->getByData($this->stdCode, $ag_id);

		$this->load->model($this->config->item("amp_path")."M_Assess_form","af");
		$this->af->af_id = $af_id;
		$data['af'] = $this->af->qryAFWithTS()->row();

		$this->load->model($this->config->item("amp_path")."M_Section_all","sa");
		$this->sa->sa_af_id = $af_id;
		$data['sa'] = $this->sa->qrySaByAf()->result();

		$data['rubric'] = $this->list2->getRubric($af_id);
		$data['scoring'] = $this->list2->getScor($af_id);

		$this->load->model($this->config->item("amp_path")."M_Section_modeltype","smdt");

		$this->load->model($this->config->item("amp_path")."M_section_radio","sro");
		$this->load->model($this->config->item("amp_path")."M_section_checkbox","scb");
		$this->load->model($this->config->item("amp_path")."M_section_range","srn");
		$this->load->model($this->config->item("amp_path")."M_section_text","stxt");

		$this->output($this->config->item('amp_path').'v_stu_assessForm',$data);
	}

	public function assessForm_3($ag_id, $af_id){
		$data['flag'] = '3';

		$data['data'] = $this->list3->getByData($this->stdCode, $ag_id);

		$this->load->model($this->config->item("amp_path")."M_Assess_form","af");
		$this->af->af_id = $af_id;
		$data['af'] = $this->af->qryAFWithTS()->row();

		$this->load->model($this->config->item("amp_path")."M_Section_all","sa");
		$this->sa->sa_af_id = $af_id;
		$data['sa'] = $this->sa->qrySaByAf()->result();

		$data['rubric'] = $this->list3->getRubric($af_id);
		$data['scoring'] = $this->list3->getScor($af_id);

		$this->load->model($this->config->item("amp_path")."M_Section_modeltype","smdt");

		$this->load->model($this->config->item("amp_path")."M_section_radio","sro");
		$this->load->model($this->config->item("amp_path")."M_section_checkbox","scb");
		$this->load->model($this->config->item("amp_path")."M_section_range","srn");
		$this->load->model($this->config->item("amp_path")."M_section_text","stxt");

		$this->output($this->config->item('amp_path').'v_stu_assessForm',$data);

	}

	public function assessForm_5($crsId, $af_id, $dfp_id, $curId, $coId, $stdId){
		$data['flag'] = '5';

		//$data['data'] = $this->list5->getByCrsId($this->stdCode, $dfp_id, $crsId);
		$data['dfp_id'] 	= $dfp_id;
		$data['curId'] 		= $curId;
		$data['coId'] 		= $coId;
		$data['crsId'] 		= $crsId;
		$data['stdId'] 		= $stdId;

		$this->load->model($this->config->item("amp_path")."M_Assess_form","af");
		$this->af->af_id = $af_id;
		$data['af'] = $this->af->qryAFWithTS()->row();
		//print_r($data['af']);

		$this->load->model($this->config->item("amp_path")."M_Section_all","sa");
		$this->sa->sa_af_id = $af_id;
		$data['sa'] = $this->sa->qrySaByAf()->result();
		//print_r($data['sa']);

		$data['rubric'] = $this->list5->getRubric($af_id);
		//print_r($data['rubric']);
		$data['scoring'] = $this->list5->getScor($af_id);
		//print_r($data['scoring']);
		$this->load->model($this->config->item("amp_path")."M_Section_modeltype","smdt");

		$this->load->model($this->config->item("amp_path")."M_section_radio","sro");
		$this->load->model($this->config->item("amp_path")."M_section_checkbox","scb");
		$this->load->model($this->config->item("amp_path")."M_section_range","srn");
		$this->load->model($this->config->item("amp_path")."M_section_text","stxt");

		$this->output($this->config->item('amp_path').'v_stu_assessForm',$data);
	}

	public function assessForm_6($crsId, $dfp_id, $ag_id, $af_id){
		$this->load->model($this->config->item("amp_path")."M_ami2sr_defind_period","dfp");
		$this->dfp->dfp_id = $dfp_id;
		$dfp = $this->dfp->get_by_key()->row();

		$data['flag'] = '6';
		if($this->stdCode == 16){
			$data['data'] = $this->list6->getByCrsId2($this->stdCode, $dfp_id, $crsId);
		}else{
			$data['data'] = $this->list6->getByCrsId($this->stdCode, $dfp_id, $crsId);
		}


		$qu = $this->dfp->checkAsssesor2();
		$data['cnfm'] = $qu;

		$this->load->model($this->config->item("amp_path")."M_assess_form","af");
		$this->af->af_id = $af_id;
		$data['af'] = $this->af->qryAFWithTS()->row();

		$qu = $this->af->getSsByAf();
		$data['ss'] = $qu->result();

		$qu = $this->af->getRbByAf();
		$data['rb'] = $qu->result();

		$this->load->model($this->config->item("amp_path")."M_section_all","sa");
		$this->sa->sa_af_id = $af_id;
		// $data['sa'] = $this->sa->qrySaByAf()->result();
		$qu = $this->sa->qrySaByAf();
		$data['sa'] = $qu->result();

		// $data['rubric'] = $this->list6->getRubric($af_id);
		// $data['scoring'] = $this->list6->getScor($af_id);

		$this->load->model($this->config->item("amp_path")."M_section_modeltype","smdt");

		$this->load->model($this->config->item("amp_path")."M_section_radio","sro");
		$this->load->model($this->config->item("amp_path")."M_section_checkbox","scb");
		$this->load->model($this->config->item("amp_path")."M_section_range","srn");
		$this->load->model($this->config->item("amp_path")."M_section_text","stxt");

		// $this->output($this->config->item('amp_path').'v_stu_assessForm',$data);
		$this->output($this->config->item('amp_path').'v_showAssForDo',$data);

	}

	public function assessForm_7($ag_id, $af_id){
		$data['flag'] = '7';

		$data['data'] = $this->list7->getByData($this->stdCode, $ag_id);

		$this->load->model($this->config->item("amp_path")."M_Assess_form","af");
		$this->af->af_id = $af_id;
		$data['af'] = $this->af->qryAFWithTS()->row();

		$this->load->model($this->config->item("amp_path")."M_Section_all","sa");
		$this->sa->sa_af_id = $af_id;
		$data['sa'] = $this->sa->qrySaByAf()->result();

		$data['rubric'] = $this->list7->getRubric($af_id);
		$data['scoring'] = $this->list7->getScor($af_id);

		$this->load->model($this->config->item("amp_path")."M_Section_modeltype","smdt");

		$this->load->model($this->config->item("amp_path")."M_section_radio","sro");
		$this->load->model($this->config->item("amp_path")."M_section_checkbox","scb");
		$this->load->model($this->config->item("amp_path")."M_section_range","srn");
		$this->load->model($this->config->item("amp_path")."M_section_text","stxt");

		$this->output($this->config->item('amp_path').'v_stu_assessForm',$data);
	}

	public function assessForm_8($ag_id, $af_id){
		$data['flag'] = '8';

		$data['data'] = $this->list8->getByData($this->stdCode, $ag_id);

		$this->load->model($this->config->item("amp_path")."M_Assess_form","af");
		$this->af->af_id = $af_id;
		$data['af'] = $this->af->qryAFWithTS()->row();

		$this->load->model($this->config->item("amp_path")."M_Section_all","sa");
		$this->sa->sa_af_id = $af_id;
		$data['sa'] = $this->sa->qrySaByAf()->result();

		$data['rubric'] = $this->list8->getRubric($af_id);
		$data['scoring'] = $this->list8->getScor($af_id);

		$this->load->model($this->config->item("amp_path")."M_Section_modeltype","smdt");

		$this->load->model($this->config->item("amp_path")."M_section_radio","sro");
		$this->load->model($this->config->item("amp_path")."M_section_checkbox","scb");
		$this->load->model($this->config->item("amp_path")."M_section_range","srn");
		$this->load->model($this->config->item("amp_path")."M_section_text","stxt");

		$this->output($this->config->item('amp_path').'v_stu_assessForm',$data);
	}

	public function assessForm_9($ag_id, $af_id){
		$data['flag'] = '9';

		$data['data'] = $this->list9->getByData($this->stdCode, $ag_id);

		$this->load->model($this->config->item("amp_path")."M_Assess_form","af");
		$this->af->af_id = $af_id;
		$data['af'] = $this->af->qryAFWithTS()->row();

		$this->load->model($this->config->item("amp_path")."M_Section_all","sa");
		$this->sa->sa_af_id = $af_id;
		$data['sa'] = $this->sa->qrySaByAf()->result();

		$data['rubric'] = $this->list9->getRubric($af_id);
		$data['scoring'] = $this->list9->getScor($af_id);

		$this->load->model($this->config->item("amp_path")."M_Section_modeltype","smdt");

		$this->load->model($this->config->item("amp_path")."M_section_radio","sro");
		$this->load->model($this->config->item("amp_path")."M_section_checkbox","scb");
		$this->load->model($this->config->item("amp_path")."M_section_range","srn");
		$this->load->model($this->config->item("amp_path")."M_section_text","stxt");

		$this->output($this->config->item('amp_path').'v_stu_assessForm',$data);
	}


	public function submitAssess(){
		$flag = $this->input->post('flag');
		$asr_dfp_id 	= $this->input->post('asr_dfp_id');
		$asr_cur_id 	= $this->input->post('asr_cur_id');
		$asr_co_id 	 	= $this->input->post('asr_co_id');
		$asr_tt_id 		= $this->input->post('asr_tt_id');
		$asr_prs_id 	= $this->input->post('asr_prs_id');
		$asr_ssm_sy_id 	= $this->input->post('asr_ssm_sy_id');
		$asr_mep_id 	= $this->input->post('asr_mep_id');
		$asr_sep_id 	= $this->input->post('asr_sep_id');
		$asr_std_id 	= $this->input->post('asr_std_id');
		$asr_ag_id 		= $this->input->post('asr_ag_id');
		$asr_crs_id    	= $this->input->post('asr_crs_id');


		if($flag == 6){
			$this->list6->asr_dfp_id 	= $asr_dfp_id;
			$this->list6->asr_cur_id 	= $asr_cur_id;
			$this->list6->asr_co_id 	= $asr_co_id;
			$this->list6->asr_tt_id 	= $asr_tt_id;
			$this->list6->asr_prs_id 	= $asr_prs_id;
			$this->list6->asr_ssm_sy_id = $asr_ssm_sy_id;
			$this->list6->asr_mep_id 	= $asr_mep_id;
			$this->list6->asr_sep_id 	= $asr_sep_id;
			$this->list6->asr_std_id 	= $asr_std_id;
			$this->list6->asr_ag_id 	= $asr_ag_id;
			$this->list6->asr_crs_id 	= $asr_crs_id;
			$this->list6->insertAsr();

			$last_q_asr = $this->list6->last_insert_id;

			$this->load->model("coop/AMP2/m_ami2sr_defind_period","dfp");
			$this->dfp->dfp_id = $asr_dfp_id;
			$dfp = $this->dfp->get_by_key()->row();

			$numOfSec = $_POST['numOfSec'];
			//echo $numOfSec."<br/>";
			for($i=0; $i<$numOfSec; $i++){
				//echo "ส่วนที่ ".($i+1);
				//echo "<br/>";
				$numSubOfSec = $_POST['numSubOfSec_'.$i];
				//echo $numSubOfSec."<br/>";
				for($j=0; $j< $numSubOfSec; $j++){
					//echo "___สับส่วนที่ ".($j+1);
					//echo "<br/>";
					if(isset($_POST['sec_'.$i.'sub_'.$j])){
						$typeSub = $_POST['sec_'.$i.'sub_'.$j.'typeSub_'.$j];
						if($typeSub == 1){
							//echo "______Radio";
							//echo "<br/>";
							//echo "________จำนวนข้อ ".$_POST['sec_'.$i.'sub_'.$j];
							//echo "<br/>";
							for($k=0; $k<$_POST['sec_'.$i.'sub_'.$j];$k++){
								if(isset($_POST['score_'.$i.'_'.$j.'_'.$k])){
									$sqtmdt_id 	= $_POST['sqtmdt_'.$i.'_'.$j.'_'.$k];
									$smdt_id  	= $_POST['smdt_'.$i.'_'.$j.'_'.$k];
									$score 		= $_POST['score_'.$i.'_'.$j.'_'.$k];
									//echo ($k+1)."  sqtmdt_id : ".$sqtmdt_id."  smdt_id : ".$smdt_id."  score : ".$score."<br/>";

									//$this->qRadio_6($sqtmdt_id, $smdt_id, $last_q_asr, $score);
									$this->qRadio($flag, $sqtmdt_id, $smdt_id, $last_q_asr, $score);
								}else{
									if(isset($_POST['sqtmdt_'.$i.'_'.$j.'_'.$k])){
										$sqtmdt_id 	= $_POST['sqtmdt_'.$i.'_'.$j.'_'.$k];
										$smdt_id  	= $_POST['smdt_'.$i.'_'.$j.'_'.$k];
										//echo ($k+1)."  sqtmdt_id : ".$sqtmdt_id."  smdt_id : ".$smdt_id."  score : --"."<br/>";
									}
								}
							}
							//echo "<br/>";
						}else if($typeSub == 2){
							//echo "______Checkbox";
							//echo "<br/>";
							//echo "________จำนวนข้อ ".$_POST['sec_'.$i.'sub_'.$j];
							//echo "<br/>";
							for($k=0; $k<$_POST['sec_'.$i.'sub_'.$j];$k++){
								if(isset($_POST['score_'.$i.'_'.$j.'_'.$k])){
									$sqtmdt_id 	= $_POST['sqtmdt_'.$i.'_'.$j.'_'.$k];
									$smdt_id  	= $_POST['smdt_'.$i.'_'.$j.'_'.$k];
									$score = $_POST['score_'.$i.'_'.$j.'_'.$k];
									for($l=0; $l < count($score); $l++){
									    //echo ($k+1)."  sqtmdt_id : ".$sqtmdt_id."  smdt_id : ".$smdt_id."  score : ".$score[$l]."<br/>";
									    //$this->qCheckbox_6($sqtmdt_id, $smdt_id, $last_q_asr, $score[$l]);

									    $this->qCheckbox($flag, $sqtmdt_id, $smdt_id, $last_q_asr, $score[$l]);
									}
									//echo "<br/>";
								}
							}
							//echo "<br/>";
						}else if($typeSub == 3){
							//echo "______Range";
							//echo "<br/>";
							//echo "________จำนวนข้อ ".$_POST['sec_'.$i.'sub_'.$j];
							//echo "<br/>";
							for($k=0; $k<$_POST['sec_'.$i.'sub_'.$j];$k++){
								if(isset($_POST['sqtmdt_'.$i.'_'.$j.'_'.$k])){
									$sqtmdt_id 	= $_POST['sqtmdt_'.$i.'_'.$j.'_'.$k];
									$smdt_id  	= $_POST['smdt_'.$i.'_'.$j.'_'.$k];
									if(isset($_POST['score_'.$i.'_'.$j.'_'.$k])){
										$score 	= $_POST['score_'.$i.'_'.$j.'_'.$k];
									}else{
										$score 	= "";
									}
									//echo ($k+1)."  sqtmdt_id : ".$sqtmdt_id."  smdt_id : ".$smdt_id."  score : ".$score."<br/>";

									//$this->qRange_6($sqtmdt_id, $smdt_id, $last_q_asr, $score);
									$this->qRange($flag, $sqtmdt_id, $smdt_id, $last_q_asr, $score);
								}
							}
							//echo "<br/>";
						}else if($typeSub == 4){
							//echo "______Text";
							//echo "<br/>";
							//echo "________จำนวนข้อ ".$_POST['sec_'.$i.'sub_'.$j];
							//echo "<br/>";
							for($k=0; $k<$_POST['sec_'.$i.'sub_'.$j];$k++){
								if(isset($_POST['sqtmdt_'.$i.'_'.$j.'_'.$k])){
									$sqtmdt_id 	= $_POST['sqtmdt_'.$i.'_'.$j.'_'.$k];
									$smdt_id  	= $_POST['smdt_'.$i.'_'.$j.'_'.$k];
									if(isset($_POST['score_'.$i.'_'.$j.'_'.$k])){
										$score 	= $_POST['score_'.$i.'_'.$j.'_'.$k];
									}else{
										$score 	= "";
									}
									//echo ($k+1)."  sqtmdt_id : ".$sqtmdt_id."  smdt_id : ".$smdt_id."  score : ".$score."<br/>";
									//$this->qText_6($sqtmdt_id, $smdt_id, $last_q_asr, $score);

									$this->qText($flag, $sqtmdt_id, $smdt_id, $last_q_asr, $score);
								}
							}
							//echo "<br/>";
						}
					}
				}
				//echo "<br/>"."<hr/>"."<br/>";
			}
			if ($dfp->dfp_flag2 == 1) {
				redirect('/coop/c_assessment_work/', 'refresh');
			} else if($dfp->dfp_flag2 == 2) {
				redirect('/coop/c_assessment_supervisor/', 'refresh');
			}else if($dfp->dfp_flag2 == 3) {
				redirect('/coop/c_assessment_teacher/', 'refresh');
			}else if($dfp->dfp_flag2 == 4) {
				redirect('/coop/c_assessment_supervisor_work/', 'refresh');
			}else if($dfp->dfp_flag2 == 5) {
				redirect('/coop/c_assessment_other/', 'refresh');
			}
		}else if($flag == 8){
			$this->list8->asr_dfp_id 	= $asr_dfp_id;
			$this->list8->asr_cur_id 	= $asr_cur_id;
			$this->list8->asr_co_id 	= $asr_co_id;
			$this->list8->asr_tt_id 	= $asr_tt_id;
			$this->list8->asr_prs_id 	= $asr_prs_id;
			$this->list8->asr_ssm_sy_id = $asr_ssm_sy_id;
			$this->list8->asr_mep_id 	= $asr_mep_id;
			$this->list8->asr_sep_id 	= $asr_sep_id;
			$this->list8->asr_std_id 	= $asr_std_id;
			$this->list8->asr_ag_id 	= $asr_ag_id;
			$this->list8->asr_crs_id 	= $asr_crs_id;
			$this->list8->insertAsr();

			$last_q_asr = $this->list8->last_insert_id;

			$numOfSec = $_POST['numOfSec'];
			//echo $numOfSec."<br/>";
			for($i=0; $i<$numOfSec; $i++){
				//echo "ส่วนที่ ".($i+1);
				//echo "<br/>";
				$numSubOfSec = $_POST['numSubOfSec_'.$i];
				//echo $numSubOfSec."<br/>";
				for($j=0; $j< $numSubOfSec; $j++){
					//echo "___สับส่วนที่ ".($j+1);
					//echo "<br/>";
					if(isset($_POST['sec_'.$i.'sub_'.$j])){
						$typeSub = $_POST['sec_'.$i.'sub_'.$j.'typeSub_'.$j];
						if($typeSub == 1){
							//echo "______Radio";
							//echo "<br/>";
							//echo "________จำนวนข้อ ".$_POST['sec_'.$i.'sub_'.$j];
							//echo "<br/>";
							for($k=0; $k<$_POST['sec_'.$i.'sub_'.$j];$k++){
								if(isset($_POST['score_'.$i.'_'.$j.'_'.$k])){
									$sqtmdt_id 	= $_POST['sqtmdt_'.$i.'_'.$j.'_'.$k];
									$smdt_id  	= $_POST['smdt_'.$i.'_'.$j.'_'.$k];
									$score 		= $_POST['score_'.$i.'_'.$j.'_'.$k];
									//echo ($k+1)."  sqtmdt_id : ".$sqtmdt_id."  smdt_id : ".$smdt_id."  score : ".$score."<br/>";

									//$this->qRadio_8($sqtmdt_id, $smdt_id, $last_q_asr, $score);
									$this->qRadio($flag, $sqtmdt_id, $smdt_id, $last_q_asr, $score);
								}else{
									if(isset($_POST['sqtmdt_'.$i.'_'.$j.'_'.$k])){
										$sqtmdt_id 	= $_POST['sqtmdt_'.$i.'_'.$j.'_'.$k];
										$smdt_id  	= $_POST['smdt_'.$i.'_'.$j.'_'.$k];
										//echo ($k+1)."  sqtmdt_id : ".$sqtmdt_id."  smdt_id : ".$smdt_id."  score : --"."<br/>";
									}
								}
							}
							//echo "<br/>";
						}else if($typeSub == 2){
							//echo "______Checkbox";
							//echo "<br/>";
							//echo "________จำนวนข้อ ".$_POST['sec_'.$i.'sub_'.$j];
							//echo "<br/>";
							for($k=0; $k<$_POST['sec_'.$i.'sub_'.$j];$k++){
								if(isset($_POST['score_'.$i.'_'.$j.'_'.$k])){
									$sqtmdt_id 	= $_POST['sqtmdt_'.$i.'_'.$j.'_'.$k];
									$smdt_id  	= $_POST['smdt_'.$i.'_'.$j.'_'.$k];
									$score = $_POST['score_'.$i.'_'.$j.'_'.$k];
									for($l=0; $l < count($score); $l++){
									    //echo ($k+1)."  sqtmdt_id : ".$sqtmdt_id."  smdt_id : ".$smdt_id."  score : ".$score[$l]."<br/>";
									    //$this->qCheckbox_8($sqtmdt_id, $smdt_id, $last_q_asr, $score[$l]);
									    $this->qCheckbox($flag, $sqtmdt_id, $smdt_id, $last_q_asr, $score[$l]);
									}
									//echo "<br/>";
								}
							}
							//echo "<br/>";
						}else if($typeSub == 3){
							//echo "______Range";
							//echo "<br/>";
							//echo "________จำนวนข้อ ".$_POST['sec_'.$i.'sub_'.$j];
							//echo "<br/>";
							for($k=0; $k<$_POST['sec_'.$i.'sub_'.$j];$k++){
								if(isset($_POST['sqtmdt_'.$i.'_'.$j.'_'.$k])){
									$sqtmdt_id 	= $_POST['sqtmdt_'.$i.'_'.$j.'_'.$k];
									$smdt_id  	= $_POST['smdt_'.$i.'_'.$j.'_'.$k];
									if(isset($_POST['score_'.$i.'_'.$j.'_'.$k])){
										$score 	= $_POST['score_'.$i.'_'.$j.'_'.$k];
									}else{
										$score 	= "";
									}
									//echo ($k+1)."  sqtmdt_id : ".$sqtmdt_id."  smdt_id : ".$smdt_id."  score : ".$score."<br/>";
									//$this->qRange_8($sqtmdt_id, $smdt_id, $last_q_asr, $score);
									$this->qRange($flag, $sqtmdt_id, $smdt_id, $last_q_asr, $score);
								}
							}
							//echo "<br/>";
						}else if($typeSub == 4){
							//echo "______Text";
							//echo "<br/>";
							//echo "________จำนวนข้อ ".$_POST['sec_'.$i.'sub_'.$j];
							//echo "<br/>";
							for($k=0; $k<$_POST['sec_'.$i.'sub_'.$j];$k++){
								if(isset($_POST['sqtmdt_'.$i.'_'.$j.'_'.$k])){
									$sqtmdt_id 	= $_POST['sqtmdt_'.$i.'_'.$j.'_'.$k];
									$smdt_id  	= $_POST['smdt_'.$i.'_'.$j.'_'.$k];
									if(isset($_POST['score_'.$i.'_'.$j.'_'.$k])){
										$score 	= $_POST['score_'.$i.'_'.$j.'_'.$k];
									}else{
										$score 	= "";
									}
									//echo ($k+1)."  sqtmdt_id : ".$sqtmdt_id."  smdt_id : ".$smdt_id."  score : ".$score."<br/>";

									$this->qText($flag, $sqtmdt_id, $smdt_id, $last_q_asr, $score);
								}
							}
							//echo "<br/>";
						}
					}
				}
				//echo "<br/>"."<hr/>"."<br/>";
			}
			redirect('/coop/c_assessment_supervisor/', 'refresh');
		}else if($flag == 3){
			$this->list3->asr_dfp_id 	= $asr_dfp_id;
			$this->list3->asr_cur_id 	= $asr_cur_id;
			$this->list3->asr_co_id 	= $asr_co_id;
			$this->list3->asr_tt_id 	= $asr_tt_id;
			$this->list3->asr_prs_id 	= $asr_prs_id;
			$this->list3->asr_ssm_sy_id = $asr_ssm_sy_id;
			$this->list3->asr_mep_id 	= $asr_mep_id;
			$this->list3->asr_sep_id 	= $asr_sep_id;
			$this->list3->asr_std_id 	= $asr_std_id;
			$this->list3->asr_ag_id 	= $asr_ag_id;
			$this->list3->asr_crs_id 	= $asr_crs_id;
			$this->list3->insertAsr();

			$last_q_asr = $this->list3->last_insert_id;

			$numOfSec = $_POST['numOfSec'];
			//echo $numOfSec."<br/>";
			for($i=0; $i<$numOfSec; $i++){
				//echo "ส่วนที่ ".($i+1);
				//echo "<br/>";
				$numSubOfSec = $_POST['numSubOfSec_'.$i];
				//echo $numSubOfSec."<br/>";
				for($j=0; $j< $numSubOfSec; $j++){
					//echo "___สับส่วนที่ ".($j+1);
					//echo "<br/>";
					if(isset($_POST['sec_'.$i.'sub_'.$j])){
						$typeSub = $_POST['sec_'.$i.'sub_'.$j.'typeSub_'.$j];
						if($typeSub == 1){//radio
							//echo "______Radio";
							//echo "<br/>";
							//echo "________จำนวนข้อ ".$_POST['sec_'.$i.'sub_'.$j];
							//echo "<br/>";
							for($k=0; $k<$_POST['sec_'.$i.'sub_'.$j];$k++){
								if(isset($_POST['score_'.$i.'_'.$j.'_'.$k])){
									$sqtmdt_id 	= $_POST['sqtmdt_'.$i.'_'.$j.'_'.$k];
									$smdt_id  	= $_POST['smdt_'.$i.'_'.$j.'_'.$k];
									$score 		= $_POST['score_'.$i.'_'.$j.'_'.$k];
									//echo ($k+1)."  sqtmdt_id : ".$sqtmdt_id."  smdt_id : ".$smdt_id."  score : ".$score."<br/>";

									//$this->qRadio_3($sqtmdt_id, $smdt_id, $last_q_asr, $score);
									$this->qRadio($flag, $sqtmdt_id, $smdt_id, $last_q_asr, $score);
								}else{
									if(isset($_POST['sqtmdt_'.$i.'_'.$j.'_'.$k])){
										$sqtmdt_id 	= $_POST['sqtmdt_'.$i.'_'.$j.'_'.$k];
										$smdt_id  	= $_POST['smdt_'.$i.'_'.$j.'_'.$k];
										//echo ($k+1)."  sqtmdt_id : ".$sqtmdt_id."  smdt_id : ".$smdt_id."  score : --"."<br/>";
									}
								}
							}
							//echo "<br/>";
						}else if($typeSub == 2){//checkbox
							//echo "______Checkbox";
							//echo "<br/>";
							//echo "________จำนวนข้อ ".$_POST['sec_'.$i.'sub_'.$j];
							//echo "<br/>";
							for($k=0; $k<$_POST['sec_'.$i.'sub_'.$j];$k++){
								if(isset($_POST['score_'.$i.'_'.$j.'_'.$k])){
									$sqtmdt_id 	= $_POST['sqtmdt_'.$i.'_'.$j.'_'.$k];
									$smdt_id  	= $_POST['smdt_'.$i.'_'.$j.'_'.$k];
									$score = $_POST['score_'.$i.'_'.$j.'_'.$k];
									for($l=0; $l < count($score); $l++){
									    //echo ($k+1)."  sqtmdt_id : ".$sqtmdt_id."  smdt_id : ".$smdt_id."  score : ".$score[$l]."<br/>";
									    //$this->qCheckbox_3($sqtmdt_id, $smdt_id, $last_q_asr, $score[$l]);
									    $this->qCheckbox($flag, $sqtmdt_id, $smdt_id, $last_q_asr, $score[$l]);
									}
									//echo "<br/>";
								}
							}
							//echo "<br/>";
						}else if($typeSub == 3){//range
							//echo "______Range";
							//echo "<br/>";
							//echo "________จำนวนข้อ ".$_POST['sec_'.$i.'sub_'.$j];
							//echo "<br/>";
							for($k=0; $k<$_POST['sec_'.$i.'sub_'.$j];$k++){
								if(isset($_POST['sqtmdt_'.$i.'_'.$j.'_'.$k])){
									$sqtmdt_id 	= $_POST['sqtmdt_'.$i.'_'.$j.'_'.$k];
									$smdt_id  	= $_POST['smdt_'.$i.'_'.$j.'_'.$k];
									if(isset($_POST['score_'.$i.'_'.$j.'_'.$k])){
										$score 	= $_POST['score_'.$i.'_'.$j.'_'.$k];
									}else{
										$score 	= "";
									}
									//echo ($k+1)."  sqtmdt_id : ".$sqtmdt_id."  smdt_id : ".$smdt_id."  score : ".$score."<br/>";
									//$this->qRange_3($sqtmdt_id, $smdt_id, $last_q_asr, $score);
									$this->qRange($flag, $sqtmdt_id, $smdt_id, $last_q_asr, $score);
								}
							}
							//echo "<br/>";
						}else if($typeSub == 4){//text
							//echo "______Text";
							//echo "<br/>";
							//echo "________จำนวนข้อ ".$_POST['sec_'.$i.'sub_'.$j];
							//echo "<br/>";
							for($k=0; $k<$_POST['sec_'.$i.'sub_'.$j];$k++){
								if(isset($_POST['sqtmdt_'.$i.'_'.$j.'_'.$k])){
									$sqtmdt_id 	= $_POST['sqtmdt_'.$i.'_'.$j.'_'.$k];
									$smdt_id  	= $_POST['smdt_'.$i.'_'.$j.'_'.$k];
									if(isset($_POST['score_'.$i.'_'.$j.'_'.$k])){
										$score 	= $_POST['score_'.$i.'_'.$j.'_'.$k];
									}else{
										$score 	= "";
									}
									//echo ($k+1)."  sqtmdt_id : ".$sqtmdt_id."  smdt_id : ".$smdt_id."  score : ".$score."<br/>";

									$this->qText($flag, $sqtmdt_id, $smdt_id, $last_q_asr, $score);
								}
							}
							//echo "<br/>";
						}
					}
				}
				//echo "<br/>"."<hr/>"."<br/>";
			}
			redirect('/coop/c_assessment_supervisor/', 'refresh');
		}else if($flag == 2){
			$this->list2->asr_dfp_id 	= $asr_dfp_id;
			$this->list2->asr_cur_id 	= $asr_cur_id;
			$this->list2->asr_co_id 	= $asr_co_id;
			$this->list2->asr_tt_id 	= $asr_tt_id;
			$this->list2->asr_prs_id 	= $asr_prs_id;
			$this->list2->asr_ssm_sy_id = $asr_ssm_sy_id;
			$this->list2->asr_mep_id 	= $asr_mep_id;
			$this->list2->asr_sep_id 	= $asr_sep_id;
			$this->list2->asr_std_id 	= $asr_std_id;
			$this->list2->asr_ag_id 	= $asr_ag_id;
			$this->list2->asr_crs_id 	= $asr_crs_id;
			$this->list2->insertAsr();

			$last_q_asr = $this->list2->last_insert_id;

			$numOfSec = $_POST['numOfSec'];
			//echo $numOfSec."<br/>";
			for($i=0; $i<$numOfSec; $i++){
				//echo "ส่วนที่ ".($i+1);
				//echo "<br/>";
				$numSubOfSec = $_POST['numSubOfSec_'.$i];
				//echo $numSubOfSec."<br/>";
				for($j=0; $j< $numSubOfSec; $j++){
					//echo "___สับส่วนที่ ".($j+1);
					//echo "<br/>";
					if(isset($_POST['sec_'.$i.'sub_'.$j])){
						$typeSub = $_POST['sec_'.$i.'sub_'.$j.'typeSub_'.$j];
						if($typeSub == 1){
							//echo "______Radio";
							//echo "<br/>";
							//echo "________จำนวนข้อ ".$_POST['sec_'.$i.'sub_'.$j];
							//echo "<br/>";
							for($k=0; $k<$_POST['sec_'.$i.'sub_'.$j];$k++){
								if(isset($_POST['score_'.$i.'_'.$j.'_'.$k])){
									$sqtmdt_id 	= $_POST['sqtmdt_'.$i.'_'.$j.'_'.$k];
									$smdt_id  	= $_POST['smdt_'.$i.'_'.$j.'_'.$k];
									$score 		= $_POST['score_'.$i.'_'.$j.'_'.$k];
									//echo ($k+1)."  sqtmdt_id : ".$sqtmdt_id."  smdt_id : ".$smdt_id."  score : ".$score."<br/>";

									//$this->qRadio_2($sqtmdt_id, $smdt_id, $last_q_asr, $score);
									$this->qRadio($flag, $sqtmdt_id, $smdt_id, $last_q_asr, $score);
								}else{
									if(isset($_POST['sqtmdt_'.$i.'_'.$j.'_'.$k])){
										$sqtmdt_id 	= $_POST['sqtmdt_'.$i.'_'.$j.'_'.$k];
										$smdt_id  	= $_POST['smdt_'.$i.'_'.$j.'_'.$k];
										//echo ($k+1)."  sqtmdt_id : ".$sqtmdt_id."  smdt_id : ".$smdt_id."  score : --"."<br/>";
									}
								}
							}
							//echo "<br/>";
						}else if($typeSub == 2){
							//echo "______Checkbox";
							//echo "<br/>";
							//echo "________จำนวนข้อ ".$_POST['sec_'.$i.'sub_'.$j];
							//echo "<br/>";
							for($k=0; $k<$_POST['sec_'.$i.'sub_'.$j];$k++){
								if(isset($_POST['score_'.$i.'_'.$j.'_'.$k])){
									$sqtmdt_id 	= $_POST['sqtmdt_'.$i.'_'.$j.'_'.$k];
									$smdt_id  	= $_POST['smdt_'.$i.'_'.$j.'_'.$k];
									$score = $_POST['score_'.$i.'_'.$j.'_'.$k];
									for($l=0; $l < count($score); $l++){
									    //echo ($k+1)."  sqtmdt_id : ".$sqtmdt_id."  smdt_id : ".$smdt_id."  score : ".$score[$l]."<br/>";
									    //$this->qCheckbox_2($sqtmdt_id, $smdt_id, $last_q_asr, $score[$l]);
									    $this->qCheckbox($flag, $sqtmdt_id, $smdt_id, $last_q_asr, $score[$l]);
									}
									//echo "<br/>";
								}
							}
							//echo "<br/>";
						}else if($typeSub == 3){
							//echo "______Range";
							//echo "<br/>";
							//echo "________จำนวนข้อ ".$_POST['sec_'.$i.'sub_'.$j];
							//echo "<br/>";
							for($k=0; $k<$_POST['sec_'.$i.'sub_'.$j];$k++){
								if(isset($_POST['sqtmdt_'.$i.'_'.$j.'_'.$k])){
									$sqtmdt_id 	= $_POST['sqtmdt_'.$i.'_'.$j.'_'.$k];
									$smdt_id  	= $_POST['smdt_'.$i.'_'.$j.'_'.$k];
									if(isset($_POST['score_'.$i.'_'.$j.'_'.$k])){
										$score 	= $_POST['score_'.$i.'_'.$j.'_'.$k];
									}else{
										$score 	= "";
									}
									//echo ($k+1)."  sqtmdt_id : ".$sqtmdt_id."  smdt_id : ".$smdt_id."  score : ".$score."<br/>";
									//$this->qRange_2($sqtmdt_id, $smdt_id, $last_q_asr, $score);
									$this->qRange($flag, $sqtmdt_id, $smdt_id, $last_q_asr, $score);
								}
							}
							//echo "<br/>";
						}else if($typeSub == 4){
							//echo "______Text";
							//echo "<br/>";
							//echo "________จำนวนข้อ ".$_POST['sec_'.$i.'sub_'.$j];
							//echo "<br/>";
							for($k=0; $k<$_POST['sec_'.$i.'sub_'.$j];$k++){
								if(isset($_POST['sqtmdt_'.$i.'_'.$j.'_'.$k])){
									$sqtmdt_id 	= $_POST['sqtmdt_'.$i.'_'.$j.'_'.$k];
									$smdt_id  	= $_POST['smdt_'.$i.'_'.$j.'_'.$k];
									if(isset($_POST['score_'.$i.'_'.$j.'_'.$k])){
										$score 	= $_POST['score_'.$i.'_'.$j.'_'.$k];
									}else{
										$score 	= "";
									}
									//echo ($k+1)."  sqtmdt_id : ".$sqtmdt_id."  smdt_id : ".$smdt_id."  score : ".$score."<br/>";

									$this->qText($flag, $sqtmdt_id, $smdt_id, $last_q_asr, $score);
								}
							}
							//echo "<br/>";
						}
					}
				}
				//echo "<br/>"."<hr/>"."<br/>";
			}
			redirect('coop/c_assessment_supervisor', 'refresh');
		}else if($flag == 7){
			$this->list7->asr_dfp_id 	= $asr_dfp_id;
			$this->list7->asr_cur_id 	= $asr_cur_id;
			$this->list7->asr_co_id 	= $asr_co_id;
			$this->list7->asr_tt_id 	= $asr_tt_id;
			$this->list7->asr_prs_id 	= $asr_prs_id;
			$this->list7->asr_ssm_sy_id = $asr_ssm_sy_id;
			$this->list7->asr_mep_id 	= $asr_mep_id;
			$this->list7->asr_sep_id 	= $asr_sep_id;
			$this->list7->asr_std_id 	= $asr_std_id;
			$this->list7->asr_ag_id 	= $asr_ag_id;
			$this->list7->asr_crs_id 	= $asr_crs_id;
			$this->list7->insertAsr();

			$last_q_asr = $this->list7->last_insert_id;

			$numOfSec = $_POST['numOfSec'];
			//echo $numOfSec."<br/>";
			for($i=0; $i<$numOfSec; $i++){
				//echo "ส่วนที่ ".($i+1);
				//echo "<br/>";
				$numSubOfSec = $_POST['numSubOfSec_'.$i];
				//echo $numSubOfSec."<br/>";
				for($j=0; $j< $numSubOfSec; $j++){
					//echo "___สับส่วนที่ ".($j+1);
					//echo "<br/>";
					if(isset($_POST['sec_'.$i.'sub_'.$j])){
						$typeSub = $_POST['sec_'.$i.'sub_'.$j.'typeSub_'.$j];
						if($typeSub == 1){
							//echo "______Radio";
							//echo "<br/>";
							//echo "________จำนวนข้อ ".$_POST['sec_'.$i.'sub_'.$j];
							//echo "<br/>";
							for($k=0; $k<$_POST['sec_'.$i.'sub_'.$j];$k++){
								if(isset($_POST['score_'.$i.'_'.$j.'_'.$k])){
									$sqtmdt_id 	= $_POST['sqtmdt_'.$i.'_'.$j.'_'.$k];
									$smdt_id  	= $_POST['smdt_'.$i.'_'.$j.'_'.$k];
									$score 		= $_POST['score_'.$i.'_'.$j.'_'.$k];
									//echo ($k+1)."  sqtmdt_id : ".$sqtmdt_id."  smdt_id : ".$smdt_id."  score : ".$score."<br/>";

									//$this->qRadio_7($sqtmdt_id, $smdt_id, $last_q_asr, $score);
									$this->qRadio($flag, $sqtmdt_id, $smdt_id, $last_q_asr, $score);
								}else{
									if(isset($_POST['sqtmdt_'.$i.'_'.$j.'_'.$k])){
										$sqtmdt_id 	= $_POST['sqtmdt_'.$i.'_'.$j.'_'.$k];
										$smdt_id  	= $_POST['smdt_'.$i.'_'.$j.'_'.$k];
										//echo ($k+1)."  sqtmdt_id : ".$sqtmdt_id."  smdt_id : ".$smdt_id."  score : --"."<br/>";
									}
								}
							}
							//echo "<br/>";
						}else if($typeSub == 2){
							//echo "______Checkbox";
							//echo "<br/>";
							//echo "________จำนวนข้อ ".$_POST['sec_'.$i.'sub_'.$j];
							//echo "<br/>";
							for($k=0; $k<$_POST['sec_'.$i.'sub_'.$j];$k++){
								if(isset($_POST['score_'.$i.'_'.$j.'_'.$k])){
									$sqtmdt_id 	= $_POST['sqtmdt_'.$i.'_'.$j.'_'.$k];
									$smdt_id  	= $_POST['smdt_'.$i.'_'.$j.'_'.$k];
									$score = $_POST['score_'.$i.'_'.$j.'_'.$k];
									for($l=0; $l < count($score); $l++){
									    //echo ($k+1)."  sqtmdt_id : ".$sqtmdt_id."  smdt_id : ".$smdt_id."  score : ".$score[$l]."<br/>";
									    //$this->qCheckbox_7($sqtmdt_id, $smdt_id, $last_q_asr, $score[$l]);
									    $this->qCheckbox($flag, $sqtmdt_id, $smdt_id, $last_q_asr, $score[$l]);
									}
									//echo "<br/>";
								}
							}
							//echo "<br/>";
						}else if($typeSub == 3){
							//echo "______Range";
							//echo "<br/>";
							//echo "________จำนวนข้อ ".$_POST['sec_'.$i.'sub_'.$j];
							//echo "<br/>";
							for($k=0; $k<$_POST['sec_'.$i.'sub_'.$j];$k++){
								if(isset($_POST['sqtmdt_'.$i.'_'.$j.'_'.$k])){
									$sqtmdt_id 	= $_POST['sqtmdt_'.$i.'_'.$j.'_'.$k];
									$smdt_id  	= $_POST['smdt_'.$i.'_'.$j.'_'.$k];
									if(isset($_POST['score_'.$i.'_'.$j.'_'.$k])){
										$score 	= $_POST['score_'.$i.'_'.$j.'_'.$k];
									}else{
										$score 	= "";
									}
									//echo ($k+1)."  sqtmdt_id : ".$sqtmdt_id."  smdt_id : ".$smdt_id."  score : ".$score."<br/>";
									//$this->qRange_7($sqtmdt_id, $smdt_id, $last_q_asr, $score);
									$this->qRange($flag, $sqtmdt_id, $smdt_id, $last_q_asr, $score);
								}
							}
							//echo "<br/>";
						}else if($typeSub == 4){
							//echo "______Text";
							//echo "<br/>";
							//echo "________จำนวนข้อ ".$_POST['sec_'.$i.'sub_'.$j];
							//echo "<br/>";
							for($k=0; $k<$_POST['sec_'.$i.'sub_'.$j];$k++){
								if(isset($_POST['sqtmdt_'.$i.'_'.$j.'_'.$k])){
									$sqtmdt_id 	= $_POST['sqtmdt_'.$i.'_'.$j.'_'.$k];
									$smdt_id  	= $_POST['smdt_'.$i.'_'.$j.'_'.$k];
									if(isset($_POST['score_'.$i.'_'.$j.'_'.$k])){
										$score 	= $_POST['score_'.$i.'_'.$j.'_'.$k];
									}else{
										$score 	= "";
									}
									//echo ($k+1)."  sqtmdt_id : ".$sqtmdt_id."  smdt_id : ".$smdt_id."  score : ".$score."<br/>";

									$this->qText($flag, $sqtmdt_id, $smdt_id, $last_q_asr, $score);
								}
							}
							//echo "<br/>";
						}
					}
				}
				//echo "<br/>"."<hr/>"."<br/>";
			}
			redirect('/coop/c_assessment_supervisor/', 'refresh');
		}else if($flag == 9){
			$this->list9->asr_dfp_id 	= $asr_dfp_id;
			$this->list9->asr_cur_id 	= $asr_cur_id;
			$this->list9->asr_co_id 	= $asr_co_id;
			$this->list9->asr_tt_id 	= $asr_tt_id;
			$this->list9->asr_prs_id 	= $asr_prs_id;
			$this->list9->asr_ssm_sy_id = $asr_ssm_sy_id;
			$this->list9->asr_mep_id 	= $asr_mep_id;
			$this->list9->asr_sep_id 	= $asr_sep_id;
			$this->list9->asr_std_id 	= $asr_std_id;
			$this->list9->asr_ag_id 	= $asr_ag_id;
			$this->list9->asr_crs_id 	= $asr_crs_id;
			$this->list9->insertAsr();

			$last_q_asr = $this->list9->last_insert_id;

			$numOfSec = $_POST['numOfSec'];
			//echo $numOfSec."<br/>";
			for($i=0; $i<$numOfSec; $i++){
				//echo "ส่วนที่ ".($i+1);
				//echo "<br/>";
				$numSubOfSec = $_POST['numSubOfSec_'.$i];
				//echo $numSubOfSec."<br/>";
				for($j=0; $j< $numSubOfSec; $j++){
					//echo "___สับส่วนที่ ".($j+1);
					//echo "<br/>";
					if(isset($_POST['sec_'.$i.'sub_'.$j])){
						$typeSub = $_POST['sec_'.$i.'sub_'.$j.'typeSub_'.$j];
						if($typeSub == 1){
							//echo "______Radio";
							//echo "<br/>";
							//echo "________จำนวนข้อ ".$_POST['sec_'.$i.'sub_'.$j];
							//echo "<br/>";
							for($k=0; $k<$_POST['sec_'.$i.'sub_'.$j];$k++){
								if(isset($_POST['score_'.$i.'_'.$j.'_'.$k])){
									$sqtmdt_id 	= $_POST['sqtmdt_'.$i.'_'.$j.'_'.$k];
									$smdt_id  	= $_POST['smdt_'.$i.'_'.$j.'_'.$k];
									$score 		= $_POST['score_'.$i.'_'.$j.'_'.$k];
									//echo ($k+1)."  sqtmdt_id : ".$sqtmdt_id."  smdt_id : ".$smdt_id."  score : ".$score."<br/>";

									//$this->qRadio_9($sqtmdt_id, $smdt_id, $last_q_asr, $score);
									$this->qRadio($flag, $sqtmdt_id, $smdt_id, $last_q_asr, $score);

								}else{
									if(isset($_POST['sqtmdt_'.$i.'_'.$j.'_'.$k])){
										$sqtmdt_id 	= $_POST['sqtmdt_'.$i.'_'.$j.'_'.$k];
										$smdt_id  	= $_POST['smdt_'.$i.'_'.$j.'_'.$k];
										//echo ($k+1)."  sqtmdt_id : ".$sqtmdt_id."  smdt_id : ".$smdt_id."  score : --"."<br/>";
									}
								}
							}
							//echo "<br/>";
						}else if($typeSub == 2){
							//echo "______Checkbox";
							//echo "<br/>";
							//echo "________จำนวนข้อ ".$_POST['sec_'.$i.'sub_'.$j];
							//echo "<br/>";
							for($k=0; $k<$_POST['sec_'.$i.'sub_'.$j];$k++){
								if(isset($_POST['score_'.$i.'_'.$j.'_'.$k])){
									$sqtmdt_id 	= $_POST['sqtmdt_'.$i.'_'.$j.'_'.$k];
									$smdt_id  	= $_POST['smdt_'.$i.'_'.$j.'_'.$k];
									$score = $_POST['score_'.$i.'_'.$j.'_'.$k];
									for($l=0; $l < count($score); $l++){
									    //echo ($k+1)."  sqtmdt_id : ".$sqtmdt_id."  smdt_id : ".$smdt_id."  score : ".$score[$l]."<br/>";
									   // $this->qCheckbox_9($sqtmdt_id, $smdt_id, $last_q_asr, $score[$l]);
									    $this->qCheckbox($flag, $sqtmdt_id, $smdt_id, $last_q_asr, $score[$l]);
									}
									//echo "<br/>";
								}
							}
							//echo "<br/>";
						}else if($typeSub == 3){
							//echo "______Range";
							//echo "<br/>";
							//echo "________จำนวนข้อ ".$_POST['sec_'.$i.'sub_'.$j];
							//echo "<br/>";
							for($k=0; $k<$_POST['sec_'.$i.'sub_'.$j];$k++){
								if(isset($_POST['sqtmdt_'.$i.'_'.$j.'_'.$k])){
									$sqtmdt_id 	= $_POST['sqtmdt_'.$i.'_'.$j.'_'.$k];
									$smdt_id  	= $_POST['smdt_'.$i.'_'.$j.'_'.$k];
									if(isset($_POST['score_'.$i.'_'.$j.'_'.$k])){
										$score 	= $_POST['score_'.$i.'_'.$j.'_'.$k];
									}else{
										$score 	= "";
									}
									//echo ($k+1)."  sqtmdt_id : ".$sqtmdt_id."  smdt_id : ".$smdt_id."  score : ".$score."<br/>";
									//$this->qRange_9($sqtmdt_id, $smdt_id, $last_q_asr, $score);
									$this->qRange($flag, $sqtmdt_id, $smdt_id, $last_q_asr, $score);
								}
							}
							//echo "<br/>";
						}else if($typeSub == 4){
							//echo "______Text";
							//echo "<br/>";
							//echo "________จำนวนข้อ ".$_POST['sec_'.$i.'sub_'.$j];
							//echo "<br/>";
							for($k=0; $k<$_POST['sec_'.$i.'sub_'.$j];$k++){
								if(isset($_POST['sqtmdt_'.$i.'_'.$j.'_'.$k])){
									$sqtmdt_id 	= $_POST['sqtmdt_'.$i.'_'.$j.'_'.$k];
									$smdt_id  	= $_POST['smdt_'.$i.'_'.$j.'_'.$k];
									if(isset($_POST['score_'.$i.'_'.$j.'_'.$k])){
										$score 	= $_POST['score_'.$i.'_'.$j.'_'.$k];
									}else{
										$score 	= "";
									}
									//echo ($k+1)."  sqtmdt_id : ".$sqtmdt_id."  smdt_id : ".$smdt_id."  score : ".$score."<br/>";

									$this->qText($flag, $sqtmdt_id, $smdt_id, $last_q_asr, $score);
								}
							}
							//echo "<br/>";
						}
					}
				}
				//echo "<br/>"."<hr/>"."<br/>";
			}
			redirect('/coop/c_assessment_supervisor/', 'refresh');
		}else if($flag == 5){
			$this->list5->asr_dfp_id 	= $asr_dfp_id;
			$this->list5->asr_cur_id 	= $asr_cur_id;
			$this->list5->asr_co_id 	= $asr_co_id;
			$this->list5->asr_tt_id 	= $asr_tt_id;
			$this->list5->asr_prs_id 	= $asr_prs_id;
			$this->list5->asr_ssm_sy_id = $asr_ssm_sy_id;
			$this->list5->asr_mep_id 	= $asr_mep_id;
			$this->list5->asr_sep_id 	= $asr_sep_id;
			$this->list5->asr_std_id 	= $asr_std_id;
			//$this->list5->asr_ag_id 	= $asr_ag_id;
			$this->list5->asr_crs_id 	= $asr_crs_id;
			$this->list5->insertAsr();

			$last_q_asr = $this->list5->last_insert_id;

			//echo $last_q_asr;
			$numOfSec = $_POST['numOfSec'];
			//echo $numOfSec."<br/>";
			for($i=0; $i<$numOfSec; $i++){
				//echo "ส่วนที่ ".($i+1);
				//echo "<br/>";
				$numSubOfSec = $_POST['numSubOfSec_'.$i];
				//echo $numSubOfSec."<br/>";
				for($j=0; $j< $numSubOfSec; $j++){
					//echo "___สับส่วนที่ ".($j+1);
					//echo "<br/>";
					if(isset($_POST['sec_'.$i.'sub_'.$j])){
						$typeSub = $_POST['sec_'.$i.'sub_'.$j.'typeSub_'.$j];
						if($typeSub == 1){
							//echo "______Radio";
							//echo "<br/>";
							//echo "________จำนวนข้อ ".$_POST['sec_'.$i.'sub_'.$j];
							////echo "<br/>";
							for($k=0; $k<$_POST['sec_'.$i.'sub_'.$j];$k++){
								if(isset($_POST['score_'.$i.'_'.$j.'_'.$k])){
									$sqtmdt_id 	= $_POST['sqtmdt_'.$i.'_'.$j.'_'.$k];
									$smdt_id  	= $_POST['smdt_'.$i.'_'.$j.'_'.$k];
									$score 		= $_POST['score_'.$i.'_'.$j.'_'.$k];
									//echo ($k+1)."  sqtmdt_id : ".$sqtmdt_id."  smdt_id : ".$smdt_id."  score : ".$score."<br/>";

									//$this->qRadio_6($sqtmdt_id, $smdt_id, $last_q_asr, $score);
									$this->qRadio($flag, $sqtmdt_id, $smdt_id, $last_q_asr, $score);
								}else{
									if(isset($_POST['sqtmdt_'.$i.'_'.$j.'_'.$k])){
										$sqtmdt_id 	= $_POST['sqtmdt_'.$i.'_'.$j.'_'.$k];
										$smdt_id  	= $_POST['smdt_'.$i.'_'.$j.'_'.$k];
										//echo ($k+1)."  sqtmdt_id : ".$sqtmdt_id."  smdt_id : ".$smdt_id."  score : --"."<br/>";
									}
								}
							}
							//echo "<br/>";
						}else if($typeSub == 2){
							//echo "______Checkbox";
							//echo "<br/>";
							//echo "________จำนวนข้อ ".$_POST['sec_'.$i.'sub_'.$j];
							//echo "<br/>";
							for($k=0; $k<$_POST['sec_'.$i.'sub_'.$j];$k++){
								if(isset($_POST['score_'.$i.'_'.$j.'_'.$k])){
									$sqtmdt_id 	= $_POST['sqtmdt_'.$i.'_'.$j.'_'.$k];
									$smdt_id  	= $_POST['smdt_'.$i.'_'.$j.'_'.$k];
									$score = $_POST['score_'.$i.'_'.$j.'_'.$k];
									for($l=0; $l < count($score); $l++){
									    //echo ($k+1)."  sqtmdt_id : ".$sqtmdt_id."  smdt_id : ".$smdt_id."  score : ".$score[$l]."<br/>";
									    //$this->qCheckbox_6($sqtmdt_id, $smdt_id, $last_q_asr, $score[$l]);

									    $this->qCheckbox($flag, $sqtmdt_id, $smdt_id, $last_q_asr, $score[$l]);
									}
									//echo "<br/>";
								}
							}
							//echo "<br/>";
						}else if($typeSub == 3){
							//echo "______Range";
							//echo "<br/>";
							//echo "________จำนวนข้อ ".$_POST['sec_'.$i.'sub_'.$j];
							//echo "<br/>";
							for($k=0; $k<$_POST['sec_'.$i.'sub_'.$j];$k++){
								if(isset($_POST['sqtmdt_'.$i.'_'.$j.'_'.$k])){
									$sqtmdt_id 	= $_POST['sqtmdt_'.$i.'_'.$j.'_'.$k];
									$smdt_id  	= $_POST['smdt_'.$i.'_'.$j.'_'.$k];
									if(isset($_POST['score_'.$i.'_'.$j.'_'.$k])){
										$score 	= $_POST['score_'.$i.'_'.$j.'_'.$k];
									}else{
										$score 	= "";
									}
									//echo ($k+1)."  sqtmdt_id : ".$sqtmdt_id."  smdt_id : ".$smdt_id."  score : ".$score."<br/>";

									//$this->qRange_6($sqtmdt_id, $smdt_id, $last_q_asr, $score);
									$this->qRange($flag, $sqtmdt_id, $smdt_id, $last_q_asr, $score);
								}
							}
							//echo "<br/>";
						}else if($typeSub == 4){
							//echo "______Text";
							//echo "<br/>";
							//echo "________จำนวนข้อ ".$_POST['sec_'.$i.'sub_'.$j];
							//echo "<br/>";
							for($k=0; $k<$_POST['sec_'.$i.'sub_'.$j];$k++){
								if(isset($_POST['sqtmdt_'.$i.'_'.$j.'_'.$k])){
									$sqtmdt_id 	= $_POST['sqtmdt_'.$i.'_'.$j.'_'.$k];
									$smdt_id  	= $_POST['smdt_'.$i.'_'.$j.'_'.$k];
									if(isset($_POST['score_'.$i.'_'.$j.'_'.$k])){
										$score 	= $_POST['score_'.$i.'_'.$j.'_'.$k];
									}else{
										$score 	= "";
									}
									//echo ($k+1)."  sqtmdt_id : ".$sqtmdt_id."  smdt_id : ".$smdt_id."  score : ".$score."<br/>";
									//$this->qText_6($sqtmdt_id, $smdt_id, $last_q_asr, $score);

									$this->qText($flag, $sqtmdt_id, $smdt_id, $last_q_asr, $score);
								}
							}
							//echo "<br/>";
						}
					}
				}
				//echo "<br/>"."<hr/>"."<br/>";
			}
			redirect('/coop/c_assessment_supervisor/', 'refresh');
		}else if($flag == 0){
			$this->list0->asr_dfp_id 	= $asr_dfp_id;
			$this->list0->asr_cur_id 	= $asr_cur_id;
			$this->list0->asr_co_id 	= $asr_co_id;
			//$this->list0->asr_tt_id 	= $asr_tt_id;
			$this->list0->asr_prs_id 	= $asr_prs_id;
			$this->list0->asr_ssm_sy_id = $asr_ssm_sy_id;
			$this->list0->asr_mep_id 	= $asr_mep_id;
			$this->list0->asr_sep_id 	= $asr_sep_id;
			$this->list0->asr_std_id 	= $asr_std_id;
			//$this->list5->asr_ag_id 	= $asr_ag_id;
			$this->list0->asr_crs_id 	= $asr_crs_id;
			$this->list0->insertAsr();

			$last_q_asr = $this->list0->last_insert_id;

			//echo $last_q_asr;
			$numOfSec = $_POST['numOfSec'];
			//echo $numOfSec."<br/>";
			for($i=0; $i<$numOfSec; $i++){
				//echo "ส่วนที่ ".($i+1);
				//echo "<br/>";
				$numSubOfSec = $_POST['numSubOfSec_'.$i];
				//echo $numSubOfSec."<br/>";
				for($j=0; $j< $numSubOfSec; $j++){
					//echo "___สับส่วนที่ ".($j+1);
					//echo "<br/>";
					if(isset($_POST['sec_'.$i.'sub_'.$j])){
						$typeSub = $_POST['sec_'.$i.'sub_'.$j.'typeSub_'.$j];
						if($typeSub == 1){
							//echo "______Radio";
							//echo "<br/>";
							//echo "________จำนวนข้อ ".$_POST['sec_'.$i.'sub_'.$j];
							//echo "<br/>";
							for($k=0; $k<$_POST['sec_'.$i.'sub_'.$j];$k++){
								if(isset($_POST['score_'.$i.'_'.$j.'_'.$k])){
									$sqtmdt_id 	= $_POST['sqtmdt_'.$i.'_'.$j.'_'.$k];
									$smdt_id  	= $_POST['smdt_'.$i.'_'.$j.'_'.$k];
									$score 		= $_POST['score_'.$i.'_'.$j.'_'.$k];
									//echo ($k+1)."  sqtmdt_id : ".$sqtmdt_id."  smdt_id : ".$smdt_id."  score : ".$score."<br/>";

									//$this->qRadio_6($sqtmdt_id, $smdt_id, $last_q_asr, $score);
									$this->qRadio($flag, $sqtmdt_id, $smdt_id, $last_q_asr, $score);
								}else{
									if(isset($_POST['sqtmdt_'.$i.'_'.$j.'_'.$k])){
										$sqtmdt_id 	= $_POST['sqtmdt_'.$i.'_'.$j.'_'.$k];
										$smdt_id  	= $_POST['smdt_'.$i.'_'.$j.'_'.$k];
										//echo ($k+1)."  sqtmdt_id : ".$sqtmdt_id."  smdt_id : ".$smdt_id."  score : --"."<br/>";
									}
								}
							}
							//echo "<br/>";
						}else if($typeSub == 2){
							//echo "______Checkbox";
							//echo "<br/>";
							//echo "________จำนวนข้อ ".$_POST['sec_'.$i.'sub_'.$j];
							//echo "<br/>";
							for($k=0; $k<$_POST['sec_'.$i.'sub_'.$j];$k++){
								if(isset($_POST['score_'.$i.'_'.$j.'_'.$k])){
									$sqtmdt_id 	= $_POST['sqtmdt_'.$i.'_'.$j.'_'.$k];
									$smdt_id  	= $_POST['smdt_'.$i.'_'.$j.'_'.$k];
									$score = $_POST['score_'.$i.'_'.$j.'_'.$k];
									for($l=0; $l < count($score); $l++){
									    //echo ($k+1)."  sqtmdt_id : ".$sqtmdt_id."  smdt_id : ".$smdt_id."  score : ".$score[$l]."<br/>";
									    //$this->qCheckbox_6($sqtmdt_id, $smdt_id, $last_q_asr, $score[$l]);

									    $this->qCheckbox($flag, $sqtmdt_id, $smdt_id, $last_q_asr, $score[$l]);
									}
									//echo "<br/>";
								}
							}
							//echo "<br/>";
						}else if($typeSub == 3){
							//echo "______Range";
							//echo "<br/>";
							//echo "________จำนวนข้อ ".$_POST['sec_'.$i.'sub_'.$j];
							//echo "<br/>";
							for($k=0; $k<$_POST['sec_'.$i.'sub_'.$j];$k++){
								if(isset($_POST['sqtmdt_'.$i.'_'.$j.'_'.$k])){
									$sqtmdt_id 	= $_POST['sqtmdt_'.$i.'_'.$j.'_'.$k];
									$smdt_id  	= $_POST['smdt_'.$i.'_'.$j.'_'.$k];
									if(isset($_POST['score_'.$i.'_'.$j.'_'.$k])){
										$score 	= $_POST['score_'.$i.'_'.$j.'_'.$k];
									}else{
										$score 	= "";
									}
									//echo ($k+1)."  sqtmdt_id : ".$sqtmdt_id."  smdt_id : ".$smdt_id."  score : ".$score."<br/>";

									//$this->qRange_6($sqtmdt_id, $smdt_id, $last_q_asr, $score);
									$this->qRange($flag, $sqtmdt_id, $smdt_id, $last_q_asr, $score);
								}
							}
							//echo "<br/>";
						}else if($typeSub == 4){
							//echo "______Text";
							//echo "<br/>";
							//echo "________จำนวนข้อ ".$_POST['sec_'.$i.'sub_'.$j];
							//echo "<br/>";
							for($k=0; $k<$_POST['sec_'.$i.'sub_'.$j];$k++){
								if(isset($_POST['sqtmdt_'.$i.'_'.$j.'_'.$k])){
									$sqtmdt_id 	= $_POST['sqtmdt_'.$i.'_'.$j.'_'.$k];
									$smdt_id  	= $_POST['smdt_'.$i.'_'.$j.'_'.$k];
									if(isset($_POST['score_'.$i.'_'.$j.'_'.$k])){
										$score 	= $_POST['score_'.$i.'_'.$j.'_'.$k];
									}else{
										$score 	= "";
									}
									//echo ($k+1)."  sqtmdt_id : ".$sqtmdt_id."  smdt_id : ".$smdt_id."  score : ".$score."<br/>";
									//$this->qText_6($sqtmdt_id, $smdt_id, $last_q_asr, $score);

									$this->qText($flag, $sqtmdt_id, $smdt_id, $last_q_asr, $score);
								}
							}
							//echo "<br/>";
						}
					}
				}
				//echo "<br/>"."<hr/>"."<br/>";
			}
			redirect('/coop/c_assessment_supervisor', 'refresh');
		}

	}


	public function qRadio($flag, $rs_sqtmdt_id, $rs_smdt_id, $rs_asr_id, $rs_result){
		if($flag == 6){
			$this->list6->rs_sqtmdt_id 	= $rs_sqtmdt_id;
			$this->list6->rs_smdt_id 	= $rs_smdt_id;
			$this->list6->rs_asr_id 	= $rs_asr_id;
			$this->list6->rs_result 	= $rs_result;
			//$this->list6->rs_dfp_id 	= $rs_dfp_id;
			$this->list6->insertRadio();
		}else if($flag == 8){
			$this->list8->rs_sqtmdt_id 	= $rs_sqtmdt_id;
			$this->list8->rs_smdt_id 	= $rs_smdt_id;
			$this->list8->rs_asr_id 	= $rs_asr_id;
			$this->list8->rs_result 	= $rs_result;
			//$this->list8->rs_dfp_id 	= $rs_dfp_id;
			$this->list8->insertRadio();
		}else if($flag == 2){
			$this->list2->rs_sqtmdt_id 	= $rs_sqtmdt_id;
			$this->list2->rs_smdt_id 	= $rs_smdt_id;
			$this->list2->rs_asr_id 	= $rs_asr_id;
			$this->list2->rs_result 	= $rs_result;
			//$this->list2->rs_dfp_id 	= $rs_dfp_id;
			$this->list2->insertRadio();
		}else if($flag == 3){
			$this->list3->rs_sqtmdt_id 	= $rs_sqtmdt_id;
			$this->list3->rs_smdt_id 	= $rs_smdt_id;
			$this->list3->rs_asr_id 	= $rs_asr_id;
			$this->list3->rs_result 	= $rs_result;
			//this->list3->rs_dfp_id 	= $rs_dfp_id;
			$this->list3->insertRadio();
		}else if($flag == 7){
			$this->list7->rs_sqtmdt_id 	= $rs_sqtmdt_id;
			$this->list7->rs_smdt_id 	= $rs_smdt_id;
			$this->list7->rs_asr_id 	= $rs_asr_id;
			$this->list7->rs_result 	= $rs_result;
			//$this->list7->rs_dfp_id 	= $rs_dfp_id;
			$this->list7->insertRadio();
		}else if($flag == 9){
			$this->list9->rs_sqtmdt_id 	= $rs_sqtmdt_id;
			$this->list9->rs_smdt_id 	= $rs_smdt_id;
			$this->list9->rs_asr_id 	= $rs_asr_id;
			$this->list9->rs_result 	= $rs_result;
			//$this->list9->rs_dfp_id 	= $rs_dfp_id;
			$this->list9->insertRadio();
		}else if($flag == 5){
			$this->list5->rs_sqtmdt_id 	= $rs_sqtmdt_id;
			$this->list5->rs_smdt_id 	= $rs_smdt_id;
			$this->list5->rs_asr_id 	= $rs_asr_id;
			$this->list5->rs_result 	= $rs_result;
			//$this->list9->rs_dfp_id 	= $rs_dfp_id;
			$this->list5->insertRadio();
		}else if($flag == 0){
			$this->list0->rs_sqtmdt_id 	= $rs_sqtmdt_id;
			$this->list0->rs_smdt_id 	= $rs_smdt_id;
			$this->list0->rs_asr_id 	= $rs_asr_id;
			$this->list0->rs_result 	= $rs_result;
			//$this->list9->rs_dfp_id 	= $rs_dfp_id;
			$this->list0->insertRadio();
		}

	}

	public function qRange($flag, $rs_sqtmdt_id, $rs_smdt_id, $rs_asr_id, $rs_result){
		if($flag == 6){
			$this->list6->rs_sqtmdt_id 	= $rs_sqtmdt_id;
			$this->list6->rs_smdt_id 	= $rs_smdt_id;
			$this->list6->rs_asr_id 	= $rs_asr_id;
			$this->list6->rs_result 	= $rs_result;
			//$this->list6->rs_dfp_id 	= $rs_dfp_id;
			$this->list6->insertRange();
		}else if($flag == 8){
			$this->list8->rs_sqtmdt_id 	= $rs_sqtmdt_id;
			$this->list8->rs_smdt_id 	= $rs_smdt_id;
			$this->list8->rs_asr_id 	= $rs_asr_id;
			$this->list8->rs_result 	= $rs_result;
			//$this->list8->rs_dfp_id 	= $rs_dfp_id;
			$this->list8->insertRange();
		}else if($flag == 2){
			$this->list2->rs_sqtmdt_id 	= $rs_sqtmdt_id;
			$this->list2->rs_smdt_id 	= $rs_smdt_id;
			$this->list2->rs_asr_id 	= $rs_asr_id;
			$this->list2->rs_result 	= $rs_result;
			//$this->list2->rs_dfp_id 	= $rs_dfp_id;
			$this->list2->insertRange();
		}else if($flag == 3){
			$this->list3->rs_sqtmdt_id 	= $rs_sqtmdt_id;
			$this->list3->rs_smdt_id 	= $rs_smdt_id;
			$this->list3->rs_asr_id 	= $rs_asr_id;
			$this->list3->rs_result 	= $rs_result;
			//$this->list3->rs_dfp_id 	= $rs_dfp_id;
			$this->list3->insertRange();
		}else if($flag == 7){
			$this->list7->rs_sqtmdt_id 	= $rs_sqtmdt_id;
			$this->list7->rs_smdt_id 	= $rs_smdt_id;
			$this->list7->rs_asr_id 	= $rs_asr_id;
			$this->list7->rs_result 	= $rs_result;
			//$this->list7->rs_dfp_id 	= $rs_dfp_id;
			$this->list7->insertRange();
		}else if($flag == 9){
			$this->list9->rs_sqtmdt_id 	= $rs_sqtmdt_id;
			$this->list9->rs_smdt_id 	= $rs_smdt_id;
			$this->list9->rs_asr_id 	= $rs_asr_id;
			$this->list9->rs_result 	= $rs_result;
			//$this->list9->rs_dfp_id 	= $rs_dfp_id;
			$this->list9->insertRange();
		}else if($flag == 5){
			$this->list5->rs_sqtmdt_id 	= $rs_sqtmdt_id;
			$this->list5->rs_smdt_id 	= $rs_smdt_id;
			$this->list5->rs_asr_id 	= $rs_asr_id;
			$this->list5->rs_result 	= $rs_result;
			//$this->list9->rs_dfp_id 	= $rs_dfp_id;
			$this->list5->insertRange();
		}else if($flag == 0){
			$this->list0->rs_sqtmdt_id 	= $rs_sqtmdt_id;
			$this->list0->rs_smdt_id 	= $rs_smdt_id;
			$this->list0->rs_asr_id 	= $rs_asr_id;
			$this->list0->rs_result 	= $rs_result;
			//$this->list9->rs_dfp_id 	= $rs_dfp_id;
			$this->list0->insertRange();
		}
	}


	public function qText($flag, $rs_sqtmdt_id, $rs_smdt_id, $rs_asr_id, $rs_result){
		if($flag == 6){
			$this->list6->rs_sqtmdt_id 	= $rs_sqtmdt_id;
			$this->list6->rs_smdt_id 	= $rs_smdt_id;
			$this->list6->rs_asr_id 	= $rs_asr_id;
			$this->list6->rs_result 	= $rs_result;
			//$this->list6->rs_dfp_id 	= $rs_dfp_id;
			$this->list6->insertText();
		}else if($flag == 8){
			$this->list8->rs_sqtmdt_id 	= $rs_sqtmdt_id;
			$this->list8->rs_smdt_id 	= $rs_smdt_id;
			$this->list8->rs_asr_id 	= $rs_asr_id;
			$this->list8->rs_result 	= $rs_result;
			//$this->list8->rs_dfp_id 	= $rs_dfp_id;
			$this->list8->insertText();
		}else if($flag == 2){
			$this->list2->rs_sqtmdt_id 	= $rs_sqtmdt_id;
			$this->list2->rs_smdt_id 	= $rs_smdt_id;
			$this->list2->rs_asr_id 	= $rs_asr_id;
			$this->list2->rs_result 	= $rs_result;
			//$this->list2->rs_dfp_id 	= $rs_dfp_id;
			$this->list2->insertText();
		}else if($flag == 3){
			$this->list3->rs_sqtmdt_id 	= $rs_sqtmdt_id;
			$this->list3->rs_smdt_id 	= $rs_smdt_id;
			$this->list3->rs_asr_id 	= $rs_asr_id;
			$this->list3->rs_result 	= $rs_result;
			//$this->list3->rs_dfp_id 	= $rs_dfp_id;
			$this->list3->insertText();
		}else if($flag == 7){
			$this->list7->rs_sqtmdt_id 	= $rs_sqtmdt_id;
			$this->list7->rs_smdt_id 	= $rs_smdt_id;
			$this->list7->rs_asr_id 	= $rs_asr_id;
			$this->list7->rs_result 	= $rs_result;
			//$this->list7->rs_dfp_id 	= $rs_dfp_id;
			$this->list7->insertText();
		}else if($flag == 9){
			$this->list9->rs_sqtmdt_id 	= $rs_sqtmdt_id;
			$this->list9->rs_smdt_id 	= $rs_smdt_id;
			$this->list9->rs_asr_id 	= $rs_asr_id;
			$this->list9->rs_result 	= $rs_result;
			//$this->list9->rs_dfp_id 	= $rs_dfp_id;
			$this->list9->insertText();
		}else if($flag == 5){
			$this->list5->rs_sqtmdt_id 	= $rs_sqtmdt_id;
			$this->list5->rs_smdt_id 	= $rs_smdt_id;
			$this->list5->rs_asr_id 	= $rs_asr_id;
			$this->list5->rs_result 	= $rs_result;
			//$this->list9->rs_dfp_id 	= $rs_dfp_id;
			$this->list5->insertText();
		}else if($flag == 0){
			$this->list0->rs_sqtmdt_id 	= $rs_sqtmdt_id;
			$this->list0->rs_smdt_id 	= $rs_smdt_id;
			$this->list0->rs_asr_id 	= $rs_asr_id;
			$this->list0->rs_result 	= $rs_result;
			//$this->list9->rs_dfp_id 	= $rs_dfp_id;
			$this->list0->insertText();
		}
	}


	public function qCheckbox($flag, $rs_sqtmdt_id, $rs_smdt_id, $rs_asr_id, $rs_result){
		if($flag == 6){
			$this->list6->rs_sqtmdt_id 	= $rs_sqtmdt_id;
			$this->list6->rs_smdt_id 	= $rs_smdt_id;
			$this->list6->rs_asr_id 	= $rs_asr_id;
			$this->list6->rs_result 	= $rs_result;
			//$this->list6->rs_dfp_id 	= $rs_dfp_id;
			$this->list6->insertCheckbox();
		}else if($flag == 8){
			$this->list8->rs_sqtmdt_id 	= $rs_sqtmdt_id;
			$this->list8->rs_smdt_id 	= $rs_smdt_id;
			$this->list8->rs_asr_id 	= $rs_asr_id;
			$this->list8->rs_result 	= $rs_result;
			//$this->list8->rs_dfp_id 	= $rs_dfp_id;
			$this->list8->insertCheckbox();
		}else if($flag == 2){
			$this->list2->rs_sqtmdt_id 	= $rs_sqtmdt_id;
			$this->list2->rs_smdt_id 	= $rs_smdt_id;
			$this->list2->rs_asr_id 	= $rs_asr_id;
			$this->list2->rs_result 	= $rs_result;
			//$this->list2->rs_dfp_id 	= $rs_dfp_id;
			$this->list2->insertCheckbox();
		}else if($flag == 3){
			$this->list3->rs_sqtmdt_id 	= $rs_sqtmdt_id;
			$this->list3->rs_smdt_id 	= $rs_smdt_id;
			$this->list3->rs_asr_id 	= $rs_asr_id;
			$this->list3->rs_result 	= $rs_result;
			//$this->list3->rs_dfp_id 	= $rs_dfp_id;
			$this->list3->insertCheckbox();
		}else if($flag == 7){
			$this->list7->rs_sqtmdt_id 	= $rs_sqtmdt_id;
			$this->list7->rs_smdt_id 	= $rs_smdt_id;
			$this->list7->rs_asr_id 	= $rs_asr_id;
			$this->list7->rs_result 	= $rs_result;
			//$this->list7->rs_dfp_id 	= $rs_dfp_id;
			$this->list7->insertCheckbox();
		}else if($flag == 9){
			$this->list9->rs_sqtmdt_id 	= $rs_sqtmdt_id;
			$this->list9->rs_smdt_id 	= $rs_smdt_id;
			$this->list9->rs_asr_id 	= $rs_asr_id;
			$this->list9->rs_result 	= $rs_result;
			//$this->list9->rs_dfp_id 	= $rs_dfp_id;
			$this->list9->insertCheckbox();
		}else if($flag == 5){
			$this->list5->rs_sqtmdt_id 	= $rs_sqtmdt_id;
			$this->list5->rs_smdt_id 	= $rs_smdt_id;
			$this->list5->rs_asr_id 	= $rs_asr_id;
			$this->list5->rs_result 	= $rs_result;
			//$this->list9->rs_dfp_id 	= $rs_dfp_id;
			$this->list5->insertCheckbox();
		}else if($flag == 0){
			$this->list0->rs_sqtmdt_id 	= $rs_sqtmdt_id;
			$this->list0->rs_smdt_id 	= $rs_smdt_id;
			$this->list0->rs_asr_id 	= $rs_asr_id;
			$this->list0->rs_result 	= $rs_result;
			//$this->list9->rs_dfp_id 	= $rs_dfp_id;
			$this->list0->insertCheckbox();
		}
	}

}?>
