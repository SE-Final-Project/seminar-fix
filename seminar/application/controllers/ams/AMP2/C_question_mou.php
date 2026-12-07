<?php 
	if ( ! defined('BASEPATH')) exit('No direct script access allowed');
	require_once(dirname(__FILE__)."/Amis_con.php");
	
class C_Question_mou extends Amis_con {
	private $json_data = array("status"=>false);
	
	public function showQuestion(){
		$this->load->model($this->config->item("amp_path")."m_question_mou","qt");
		$data['qt'] = $this->qt->qryQtUsed();
		$this->output($this->config->item('amp_path').'v_showQuestion',$data);		
	}
	public function delete_question_detail(){
		$qtId = $this->input->post('qtId');
		$this->load->model($this->config->item("amp_path")."m_question_mou","qt");
		$this->qt->qt_id = $qtId;
		$this->qt->delete();
		redirect($this->config->item("amp_path")."c_question/showQuestion");
	}
	
	
		
	
	public function addOpenQuestion($cnfm=0,$saId=null,$smdtId=null,$sqtmdtId=null){
		$this->load->model($this->config->item("amp_path")."M_section_all","sa");
		$this->sa->sa_id = $saId;
		print_r($this->input->post()); die;
		$data['sa'] = $this->sa->get_by_key()->row();
		$data['saId']=$saId;
		$this->load->model($this->config->item("amp_path")."M_section_modeltype","smdt");
		$this->smdt->smdt_id = $smdtId;

		$data['smdt'] = $this->smdt->get_by_key()->row();
		$this->load->model($this->config->item("amp_path")."m_question_mou","qt");
		$qu = $this->qt->getAll();
		$data['listQuestion'] = json_encode($qu->result());
		
		if(!empty($sqtmdtId)){
			$this->load->model($this->config->item("amp_path")."M_section_text","stxt");
			$this->stxt->sqtmdt_id = $sqtmdtId;
			$qu = $this->stxt->qrySqtmdtWithQt();
			$data['sqtmdt'] = $qu->row();
		}
		$data['cnfm'] = $cnfm;
		
		$this->output_fancy($this->config->item('amp_path').'v_addOpenQuestion_mou',$data);
	}
	
	
	public function showallQueation(){
		
		$this->load->model($this->config->item("amp_path")."m_question_mou","qt");
		$data['qt'] = $this->qt->getshowQueation();
		$this->output($this->config->item('amp_path').'v_update_queation',$data);		
	
	}
	public function updateQueation(){
		$data['queation'] = "A";
		$this->load->model($this->config->item("amp_path")."m_question_mou","qt");
		$detail="";
		$negative="";
		$id=301;
		echo $this->qt->editQueation($detail,$negative,$id);
		
		
		
		
		
		
		$this->output_fancy($this->config->item('amp_path').'v_update_queation',$data);
		
	}

	public function addCloseQuestion($cnfm=0,$saId=null,$smdtId=null,$sqtmdtId=null){
		$this->load->model($this->config->item("amp_path")."M_section_all","sa");
		$this->sa->sa_id = $saId;
		$data['sa'] = $this->sa->get_by_key()->row();
		
		$this->load->model($this->config->item("amp_path")."M_section_modeltype","smdt");
		$this->smdt->smdt_id = $smdtId;
		$data['smdt'] = $this->smdt->get_by_key()->row();
		
		$this->load->model($this->config->item("amp_path")."m_question_mou","qt");
		$qu = $this->qt->getAll();
		$data['listQuestion'] = json_encode($qu->result());
		
		if(!empty($sqtmdtId)){
			$modelQt = "";
			switch($data['smdt']->smdt_mdt_id){
				case '1' : $this->load->model($this->config->item("amp_path")."M_section_radio","sro");
					$modelQt = $this->sro;
				break;
				case '2' : $this->load->model($this->config->item("amp_path")."M_section_checkbox","scb");
					$modelQt = $this->scb;
				break;
				case '3' : $this->load->model($this->config->item("amp_path")."M_section_range","srn");
					$modelQt = $this->srn;
				break;
				default : $this->load->model($this->config->item("amp_path")."M_section_radio","sro");
					$modelQt = $this->sro;
				break;
			}

			$modelQt->sqtmdt_id = $sqtmdtId;
			$modelQt->sqtmdt_parent = $sqtmdtId;
			$qu = $modelQt->qrySqtmdtWithQtWithSub();
			$data['sqtmdt'] = $qu->result();
		}
		
		$data['cnfm'] = $cnfm;
		
		$this->output_fancy($this->config->item('amp_path').'v_addCloseQuestion_mou',$data);
	}
	
