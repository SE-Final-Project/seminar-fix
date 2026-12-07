<?php

include_once("Ams_model.php");

class Da_textsection extends Ams_model {		

	
	public $ts_id;
	public $ts_name;

	public $last_insert_id;

	function __construct() {
		parent::__construct();
	}
	
	function insert() {
		// if there is no auto_increment field, please remove it
		$sql = "INSERT INTO ".$this->ams_db.".amis_text_section (ts_id,ts_name)
				VALUES(?, ?)";
		$this->db->query($sql, array($this->ts_id, $this->ts_name));
		$this->last_insert_id = $this->db->insert_id();
	}
	
	function update() {
		// if there is no primary key, please remove WHERE clause.
		$sql = "UPDATE ".$this->ams_db.".amis_text_section  
				SET	ts_name=? WHERE ts_id=?";	
		$this->db->query($sql, array($this->ts_name, $this->ts_id));	
	}
	
	function delete() {
		// if there is no primary key, please remove WHERE clause.
		$sql = "DELETE FROM ".$this->ams_db.".amis_text_section 
				WHERE ts_id=?";
		$this->db->query($sql, array($this->ts_id));
	}
	
	/*
	 * You have to assign primary key value before call this function.
	 */
	function get_by_key($withSetAttributeValue=FALSE) {	
		$sql = "SELECT * 
				FROM ".$this->ams_db.".amis_text_section  
				WHERE ts_id=?";
		$query = $this->db->query($sql, array($this->ts_id));
		if ( $withSetAttributeValue ) {
			$this->row2attribute( $query->row() );
		} else {
			return $query ;
		}
	}
	
}	 
?>