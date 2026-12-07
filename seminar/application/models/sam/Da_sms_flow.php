<?php

include_once("Sms_model.php");

class Da_sms_flow extends Sms_model{		
	
	// PK is fw_id, fw_st_id
	
	public $fw_id;
	public $fw_title;
	public $fw_seq;
	public $fw_active;
	public $fw_ref;
	public $fw_st_id;
	public $fw_datetime;

	public $last_insert_id;

	function __construct() {
		parent::__construct();
	}
	
	function insert() {
		// if there is no auto_increment field, please remove it
		$sql = "INSERT INTO ".$this->db_sms.".".$this->config->item("prefix_db")."flow (fw_id, fw_title, fw_seq, fw_active, fw_ref, fw_datetime)
				VALUES(?, ?, ?, ?, ?, ?)";
		$this->db_SMS->query($sql, array($this->fw_id, $this->fw_title, $this->fw_seq, $this->fw_active, $this->fw_ref, $this->fw_datetime));
		$this->last_insert_id = $this->db_SMS->insert_id();
	}
	
	function update() {
		// if there is no primary key, please remove WHERE clause.
		$sql = "UPDATE ".$this->db_sms.".".$this->config->item("prefix_db")."flow 
				SET	fw_title=?, fw_seq=?, fw_active=?, fw_ref=?, fw_datetime=? 
				WHERE fw_id=?";	
		$this->db_SMS->query($sql, array($this->fw_title, $this->fw_seq, $this->fw_active, $this->fw_ref, $this->fw_datetime, $this->fw_id));	
	}
	
	function delete() {
		// if there is no primary key, please remove WHERE clause.
		$sql = "DELETE FROM ".$this->db_sms.".".$this->config->item("prefix_db")."flow
				WHERE fw_id=?";
		$this->db_SMS->query($sql, array($this->fw_id));
	}
	
	/*
	 * You have to assign primary key value before call this function.
	 */
	function get_by_key($withSetAttributeValue=FALSE) {	
		$sql = "SELECT * 
				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."flow 
				WHERE fw_id=?";
		$query = $this->db_SMS->query($sql, array($this->fw_id));
		if ( $withSetAttributeValue ) {
			$this->row2attribute( $query->row() );
		} else {
			return $query ;
		}
	}	
	
}	 //=== end class Da_sms_flow
?>