<?php

include_once("Amis_model.php");

class Da_question extends Amis_model {		

	public $qt_id;
	public $qt_detail;
	public $qt_negative;

	public $last_insert_id;

	function __construct() {
		parent::__construct();
	}
	
	function insert() {
		// if there is no auto_increment field, please remove it
		$sql = "INSERT INTO ".$this->amis_db.".amis_question (qt_id, qt_detail, qt_negative)
				VALUES(?, ?, ?)";
		$this->db->query($sql, array($this->qt_id, $this->qt_detail, $this->qt_negative));
		$this->last_insert_id = $this->db->insert_id();
		//echo $this->db->last_query();
	}
	
	function update() {
		// if there is no primary key, please remove WHERE clause.
		$sql = "UPDATE ".$this->amis_db.".amis_question 
				SET	qt_detail=?, qt_negative=?
				WHERE qt_id=?";	
		$this->db->query($sql, array($this->qt_detail, $this->qt_negative, $this->qt_id));	
	}
	
	function delete() {
		// if there is no primary key, please remove WHERE clause.
		$sql = "DELETE FROM ".$this->amis_db.".amis_question
				WHERE qt_id=?";
		$this->db->query($sql, array($this->qt_id));
	}

	function get_by_key($withSetAttributeValue=FALSE) {	
		$sql = "SELECT * 
				FROM ".$this->amis_db.".amis_question 
				WHERE qt_id=?";
		$query = $this->db->query($sql, array($this->qt_id));
		if ( $withSetAttributeValue ) {
			$this->row2attribute( $query->row() );
		} else {
			return $query ;
		}
	}
	
}
?>