<?php

include_once("Attend_model.php");
class Da_attend_status extends Attend_model {		
	
	// PK is as_id
	
	public $as_id;
	public $as_th;
	public $as_en;

	public $last_insert_id;

	function __construct() {
		parent::__construct();
	}
	
	function insert() {
		// if there is no auto_increment field, please remove it
		$sql = "INSERT INTO attend_status (as_id, as_th, as_en)
				VALUES(?, ?, ?)";
		$this->db->query($sql, array($this->as_id, $this->as_th, $this->as_en));
		$this->last_insert_id = $this->db->insert_id();
	}
	
	function update() {
		// if there is no primary key, please remove WHERE clause.
		$sql = "UPDATE attend_status 
				SET	as_th=?, as_en=? 
				WHERE as_id=?";	
		$this->db->query($sql, array($this->as_th, $this->as_en, $this->as_id));	
	}
	
	function delete() {
		// if there is no primary key, please remove WHERE clause.
		$sql = "DELETE FROM attend_status
				WHERE as_id=?";
		$this->db->query($sql, array($this->as_id));
	}
	
	/*
	 * You have to assign primary key value before call this function.
	 */
	function get_by_key($withSetAttributeValue=FALSE) {	
		$sql = "SELECT * 
				FROM attend_status 
				WHERE as_id=?";
		$query = $this->db->query($sql, array($this->as_id));
		if ( $withSetAttributeValue ) {
			$this->row2attribute( $query->row() );
		} else {
			return $query ;
		}
	}
	
}	 //=== end class Da_attend_status
?>
