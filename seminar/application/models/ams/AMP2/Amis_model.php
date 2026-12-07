<?php
class Amis_model extends CI_Model {
	
	public $dpId=19;
	public $eregis_db;
	public $amis_db;
	public $pe_db;
	public $ums_db;
	public $sam_db;
	function __construct() {
		parent::__construct();
		
		$this->UsDpID = $this->session->userdata('UsDpID');
		$this->db = $this->load->database("ams",TRUE);
		//$this->p_db = $this->load->database("peo",TRUE);
		//$this->u_db = $this->load->database("ums",TRUE);
		$this->amis_db= $this->config->item('amp_Newdb');
		// if($this->UsDpID < 18){
			$this->eregis_db = $this->config->item('eregis_db'); 
			$this->amis_db = $this->config->item('amis_dbname'); 
			$this->sam_db = $this->config->item('sam_dbname'); 
			
			//เพิ่มมา
			$this->db_SMS = $this->load->database("sam",TRUE);
			$this->db_sms = $this->config->item('sms_dbname');
			//

		// }
			
		// else{
		// 	$this->eregis_db = "regist_".$this->UsDpID;
		// 	$this->amis_db = "amis_".$this->UsDpID;
		// }
		//$this->eregis_db= $this->config->item('eregis_db');
		$this->pe_db= $this->config->item('people_db'); 
		$this->ums_db= $this->config->item('ums_db'); 
	}
	function row2attribute($rw) {
		foreach ($rw as $key => $value) {
			if ( is_null($value) ) 
				eval("\$this->$key = NULL;");
			else
				eval("\$this->$key = '$value';");
		}
	}
	
}
?>