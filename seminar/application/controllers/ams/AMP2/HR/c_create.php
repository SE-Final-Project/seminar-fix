<?php 
	if ( ! defined('BASEPATH')) exit('No direct script access allowed');
	require_once(dirname(__FILE__)."/../main_con.php");

class C_create extends Main_con {

	function __construct(){
		parent::__construct();
		$this->load->model($this->config->item("amp_path")."amp_hr_model","m_hr");
		
		//ASSESS
		$this->load->model($this->config->item("amp_path")."m_hr_assessform","m_HR_AF");
		$this->load->model($this->config->item("amp_path")."m_hr_textsection","m_HR_TS");
		
		//MODEL
		$this->load->model($this->config->item("amp_path")."m_gen_modelrq","m_GEN_MRQ");
		$this->load->model($this->config->item("amp_path")."m_gen_modelpq","m_GEN_MPQ");
		
		//SECTION
		$this->load->model($this->config->item("amp_path")."m_hr_sectionall","m_HR_SA");
		$this->load->model($this->config->item("amp_path")."m_hr_sectionrq","m_HR_SRQ");
		$this->load->model($this->config->item("amp_path")."m_hr_sectionpq","m_HR_SPQ");
		
		//QUESTION
		$this->load->model($this->config->item("amp_path")."m_hr_questionrq","m_HR_QRQ");
		$this->load->model($this->config->item("amp_path")."m_hr_weightlevelrq","m_HR_WLRQ");
		$this->load->model($this->config->item("amp_path")."m_hr_questionpq","m_HR_QPQ");
		$this->load->model($this->config->item("amp_path")."m_hr_weightlevelpq","m_HR_WLPQ");
	}
	
	
	//CreateAssess
	public function CreateAssess()
	{	
		$this->output('AMP/HR/create/v_createAssess');
	} 
	
	public function InsertAssess()
	{	
		//base
		$dpId = $this->session->userdata('UsDpID');
		$UsPsCode = $this->session->userdata('UsPsCode');
		$UsId = $this->session->userdata('UsID');
		
		//TS
		$TS_Name = $this->input->post('TS_Name');
		$condition = array('TS_Name'=> $TS_Name, 'TS_DpId'=> $dpId);
		$rs_ts = $this->m_HR_TS->qryTS($condition,'','')->row_array();
		$check = count($rs_ts);
		if($check==0){
			$this->m_HR_TS->TS_ID = "";
			$this->m_HR_TS->TS_Name = $TS_Name;
			$this->m_HR_TS->TS_DpId = $dpId;
			$this->m_HR_TS->insert();
			$ts_id = $this->m_HR_TS->last_insert_id;
		}else{
			$ts_id = $rs_ts['TS_ID'];
		}
		
		//AF
		$af_id = $this->input->post('af_id');
		$AF_Name = $this->input->post('AF_Name');
		$AF_NameTopic = $this->input->post('AF_NameTopic');
		$AF_Year = $this->input->post('AF_Year');
		$AF_Cycle = $this->input->post('AF_Cycle');
		$AF_Permission = $this->input->post('AF_Permission');
		
		//ถ้าเกิดการล็อกอินจากระบบอื่นจะมีค่า  af_id ส่งมา
		if($af_id == null){
			$this->m_HR_AF->AF_ID = "";
			$this->m_HR_AF->AF_Name = $AF_Name;
			$this->m_HR_AF->AF_NameTopic = $AF_NameTopic;
			$this->m_HR_AF->AF_Year = $AF_Year;
			$this->m_HR_AF->AF_Cycle = $AF_Cycle;
			$this->m_HR_AF->AF_Permission = $AF_Permission;
			$this->m_HR_AF->AF_Date = date('Y-m-d');
			$this->m_HR_AF->AF_Confirm = "no";
			$this->m_HR_AF->AF_UsPsCode = $UsPsCode;
			$this->m_HR_AF->AF_UsId = $UsId;
			$this->m_HR_AF->AF_DpId = $dpId;
			$this->m_HR_AF->AF_TS_ID = $ts_id;
			$this->m_HR_AF->AF_ConfirmDefine = "no";
			$this->m_HR_AF->insert();
			$af_id = $this->m_HR_AF->last_insert_id;
		}else{
			
			$this->m_HR_AF->AF_ID = $af_id;
			$this->m_HR_AF->AF_Name = $AF_Name;
			$this->m_HR_AF->AF_NameTopic = $AF_NameTopic;
			$this->m_HR_AF->AF_Year = $AF_Year;
			$this->m_HR_AF->AF_Cycle = $AF_Cycle;
			$this->m_HR_AF->AF_Permission = $AF_Permission;
			$this->m_HR_AF->AF_Date = date('Y-m-d');
			$this->m_HR_AF->AF_Confirm = "no";
			$this->m_HR_AF->AF_UsPsCode = $UsPsCode;
			$this->m_HR_AF->AF_UsId = $UsId;
			$this->m_HR_AF->AF_DpId = $dpId;
			$this->m_HR_AF->AF_TS_ID = $ts_id;
			$this->m_HR_AF->AF_ConfirmDefine = "no";
			$this->m_HR_AF->update();
		}
		redirect('AMP/HR/c_create/DetailAssess/'.$af_id,'refresh');
	} 
	
