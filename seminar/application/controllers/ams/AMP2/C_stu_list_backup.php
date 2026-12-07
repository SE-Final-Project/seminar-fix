<?php 
	if ( ! defined('BASEPATH')) exit('No direct script access allowed');
	require_once(dirname(__FILE__)."/Amis_con.php");
class C_stu_list extends Amis_con {
	//private $stdCode = '551216702';

	//private $stdCode = $this->session->userdata('UsLogin');

	private $stdCode;	
	private $nameAss;

	function __construct(){
		parent::__construct();
		$this->load->model($this->config->item("amp_path")."m_stu_listassess_6","list6");
		$this->load->model($this->config->item("amp_path")."m_stu_listassess_8","list8");
		$this->load->model($this->config->item("amp_path")."m_stu_listassess_3","list3");
		$this->load->model($this->config->item("amp_path")."m_stu_listassess_2","list2");
		$this->load->model($this->config->item("amp_path")."m_stu_listassess_7","list7");
		$this->load->model($this->config->item("amp_path")."m_stu_listassess_9","list9");
		//echo "aaa";

		$this->stdCode = $this->session->userdata('UsLogin');
		//$this->stdCode =  '572001116';
	}
	
	public function index(){
		
		$today = date('Y-m-d');

		//echo $this->session->userdata('username')."a";

		$data['list6'] = $this->list6->getPeriod($this->stdCode);
		//print_r($data['list6']->result());

		$data['list8'] = $this->list8->getPeriod($this->stdCode);
		print_r($data['list8']->result()); 

		$data['curName'] = $this->list3->getCurName($this->stdCode);
		$data['list3'] = $this->list3->getPeriod($this->stdCode);
		
		$data['list2'] = $this->list2->getPeriod($this->stdCode);

		$data['list7'] = $this->list7->getPeriod($this->stdCode);

		$data['list9'] = $this->list9->getPeriod($this->stdCode);
		//print_r($data['list9']->result());
		$this->output($this->config->item('amp_path').'v_stu_showlist',$data);
	}

	public function listShow6($dfp_id, $af_id){
		$data['asse'] = $this->list6->getAll($this->stdCode, $dfp_id);
		//print_r($data['asse']->result());
		$data['af_id'] = $af_id;
		//echo $af_id;
		$this->output($this->config->item('amp_path').'v_stu_listEdu',$data);
	}

	public function listShow7_crs($dfp_id, $af_id){
		echo $dfp_id;
		echo $this->stdCode;
		$data['asse'] = $this->list7->getCrs($this->stdCode, $dfp_id);

		$data['af_id'] = $af_id;
		//print_r($data['asse']->result());
		$this->output($this->config->item('amp_path').'v_stu_listCrsW',$data);
	}

	public function listShow7_week($ag_co_id, $dfp_id, $af_id){

		$data['asse'] = $this->list7->getAll($this->stdCode,$ag_co_id, $dfp_id);

		$data['af_id'] = $af_id;
		//print_r($data['asse']->result());
		$this->output($this->config->item('amp_path').'v_stu_listWeek',$data);
	}

	public function listShow8_crs($dfp_id, $af_id){

		$data['asse'] = $this->list8->getCrs($this->stdCode, $dfp_id);
		//print_r($data['asse']->result());
		$data['af_id'] = $af_id;
		$this->output($this->config->item('amp_path').'v_stu_listCrs',$data);
	}

	public function listShow8_teach($coId, $dfp_id, $af_id){
		$data['asse'] = $this->list8->getAll($this->stdCode, $coId, $dfp_id);
		$data['af_id'] = $af_id;
		$this->output($this->config->item('amp_path').'v_stu_listTeach',$data);
	}

	public function listShow9_crs($dfp_id){

		$data['asse'] = $this->list9->getCrs($this->stdCode, $dfp_id);
		$this->output($this->config->item('amp_path').'v_stu_listCrsM',$data);
	}

	public function listShow9_mep($coId, $dfp_id){

		$data['asse'] = $this->list9->getAll($this->stdCode, $coId, $dfp_id);
		$this->output($this->config->item('amp_path').'v_stu_listMep',$data);
	}

	public function assessForm_2($ag_id, $af_id){
		/*$data['flag'] = '2';

		$data['data'] = $this->list2->getByData($this->stdCode, $ag_id);
		$data['secAll'] = $this->list2->getSecAll($ag_id);
		$data['scoring'] = $this->list2->getScor($ag_id);
		$data['menu1'] = $this->list2->getQust($ag_id)->result();

		$this->output($this->config->item('amp_path').'v_stu_assessForm',$data);*/

		$data['flag'] = '2';
		
		$data['data'] = $this->list2->getByData($this->stdCode, $ag_id);

		$this->load->model($this->config->item("amp_path")."M_Assess_form","af");
		$this->af->af_id = $af_id;
		$data['af'] = $this->af->qryAFWithTS()->row();

		$this->load->model($this->config->item("amp_path")."M_Section_all","sa");
		$this->sa->sa_af_id = $af_id;		
		$data['sa'] = $this->sa->qrySaByAf()->result();

		$data['rubric'] = $this->list2->getRubric($af_id);
		//print_r($data['rubric']->result());
		$data['scoring'] = $this->list2->getScor($af_id);
		//print_r($data['scoring']->result());

		$this->load->model($this->config->item("amp_path")."M_Section_modeltype","smdt");

		$this->load->model($this->config->item("amp_path")."M_section_radio","sro");
		$this->load->model($this->config->item("amp_path")."M_section_checkbox","scb");
		$this->load->model($this->config->item("amp_path")."M_section_range","srn");
		$this->load->model($this->config->item("amp_path")."M_section_text","stxt");

		$this->output($this->config->item('amp_path').'v_stu_assessForm',$data);
	}

	public function assessForm_3($ag_id, $af_id){
		/*$data['flag'] = '3';
		$data['data'] = $this->list3->getByData($this->stdCode, $ag_id);
		$data['secAll'] = $this->list3->getSecAll($ag_id);
		$data['scoring'] = $this->list3->getScor($ag_id);
		$data['menu1'] = $this->list3->getQust($ag_id)->result();
		$this->output($this->config->item('amp_path').'v_stu_assessForm',$data);*/

		$data['flag'] = '3';
		
		$data['data'] = $this->list3->getByData($this->stdCode, $ag_id);

		$this->load->model($this->config->item("amp_path")."M_Assess_form","af");
		$this->af->af_id = $af_id;
		$data['af'] = $this->af->qryAFWithTS()->row();

		$this->load->model($this->config->item("amp_path")."M_Section_all","sa");
		$this->sa->sa_af_id = $af_id;		
		$data['sa'] = $this->sa->qrySaByAf()->result();

		$data['rubric'] = $this->list3->getRubric($af_id);
		//print_r($data['rubric']->result());
		$data['scoring'] = $this->list3->getScor($af_id);
		//print_r($data['scoring']->result());

		$this->load->model($this->config->item("amp_path")."M_Section_modeltype","smdt");

		$this->load->model($this->config->item("amp_path")."M_section_radio","sro");
		$this->load->model($this->config->item("amp_path")."M_section_checkbox","scb");
		$this->load->model($this->config->item("amp_path")."M_section_range","srn");
		$this->load->model($this->config->item("amp_path")."M_section_text","stxt");

		$this->output($this->config->item('amp_path').'v_stu_assessForm',$data);

	}

	public function assessForm_6($crsId, $dfp_id, $ag_id, $af_id){
		$data['flag'] = '6';
		
		$data['data'] = $this->list6->getByCrsId($this->stdCode, $dfp_id, $crsId);

		$this->load->model($this->config->item("amp_path")."M_Assess_form","af");
		$this->af->af_id = $af_id;
		$data['af'] = $this->af->qryAFWithTS()->row();

		$this->load->model($this->config->item("amp_path")."M_Section_all","sa");
		$this->sa->sa_af_id = $af_id;		
		$data['sa'] = $this->sa->qrySaByAf()->result();

		$data['rubric'] = $this->list6->getRubric($af_id);
		//print_r($data['rubric']->result());
		//print_r($data['rubric']->result());
		$data['scoring'] = $this->list6->getScor($af_id);
		//print_r($data['scoring']->result());

		$this->load->model($this->config->item("amp_path")."M_Section_modeltype","smdt");

		$this->load->model($this->config->item("amp_path")."M_section_radio","sro");
		$this->load->model($this->config->item("amp_path")."M_section_checkbox","scb");
		$this->load->model($this->config->item("amp_path")."M_section_range","srn");
		$this->load->model($this->config->item("amp_path")."M_section_text","stxt");

		//print_r($data['sa']);
		//print_r($data['secAll']->result());
		//$data['scoring'] = $this->list6->getScor($ag_id);
		//print_r($data['secAll']->result());
		//$data['menu1'] = $this->list6->getQust($ag_id)->result();
		$this->output($this->config->item('amp_path').'v_stu_assessForm',$data);
	}

