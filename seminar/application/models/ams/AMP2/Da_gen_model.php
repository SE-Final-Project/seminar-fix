<?php

include_once("amis_model.php");

class Da_gen_model extends Amis_model {		
	
	// PK is MRQ_ID
	
	public $md_id;
	public $md_name;
	public $md_question_header;
	public $md_rubric_header;
	public $md_date;

	
	public $last_insert_id;

	function __construct() {
		parent::__construct();
	}
	
	function insert() {
		// if there is no auto_increment field, please remove it
		$sql = "INSERT INTO ".$this->amis_db.".amis_model (md_id, md_name, md_question_header, md_rubric_header, md_date)
				VALUES(?, ?, ?, ?, ?)";
		$this->db->query($sql, array($this->md_id, $this->md_name, $this->md_question_header, $this->md_rubric_header, $this->md_date, $this->md_confirm));
		$this->last_insert_id = $this->db->insert_id();
	}
	
	
	
	function update() {
		//echo "sdsadsadas";
		// if there is no primary key, please remove WHERE clause.
		$sql = "UPDATE ".$this->amis_db.".amis_model
				SET	md_name=?, md_question_header=?, md_rubric_header=?, md_date=?, md_confirm=?
				WHERE md_id=?";	
		
		$this->db->query($sql, array($this->md_name, $this->md_question_header, $this->md_rubric_header, $this->md_date, $this->md_confirm, $this->md_id));	
	}
	
	function delete() {
		// if there is no primary key, please remove WHERE clause.
		$sql = "DELETE FROM ".$this->amis_db.".amis_model
				WHERE md_id=?";
		$this->db->query($sql, array($this->md_id));
	}
	
	/*
	 * You have to assign primary key value before call this function.
	 */
	function get_by_key($withSetAttributeValue=FALSE) {	
		$sql = "SELECT * 
				FROM ".$this->amis_db.".amis_model
				WHERE md_id=?";
		$query = $this->db->query($sql, array($this->md_id));

		if ( $withSetAttributeValue ) {
			$this->row2attribute( $query->row() );
		} else {
			return $query ;
		}
	}
	
}	 //=== end class Da_gen_modelrq
?>