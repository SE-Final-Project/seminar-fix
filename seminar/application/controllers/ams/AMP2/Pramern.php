<?php 
	if ( ! defined('BASEPATH')) exit('No direct script access allowed');
	require_once(dirname(__FILE__)."/Amis_con.php");

class Pramern extends Amis_con {
	private $json_data = array("status"=>false);
	
	function __construct(){
		parent::__construct();
	}
	
	public function showFormAssess(){
		$this->load->model($this->config->item("amp_path")."M_assess_form","af");
		$data['af'] = $this->af->getAFWithDFPWithASR();
		print_r($this->input->post('afId'));
		if($this->input->post('afId')){
			echo $this->input->post('afId');
			$this->af->af_id = $this->input->post('afId');
			$data['data'] = $this->af->get_by_key();
		}

		$this->load->model($this->config->item("amp_path")."M_textsection","ts");
		$data['ts'] = $this->ts->get_options('N');

		$this->output($this->config->item('amp_path').'v_showFormAssess',$data);
	}

	public function editForm(){

	}
	
	public function defineAssessForm($afId=0,$find=""){
		$this->load->model($this->config->item("amp_path")."M_ami2sr_defind_period","dfp");
		$this->dfp->dfp_af_id = $afId;
		$qu = $this->dfp->checkAsssesor2();
		$data['cnfm'] = $qu;

		$this->load->model($this->config->item("amp_path")."M_assess_form","af");
		$this->af->af_id = $afId;
		$qu = $this->af->qryAFWithTS();
		$data['af'] = $qu->row();
		$data['afid'] = $afId;
		
		$this->load->model($this->config->item("amp_path")."M_section_all","sa");
		$this->sa->sa_af_id = $afId;
		$qu = $this->sa->qrySaByAf();
		$data['sa'] = $qu->result();
		
		$data['find'] = $find;
		
		$this->load->model($this->config->item("amp_path")."M_section_modeltype","smdt");

		$this->load->model($this->config->item("amp_path")."M_section_radio","sro");
		$this->load->model($this->config->item("amp_path")."M_section_checkbox","scb");
		$this->load->model($this->config->item("amp_path")."M_section_range","srn");
		$this->load->model($this->config->item("amp_path")."M_section_text","stxt");
				
		$this->output($this->config->item('amp_path').'v_showAssessAll',$data);
		
		
	}
	
	public function insertAccessForm(){
		
	}

	public function confirmFormAssess(){
		$this->load->library('form_validation');
		$this->form_validation->set_error_delimiters('<font color="red">','</font>');
		$this->form_validation->set_rules('afId',' ','trim|required');

		if($this->form_validation->run() == true){
			$this->load->model($this->config->item("amp_path")."M_assess_form","af");
			
			if($this->input->post('afId')){
				$this->af->af_id = $this->input->post('afId');
				$this->af->af_confirm = 1;
				$this->af->af_show = 1;
				
				$this->af->confirmAssessForm();
			}
		}
		// redirect($this->config->item('amp_path')."c_formAssess/showFormAssess");
	}

	
	// public function confirmFormAssess(){
	// 	$this->load->library('form_validation');
	// 	$this->form_validation->set_error_delimiters('<font color="red">','</font>');
	// 	$this->form_validation->set_rules('afId',' ','trim|required|xss_clean');

	// 		$this->load->model($this->config->item("amp_path")."M_assess_form","af");
			
	// 			$this->af->af_id = $this->input->post('afId');
	// 			$this->af->af_confirm = 1;
	// 			$this->af->af_show = 1;
				
	// 			$this->af->confirmAssessForm();

