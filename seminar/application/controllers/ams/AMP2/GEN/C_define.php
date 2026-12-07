<?php 
	if ( ! defined('BASEPATH')) exit('No direct script access allowed');
	require_once(dirname(__FILE__)."/../main_con.php");

class C_Define extends Main_con {

	function __construct(){
		parent::__construct();
		$this->load->model($this->config->item("amp_path")."amp_model","m_main");
		
		//DEFINE
		$this->load->model($this->config->item("amp_path")."m_gen_definedate","m_GEN_DD");
		$this->load->model($this->config->item("amp_path")."m_gen_defineuser","m_GEN_DU");
		
		//ASSESS
		$this->load->model($this->config->item("amp_path")."m_gen_assessform","m_GEN_AF");
		
		//GROUP
		$this->load->model($this->config->item("amp_path")."m_gen_usergroup","m_GEN_UGP");
	   
	}
	
	
	//LIST
	public function ListDefine()
	{	
		//base
		$dpId = $this->session->userdata('UsDpID');
		$UsPsCode = $this->session->userdata('UsPsCode');
		$UsId = $this->session->userdata('UsID');
		
		//ยังไม่ได้กำหนด
		$condition = array(	'AF_Confirm'=> 'yes',
							'AF_UsPsCode'=> $UsPsCode,
							'AF_UsId'=> $UsId,
							'AF_DpId'=> $dpId,
							'AF_ConfirmDefine'=> 'no');
		$data['rs_afno'] = $this->m_GEN_AF->qryAF($condition,'','')->result();
		
		foreach($data['rs_afno'] AS $index=>$AF){
			
			//หาจำนวนคนประเมิน DU
			$condition = array(	'DU_AF_ID'=> $AF->AF_ID,
								'DU_Creater_UsPsCode'=> $UsPsCode,
								'DU_Creater_UsId'=> $UsId,
								'DU_Creater_DpId'=> $dpId);
			$data['rs_du'][$index] = $this->m_main->qryCountDU($condition,'','')->result();
			
			foreach($data['rs_du'][$index] AS $DU){
				$data['COUNT_DU'][$index] = $DU->NUM;
			}
			
			//หาวันประเมิน DU
			$condition = array(	'DD_AF_ID'=> $AF->AF_ID,
								'DD_Creater_UsPsCode'=> $UsPsCode,
								'DD_Creater_UsId'=> $UsId,
								'DD_Creater_DpId'=> $dpId);
			$data['rs_dd'][$index] = $this->m_GEN_DD->qryDD($condition,'','')->result();
			
			if($data['rs_dd'][$index] != null){
				foreach($data['rs_dd'][$index] AS $DD){
					$data['START'][$index] = $DD->DD_Start;
					$data['END'][$index] = $DD->DD_End;
				}//foreach
			}else{
				$data['START'][$index] = null;
				$data['END'][$index] = null;
			}//else
			
		}//foreach AF
		
		//กำหนดแล้ว
		$condition = array(	'AF_Confirm'=> 'yes',
							'AF_UsPsCode'=> $UsPsCode,
							'AF_UsId'=> $UsId,
							'AF_DpId'=> $dpId,
							'AF_ConfirmDefine'=> 'yes');
		$data['rs_afyes'] = $this->m_GEN_AF->qryAF($condition,'','')->result();
		
		foreach($data['rs_afyes'] AS $index=>$val){
			
			//หาจำนวนคนประเมิน DU
			$condition = array(	'DU_AF_ID'=> $val->AF_ID,
								'DU_Creater_UsPsCode'=> $UsPsCode,
								'DU_Creater_UsId'=> $UsId,
								'DU_Creater_DpId'=> $dpId);
			$data['rs_du'][$index] = $this->m_main->qryCountDU($condition,'','')->result();
			
			foreach($data['rs_du'][$index] AS $DU){
				$data['COUNT_DU02'][$index] = $DU->NUM;
			}
			
			//หาวันประเมิน DU
			$condition = array(	'DD_AF_ID'=> $val->AF_ID,
								'DD_Creater_UsPsCode'=> $UsPsCode,
								'DD_Creater_UsId'=> $UsId,
								'DD_Creater_DpId'=> $dpId);
			$data['rs_dd'][$index] = $this->m_GEN_DD->qryDD($condition,'','')->result();
			
			if($data['rs_dd'][$index] != null){
				foreach($data['rs_dd'][$index] AS $DD){
					$data['START02'][$index] = $DD->DD_Start;
					$data['END02'][$index] = $DD->DD_End;
				}//foreach
			}else{
				$data['START02'][$index] = null;
				$data['END02'][$index] = null;
			}//else
			
		}//foreach AF
		
		$this->output('AMP/GEN/define/v_listDefine',$data);
	} 
	
