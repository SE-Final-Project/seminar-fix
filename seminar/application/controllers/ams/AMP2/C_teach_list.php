<?php 
	if ( ! defined('BASEPATH')) exit('No direct script access allowed');
	require_once(dirname(__FILE__)."/Amis_con.php");
class C_teach_list extends Amis_con {
	private $prsId;	
	private $nameAss;

	function __construct(){
		parent::__construct();
		$this->load->model($this->config->item("amp_path")."m_teach_listassess_4","list4");
		
		$prsCode = $this->session->userdata('UsPsCode');

		$getPrsId = $this->list4->getPrsId($prsCode)->row();

		$this->prsId =  $getPrsId->prsId;
	}
	
	function show(){
		$data['list4'] = $this->list4->getPeriod($this->prsId);
		$this->output($this->config->item('amp_path').'v_teach_showlist',$data);
	}

	public function assessForm_4($dfp_id, $af_id){
		$data['flag'] = '4';
		
		$data['dfp_id'] 	= $dfp_id;
		$data['prs_id'] 	= $this->prsId;

		$this->load->model($this->config->item("amp_path")."M_Assess_form","af");
		$this->af->af_id = $af_id;
		$data['af'] = $this->af->qryAFWithTS()->row();

		$this->load->model($this->config->item("amp_path")."M_Section_all","sa");
		$this->sa->sa_af_id = $af_id;		
		$data['sa'] = $this->sa->qrySaByAf()->result();

		$data['rubric'] = $this->list4->getRubric($af_id);
		$data['scoring'] = $this->list4->getScor($af_id);
		
		$this->load->model($this->config->item("amp_path")."M_Section_modeltype","smdt");

		$this->load->model($this->config->item("amp_path")."M_section_radio","sro");
		$this->load->model($this->config->item("amp_path")."M_section_checkbox","scb");
		$this->load->model($this->config->item("amp_path")."M_section_range","srn");
		$this->load->model($this->config->item("amp_path")."M_section_text","stxt");

		$this->output($this->config->item('amp_path').'v_teach_assessForm',$data);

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
		$asr_ag_id 		= $this->input->post('asr_ag_id');
		$asr_crs_id    	= $this->input->post('asr_crs_id');

		echo $asr_dfp_id." ".$asr_prs_id;


		if($flag == 4){
			$this->list4->asr_dfp_id 	= $asr_dfp_id;
			$this->list4->asr_cur_id 	= $asr_cur_id;
			$this->list4->asr_co_id 	= $asr_co_id;
			$this->list4->asr_tt_id 	= $asr_tt_id;
			$this->list4->asr_prs_id 	= $asr_prs_id;
			$this->list4->asr_ssm_sy_id = $asr_ssm_sy_id;
			$this->list4->asr_mep_id 	= $asr_mep_id;
			$this->list4->asr_sep_id 	= $asr_sep_id;
			$this->list4->asr_ag_id 	= $asr_ag_id;
			$this->list4->asr_crs_id 	= $asr_crs_id;
			$this->list4->insertAsr();

			$last_q_asr = $this->list4->last_insert_id;	
			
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
			redirect('/AMP/c_teach_list/show/', 'refresh');
			
		}
	}

	public function qRadio($flag, $rs_sqtmdt_id, $rs_smdt_id, $rs_asr_id, $rs_result){
		if($flag == 4){
			$this->list4->rs_sqtmdt_id 	= $rs_sqtmdt_id;
			$this->list4->rs_smdt_id 	= $rs_smdt_id;
			$this->list4->rs_asr_id 	= $rs_asr_id;
			$this->list4->rs_result 	= $rs_result;
			//$this->list6->rs_dfp_id 	= $rs_dfp_id;
			$this->list4->insertRadio();
		}
	}

	public function qRange($flag, $rs_sqtmdt_id, $rs_smdt_id, $rs_asr_id, $rs_result){
		if($flag == 4){
			$this->list4->rs_sqtmdt_id 	= $rs_sqtmdt_id;
			$this->list4->rs_smdt_id 	= $rs_smdt_id;
			$this->list4->rs_asr_id 	= $rs_asr_id;
			$this->list4->rs_result 	= $rs_result;
			//$this->list6->rs_dfp_id 	= $rs_dfp_id;
			$this->list4->insertRange();
		}
	}
	

	public function qText($flag, $rs_sqtmdt_id, $rs_smdt_id, $rs_asr_id, $rs_result){
		if($flag == 4){
			$this->list4->rs_sqtmdt_id 	= $rs_sqtmdt_id;
			$this->list4->rs_smdt_id 	= $rs_smdt_id;
			$this->list4->rs_asr_id 	= $rs_asr_id;
			$this->list4->rs_result 	= $rs_result;
			//$this->list6->rs_dfp_id 	= $rs_dfp_id;
			$this->list4->insertText();
		}
	}


	public function qCheckbox($flag, $rs_sqtmdt_id, $rs_smdt_id, $rs_asr_id, $rs_result){
		if($flag == 4){
			$this->list4->rs_sqtmdt_id 	= $rs_sqtmdt_id;
			$this->list4->rs_smdt_id 	= $rs_smdt_id;
			$this->list4->rs_asr_id 	= $rs_asr_id;
			$this->list4->rs_result 	= $rs_result;
			//$this->list6->rs_dfp_id 	= $rs_dfp_id;
			$this->list4->insertCheckbox();
		}
	}

}?>