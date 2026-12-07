<?php 
	if ( ! defined('BASEPATH')) exit('No direct script access allowed');
	require_once(dirname(__FILE__)."/../../main_con.php");

class C_createAssess extends Main_con {

	public function test()
	{
		$this->output('AMP/EDU/Create/v_test');
	}

	public function index()
	{
		$this->output('AMP/EDU/Create/v_index');
	}
//**********MODEL
	public function createModel()
	{

		$con_param = array('MRQ_UsPsCode' => $this->session->userdata('UsPsCode'));
		$data['rs_list_model'] = $this->m_edu_MRQ->qryListMRQ($con_param,'','')->result();

		$this->output('AMP/EDU/Create/v_createModel',$data);
	}

	public function createModelRQ()
	{
		$this->output_fancy('AMP/EDU/Create/v_createModelRQ');
	}

	public function insertModelRQ()
	{
		$intLine=$this->input->post('intLine');

		//MRQ (insert)
		$this->m_edu_MRQ->MRQ_ID = '';
		$this->m_edu_MRQ->MRQ_Name = trim($this->input->post('MRQ_Name')); 
		$this->m_edu_MRQ->MRQ_HeadQuestion = trim($this->input->post('MRQ_HeadQuestion'));
		$this->m_edu_MRQ->MRQ_HeadLevel = trim($this->input->post('MRQ_HeadLevel'));
		$this->m_edu_MRQ->MRQ_Date = date('Y-m-d');
		$this->m_edu_MRQ->MRQ_Confirm = 'no';
		$this->m_edu_MRQ->MRQ_UsPsCode = $this->session->userdata('UsPsCode');
		$this->m_edu_MRQ->insert();
		$data['mrq_id'] = $this->m_edu_MRQ->last_insert_id;

		for($indexRQ=0;$indexRQ<=$intLine;$indexRQ++){
		//LRQ (insert)
		$this->m_edu_LRQ->LRQ_ID = '';
		$this->m_edu_LRQ->LRQ_Name = $this->input->post('WRQ_Name'.$indexRQ); 
		$this->m_edu_LRQ->LRQ_No = $indexRQ;
		$this->m_edu_LRQ->LRQ_MRQ_ID = $data['mrq_id'];
		$this->m_edu_LRQ->insert();
		$data['mrq_id'] = $this->m_edu_MRQ->last_insert_id;
		//WRQ (insert)
		$this->m_edu_WRQ->WRQ_ID = '';
		$this->m_edu_WRQ->WRQ_Name = $this->input->post('WRQ_Name'.$indexRQ); 
		$this->m_edu_WRQ->WRQ_No = $indexRQ;
		$this->m_edu_WRQ->WRQ_Min = $this->input->post('WRQ_Min'.$indexRQ);
		$this->m_edu_WRQ->WRQ_Max = $this->input->post('WRQ_Max'.$indexRQ);
		$this->m_edu_WRQ->WRQ_MRQ_ID = $data['mrq_id'];
		$this->m_edu_WRQ->insert();
		}

		//echo '<script type="text/javascript">';
		//echo 'parent.$.fancybox.close();';
		//echo 'parent.location.reload()';
		//echo '</script>';
	}

	public function confirmModelRQ($mrq_id)
	{
		//MRQ (UPDATE)
		$this->m_edu_MRQ->MRQ_ID = $mrq_id;
		$this->m_edu_MRQ->get_by_key(true);
		$this->m_edu_MRQ->MRQ_Confirm = 'yes';
		$this->m_edu_MRQ->update();

		redirect('AMP/EDU/c_createAssess/createModel/','refresh');
	}

	public function editModelRQ()
	{
		$this->output('AMP/EDU/Create/v_editModelRQ');
	}