	//EditDefine
	public function EditDefine($af_id)
	{	
		//base
		$dpId = $this->session->userdata('UsDpID');
		$UsPsCode = $this->session->userdata('UsPsCode');
		$UsId = $this->session->userdata('UsID');
		
		//AF
		$condition = array(	'AF_ID'=> $af_id);
		$data['rs_af'] = $this->m_GEN_AF->qryAF($condition,'','')->result();
		
		//DD
		$condition = array(	'DD_AF_ID'=> $af_id);
		$data['rs_dd'] = $this->m_GEN_DD->qryDD($condition,'','')->result();
		
			if($data['rs_dd'] != null){
				foreach($data['rs_dd'] AS $DD){
					$data['START'] = $DD->DD_Start;
					$data['END'] = $DD->DD_End;
				}//foreach
			}else{
				$data['START'] = null;
				$data['END'] = null;
			}//else
		
		//DU
		$condition = array(	'DU_AF_ID'=> $af_id);
		$data['rs_afdu'] = $this->m_main->qryAfDu($condition,'','');
		$data['check'] = $data['rs_afdu']->num_rows();
		
		if($data['check'] != null){
			foreach($data['rs_afdu']->result() AS $index=>$DU){
				if($DU->DU_Status == 'in'){
					$condition = array(	'DU_AF_ID'=> $af_id,'DU_UsPsCode'=> $DU->DU_UsPsCode,'DU_UsId'=> $DU->DU_UsId);
					$data['rs_personIn'][$index] = $this->m_main->qryDUPersonIn($condition,'','');
				}else if($DU->DU_Status == 'out'){
					$condition = array(	'DU_AF_ID'=> $af_id,'DU_PO_ID'=> $DU->DU_PO_ID);
					$data['rs_personOut'][$index] = $this->m_main->qryDUPersonOut($condition,'','');
				}else{
				}
			}//foreach
		}//if
		
		
		//--------------AddPerson
		$condition = array(	'GP_UsPsCode'=> $UsPsCode,'GP_UsId'=> $UsId,'GP_DpId'=> $dpId,'GP_Confirm'=> "yes");
		$data['rs_ugp'] = $this->m_main->qryListUserGroup($condition,'','');
		
		$data['check'] = $data['rs_ugp']->num_rows();
		
		$this->output('AMP/GEN/define/v_defineDetail',$data);
	} 
	
	
	//EditDefine
	public function insertPersonAssess()
	{
		//base
		$dpId = $this->session->userdata('UsDpID');
		$UsPsCode = $this->session->userdata('UsPsCode');
		$UsId = $this->session->userdata('UsID');
		
		//INPUT
		$numgp = $this->input->post('hdnCount');
		$af_id = $this->input->post('af_id');
		
		for($i=1;$i<=$numgp;$i++){
			$gp_id[$i] = $this->input->post('Chk'.$i);
			
			$condition = array(	'UGP_GP_ID'=>$gp_id[$i]);
			$data['rs_ugp'][$i] = $this->m_GEN_UGP->qryUGP($condition,'','');
			$check = $data['rs_ugp'][$i]->num_rows();
			
			if($check != null){
			foreach($data['rs_ugp'][$i]->result() AS $UGP){
				if($UGP->UGP_Status == "in"){
				
					//หาว่าคนถูกกำหนดแล้วหรือไม่
					$condition = array(	'DU_UsPsCode'=>$UGP->UGP_UsPsCode,'DU_UsId'=>$UGP->UGP_UsId,'DU_AF_ID'=>$af_id);
					$data['rs_havein'] = $this->m_GEN_DU->qryDU($condition,'','');
					$havein =$data['rs_havein']->num_rows();
					
					if($havein == null){
					$this->m_GEN_DU->DU_ID = "";
					$this->m_GEN_DU->DU_Status = "in";
					$this->m_GEN_DU->DU_Date = date('Y-m-d');
					$this->m_GEN_DU->DU_UsId = $UGP->UGP_UsId;
					$this->m_GEN_DU->DU_UsPsCode = $UGP->UGP_UsPsCode;
					$this->m_GEN_DU->DU_PO_ID = null;
					$this->m_GEN_DU->DU_DpId = $UGP->UGP_DpId;
					$this->m_GEN_DU->DU_GP_ID = $UGP->UGP_GP_ID;
					$this->m_GEN_DU->DU_AF_ID = $af_id;
					$this->m_GEN_DU->DU_Creater_UsId = $UsId;
					$this->m_GEN_DU->DU_Creater_UsPsCode = $UsPsCode;
					$this->m_GEN_DU->DU_Creater_DpId = $dpId;
					$this->m_GEN_DU->insert();
					}else{}
					
				}else if($UGP->UGP_Status == "out"){
					
					//หาว่าคนถูกกำหนดแล้วหรือไม่
					$condition = array(	'DU_PO_ID'=>$UGP->UGP_PO_ID,'DU_AF_ID'=>$af_id);
					$data['rs_haveout'] = $this->m_GEN_DU->qryDU($condition,'','');
					$haveout =$data['rs_haveout']->num_rows();
					
					if($haveout == null){
					$this->m_GEN_DU->DU_ID = "";
					$this->m_GEN_DU->DU_Status = "out";
					$this->m_GEN_DU->DU_Date = date('Y-m-d');
					$this->m_GEN_DU->DU_UsId = null;
					$this->m_GEN_DU->DU_UsPsCode = null;
					$this->m_GEN_DU->DU_PO_ID = $UGP->UGP_PO_ID;
					$this->m_GEN_DU->DU_DpId = $UGP->UGP_DpId;
					$this->m_GEN_DU->DU_GP_ID = $UGP->UGP_GP_ID;
					$this->m_GEN_DU->DU_AF_ID = $af_id;
					$this->m_GEN_DU->DU_Creater_UsId = $UsId;
					$this->m_GEN_DU->DU_Creater_UsPsCode = $UsPsCode;
					$this->m_GEN_DU->DU_Creater_DpId = $dpId;
					$this->m_GEN_DU->insert();
					}else{}
					
				}else{}
			}//foreach
			}//if
			else{}
		}//for
		
		redirect('AMP/GEN/c_define/EditDefine/'.$af_id,'refresh');
	}//FUNCTION
	