	// }
	public function insert_formAssess(){
		$this->load->library('form_validation');
		$this->form_validation->set_error_delimiters('<font color="red">','</font>');
		$this->form_validation->set_rules('afTopic',' ','trim|required');
		$this->form_validation->set_rules('afName',' ','trim|required');
		$this->form_validation->set_rules('afExplains',' ','trim|required');
		$this->form_validation->set_rules('afDetail',' ','trim');
		$this->form_validation->set_rules('tsId',' ','trim|required');
		
		if($this->form_validation->run()){
			$this->load->model($this->config->item("amp_path")."M_assess_form","af");
			
			if(!$this->input->post('afId')){
				$this->af->af_name = $this->input->post('afName');
				$this->af->af_topic = $this->input->post('afTopic');
				$this->af->af_detail = $this->input->post('afDetail');
				$this->af->af_explains = $this->input->post('afExplains');
				$this->af->af_date = date("Y-m-d");
				$this->af->af_confirm = 0;
				$this->af->af_show = 0;
				$this->af->af_ts_id = $this->input->post('tsId');
				
				$this->af->insert();
			} else {
				$this->af->af_id = $this->input->post('afId');
				$this->af->af_name = $this->input->post('afName');
				$this->af->af_topic = $this->input->post('afTopic');
				$this->af->af_detail = $this->input->post('afDetail');
				$this->af->af_explains = $this->input->post('afExplains'); 
				$this->af->af_date = date("Y-m-d");
				$this->af->af_confirm = $this->input->post('cf');
				$this->af->af_show = $this->input->post('show');
				$this->af->af_ts_id = $this->input->post('tsId');
				
				$this->af->update();
			}
		}
		redirect($this->config->item('amp_path')."c_formAssess/showFormAssess");
	}
	
	public function copyFormAssess(){
		$this->load->model($this->config->item("amp_path")."M_assess_form","af");
		$afId = $this->af->af_id = $this->input->post('afId');
		$this->af->doCopyAssessForm();
		$sa = $this->af->getSecForCopyModelType()->result_array();
		foreach($sa as $rowSa){
			$this->af->Old_sa_id = $rowSa['sa_id'];
			$this->af->doCopySectionAll(); // copy section all
			$this->af->doCopyModelType(); //copy model type
		}//end step 1
		
		$mdt = $this->af->getModelTypeForCopyQT()->result_array();
		foreach($mdt as $rowMdt){
			$this->af->New_sa_id = $rowMdt['new_sa_id'];
			$this->af->New_mdt_id = $rowMdt['new_smdt_id'];
			$this->af->Old_sa_id = $rowMdt['old_sa_id'];
			$this->af->Old_mdt_id = $rowMdt['old_smdt_id'];
			$type = $rowMdt['type'];
			$this->af->doCopyQt($type);
			//step 2 copy question
					
					$before = $this->af->BeforeUpdateParentQT($type)->result_array();
					foreach($before as $rowUp){					
						$this->af->New_parent_id = $rowUp['new_id'];
						$this->af->New_sa_id = $rowUp['new_sa'];
						$this->af->New_mdt_id = $rowUp['new_mdt'];
						$this->af->Old_parent_id = $rowUp['oldId'];
						$this->af->updateParentQT($type);					
					}//step 3 update parent question

		}			
		redirect($this->config->item('amp_path')."c_formAssess/showFormAssess");
	}
	
	public function delete_formAssess(){
		//$this->af->af_id = $this->input->post('afId');
		$this->load->model($this->config->item("amp_path")."M_assess_form","af");
		$this->af->af_id = $this->input->post('afId');
		$this->af->delete();
		redirect($this->config->item('amp_path')."c_formAssess/showFormAssess");
	}

