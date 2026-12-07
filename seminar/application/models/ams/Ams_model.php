<?php
class Ams_model extends CI_Model {
	
	
	function __construct() {
		parent::__construct();
		
		$this->db = $this->load->database("ams",TRUE);
		$this->ams_db = 'tsp_amsdb';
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