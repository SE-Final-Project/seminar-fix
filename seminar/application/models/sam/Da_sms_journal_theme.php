<?php

include_once("Sms_model.php");

class Da_sms_journal_theme extends Sms_model {
	
	public $jth_id;
	public $jth_thm_id;
	public $jth_jou_id;
	
	function __construct() {
		parent::__construct();
	}
	
	function insert(){
		$sql = "INSERT INTO ".$this->db_sms.".".$this->config->item("prefix_db")."journal_theme (jth_thm_id, jth_jou_id) VALUES (?, ?)";
		$query = $this->db_SMS->query($sql, array($this->jth_thm_id, $this->jth_jou_id));
		return $query;
	}
	function get_by_key($withSetAttributeValue=FALSE) {
		$sql = "SELECT *
				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."jornal_theme
				WHERE jth_id=?, jth_thm_ide=?, jth_jou_id=?";
		$query = $this->db_SMS->query($sql, array($this->jth_id, $this->jth_thm_id, $this->jth_jou_id));
		if ( $withSetAttributeValue ) {
			$this->row2attribute( $query->row() );
		} else {
			return $query ;
		}
	}
}
?>