	//DetailAssess
	public function DetailAssess($af_id)
	{	
		//base
		$dpId = $this->session->userdata('UsDpID');
		$UsPsCode = $this->session->userdata('UsPsCode');
		$UsId = $this->session->userdata('UsID');
		
		//AF
		$condition = array('AF_ID'=> $af_id, 'AF_UsPsCode'=> $UsPsCode, 'AF_UsId'=> $UsId);
		$data['rs_af'] = $this->m_hr->AF_TS($condition,'','')->row_array();
		
		//MRQ
		$con_param = array('MRQ_UsPsCode' => $UsPsCode,'MRQ_UsId' => $UsId, 'MRQ_Confirm' => 'yes'); 
		$data['rs_mrq'] = $this->m_GEN_MRQ->qryMRQ($con_param,'','')->result();
		
		//MPQ
		$con_param = array('MPQ_UsPsCode' => $UsPsCode,'MPQ_UsId' => $UsId, 'MPQ_Confirm' => 'yes'); 
		$data['rs_mpq'] = $this->m_GEN_MPQ->qryMPQ($con_param,'','')->result();
		
		//SA
		$con_param = array('SA_AF_ID' => $af_id, 'SA_UsPsCode'=> $UsPsCode, 'SA_UsId'=> $UsId); 
		$data['rs_sa'] = $this->m_HR_SA->qrySA($con_param,'','')->result();
		
		
		foreach($data['rs_sa'] AS $index=>$SA){
			$type = $SA->SA_Type ;
			
			if($type == 'RQ'){
				//SRQ
				$con_param = array('SRQ_AF_ID' => $af_id,'SRQ_ID' => $SA->SA_Section_ID); 
				$data['rs_srq'][$index] = $this->m_HR_SRQ->qrySRQ($con_param,'','')->result();
				
				//SrqMrqLrq
				$con_param = array('SRQ_AF_ID' => $af_id,'SRQ_ID' => $SA->SA_Section_ID); 
				$data['rs_section'][$index] = $this->m_hr->SrqMrqLrq($con_param,'','')->result();
				
				//QRQ
				$con_param = array('QRQ_SRQ_ID' => $SA->SA_Section_ID,'QRQ_Parent' => '0'); 
				$data['rs_qrq'][$index] = $this->m_HR_QRQ->qryQRQ($con_param,'','')->result();
			
				foreach($data['rs_qrq'][$index] AS $index2=>$QRQ){
				
				
				//WLRQ
				$con_param = array('WLRQ_QRQ_ID' => $QRQ->QRQ_ID); 
				$data['rs_wlrq'][$index][$index2] = $this->m_hr->WlrqLrq($con_param,'','')->result();
				
				//SUBQRQ
				$con_param = array('QRQ_SRQ_ID' => $SA->SA_Section_ID,'QRQ_Parent' => $QRQ->QRQ_ID); 
				$data['rs_sub_qrq'][$index][$index2] = $this->m_HR_QRQ->qryQRQ($con_param,'','')->result();
				
				foreach($data['rs_sub_qrq'][$index][$index2] AS $indexsub => $SUB){
				//WLRQ
				$con_param = array('WLRQ_QRQ_ID' => $SUB->QRQ_ID); 
				$data['rs_sub_wlrq'][$index][$index2][$indexsub] = $this->m_hr->WlrqLrq($con_param,'','')->result();
				
				}
			}
			}else if($type == 'PQ'){
				//SPQ
				$con_param = array('SPQ_AF_ID' => $af_id,'SPQ_ID' => $SA->SA_Section_ID); 
				$data['rs_spq'][$index] = $this->m_HR_SPQ->qrySPQ($con_param,'','')->result();
				
				//SpqMpqLpq
				$con_param = array('SPQ_AF_ID' => $af_id,'SPQ_ID' => $SA->SA_Section_ID); 
				$data['rs_section_pq'][$index] = $this->m_hr->SpqMpqLpq($con_param,'','')->result();
				
			}else{}
			
		}
		
		$this->output('AMP/HR/create/v_detailAssess',$data);
	} 
	
	public function DetailAssess2($af_id)
	{	
		//base
		$dpId = $this->session->userdata('UsDpID');
		$UsPsCode = $this->session->userdata('UsPsCode');
		$UsId = $this->session->userdata('UsID');
		
		//AF
		$condition = array('AF_ID'=> $af_id, 'AF_UsPsCode'=> $UsPsCode, 'AF_UsId'=> $UsId);
		$data['rs_af'] = $this->m_hr->AF_TS($condition,'','')->row_array();
		
		//MRQ
		$con_param = array('MRQ_UsPsCode' => $UsPsCode,'MRQ_UsId' => $UsId, 'MRQ_Confirm' => 'yes'); 
		$data['rs_mrq'] = $this->m_GEN_MRQ->qryMRQ($con_param,'','');
		
		//MPQ
		$con_param = array('MPQ_UsPsCode' => $UsPsCode,'MPQ_UsId' => $UsId, 'MPQ_Confirm' => 'yes'); 
		$data['rs_mpq'] = $this->m_GEN_MPQ->qryMPQ($con_param,'','');
		
		//SA
		$con_param = array('SA_AF_ID' => $af_id, 'SA_UsPsCode'=> $UsPsCode, 'SA_UsId'=> $UsId); 
		$data['rs_sa'] = $this->m_HR_SA->qrySA($con_param,'','');
		
		if($data['rs_sa']->num_rows()>0){
		foreach($data['rs_sa']->result() AS $index=>$SA){
			$type = $SA->SA_Type ;
			
			if($type == 'RQ'){
				//SRQ
				$con_param = array('SRQ_AF_ID' => $af_id,'SRQ_ID' => $SA->SA_Section_ID); 
				$data['rs_srq'][$index] = $this->m_HR_SRQ->qrySRQ($con_param,'','');
				
				//SrqMrqLrq
				$con_param = array('SRQ_AF_ID' => $af_id,'SRQ_ID' => $SA->SA_Section_ID); 
				$data['rs_section_rq'][$index] = $this->m_hr->SrqMrqLrq($con_param,'','');
				
				//QRQ
				$con_param = array('QRQ_SRQ_ID' => $SA->SA_Section_ID,'QRQ_Parent' => '0'); 
				$data['rs_qrq'][$index] = $this->m_HR_QRQ->qryQRQ($con_param,'','');
			
				if($data['rs_qrq'][$index]->num_rows()>0){
				foreach($data['rs_qrq'][$index]->result() AS $index2=>$QRQ){
				
				
				//WLRQ
				$con_param = array('WLRQ_QRQ_ID' => $QRQ->QRQ_ID); 
				$data['rs_wlrq'][$index][$index2] = $this->m_hr->WlrqLrq($con_param,'','');
				
				//SUBQRQ
				$con_param = array('QRQ_SRQ_ID' => $SA->SA_Section_ID,'QRQ_Parent' => $QRQ->QRQ_ID); 
				$data['rs_sub_qrq'][$index][$index2] = $this->m_HR_QRQ->qryQRQ($con_param,'','');
				
				if($data['rs_sub_qrq'][$index][$index2]->num_rows()>0){
				foreach($data['rs_sub_qrq'][$index][$index2]->result() AS $indexsub => $SUB){
				//WLRQ
				$con_param = array('WLRQ_QRQ_ID' => $SUB->QRQ_ID); 
				$data['rs_sub_wlrq'][$index][$index2][$indexsub] = $this->m_hr->WlrqLrq($con_param,'','');
				}//SUB
				}else{}
				}//QPQ
				}else{}
			}else if($type == 'PQ'){
				//SPQ
				$con_param = array('SPQ_AF_ID' => $af_id,'SPQ_ID' => $SA->SA_Section_ID); 
				$data['rs_spq'][$index] = $this->m_HR_SPQ->qrySPQ($con_param,'','');
				
				//SpqMpqLpq
				$con_param = array('SPQ_AF_ID' => $af_id,'SPQ_ID' => $SA->SA_Section_ID); 
				$data['rs_section_pq'][$index] = $this->m_hr->SpqMpqLpq($con_param,'','');
				
				//QPQ
				$con_param = array('QPQ_SPQ_ID' => $SA->SA_Section_ID,'QPQ_Parent' => '0'); 
				$data['rs_qpq'][$index] = $this->m_HR_QPQ->qryQPQ($con_param,'','');
			
				if($data['rs_qpq'][$index]->num_rows()>0){
				foreach($data['rs_qpq'][$index]->result() AS $index2=>$QPQ){
				
				
				//WLRQ
				$con_param = array('WLPQ_QPQ_ID' => $QPQ->QPQ_ID); 
				$data['rs_wlpq'][$index][$index2] = $this->m_HR_WLPQ->qryWLPQ($con_param,'','');
				
				}
				}else{}
			}else{}
			
		}
		}
		
		$this->output('AMP/HR/create/v_detailAssess2',$data);
	} 
	
