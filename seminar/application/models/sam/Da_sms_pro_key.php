<?php

include_once("Sms_model.php");

class Da_sms_pro_key extends Sms_model {
	
	public $pk_id;
	public $pk_name;
	public $pk_pro_id;
	
	function __construct() {
		parent::__construct();
	}
	
	function insert(){
		$sql = "INSERT INTO ".$this->db_sms.".".$this->config->item("prefix_db")."proceed_key (pk_name, pk_pro_id) VALUES (?, ?)";
		$query = $this->db_SMS->query($sql, array($this->pk_name, $this->pk_pro_id));
		return $query;
	}
}
?>