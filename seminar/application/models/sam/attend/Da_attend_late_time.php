<?php

include_once("Attend_model.php");

class Da_attend_late_time extends Attend_model {		
	
	// PK is alt_id
	
	public $alt_id;
	public $alt_date;
	public $alt_time;
	public $alt_comment;

	public $last_insert_id;

	function __construct() {
		parent::__construct();
	}
	
	function insert() {
		// if there is no auto_increment field, please remove it
		$sql = "INSERT INTO $this->dbname.attend_late_time (alt_id, alt_date, alt_time, alt_comment)
				VALUES(?, ?, ?, ?)";
		$this->db->query($sql, array($this->alt_id, $this->alt_date, $this->alt_time, $this->alt_comment));
		$this->last_insert_id = $this->db->insert_id();
	}
	
	function update() {
		// if there is no primary key, please remove WHERE clause.
		$sql = "UPDATE $this->dbname.attend_late_time 
				SET	alt_date=?, alt_time=?, alt_comment=? 
				WHERE alt_id=?";	
		$this->db->query($sql, array($this->alt_date, $this->alt_time, $this->alt_comment, $this->alt_id));	
	}
	
	function delete() {
		// if there is no primary key, please remove WHERE clause.
		$sql = "DELETE FROM $this->dbname.attend_late_time
				WHERE alt_id=?";
		$this->db->query($sql, array($this->alt_id));
	}
	
	/*
	 * You have to assign primary key value before call this function.
	 */
	function get_by_key($withSetAttributeValue=FALSE) {	
		$sql = "SELECT * 
				FROM $this->dbname.attend_late_time 
				WHERE alt_id=?";
		$query = $this->db->query($sql, array($this->alt_id));
		if ( $withSetAttributeValue ) {
			$this->row2attribute( $query->row() );
		} else {
			return $query ;
		}
	}
	
}	 //=== end class Da_attend_late_time
?>