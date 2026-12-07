<?php

include_once("Sms_model.php");

class M_person_set extends Sms_model {

	function getUser(){
		$a = $this->session->userdata('UsID');
		$cmd = "SELECT * FROM sms_person WHERE ps_person_id = $a";
		$query = $this->db_SMS->query($cmd);
		return $query;
	}


} 
?>