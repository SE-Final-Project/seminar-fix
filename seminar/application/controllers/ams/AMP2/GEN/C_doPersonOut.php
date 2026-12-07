<?php 
	class C_DoPersonout extends CI_Controller {

	function __construct() {
		parent::__construct();
		$this->load->library('encrypt');
		
		$PO_ID = $this->session->userdata('PO_ID');
		
		if($PO_ID != null){
			$data['PO_Name'] = $this->session->userdata('PO_Name');
			$data['dpName'] = $this->session->userdata('dpName');
		
			$this->load->view('AMP/GEN/personout/view/header',$data);
		
		}else{
			redirect('AMP/GEN/Login/index/','refresh');
		}
		
		
		//model
		$this->load->model('AMP/amp_model','m_main');
		$this->load->model('AMP/m_gen_defineuser','m_GEN_DU');
		$this->load->model('AMP/m_gen_sectionall','m_GEN_SA');
		$this->load->model('AMP/m_gen_sectionrq','m_GEN_SRQ');
		$this->load->model('AMP/m_gen_questionrq','m_GEN_QRQ');
		$this->load->model('AMP/m_gen_doassess','m_GEN_DA');
		$this->amp = $this->load->database('amp', TRUE);
		
		
		
		
		
		$this->session->set_userdata('LASTURL',$this->uri->uri_string());
		$val_lang = $this->session->userdata("LANGUAGE");
	
		if(empty($val_lang) || $val_lang=="TH"){
			$this->session->set_userdata('LANGUAGE','TH');
			$this->config->load("amp_lang_thai");
		}else if($val_lang=="EN"){
			$this->session->set_userdata('LANGUAGE','EN');
			$this->config->load("amp_lang_eng");
		}
	}
	
	//LIST
	public function ListDo()
	{	
		//base
		$PO_ID = $this->session->userdata('PO_ID');
		$dpId = $this->session->userdata('PO_DpId');
		
		//ยังไม่ได้ทำ
		$condition = array('DU_PO_ID'=> $PO_ID, 'AF_ConfirmDefine'=>'yes');
		$condition2 = array('DA_PO_ID'=> $PO_ID);
		$data['rs_listNo'] = $this->m_main->listDoPersonInNo($condition,'','',$condition2);
		
		$data['checkNo'] = $data['rs_listNo']->num_rows();
		if($data['checkNo'] != null){
		foreach($data['rs_listNo']->result() AS $index=>$NO){
			//หาจำนวนคนประเมิน DU
			$condition = array(	'DU_AF_ID'=> $NO->AF_ID,
								'DU_Creater_DpId'=> $dpId);
			$data['rs_du'][$index] = $this->m_main->qryCountDU($condition,'','')->result();
			foreach($data['rs_du'][$index] AS $DU){
				$data['COUNT_DU01'][$index] = $DU->NUM;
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
		$condition = array('DA_PO_ID'=> $PO_ID );
		$data['rs_listYes'] = $this->m_main->listDoPersonInYes($condition,'','');
		
		$data['checkYes'] = $data['rs_listYes']->num_rows();
		if($data['checkYes'] != null){
		foreach($data['rs_listYes']->result() AS $index=>$YES){
			
			//หาจำนวนคนประเมิน DU
			$condition = array(	'DU_AF_ID'=> $YES->AF_ID,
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
	
		
		$this->load->view('AMP/GEN/personout/v_listDo',$data);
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
			$this->load->view('AMP/GEN/personout/v_detailDo',$data);
	}
	
	public function InsertDoAssess()
	{
		//base
		$PO_ID = $this->session->userdata('PO_ID');
		$dpId = $this->session->userdata('PO_DpId');
		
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
					$this->m_GEN_DA->DA_Status = "out";
					$this->m_GEN_DA->DA_UsId = null;
					$this->m_GEN_DA->DA_UsPsCode = null;
					$this->m_GEN_DA->DA_PO_ID = $PO_ID;
					$this->m_GEN_DA->DA_DpId = $dpId;
					$this->m_GEN_DA->DA_DU_ID = $du_id;
					$this->m_GEN_DA->DA_Date = date('Y-m-d');
					$this->m_GEN_DA->insert();
					
				}
			}//RQ
		}//for
		redirect('AMP/GEN/c_doPersonOut/ListDo','refresh');
	}//Function
	
}//END

?>