	public function deleteModelRQ($mrq_id)
	{
		

		//LRQ (DELETE)
		$con_param = array('LRQ_MRQ_ID' => $mrq_id);
		$data['rs_lrq'] = $this->m_edu_LRQ->qryLRQ($con_param,'','')->result();

		foreach($data['rs_lrq'] AS $LRQ){
			$this->m_edu_LRQ->LRQ_ID = $LRQ->LRQ_ID;
			$this->m_edu_LRQ->delete();
		}
		
		//WRQ (DELETE)
		$con_param = array('WRQ_MRQ_ID' => $mrq_id);
		$data['rs_wrq'] = $this->m_edu_WRQ->qryWRQ($con_param,'','')->result();

		foreach($data['rs_wrq'] AS $WRQ){
			$this->m_edu_WRQ->WRQ_ID = $WRQ->WRQ_ID;
			$this->m_edu_WRQ->delete();
		}

		//MRQ (DELETE)
		$this->m_edu_MRQ->MRQ_ID = $mrq_id;
		$this->m_edu_MRQ->delete();
		
		redirect('AMP/EDU/c_createAssess/createModel/','refresh');
	}

	public function showModelRQ($mrq_id)
	{
		//MRQ LRQ
		$con_param = array('MRQ_ID' => $mrq_id );
		$data['rs_mrq_lrq'] = $this->m_edu_MRQ->qryMRQ_LRQ($con_param,'','')->result();

		foreach ($data['rs_mrq_lrq'] as $index => $MRQ) {
			$data['rs_mrq_name'] = $MRQ->MRQ_Name;
			$data['rs_mrq_hquestion'] = $MRQ->MRQ_HeadQuestion;
			$data['rs_mrq_hlevel'] = $MRQ->MRQ_HeadLevel;
		}

		//MRQ WRQ
		$con_param = array('WRQ_MRQ_ID' => $mrq_id );
		$data['rs_wrq'] = $this->m_edu_WRQ->qryWRQ($con_param,'','')->result();

		$this->output_fancy('AMP/EDU/Create/v_showModelRQ',$data);
	}

//**********ASSESS

	public function createAssess()
	{
		$this->output('AMP/EDU/Create/v_createAssess');
	}

	public function insertAssess()
	{
		//AF (insert)
		$this->m_edu_AF->AF_ID = '';
		$this->m_edu_AF->AF_Name = trim($this->input->post('ASF_NAME')); 
		$this->m_edu_AF->AF_NameTopic = trim($this->input->post('ASF_NAMETOPIC'));
		$this->m_edu_AF->AF_Detail = trim($this->input->post('ASF_DETAIL'));
		$this->m_edu_AF->AF_Explanins = trim($this->input->post('ASF_EXPLANINS'));
		$this->m_edu_AF->AF_Permission = trim($this->input->post('ASF_PERMISSION'));
		$this->m_edu_AF->AF_Date = date('Y-m-d');
		$this->m_edu_AF->AF_Confirm = 'no';
		$this->m_edu_AF->AF_UsPsCode = $this->session->userdata('UsPsCode');
		$this->m_edu_AF->AF_Department = '0';
		$this->m_edu_AF->AF_TES_ID = '0';
		$this->m_edu_AF->insert();
		$data['af_id'] = $this->m_edu_AF->last_insert_id;
		
		//TES
		$con_param = array('TES_UsPsCode' => $this->session->userdata('UsPsCode')); 
		$data['rs_tes'] = $this->m_edu_TES->qryTES($con_param,'','')->result();

		$this->output('AMP/EDU/Create/v_createTextSection',$data);
	}

	public function insertTextSection()
	{
		$af_id = $this->input->post('af_id');
		
		//AF
		$this->m_edu_AF->AF_ID = $af_id;
		$this->m_edu_AF->get_by_key(true);
		$this->m_edu_AF->AF_TES_ID = trim($this->input->post('TES_ID'));
		$this->m_edu_AF->update();

		redirect('AMP/EDU/c_createAssess/detailAssess/'.$af_id,'refresh');
	}

	public function createSectionRQ($af_id)
	{
		$con_param = array('MRQ_UsPsCode' => $this->session->userdata('UsPsCode'),'MRQ_Confirm' => 'yes'); 
		$data['rs_mrq'] = $this->m_edu_MRQ->qryMRQ($con_param,'','')->result(); 
		$data['af_id'] = $af_id;
		$this->output_fancy('AMP/EDU/Create/v_createSectionRQ',$data);
	}