	public function EditName()
	{	
		$af_id = $this->input->post('af_id');
		$this->m_HR_AF->AF_ID = $this->input->post('af_id');
		$this->m_HR_AF->get_by_key(true);
		$this->m_HR_AF->AF_Name = $this->input->post('AF_Name');
		$this->m_HR_AF->update();
		
		redirect('AMP/HR/c_create/DetailAssess/'.$af_id,'refresh');
	}
	
	public function EditNameTopic()
	{	
		$af_id = $this->input->post('af_id');
		$this->m_HR_AF->AF_ID = $this->input->post('af_id');
		$this->m_HR_AF->get_by_key(true);
		$this->m_HR_AF->AF_NameTopic = $this->input->post('AF_NameTopic');
		$this->m_HR_AF->update();
		
		redirect('AMP/HR/c_create/DetailAssess/'.$af_id,'refresh');
	} 
	
	public function EditYear_Cycle()
	{	
		$af_id = $this->input->post('af_id');
		$this->m_HR_AF->AF_ID = $this->input->post('af_id');
		$this->m_HR_AF->get_by_key(true);
		$this->m_HR_AF->AF_Year = $this->input->post('AF_Year');
		$this->m_HR_AF->AF_Cycle = $this->input->post('AF_Cycle');
		$this->m_HR_AF->update();
		
		redirect('AMP/HR/c_create/DetailAssess/'.$af_id,'refresh');
	} 
	
	public function TableModelRQ()
	{	
		//base
		$dpId = $this->session->userdata('UsDpID');
		$UsPsCode = $this->session->userdata('UsPsCode');
		$UsId = $this->session->userdata('UsID');
		
		$mrq_id = $this->input->post('mrq_id');
		
		if($mrq_id!= null){
			//MRQ
			$con_param = array('MRQ_ID' => $mrq_id); 
			$data['rs_mrq'] = $this->m_hr->Mrq_Lrq($con_param,'','')->result();
			$num_level = count($data['rs_mrq']);
	
			foreach($data['rs_mrq'] AS $val){}
			
			echo "<center><table class='da-table' style='width:100%;border:1px solid #CACACA'>";
			echo "<tr style='background-color:#F5F5F5;'>";
			echo "<td style='text-align:center;border:soild;' rowspan='2'>".$val->MRQ_HeadQuestion."</td>";
			echo "<td style='text-align:center;border:soild;width:15%' rowspan='2'>น้ำหนัก</br> (ร้อยละ)</td>";
			echo "<td style='text-align:center;' colspan='".$num_level."'>".$val->MRQ_HeadLevel."</td>";
			echo "</tr>";
			echo "<tr style='background-color:#F5F5F5;'>";
			
				foreach($data['rs_mrq'] AS $val){
					echo "<td style='text-align:center;' width='1%'>".$val->LRQ_Name."</td>";
				}
				
			echo "</tr>";
			
			echo "<tr style='background-color:#FFFFFF;'>";
			echo "<td style='text-align:center;border:soild;'></td>";
			echo "<td style='text-align:center;border:soild;width:15%'></td>";
		
				foreach($data['rs_mrq'] AS $val){
					echo "<td style='text-align:center;' width='1%'></td>";
				}
				
			echo "</tr>";
			echo "</table><center></br>";
			
			echo"<center><table class='da-table' style='width:50%;border:1px solid #CACACA;'>";
			echo"<tr style='background-color:#F5F5F5;'>";
			echo"<td style='text-align:center;border:soild;' colspan='2'>เกณฑ์การประเมิน</td>";
			echo "</tr>";
				foreach($data['rs_mrq'] AS $val){
					echo "<tr style='background-color:#FFFFFF;'>";
					echo "<td style='width:10%' width='1%'>".$val->LRQ_Name."</td>";
					echo "<td style='text-align:center;width:10%' width='1%'>".$val->LRQ_Min." - ".$val->LRQ_Max."</td>";
					echo "</tr>";
				}
			echo "</tr>";
			echo "</table></center></br>";
			
		}//if
	}
	
	public function TableModelPQ()
	{	
		//base
		$dpId = $this->session->userdata('UsDpID');
		$UsPsCode = $this->session->userdata('UsPsCode');
		$UsId = $this->session->userdata('UsID');
		
		$mpq_id = $this->input->post('mpq_id');
		
		if($mpq_id!= null){
			//MPQ
			$con_param = array('MPQ_ID' => $mpq_id); 
			$data['rs_mpq'] = $this->m_hr->Mpq_Lpq($con_param,'','')->result();
	
			foreach($data['rs_mpq'] AS $val){}
			
			echo "<center><table class='da-table' style='width:100%;border:1px solid #CACACA'>";
			echo "<tr style='background-color:#F5F5F5;'>";
			echo "<td style='text-align:center;border:soild;'>".$val->MPQ_HeadQuestion."</td>";
			echo "<td style='text-align:center;border:soild;width:15%'>น้ำหนัก</br> (ร้อยละ)</td>";
			echo "<td style='text-align:center;'>".$val->MPQ_HeadLevel."</td>";
			echo "</tr>";
			echo "<tr style='background-color:#FFFFFF;'>";
			echo "<td style='text-align:center;border:soild;'></td>";
			echo "<td style='text-align:center;border:soild;width:15%'></td>";
			echo "<td style='text-align:center;border:soild;width:20%'></td>";
			echo "</tr>";
			echo "</table><center></br>";
			
			echo"<center><table class='da-table' style='width:50%;border:1px solid #CACACA;'>";
			echo"<tr style='background-color:#F5F5F5;'>";
			echo"<td style='text-align:center;border:soild;' colspan='2'>เกณฑ์การประเมิน</td>";
			echo "</tr>";
				foreach($data['rs_mpq'] AS $val){
					echo "<tr style='background-color:#FFFFFF;'>";
					echo "<td style='width:10%' width='1%'>".$val->LPQ_Name."</td>";
					echo "<td style='text-align:center;width:10%' width='1%'>".$val->LPQ_Min." - ".$val->LPQ_Max."</td>";
					echo "</tr>";
				}
			echo "</tr>";
			echo "</table></center></br>";
		}//if
	}
	
	
	
