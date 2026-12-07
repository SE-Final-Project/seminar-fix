<?php

include_once("Sms_model.php");

class Da_sms_info_paper extends Sms_model {		
	
	// PK is ip_id, ip_pre_id, ip_pap_id
	
	public $ip_id;
	public $ip_pre_id;
	public $ip_pap_id;
	public $ip_txt;
	public $ip_seq;

	public $last_insert_id;

	function __construct() {
		parent::__construct();
	}
	
	function insert() {
		// if there is no auto_increment field, please remove it
		$sql = "INSERT INTO ".$this->db_sms.".".$this->config->item("prefix_db")."info_paper (ip_id, ip_pre_id, ip_pap_id, ip_txt, ip_seq)
				VALUES(?, ?, ?, ?, ?)";
		$this->db_SMS->query($sql, array($this->ip_id, $this->ip_pre_id, $this->ip_pap_id, $this->ip_txt, $this->ip_seq));
		$this->last_insert_id = $this->db->insert_id();
	}
	
	function update() {
		// if there is no primary key, please remove WHERE clause.
		$sql = "UPDATE ".$this->db_sms.".".$this->config->item("prefix_db")."info_paper 
				SET	ip_txt=?, ip_seq=? 
				WHERE ip_id=?, ip_pre_id=?, ip_pap_id=?";	
		$this->db_SMS->query($sql, array($this->ip_txt, $this->ip_seq, $this->ip_id, $this->ip_pre_id, $this->ip_pap_id));	
	}
	
	function delete() {
		// if there is no primary key, please remove WHERE clause.
		$sql = "DELETE FROM ".$this->db_sms.".".$this->config->item("prefix_db")."info_paper
				WHERE ip_id=?, ip_pre_id=?, ip_pap_id=?";
		$this->db_SMS->query($sql, array($this->ip_id, $this->ip_pre_id, $this->ip_pap_id));
	}
	
	/*
	 * You have to assign primary key value before call this function.
	 */
	function get_by_key($withSetAttributeValue=FALSE) {	
		$sql = "SELECT * 
				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."info_paper 
				WHERE ip_id=?, ip_pre_id=?, ip_pap_id=?";
		$query = $this->db->query($sql, array($this->ip_id, $this->ip_pre_id, $this->ip_pap_id));
		if ( $withSetAttributeValue ) {
			$this->row2attribute( $query->row() );
		} else {
			return $query ;
		}
	}
	
}	 //=== end class Da_sms_info_paper
?>