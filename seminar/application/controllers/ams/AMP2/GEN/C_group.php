<?php 
	if ( ! defined('BASEPATH')) exit('No direct script access allowed');
	require_once(dirname(__FILE__)."/../main_con.php");

class C_group extends Main_con {

	function __construct(){
		parent::__construct();
		$this->load->model($this->config->item("amp_path")."amp_model","m_main");
		$this->load->model($this->config->item("amp_path")."m_gen_personout","m_GEN_PO");
		$this->load->model($this->config->item("amp_path")."m_gen_usergroup","m_GEN_UGP");
		$this->load->model($this->config->item("amp_path")."m_gen_group","m_GEN_GP");
	}
	
	//ListGroup
	public function ListGroup()
	{	
		//Base
		$dpId = $this->session->userdata('UsDpID');
		$UsPsCode = $this->session->userdata('UsPsCode');
		$UsId = $this->session->userdata('UsID');
		
		//Usergroup
		$condition = array('GP_DpId'=> $dpId, 'GP_UsPsCode'=> $UsPsCode, 'GP_UsId'=> $UsId);
		$data['rs_list'] = $this->m_main->qryListUserGroup($condition,'','');
		
		$this->output('AMP/GEN/group/v_listGroup',$data);
	} 
	
	public function CreateGroup()
	{	
		//Base
		$dpId = $this->session->userdata('UsDpID');
		$UsPsCode = $this->session->userdata('UsPsCode');
		$UsId = $this->session->userdata('UsID');
		
		//ชื่อวิทยาลัย
		$condition = array('dpId'=>$dpId);
		$name_dept = $this->m_main->nameDept($condition,'','')->row_array();
		$data['name_departmant'] = $name_dept['dpName'];
		
		
		//Hr
		$this->load->model($this->config->item('pp_folder').'m_department');
		$dp = $this->m_department;	
		$this->data['rs_dept'] = $dp->getDeptGroupByFlag('Y', $dpId);
		$data['Department1'] = $this->m_main->getFirstDepart($dpId,$this->data['rs_dept'],0,$parentId=0);
		
		$data['checkPersonIn'] = 0;
		 
		$this->output_fancy('AMP/GEN/group/v_createGroup',$data);
	} 
	
	public function serchPerson()
	{
		//Base
		$dpId = $this->session->userdata('UsDpID');
		$UsPsCode = $this->session->userdata('UsPsCode');
		$UsId = $this->session->userdata('UsID');
		
		//ชื่อวิทยาลัย
		$condition = array('dpId'=>$dpId);
		$name_dept = $this->m_main->nameDept($condition,'','')->row_array();
		$data['name_departmant'] = $name_dept['dpName'];
		
		
		//Hr
		$this->load->model($this->config->item('pp_folder').'m_department');
		$dp = $this->m_department;	
		$this->data['rs_dept'] = $dp->getDeptGroupByFlag('Y', $dpId);
		$data['Department1'] = $this->m_main->getFirstDepart($dpId,$this->data['rs_dept'],0,$parentId=0);
		
		//Input
		$deptId = $this->input->post('group');
		
		if($deptId != "all"){
			$condition = array('per.dpId'=>$dpId,'per.deptId'=>$deptId);
		}else{
			$condition = array('per.dpId'=>$dpId);
		}
		
		$data['personIn'] = $this->m_main->personIn($condition,'','');
		$data['checkPersonIn'] = count($data['personIn']);
		
		
		$this->output_fancy('AMP/GEN/group/v_createGroup',$data);
	} 
	
