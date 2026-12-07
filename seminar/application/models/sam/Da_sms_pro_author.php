<?php

include_once("Sms_model.php");

class Da_sms_pro_author extends Sms_model {
	
	public $pau_id;
	public $pau_fname;
	public $pau_mname;
	public $pau_lname;
	public $pau_pro_id;
	
	function __construct() {
		parent::__construct();
	}
	
	function add_author(){
		$sql = "INSERT INTO ".$this->db_sms.".".$this->config->item("prefix_db")."proceed_author ( pau_fname, pau_mname, pau_lname, pau_pro_id) VALUES ( ?, ?, ?, ?)";
		$query = $this->db_SMS->query($sql, array( $this->pau_fname, $this->pau_mname, $this->pau_lname, $this->pau_pro_id,));
		return $query;
	}
}
?>