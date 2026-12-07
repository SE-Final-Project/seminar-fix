<?php 
	if ( ! defined('BASEPATH')) exit('No direct script access allowed');
	require_once(dirname(__FILE__)."/../main_con.php");

class C_reportPIEIS extends Main_con {

	function __construct(){
		parent::__construct();
		
		$this->load->model($this->config->item("amp_path")."amp_model","m_main");
		//DEFINE
		$this->load->model($this->config->item("amp_path")."m_gen_definedate","m_GEN_DD");
		$this->load->model($this->config->item("amp_path")."m_gen_defineuser","m_GEN_DU");
		
		//ASSESS
		$this->load->model($this->config->item("amp_path")."m_gen_assessform","m_GEN_AF");
		$this->load->model($this->config->item("amp_path")."m_gen_sectionall","m_GEN_SA");
		$this->load->model($this->config->item("amp_path")."m_gen_sectionrq","m_GEN_SRQ");
		$this->load->model($this->config->item("amp_path")."m_gen_questionrq","m_GEN_QRQ");
		
		//GROUP
		$this->load->model($this->config->item("amp_path")."m_gen_usergroup","m_GEN_UGP");
		
		//DO
		$this->load->model($this->config->item("amp_path")."m_gen_doassess","m_GEN_DA");
		
		//MODEL
		$this->load->model($this->config->item("amp_path")."m_gen_weightlevelrq","m_GEN_WLRQ");
	   
	}
	
	
	public function ListReport()
	{
		//base
		$dpId = $this->session->userdata('UsDpID');
		$UsPsCode = $this->session->userdata('UsPsCode');
		$UsId = $this->session->userdata('UsID');
		
		//----------------------------เป็นผุ้สร้าง
		$condition = array(	'AF_UsId'=> $UsId );
		$data['rs_listReport01'] = $this->m_main->ListReport01($condition,'','');
		$data['checkList01'] = $data['rs_listReport01']->num_rows();
		
		if($data['checkList01'] != null){
		foreach($data['rs_listReport01']->result() AS $index=>$val){
		
		//จำนวนคนที่ประเมินทั้งหมด $numPersonAssess[$index] 
				$con_param = array(	'DA_AF_ID' => $val->DA_AF_ID); 
				$numPersonAssess[$index] = $this->m_main->numPersonAssess($con_param,'','')->result();
				$data['numPersonAssess01'][$index] = count($numPersonAssess[$index]);
				
				//หาจำนวนคนประเมิน DU
			$condition = array(	'DU_AF_ID'=> $val->DA_AF_ID);
			$data['rs_du'][$index] = $this->m_main->qryCountDU($condition,'','')->result();
			
			foreach($data['rs_du'][$index] AS $DU){
				$data['COUNT_DU01'][$index] = $DU->NUM;
			}
				
			if($val->DD_Start && $val->DD_End != null){
				$START01[$index] = $val->DD_Start;
				$END01[$index] = $val->DD_End;
				
			}else{
				$START01[$index] = null;
			}	
		}//foreach
		}else{}//if
		
		//----------------------------เป็นผู้ประเมิน
		$condition = array(	'DA_UsId'=> $UsId );
		$data['rs_listReport02'] = $this->m_main->ListReport02($condition,'','');
		$data['checkList02'] = $data['rs_listReport02']->num_rows();
		
		if($data['checkList02'] != null){
		foreach($data['rs_listReport02']->result() AS $index=>$val){
			
			//จำนวนคนที่ประเมินทั้งหมด $numPersonAssess[$index] 
				$con_param = array(	'DA_AF_ID' => $val->DA_AF_ID); 
				$numPersonAssess[$index] = $this->m_main->numPersonAssess($con_param,'','')->result();
				$data['numPersonAssess02'][$index] = count($numPersonAssess[$index]);
				
				//หาจำนวนคนประเมิน DU
			$condition = array(	'DU_AF_ID'=> $val->DA_AF_ID);
			$data['rs_du'][$index] = $this->m_main->qryCountDU($condition,'','')->result();
			
			foreach($data['rs_du'][$index] AS $DU){
				$data['COUNT_DU02'][$index] = $DU->NUM;
			}
			
			if($val->DD_Start && $val->DD_End != null){
				$START02[$index] = $val->DD_Start;
				$END02[$index] = $val->DD_End;
				
			}else{
				$START02[$index] = null;
			}	
		}//foreach
		}else{}//if
		
		//----------------------------ในองค์กร
		$condition = array(	'DA_DpId'=> $dpId );
		$data['rs_listReport03'] = $this->m_main->ListReport03($condition,'','');
		$data['checkList03'] = $data['rs_listReport03']->num_rows();
		
		if($data['checkList03'] != null){
		foreach($data['rs_listReport03']->result() AS $index=>$val){
		
		//จำนวนคนที่ประเมินทั้งหมด $numPersonAssess[$index] 
			$con_param = array(	'DA_AF_ID' => $val->DA_AF_ID); 
			$numPersonAssess[$index] = $this->m_main->numPersonAssess($con_param,'','')->result();
			$data['numPersonAssess03'][$index] = count($numPersonAssess[$index]);
		
		//หาจำนวนคนประเมิน DU
			$condition = array(	'DU_AF_ID'=> $val->DA_AF_ID);
			$data['rs_du'][$index] = $this->m_main->qryCountDU($condition,'','')->result();
			
			foreach($data['rs_du'][$index] AS $DU){
				$data['COUNT_DU03'][$index] = $DU->NUM;
			}
				
			if($val->DD_Start && $val->DD_End != null){
				$START03[$index] = $val->DD_Start;
				$END03[$index] = $val->DD_End;
				
			}else{
				$START03[$index] = null;
			}	
		}//foreach
		}else{}//if
		
		
				
		$this->output('AMP/GEN/connect/v_listReport',$data);
	}

	
	public function ReportAssess($af_id)
	{	
	//SA
		$con_param = array('SA_AF_ID' => $af_id); 
		$data['rs_sa'] = $this->m_GEN_SA->qrySA($con_param,'','')->result();
		
	//$af_id = $this->input->post("AF_ID");		
	$sa_select = ($this->input->post('sa_select'));
		
		if($sa_select == 0){
			//SA
			$con_param = array('SA_AF_ID' => $af_id); 
			$data['rs_sa_serch'] = $this->m_GEN_SA->qrySA($con_param,'','')->result();
		}else{
			//SA
			$con_param = array('SA_AF_ID' => $af_id,'SA_ID' => $sa_select); 
			$data['rs_sa_serch'] = $this->m_GEN_SA->qrySA($con_param,'','')->result();
			
		}
		
		

		//AF
		$condition = array('AF_ID'=> $af_id);
		$data['rs_assess'] = $this->m_main->qryAFandTS($condition,'','');
		
		
		
		foreach($data['rs_sa_serch'] AS $index=>$SA){
			
			//check ประเภท
			$type = $SA->SA_Type ;
			
			if($type == 'RQ'){
				//SRQ
				$con_param = array('SRQ_AF_ID' => $af_id,'SRQ_ID' => $SA->SA_Section_ID); 
				$data['rs_srq'][$index] = $this->m_GEN_SRQ->qrySRQ($con_param,'','')->result();
				
				//SrqMrqLrq
				$con_param = array('SRQ_AF_ID' => $af_id,'SRQ_ID' => $SA->SA_Section_ID); 
				$data['rs_section'][$index] = $this->m_main->qrySrqMrqLrq($con_param,'','')->result();
				
				//QRQ
				$con_param = array('QRQ_SRQ_ID' => $SA->SA_Section_ID); 
				$data['rs_qrq'][$index] = $this->m_GEN_QRQ->qryQRQ($con_param,'','')->result();
				
				
				
				//-----------------GRAPH SECTION---------------
				//จำนวนข้อในแต่ละส่วน
				$numQRQ = count($data['rs_qrq'][$index]);
				
				//จำนวนคนที่ประเมินทั้งหมด $numPersonAssess[$index] 
				$con_param = array(	'DA_AF_ID' => $af_id,
									'DA_Section_ID' => $SA->SA_Section_ID); 
				$numPersonAssess[$index] = $this->m_main->numPersonAssess($con_param,'','')->result();
				$numPersonAssess[$index] = count($numPersonAssess[$index]);
				
				foreach($data['rs_section'][$index] AS $index3=>$LRQ){
					
					//จำนวนคนที่ตอบในแต่ละตัวเลือก(ทั้งส่วน) $levelSectionNumPerson[$index][$index3]
					$con_param = array(	'DA_AF_ID' => $af_id,
										'DA_Section_ID' => $SA->SA_Section_ID,
										'DA_Model_ID' => $LRQ->MRQ_ID,
										'DA_Ans' => $LRQ->LRQ_No); 
					$levelSectionNumPerson[$index][$index3] = $this->m_GEN_DA->qryDA($con_param,'','')->result();
					$levelSectionNumPerson[$index][$index3] = count($levelSectionNumPerson[$index][$index3]);
							
					/*--- GRAPH ผลลัพธ์ของส่วน  $data['rs_sectionPerson'][$index][$index3]
						rs = จำนวนคนตอบ/จำนวนคนที่ประเมินทั้งหมด
						rs = rs/จำนวนคำถามในแต่ละส่วน
						rs = rs*100
					*/
					$rs_sectionPerson[$index][$index3] = ($levelSectionNumPerson[$index][$index3]/$numPersonAssess[$index]);
					$rs_sectionPerson[$index][$index3] = ($rs_sectionPerson[$index][$index3]/$numQRQ)*100;
				
					$data['rs_sectionPerson'][$index][$index3] = number_format($rs_sectionPerson[$index][$index3],2);//ค่ากราฟ
					$data['levelSectionNumPerson'][$index][$index3] = $levelSectionNumPerson[$index][$index3]; //จำนวนคนทำทั้งหมด
					
				}//foreach
				
				
				//---------------TABLE--------------------
				$sum_section=0;//ผลรวมค่าเฉลี่ยทั้งส่วน
				$num_question =0;//จำนวนข้อ
				foreach($data['rs_qrq'][$index] AS $index2=>$val){
					//WLRQ คะแนนตัวเลือก
					$con_param = array('WLRQ_AF_ID' => $af_id,
									   'WLRQ_SRQ_ID' => $SA->SA_Section_ID, 
									   'WLRQ_QRQ_ID' => $val->QRQ_ID ); 
					$data['rs_weight'][$index][$index2] = $this->m_GEN_WLRQ->qryWLRQ($con_param,'','')->result();
					
					foreach($data['rs_section'][$index] AS $index3=>$LRQ){
					
						//จำนวนคนที่ตอบในแต่ละตัวเลือก(คำถาม) $NumPersonQuestion[$index][$index3]
						$con_param = array(	'DA_AF_ID' => $af_id,
										'DA_Section_ID' => $SA->SA_Section_ID,
										'DA_Model_ID' => $LRQ->MRQ_ID,
										'DA_Question_ID' => $val->QRQ_ID,
										'DA_Ans' => $LRQ->LRQ_No); 
						$NumPersonQuestion = $this->m_GEN_DA->qryDA($con_param,'','')->result();
						$data['NumPersonQuestion'][$index][$index2][$index3] = count($NumPersonQuestion);
						
					}
					
					//หาค่าเฉลี่ยแต่ละข้อ
					$sum_question=0;//ผลรวมค่าเฉลี่ยแต่ละคำถาม
					foreach($data['rs_weight'][$index][$index2] AS $index3=>$rs_W){
						$numPer = $data['NumPersonQuestion'][$index][$index2][$index3];
						$w_numper = $rs_W->WLRQ_Weight*$numPer;
						$sum_question = $sum_question+$w_numper;//ผลรวมค่าเฉลี่ยแต่ละคำถาม
					}
					$data['result_x'][$index][$index2] =  $sum_question/$numPersonAssess[$index];//ค่าเฉลี่ยแต่ละข้อ
					
					
					//หาค่าเฉลี่ยรวม
					$sum_section = $sum_section + $data['result_x'][$index][$index2];//ผลรวมค่าเฉลี่ยทั้งส่วน
					$num_question++; //จำนวนข้อ
				}
					$data['result_sumX'][$index] = $sum_section/$num_question;//ค่าเฉลี่ยทั้งหมด
				//---------------TABLE--------------------
			}//RQ
		}//for
		
		$this->output('AMP/GEN/connect/v_detailReport',$data);
	}//END ReportAssess
}//END FILE
?>