	public function insertSection()
	{
		//base
		$dpId = $this->session->userdata('UsDpID');
		$UsPsCode = $this->session->userdata('UsPsCode');
		$UsId = $this->session->userdata('UsID');
		
		//INPUT
		$af_id = $this->input->post('AF_ID');
		$section_type = $this->input->post('section_type');
		
		//CHECK SA
		$con_param = array('SA_AF_ID' => $af_id, 'SA_UsPsCode'=> $UsPsCode, 'SA_UsId'=> $UsId); 
		$data['rs_sa'] = $this->m_HR_SA->qrySA($con_param,'','')->result();
		
		if($data['rs_sa']== null){
			//RQ
			if($section_type == "RQ"){
				//SRQ(insert)
				$this->m_HR_SRQ->SRQ_ID = '';
				$this->m_HR_SRQ->SRQ_Name = $this->input->post('Name'); 
				$this->m_HR_SRQ->SRQ_No = '1';
				$this->m_HR_SRQ->SRQ_Weight = $this->input->post('Weight');
				$this->m_HR_SRQ->SRQ_AF_ID = $af_id;
				$this->m_HR_SRQ->SRQ_MRQ_ID = $this->input->post('SRQ_MRQ_ID');
				$this->m_HR_SRQ->SRQ_UsId = $UsId;
				$this->m_HR_SRQ->SRQ_UsPsCode = $UsPsCode;
				$this->m_HR_SRQ->SRQ_DpId = $UsId;
				$this->m_HR_SRQ->insert();
				$data['srq_id'] = $this->m_HR_SRQ->last_insert_id;
				
				//SA(insert)
				$this->m_HR_SA->SA_ID = '';
				$this->m_HR_SA->SA_Type = 'RQ'; 
				$this->m_HR_SA->SA_No = '1';
				$this->m_HR_SA->SA_AF_ID = $af_id;
				$this->m_HR_SA->SA_Section_ID = $data['srq_id'];
				$this->m_HR_SA->SA_UsId = $UsId;
				$this->m_HR_SA->SA_UsPsCode = $UsPsCode;
				$this->m_HR_SA->SA_DpId = $UsId;
				$this->m_HR_SA->insert();
			
			}else if($section_type == "PQ"){
				//SPQ(insert)
				$this->m_HR_SPQ->SPQ_ID = '';
				$this->m_HR_SPQ->SPQ_Name = $this->input->post('Name'); 
				$this->m_HR_SPQ->SPQ_No = '1';
				$this->m_HR_SPQ->SPQ_Weight = $this->input->post('Weight');
				$this->m_HR_SPQ->SPQ_AF_ID = $af_id;
				$this->m_HR_SPQ->SPQ_MPQ_ID = $this->input->post('SPQ_MPQ_ID');
				$this->m_HR_SPQ->SPQ_UsId = $UsId;
				$this->m_HR_SPQ->SPQ_UsPsCode = $UsPsCode;
				$this->m_HR_SPQ->SPQ_DpId = $UsId;
				$this->m_HR_SPQ->insert();
				$data['spq_id'] = $this->m_HR_SPQ->last_insert_id;
				
				//SA(insert)
				$this->m_HR_SA->SA_ID = '';
				$this->m_HR_SA->SA_Type = 'PQ'; 
				$this->m_HR_SA->SA_No = '1';
				$this->m_HR_SA->SA_AF_ID = $af_id;
				$this->m_HR_SA->SA_Section_ID = $data['spq_id'];
				$this->m_HR_SA->SA_UsId = $UsId;
				$this->m_HR_SA->SA_UsPsCode = $UsPsCode;
				$this->m_HR_SA->SA_DpId = $UsId;
				$this->m_HR_SA->insert();
			
			}else{}
		
		}else{
			
			foreach ($data['rs_sa'] as  $SA) {}
				$sa_no = $SA->SA_No;
				$sa_no = $sa_no+1;
				
			//RQ
			if($section_type == "RQ"){
				//SRQ(insert)
				$this->m_HR_SRQ->SRQ_ID = '';
				$this->m_HR_SRQ->SRQ_Name = $this->input->post('Name'); 
				$this->m_HR_SRQ->SRQ_No = $sa_no;
				$this->m_HR_SRQ->SRQ_Weight = $this->input->post('Weight');
				$this->m_HR_SRQ->SRQ_AF_ID = $this->input->post('AF_ID');
				$this->m_HR_SRQ->SRQ_MRQ_ID = $this->input->post('SRQ_MRQ_ID');
				$this->m_HR_SRQ->SRQ_UsId = $UsId;
				$this->m_HR_SRQ->SRQ_UsPsCode = $UsPsCode;
				$this->m_HR_SRQ->SRQ_DpId = $UsId;
				$this->m_HR_SRQ->insert();
				$data['srq_id'] = $this->m_HR_SRQ->last_insert_id;

				//SA(insert)
				$this->m_HR_SA->SA_ID = '';
				$this->m_HR_SA->SA_Type = 'RQ'; 
				$this->m_HR_SA->SA_No = $sa_no;
				$this->m_HR_SA->SA_AF_ID = $af_id;
				$this->m_HR_SA->SA_Section_ID = $data['srq_id'];
				$this->m_HR_SA->SA_UsId = $UsId;
				$this->m_HR_SA->SA_UsPsCode = $UsPsCode;
				$this->m_HR_SA->SA_DpId = $UsId;
				$this->m_HR_SA->insert();
			
			}else if($section_type == "PQ"){
				//SPQ(insert)
				$this->m_HR_SPQ->SPQ_ID = '';
				$this->m_HR_SPQ->SPQ_Name = $this->input->post('Name'); 
				$this->m_HR_SPQ->SPQ_No = $sa_no;
				$this->m_HR_SPQ->SPQ_Weight = $this->input->post('Weight');
				$this->m_HR_SPQ->SPQ_AF_ID = $af_id;
				$this->m_HR_SPQ->SPQ_MPQ_ID = $this->input->post('SPQ_MPQ_ID');
				$this->m_HR_SPQ->SPQ_UsId = $UsId;
				$this->m_HR_SPQ->SPQ_UsPsCode = $UsPsCode;
				$this->m_HR_SPQ->SPQ_DpId = $UsId;
				$this->m_HR_SPQ->insert();
				$data['spq_id'] = $this->m_HR_SPQ->last_insert_id;

				//SA(insert)
				$this->m_HR_SA->SA_ID = '';
				$this->m_HR_SA->SA_Type = 'PQ'; 
				$this->m_HR_SA->SA_No = $sa_no;
				$this->m_HR_SA->SA_AF_ID = $af_id;
				$this->m_HR_SA->SA_Section_ID = $data['spq_id'];
				$this->m_HR_SA->SA_UsId = $UsId;
				$this->m_HR_SA->SA_UsPsCode = $UsPsCode;
				$this->m_HR_SA->SA_DpId = $UsId;
				$this->m_HR_SA->insert();
			
			}else{
			}
		}
		
		redirect('AMP/HR/c_create/DetailAssess/'.$af_id,'refresh');
	}//function
	