	public function insertSectionRQ()
	{
		$af_id = $this->input->post('AF_ID');
		
		//CHECK SA
		$con_param = array('SA_AF_ID' => $af_id); 
		$data['rs_sa'] = $this->m_edu_SA->qrySA($con_param,'','')->result();

		if($data['rs_sa']== null){
			//SRQ(insert)
			$this->m_edu_SRQ->SRQ_ID = '';
			$this->m_edu_SRQ->SRQ_Name = $this->input->post('SRQ_Name'); 
			$this->m_edu_SRQ->SRQ_No = '1';
			$this->m_edu_SRQ->SRQ_Weight = $this->input->post('SRQ_Weight');
			$this->m_edu_SRQ->SRQ_AF_ID = $this->input->post('AF_ID');
			$this->m_edu_SRQ->SRQ_MRQ_ID = $this->input->post('SRQ_MRQ_ID');
			$this->m_edu_SRQ->insert();
			$data['srq_id'] = $this->m_edu_SRQ->last_insert_id;

			//SA(insert)
			$this->m_edu_SA->SA_ID = '';
			$this->m_edu_SA->SA_TypeSection = 'RQ'; 
			$this->m_edu_SA->SA_No = '1';
			$this->m_edu_SA->SA_AF_ID = $af_id;
			$this->m_edu_SA->SA_Section_ID = $data['srq_id'];
			$this->m_edu_SA->insert();

		}else{
			
			foreach ($data['rs_sa'] as  $SA) {}
				$sa_no = $SA->SA_No;
				$sa_no = $sa_no+1;

			//SRQ(insert)
			$this->m_edu_SRQ->SRQ_ID = '';
			$this->m_edu_SRQ->SRQ_Name = $this->input->post('SRQ_Name'); 
			$this->m_edu_SRQ->SRQ_No = $sa_no;
			$this->m_edu_SRQ->SRQ_Weight = $this->input->post('SRQ_Weight');
			$this->m_edu_SRQ->SRQ_AF_ID = $this->input->post('AF_ID');
			$this->m_edu_SRQ->SRQ_MRQ_ID = $this->input->post('SRQ_MRQ_ID');
			$this->m_edu_SRQ->insert();
			$data['srq_id'] = $this->m_edu_SRQ->last_insert_id;

			//SA(insert)
			$this->m_edu_SA->SA_ID = '';
			$this->m_edu_SA->SA_TypeSection = 'RQ'; 
			$this->m_edu_SA->SA_No = $sa_no;
			$this->m_edu_SA->SA_AF_ID = $af_id;
			$this->m_edu_SA->SA_Section_ID = $data['srq_id'];
			$this->m_edu_SA->insert();
		}//else

		echo '<script type="text/javascript">';
		echo 'parent.$.fancybox.close();';
		echo 'parent.location.reload()';
		echo '</script>';
	}

	public function detailAssess($af_id)
	{
		//AF Join TES
		$con_param = array('AF_ID' => $af_id); 
		$data['rs_af_tes'] = $this->m_edu_AF->qryAFjoinTES($con_param,'','')->result();

		//SA
		$con_param = array('SA_AF_ID' => $af_id); 
		$data['rs_sa'] = $this->m_edu_SA->qrySA($con_param,'','')->result();

		foreach($data['rs_sa'] AS $index=>$SA){

			//SRQ
			$con_param = array('SRQ_AF_ID' => $af_id,'SRQ_ID' => $SA->SA_Section_ID); 
			$data['rs_srq'][$index] = $this->m_edu_SRQ->qrySRQ($con_param,'','')->result();

			//SRQ_MRQ_LRQ
			$con_param = array('SRQ_AF_ID' => $af_id,'SRQ_ID' => $SA->SA_Section_ID); 
			$data['rs_srq_mrq_lrq'][$index] = $this->m_edu_SRQ->qrySRQ_MRQ_LRQ($con_param,'','')->result();
			
			//QRQ
			$con_param = array('QRQ_SRQ_ID' => $SA->SA_Section_ID); 
			$data['rs_qrq'][$index] = $this->m_edu_QRQ->qryQRQ($con_param,'','')->result();
			
			foreach($data['rs_qrq'][$index] AS $index2=>$QRQ){
				//WQL
				$con_param = array('WQL_QRQ_ID' => $QRQ->QRQ_ID); 
				$data['rs_wql'][$index][$index2] = $this->m_edu_WQL->qryWQL_LRQ($con_param,'','')->result();
				
			}
		}
		
		$this->output('AMP/EDU/Create/v_detailAssess',$data);
	}

