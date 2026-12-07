<?php 
	if ( ! defined('BASEPATH')) exit('No direct script access allowed');
	require_once(dirname(__FILE__)."/../main_con.php");

class C_createAssess extends Main_con {

	function __construct(){
		parent::__construct();
		
		$this->load->model($this->config->item("amp_path")."amp_model","m_main");
		//ASSESS
		$this->load->model($this->config->item("amp_path")."m_gen_assessform","m_GEN_AF");
		$this->load->model($this->config->item("amp_path")."m_gen_textsection","m_GEN_TS");
		//MODEL
		$this->load->model($this->config->item("amp_path")."m_gen_modelrq","m_GEN_MRQ");
		//SECTION
		$this->load->model($this->config->item("amp_path")."m_gen_sectionall","m_GEN_SA");
		$this->load->model($this->config->item("amp_path")."m_gen_sectionrq","m_GEN_SRQ");
		//QUESTION
		$this->load->model($this->config->item("amp_path")."m_gen_questionrq","m_GEN_QRQ");
		$this->load->model($this->config->item("amp_path")."m_gen_weightlevelrq","m_GEN_WLRQ");
	}
	
	
	//CreateAssess
	public function CreateAssess($af_id="")
	{	
		$data['af_id'] = $af_id;
		$this->output('AMP/GEN/create/v_createAssess',$data);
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
		$rs_ts = $this->m_GEN_TS->qryTS($condition,'','')->row_array();
		$check = count($rs_ts);
		if($check==0){
			$this->m_GEN_TS->TS_ID = "";
			$this->m_GEN_TS->TS_Name = $TS_Name;
			$this->m_GEN_TS->TS_DpId = $dpId;
			$this->m_GEN_TS->insert();
			$ts_id = $this->m_GEN_TS->last_insert_id;
		}else{
			$ts_id = $rs_ts['TS_ID'];
		}
		
		//AF
		$af_id = $this->input->post('af_id');
		$AF_Name = $this->input->post('AF_Name');
		$AF_NameTopic = $this->input->post('AF_NameTopic');
		$AF_Detail = $this->input->post('AF_Detail');
		$AF_Explanins = $this->input->post('AF_Explanins');
		$AF_Permission = $this->input->post('AF_Permission');
		
		//ถ้าเกิดการล็อกอินจากระบบอื่นจะมีค่า  af_id ส่งมา
		if($af_id == null){
			$this->m_GEN_AF->AF_ID = "";
			$this->m_GEN_AF->AF_Name = $AF_Name;
			$this->m_GEN_AF->AF_NameTopic = $AF_NameTopic;
			$this->m_GEN_AF->AF_Detail = $AF_Detail;
			$this->m_GEN_AF->AF_Explanins = $AF_Explanins;
			$this->m_GEN_AF->AF_Permission = $AF_Permission;
			$this->m_GEN_AF->AF_Date = date('Y-m-d');
			$this->m_GEN_AF->AF_Confirm = "no";
			$this->m_GEN_AF->AF_UsPsCode = $UsPsCode;
			$this->m_GEN_AF->AF_UsId = $UsId;
			$this->m_GEN_AF->AF_DpId = $dpId;
			$this->m_GEN_AF->AF_TS_ID = $ts_id;
			$this->m_GEN_AF->AF_ConfirmDefine = "no";
			$this->m_GEN_AF->insert();
			$af_id = $this->m_GEN_AF->last_insert_id;
		}else{
			
			$this->m_GEN_AF->AF_ID = $af_id;
			$this->m_GEN_AF->AF_Name = $AF_Name;
			$this->m_GEN_AF->AF_NameTopic = $AF_NameTopic;
			$this->m_GEN_AF->AF_Detail = $AF_Detail;
			$this->m_GEN_AF->AF_Explanins = $AF_Explanins;
			$this->m_GEN_AF->AF_Permission = $AF_Permission;
			$this->m_GEN_AF->AF_Date = date('Y-m-d');
			$this->m_GEN_AF->AF_Confirm = "no";
			$this->m_GEN_AF->AF_UsPsCode = $UsPsCode;
			$this->m_GEN_AF->AF_UsId = $UsId;
			$this->m_GEN_AF->AF_DpId = $dpId;
			$this->m_GEN_AF->AF_TS_ID = $ts_id;
			$this->m_GEN_AF->AF_ConfirmDefine = "no";
			$this->m_GEN_AF->update();
		}
		redirect('AMP/GEN/c_createAssess/DetailAssess/'.$af_id,'refresh');
	} 
	