	public function EditSectionRQ()
	{	
		$af_id = $this->input->post('af_id');
		$this->m_HR_SRQ->SRQ_ID = $this->input->post('srq_id');
		$this->m_HR_SRQ->get_by_key(true);
		$this->m_HR_SRQ->SRQ_Name = $this->input->post('SRQ_Name');
		$this->m_HR_SRQ->SRQ_Weight = $this->input->post('SRQ_Weight');
		$this->m_HR_SRQ->update();
		
		redirect('AMP/HR/c_create/DetailAssess/'.$af_id,'refresh');
	} 
	
	public function EditSectionPQ()
	{	
		$af_id = $this->input->post('af_id');
		$this->m_HR_SPQ->SPQ_ID = $this->input->post('spq_id');
		$this->m_HR_SPQ->get_by_key(true);
		$this->m_HR_SPQ->SPQ_Name = $this->input->post('SPQ_Name');
		$this->m_HR_SPQ->SPQ_Weight = $this->input->post('SPQ_Weight');
		$this->m_HR_SPQ->update();
		
		redirect('AMP/HR/c_create/DetailAssess/'.$af_id,'refresh');
	} 
	
	
	//InsertQRQ
	public function InsertQRQ()
	{
		//base
		$dpId = $this->session->userdata('UsDpID');
		$UsPsCode = $this->session->userdata('UsPsCode');
		$UsId = $this->session->userdata('UsID');
		
		//INPUT
		$af_id = $this->input->post('af_id');
		$srq_id = $this->input->post('srq_id');
		$qrq_id = $this->input->post('qrq_id');
		$qrq_sub_no = $this->input->post('qrq_no');
		$index = $this->input->post('index');
		
		//ตรวจว่าใช่ข้อย่อยหรือไม่ ถ้าใช่หาลำดับของข้อย่อย
		if($qrq_id != 0){
			//SUB
			$con_param = array('QRQ_Parent' => $qrq_id); 
			$data['rs_max_sub_qrq'] = $this->m_hr->QRQMaxNo($con_param,'','')->result();
			foreach($data['rs_max_sub_qrq'] AS $QRQ_Max){
			
				if($QRQ_Max->Max==null){
					 $qrq_no = $qrq_sub_no.".1";
				}else{
					
					$max = $QRQ_Max->Max+0.1;
					 $qrq_no = $max;
				}
			}	
		}else{
			//MAIN
			$con_param = array('QRQ_SRQ_ID' => $srq_id,'QRQ_Parent' => '0'); 
			$data['rs_max_main_qrq'] = $this->m_hr->QRQMaxNo($con_param,'','')->result();
			foreach($data['rs_max_main_qrq'] AS $QRQ_Max){
				if($QRQ_Max->Max==null){
					 $qrq_no = 1;
				}else{
					 $qrq_no = $QRQ_Max->Max+1;
				}
			}
		}//else
		
		
		
		//SA
		$con_param = array('SA_AF_ID' => $af_id, 'SA_UsPsCode'=> $UsPsCode, 'SA_UsId'=> $UsId,'SA_Section_ID'=> $srq_id); 
		$data['rs_sub_sa'] = $this->m_HR_SA->qrySA($con_param,'','')->result();
		
		
		foreach($data['rs_sub_sa'] AS $SA){
		
			//SrqMrqLrq
			$con_param = array('SRQ_AF_ID' => $af_id,'SRQ_ID' => $SA->SA_Section_ID); 
			$data['rs_section'][$index] = $this->m_hr->SrqMrqLrq($con_param,'','')->result();
				
				
			$this->input->post('QRQ_Detail'.$index);
			$this->input->post('QRQ_Weight'.$index);
			
			//QRQ(insert)
			$this->m_HR_QRQ->QRQ_ID = '';
			$this->m_HR_QRQ->QRQ_Detail = $this->input->post('QRQ_Detail'.$index);
			$this->m_HR_QRQ->QRQ_No = $qrq_no;
			$this->m_HR_QRQ->QRQ_Weight = $this->input->post('QRQ_Weight'.$index);
			if($qrq_id != null){
				$this->m_HR_QRQ->QRQ_Parent = $qrq_id;
			}else{
				$this->m_HR_QRQ->QRQ_Parent = 0;
			}
			$this->m_HR_QRQ->QRQ_SRQ_ID = $srq_id;
			$this->m_HR_QRQ->QRQ_AF_ID = $af_id;
			$this->m_HR_QRQ->QRQ_UsId = $UsId;
			$this->m_HR_QRQ->QRQ_UsPsCode = $UsPsCode;
			$this->m_HR_QRQ->QRQ_DpId = $dpId;
			$this->m_HR_QRQ->insert();
			$qrq_id = $this->m_HR_QRQ->last_insert_id;
			
			
			foreach($data['rs_section'][$index] AS $index2=>$MRQ){
			
				$this->input->post('WLRQ_Weight'.$index."_".$index2);
				//WRQ(insert)	
				$this->m_HR_WLRQ->WLRQ_ID = '';
				$this->m_HR_WLRQ->WLRQ_Type = $this->input->post('WLRQ_Type'.$index);;
				$this->m_HR_WLRQ->WLRQ_Weight = $this->input->post('WLRQ_Weight'.$index."_".$index2); 
				$this->m_HR_WLRQ->WLRQ_LRQ_ID = $MRQ->LRQ_ID;
				$this->m_HR_WLRQ->WLRQ_QRQ_ID = $qrq_id;
				$this->m_HR_WLRQ->WLRQ_SRQ_ID = $srq_id;
				$this->m_HR_WLRQ->WLRQ_AF_ID = $af_id;
				$this->m_HR_WLRQ->WLRQ_UsId = $UsId;
				$this->m_HR_WLRQ->WLRQ_UsPsCode = $UsPsCode;
				$this->m_HR_WLRQ->WLRQ_DpId = $dpId;
				$this->m_HR_WLRQ->insert();
			}//MRQ
		}//SA		
			redirect('AMP/HR/c_create/DetailAssess/'.$af_id,'refresh');
	}//FUNC
	
	
	//InsertQPQ
	public function InsertQPQ()
	{
		//base
		$dpId = $this->session->userdata('UsDpID');
		$UsPsCode = $this->session->userdata('UsPsCode');
		$UsId = $this->session->userdata('UsID');
		
		//INPUT
		$af_id = $this->input->post('af_id');
		$spq_id = $this->input->post('spq_id');
		$qpq_id = $this->input->post('qpq_id');
		$qpq_sub_no = $this->input->post('qpq_no');
		$index = $this->input->post('index');
		
		//ตรวจว่าใช่ข้อย่อยหรือไม่ ถ้าใช่หาลำดับของข้อย่อย
		if($qpq_id != 0){
			//SUB
			$con_param = array('QPQ_Parent' => $qpq_id); 
			$data['rs_max_sub_qpq'] = $this->m_hr->QPQMaxNo($con_param,'','')->result();
			foreach($data['rs_max_sub_qpq'] AS $QRQ_Max){
			
				if($QPQ_Max->Max==null){
					 $qpq_no = $qpq_sub_no.".1";
				}else{
					$max = $QPQ_Max->Max+0.1;
					$qpq_no = $max;
				}
			}
		}else{
			//MAIN
			$con_param = array('QPQ_SPQ_ID' => $spq_id,'QPQ_Parent' => '0'); 
			$data['rs_max_main_qpq'] = $this->m_hr->QPQMaxNo($con_param,'','')->result();
			foreach($data['rs_max_main_qpq'] AS $QPQ_Max){
				if($QPQ_Max->Max==null){
					 $qpq_no = 1;
				}else{
					 $qpq_no = $QPQ_Max->Max+1;
				}
			}
		}//else
		
		//SA
		$con_param = array('SA_AF_ID' => $af_id, 'SA_UsPsCode'=> $UsPsCode, 'SA_UsId'=> $UsId,'SA_Section_ID'=> $spq_id); 
		$data['rs_sub_sa'] = $this->m_HR_SA->qrySA($con_param,'','')->result();
		
		
		foreach($data['rs_sub_sa'] AS $SA){
		
			//SpqMpqLpq
			$con_param = array('SPQ_AF_ID' => $af_id,'SPQ_ID' => $SA->SA_Section_ID); 
			$data['rs_section'][$index] = $this->m_hr->SpqMpqLpq($con_param,'','')->result();
				
				
			$this->input->post('QPQ_Detail'.$index);
			$this->input->post('QPQ_Weight'.$index);
			
			//QPQ(insert)
			$this->m_HR_QPQ->QPQ_ID = "";
			$this->m_HR_QPQ->QPQ_Detail = $this->input->post('QPQ_Detail'.$index);
			$this->m_HR_QPQ->QPQ_No = $qpq_no;
			$this->m_HR_QPQ->QPQ_Weight = $this->input->post('QPQ_Weight'.$index);
			if($qpq_id != null){
				$this->m_HR_QPQ->QPQ_Parent = $qpq_id;
			}else{
				$this->m_HR_QPQ->QPQ_Parent = 0;
			}
			$this->m_HR_QPQ->QPQ_SPQ_ID = $spq_id;
			$this->m_HR_QPQ->QPQ_AF_ID = $af_id;
			$this->m_HR_QPQ->QPQ_UsId = $UsId;
			$this->m_HR_QPQ->QPQ_UsPsCode = $UsPsCode;
			$this->m_HR_QPQ->QPQ_DpId = $dpId;
			$this->m_HR_QPQ->insert();
			$qpq_id = $this->m_HR_QPQ->last_insert_id;
			
			$this->m_HR_WLPQ->WLPQ_ID = '';
			$this->m_HR_WLPQ->WLPQ_Type = $this->input->post('WLPQ_Type'.$index);;
			$this->m_HR_WLPQ->WLPQ_Weight = $this->input->post('WLPQ_Weight'.$index); 
			$this->m_HR_WLPQ->WLPQ_QPQ_ID = $qpq_id;
			$this->m_HR_WLPQ->WLPQ_SPQ_ID = $spq_id;
			$this->m_HR_WLPQ->WLPQ_AF_ID = $af_id;
			$this->m_HR_WLPQ->WLPQ_UsId = $UsId;
			$this->m_HR_WLPQ->WLPQ_UsPsCode = $UsPsCode;
			$this->m_HR_WLPQ->WLPQ_DpId = $dpId;
			$this->m_HR_WLPQ->insert();
		}//SA		
		redirect('AMP/HR/c_create/DetailAssess/'.$af_id,'refresh');
	}//FUNC
	
	
	
	
	//EditQRQ
	public function EditQRQ()
	{
		//base
		$dpId = $this->session->userdata('UsDpID');
		$UsPsCode = $this->session->userdata('UsPsCode');
		$UsId = $this->session->userdata('UsID');
		
		//INPUT
		$af_id = $this->input->post('af_id');
		$qrq_id = $this->input->post('qrq_id');
		
		$this->m_HR_QRQ->QRQ_ID = $qrq_id;
		$this->m_HR_QRQ->get_by_key(true);
		$this->m_HR_QRQ->QRQ_Detail = $this->input->post('QRQ_Detail');
		$this->m_HR_QRQ->QRQ_Weight = $this->input->post('QRQ_Weight');
		$this->m_HR_QRQ->update();
		
		//WLRQ
		$con_param = array('WLRQ_QRQ_ID' => $qrq_id); 
		$data['rs_wlrq']= $this->m_hr->WlrqLrq($con_param,'','')->result();
		
		
		foreach($data['rs_wlrq'] AS $index3=>$val){
			$this->m_HR_WLRQ->WLRQ_ID = $val->WLRQ_ID;
			$this->m_HR_WLRQ->get_by_key(true);
			$this->m_HR_WLRQ->WLRQ_Type = $this->input->post('WLRQ_Type');
			$this->m_HR_WLRQ->WLRQ_Weight = $this->input->post('WLRQ_Weight'.$index3);
			$this->m_HR_WLRQ->update();		
		}
		
		redirect('AMP/HR/c_create/DetailAssess/'.$af_id,'refresh');
	}//FUNC
	
