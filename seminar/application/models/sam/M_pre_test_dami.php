 <?php
include_once("Sms_model.php");

class M_pre_test_dami extends Sms_model {

	function __construct() {
		parent::__construct();
	}


	public function get_all(){
		$sql= "SELECT *
		FROM $this->db_sms.sms_person AS sms_pn
		JOIN $this->db_sms.sms_session AS sms_ss
		ON sms_ss.ss_id = sms_pn.ps_ss_id;
			 ";
	$query= $this->db_SMS->query($sql);
	return $query;
	}
	
}
