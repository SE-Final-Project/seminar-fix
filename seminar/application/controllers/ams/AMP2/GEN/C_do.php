<?php 
	if ( ! defined('BASEPATH')) exit('No direct script access allowed');
	require_once(dirname(__FILE__)."/../main_con.php");

class C_Do extends Main_con {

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
	   
	}
	
	
	//LIST
	public function ListDo()
	{	
		//base
		$dpId = $this->session->userdata('UsDpID');
		$UsPsCode = $this->session->userdata('UsPsCode');
		$UsId = $this->session->userdata('UsID');
		
		//ยังไม่ได้ทำ
		$condition = array(	'DU_UsId'=> $UsId ,'DU_UsPsCode'=> $UsPsCode, 'AF_ConfirmDefine'=>'yes');
		$condition2 = array(	'DA_UsId'=> $UsId ,'DA_UsPsCode'=> $UsPsCode);
		$data['rs_listNo'] = $this->m_main->listDoPersonInNo($condition,'','',$condition2);
		
		$data['checkNo'] = $data['rs_listNo']->num_rows();
		if($data['checkNo'] != null){
		foreach($data['rs_listNo']->result() AS $index=>$NO){
			//หาจำนวนคนประเมิน DU
			$condition = array(	'DU_AF_ID'=> $NO->AF_ID,
								'DU_Creater_UsPsCode'=> $UsPsCode,
								'DU_Creater_UsId'=> $UsId,
								'DU_Creater_DpId'=> $dpId);
			$data['rs_du'][$index] = $this->m_main->qryCountDU($condition,'','')->result();
			foreach($data['rs_du'][$index] AS $DU){
				echo $data['COUNT_DU01'][$index] = $DU->NUM;
			}
			
			if($NO->DD_Start&&$NO->DD_End != null){
				$START[$index] = $NO->DD_Start;
				$END[$index] = $NO->DD_End;
				
			}else{
				$START[$index] = null;
			}	
		}//foreach
		}else{}//if
		
		
		//ทำแล้ว
		$condition = array(	'DA_UsId'=> $UsId , 'DA_UsPsCode'=> $UsPsCode );
		$data['rs_listYes'] = $this->m_main->listDoPersonInYes($condition,'','');
		
		$data['checkYes'] = $data['rs_listYes']->num_rows();
		if($data['checkYes'] != null){
		foreach($data['rs_listYes']->result() AS $index=>$YES){
			
			//หาจำนวนคนประเมิน DU
			$condition = array(	'DU_AF_ID'=> $YES->AF_ID,
								'DU_Creater_UsPsCode'=> $UsPsCode,
								'DU_Creater_UsId'=> $UsId,
								'DU_Creater_DpId'=> $dpId);
			$data['rs_du'][$index] = $this->m_main->qryCountDU($condition,'','')->result();
			
			foreach($data['rs_du'][$index] AS $DU){
				$data['COUNT_DU02'][$index] = $DU->NUM;
			}
		
			if($YES->DD_Start&&$YES->DD_End != null){
				$START_YES[$index] = $YES->DD_Start;
				$END_YES[$index] = $YES->DD_End;
				
			}else{
				$START_YES[$index] = null;
			}	
		}//foreach
		}else{}//if
	
		
		$this->output('AMP/GEN/do/v_listDo',$data);
	} 
	
	public function DetailDoAssess($du_id)
	{
		
		$data['DU_ID'] = $du_id;
	
		//DU
		$condition = array('DU_ID'=> $du_id);
		$rs_du = $this->m_GEN_DU->qryDU($condition,'','')->row_array();
		
		$af_id = $rs_du['DU_AF_ID'];
		
		
		//AF
		$condition = array('AF_ID'=> $af_id);
		$data['rs_assess'] = $this->m_main->qryAFandTS($condition,'','');
		
		//SA
		$con_param = array('SA_AF_ID' => $af_id); 
		$data['rs_sa'] = $this->m_GEN_SA->qrySA($con_param,'','')->result();
		
		foreach($data['rs_sa'] AS $index=>$SA){
			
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
			
				foreach($data['rs_qrq'][$index] AS $index2=>$QRQ){
					//WLRQ
					$con_param = array('WLRQ_QRQ_ID' => $QRQ->QRQ_ID); 
					$data['rs_wlrq'][$index][$index2] = $this->m_main->qryWlrqLRQ($con_param,'','')->result();
				}
			}//RQ
			
		}//foreach
			$this->output('AMP/GEN/do/v_detailDo',$data);
	}
	
	public function InsertDoAssess()
	{
		//base
		$dpId = $this->session->userdata('UsDpID');
		$UsPsCode = $this->session->userdata('UsPsCode');
		$UsId = $this->session->userdata('UsID');
		
		
		//INPUT
		$du_id = $this->input->post('DU_ID');
		
		//DU
		$condition = array('DU_ID'=> $du_id);
		$rs_du = $this->m_GEN_DU->qryDU($condition,'','')->row_array();
		
		$af_id = $rs_du['DU_AF_ID'];
		
		//SA
		$con_param = array('SA_AF_ID' => $af_id); 
		$data['rs_sa'] = $this->m_GEN_SA->qrySA($con_param,'','')->result();
		
		foreach($data['rs_sa'] AS $index=>$SA){
			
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
			
				foreach($data['rs_qrq'][$index] AS $index2=>$QRQ){
					$ans = $this->input->post('r_'.$index.$index2);
					
					//INPUT
					$mrq_id = $this->input->post('MRQ_ID');
		
					//insert DA
					$this->m_GEN_DA->DA_ID = "";
					$this->m_GEN_DA->DA_AF_ID = $af_id;
					$this->m_GEN_DA->DA_SA_ID = $SA->SA_ID;
					$this->m_GEN_DA->DA_SA_No = $SA->SA_No;
					$this->m_GEN_DA->DA_TypeSection = "RQ";
					$this->m_GEN_DA->DA_Section_ID = $SA->SA_Section_ID;
					$this->m_GEN_DA->DA_Question_ID = $QRQ->QRQ_ID;
					$this->m_GEN_DA->DA_Model_ID = $mrq_id;
					$this->m_GEN_DA->DA_ANS = $ans;
					$this->m_GEN_DA->DA_Status = "in";
					$this->m_GEN_DA->DA_UsId = $UsId;
					$this->m_GEN_DA->DA_UsPsCode = $UsPsCode;
					$this->m_GEN_DA->DA_PO_ID = null;
					$this->m_GEN_DA->DA_DpId = $dpId;
					$this->m_GEN_DA->DA_DU_ID = $du_id;
					$this->m_GEN_DA->DA_Date = date('Y-m-d');
					$this->m_GEN_DA->insert();
					
				}
			}//RQ
		}//for
		redirect('AMP/GEN/c_do/ListDo','refresh');
	}//Function
	
}//END

?>