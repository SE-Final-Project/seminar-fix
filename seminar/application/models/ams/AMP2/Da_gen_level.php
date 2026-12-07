<?php

include_once("amis_model.php");

class Da_gen_level extends Amis_model {		
	
	// PK is MRQ_ID
	
	public $mr_id;
	public $mr_name;
	public $mr_seq;
	public $mr_md_id;
	
	public $last_insert_id;

	function __construct() {
		parent::__construct();
	}
	
	function insert() {
		// if there is no auto_increment field, please remove it
		$sql = "INSERT INTO ".$this->amis_db.".amis_model_rubric (mr_id, mr_name, mr_seq, mr_md_id)
				VALUES(?, ?, ?, ?)";
		$this->db->query($sql, array($this->mr_id, $this->mr_name, $this->mr_seq, $this->mr_md_id));
		$this->last_insert_id = $this->db->insert_id();
	}
	
	
	
	function update() {
		// if there is no primary key, please remove WHERE clause.
		$sql = "UPDATE ".$this->amis_db.".amis_model_rubric
				SET	mr_name=?, mr_seq=?, mr_md_id=?
				WHERE mr_id=?";	
		$this->db->query($sql, array($this->mr_name, $this->mr_seq, $this->mr_md_id, $this->mr_id));	
	}
	
	function delete() {
		// if there is no primary key, please remove WHERE clause.
		$sql = "DELETE FROM ".$this->amis_db.".amis_model_rubric
				WHERE mr_id=?";
		$this->db->query($sql, array($this->mr_id));
	}
	
	/*
	 * You have to assign primary key value before call this function.
	 */
	function get_by_key($withSetAttributeValue=FALSE) {	
		$sql = "SELECT * 
				FROM ".$this->amp_db.".GEN_ModelRQ
				WHERE MRQ_ID=?";
		$query = $this->db->query($sql, array($this->MRQ_ID));
		if ( $withSetAttributeValue ) {
			$this->row2attribute( $query->row() );
		} else {
			return $query ;
		}
	}
	
}	 //=== end class Da_gen_modelrq
?>