	public function listAssess()
	{
		//AF
		$con_param = array('AF_UsPsCode' => $this->session->userdata('UsPsCode')); 
		$data['rs_af'] = $this->m_edu_AF->qryListAF($con_param,'','')->result();
			
		$this->output('AMP/EDU/Create/v_listAssess',$data);
	}
	
	public function confirmAssess($af_id)
	{
		//AF (UPDATE)
		$this->m_edu_AF->AF_ID = $af_id;
		$this->m_edu_AF->get_by_key(true);
		$this->m_edu_AF->AF_Confirm = 'yes';
		$this->m_edu_AF->update();

		redirect('AMP/EDU/c_createAssess/listAssess/','refresh');
	}
	
//QUESTION
	public function addQuestionRQ($srq_id,$mrq_id)
	{
		$data['srq_id'] = $srq_id;
		
		//Max No QRQ
		$con_param = array('QRQ_SRQ_ID' => $srq_id); 
		$data['rs_maxqrq'] = $this->m_edu_QRQ->qryMaxNo($con_param,'','')->result();
		
		foreach($data['rs_maxqrq'] AS $QRQ_Max){
			if($QRQ_Max->Max==null){
				$data['qrq_no'] = '1';
			}else{
				$data['qrq_no'] = $QRQ_Max->Max+1;;
			}
		}
		
		//MRQ
		$con_param = array('SRQ_ID' => $srq_id); 
		$data['rs_srq_mrq_lrq'] = $this->m_edu_SRQ->qrySRQ_MRQ_LRQ($con_param,'','')->result();
		
		//Max Min WRQ
		$con_param = array('WRQ_MRQ_ID' => $mrq_id); 
		$data['rs_maxmin'] = $this->m_edu_WRQ->qryMaxMin($con_param,'','')->result();
		
		$this->output_fancy('AMP/EDU/Create/v_addQuestionRQ',$data);
	}
	
	public function insertQuestionRQ()
	{
		//POST QRQ
		$QRQ_Detail = $this->input->post("QRQ_Detail");
		$QRQ_Weight = $this->input->post("QRQ_Weight");
		$QRQ_No = $this->input->post("QRQ_No");
		$QRQ_SRQ_ID = $this->input->post("QRQ_SRQ_ID");
		
		//QRQ(insert)
			$this->m_edu_QRQ->QRQ_ID = '';
			$this->m_edu_QRQ->QRQ_Detail = $QRQ_Detail ; 
			$this->m_edu_QRQ->QRQ_Weight = $QRQ_Weight;
			$this->m_edu_QRQ->QRQ_No = $QRQ_No;
			$this->m_edu_QRQ->QRQ_Parent = '0';
			$this->m_edu_QRQ->QRQ_SRQ_ID = $QRQ_SRQ_ID;
			$this->m_edu_QRQ->insert();
			$data['qrq_id'] = $this->m_edu_QRQ->last_insert_id;
			
		//POST WQL
		$numindex = $this->input->post("numindex");
		for($index=0;$index<=$numindex;$index++){
			$WQL_Name = $this->input->post("WQL_Name".$index);
			$WQL_Weight = $this->input->post("WQL_Weight".$index);
			$WQL_No = $this->input->post("WQL_No".$index);
			$WQL_LRQ_ID = $this->input->post("WQL_LRQ_ID".$index);
		//WRQ(insert)	
			$this->m_edu_WQL->WQL_ID = '';
			$this->m_edu_WQL->WQL_Name = $WQL_Name ; 
			$this->m_edu_WQL->WQL_Weight = $WQL_Weight;
			$this->m_edu_WQL->WQL_No = $WQL_No;
			$this->m_edu_WQL->WQL_LRQ_ID = $WQL_LRQ_ID;
			$this->m_edu_WQL->WQL_QRQ_ID = $data['qrq_id'];
			$this->m_edu_WQL->insert();
		}
		
		echo '<script type="text/javascript">';
		echo 'parent.$.fancybox.close();';
		echo 'parent.location.reload()';
		echo '</script>';
	}
	
}