	public function assessForm_7($ag_id, $af_id){
		/*$data['flag'] = '7';

		$data['data'] = $this->list7->getByData($this->stdCode, $ag_id);
		$data['secAll'] = $this->list7->getSecAll($ag_id);
		$data['scoring'] = $this->list7->getScor($ag_id);
		$data['menu1'] = $this->list7->getQust($ag_id)->result();
		$this->output($this->config->item('amp_path').'v_stu_assessForm',$data);*/

		$data['flag'] = '7';
		
		$data['data'] = $this->list7->getByData($this->stdCode, $ag_id);

		$this->load->model($this->config->item("amp_path")."M_Assess_form","af");
		$this->af->af_id = $af_id;
		$data['af'] = $this->af->qryAFWithTS()->row();

		$this->load->model($this->config->item("amp_path")."M_Section_all","sa");
		$this->sa->sa_af_id = $af_id;		
		$data['sa'] = $this->sa->qrySaByAf()->result();

		$data['rubric'] = $this->list7->getRubric($af_id);
		//print_r($data['rubric']->result());
		$data['scoring'] = $this->list7->getScor($af_id);
		//print_r($data['scoring']->result());

		$this->load->model($this->config->item("amp_path")."M_Section_modeltype","smdt");

		$this->load->model($this->config->item("amp_path")."M_section_radio","sro");
		$this->load->model($this->config->item("amp_path")."M_section_checkbox","scb");
		$this->load->model($this->config->item("amp_path")."M_section_range","srn");
		$this->load->model($this->config->item("amp_path")."M_section_text","stxt");

		$this->output($this->config->item('amp_path').'v_stu_assessForm',$data);
	}

	public function assessForm_8($ag_id, $af_id){
		/*
		$data['flag'] = '8';

		$data['data'] = $this->list8->getByData($this->stdCode, $ag_id);
		$data['secAll'] = $this->list8->getSecAll($ag_id);
		$data['scoring'] = $this->list8->getScor($ag_id);
		$data['menu1'] = $this->list8->getQust($ag_id)->result();
		//print_r($data['secAll']->result());
		$this->output($this->config->item('amp_path').'v_stu_assessForm',$data);*/

		$data['flag'] = '8';
		
		$data['data'] = $this->list8->getByData($this->stdCode, $ag_id);

		$this->load->model($this->config->item("amp_path")."M_Assess_form","af");
		$this->af->af_id = $af_id;
		$data['af'] = $this->af->qryAFWithTS()->row();

		$this->load->model($this->config->item("amp_path")."M_Section_all","sa");
		$this->sa->sa_af_id = $af_id;		
		$data['sa'] = $this->sa->qrySaByAf()->result();

		$data['rubric'] = $this->list8->getRubric($af_id);
		//print_r($data['rubric']->result());
		$data['scoring'] = $this->list8->getScor($af_id);
		//print_r($data['scoring']->result());

		$this->load->model($this->config->item("amp_path")."M_Section_modeltype","smdt");

		$this->load->model($this->config->item("amp_path")."M_section_radio","sro");
		$this->load->model($this->config->item("amp_path")."M_section_checkbox","scb");
		$this->load->model($this->config->item("amp_path")."M_section_range","srn");
		$this->load->model($this->config->item("amp_path")."M_section_text","stxt");

		$this->output($this->config->item('amp_path').'v_stu_assessForm',$data);
	}

