<?php
include_once("Sms_model.php");

class M_pre_test_oht extends Sms_model {

	function __construct() {
		parent::__construct();
	}

	public function get_preson_in_session(){
		$sql = "SELECT *
						FROM $this->db_sms.sms_person
						WHERE ps_ss_id != 0";
		$query = $this->db_SMS->query($sql);
		return $query;
	}

	public function insert(){
		# code...
	}

	public function update(){
		# code...
	}

	public function delete(){
		# code...
	}

}
?>