	//EditQPQ
	public function EditQPQ()
	{
		//base
		$dpId = $this->session->userdata('UsDpID');
		$UsPsCode = $this->session->userdata('UsPsCode');
		$UsId = $this->session->userdata('UsID');
		
		//INPUT
		$af_id = $this->input->post('af_id');
		$qpq_id = $this->input->post('qpq_id');
		
		$this->m_HR_QPQ->QPQ_ID = $qpq_id;
		$this->m_HR_QPQ->get_by_key(true);
		$this->m_HR_QPQ->QPQ_Detail = $this->input->post('QPQ_Detail');
		$this->m_HR_QPQ->QPQ_Weight = $this->input->post('QPQ_Weight');
		$this->m_HR_QPQ->update();
		
		//WLRQ
		$con_param = array('WLPQ_QPQ_ID' => $qpq_id); 
		$data['rs_wlpq']= $this->m_HR_WLPQ->qryWLPQ($con_param,'','')->result();
		
		
		foreach($data['rs_wlpq'] AS $index3=>$val){
			$this->m_HR_WLPQ->WLPQ_ID = $val->WLPQ_ID;
			$this->m_HR_WLPQ->get_by_key(true);
			$this->m_HR_WLPQ->WLPQ_Type = $this->input->post('WLPQ_Type');
			$this->m_HR_WLPQ->WLPQ_Weight = $this->input->post('WLPQ_Weight'.$index3);
			$this->m_HR_WLPQ->update();		
		}
		
		redirect('AMP/HR/c_create/DetailAssess/'.$af_id,'refresh');
	}//FUNC
	