	public function insert_closeQuestion(){
		$this->load->library('form_validation');
		$this->form_validation->set_error_delimiters('<font color="red">','</font>');
		$this->form_validation->set_rules('saId',' ','trim|required|xss_clean');
		//$this->form_validation->set_rules('ssId',' ','trim|required|xss_clean');
		$this->form_validation->set_rules('smdtId',' ','trim|required|xss_clean');
		$this->form_validation->set_rules('mdtId',' ','trim|required|xss_clean');
		//print_r($this->input->post());
		$mdtId = $this->input->post('mdtId');
		if($this->form_validation->run()){
			$this->db->trans_begin();
			$this->load->model($this->config->item("amp_path")."m_question_mou","qt");
			
			$modelQt = "";
			switch($mdtId){
				case '1' : $this->load->model($this->config->item("amp_path")."M_section_radio","sro");
					$modelQt = $this->sro;
				break;
				case '2' : $this->load->model($this->config->item("amp_path")."M_section_checkbox","scb");
					$modelQt = $this->scb;
				break;
				case '3' : $this->load->model($this->config->item("amp_path")."M_section_range","srn");
					$modelQt = $this->srn;
				break;
				default : $this->load->model($this->config->item("amp_path")."M_section_radio","sro");
					$modelQt = $this->sro;
				break;
			}

			$saId = $this->input->post('saId');
			$ssId = $this->input->post('ssId');
			$smdtId = $this->input->post('smdtId');

			$maxLv = $this->input->post('maxLv');
			
			$sqtmdtId = $this->input->post('sqtmdtId');//สำหรับแก้ไข
			$temp = array();

			if(empty($sqtmdtId)){
				//เพิ่ม
				for($nLv=1; $nLv<=$maxLv; $nLv++){
					$runId = $this->input->post('runId'.$nLv);
					$id = $this->input->post('idqt'.$nLv);
					$qstn = $this->input->post('qstn'.$nLv);
					$lv = $this->input->post('lv'.$nLv);
					$nsub = $this->input->post('nsub'.$nLv);
					$parent = $this->input->post('parent'.$nLv);
					$neg = $this->input->post('neg'.$nLv);
					$weight = $this->input->post('weight'.$nLv);
				
					$maxSeq = array();
					foreach($id as $kid=>$rid){
						$modelQt->sqtmdt_sa_id = $saId;
						$modelQt->sqtmdt_smdt_id = $smdtId;
						if($nsub[$kid] == 0){
							$modelQt->sqtmdt_ss_id = $ssId;
						}
						$modelQt->sqtmdt_level = $lv[$kid];
						$modelQt->sqtmdt_weight = $weight[$kid];
						
						if(!empty($parent[$kid])){
							$modelQt->sqtmdt_parent = $temp[$parent[$kid]];
						}
						if(!isset($maxSeq[$saId."-".$smdtId."-".$ssId."-".$lv[$kid]."-".$parent[$kid]])){
							$maxSeq[$saId."-".$smdtId."-".$ssId."-".$lv[$kid]."-".$parent[$kid]] = $modelQt->qryMaxSeqQt()->row()->max;
						}
						
						$maxSeq[$saId."-".$smdtId."-".$ssId."-".$lv[$kid]."-".$parent[$kid]] += 1;
						$modelQt->sqtmdt_qt_seq = $maxSeq[$saId."-".$smdtId."-".$ssId."-".$lv[$kid]."-".$parent[$kid]];
			
						if($rid > 0){		
							$modelQt->sqtmdt_qt_id = $rid;
							$modelQt->insert();
						}else{									

							if(!empty($qstn[$kid])){
								$this->qt->qt_detail = $qstn[$kid];
								$this->qt->qt_negative = $neg[$kid];
								$this->qt->insert();
				
								$modelQt->sqtmdt_qt_id = $this->qt->last_insert_id;
								$modelQt->insert();
							}
						}
						$temp[$runId[$kid]] = $modelQt->last_insert_id;
					}
				}
			}else{
				//แก้ไข
				$editLv = $this->input->post("editLv");
				for($nLv=$editLv; $nLv<=$maxLv; $nLv++){
					$runId = $this->input->post('runId'.$nLv);
					$id = $this->input->post('idqt'.$nLv);
					$qstn = $this->input->post('qstn'.$nLv);
					$lv = $this->input->post('lv'.$nLv);
					$parent = $this->input->post('parent'.$nLv);
					$nsub = $this->input->post('nsub'.$nLv);
					$neg = $this->input->post('neg'.$nLv);
					$weight = $this->input->post('weight'.$nLv);
					
					$maxSeq = array();
					foreach($id as $kid=>$rid){
						$modelQt->sqtmdt_sa_id = $saId;
						$modelQt->sqtmdt_smdt_id = $smdtId;
						if($nsub[$kid] == 0){
							$modelQt->sqtmdt_ss_id = $ssId;
						}
						$modelQt->sqtmdt_level = $lv[$kid];
						$modelQt->sqtmdt_weight = $weight[$kid];
						
						if(!empty($parent[$kid]) && $nLv != $editLv){
							$modelQt->sqtmdt_parent = $temp[$parent[$kid]];
						}
						if(!isset($maxSeq[$saId."-".$smdtId."-".$ssId."-".$lv[$kid]."-".$parent[$kid]])){
							$maxSeq[$saId."-".$smdtId."-".$ssId."-".$lv[$kid]."-".$parent[$kid]] = $modelQt->qryMaxSeqQt()->row()->max;
						}
						
						$maxSeq[$saId."-".$smdtId."-".$ssId."-".$lv[$kid]."-".$parent[$kid]] += 1;
						$modelQt->sqtmdt_qt_seq = $maxSeq[$saId."-".$smdtId."-".$ssId."-".$lv[$kid]."-".$parent[$kid]];
						
						if($rid > 0){		
							$modelQt->sqtmdt_qt_id = $rid;
							if($nLv == $editLv){
								$modelQt->sqtmdt_id = $sqtmdtId;
								$modelQt->update();
								$temp[$runId[$kid]] = $sqtmdtId;
								unset($sqtmdtId);
							}else{
								$modelQt->sqtmdt_id = null;
								$modelQt->insert();
								$temp[$runId[$kid]] = $modelQt->last_insert_id;
							}
						}else{
							if(!empty($qstn[$kid])){
								$this->qt->qt_detail = $qstn[$kid];
								$this->qt->qt_negative = $neg[$kid];
								$this->qt->insert();
								
								$modelQt->sqtmdt_qt_id = $this->qt->last_insert_id;
								if($nLv == $editLv){
									$modelQt->sqtmdt_id = $sqtmdtId;
									$modelQt->update();
									$temp[$runId[$kid]] = $sqtmdtId;
									unset($sqtmdtId);
								}else{
									$modelQt->sqtmdt_id = null;
									$modelQt->insert();
									$temp[$runId[$kid]] = $modelQt->last_insert_id;
								}
							}
						}
						
					}
				}
			}
			
			if ($this->db->trans_status() === FALSE){
				$this->db->trans_rollback();

			}else{

				$this->db->trans_commit();
			}
		}

		echo "<script>parent.window.location.reload();</script>";
	}
	
