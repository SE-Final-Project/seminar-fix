<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once(dirname(__FILE__)."/../Ams_controller.php");

class Amis_con extends Ams_controller {

	function __construct(){
		parent::__construct();
		$this->load->config("amp_config");
		
		//----เปลี่ยนภาษา Th,En
		if($this->session->userdata('Language')=="TH"){
			$this->session->set_userdata('Language',"TH");
			$this->config->load("amp_lang_thai"); //file thai
		}else if($this->session->userdata('Language')=="EN"){
			$this->session->set_userdata('Language',"EN");	
			$this->config->load("amp_lang_eng");//file eng
		}
		
	}
	
	public function index(){
		$wg_id = $this->session->userdata("UsWgID");
		
		if($wg_id == 6){
			redirect('/AMP/c_stu_list/index', 'refresh');
		}
		
		$this->load->model($this->config->item("amp_path")."m_ami2sr_defind_period","dfp");
		$data['dfpCanlendar'] = json_encode($this->dfp->qryAllDfpForCalendar());
		
		return $this->output($this->config->item('amp_path').'v_index',$data);
	}
		

}