	public function InsertCreateGroup()
	{	
		//Base
		$dpId = $this->session->userdata('UsDpID');
		$UsPsCode = $this->session->userdata('UsPsCode');
		$UsId = $this->session->userdata('UsID');
			
			//Input 
			$GP_Name = $this->input->post('GP_Name');
			$checkadd = $this->input->post('checkadd');
		
			//GP
			$this->m_GEN_GP->GP_ID = "";
			$this->m_GEN_GP->GP_Name = $GP_Name;
			$this->m_GEN_GP->GP_Date = date('Y-m-d');
			$this->m_GEN_GP->GP_UsPsCode = $UsPsCode;
			$this->m_GEN_GP->GP_UsId = $UsId;
			$this->m_GEN_GP->GP_Confirm = "no";
			$this->m_GEN_GP->GP_DpId = $dpId;
			$this->m_GEN_GP->insert();
			$gp_id = $this->m_GEN_GP->last_insert_id;
			
		//---------------OUT
		if($checkadd == "out"){
		
			$numUser = $this->input->post('intTextBox');
			$PO_Name = $this->input->post('po_name');
		
			for($i=1;$i<=$numUser;$i++){
			
				$username = $this->input->post('username_'.$i);
				$password = $this->input->post('password_'.$i);
				
				if($username!=null && $password!=null){
					//PO
					$this->m_GEN_PO->PO_ID = "";
					$this->m_GEN_PO->PO_Name = $PO_Name;
					$this->m_GEN_PO->PO_UserName = $username;
					$this->m_GEN_PO->PO_Password = $password;
					$this->m_GEN_PO->PO_DpId = $dpId;
					$this->m_GEN_PO->insert();
					$po_id = $this->m_GEN_PO->last_insert_id;
				
					//UGP
					$this->m_GEN_UGP->UGP_ID = "";
					$this->m_GEN_UGP->UGP_Status = "out";
					$this->m_GEN_UGP->UGP_UsId = null;
					$this->m_GEN_UGP->UGP_UsPsCode = null;
					$this->m_GEN_UGP->UGP_PO_ID = $po_id;
					$this->m_GEN_UGP->UGP_GP_ID = $gp_id;
					$this->m_GEN_UGP->UGP_DpId = $dpId;
					$this->m_GEN_UGP->insert();
				}else{}
			}//for
		
		//----------------------IN
		}else if($checkadd == "in"){
			
			//จำนวน checkbox
			$numPersonIn = $this->input->post('hdnCount');

			for($i=1;$i<=$numPersonIn;$i++){
			
				$UsId = $this->input->post('Chk'.$i);
				
				//หา UsPscode จาก UsId
				$condition = array('um.UsID'=>$UsId);
				$PersonIn = $this->m_main->personIn($condition,'','')->result();
					
					foreach($PersonIn AS $val){
					
						if($val->UsPsCode != null && $val->dpId != null){
					
							//UGP
							$this->m_GEN_UGP->UGP_ID = "";
							$this->m_GEN_UGP->UGP_Status = "in";
							$this->m_GEN_UGP->UGP_UsId = $UsId;
							$this->m_GEN_UGP->UGP_UsPsCode = $val->UsPsCode;
							$this->m_GEN_UGP->UGP_PO_ID = null;
							$this->m_GEN_UGP->UGP_GP_ID = $gp_id;
							$this->m_GEN_UGP->UGP_DpId = $val->dpId;
							$this->m_GEN_UGP->insert();
						}else{}
					}
			}//for
			
		}else{}
		echo '<script type="text/javascript">';
		echo 'parent.$.fancybox.close();';
		echo 'parent.location.reload()';
		echo '</script>';
	}
	
	public function ConfirmGroup($gp_id)
	{	
		$this->m_GEN_GP->GP_ID = $gp_id;
		$this->m_GEN_GP->get_by_key(true);
		$this->m_GEN_GP->GP_Confirm = "yes";
		$this->m_GEN_GP->update();
		
		redirect('AMP/GEN/c_group/ListGroup','refresh');
	} 
	
	public function DeleteGroup($gp_id)
	{	
		//GP
		$condition = array('UGP_GP_ID'=>$gp_id);
		$PersonIn = $this->m_GEN_UGP->qryUGP($condition,'','')->result();
		
		foreach($PersonIn AS $val){
			$this->m_GEN_UGP->UGP_ID = $val->UGP_ID;
			$this->m_GEN_UGP->delete();
		}
		
		$this->m_GEN_GP->GP_ID = $gp_id;
		$this->m_GEN_GP->delete();
		
		redirect('AMP/GEN/c_group/ListGroup','refresh');
	} 
}//END

?>