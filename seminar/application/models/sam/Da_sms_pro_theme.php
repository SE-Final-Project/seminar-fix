<?php

include_once("Sms_model.php");

class Da_sms_pro_theme extends Sms_model {
	
	public $pth_id;
	public $pth_thm_id;
	public $pth_pro_id;
	
	function __construct() {
		parent::__construct();
	}
	
	function insert(){
		$sql = "INSERT INTO ".$this->db_sms.".".$this->config->item("prefix_db")."proceed_theme (pth_thm_id, pth_pro_id) VALUES (?, ?)";
		$query = $this->db_SMS->query($sql, array($this->pth_thm_id, $this->pth_pro_id));
		return $query;
	}
	
}
?>