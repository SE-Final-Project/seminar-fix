<?php

include_once("Amis_model.php");

class Da_section_scoring extends Amis_model {		
	
	// PK is ss_id
	
	public $ss_id;
	public $ss_name;
	public $ss_num_srb;
	/*public $srb_id;
	public $srb_seq;
	public $srb_name;
	public $srb_score;
	public $srb_ss_id;*/
	public $last_insert_id;

	function __construct() {
		parent::__construct();
	}
	
	function insert() {
		// if there is no auto_increment field, please remove it
		$sql = "INSERT INTO ".$this->amis_db.".amis_section_scoring (ss_id, ss_name, ss_num_srb)
				VALUES(?, ?, ?)";
		$this->db->query($sql, array($this->ss_id, $this->ss_name, $this->ss_num_srb));
		$this->last_insert_id = $this->db->insert_id();
	}
	
	function insertSCR() {
		// if there is no auto_increment field, please remove it
		$sql = "INSERT INTO ".$this->amis_db.".amis_scoring_rubric (srb_seq, srb_name, srb_score,srb_ss_id)
				VALUES(?,?,?,?)";
		$this->db->query($sql, array($this->srb_seq, $this->srb_name, $this->srb_score, $this->srb_ss_id));
		$this->last_insert_id = $this->db->insert_id();
	}
	
	function update() {
		// if there is no primary key, please remove WHERE clause.
		$sql = "UPDATE ".$this->amis_db.".amis_section_scoring 
				SET	ss_name=?, ss_num_srb=? 
				WHERE ss_id=?";	
		$this->db->query($sql, array($this->ss_name, $this->ss_num_srb, $this->ss_id,));	
	}
	
	function delete() {
		// if there is no primary key, please remove WHERE clause.
		$sql = "DELETE FROM ".$this->amis_db.".amis_section_scoring
				WHERE ss_id=?";
		$this->db->query($sql, array($this->ss_id));
	}
	
	/*
	 * You have to assign primary key value before call this function.
	 */
	function get_by_key($withSetAttributeValue=FALSE) {	
		$sql = "SELECT * 
				FROM ".$this->amis_db.".amis_section_scoring 
				WHERE ss_id=?";
		$query = $this->db->query($sql, array($this->ss_id));
		if ( $withSetAttributeValue ) {
			$this->row2attribute( $query->row() );
		} else {
			return $query ;
		}
	}
	
}	 //=== end class Da_amis_section_scoring
?>