	public function assessForm_9($ag_id){
		$data['flag'] = '9';

		$data['data'] = $this->list9->getByData($this->stdCode, $ag_id);
		$data['secAll'] = $this->list9->getSecAll($ag_id);
		$data['scoring'] = $this->list9->getScor($ag_id);
		$data['menu1'] = $this->list9->getQust($ag_id)->result();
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

		echo $flag."<br/>";
		echo $asr_dfp_id ;
		echo "<br/>";
		echo $asr_cur_id ;
		echo "<br/>";
		echo $asr_co_id ;
		echo "<br/>";
		echo $asr_tt_id 	;
		echo "<br/>";
		echo $asr_prs_id ;
		echo "<br/>";
		echo $asr_ssm_sy_id;
		echo "<br/>";
		echo $asr_mep_id;
		echo "<br/>";
		echo $asr_sep_id ;
		echo "<br/>";
		echo $asr_std_id ;
		echo "<br/>";
		echo $asr_ag_id;
		echo "<br/>";
		echo $asr_crs_id  ;
		echo "<br/>";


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

			$numOfSec = $_POST['numOfSec'];
			echo $numOfSec."<br/>";
			for($i=0; $i<$numOfSec; $i++){
				echo "ส่วนที่ ".($i+1);
				echo "<br/>";
				$numSubOfSec = $_POST['numSubOfSec_'.$i];
				echo $numSubOfSec."<br/>";
				for($j=0; $j< $numSubOfSec; $j++){
					echo "___สับส่วนที่ ".($j+1);
					echo "<br/>";
					if(isset($_POST['sec_'.$i.'sub_'.$j])){
						$typeSub = $_POST['sec_'.$i.'sub_'.$j.'typeSub_'.$j];
						if($typeSub == 1){
							echo "______Radio";
							echo "<br/>";
							echo "________จำนวนข้อ ".$_POST['sec_'.$i.'sub_'.$j];
							echo "<br/>";
							for($k=0; $k<$_POST['sec_'.$i.'sub_'.$j];$k++){
								if(isset($_POST['score_'.$i.'_'.$j.'_'.$k])){
									$sqtmdt_id 	= $_POST['sqtmdt_'.$i.'_'.$j.'_'.$k];
									$smdt_id  	= $_POST['smdt_'.$i.'_'.$j.'_'.$k];
									$score 		= $_POST['score_'.$i.'_'.$j.'_'.$k];
									echo ($k+1)."  sqtmdt_id : ".$sqtmdt_id."  smdt_id : ".$smdt_id."  score : ".$score."<br/>";

									$this->qRadio_6($sqtmdt_id, $smdt_id, $last_q_asr, $score);
								}else{
									if(isset($_POST['sqtmdt_'.$i.'_'.$j.'_'.$k])){
										$sqtmdt_id 	= $_POST['sqtmdt_'.$i.'_'.$j.'_'.$k];
										$smdt_id  	= $_POST['smdt_'.$i.'_'.$j.'_'.$k];
										echo ($k+1)."  sqtmdt_id : ".$sqtmdt_id."  smdt_id : ".$smdt_id."  score : --"."<br/>";
									}
								}
							}
							echo "<br/>";
						}else if($typeSub == 2){
							echo "______Checkbox";
							echo "<br/>";
							echo "________จำนวนข้อ ".$_POST['sec_'.$i.'sub_'.$j];
							echo "<br/>";
							for($k=0; $k<$_POST['sec_'.$i.'sub_'.$j];$k++){
								if(isset($_POST['score_'.$i.'_'.$j.'_'.$k])){
									$sqtmdt_id 	= $_POST['sqtmdt_'.$i.'_'.$j.'_'.$k];
									$smdt_id  	= $_POST['smdt_'.$i.'_'.$j.'_'.$k];
									$score = $_POST['score_'.$i.'_'.$j.'_'.$k];
									for($l=0; $l < count($score); $l++){
									    echo ($k+1)."  sqtmdt_id : ".$sqtmdt_id."  smdt_id : ".$smdt_id."  score : ".$score[$l]."<br/>";
									    $this->qCheckbox_6($sqtmdt_id, $smdt_id, $last_q_asr, $score[$l]);
									}
									echo "<br/>";
								}
							}
							echo "<br/>";
						}else if($typeSub == 3){
							echo "______Range";
							echo "<br/>";
							echo "________จำนวนข้อ ".$_POST['sec_'.$i.'sub_'.$j];
							echo "<br/>";
							for($k=0; $k<$_POST['sec_'.$i.'sub_'.$j];$k++){
								if(isset($_POST['sqtmdt_'.$i.'_'.$j.'_'.$k])){
									$sqtmdt_id 	= $_POST['sqtmdt_'.$i.'_'.$j.'_'.$k];
									$smdt_id  	= $_POST['smdt_'.$i.'_'.$j.'_'.$k];
									if(isset($_POST['score_'.$i.'_'.$j.'_'.$k])){
										$score 	= $_POST['score_'.$i.'_'.$j.'_'.$k];
									}else{
										$score 	= "";
									}
									echo ($k+1)."  sqtmdt_id : ".$sqtmdt_id."  smdt_id : ".$smdt_id."  score : ".$score."<br/>";

									$this->qRange_6($sqtmdt_id, $smdt_id, $last_q_asr, $score);
								}
							}
							echo "<br/>";
						}else if($typeSub == 4){
							echo "______Text";
							echo "<br/>";
							echo "________จำนวนข้อ ".$_POST['sec_'.$i.'sub_'.$j];
							echo "<br/>";
							for($k=0; $k<$_POST['sec_'.$i.'sub_'.$j];$k++){
								if(isset($_POST['sqtmdt_'.$i.'_'.$j.'_'.$k])){
									$sqtmdt_id 	= $_POST['sqtmdt_'.$i.'_'.$j.'_'.$k];
									$smdt_id  	= $_POST['smdt_'.$i.'_'.$j.'_'.$k];
									if(isset($_POST['score_'.$i.'_'.$j.'_'.$k])){
										$score 	= $_POST['score_'.$i.'_'.$j.'_'.$k];
									}else{
										$score 	= "";
									}
									echo ($k+1)."  sqtmdt_id : ".$sqtmdt_id."  smdt_id : ".$smdt_id."  score : ".$score."<br/>";
									$this->qText_6($sqtmdt_id, $smdt_id, $last_q_asr, $score);
								}
							}
							echo "<br/>";
						}
					}
				}
				echo "<br/>"."<hr/>"."<br/>";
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
			echo $numOfSec."<br/>";
			for($i=0; $i<$numOfSec; $i++){
				echo "ส่วนที่ ".($i+1);
				echo "<br/>";
				$numSubOfSec = $_POST['numSubOfSec_'.$i];
				echo $numSubOfSec."<br/>";
				for($j=0; $j< $numSubOfSec; $j++){
					echo "___สับส่วนที่ ".($j+1);
					echo "<br/>";
					if(isset($_POST['sec_'.$i.'sub_'.$j])){
						$typeSub = $_POST['sec_'.$i.'sub_'.$j.'typeSub_'.$j];
						if($typeSub == 1){
							echo "______Radio";
							echo "<br/>";
							echo "________จำนวนข้อ ".$_POST['sec_'.$i.'sub_'.$j];
							echo "<br/>";
							for($k=0; $k<$_POST['sec_'.$i.'sub_'.$j];$k++){
								if(isset($_POST['score_'.$i.'_'.$j.'_'.$k])){
									$sqtmdt_id 	= $_POST['sqtmdt_'.$i.'_'.$j.'_'.$k];
									$smdt_id  	= $_POST['smdt_'.$i.'_'.$j.'_'.$k];
									$score 		= $_POST['score_'.$i.'_'.$j.'_'.$k];
									echo ($k+1)."  sqtmdt_id : ".$sqtmdt_id."  smdt_id : ".$smdt_id."  score : ".$score."<br/>";

									$this->qRadio_8($sqtmdt_id, $smdt_id, $last_q_asr, $score);
								}else{
									if(isset($_POST['sqtmdt_'.$i.'_'.$j.'_'.$k])){
										$sqtmdt_id 	= $_POST['sqtmdt_'.$i.'_'.$j.'_'.$k];
										$smdt_id  	= $_POST['smdt_'.$i.'_'.$j.'_'.$k];
										echo ($k+1)."  sqtmdt_id : ".$sqtmdt_id."  smdt_id : ".$smdt_id."  score : --"."<br/>";
									}
								}
							}
							echo "<br/>";
						}else if($typeSub == 2){
							echo "______Checkbox";
							echo "<br/>";
							echo "________จำนวนข้อ ".$_POST['sec_'.$i.'sub_'.$j];
							echo "<br/>";
							for($k=0; $k<$_POST['sec_'.$i.'sub_'.$j];$k++){
								if(isset($_POST['score_'.$i.'_'.$j.'_'.$k])){
									$sqtmdt_id 	= $_POST['sqtmdt_'.$i.'_'.$j.'_'.$k];
									$smdt_id  	= $_POST['smdt_'.$i.'_'.$j.'_'.$k];
									$score = $_POST['score_'.$i.'_'.$j.'_'.$k];
									for($l=0; $l < count($score); $l++){
									    echo ($k+1)."  sqtmdt_id : ".$sqtmdt_id."  smdt_id : ".$smdt_id."  score : ".$score[$l]."<br/>";
									    $this->qCheckbox_8($sqtmdt_id, $smdt_id, $last_q_asr, $score[$l]);
									}
									echo "<br/>";
								}
							}
							echo "<br/>";
						}else if($typeSub == 3){
							echo "______Range";
							echo "<br/>";
							echo "________จำนวนข้อ ".$_POST['sec_'.$i.'sub_'.$j];
							echo "<br/>";
							for($k=0; $k<$_POST['sec_'.$i.'sub_'.$j];$k++){
								if(isset($_POST['sqtmdt_'.$i.'_'.$j.'_'.$k])){
									$sqtmdt_id 	= $_POST['sqtmdt_'.$i.'_'.$j.'_'.$k];
									$smdt_id  	= $_POST['smdt_'.$i.'_'.$j.'_'.$k];
									if(isset($_POST['score_'.$i.'_'.$j.'_'.$k])){
										$score 	= $_POST['score_'.$i.'_'.$j.'_'.$k];
									}else{
										$score 	= "";
									}
									echo ($k+1)."  sqtmdt_id : ".$sqtmdt_id."  smdt_id : ".$smdt_id."  score : ".$score."<br/>";
									$this->qRange_8($sqtmdt_id, $smdt_id, $last_q_asr, $score);
								}
							}
							echo "<br/>";
						}else if($typeSub == 4){
							echo "______Text";
							echo "<br/>";
							echo "________จำนวนข้อ ".$_POST['sec_'.$i.'sub_'.$j];
							echo "<br/>";
							for($k=0; $k<$_POST['sec_'.$i.'sub_'.$j];$k++){
								if(isset($_POST['sqtmdt_'.$i.'_'.$j.'_'.$k])){
									$sqtmdt_id 	= $_POST['sqtmdt_'.$i.'_'.$j.'_'.$k];
									$smdt_id  	= $_POST['smdt_'.$i.'_'.$j.'_'.$k];
									if(isset($_POST['score_'.$i.'_'.$j.'_'.$k])){
										$score 	= $_POST['score_'.$i.'_'.$j.'_'.$k];
									}else{
										$score 	= "";
									}
									echo ($k+1)."  sqtmdt_id : ".$sqtmdt_id."  smdt_id : ".$smdt_id."  score : ".$score."<br/>";
								}
							}
							echo "<br/>";
						}
					}
				}
				echo "<br/>"."<hr/>"."<br/>";
			}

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
			echo $numOfSec."<br/>";
			for($i=0; $i<$numOfSec; $i++){
				echo "ส่วนที่ ".($i+1);
				echo "<br/>";
				$numSubOfSec = $_POST['numSubOfSec_'.$i];
				echo $numSubOfSec."<br/>";
				for($j=0; $j< $numSubOfSec; $j++){
					echo "___สับส่วนที่ ".($j+1);
					echo "<br/>";
					if(isset($_POST['sec_'.$i.'sub_'.$j])){
						$typeSub = $_POST['sec_'.$i.'sub_'.$j.'typeSub_'.$j];
						if($typeSub == 1){//radio
							echo "______Radio";
							echo "<br/>";
							echo "________จำนวนข้อ ".$_POST['sec_'.$i.'sub_'.$j];
							echo "<br/>";
							for($k=0; $k<$_POST['sec_'.$i.'sub_'.$j];$k++){
								if(isset($_POST['score_'.$i.'_'.$j.'_'.$k])){
									$sqtmdt_id 	= $_POST['sqtmdt_'.$i.'_'.$j.'_'.$k];
									$smdt_id  	= $_POST['smdt_'.$i.'_'.$j.'_'.$k];
									$score 		= $_POST['score_'.$i.'_'.$j.'_'.$k];
									echo ($k+1)."  sqtmdt_id : ".$sqtmdt_id."  smdt_id : ".$smdt_id."  score : ".$score."<br/>";

									$this->qRadio_3($sqtmdt_id, $smdt_id, $last_q_asr, $score);

								}else{
									if(isset($_POST['sqtmdt_'.$i.'_'.$j.'_'.$k])){
										$sqtmdt_id 	= $_POST['sqtmdt_'.$i.'_'.$j.'_'.$k];
										$smdt_id  	= $_POST['smdt_'.$i.'_'.$j.'_'.$k];
										echo ($k+1)."  sqtmdt_id : ".$sqtmdt_id."  smdt_id : ".$smdt_id."  score : --"."<br/>";
									}
								}
							}
							echo "<br/>";
						}else if($typeSub == 2){//checkbox
							echo "______Checkbox";
							echo "<br/>";
							echo "________จำนวนข้อ ".$_POST['sec_'.$i.'sub_'.$j];
							echo "<br/>";
							for($k=0; $k<$_POST['sec_'.$i.'sub_'.$j];$k++){
								if(isset($_POST['score_'.$i.'_'.$j.'_'.$k])){
									$sqtmdt_id 	= $_POST['sqtmdt_'.$i.'_'.$j.'_'.$k];
									$smdt_id  	= $_POST['smdt_'.$i.'_'.$j.'_'.$k];
									$score = $_POST['score_'.$i.'_'.$j.'_'.$k];
									for($l=0; $l < count($score); $l++){
									    echo ($k+1)."  sqtmdt_id : ".$sqtmdt_id."  smdt_id : ".$smdt_id."  score : ".$score[$l]."<br/>";
									    $this->qCheckbox_3($sqtmdt_id, $smdt_id, $last_q_asr, $score[$l]);
									}
									echo "<br/>";
								}
							}
							echo "<br/>";
						}else if($typeSub == 3){//range
							echo "______Range";
							echo "<br/>";
							echo "________จำนวนข้อ ".$_POST['sec_'.$i.'sub_'.$j];
							echo "<br/>";
							for($k=0; $k<$_POST['sec_'.$i.'sub_'.$j];$k++){
								if(isset($_POST['sqtmdt_'.$i.'_'.$j.'_'.$k])){
									$sqtmdt_id 	= $_POST['sqtmdt_'.$i.'_'.$j.'_'.$k];
									$smdt_id  	= $_POST['smdt_'.$i.'_'.$j.'_'.$k];
									if(isset($_POST['score_'.$i.'_'.$j.'_'.$k])){
										$score 	= $_POST['score_'.$i.'_'.$j.'_'.$k];
									}else{
										$score 	= "";
									}
									echo ($k+1)."  sqtmdt_id : ".$sqtmdt_id."  smdt_id : ".$smdt_id."  score : ".$score."<br/>";
									$this->qRange_3($sqtmdt_id, $smdt_id, $last_q_asr, $score);
								}
							}
							echo "<br/>";
						}else if($typeSub == 4){//text
							echo "______Text";
							echo "<br/>";
							echo "________จำนวนข้อ ".$_POST['sec_'.$i.'sub_'.$j];
							echo "<br/>";
							for($k=0; $k<$_POST['sec_'.$i.'sub_'.$j];$k++){
								if(isset($_POST['sqtmdt_'.$i.'_'.$j.'_'.$k])){
									$sqtmdt_id 	= $_POST['sqtmdt_'.$i.'_'.$j.'_'.$k];
									$smdt_id  	= $_POST['smdt_'.$i.'_'.$j.'_'.$k];
									if(isset($_POST['score_'.$i.'_'.$j.'_'.$k])){
										$score 	= $_POST['score_'.$i.'_'.$j.'_'.$k];
									}else{
										$score 	= "";
									}
									echo ($k+1)."  sqtmdt_id : ".$sqtmdt_id."  smdt_id : ".$smdt_id."  score : ".$score."<br/>";
								}
							}
							echo "<br/>";
						}
					}
				}
				echo "<br/>"."<hr/>"."<br/>";
			}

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
			echo $numOfSec."<br/>";
			for($i=0; $i<$numOfSec; $i++){
				echo "ส่วนที่ ".($i+1);
				echo "<br/>";
				$numSubOfSec = $_POST['numSubOfSec_'.$i];
				echo $numSubOfSec."<br/>";
				for($j=0; $j< $numSubOfSec; $j++){
					echo "___สับส่วนที่ ".($j+1);
					echo "<br/>";
					if(isset($_POST['sec_'.$i.'sub_'.$j])){
						$typeSub = $_POST['sec_'.$i.'sub_'.$j.'typeSub_'.$j];
						if($typeSub == 1){
							echo "______Radio";
							echo "<br/>";
							echo "________จำนวนข้อ ".$_POST['sec_'.$i.'sub_'.$j];
							echo "<br/>";
							for($k=0; $k<$_POST['sec_'.$i.'sub_'.$j];$k++){
								if(isset($_POST['score_'.$i.'_'.$j.'_'.$k])){
									$sqtmdt_id 	= $_POST['sqtmdt_'.$i.'_'.$j.'_'.$k];
									$smdt_id  	= $_POST['smdt_'.$i.'_'.$j.'_'.$k];
									$score 		= $_POST['score_'.$i.'_'.$j.'_'.$k];
									echo ($k+1)."  sqtmdt_id : ".$sqtmdt_id."  smdt_id : ".$smdt_id."  score : ".$score."<br/>";

									$this->qRadio_2($sqtmdt_id, $smdt_id, $last_q_asr, $score);
								}else{
									if(isset($_POST['sqtmdt_'.$i.'_'.$j.'_'.$k])){
										$sqtmdt_id 	= $_POST['sqtmdt_'.$i.'_'.$j.'_'.$k];
										$smdt_id  	= $_POST['smdt_'.$i.'_'.$j.'_'.$k];
										echo ($k+1)."  sqtmdt_id : ".$sqtmdt_id."  smdt_id : ".$smdt_id."  score : --"."<br/>";
									}
								}
							}
							echo "<br/>";
						}else if($typeSub == 2){
							echo "______Checkbox";
							echo "<br/>";
							echo "________จำนวนข้อ ".$_POST['sec_'.$i.'sub_'.$j];
							echo "<br/>";
							for($k=0; $k<$_POST['sec_'.$i.'sub_'.$j];$k++){
								if(isset($_POST['score_'.$i.'_'.$j.'_'.$k])){
									$sqtmdt_id 	= $_POST['sqtmdt_'.$i.'_'.$j.'_'.$k];
									$smdt_id  	= $_POST['smdt_'.$i.'_'.$j.'_'.$k];
									$score = $_POST['score_'.$i.'_'.$j.'_'.$k];
									for($l=0; $l < count($score); $l++){
									    echo ($k+1)."  sqtmdt_id : ".$sqtmdt_id."  smdt_id : ".$smdt_id."  score : ".$score[$l]."<br/>";
									    $this->qCheckbox_2($sqtmdt_id, $smdt_id, $last_q_asr, $score[$l]);
									}
									echo "<br/>";
								}
							}
							echo "<br/>";
						}else if($typeSub == 3){
							echo "______Range";
							echo "<br/>";
							echo "________จำนวนข้อ ".$_POST['sec_'.$i.'sub_'.$j];
							echo "<br/>";
							for($k=0; $k<$_POST['sec_'.$i.'sub_'.$j];$k++){
								if(isset($_POST['sqtmdt_'.$i.'_'.$j.'_'.$k])){
									$sqtmdt_id 	= $_POST['sqtmdt_'.$i.'_'.$j.'_'.$k];
									$smdt_id  	= $_POST['smdt_'.$i.'_'.$j.'_'.$k];
									if(isset($_POST['score_'.$i.'_'.$j.'_'.$k])){
										$score 	= $_POST['score_'.$i.'_'.$j.'_'.$k];
									}else{
										$score 	= "";
									}
									echo ($k+1)."  sqtmdt_id : ".$sqtmdt_id."  smdt_id : ".$smdt_id."  score : ".$score."<br/>";
									$this->qRange_2($sqtmdt_id, $smdt_id, $last_q_asr, $score);
								}
							}
							echo "<br/>";
						}else if($typeSub == 4){
							echo "______Text";
							echo "<br/>";
							echo "________จำนวนข้อ ".$_POST['sec_'.$i.'sub_'.$j];
							echo "<br/>";
							for($k=0; $k<$_POST['sec_'.$i.'sub_'.$j];$k++){
								if(isset($_POST['sqtmdt_'.$i.'_'.$j.'_'.$k])){
									$sqtmdt_id 	= $_POST['sqtmdt_'.$i.'_'.$j.'_'.$k];
									$smdt_id  	= $_POST['smdt_'.$i.'_'.$j.'_'.$k];
									if(isset($_POST['score_'.$i.'_'.$j.'_'.$k])){
										$score 	= $_POST['score_'.$i.'_'.$j.'_'.$k];
									}else{
										$score 	= "";
									}
									echo ($k+1)."  sqtmdt_id : ".$sqtmdt_id."  smdt_id : ".$smdt_id."  score : ".$score."<br/>";
								}
							}
							echo "<br/>";
						}
					}
				}
				echo "<br/>"."<hr/>"."<br/>";
			}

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
			echo $numOfSec."<br/>";
			for($i=0; $i<$numOfSec; $i++){
				echo "ส่วนที่ ".($i+1);
				echo "<br/>";
				$numSubOfSec = $_POST['numSubOfSec_'.$i];
				echo $numSubOfSec."<br/>";
				for($j=0; $j< $numSubOfSec; $j++){
					echo "___สับส่วนที่ ".($j+1);
					echo "<br/>";
					if(isset($_POST['sec_'.$i.'sub_'.$j])){
						$typeSub = $_POST['sec_'.$i.'sub_'.$j.'typeSub_'.$j];
						if($typeSub == 1){
							echo "______Radio";
							echo "<br/>";
							echo "________จำนวนข้อ ".$_POST['sec_'.$i.'sub_'.$j];
							echo "<br/>";
							for($k=0; $k<$_POST['sec_'.$i.'sub_'.$j];$k++){
								if(isset($_POST['score_'.$i.'_'.$j.'_'.$k])){
									$sqtmdt_id 	= $_POST['sqtmdt_'.$i.'_'.$j.'_'.$k];
									$smdt_id  	= $_POST['smdt_'.$i.'_'.$j.'_'.$k];
									$score 		= $_POST['score_'.$i.'_'.$j.'_'.$k];
									echo ($k+1)."  sqtmdt_id : ".$sqtmdt_id."  smdt_id : ".$smdt_id."  score : ".$score."<br/>";

									$this->qRadio_7($sqtmdt_id, $smdt_id, $last_q_asr, $score);
								}else{
									if(isset($_POST['sqtmdt_'.$i.'_'.$j.'_'.$k])){
										$sqtmdt_id 	= $_POST['sqtmdt_'.$i.'_'.$j.'_'.$k];
										$smdt_id  	= $_POST['smdt_'.$i.'_'.$j.'_'.$k];
										echo ($k+1)."  sqtmdt_id : ".$sqtmdt_id."  smdt_id : ".$smdt_id."  score : --"."<br/>";
									}
								}
							}
							echo "<br/>";
						}else if($typeSub == 2){
							echo "______Checkbox";
							echo "<br/>";
							echo "________จำนวนข้อ ".$_POST['sec_'.$i.'sub_'.$j];
							echo "<br/>";
							for($k=0; $k<$_POST['sec_'.$i.'sub_'.$j];$k++){
								if(isset($_POST['score_'.$i.'_'.$j.'_'.$k])){
									$sqtmdt_id 	= $_POST['sqtmdt_'.$i.'_'.$j.'_'.$k];
									$smdt_id  	= $_POST['smdt_'.$i.'_'.$j.'_'.$k];
									$score = $_POST['score_'.$i.'_'.$j.'_'.$k];
									for($l=0; $l < count($score); $l++){
									    echo ($k+1)."  sqtmdt_id : ".$sqtmdt_id."  smdt_id : ".$smdt_id."  score : ".$score[$l]."<br/>";
									    $this->qCheckbox_7($sqtmdt_id, $smdt_id, $last_q_asr, $score[$l]);
									}
									echo "<br/>";
								}
							}
							echo "<br/>";
						}else if($typeSub == 3){
							echo "______Range";
							echo "<br/>";
							echo "________จำนวนข้อ ".$_POST['sec_'.$i.'sub_'.$j];
							echo "<br/>";
							for($k=0; $k<$_POST['sec_'.$i.'sub_'.$j];$k++){
								if(isset($_POST['sqtmdt_'.$i.'_'.$j.'_'.$k])){
									$sqtmdt_id 	= $_POST['sqtmdt_'.$i.'_'.$j.'_'.$k];
									$smdt_id  	= $_POST['smdt_'.$i.'_'.$j.'_'.$k];
									if(isset($_POST['score_'.$i.'_'.$j.'_'.$k])){
										$score 	= $_POST['score_'.$i.'_'.$j.'_'.$k];
									}else{
										$score 	= "";
									}
									echo ($k+1)."  sqtmdt_id : ".$sqtmdt_id."  smdt_id : ".$smdt_id."  score : ".$score."<br/>";
									$this->qRange_7($sqtmdt_id, $smdt_id, $last_q_asr, $score);
								}
							}
							echo "<br/>";
						}else if($typeSub == 4){
							echo "______Text";
							echo "<br/>";
							echo "________จำนวนข้อ ".$_POST['sec_'.$i.'sub_'.$j];
							echo "<br/>";
							for($k=0; $k<$_POST['sec_'.$i.'sub_'.$j];$k++){
								if(isset($_POST['sqtmdt_'.$i.'_'.$j.'_'.$k])){
									$sqtmdt_id 	= $_POST['sqtmdt_'.$i.'_'.$j.'_'.$k];
									$smdt_id  	= $_POST['smdt_'.$i.'_'.$j.'_'.$k];
									if(isset($_POST['score_'.$i.'_'.$j.'_'.$k])){
										$score 	= $_POST['score_'.$i.'_'.$j.'_'.$k];
									}else{
										$score 	= "";
									}
									echo ($k+1)."  sqtmdt_id : ".$sqtmdt_id."  smdt_id : ".$smdt_id."  score : ".$score."<br/>";
								}
							}
							echo "<br/>";
						}
					}
				}
				echo "<br/>"."<hr/>"."<br/>";
			}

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
			echo $numOfSec."<br/>";
			for($i=0; $i<$numOfSec; $i++){
				echo "ส่วนที่ ".($i+1);
				echo "<br/>";
				$numSubOfSec = $_POST['numSubOfSec_'.$i];
				echo $numSubOfSec."<br/>";
				for($j=0; $j< $numSubOfSec; $j++){
					echo "___สับส่วนที่ ".($j+1);
					echo "<br/>";
					if(isset($_POST['sec_'.$i.'sub_'.$j])){
						$typeSub = $_POST['sec_'.$i.'sub_'.$j.'typeSub_'.$j];
						if($typeSub == 1){
							echo "______Radio";
							echo "<br/>";
							echo "________จำนวนข้อ ".$_POST['sec_'.$i.'sub_'.$j];
							echo "<br/>";
							for($k=0; $k<$_POST['sec_'.$i.'sub_'.$j];$k++){
								if(isset($_POST['score_'.$i.'_'.$j.'_'.$k])){
									$sqtmdt_id 	= $_POST['sqtmdt_'.$i.'_'.$j.'_'.$k];
									$smdt_id  	= $_POST['smdt_'.$i.'_'.$j.'_'.$k];
									$score 		= $_POST['score_'.$i.'_'.$j.'_'.$k];
									echo ($k+1)."  sqtmdt_id : ".$sqtmdt_id."  smdt_id : ".$smdt_id."  score : ".$score."<br/>";

									$this->qRadio_9($sqtmdt_id, $smdt_id, $last_q_asr, $score);


								}else{
									if(isset($_POST['sqtmdt_'.$i.'_'.$j.'_'.$k])){
										$sqtmdt_id 	= $_POST['sqtmdt_'.$i.'_'.$j.'_'.$k];
										$smdt_id  	= $_POST['smdt_'.$i.'_'.$j.'_'.$k];
										echo ($k+1)."  sqtmdt_id : ".$sqtmdt_id."  smdt_id : ".$smdt_id."  score : --"."<br/>";
									}
								}
							}
							echo "<br/>";
						}else if($typeSub == 2){
							echo "______Checkbox";
							echo "<br/>";
							echo "________จำนวนข้อ ".$_POST['sec_'.$i.'sub_'.$j];
							echo "<br/>";
							for($k=0; $k<$_POST['sec_'.$i.'sub_'.$j];$k++){
								if(isset($_POST['score_'.$i.'_'.$j.'_'.$k])){
									$sqtmdt_id 	= $_POST['sqtmdt_'.$i.'_'.$j.'_'.$k];
									$smdt_id  	= $_POST['smdt_'.$i.'_'.$j.'_'.$k];
									$score = $_POST['score_'.$i.'_'.$j.'_'.$k];
									for($l=0; $l < count($score); $l++){
									    echo ($k+1)."  sqtmdt_id : ".$sqtmdt_id."  smdt_id : ".$smdt_id."  score : ".$score[$l]."<br/>";
									    $this->qCheckbox_9($sqtmdt_id, $smdt_id, $last_q_asr, $score[$l]);
									}
									echo "<br/>";
								}
							}
							echo "<br/>";
						}else if($typeSub == 3){
							echo "______Range";
							echo "<br/>";
							echo "________จำนวนข้อ ".$_POST['sec_'.$i.'sub_'.$j];
							echo "<br/>";
							for($k=0; $k<$_POST['sec_'.$i.'sub_'.$j];$k++){
								if(isset($_POST['sqtmdt_'.$i.'_'.$j.'_'.$k])){
									$sqtmdt_id 	= $_POST['sqtmdt_'.$i.'_'.$j.'_'.$k];
									$smdt_id  	= $_POST['smdt_'.$i.'_'.$j.'_'.$k];
									if(isset($_POST['score_'.$i.'_'.$j.'_'.$k])){
										$score 	= $_POST['score_'.$i.'_'.$j.'_'.$k];
									}else{
										$score 	= "";
									}
									echo ($k+1)."  sqtmdt_id : ".$sqtmdt_id."  smdt_id : ".$smdt_id."  score : ".$score."<br/>";
									$this->qRange_9($sqtmdt_id, $smdt_id, $last_q_asr, $score);
								}
							}
							echo "<br/>";
						}else if($typeSub == 4){
							echo "______Text";
							echo "<br/>";
							echo "________จำนวนข้อ ".$_POST['sec_'.$i.'sub_'.$j];
							echo "<br/>";
							for($k=0; $k<$_POST['sec_'.$i.'sub_'.$j];$k++){
								if(isset($_POST['sqtmdt_'.$i.'_'.$j.'_'.$k])){
									$sqtmdt_id 	= $_POST['sqtmdt_'.$i.'_'.$j.'_'.$k];
									$smdt_id  	= $_POST['smdt_'.$i.'_'.$j.'_'.$k];
									if(isset($_POST['score_'.$i.'_'.$j.'_'.$k])){
										$score 	= $_POST['score_'.$i.'_'.$j.'_'.$k];
									}else{
										$score 	= "";
									}
									echo ($k+1)."  sqtmdt_id : ".$sqtmdt_id."  smdt_id : ".$smdt_id."  score : ".$score."<br/>";
								}
							}
							echo "<br/>";
						}
					}
				}
				echo "<br/>"."<hr/>"."<br/>";
			}
		}



		//if($flag == 6){
			
		//}
	}

