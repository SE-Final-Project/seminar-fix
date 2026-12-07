<?php

include_once("Sms_model.php");

class M_pre_test_petch extends Sms_model {

	function __construct() {
		parent::__construct();
	}
        public function get_all_person()
    {
      $sql ="
        SELECT * FROM $this->db_sms.sms_person
		LEFT JOIN sms_session on  sms_person.ps_ss_id=sms_session.ss_id;
           ";
      $query = $this->db_SMS->query($sql);
      return $query;
    }   

}
?>
