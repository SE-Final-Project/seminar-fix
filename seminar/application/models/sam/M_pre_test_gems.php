<?php
include_once("Sms_model.php");

class M_pre_test_gems extends Sms_model {

	function __construct() {
		parent::__construct();
	}
	public function get_person_data()
	{
		$sql = "SELECT *
						FROM $this->db_sms.sms_person
						LEFT JOIN $this->db_sms.sms_session ON ps_ss_id = ss_id";
		$query = $this->db_SMS->query($sql);
		return $query;
	}
}
?>
