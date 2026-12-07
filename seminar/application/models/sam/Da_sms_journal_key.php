<?php

include_once("Sms_model.php");

class Da_sms_journal_key extends Sms_model {

	public $jk_id;
	public $jk_name;
	public $jk_jou_id;

	function __construct() {
		parent::__construct();
	}

	function insert(){
		$sql = "INSERT INTO ".$this->db_sms.".".$this->config->item("prefix_db")."journal_key (jk_name, jk_jou_id) VALUES (?, ?)";
		$query = $this->db_SMS->query($sql, array($this->jk_name, $this->jk_jou_id));
		if($query)
		{pre("OK");}
		return $query;


	}
	function get_by_key($withSetAttributeValue=FALSE) {
		$sql = "SELECT *
				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."jornal_key
				WHERE jk_id=?, jk_name=?, jk_jou_id=?";
		$query = $this->db_SMS->query($sql, array($this->jk_id, $this->jk_name, $this->jk_jou_id));
		if ( $withSetAttributeValue ) {
			$this->row2attribute( $query->row() );
		} else {
			return $query ;
		}
	}
}
?>