	public function submitAss(){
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

			$numOfSec = $_POST['numOfSec'];
			$test = $_POST['sec_0'];
			for($i=0;$i<$numOfSec;$i++){
				//echo "SECTION : ".$_POST['position_'.$i]."<br/>";
				if($_POST['sec_'.$i] == 1){
					//echo "ปลายปิด"."<br/>";
					if(isset($_POST['numOfQtOfSec_'.$i])){
						for($k=0; $k<=$_POST['numOfQtOfSec_'.$i];$k++){
							if(isset($_POST['qt_id_'.$i.'_'.$k])){
								if(isset($_POST['sc_id_'.$i.'_'.$k])){
									$asr_id = $last_q_asr;
									$rs_qt_id = $_POST['qt_id_'.$i.'_'.$k];
									$rs_sa_id = $_POST['position_'.$i];
									$rs_score = $_POST['sc_id_'.$i.'_'.$k];
									$this->qClose_6($rs_qt_id, $rs_sa_id, $asr_id, $rs_score);
								}
							}
							
						}
					}
				}else if($_POST['sec_'.$i] == 2){
					//echo "ปลายเปิด"."<br/>";
					for($j=0; $j< $_POST['numOfQt_'.$i]; $j++){
						if(isset($_POST['qt_'.$i.'_'.$j])){
							$asr_id = $last_q_asr;
							$rst_sa_id = $_POST['position_'.$i];
							$rst_qt_id = $_POST['qt_id_'.$i.'_'.$j];
							$rst_text = $_POST['qt_'.$i.'_'.$j];

							$this->qOpen_6($rst_qt_id, $rst_sa_id, $asr_id, $rst_text);
						}
					}
				}
			}

			redirect('/AMP/c_stu_list/index/', 'refresh');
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
			$test = $_POST['sec_0'];
			for($i=0;$i<$numOfSec;$i++){
				//echo "SECTION : ".$_POST['position_'.$i]."<br/>";
				if($_POST['sec_'.$i] == 1){
					//echo "ปลายปิด"."<br/>";
					if(isset($_POST['numOfQtOfSec_'.$i])){
						for($k=0; $k<=$_POST['numOfQtOfSec_'.$i];$k++){
							if(isset($_POST['qt_id_'.$i.'_'.$k])){
								if(isset($_POST['sc_id_'.$i.'_'.$k])){
									$asr_id = $last_q_asr;
									$rs_qt_id = $_POST['qt_id_'.$i.'_'.$k];
									$rs_sa_id = $_POST['position_'.$i];
									$rs_score = $_POST['sc_id_'.$i.'_'.$k];
									$this->qClose_8($rs_qt_id, $rs_sa_id, $asr_id, $rs_score);
								}
							}
							
						}
					}
				}else if($_POST['sec_'.$i] == 2){
					//echo "ปลายเปิด"."<br/>";
					for($j=0; $j< $_POST['numOfQt_'.$i]; $j++){
						if(isset($_POST['qt_'.$i.'_'.$j])){
							$asr_id = $last_q_asr;
							$rst_sa_id = $_POST['position_'.$i];
							$rst_qt_id = $_POST['qt_id_'.$i.'_'.$j];
							$rst_text = $_POST['qt_'.$i.'_'.$j];

							$this->qOpen_8($rst_qt_id, $rst_sa_id, $asr_id, $rst_text);
						}
					}
				}
			}

			redirect('/AMP/c_stu_list/index/', 'refresh');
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
			$test = $_POST['sec_0'];
			for($i=0;$i<$numOfSec;$i++){
				//echo "SECTION : ".$_POST['position_'.$i]."<br/>";
				if($_POST['sec_'.$i] == 1){
					//echo "ปลายปิด"."<br/>";
					if(isset($_POST['numOfQtOfSec_'.$i])){
						for($k=0; $k<=$_POST['numOfQtOfSec_'.$i];$k++){
							if(isset($_POST['qt_id_'.$i.'_'.$k])){
								if(isset($_POST['sc_id_'.$i.'_'.$k])){
									$asr_id = $last_q_asr;
									$rs_qt_id = $_POST['qt_id_'.$i.'_'.$k];
									$rs_sa_id = $_POST['position_'.$i];
									$rs_score = $_POST['sc_id_'.$i.'_'.$k];
									$this->qClose_3($rs_qt_id, $rs_sa_id, $asr_id, $rs_score);
								}
							}
							
						}
					}
				}else if($_POST['sec_'.$i] == 2){
					//echo "ปลายเปิด"."<br/>";
					for($j=0; $j< $_POST['numOfQt_'.$i]; $j++){
						if(isset($_POST['qt_'.$i.'_'.$j])){
							$asr_id = $last_q_asr;
							$rst_sa_id = $_POST['position_'.$i];
							$rst_qt_id = $_POST['qt_id_'.$i.'_'.$j];
							$rst_text = $_POST['qt_'.$i.'_'.$j];

							$this->qOpen_3($rst_qt_id, $rst_sa_id, $asr_id, $rst_text);
						}
					}
				}
			}

			redirect('/AMP/c_stu_list/index/', 'refresh');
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
			$test = $_POST['sec_0'];
			for($i=0;$i<$numOfSec;$i++){
				//echo "SECTION : ".$_POST['position_'.$i]."<br/>";
				if($_POST['sec_'.$i] == 1){
					//echo "ปลายปิด"."<br/>";
					if(isset($_POST['numOfQtOfSec_'.$i])){
						for($k=0; $k<=$_POST['numOfQtOfSec_'.$i];$k++){
							if(isset($_POST['qt_id_'.$i.'_'.$k])){
								if(isset($_POST['sc_id_'.$i.'_'.$k])){
									$asr_id = $last_q_asr;
									$rs_qt_id = $_POST['qt_id_'.$i.'_'.$k];
									$rs_sa_id = $_POST['position_'.$i];
									$rs_score = $_POST['sc_id_'.$i.'_'.$k];
									$this->qClose_2($rs_qt_id, $rs_sa_id, $asr_id, $rs_score);
								}
							}
							
						}
					}
				}else if($_POST['sec_'.$i] == 2){
					//echo "ปลายเปิด"."<br/>";
					for($j=0; $j< $_POST['numOfQt_'.$i]; $j++){
						if(isset($_POST['qt_'.$i.'_'.$j])){
							$asr_id = $last_q_asr;
							$rst_sa_id = $_POST['position_'.$i];
							$rst_qt_id = $_POST['qt_id_'.$i.'_'.$j];
							$rst_text = $_POST['qt_'.$i.'_'.$j];

							$this->qOpen_2($rst_qt_id, $rst_sa_id, $asr_id, $rst_text);
						}
					}
				}
			}

			redirect('/AMP/c_stu_list/index/', 'refresh');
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
			$test = $_POST['sec_0'];
			for($i=0;$i<$numOfSec;$i++){
				//echo "SECTION : ".$_POST['position_'.$i]."<br/>";
				if($_POST['sec_'.$i] == 1){
					//echo "ปลายปิด"."<br/>";
					if(isset($_POST['numOfQtOfSec_'.$i])){
						for($k=0; $k<=$_POST['numOfQtOfSec_'.$i];$k++){
							if(isset($_POST['qt_id_'.$i.'_'.$k])){
								if(isset($_POST['sc_id_'.$i.'_'.$k])){
									$asr_id = $last_q_asr;
									$rs_qt_id = $_POST['qt_id_'.$i.'_'.$k];
									$rs_sa_id = $_POST['position_'.$i];
									$rs_score = $_POST['sc_id_'.$i.'_'.$k];
									$this->qClose_7($rs_qt_id, $rs_sa_id, $asr_id, $rs_score);
								}
							}
							
						}
					}
				}else if($_POST['sec_'.$i] == 2){
					//echo "ปลายเปิด"."<br/>";
					for($j=0; $j< $_POST['numOfQt_'.$i]; $j++){
						if(isset($_POST['qt_'.$i.'_'.$j])){
							$asr_id = $last_q_asr;
							$rst_sa_id = $_POST['position_'.$i];
							$rst_qt_id = $_POST['qt_id_'.$i.'_'.$j];
							$rst_text = $_POST['qt_'.$i.'_'.$j];

							$this->qOpen_7($rst_qt_id, $rst_sa_id, $asr_id, $rst_text);
						}
					}
				}
			}

			redirect('/AMP/c_stu_list/index/', 'refresh');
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
			$test = $_POST['sec_0'];
			for($i=0;$i<$numOfSec;$i++){
				//echo "SECTION : ".$_POST['position_'.$i]."<br/>";
				if($_POST['sec_'.$i] == 1){
					//echo "ปลายปิด"."<br/>";
					if(isset($_POST['numOfQtOfSec_'.$i])){
						for($k=0; $k<=$_POST['numOfQtOfSec_'.$i];$k++){
							if(isset($_POST['qt_id_'.$i.'_'.$k])){
								if(isset($_POST['sc_id_'.$i.'_'.$k])){
									$asr_id = $last_q_asr;
									$rs_qt_id = $_POST['qt_id_'.$i.'_'.$k];
									$rs_sa_id = $_POST['position_'.$i];
									$rs_score = $_POST['sc_id_'.$i.'_'.$k];
									$this->qClose_9($rs_qt_id, $rs_sa_id, $asr_id, $rs_score);
								}
							}
							
						}
					}
				}else if($_POST['sec_'.$i] == 2){
					//echo "ปลายเปิด"."<br/>";
					for($j=0; $j< $_POST['numOfQt_'.$i]; $j++){
						if(isset($_POST['qt_'.$i.'_'.$j])){
							$asr_id = $last_q_asr;
							$rst_sa_id = $_POST['position_'.$i];
							$rst_qt_id = $_POST['qt_id_'.$i.'_'.$j];
							$rst_text = $_POST['qt_'.$i.'_'.$j];

							$this->qOpen_9($rst_qt_id, $rst_sa_id, $asr_id, $rst_text);
						}
					}
				}
			}

			redirect('/AMP/c_stu_list/index/', 'refresh');
		}						
		
	}

	public function qRadio_6($rs_sqtmdt_id, $rs_smdt_id, $rs_asr_id, $rs_result){
		$this->list6->rs_sqtmdt_id 	= $rs_sqtmdt_id;
		$this->list6->rs_smdt_id 	= $rs_smdt_id;
		$this->list6->rs_asr_id 	= $rs_asr_id;
		$this->list6->rs_result 	= $rs_result;
		$this->list6->insertRadio();
	}
	public function qRadio_8($rs_sqtmdt_id, $rs_smdt_id, $rs_asr_id, $rs_result){
		$this->list6->rs_sqtmdt_id 	= $rs_sqtmdt_id;
		$this->list6->rs_smdt_id 	= $rs_smdt_id;
		$this->list6->rs_asr_id 	= $rs_asr_id;
		$this->list6->rs_result 	= $rs_result;
		$this->list6->insertRadio();
	}
	public function qRadio_2($rs_sqtmdt_id, $rs_smdt_id, $rs_asr_id, $rs_result){
		$this->list6->rs_sqtmdt_id 	= $rs_sqtmdt_id;
		$this->list6->rs_smdt_id 	= $rs_smdt_id;
		$this->list6->rs_asr_id 	= $rs_asr_id;
		$this->list6->rs_result 	= $rs_result;
		$this->list6->insertRadio();
	}
	public function qRadio_3($rs_sqtmdt_id, $rs_smdt_id, $rs_asr_id, $rs_result){
		$this->list6->rs_sqtmdt_id 	= $rs_sqtmdt_id;
		$this->list6->rs_smdt_id 	= $rs_smdt_id;
		$this->list6->rs_asr_id 	= $rs_asr_id;
		$this->list6->rs_result 	= $rs_result;
		$this->list6->insertRadio();
	}
	public function qRadio_7($rs_sqtmdt_id, $rs_smdt_id, $rs_asr_id, $rs_result){
		$this->list6->rs_sqtmdt_id 	= $rs_sqtmdt_id;
		$this->list6->rs_smdt_id 	= $rs_smdt_id;
		$this->list6->rs_asr_id 	= $rs_asr_id;
		$this->list6->rs_result 	= $rs_result;
		$this->list6->insertRadio();
	}
	public function qRadio_9($rs_sqtmdt_id, $rs_smdt_id, $rs_asr_id, $rs_result){
		$this->list6->rs_sqtmdt_id 	= $rs_sqtmdt_id;
		$this->list6->rs_smdt_id 	= $rs_smdt_id;
		$this->list6->rs_asr_id 	= $rs_asr_id;
		$this->list6->rs_result 	= $rs_result;
		$this->list6->insertRadio();
	}


	public function qRange_6($rs_sqtmdt_id, $rs_smdt_id, $rs_asr_id, $rs_result){
		$this->list6->rs_sqtmdt_id 	= $rs_sqtmdt_id;
		$this->list6->rs_smdt_id 	= $rs_smdt_id;
		$this->list6->rs_asr_id 	= $rs_asr_id;
		$this->list6->rs_result 	= $rs_result;
		$this->list6->insertRange();
	}
	public function qRange_8($rs_sqtmdt_id, $rs_smdt_id, $rs_asr_id, $rs_result){
		$this->list6->rs_sqtmdt_id 	= $rs_sqtmdt_id;
		$this->list6->rs_smdt_id 	= $rs_smdt_id;
		$this->list6->rs_asr_id 	= $rs_asr_id;
		$this->list6->rs_result 	= $rs_result;
		$this->list6->insertRange();
	}
	public function qRange_2($rs_sqtmdt_id, $rs_smdt_id, $rs_asr_id, $rs_result){
		$this->list6->rs_sqtmdt_id 	= $rs_sqtmdt_id;
		$this->list6->rs_smdt_id 	= $rs_smdt_id;
		$this->list6->rs_asr_id 	= $rs_asr_id;
		$this->list6->rs_result 	= $rs_result;
		$this->list6->insertRange();
	}
	public function qRange_3($rs_sqtmdt_id, $rs_smdt_id, $rs_asr_id, $rs_result){
		$this->list6->rs_sqtmdt_id 	= $rs_sqtmdt_id;
		$this->list6->rs_smdt_id 	= $rs_smdt_id;
		$this->list6->rs_asr_id 	= $rs_asr_id;
		$this->list6->rs_result 	= $rs_result;
		$this->list6->insertRange();
	}
	public function qRange_7($rs_sqtmdt_id, $rs_smdt_id, $rs_asr_id, $rs_result){
		$this->list6->rs_sqtmdt_id 	= $rs_sqtmdt_id;
		$this->list6->rs_smdt_id 	= $rs_smdt_id;
		$this->list6->rs_asr_id 	= $rs_asr_id;
		$this->list6->rs_result 	= $rs_result;
		$this->list6->insertRange();
	}
	public function qRange_9($rs_sqtmdt_id, $rs_smdt_id, $rs_asr_id, $rs_result){
		$this->list6->rs_sqtmdt_id 	= $rs_sqtmdt_id;
		$this->list6->rs_smdt_id 	= $rs_smdt_id;
		$this->list6->rs_asr_id 	= $rs_asr_id;
		$this->list6->rs_result 	= $rs_result;
		$this->list6->insertRange();
	}


	public function qText_6($rs_sqtmdt_id, $rs_smdt_id, $rs_asr_id, $rs_result){
		$this->list6->rs_sqtmdt_id 	= $rs_sqtmdt_id;
		$this->list6->rs_smdt_id 	= $rs_smdt_id;
		$this->list6->rs_asr_id 	= $rs_asr_id;
		$this->list6->rs_result 	= $rs_result;
		$this->list6->insertText();
	}
	public function qText_8($rs_sqtmdt_id, $rs_smdt_id, $rs_asr_id, $rs_result){
		$this->list6->rs_sqtmdt_id 	= $rs_sqtmdt_id;
		$this->list6->rs_smdt_id 	= $rs_smdt_id;
		$this->list6->rs_asr_id 	= $rs_asr_id;
		$this->list6->rs_result 	= $rs_result;
		$this->list6->insertText();
	}
	public function qText_2($rs_sqtmdt_id, $rs_smdt_id, $rs_asr_id, $rs_result){
		$this->list6->rs_sqtmdt_id 	= $rs_sqtmdt_id;
		$this->list6->rs_smdt_id 	= $rs_smdt_id;
		$this->list6->rs_asr_id 	= $rs_asr_id;
		$this->list6->rs_result 	= $rs_result;
		$this->list6->insertText();
	}
	public function qText_3($rs_sqtmdt_id, $rs_smdt_id, $rs_asr_id, $rs_result){
		$this->list6->rs_sqtmdt_id 	= $rs_sqtmdt_id;
		$this->list6->rs_smdt_id 	= $rs_smdt_id;
		$this->list6->rs_asr_id 	= $rs_asr_id;
		$this->list6->rs_result 	= $rs_result;
		$this->list6->insertText();
	}
	public function qText_7($rs_sqtmdt_id, $rs_smdt_id, $rs_asr_id, $rs_result){
		$this->list6->rs_sqtmdt_id 	= $rs_sqtmdt_id;
		$this->list6->rs_smdt_id 	= $rs_smdt_id;
		$this->list6->rs_asr_id 	= $rs_asr_id;
		$this->list6->rs_result 	= $rs_result;
		$this->list6->insertText();
	}
	public function qText_9($rs_sqtmdt_id, $rs_smdt_id, $rs_asr_id, $rs_result){
		$this->list6->rs_sqtmdt_id 	= $rs_sqtmdt_id;
		$this->list6->rs_smdt_id 	= $rs_smdt_id;
		$this->list6->rs_asr_id 	= $rs_asr_id;
		$this->list6->rs_result 	= $rs_result;
		$this->list6->insertText();
	}

	
	public function qCheckbox_6($rs_sqtmdt_id, $rs_smdt_id, $rs_asr_id, $rs_result){
		$this->list6->rs_sqtmdt_id 	= $rs_sqtmdt_id;
		$this->list6->rs_smdt_id 	= $rs_smdt_id;
		$this->list6->rs_asr_id 	= $rs_asr_id;
		$this->list6->rs_result 	= $rs_result;
		$this->list6->insertCheckbox();
	}
	public function qCheckbox_8($rs_sqtmdt_id, $rs_smdt_id, $rs_asr_id, $rs_result){
		$this->list6->rs_sqtmdt_id 	= $rs_sqtmdt_id;
		$this->list6->rs_smdt_id 	= $rs_smdt_id;
		$this->list6->rs_asr_id 	= $rs_asr_id;
		$this->list6->rs_result 	= $rs_result;
		$this->list6->insertCheckbox();
	}
	public function qCheckbox_2($rs_sqtmdt_id, $rs_smdt_id, $rs_asr_id, $rs_result){
		$this->list6->rs_sqtmdt_id 	= $rs_sqtmdt_id;
		$this->list6->rs_smdt_id 	= $rs_smdt_id;
		$this->list6->rs_asr_id 	= $rs_asr_id;
		$this->list6->rs_result 	= $rs_result;
		$this->list6->insertCheckbox();
	}
	public function qCheckbox_3($rs_sqtmdt_id, $rs_smdt_id, $rs_asr_id, $rs_result){
		$this->list6->rs_sqtmdt_id 	= $rs_sqtmdt_id;
		$this->list6->rs_smdt_id 	= $rs_smdt_id;
		$this->list6->rs_asr_id 	= $rs_asr_id;
		$this->list6->rs_result 	= $rs_result;
		$this->list6->insertCheckbox();
	}
	public function qCheckbox_7($rs_sqtmdt_id, $rs_smdt_id, $rs_asr_id, $rs_result){
		$this->list6->rs_sqtmdt_id 	= $rs_sqtmdt_id;
		$this->list6->rs_smdt_id 	= $rs_smdt_id;
		$this->list6->rs_asr_id 	= $rs_asr_id;
		$this->list6->rs_result 	= $rs_result;
		$this->list6->insertCheckbox();
	}
	public function qCheckbox_9($rs_sqtmdt_id, $rs_smdt_id, $rs_asr_id, $rs_result){
		$this->list6->rs_sqtmdt_id 	= $rs_sqtmdt_id;
		$this->list6->rs_smdt_id 	= $rs_smdt_id;
		$this->list6->rs_asr_id 	= $rs_asr_id;
		$this->list6->rs_result 	= $rs_result;
		$this->list6->insertCheckbox();
	}


	
	public function qOpen_2($rst_qt_id, $rst_sa_id, $rst_asr_id, $rst_text){
		$this->list2->rst_qt_id 	= $rst_qt_id;
		$this->list2->rst_sa_id 	= $rst_sa_id;
		$this->list2->rst_asr_id 	= $rst_asr_id;
		$this->list2->rst_text 		= $rst_text;
		$this->list2->insertRst();
	}

	public function qClose_2($rs_qt_id, $rs_sa_id, $rs_asr_id, $rs_score){
		$this->list2->rs_qt_id 		= $rs_qt_id;
		$this->list2->rs_sa_id 		= $rs_sa_id;
		$this->list2->rs_asr_id 	= $rs_asr_id;
		$this->list2->rs_score 		= $rs_score;
		$this->list2->insertRs();
	}

	public function qOpen_3($rst_qt_id, $rst_sa_id, $rst_asr_id, $rst_text){
		$this->list3->rst_qt_id 	= $rst_qt_id;
		$this->list3->rst_sa_id 	= $rst_sa_id;
		$this->list3->rst_asr_id 	= $rst_asr_id;
		$this->list3->rst_text 		= $rst_text;
		$this->list3->insertRst();
	}

	public function qClose_3($rs_qt_id, $rs_sa_id, $rs_asr_id, $rs_score){
		$this->list3->rs_qt_id 		= $rs_qt_id;
		$this->list3->rs_sa_id 		= $rs_sa_id;
		$this->list3->rs_asr_id 	= $rs_asr_id;
		$this->list3->rs_score 		= $rs_score;
		$this->list3->insertRs();
	}

	public function qOpen_6($rst_qt_id, $rst_sa_id, $rst_asr_id, $rst_text){
		$this->list6->rst_qt_id 	= $rst_qt_id;
		$this->list6->rst_sa_id 	= $rst_sa_id;
		$this->list6->rst_asr_id 	= $rst_asr_id;
		$this->list6->rst_text 		= $rst_text;
		$this->list6->insertRst();
	}

	public function qClose_6($rs_qt_id, $rs_sa_id, $rs_asr_id, $rs_score){
		$this->list6->rs_qt_id 		= $rs_qt_id;
		$this->list6->rs_sa_id 		= $rs_sa_id;
		$this->list6->rs_asr_id 	= $rs_asr_id;
		$this->list6->rs_score 		= $rs_score;
		$this->list6->insertRs();
	}

	public function qOpen_7($rst_qt_id, $rst_sa_id, $rst_asr_id, $rst_text){
		$this->list7->rst_qt_id 	= $rst_qt_id;
		$this->list7->rst_sa_id 	= $rst_sa_id;
		$this->list7->rst_asr_id 	= $rst_asr_id;
		$this->list7->rst_text 		= $rst_text;
		$this->list7->insertRst();
	}

	public function qClose_7($rs_qt_id, $rs_sa_id, $rs_asr_id, $rs_score){
		$this->list7->rs_qt_id 		= $rs_qt_id;
		$this->list7->rs_sa_id 		= $rs_sa_id;
		$this->list7->rs_asr_id 	= $rs_asr_id;
		$this->list7->rs_score 		= $rs_score;
		$this->list7->insertRs();
	}

	public function qOpen_8($rst_qt_id, $rst_sa_id, $rst_asr_id, $rst_text){
		$this->list8->rst_qt_id 	= $rst_qt_id;
		$this->list8->rst_sa_id 	= $rst_sa_id;
		$this->list8->rst_asr_id 	= $rst_asr_id;
		$this->list8->rst_text 		= $rst_text;
		$this->list8->insertRst();
	}

	public function qClose_8($rs_qt_id, $rs_sa_id, $rs_asr_id, $rs_score){
		$this->list8->rs_qt_id 		= $rs_qt_id;
		$this->list8->rs_sa_id 		= $rs_sa_id;
		$this->list8->rs_asr_id 	= $rs_asr_id;
		$this->list8->rs_score 		= $rs_score;
		$this->list8->insertRs();
	}

	public function qOpen_9($rst_qt_id, $rst_sa_id, $rst_asr_id, $rst_text){
		$this->list9->rst_qt_id 	= $rst_qt_id;
		$this->list9->rst_sa_id 	= $rst_sa_id;
		$this->list9->rst_asr_id 	= $rst_asr_id;
		$this->list9->rst_text 		= $rst_text;
		$this->list9->insertRst();
	}

	public function qClose_9($rs_qt_id, $rs_sa_id, $rs_asr_id, $rs_score){
		$this->list9->rs_qt_id 		= $rs_qt_id;
		$this->list9->rs_sa_id 		= $rs_sa_id;
		$this->list9->rs_asr_id 	= $rs_asr_id;
		$this->list9->rs_score 		= $rs_score;
		$this->list9->insertRs();
	}
	
	/*public function listShow3($dfp_id, $flag){
		$user = '540301003';
		$data['asse'] = $this->list3->getAll($user, $dfp_id);
		//$data['v_flag'] = $flag;
		print_r($data['asse']->result());
		$this->output($this->config->item('amp_path_regist').'v_stu_listCur',$data);
	}*/

}?>