<?php 
	if ( ! defined('BASEPATH')) exit('No direct script access allowed');
	require_once(dirname(__FILE__)."/../main_con.php");

class C_Model extends Main_con {

	function __construct(){
		parent::__construct();
		$this->load->model($this->config->item("amp_path")."amp_model","m_main");
		$this->load->model($this->config->item("amp_path")."amp_hr_model","m_hr");
	    $this->load->model($this->config->item("amp_path")."m_gen_modelrq","m_GEN_MRQ");
		$this->load->model($this->config->item("amp_path")."m_gen_levelrq","m_GEN_LRQ");
		
		$this->load->model($this->config->item("amp_path")."m_gen_modelpq","m_GEN_MPQ");
		$this->load->model($this->config->item("amp_path")."m_gen_levelpq","m_GEN_LPQ");
	}
	
	//CreateAssess
	public function ListModel()
	{	
		$dpId = $this->session->userdata('UsDpID');
		$UsPsCode = $this->session->userdata('UsPsCode');
		$UsId = $this->session->userdata('UsID');
		
		$condition = array('MRQ_DpId'=> $dpId, 'MRQ_UsPsCode'=> $UsPsCode, 'MRQ_UsId'=> $UsId);
		$data['rs_mrq'] = $this->m_GEN_MRQ->qryMRQ($condition,'','');
		
		$condition = array('MPQ_DpId'=> $dpId, 'MPQ_UsPsCode'=> $UsPsCode, 'MPQ_UsId'=> $UsId);
		$data['rs_mpq'] = $this->m_GEN_MPQ->qryMPQ($condition,'','');
		
		$this->output('AMP/GEN/model/v_listModel',$data);
	} 
	
	public function ShowModelRQ($mrq_id)
	{	
		//MRQ
		$con_param = array('MRQ_ID' => $mrq_id); 
		$data['rs_mrq'] = $this->m_hr->Mrq_Lrq($con_param,'','')->result();
		$data['num_level'] = count($data['rs_mrq']);
			
		$this->output_fancy('AMP/GEN/model/v_showModelRQ',$data);
	}
	
	public function CreateModelRQ()
	{	
		$this->output_fancy('AMP/GEN/model/v_createModelRQ');
	}
	
	public function InsertModelRQ()
	{	
		//base
		$dpId = $this->session->userdata('UsDpID');
		$UsPsCode = $this->session->userdata('UsPsCode');
		$UsId = $this->session->userdata('UsID');
		
		//MRQ
		$MRQ_Name = $this->input->post('MRQ_Name');
		$MRQ_HeadQuestion = $this->input->post('MRQ_HeadQuestion');
		$MRQ_HeadLevel = $this->input->post('MRQ_HeadLevel');
		
		$this->m_GEN_MRQ->MRQ_ID = "";
		$this->m_GEN_MRQ->MRQ_Name = $MRQ_Name;
		$this->m_GEN_MRQ->MRQ_HeadQuestion = $MRQ_HeadQuestion;
		$this->m_GEN_MRQ->MRQ_HeadLevel = $MRQ_HeadLevel;
		$this->m_GEN_MRQ->MRQ_Date = date('Y-m-d');
		$this->m_GEN_MRQ->MRQ_Confirm = "no";
		$this->m_GEN_MRQ->MRQ_UsPsCode = $UsPsCode;
		$this->m_GEN_MRQ->MRQ_UsId = $UsId;
		$this->m_GEN_MRQ->MRQ_DpId = $dpId;
		$this->m_GEN_MRQ->insert();
		$mrq_id = $this->m_GEN_MRQ->last_insert_id;
		
		//LRQ
		$numUser = $LRQ_Name = $this->input->post('intTextBox');
		
		
		$num=1;
		for($i=1;$i<=$numUser;$i++){
			$LRQ_Name = $this->input->post('LRQ_Name_'.$i);
			$LRQ_Min = $this->input->post('LRQ_Min_'.$i);
			$LRQ_Max = $this->input->post('LRQ_Max_'.$i);
			
			if($LRQ_Name!=null && $LRQ_Min!=null && $LRQ_Max!=null){
				$this->m_GEN_LRQ->LRQ_ID = "";
				$this->m_GEN_LRQ->LRQ_Name = $LRQ_Name;
				$this->m_GEN_LRQ->LRQ_No = $num;
				$this->m_GEN_LRQ->LRQ_Min = $LRQ_Min;
				$this->m_GEN_LRQ->LRQ_Max = $LRQ_Max;
				$this->m_GEN_LRQ->LRQ_MRQ_ID = $mrq_id;
				$this->m_GEN_LRQ->insert();
				$num++;
			}else{}
		}//for
		
		echo '<script type="text/javascript">';
		echo 'parent.$.fancybox.close();';
		echo 'parent.location.reload()';
		echo '</script>';
	}
	
	public function ShowModelPQ($mpq_id)
	{	
		//MRQ
		$con_param = array('MPQ_ID' => $mpq_id); 
		$data['rs_mpq'] = $this->m_hr->Mpq_Lpq($con_param,'','')->result();
		$data['num_level'] = count($data['rs_mpq']);
			
		$this->output_fancy('AMP/GEN/model/v_showModelPQ',$data);
	}
	