	//DeleteUser
	public function DeleteUser($du_id,$af_id)
	{
		$this->m_GEN_DU->DU_ID = $du_id;
		$this->m_GEN_DU->delete();
		
		redirect('AMP/GEN/c_define/EditDefine/'.$af_id,'refresh');
	}
	

	//insertDefineDate
	public function insertDefineDate()
	{
		//base
		$dpId = $this->session->userdata('UsDpID');
		$UsPsCode = $this->session->userdata('UsPsCode');
		$UsId = $this->session->userdata('UsID');
		
		$af_id = $this->input->post('af_id');
		
		$condition = array(	'DD_AF_ID'=>$af_id);
		$rs_dd = $this->m_GEN_DD->qryDD($condition,'','')->result();
		$num_dd = count($rs_dd);
		
		if($num_dd != 0){
			foreach($rs_dd AS $val){
				$this->m_GEN_DD->DD_ID = $val->DD_ID;
				$this->m_GEN_DD->get_by_key(true);
				$this->m_GEN_DD->DD_Start = splitDateForm3($this->input->post('dateStart'),'/');
				$this->m_GEN_DD->DD_End = splitDateForm3($this->input->post('dateEnd'),'/');
				$this->m_GEN_DD->DD_Create_Date = date('Y-m-d');
				$this->m_GEN_DD->update();
			}
		}else{
			$this->m_GEN_DD->DD_ID = "";
			$this->m_GEN_DD->DD_Start = splitDateForm3($this->input->post('dateStart'),'/');
			$this->m_GEN_DD->DD_End = splitDateForm3($this->input->post('dateEnd'),'/');
			$this->m_GEN_DD->DD_Creater_UsId = $UsId;
			$this->m_GEN_DD->DD_Creater_UsPsCode = $UsPsCode;
			$this->m_GEN_DD->DD_Creater_DpId = $dpId;
			$this->m_GEN_DD->DD_Create_Date = date('Y-m-d');
			$this->m_GEN_DD->DD_AF_ID = $this->input->post('af_id');
			$this->m_GEN_DD->insert();
		}
		redirect('AMP/GEN/c_define/EditDefine/'.$af_id,'refresh');
	}
	
	
	public function ConfirmDefine($af_id)
	{
		$this->m_GEN_AF->AF_ID = $af_id;
		$this->m_GEN_AF->get_by_key(true);
		$this->m_GEN_AF->AF_ConfirmDefine = "yes";
		$this->m_GEN_AF->update();
		
		redirect('AMP/GEN/c_define/ListDefine','refresh');
	}
	
}//END

?>