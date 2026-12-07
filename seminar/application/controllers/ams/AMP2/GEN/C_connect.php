<?php 
	if ( ! defined('BASEPATH')) exit('No direct script access allowed');
	require_once(dirname(__FILE__)."/../main_con.php");

class C_connect extends Main_con {

	public $system_type;
	public $system_id;
	
	function __construct(){
		parent::__construct();
		$this->load->model($this->config->item("amp_path")."amp_model","m_main");
		$this->load->model($this->config->item("amp_path")."m_gen_assessform","m_GEN_AF");
		$this->load->model($this->config->item("amp_path")."m_gen_connect","m_GEN_CON");
	}
	
	public function index(){
		$sysName=$this->input->post("sysName");
		$sysId=$this->input->post("projectId");
		
		//$sysName="PPM";
		//$sysId=222;
		
		$this->session->set_userdata('sysName',$sysName);
		$this->session->set_userdata('sysId', $sysId);
	
		$this->ConnectMenu();
	}
	
	public function ConnectMenu()
	{	
		echo $sysName=$this->session->userdata('sysName');
		echo $sysId = $this->session->userdata('sysId');
		
		if($sysName == "PPM"){
			$data['name_button'] = "ระบบโครงการ";
		}else{
			$data['name_button'] = "";
		}
		
		$this->output('AMP/GEN/connect/v_menu',$data);
	} 
	
	public function ConnectCreate()
	{	
		echo "".$this->system_type.$this->system_id;
		if($this->system_type != null && $this->system_id != null){
			//PPM
			if($this->system_type=="PPM"){
				echo "PPM";
				echo $this->system_type.$this->system_id;
				
				//AF
				$this->m_GEN_AF->AF_ID = "";
				$this->m_GEN_AF->insert();
				$af_id = $this->m_GEN_AF->last_insert_id;
				
				//CON
				$this->m_GEN_CON->CON_ID = "";
				$this->m_GEN_CON->CON_Type = $this->system_type;
				$this->m_GEN_CON->CON_AF_ID = $af_id;
				$this->m_GEN_CON->CON_System_ID = $this->system_id;
				$this->m_GEN_CON->insert();
				
				redirect('AMP/GEN/c_createAssess/CreateAssess/'.$af_id,'refresh');
			}else{
				echo "system_type != PPM";
			}
			
			
		}else{
			redirect('AMP/GEN/c_createAssess/CreateAssess/','refresh');
		}
	}
	
	
	
}//END

?>