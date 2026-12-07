<?php

include_once("Sms_model.php");

class Da_sms_paper extends Sms_model {		
	
	// PK is pap_id
	
	public $pap_id;
	public $pap_title;
	public $pap_active;
	public $pap_datetime;

	public $last_insert_id;

	function __construct() {
		parent::__construct();
	}
	
	function insert() {
		// if there is no auto_increment field, please remove it
		$sql = "INSERT INTO ".$this->db_sms.".".$this->config->item("prefix_db")."paper (pap_id, pap_title, pap_active, pap_datetime)
				VALUES(?, ?, ?, ?)";
		$this->db_SMS->query($sql, array($this->pap_id, $this->pap_title, $this->pap_active, $this->pap_datetime));
		$this->last_insert_id = $this->db_SMS->insert_id();
	}
	
	function update() {
		// if there is no primary key, please remove WHERE clause.
		$sql = "UPDATE ".$this->db_sms.".".$this->config->item("prefix_db")."paper 
				SET	pap_title=?, pap_active=?, pap_datetime=? 
				WHERE pap_id=?";	
		$this->db_SMS->query($sql, array($this->pap_title, $this->pap_active, $this->pap_datetime, $this->pap_id));	
	}
	
	function delete() {
		// if there is no primary key, please remove WHERE clause.
		$sql = "DELETE FROM ".$this->db_sms.".".$this->config->item("prefix_db")."paper
				WHERE pap_id=?";
		$this->db_SMS->query($sql, array($this->pap_id));
	}
	
	/*
	 * You have to assign primary key value before call this function.
	 */
	function get_by_key($withSetAttributeValue=FALSE) {	
		$sql = "SELECT * 
				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."paper 
				WHERE pap_id=?";
		$query = $this->db_SMS->query($sql, array($this->pap_id));
		if ( $withSetAttributeValue ) {
			$this->row2attribute( $query->row() );
		} else {
			return $query ;
		}
	}
	
}	 //=== end class Da_sms_paper
?>