	//DetailAssess
	public function DetailAssess($af_id)
	{	
		//base
		$dpId = $this->session->userdata('UsDpID');
		$UsPsCode = $this->session->userdata('UsPsCode');
		$UsId = $this->session->userdata('UsID');
		
		$condition = array('AF_ID'=> $af_id, 'AF_UsPsCode'=> $UsPsCode, 'AF_UsId'=> $UsId);
		$data['rs_assess'] = $this->m_main->qryAFandTS($condition,'','');
		
		//SA
		$con_param = array('SA_AF_ID' => $af_id, 'SA_UsPsCode'=> $UsPsCode, 'SA_UsId'=> $UsId); 
		$data['rs_sa'] = $this->m_GEN_SA->qrySA($con_param,'','')->result();
		
		foreach($data['rs_sa'] AS $index=>$SA){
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
			}
			
		}
		
		$this->output('AMP/GEN/create/v_detailAssess',$data);
	} 
	
	//SectionRQ
	public function createSectionRQ($af_id)
	{
		//base
		$dpId = $this->session->userdata('UsDpID');
		$UsPsCode = $this->session->userdata('UsPsCode');
		$UsId = $this->session->userdata('UsID');
		
		$con_param = array('MRQ_UsPsCode' => $UsPsCode,'MRQ_UsId' => $UsId, 'MRQ_Confirm' => 'yes'); 
		$data['rs_mrq'] = $this->m_GEN_MRQ->qryMRQ($con_param,'','')->result(); 
		$data['af_id'] = $af_id;
		
		$this->output_fancy('AMP/GEN/create/v_createSectionRQ',$data);
	}
	
	public function insertSectionRQ()
	{
		//base
		$dpId = $this->session->userdata('UsDpID');
		$UsPsCode = $this->session->userdata('UsPsCode');
		$UsId = $this->session->userdata('UsID');
		
		$af_id = $this->input->post('AF_ID');
		
		//CHECK SA
		$con_param = array('SA_AF_ID' => $af_id, 'SA_UsPsCode'=> $UsPsCode, 'SA_UsId'=> $UsId); 
		$data['rs_sa'] = $this->m_GEN_SA->qrySA($con_param,'','')->result();

		if($data['rs_sa']== null){
			//SRQ(insert)
			$this->m_GEN_SRQ->SRQ_ID = '';
			$this->m_GEN_SRQ->SRQ_Name = $this->input->post('SRQ_Name'); 
			$this->m_GEN_SRQ->SRQ_No = '1';
			$this->m_GEN_SRQ->SRQ_Weight = $this->input->post('SRQ_Weight');
			$this->m_GEN_SRQ->SRQ_AF_ID = $this->input->post('AF_ID');
			$this->m_GEN_SRQ->SRQ_MRQ_ID = $this->input->post('SRQ_MRQ_ID');
			$this->m_GEN_SRQ->SRQ_UsId = $UsId;
			$this->m_GEN_SRQ->SRQ_UsPsCode = $UsPsCode;
			$this->m_GEN_SRQ->SRQ_DpId = $UsId;
			$this->m_GEN_SRQ->insert();
			$data['srq_id'] = $this->m_GEN_SRQ->last_insert_id;

			//SA(insert)
			$this->m_GEN_SA->SA_ID = '';
			$this->m_GEN_SA->SA_Type = 'RQ'; 
			$this->m_GEN_SA->SA_No = '1';
			$this->m_GEN_SA->SA_AF_ID = $af_id;
			$this->m_GEN_SA->SA_Section_ID = $data['srq_id'];
			$this->m_GEN_SA->SA_UsId = $UsId;
			$this->m_GEN_SA->SA_UsPsCode = $UsPsCode;
			$this->m_GEN_SA->SA_DpId = $UsId;
			$this->m_GEN_SA->insert();

		}else{
			
			foreach ($data['rs_sa'] as  $SA) {}
				$sa_no = $SA->SA_No;
				$sa_no = $sa_no+1;

			//SRQ(insert)
			$this->m_GEN_SRQ->SRQ_ID = '';
			$this->m_GEN_SRQ->SRQ_Name = $this->input->post('SRQ_Name'); 
			$this->m_GEN_SRQ->SRQ_No = $sa_no;
			$this->m_GEN_SRQ->SRQ_Weight = $this->input->post('SRQ_Weight');
			$this->m_GEN_SRQ->SRQ_AF_ID = $this->input->post('AF_ID');
			$this->m_GEN_SRQ->SRQ_MRQ_ID = $this->input->post('SRQ_MRQ_ID');
			$this->m_GEN_SRQ->SRQ_UsId = $UsId;
			$this->m_GEN_SRQ->SRQ_UsPsCode = $UsPsCode;
			$this->m_GEN_SRQ->SRQ_DpId = $UsId;
			$this->m_GEN_SRQ->insert();
			$data['srq_id'] = $this->m_GEN_SRQ->last_insert_id;

			//SA(insert)
			$this->m_GEN_SA->SA_ID = '';
			$this->m_GEN_SA->SA_Type = 'RQ'; 
			$this->m_GEN_SA->SA_No = $sa_no;
			$this->m_GEN_SA->SA_AF_ID = $af_id;
			$this->m_GEN_SA->SA_Section_ID = $data['srq_id'];
			$this->m_GEN_SA->SA_UsId = $UsId;
			$this->m_GEN_SA->SA_UsPsCode = $UsPsCode;
			$this->m_GEN_SA->SA_DpId = $UsId;
			$this->m_GEN_SA->insert();
		}//else

		echo '<script type="text/javascript">';
		echo 'parent.$.fancybox.close();';
		echo 'parent.location.reload()';
		echo '</script>';
	}
	
	
	//QuestionRQ
	public function AddQuestionRQ($srq_id,$mrq_id)
	{
		$data['srq_id'] = $srq_id;
		
		//Max No QRQ หาลำดับสูงสุด
		$con_param = array('QRQ_SRQ_ID' => $srq_id); 
		$data['rs_maxqrq'] = $this->m_main->qryQRQMaxNo($con_param,'','')->result();
		
		//หาลำดับของคำถาม
		foreach($data['rs_maxqrq'] AS $QRQ_Max){
			if($QRQ_Max->Max==null){
				$data['qrq_no'] = '1';
			}else{
				$data['qrq_no'] = $QRQ_Max->Max+1;;
			}
		}
		
		//SrqMrqLrq
		$con_param = array('SRQ_ID' => $srq_id); 
		$data['rs_section'] = $this->m_main->qrySrqMrqLrq($con_param,'','')->result();
		
		//Max Min WRQ
		$con_param = array('LRQ_MRQ_ID' => $mrq_id); 
		$data['rs_maxmin'] = $this->m_main->qryLevelMaxMin($con_param,'','')->result();
		
		$this->output_fancy('AMP/GEN/create/v_addQuestionRQ',$data);
	}
	
	public function insertQuestionRQ()
	{
		//base
		$dpId = $this->session->userdata('UsDpID');
		$UsPsCode = $this->session->userdata('UsPsCode');
		$UsId = $this->session->userdata('UsID');
		
		//POST QRQ
		$QRQ_Detail = $this->input->post("QRQ_Detail");
		$QRQ_Weight = $this->input->post("QRQ_Weight");
		$QRQ_No = $this->input->post("QRQ_No");
		$QRQ_SRQ_ID = $this->input->post("QRQ_SRQ_ID");
		
		$af_id = $this->input->post("AF_ID");
		
		//QRQ(insert)
			$this->m_GEN_QRQ->QRQ_ID = '';
			$this->m_GEN_QRQ->QRQ_Detail = $QRQ_Detail ; 
			$this->m_GEN_QRQ->QRQ_No = $QRQ_No;
			$this->m_GEN_QRQ->QRQ_Weight = $QRQ_Weight;
			$this->m_GEN_QRQ->QRQ_Parent = '0';
			$this->m_GEN_QRQ->QRQ_SRQ_ID = $QRQ_SRQ_ID;
			$this->m_GEN_QRQ->QRQ_AF_ID = $af_id;
			$this->m_GEN_QRQ->QRQ_UsId = $UsId;
			$this->m_GEN_QRQ->QRQ_UsPsCode = $UsPsCode;
			$this->m_GEN_QRQ->QRQ_DpId = $dpId;
			$this->m_GEN_QRQ->insert();
			$qrq_id = $this->m_GEN_QRQ->last_insert_id;
			
		//POST WQL
		$numindex = $this->input->post("numindex");
		for($index=0;$index<=$numindex;$index++){
			
			$WQL_Weight = $this->input->post("WQL_Weight".$index);
			$WQL_LRQ_ID = $this->input->post("WQL_LRQ_ID".$index);
			
			//WRQ(insert)	
			$this->m_GEN_WLRQ->WLRQ_ID = '';
			$this->m_GEN_WLRQ->WLRQ_Weight = $WQL_Weight ; 
			$this->m_GEN_WLRQ->WLRQ_LRQ_ID = $WQL_LRQ_ID;
			$this->m_GEN_WLRQ->WLRQ_QRQ_ID = $qrq_id;
			$this->m_GEN_WLRQ->WLRQ_SRQ_ID = $QRQ_SRQ_ID;
			$this->m_GEN_WLRQ->WLRQ_AF_ID = $af_id;
			$this->m_GEN_WLRQ->WLRQ_UsId = $UsId;
			$this->m_GEN_WLRQ->WLRQ_UsPsCode = $UsPsCode;
			$this->m_GEN_WLRQ->WLRQ_DpId = $dpId;
			$this->m_GEN_WLRQ->insert();
		}
		
		echo '<script type="text/javascript">';
		echo 'parent.$.fancybox.close();';
		echo 'parent.location.reload()';
		echo '</script>';
	}
	
	public function ListCreate()
	{
		//base
		$dpId = $this->session->userdata('UsDpID');
		$UsPsCode = $this->session->userdata('UsPsCode');
		$data['UsId'] = $this->session->userdata('UsID');
		
		$condition = array('AF_UsID' => $data['UsId'],'AF_DpId' => $dpId);
		$data['rs_af'] = $this->m_main->qryListCreate($condition,'','',$dpId)->result();
		
		$this->output('AMP/GEN/create/v_listCreate',$data);
	}
	
	public function ConfirmCreate($af_id)
	{
		$this->m_GEN_AF->AF_ID = $af_id;
		$this->m_GEN_AF->get_by_key(true);
		$this->m_GEN_AF->AF_Confirm = "yes";
		$this->m_GEN_AF->update();
		
		redirect('AMP/GEN/c_createAssess/ListCreate','refresh');
	}
	
	public function DeleteCreate($af_id)
	{	
		redirect('AMP/GEN/c_createAssess/ListCreate','refresh');
	} 
	
}//END

?>