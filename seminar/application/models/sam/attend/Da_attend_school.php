<?php

include_once("Attend_model.php");
class Da_attend_school extends Attend_model {		
	
	// PK is asch_id
	
	public $asch_id;
	public $asch_std_id;
	public $asch_datetime;
	public $asch_as_id;
	public $asch_tran;
	public $asch_update_time;
	public $asch_user_id;
	public $asch_status;

	public $last_insert_id;

	function __construct() {
		parent::__construct();
	}
	
	function insert() {
		// if there is no auto_increment field, please remove it
		$sql = "INSERT INTO $this->dbname.attend_school (asch_std_id, asch_datetime, asch_as_id, asch_tran, asch_update_time, asch_user_id, asch_status)
				VALUES(?, ?, ?, ?, ?, ?, ?)";
		$this->db->query($sql, array($this->asch_std_id, $this->asch_datetime, $this->asch_as_id, $this->asch_tran, $this->asch_update_time, $this->asch_user_id, $this->asch_status));
		$this->last_insert_id = $this->db->insert_id();
	}
	
	function update() {
		// if there is no primary key, please remove WHERE clause.
		$sql = "UPDATE $this->dbname.attend_school 
				SET	asch_std_id=?, asch_datetime=?, asch_as_id=?, asch_tran=?, asch_update_time=?, asch_user_id=?, asch_status=? 
				WHERE asch_id=?";	
		$this->db->query($sql, array($this->asch_std_id, $this->asch_datetime, $this->asch_as_id, $this->asch_tran, $this->asch_update_time, $this->asch_user_id, $this->asch_status, $this->asch_id));	
	}
	
	function delete() {
		// if there is no primary key, please remove WHERE clause.
		$sql = "DELETE FROM $this->dbname.attend_school
				WHERE asch_id=?";
		$this->db->query($sql, array($this->asch_id));
	}
	
	/*
	 * You have to assign primary key value before call this function.
	 */
	function get_by_key($withSetAttributeValue=FALSE) {	
		$sql = "SELECT * 
				FROM $this->dbname.attend_school 
				WHERE asch_id=?";
		$query = $this->db->query($sql, array($this->asch_id));
		if ( $withSetAttributeValue ) {
			$this->row2attribute( $query->row() );
		} else {
			return $query ;
		}
	}
	
}	 //=== end class Da_attend_school

?>