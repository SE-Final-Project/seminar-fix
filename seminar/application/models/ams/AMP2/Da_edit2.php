<?php
include_once("m_edit2.php");

class Amis_model extends CI_Model {
		
	public qt_id;
	public qt_detail;
	public qt_negative;

	
	public function __construct(){
		parent::__construct();
	  }//__construct
	  
	public function Update_data(){
		$this->load->model($this->config->item("amp_path")."M_question","qt");
		$qu = $this->qt->getAll();
		$data['listQuestion'] = json_encode($qu->result());
		
  }//Update_data  
	  
	  
	  
	  
	  
	  
	  
	  
	  
	  
	  
	  
	  
}//class
?>