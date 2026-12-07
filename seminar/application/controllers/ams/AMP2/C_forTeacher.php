<?php 
	if ( ! defined('BASEPATH')) exit('No direct script access allowed');
	require_once(dirname(__FILE__)."/Amis_con.php");
class C_forTeacher extends Amis_con {
	
function __construct(){
	parent::__construct();
   // $this->load->model($this->config->item("amp_path_regist")."m_genModelTypeClosed","m_GEN_MTC");
   //$this->load->model($this->config->item("amp_path_regist")."m_sequen_weight","m_seq");
   // $this->load->model($this->config->item("amp_path_regist")."m_gen_model","m_GEN_MTC");
   // $this->load->model($this->config->item("amp_path_regist")."m_gen_level","m_GEN_LTC");
}

function index(){
	pre($this->session->all_userdata());
}


	
	
}
?>