	public function ConfirmModelRQ($mrq_id)
	{	
		$this->m_GEN_MRQ->MRQ_ID = $mrq_id;
		$this->m_GEN_MRQ->get_by_key(true);
		$this->m_GEN_MRQ->MRQ_Confirm = "yes";
		$this->m_GEN_MRQ->update();
		redirect('AMP/GEN/c_model/ListModel','refresh');
	} 
	
	public function DeleteModelRQ($mrq_id)
	{	
		$this->m_GEN_MRQ->MRQ_ID = $mrq_id;
		$this->m_GEN_MRQ->delete();
		
		$condition = array('LRQ_MRQ_ID'=> $mrq_id);
		$data['rs_lrq'] = $this->m_GEN_LRQ->qryLRQ($condition,'','');
		
		foreach($data['rs_lrq']->result() AS $val){
		$this->m_GEN_LRQ->LRQ_ID = $val->LRQ_ID;
		$this->m_GEN_LRQ->delete();
		}
		redirect('AMP/GEN/c_model/ListModel','refresh');
	} 
	
	
	public function CreateModelPQ()
	{	
		$this->output_fancy('AMP/GEN/model/v_createModelPQ');
	}
	
	public function InsertModelPQ()
	{	
		//base
		$dpId = $this->session->userdata('UsDpID');
		$UsPsCode = $this->session->userdata('UsPsCode');
		$UsId = $this->session->userdata('UsID');
		
		//MPQ
		$MPQ_Name = $this->input->post('MPQ_Name');
		$MPQ_HeadQuestion = $this->input->post('MPQ_HeadQuestion');
		$MPQ_HeadLevel = $this->input->post('MPQ_HeadLevel');
		
		$this->m_GEN_MPQ->MPQ_ID = "";
		$this->m_GEN_MPQ->MPQ_Name = $MPQ_Name;
		$this->m_GEN_MPQ->MPQ_HeadQuestion = $MPQ_HeadQuestion;
		$this->m_GEN_MPQ->MPQ_HeadLevel = $MPQ_HeadLevel;
		$this->m_GEN_MPQ->MPQ_Date = date('Y-m-d');
		$this->m_GEN_MPQ->MPQ_Confirm = "no";
		$this->m_GEN_MPQ->MPQ_UsPsCode = $UsPsCode;
		$this->m_GEN_MPQ->MPQ_UsId = $UsId;
		$this->m_GEN_MPQ->MPQ_DpId = $dpId;
		$this->m_GEN_MPQ->insert();
		$mpq_id = $this->m_GEN_MPQ->last_insert_id;

		
		//LPQ
		$numUser = $LPQ_Name = $this->input->post('intTextBox');
		
		
		$num=1;
		for($i=1;$i<=$numUser;$i++){
			$LPQ_Name = $this->input->post('LPQ_Name_'.$i);
			$LPQ_Min = $this->input->post('LPQ_Min_'.$i);
			$LPQ_Max = $this->input->post('LPQ_Max_'.$i);
			
			if($LPQ_Name!=null && $LPQ_Min!=null && $LPQ_Max!=null){
				$this->m_GEN_LPQ->LPQ_ID = "";
				$this->m_GEN_LPQ->LPQ_Name = $LPQ_Name;
				$this->m_GEN_LPQ->LPQ_No = $num;
				$this->m_GEN_LPQ->LPQ_Min = $LPQ_Min;
				$this->m_GEN_LPQ->LPQ_Max = $LPQ_Max;
				$this->m_GEN_LPQ->LPQ_MPQ_ID = $mpq_id;
				$this->m_GEN_LPQ->insert();
				$num++;
			}else{}
		}//for
		
		echo '<script type="text/javascript">';
		echo 'parent.$.fancybox.close();';
		echo 'parent.location.reload()';
		echo '</script>';
	}
	
	public function ConfirmModelPQ($mpq_id)
	{	
		$this->m_GEN_MPQ->MPQ_ID = $mpq_id;
		$this->m_GEN_MPQ->get_by_key(true);
		$this->m_GEN_MPQ->MPQ_Confirm = "yes";
		$this->m_GEN_MPQ->update();
		redirect('AMP/GEN/c_model/ListModel','refresh');
	} 
	
	public function DeleteModelPQ($mpq_id)
	{	
		$this->m_GEN_MPQ->MPQ_ID = $mpq_id;
		$this->m_GEN_MPQ->delete();
		
		$condition = array('LPQ_MPQ_ID'=> $mpq_id);
		$data['rs_lpq'] = $this->m_GEN_LPQ->qryLPQ($condition,'','');
		
		foreach($data['rs_lpq']->result() AS $val){
		$this->m_GEN_LPQ->LPQ_ID = $val->LPQ_ID;
		$this->m_GEN_LPQ->delete();
		}
		redirect('AMP/GEN/c_model/ListModel','refresh');
	} 
	
}//END

?>