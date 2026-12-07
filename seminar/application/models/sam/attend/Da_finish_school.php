<?php

include_once("Attend_model.php");
class Da_finish_school extends Attend_model {		
	
	// PK is fsch_id
	
	public $fsch_id;
	public $fsch_std_id;
	public $fsch_datetime;
	public $fsch_as_id;
	public $fsch_tran;
	public $fsch_update_time;
	public $fsch_user_id;
	public $fsch_status;

	public $last_insert_id;

	function __construct() {
		parent::__construct();
	}
	
	function insert() {
		// if there is no auto_increment field, please remove it
		$sql = "INSERT INTO $this->dbname.attend_finish_school (fsch_std_id, fsch_datetime, fsch_as_id, fsch_tran, fsch_update_time, fsch_user_id, fsch_status)
				VALUES(?, ?, ?, ?, ?, ?, ?)";
		$this->db->query($sql, array($this->fsch_std_id, $this->fsch_datetime, $this->fsch_as_id, $this->fsch_tran, $this->fsch_update_time, $this->fsch_user_id, $this->fsch_status));
		$this->last_insert_id = $this->db->insert_id();
	}
	
	function update() {
		// if there is no primary key, please remove WHERE clause.
		$sql = "UPDATE $this->dbname.attend_finish_school 
				SET	fsch_std_id=?, fsch_datetime=?, fsch_as_id=?, fsch_tran=?, fsch_update_time=?, fsch_user_id=?, fsch_status=? 
				WHERE fsch_id=?";	
		$this->db->query($sql, array($this->fsch_std_id, $this->fsch_datetime, $this->fsch_as_id, $this->fsch_tran, $this->fsch_update_time, $this->fsch_user_id, $this->fsch_status, $this->fsch_id));	
	}
	
	function delete() {
		// if there is no primary key, please remove WHERE clause.
		$sql = "DELETE FROM $this->dbname.attend_finish_school
				WHERE fsch_id=?";
		$this->db->query($sql, array($this->fsch_id));
	}
	
	/*
	 * You have to assign primary key value before call this function.
	 */
	function get_by_key($withSetAttributeValue=FALSE) {	
		$sql = "SELECT * 
				FROM $this->dbname.attend_finish_school 
				WHERE fsch_id=?";
		$query = $this->db->query($sql, array($this->fsch_id));
		if ( $withSetAttributeValue ) {
			$this->row2attribute( $query->row() );
		} else {
			return $query ;
		}
	}
	
}	 //=== end class Da_attend_finish_school

?>