	//EditQRQ
	public function EditSubQRQ()
	{
		//base
		$dpId = $this->session->userdata('UsDpID');
		$UsPsCode = $this->session->userdata('UsPsCode');
		$UsId = $this->session->userdata('UsID');
		
		//INPUT
		$af_id = $this->input->post('af_id');
		$qrq_id = $this->input->post('qrq_id');
		
		$this->m_HR_QRQ->QRQ_ID = $qrq_id;
		$this->m_HR_QRQ->get_by_key(true);
		$this->m_HR_QRQ->QRQ_Detail = $this->input->post('QRQ_Detail');
		$this->m_HR_QRQ->QRQ_Weight = $this->input->post('QRQ_Weight');
		$this->m_HR_QRQ->update();
		
		//WLRQ
		$con_param = array('WLRQ_QRQ_ID' => $qrq_id); 
		$data['rs_wlrq']= $this->m_hr->WlrqLrq($con_param,'','')->result();
		
		
		foreach($data['rs_wlrq'] AS $index3=>$val){
			$this->m_HR_WLRQ->WLRQ_ID = $val->WLRQ_ID;
			$this->m_HR_WLRQ->get_by_key(true);
			$this->m_HR_WLRQ->WLRQ_Type = $this->input->post('WLRQ_Type');
			$this->m_HR_WLRQ->WLRQ_Weight = $this->input->post('WLRQ_Weight'.$index3);
			$this->m_HR_WLRQ->update();		
		}
		
		redirect('AMP/HR/c_create/DetailAssess/'.$af_id,'refresh');
	}//FUNC
	
	public function DeleteSRQ($af_id,$srq_id)
	{
			//QRQ
			$con_param = array('QRQ_SRQ_ID' => $srq_id); 
			$data['rs_qrq']= $this->m_HR_QRQ->qryQRQ($con_param,'','')->result();
			
			foreach($data['rs_qrq'] AS  $QRQ){
				//WLRQ
				$con_param = array('WLRQ_QRQ_ID' => $QRQ->QRQ_ID); 
				$data['rs_wlrq'] = $this->m_hr->WlrqLrq($con_param,'','')->result();
				
				foreach($data['rs_wlrq'] AS $WLRQ){
					$this->m_HR_WLRQ->WLRQ_ID = $WLRQ->WLRQ_ID;
					$this->m_HR_WLRQ->delete();		
				}
				
				$this->m_HR_QRQ->QRQ_ID = $QRQ->QRQ_ID;
				$this->m_HR_QRQ->delete();
			}
			
			$this->m_HR_SRQ->SRQ_ID = $srq_id;
			$this->m_HR_SRQ->delete();
		
			//SA
			$con_param = array('SA_Section_ID' => $srq_id); 
			$data['rs_sa'] = $this->m_HR_SA->qrySA($con_param,'','')->result();
			foreach($data['rs_sa'] AS  $SA){
				$this->m_HR_SA->SA_ID = $SA->SA_ID;
				$this->m_HR_SA->delete();
			}
			
			//ลำดับ SRQ
			$con_param = array('SA_AF_ID' => $af_id); 
			$rs_sa = $this->m_HR_SA->qrySA($con_param,'','')->result();
			
			$i=1;
			foreach($rs_sa  AS $SA){
				$this->m_HR_SA->SA_ID = $SA->SA_ID;
				$this->m_HR_SA->get_by_key(true);
				$this->m_HR_SA->SA_No = $i;
				$this->m_HR_SA->update();
				
				$this->m_HR_SRQ->SRQ_ID = $SA->SA_Section_ID;
				$this->m_HR_SRQ->get_by_key(true);
				$this->m_HR_SRQ->SA_No = $i;
				$this->m_HR_SRQ->update();
			
			$i++;
			}
			
		redirect('AMP/HR/c_create/DetailAssess/'.$af_id,'refresh');
	}
	