	public function insert_openQuestion(){
		$this->load->library('form_validation');
		$this->form_validation->set_error_delimiters('<font color="red">','</font>');
		$this->form_validation->set_rules('saId',' ','trim|required|xss_clean');
		$this->form_validation->set_rules('smdtId',' ','trim|required|xss_clean');
		//$this->form_validation->set_rules('weight[]',' ','numeric|trim|required|xss_clean');
		  print_r($this->input->post());
		//$this->form_validation->set_rules('id[]',' ','trim|xss_clean');
		//$this->form_validation->set_rules('qstn[]',' ','trim|xss_clean');
		//$this->form_validation->set_rules('neg[]',' ','trim|xss_clean');

		if($this->form_validation->run()){
			$this->db->trans_begin();
			$this->load->model($this->config->item("amp_path")."M_section_text","stxt");
			$this->load->model($this->config->item("amp_path")."m_question_mou","qt");
			
			$sqtmdtId = $this->input->post('sqtmdtId');
			
			$saId = $this->input->post('saId');
			$smdtId = $this->input->post('smdtId');
			
			$id = $this->input->post('idqt');
			$qstn = $this->input->post('qstn');
			$neg = $this->input->post('neg');
			$weight = $this->input->post('weight');	
			$ssId = $this->input->post('ssId');
			$maxLv = $this->input->post('maxLv');
			
			$sqtmdtId = $this->input->post('sqtmdtId');//สำหรับแก้ไข
			$temp = array();
			$modelQt = $this->stxt;
			//echo 'fahhhh';
// print_r($qstn);
// die;
	// echo $qstn;
		
			if(empty($sqtmdtId)){
				//เพิ่ม
				for($nLv=1; $nLv<=$maxLv; $nLv++){
					$runId = $this->input->post('runId'.$nLv);
					$id = $this->input->post('idqt'.$nLv);
					$qstn = $this->input->post('qstn'.$nLv);
					$lv = $this->input->post('lv'.$nLv);
					$nsub = $this->input->post('nsub'.$nLv);
					$parent = $this->input->post('parent'.$nLv);
					$neg = $this->input->post('neg'.$nLv);
					$weight = $this->input->post('weight'.$nLv);
				 echo "txt:".$this->qt->db->_error_message();
					$maxSeq = array();
					foreach($id as $kid=>$rid){
						$modelQt->sqtmdt_sa_id = $saId;
						$modelQt->sqtmdt_smdt_id = $smdtId;
						if($nsub[$kid] == 0){
							$modelQt->sqtmdt_ss_id = $ssId;
						}
						$modelQt->sqtmdt_level = $lv[$kid];
						$modelQt->sqtmdt_weight = $weight[$kid];
						
						if(!empty($parent[$kid])){
							$modelQt->sqtmdt_parent = $temp[$parent[$kid]];
						}
						if(!isset($maxSeq[$saId."-".$smdtId."-".$ssId."-".$lv[$kid]."-".$parent[$kid]])){
							$maxSeq[$saId."-".$smdtId."-".$ssId."-".$lv[$kid]."-".$parent[$kid]] = $modelQt->qryMaxSeqQt()->row()->max;
						}
						
						$maxSeq[$saId."-".$smdtId."-".$ssId."-".$lv[$kid]."-".$parent[$kid]] += 1;
						$modelQt->sqtmdt_qt_seq = $maxSeq[$saId."-".$smdtId."-".$ssId."-".$lv[$kid]."-".$parent[$kid]];
			
						if($rid > 0){		
							$modelQt->sqtmdt_qt_id = $rid;
							$modelQt->insert();
						}else{									

							if(!empty($qstn[$kid])){
								$this->qt->qt_detail = $qstn[$kid];
								$this->qt->qt_negative = $neg[$kid];
								$this->qt->insert();
				
								$modelQt->sqtmdt_qt_id = $this->qt->last_insert_id;
								$modelQt->insert();
							}
						}
						$temp[$runId[$kid]] = $modelQt->last_insert_id;
					}
				}
			}else{
				//แก้ไข
				$editLv = $this->input->post("editLv");
				for($nLv=$editLv; $nLv<=$maxLv; $nLv++){
					$runId = $this->input->post('runId'.$nLv);
					$id = $this->input->post('idqt'.$nLv);
					$qstn = $this->input->post('qstn'.$nLv);
					$lv = $this->input->post('lv'.$nLv);
					$parent = $this->input->post('parent'.$nLv);
					$nsub = $this->input->post('nsub'.$nLv);
					$neg = $this->input->post('neg'.$nLv);
					$weight = $this->input->post('weight'.$nLv);
					
					$maxSeq = array();
					foreach($id as $kid=>$rid){
						$modelQt->sqtmdt_sa_id = $saId;
						$modelQt->sqtmdt_smdt_id = $smdtId;
						if($nsub[$kid] == 0){
							$modelQt->sqtmdt_ss_id = $ssId;
						}
						$modelQt->sqtmdt_level = $lv[$kid];
						$modelQt->sqtmdt_weight = $weight[$kid];
						
						if(!empty($parent[$kid]) && $nLv != $editLv){
							$modelQt->sqtmdt_parent = $temp[$parent[$kid]];
						}
						if(!isset($maxSeq[$saId."-".$smdtId."-".$ssId."-".$lv[$kid]."-".$parent[$kid]])){
							$maxSeq[$saId."-".$smdtId."-".$ssId."-".$lv[$kid]."-".$parent[$kid]] = $modelQt->qryMaxSeqQt()->row()->max;
						}
						
						$maxSeq[$saId."-".$smdtId."-".$ssId."-".$lv[$kid]."-".$parent[$kid]] += 1;
						$modelQt->sqtmdt_qt_seq = $maxSeq[$saId."-".$smdtId."-".$ssId."-".$lv[$kid]."-".$parent[$kid]];
						
						if($rid > 0){		
							$modelQt->sqtmdt_qt_id = $rid;
							if($nLv == $editLv){
								$modelQt->sqtmdt_id = $sqtmdtId;
								$modelQt->update();
								$temp[$runId[$kid]] = $sqtmdtId;
								unset($sqtmdtId);
							}else{
								$modelQt->sqtmdt_id = null;
								$modelQt->insert();
								$temp[$runId[$kid]] = $modelQt->last_insert_id;
							}
						}else{
							if(!empty($qstn[$kid])){
								$this->qt->qt_detail = $qstn[$kid];
								$this->qt->qt_negative = $neg[$kid];
								$this->qt->insert();
								
								$modelQt->sqtmdt_qt_id = $this->qt->last_insert_id;
								if($nLv == $editLv){
									$modelQt->sqtmdt_id = $sqtmdtId;
									$modelQt->update();
									$temp[$runId[$kid]] = $sqtmdtId;
									unset($sqtmdtId);
								}else{
									$modelQt->sqtmdt_id = null;
									$modelQt->insert();
									$temp[$runId[$kid]] = $modelQt->last_insert_id;
								}
							}
						}
						
					}
				}
			}
			
			
			if ($this->db->trans_status() === FALSE){

				$this->db->trans_rollback();
			}else{
				$this->db->trans_commit();
			}
			
		} die;
		echo "<script>parent.window.location.reload();</script>";
	}
	
