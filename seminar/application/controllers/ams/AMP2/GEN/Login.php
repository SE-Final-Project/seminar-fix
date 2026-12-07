<?php 
class Login extends CI_Controller {

	function __construct() {
		parent::__construct();
		$this->load->library('encrypt');
		$this->load->model('AMP/m_gen_personout','m_GEN_PO');
		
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
	public function index()
	{	
		$this->load->view('AMP/GEN/personout/index');
	} 
	
	public function CheckLogin()
	{	
		$username = $this->input->post('username');
		$password = $this->input->post('password');
		
		$condition = array(	'PO_UserName'=> $username,'PO_Password'=> $password);
		$data['rs_po'] = $this->m_GEN_PO->loginPersonOut($condition,'','');
		
		$check = $data['rs_po']->num_rows();
		
		if($check != null){
			foreach($data['rs_po']->result() AS $val){
				$sessionArray = array(
										'PO_ID' => $val->PO_ID,
										'PO_Name' => $val->PO_Name,
										'PO_UserName' => $val->PO_UserName,
										'PO_DpId' => $val->PO_DpId,
										'dpName' => $val->dpName);

				$this->session->set_userdata($sessionArray);
				
				redirect('AMP/GEN/Login/Menu/','refresh');
			}
		}else{
			$this->load->view('AMP/GEN/personout/index');
		}
	} 
	
	public function Menu()
	{	
		$PO_ID = $this->session->userdata('PO_ID');
		
		if($PO_ID != null){
			$data['PO_Name'] = $this->session->userdata('PO_Name');
			$data['dpName'] = $this->session->userdata('dpName');
		
			$this->load->view('AMP/GEN/personout/view/header',$data);
			$this->load->view('AMP/GEN/personout/v_menu',$data);
		
		}else{
			$this->load->view('AMP/GEN/personout/index');
		}
	}
	
	public function Logout()
	{	
		$this->session->userdata = array();
		$this->session->sess_destroy(); 
		
		redirect('AMP/GEN/Login/index/','refresh');
	}
}//END

?>