	public function DeleteSPQ($af_id,$spq_id)
	{
			//QPQ
			$con_param = array('QPQ_SPQ_ID' => $spq_id); 
			$data['rs_qpq']= $this->m_HR_QPQ->qryQPQ($con_param,'','')->result();
			
			foreach($data['rs_qpq'] AS  $QPQ){
				//WLRQ
				$con_param = array('WLPQ_QPQ_ID' => $QPQ->QPQ_ID); 
				$data['rs_wlpq'] = $this->m_HR_WLPQ->qryWLPQ($con_param,'','')->result();
				
				foreach($data['rs_wlpq'] AS $WLPQ){
					$this->m_HR_WLPQ->WLPQ_ID = $WLPQ->WLPQ_ID;
					$this->m_HR_WLPQ->delete();		
				}
				
				$this->m_HR_QPQ->QPQ_ID = $QPQ->QPQ_ID;
				$this->m_HR_QPQ->delete();
			}
			
			$this->m_HR_SPQ->SPQ_ID = $spq_id;
			$this->m_HR_SPQ->delete();
		
			//SA
			$con_param = array('SA_Section_ID' => $spq_id); 
			$data['rs_sa'] = $this->m_HR_SA->qrySA($con_param,'','')->result();
			foreach($data['rs_sa'] AS  $SA){
				$this->m_HR_SA->SA_ID = $SA->SA_ID;
				$this->m_HR_SA->delete();
			}
			
			//ลำดับ SPQ
			$con_param = array('SA_AF_ID' => $af_id); 
			$rs_sa = $this->m_HR_SA->qrySA($con_param,'','')->result();
			
			$i=1;
			foreach($rs_sa  AS $SA){
				$this->m_HR_SA->SA_ID = $SA->SA_ID;
				$this->m_HR_SA->get_by_key(true);
				$this->m_HR_SA->SA_No = $i;
				$this->m_HR_SA->update();
				
				$this->m_HR_SPQ->SPQ_ID = $SA->SA_Section_ID;
				$this->m_HR_SPQ->get_by_key(true);
				$this->m_HR_SPQ->SA_No = $i;
				$this->m_HR_SPQ->update();
			
			$i++;
			}
			
		redirect('AMP/HR/c_create/DetailAssess/'.$af_id,'refresh');
	}
	
	
	
	public function DeleteMainQRQ($af_id,$srq_id,$qrq_id)
	{
	
		//SUBQRQ
		$con_param = array('QRQ_Parent' => $qrq_id); 
		$data['rs_sub_qrq'] = $this->m_HR_QRQ->qryQRQ($con_param,'','')->result();
				
		foreach($data['rs_sub_qrq'] AS  $SUB){
			//WLRQ
			$con_param = array('WLRQ_QRQ_ID' => $SUB->QRQ_ID); 
			$data['rs_sub_wlrq'] = $this->m_hr->WlrqLrq($con_param,'','')->result();
			
			foreach($data['rs_sub_wlrq'] AS $subval){
				$this->m_HR_WLRQ->WLRQ_ID = $subval->WLRQ_ID;
				$this->m_HR_WLRQ->delete();
			}
			
			$this->m_HR_QRQ->QRQ_ID = $SUB->QRQ_ID ;
			$this->m_HR_QRQ->delete();
		}//SUB
		
		//main WLRQ
		$con_param = array('WLRQ_QRQ_ID' => $qrq_id); 
		$data['rs_wlrq']= $this->m_hr->WlrqLrq($con_param,'','')->result();
		
		
		foreach($data['rs_wlrq'] AS $mainval){
			$this->m_HR_WLRQ->WLRQ_ID = $mainval->WLRQ_ID;
			$this->m_HR_WLRQ->delete();		
		}
		
		$this->m_HR_QRQ->QRQ_ID = $qrq_id;
		$this->m_HR_QRQ->delete();
		
		//ลำดับ SRQ
		$con_param = array('QRQ_SRQ_ID' => $srq_id,'QRQ_Parent' => '0'); 
		$rs_qrq = $this->m_HR_QRQ->qryQRQ($con_param,'','')->result();
			
		$i=1;
		foreach($rs_qrq  AS $QRQ){
			$this->m_HR_QRQ->QRQ_ID = $QRQ->QRQ_ID;
			$this->m_HR_QRQ->get_by_key(true);
			$this->m_HR_QRQ->QRQ_No = $i;
			$this->m_HR_QRQ->update();
				
				//sub
				$con_param = array('QRQ_Parent' => $QRQ->QRQ_ID); 
				$data['rs_sub_qrq'] = $this->m_HR_QRQ->qryQRQ($con_param,'','')->result();
			
				$isub=0.1;
				foreach($data['rs_sub_qrq'] AS $val){
					$this->m_HR_QRQ->QRQ_ID = $val->QRQ_ID;
					$this->m_HR_QRQ->get_by_key(true);
					$this->m_HR_QRQ->QRQ_No = $i+$isub;
					$this->m_HR_QRQ->update();
					$isub=$isub+0.1;
				}	
			$i++;
		}
		
		
		redirect('AMP/HR/c_create/DetailAssess/'.$af_id,'refresh');
	}
	
	public function DeleteSubQRQ($af_id,$main,$sub)
	{
	
		$this->m_HR_QRQ->QRQ_ID = $sub;
		$this->m_HR_QRQ->delete();
		
		//WLRQ
		$con_param = array('WLRQ_QRQ_ID' => $sub); 
		$data['rs_wlrq']= $this->m_hr->WlrqLrq($con_param,'','')->result();
		
		
		foreach($data['rs_wlrq'] AS $index3=>$val){
			$this->m_HR_WLRQ->WLRQ_ID = $val->WLRQ_ID;
			$this->m_HR_WLRQ->delete();		
		}
		
		//ลำดับ
		$con_param = array('QRQ_ID' => $main); 
		$main_rs_qrq = $this->m_HR_QRQ->qryQRQ($con_param,'','')->row_array();
		//sub
		$con_param = array('QRQ_Parent' => $main); 
		$data['rs_qrq'] = $this->m_HR_QRQ->qryQRQ($con_param,'','')->result();
			
		$i=0.1;
		foreach($data['rs_qrq'] AS $val){
		
			$this->m_HR_QRQ->QRQ_ID = $val->QRQ_ID;
			$this->m_HR_QRQ->get_by_key(true);
			$this->m_HR_QRQ->QRQ_No = $main_rs_qrq['QRQ_No']+$i;
			$this->m_HR_QRQ->update();
			$i=$i+0.1;
		}

		redirect('AMP/HR/c_create/DetailAssess/'.$af_id,'refresh');
	}
	
	
	
	
	
	
	
	
	
	public function ListCreate()
	{
		//base
		$dpId = $this->session->userdata('UsDpID');
		$UsPsCode = $this->session->userdata('UsPsCode');
		$data['UsId'] = $this->session->userdata('UsID');
		
		$condition = array('AF_UsID' => $data['UsId'],'AF_DpId' => $dpId);
		$data['rs_af'] = $this->m_hr->qryListCreate($condition,'','',$dpId)->result();
		
		$this->output('AMP/GEN/create/v_listCreate',$data);
	}
	
	public function ConfirmCreate($af_id)
	{
		$this->m_HR_AF->AF_ID = $af_id;
		$this->m_HR_AF->get_by_key(true);
		$this->m_HR_AF->AF_Confirm = "yes";
		$this->m_HR_AF->update();
		
		redirect('AMP/GEN/c_createAssess/ListCreate','refresh');
	}
	
	public function DeleteCreate($af_id)
	{	
		redirect('AMP/GEN/c_createAssess/ListCreate','refresh');
	} 
	
}//END

?>