	public function showExAss($afId=0,$psId=0){
		$data['adp'] = NULL;
		$data['pre'] = NULL;
		$data['mc'] = NULL;
		$data['comment_p'] =NULL;
		//echo $psId;die;
		//$afId = $this->input->post('afId');
		$data['psId'] = $psId; // Id นิสิต
		$data['afId'] = $afId; // Id ประเมิน
		
		$this->load->model($this->config->item("sms_folder")."M_sms_evaluation","idtu");
		$this->load->model($this->config->item("amp_path")."M_sms_summary","sm");
		
		
		#----- 6 / 3 / 2560 -----
		#----- Nattachai nuplak -----
		#About bar on top page
		# get Name,student number,index and samminar-name show on Top in page.
		
		$idname = $this->idtu->search_studen_by_id($psId)->row()->ps_code;
		$name = $this->idtu->search_studen_by_id($psId)->row()->ps_name;
		$pro_title = $this->idtu->search_studen_by_id($psId)->row()->pro_title;
		$jou_title = $this->idtu->search_studen_by_id($psId)->row()->jou_title;
		$pro_index = $this->idtu->search_studen_by_id($psId)->row()->pro_index;
		$jou_index = $this->idtu->search_studen_by_id($psId)->row()->jou_index;
		if($pro_title == NULL){
			$data['title'] = $jou_title;
			$data['index'] = $jou_index;
			//echo "jou_title  :     ".$jou_title." <br> jou_index :       ".$jou_index;die;
		}else{
			$data['title'] = $pro_title;
			$data['index'] = $pro_index;
			//echo "pro_title  :     ".$pro_title." <br> pro_index :       ".$pro_index;die;
		}
		$pro_name = $this->idtu->search_studen_by_id($psId)->row()->pro_name;
		$pau = $this->idtu->search_studen_by_id($psId);
		
		//echo $this->idtu->db_SMS->last_query(); die;
		$data['pau'] = $pau;
		$data['pro_name'] = $pro_name;
		$data['idname'] = $idname;
		$data['name'] = $name;
		
		# End about bar on top page
		#------------------------
		
		if($afId == 125){
			$ad = NULL;
			$session_usId = $this->session->userdata("UsID"); // id อาจารย์
			//echo $session_usId;die;
			$this->sm->col_ps_id = $psId;
			$this->sm->pres_t = $session_usId;
			
			$ad = $this->sm->get_student_pre();
			//echo $this->sm->db->last_query(); die;
			if($ad->num_rows() != 0){
				
				$dt_adp = array();
				
				foreach($ad->result() as $row){
					$dt_adp[0] 	=   $row->pre1_1;
					$dt_adp[1] 	=   $row->pre1_2;
					$dt_adp[2] 	=   $row->pre2_1;
					$dt_adp[3] 	=   $row->pre2_2;
					$dt_adp[4] 	=   $row->pre2_3;
					$dt_adp[5] 	=   $row->pre2_4;
					$dt_adp[6] 	=   $row->pre3_1;
					$dt_adp[7] 	=   $row->pre3_2;
					$dt_adp[8] 	=   $row->pre3_3;
					$dt_adp[9] 	=   $row->pre3_4;
					$dt_adp[10] =  	$row->pre3_5;
					$dt_adp[11] =   $row->pre4_1;
			}
				//echo $row->pre1_1." ".$row->pre1_2." ".$row->pre2_1." ".$row->pre2_2." ".$row->pre2_3." ".$row->pre2_4." ".$row->pre3_1." ".$row->pre3_2;
				//echo " ".$row->pre3_3." ".$row->pre3_4." ".$row->pre3_5." ".$row->pre4_1;
			//$data['comment_p'] = $row->pre5_1;
			$data['pre'] = $dt_adp;
			}
			
		}else if($afId == 126){
			// อาจารที่ปรึกษา

			$this->sm->col_ps_id = $psId;
			$ad = $this->sm->get_student_ad();
			//echo $this->sm->db->last_query(); die;
			if($ad->num_rows() != 0){
			$dt_adp = array();
			
			foreach($ad->result() as $row){
				
			}
			
			for($i = 1 ; $i <= 2 ; $i++){
				for($j = 0; $j < 5*$i; $j++){
					$j = $j+1;
					$adp = "adp".$i."_".$j;
					//echo $row->$adp;
					array_push($dt_adp, $row->$adp);
					
					$j = $j - 1;
					
				}
			}
			//$data['comment_p'] = $row->adp3_1;
			$data['adp'] = $dt_adp;
			}
			//die;
			
		}else if($afId == 127){
			$session_usId = $this->session->userdata("UsID"); // id อาจารย์
			$this->sm->mc_t = $session_usId;
			$this->sm->col_ps_id = $psId;
			$ad = $this->sm->get_student_mc();
			if($ad->num_rows() != 0){
			
			$dt_adp = array();
			
			foreach($ad->result() as $row){
				
			}
			
			//echo $this->sm->db->last_query(); die;
				for($j = 0; $j < 5; $j++){
					$j = $j+1;
					$adp = "mc1_".$j;
					//echo $row->$adp;
					array_push($dt_adp, $row->$adp);
					
					$j = $j - 1;
					
				}
				    
			$data['comment_p'] = $row->mc2_1;
			$data['mc'] = $dt_adp;
			}
		}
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

		$this->output($this->config->item('amp_path').'v_pramern',$data);
	}
	public function save_score(){
		
		$this->load->model($this->config->item("amp_path")."M_adviser","adv");
		$this->load->model($this->config->item("amp_path")."M_adv_p1","adp1");
		$this->load->model($this->config->item("amp_path")."M_adv_p2","adp2");
		$this->load->model($this->config->item("amp_path")."M_adv_p3","adp3");
		
		$this->load->model($this->config->item("amp_path")."M_pre","pre");
		$this->load->model($this->config->item("amp_path")."M_pre_p1","pre1");
		$this->load->model($this->config->item("amp_path")."M_pre_p2","pre2");
		$this->load->model($this->config->item("amp_path")."M_pre_p3","pre3");
		$this->load->model($this->config->item("amp_path")."M_pre_p4","pre4");
		$this->load->model($this->config->item("amp_path")."M_pre_p5","pre5");
		
		$this->load->model($this->config->item("amp_path")."M_mc","mc");
		$this->load->model($this->config->item("amp_path")."M_mc_p1","mc1");
		$this->load->model($this->config->item("amp_path")."M_mc_p2","mc2");
		
		$this->load->model($this->config->item("amp_path")."M_col","col");
		$this->load->model($this->config->item("amp_path")."M_sms_summary","sm");
		$this->load->model($this->config->item("sms_folder")."m_sms_person","ps");
		
		$afId = $this->input->post("afId"); // id แบบประเมิน
			
		if($afId == 126){
		
			$score = array();
			$sa_tp_id = array();
			$session_usId = $this->session->userdata("UsID"); // id อาจารย์
			$count = $this->input->post("count"); // นับจำนวนรอบที่ต้องวน
			$num = $this->input->post("num");
			$psId = $this->input->post("psId"); // id นิสิต
			$comment = $this->input->post("comment");
			echo "อาจารย์ ".$session_usId." นิสิต ".$psId." แบบประเมิน ".$afId.'<br>'; // id อาจารย์ id นิสิต id แบบประเมิน
			for($i=0; $i<$count; $i++){
				array_push($score, $this->input->post('radio'.$i));
				echo $i." คะแนน ".$score[$i];echo '<br>'; //คะแนน
			}
			
			for($i=0; $i<$num; $i++){
				array_push($sa_tp_id, $this->input->post('sa_tp_id'.$i));
				echo $i." ".$sa_tp_id[$i];echo '<br>';//ส่วนทั้งหมด วันตาม num
			}
			
			$this->sm->col_ps_id = $psId;
			$ad = $this->sm->get_student_ad();
			//echo $this->sm->db->last_query(); die;
			if($ad->num_rows() != 0){
				foreach($ad->result() as $row){
					//echo $row->adv_id; die;
				}
				$this->sm->adp1_1 = $score[0];
				$this->sm->adp1_2 = $score[1];
				$this->sm->adp1_3 = $score[2];
				$this->sm->adp1_4 = $score[3];
				$this->sm->adp1_5 = $score[4];
				$this->sm->adp2_1 = $score[5];
				$this->sm->adp2_2 = $score[6];
				$this->sm->adp2_3 = $score[7];
				$this->sm->adp2_4 = $score[8];
				$this->sm->adp2_5 = $score[9];
				$this->sm->adp2_6 = $score[10];
				$this->sm->adp2_7 = $score[11];
				$this->sm->adp2_8 = $score[12];
				$this->sm->adp2_9 = $score[13];
				$this->sm->adp2_10 = $score[14];
				$this->sm->adp3_1 = $comment;
				$this->sm->update_adv();
			}
			else{
				//echo "mos";die;
				$this->adp1->adp1_id = "";
				$this->adp1->adp1_p = $sa_tp_id[0];
				$this->adp1->adp1_1 = $score[0];
				$this->adp1->adp1_2 = $score[1];
				$this->adp1->adp1_3 = $score[2];
				$this->adp1->adp1_4 = $score[3];
				$this->adp1->adp1_5 = $score[4];
				$this->adp1->insert();
				$last1 = $this->adp1->last_insert_id;
				
				$this->adp2->adp2_id = "";
				$this->adp2->adp2_p = $sa_tp_id[1];
				$this->adp2->adp2_1 = $score[5];
				$this->adp2->adp2_2 = $score[6];
				$this->adp2->adp2_3 = $score[7];
				$this->adp2->adp2_4 = $score[8];
				$this->adp2->adp2_5 = $score[9];
				$this->adp2->adp2_6 = $score[10];
				$this->adp2->adp2_7 = $score[11];
				$this->adp2->adp2_8 = $score[12];
				$this->adp2->adp2_9 = $score[13];
				$this->adp2->adp2_10 = $score[14];
				$this->adp2->insert();
				$last2 = $this->adp2->last_insert_id;
				
				$this->adp3->adp3_id = "";
				$this->adp3->adp3_p = "1";
				$this->adp3->adp3_1 = $comment;
				$this->adp3->insert();
				$last3 = $this->adp3->last_insert_id;
						
				$this->adv->adv_id = "";
				$this->adv->adv_1 = $last1;
				$this->adv->adv_2 = $last2;
				$this->adv->adv_3 = $last3;
				$this->adv->adv_t = $session_usId;
				$this->adv->insert();
				$ex1 = $this->adv->last_insert_id;
				
				$this->col->col_id = "";
				$this->col->col_ps_id = $psId;
				$this->col->col_adv_id = $ex1;
				$this->col->col_status = "Y";
				$this->col->insert();
			}
			redirect($this->config->item("sms_folder").'evaluation');
			//header("Location: https://10.51.4.17/TSP57/SEMs/index.php/sam/evaluation/showEv/1");
		
		}else if($afId == 125){
			
			$comment = $this->input->post("comment");
			$score = array();
			$sa_tp_id = array();
			$session_usId = $this->session->userdata("UsID"); // id อาจารย์
			$count = $this->input->post("count"); // นับจำนวนรอบที่ต้องวน
			$num = $this->input->post("num");
			$psId = $this->input->post("psId"); // id นิสิต
			$afId = $this->input->post("afId"); // id แบบประเมิน
			echo "อาจารย์ ".$session_usId." นิสิต ".$psId." แบบประเมิน ".$afId.'<br>'; // id อาจารย์ id นิสิต id แบบประเมิน
			for($i=0; $i<$count; $i++){
				array_push($score, $this->input->post('radio'.$i));
				echo $i." คะแนน ".$score[$i];echo '<br>'; //คะแนน
			}
			
			for($i=0; $i<$num; $i++){
				array_push($sa_tp_id, $this->input->post('sa_tp_id'.$i));
				echo $i." ".$sa_tp_id[$i];echo '<br>';//ส่วนทั้งหมด วันตาม num
			}
			
			$this->sm->col_ps_id = $psId;
			$this->sm->pres_t = $session_usId;
			$ad = $this->sm->get_student_pre();
			//echo $this->sm->db->last_query(); die;
			if($ad->num_rows() != 0){
				foreach($ad->result() as $row){
					//echo $row->pres_id; die;
				}
				$this->sm->pre1_1 = $score[0];
				$this->sm->pre1_2 = $score[1];
				$this->sm->pre2_1 = $score[2];
				$this->sm->pre2_2 = $score[3];
				$this->sm->pre2_3 = $score[4];
				$this->sm->pre2_4 = $score[5];
				$this->sm->pre3_1 = $score[6];
				$this->sm->pre3_2 = $score[7];
				$this->sm->pre3_3 = $score[8];
				$this->sm->pre3_4 = $score[9];
				$this->sm->pre3_5 = $score[10];
				$this->sm->pre4_1 = $score[11];
				$this->sm->pre5_1 = $comment;
				$this->sm->update_pre();
				
			}else{
					//echo "mos" ;die;	
					$this->pre1->pre1_id = "";
					$this->pre1->pre1_p = $sa_tp_id[0];
					$this->pre1->pre1_1 = $score[0];
					$this->pre1->pre1_2 = $score[1];
					$this->pre1->insert();
					$last4 = $this->pre1->last_insert_id;
					
					$this->pre2->pre2_id = "";
					$this->pre2->pre2_p = $sa_tp_id[1];
					$this->pre2->pre2_1 = $score[2];
					$this->pre2->pre2_2 = $score[3];
					$this->pre2->pre2_3 = $score[4];
					$this->pre2->pre2_4 = $score[5];
					$this->pre2->insert();
					$last5 = $this->pre2->last_insert_id;
					
					$this->pre3->pre3_id = "";
					$this->pre3->pre3_p = $sa_tp_id[2];
					$this->pre3->pre3_1 = $score[6];
					$this->pre3->pre3_2 = $score[7];
					$this->pre3->pre3_3 = $score[8];
					$this->pre3->pre3_4 = $score[9];
					$this->pre3->pre3_5 = $score[10];
					$this->pre3->insert();
					$last6 = $this->pre3->last_insert_id;
					
					$this->pre4->pre4_id = "";
					$this->pre4->pre4_p = $sa_tp_id[3];
					$this->pre4->pre4_1 = $score[11];
					$this->pre4->insert();
					$last7 = $this->pre4->last_insert_id;
					
					$this->pre5->pre5_id = "";
					$this->pre5->pre5_p = "1";
					$this->pre5->pre5_1 = $comment;
					$this->pre5->insert();
					$last8 = $this->pre5->last_insert_id;
					
					$this->pre->pres_id = "";
					$this->pre->pres_1 = $last4;
					$this->pre->pres_2 = $last5;
					$this->pre->pres_3 = $last6;
					$this->pre->pres_4 = $last7;
					$this->pre->pres_5 = $last8;
					$this->pre->pres_t = $session_usId;
					$this->pre->insert();
					$ex2 = $this->pre->last_insert_id;
					
					$this->col->col_id = "";
					$this->col->col_ps_id = $psId;
					$this->col->col_pres_id = $ex2;
					$this->col->col_status = "Y";
					$this->col->insert();
			}
			header("Location: https://10.51.4.17/TSP57/SEMs/index.php/sam/evaluation/showEv/2");
			
		}else if($afId == 127){
			
			$comment = $this->input->post("comment");
			$score = array();
			$sa_tp_id = array();
			$session_usId = $this->session->userdata("UsID"); // id อาจารย์
			$count = $this->input->post("count"); // นับจำนวนรอบที่ต้องวน
			$num = $this->input->post("num");
			$psId = $this->input->post("psId"); // id นิสิต
			$afId = $this->input->post("afId"); // id แบบประเมิน
			//echo "อาจารย์ ".$session_usId." นิสิต ".$psId." แบบประเมิน ".$afId.'<br>'; // id อาจารย์ id นิสิต id แบบประเมิน
			for($i=0; $i<$count; $i++){
				array_push($score, $this->input->post('radio'.$i));
				//echo $i." คะแนน ".$score[$i];echo '<br>'; //คะแนน
			}
			
			for($i=0; $i<$num; $i++){
				array_push($sa_tp_id, $this->input->post('sa_tp_id'.$i));
				//echo $i." ".$sa_tp_id[$i];echo '<br>';//ส่วนทั้งหมด วันตาม num
			}
			$this->sm->mc_t = $session_usId;
			$this->sm->col_ps_id = $psId;
			$ad = $this->sm->get_student_mc();
			/*if($ad->num_rows() != 0){
				foreach($ad->result() as $row){
					//echo "mc1_id =".$row->mc1_id;
					$this->sm->mc1_id = $row->mc1_id;
					$this->sm->mc1_1 = $score[0];
					$this->sm->mc1_2 = $score[1];
					$this->sm->mc1_3 = $score[2];
					$this->sm->mc1_4 = $score[3];
					$this->sm->mc1_5 = $score[4];
					$this->sm->mc2_1 = $comment;
					$this->sm->update_mc();
					//echo $this->sm->db->last_query(); 
					header("Location: https://10.51.4.17/TSP57/SEMs/index.php/sam/evaluation/showEv/3");
				}
				
			}else{*/ // mc ไม่ update คะแนน insert ใหม่แล้วเอามาคิดเฉลี่ยแทน
			//echo "mos" ; die;
			$this->mc1->mc1_id = "";
			$this->mc1->mc1_p = $sa_tp_id[0];
			$this->mc1->mc1_1 = $score[0];
			$this->mc1->mc1_2 = $score[1];
			$this->mc1->mc1_3 = $score[2];
			$this->mc1->mc1_4 = $score[3];
			$this->mc1->mc1_5 = $score[4];
			
			$this->mc1->insert();
			$last9 = $this->mc1->last_insert_id;
			
			$this->mc2->mc2_id = "";
			$this->mc2->mc2_p = "1";
			$this->mc2->mc2_1 = $comment;
			
			$this->mc2->insert();
			$last10 = $this->mc2->last_insert_id;
			
			$this->mc->mc_id = "";
			$this->mc->mc_1 = $last9;
			$this->mc->mc_2 = $last10;
			$this->mc->mc_t = $session_usId;
			
			$this->mc->insert();
			$ex3 = $this->mc->last_insert_id;
			
			$this->col->col_id = "";
			$this->col->col_ps_id = $psId;
			$this->col->col_mc_id = $ex3;
			$this->col->col_status = "Y";
			$this->col->insert();
			//}
			header("Location: https://10.51.4.17/TSP57/SEMs/index.php/sam/evaluation/showEv/3");
			
		}
		
		
	}
	