	/* public function insert_openQuestion(){
		$this->load->library('form_validation');
		$this->form_validation->set_error_delimiters('<font color="red">','</font>');
		$this->form_validation->set_rules('saId',' ','trim|required|xss_clean');
		$this->form_validation->set_rules('smdtId',' ','trim|required|xss_clean');
		$this->form_validation->set_rules('weight[]',' ','numeric|trim|required|xss_clean');
		 // print_r($this->input->post()); die;
		//$this->form_validation->set_rules('id[]',' ','trim|xss_clean');
		//$this->form_validation->set_rules('qstn[]',' ','trim|xss_clean');
		//$this->form_validation->set_rules('neg[]',' ','trim|xss_clean');

		if($this->form_validation->run()){
		 // echo "test";die;
			$this->db->trans_begin();
			$this->load->model($this->config->item("amp_path")."M_section_text","stxt");
			$this->load->model($this->config->item("amp_path")."m_question_mou","qt");
			
			$sqtmdtId = $this->input->post('sqtmdtId');
			
			$saId = $this->input->post('saId');
			$smdtId = $this->input->post('smdtId');
			
			$id = $this->input->post('idqt');
			$qstn = $this->input->post('qstn');
			$neg = $this->input->post('neg');
			$weight = $this->input->post('weight');	
			//echo 'fahhhh';
// print_r($qstn);
// die;
	// echo $qstn;
		
			if(empty($sqtmdtId)){
				// print_r($this->input->post()); 
				//เพิ่ม
				// die;
				foreach($id as $k=>$r){
					if($r > 0){
						//มีค่า qt_id ส่งมาจากหน้า views
						$this->stxt->sqtmdt_sa_id = $saId;
						$this->stxt->sqtmdt_smdt_id = $smdtId;
						$this->stxt->sqtmdt_level = 1;
						$this->stxt->sqtmdt_weight = $weight[$k];
						
						$maxSeq = $this->stxt->qryMaxSeqQt();
						$maxSeq = ($maxSeq->row()->max+1);
						
						$this->stxt->sqtmdt_qt_seq = $maxSeq;
						$this->stxt->sqtmdt_qt_id = $r;
						
						$this->stxt->insert();

					}else{
						if(!empty($qstn[$k])){
							$this->qt->qt_detail = $qstn[$k];
							$this->qt->qt_negative = $neg[$k];
							$this->qt->insert();
							
							
							$this->stxt->sqtmdt_sa_id = $saId;
							$this->stxt->sqtmdt_smdt_id = $smdtId;
							$this->stxt->sqtmdt_level = 1;
							$this->stxt->sqtmdt_weight = $weight[$k];
							
							$maxSeq = $this->stxt->qryMaxSeqQt();
							$maxSeq = ($maxSeq->row()->max+1);
							
							$this->stxt->sqtmdt_qt_seq = $maxSeq;
							$this->stxt->sqtmdt_qt_id = $this->qt->last_insert_id;
							
							$this->stxt->insert();


						}
					}
				}
			}else{
				//แก้ไข
				$this->stxt->sqtmdt_id = $sqtmdtId;
				$this->stxt->sqtmdt_qt_seq = $this->input->post('sqtmdtSeq');

				foreach($id as $k=>$r){
					if($r > 0){
						//มีค่า qt_id ส่งมาจากหน้า views
						$this->stxt->sqtmdt_sa_id = $saId;
						$this->stxt->sqtmdt_smdt_id = $smdtId;
						$this->stxt->sqtmdt_level = 1;
						$this->stxt->sqtmdt_weight = $weight[$k];
						
						$this->stxt->sqtmdt_qt_id = $r;
						$this->stxt->update();

					}else{
						if(!empty($qstn[$k])){
							$this->qt->qt_detail = $qstn[$k];
							$this->qt->qt_negative = $neg[$k];
							$this->qt->insert();
							
							$this->stxt->sqtmdt_sa_id = $saId;
							$this->stxt->sqtmdt_smdt_id = $smdtId;
							$this->stxt->sqtmdt_level = 1;
							$this->stxt->sqtmdt_weight = $weight[$k];

							$this->stxt->sqtmdt_qt_id = $this->qt->last_insert_id;
							$this->stxt->update();
						}
					}
				}

			}
			
			
			if ($this->db->trans_status() === FALSE){

				$this->db->trans_rollback();
			}else{
				$this->db->trans_commit();
			}
			
		}
		echo "<script>parent.window.location.reload();</script>";
	}
	 */
	public function delete_question(){
		$mdtId = $this->input->post('mdtId');
		$modelQt = "";
		switch($mdtId){
			case 1 : //1 คือคำถาม ปลายปิด-ค่าเดียว  ชนิด Radio
				$this->load->model($this->config->item("amp_path")."M_section_radio","sro");
				$modelQt = $this->sro;
			break;
			case 2 : //2 คือคำถาม ปลายปิด-หลายค่า ชนิด Checkbox
				$this->load->model($this->config->item("amp_path")."M_section_checkbox","scb");
				$modelQt = $this->scb;
			break;
			case 3 : //3 คือคำถาม ปลายปิด-ระบุค่า ชนิด Range
				$this->load->model($this->config->item("amp_path")."M_section_range","srn");
				$modelQt = $this->srn;
			break;
			case 4 : //4 คือคำถาม ปลายเปิด-ระบุข้อความ ชนิด Text
				$this->load->model($this->config->item("amp_path")."M_section_text","stxt");
				$modelQt = $this->stxt;
			break;
			default : //ตั้งค่าพื้นฐานไว้ที่ Radio
				$this->load->model($this->config->item("amp_path")."M_section_radio","sro");
				$modelQt = $this->sro;
			break;
		}
		$modelQt->sqtmdt_id = $this->input->post('sqtmdtId');
		$modelQt->delete();
		
		$this->json_data['status'] = true;
		echo json_encode($this->json_data);
	}

}

?>