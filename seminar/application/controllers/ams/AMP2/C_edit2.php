<?php
if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once(dirname(__FILE__)."/m_edit2.php");

class Amis_model extends CI_Model {
		

	
	public function __construct(){
		parent::__construct();
	  }//__construct
	  
	public function Edit_data(){
		$this->load->model($this->config->item("amp_path")."m_edit2","qt");
		$qu = $this->qt->getAll();
		$data['listQuestion'] = json_encode($qu->result());
		
  }//Update_data  
	  
	  
	  
	  
	  
	  
	  
	  
	  
	  
	  
	  
	  
}//class
?>