	function checkName(){
		$this->load->model($this->config->item("amp_path")."M_assess_form","af"); //load model
		$this->af->af_name = $this->input->post('afName'); 
		
		$qu = $this->af->getRowName();
		$row = $qu->num_rows();
		if($row > 0){
			echo "true";
		}else{
			echo "false";
		}
		
	}
	
	function totalScore(){
		//echo "totalScore";
		$this->load->model($this->config->item("amp_path")."M_sms_summary","sm");
		$ad = $this->sm->get_allstudent_ad();
		$ac = $this->sm->get_allstudent_ad();
		//echo $ad->num_rows();
		if($ad->num_rows() != 0){
			$dt_adp = array();
			$num = 0;
			$total = 0;
			$cc = 0;
			
			foreach($ad->result() as $row){
				//echo ++$num." ";$row->ps_code." ".
				//echo $row->ps_name;
			foreach($ac->result() as $crow){
				if ($row->ps_code == $crow->ps_code){
					$cc++;
				}
			}
				if($cc > 1){
					echo ":::::::::::";
				}
				$cc = 0;
				for($i = 1 ; $i <= 2 ; $i++){
				for($j = 0; $j < 5*$i; $j++){
					$j = $j+1;
					$adp = "adp".$i."_".$j;
					//echo $row->$adp." ";
					$total = $total+$row->$adp;
					array_push($dt_adp, $row->$adp);
					
					$j = $j - 1;
					
				}
				
			}
				//echo " (".$total."*70)/75 = ";
				$total = ($total*70)/75;
				echo number_format($total, 2, '.', '');
				//echo "%";
				$total = 0;
				echo "<br>";
			}
			
			
			//$data['comment_p'] = $row->adp3_1;
			$data['adp'] = $dt_adp;
			}
	}
	function totalScorepre(){
		
		$this->load->model($this->config->item("amp_path")."M_sms_summary","sm");
		$pre = $this->sm->get_allstudent_pre();
	
		
		$num = 0;
		$total_p1 = 0;
		$total_p2 = 0;
		$total_p3 = 0;
		$total_p4 = 0;
		$total = 0;
		$check = 0;
		$count = 0;
		//echo $pre->num_rows();
		if($pre->num_rows() != 0){
				
				$dt_adp = array();
				$num_nisit = array();
				$canan = array();
				$num_count = array();
				foreach($pre->result() as $row){
					//a:
					
					$dt_adp[0] 	=   $row->pre1_1;
					$dt_adp[1] 	=   $row->pre1_2;
				 	$dt_adp[2] 	=   $row->pre2_1;
					$dt_adp[3] 	=   $row->pre2_2;
					$dt_adp[4] 	=   $row->pre2_3;
					$dt_adp[5] 	=   $row->pre2_4;
					$dt_adp[6] 	=   $row->pre3_1;
					$dt_adp[7] 	=   $row->pre3_2;
					$dt_adp[8] 	=   $row->pre3_3;
					$dt_adp[9] 	=   $row->pre3_4;
					$dt_adp[10] =  	$row->pre3_5;
					$dt_adp[11] =   $row->pre4_1; 
				
					 for($i=0 ; $i<12 ; $i++){
						if($i == 0 || $i == 1){
							
							$total_p1 = $total_p1 + $dt_adp[$i];
						}else if($i == 2 || $i == 3 || $i == 4 || $i == 5){
							$total_p2 = $total_p2 + $dt_adp[$i];
						}else if($i == 6 || $i == 7 || $i == 8 || $i == 9 || $i == 10){
							$total_p3 = $total_p3 + $dt_adp[$i];
						}else if($i == 11){
							$total_p4 = $total_p4 + $dt_adp[$i];
						}
							
					} 
						
						
						//echo $row->ps_code." ".$row->pre1_1." ".$row->pre1_2." ".$row->pre2_1." ".$row->pre2_2." ".$row->pre2_3." ".$row->pre2_4." ".$row->pre3_1." ".$row->pre3_2;
						//echo " ".$row->pre3_3." ".$row->pre3_4." ".$row->pre3_5." ".$row->pre4_1;
							
					
					
					if($check != $row->ps_code){
						
						array_push($num_nisit, $row->ps_code);
						if($total != 0){
							
							array_push($num_count, $count);
							array_push($canan, $total);
						}
						$total = 0;
						$count = 0;
						$check = $row->ps_code;
						
					}
					foreach($pre->result() as $cc){
						
						if($row->ps_code == $cc->ps_code){
							
							$total = $total + $total_p3;
							$count++;
							
							goto a;
							
						}else{
							
						}
					}
					
					a:
					
					
				//echo " ".$total_p1." ".$total_p2." ".$total_p3." ".$total_p4;
				//$total = $total_p1+$total_p2+$total_p3+$total_p4;
				
				//echo "<br>";
				$total_p1 = 0;
				$total_p2 = 0;
				$total_p3 = 0;
				$total_p4 = 0;
				
				//}
				//
				
				
				
			}
			//echo $count;
			array_push($num_count, $count);
			array_push($canan, $total);
			$total = 0;	
		
	}
	
	for($i = 0; $i < count($canan); $i++){
		//$canan[$i] = (($canan[$i]/$num_count[$i])*30)/20; //1
		//$canan[$i] = (($canan[$i]/$num_count[$i])*30)/20; //2
		$canan[$i] = (($canan[$i]/$num_count[$i])*7.5)/25; //3
		//$canan[$i] = (($canan[$i]/$num_count[$i])*7.5)/5; //4
		$canan[$i] = number_format($canan[$i], 2, '.', '');
		echo ($i+1)." ".$canan[$i]."  ".$num_nisit[$i]." ".$num_count[$i].'<br>';//
	}
	
	}
	function totalScoreMc(){
		$this->load->model($this->config->item("amp_path")."M_sms_summary","sm");
		$mc = $this->sm->get_allstudent_mc();
		//echo $mc->num_rows();
		$num_nisit = array();
		$canan = array();
		$score = array();
		$num_count = array();
		$total = 0;
		$count = 0;
		$check = 0;
		$total_m = 0;
		if($mc->num_rows() != 0){
				foreach($mc->result() as $row){
					
					$score[0] = $row->mc1_1; 
					$score[1] = $row->mc1_2;
					$score[2] = $row->mc1_3;
					$score[3] = $row->mc1_4;
					$score[4] = $row->mc1_5;
					//echo $row->ps_code.'<br>';
					for($i=0 ; $i<5 ; $i++){
						$total_m = $total_m + $score[$i];
					}
					if($check != $row->ps_code){
						
						array_push($num_nisit, $row->ps_code);
						if($total != 0){
							
							array_push($num_count, $count);
							array_push($canan, $total);
						}
						$total = 0;
						$count = 0;
						$check = $row->ps_code;
						
					}
					foreach($mc->result() as $cc){
						
						if($row->ps_code == $cc->ps_code){
							
							$total = $total + $total_m;
							
							$count++;
							
							goto a;
							
						}else{
							
						}
					}
					
					a:
					 $total_m = 0;
					
				}
				array_push($num_count, $count);
				array_push($canan, $total);
				
				for($i = 0; $i < count($canan); $i++){
					//$canan[$i] = (($canan[$i]/$num_count[$i])*30)/20; //1
					//$canan[$i] = (($canan[$i]/$num_count[$i])*30)/20; //2
					//$canan[$i] = (($canan[$i]/$num_count[$i])*7.5)/25; //3
					//$canan[$i] = (($canan[$i]/$num_count[$i])*7.5)/5; //4
					//$canan[$i] = number_format($canan[$i], 2, '.', '');
					echo ($i+1)." ".$canan[$i]."  ".$num_nisit[$i]." ".$num_count[$i].'<br>';//
				}
		}
		
		
	}
	
}
