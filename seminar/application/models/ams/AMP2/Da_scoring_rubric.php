<?php

include_once("Amis_model.php");

class Da_Scoring_rubric extends Amis_model {		

	public $srb_id;
	public $srb_seq;
	public $srb_name;
	public $srb_score;
	public $srb_ss_id;

	public $last_insert_id;

	function __construct() {
		parent::__construct();
	}
	
	function insert() {
		// if there is no auto_increment field, please remove it
		$sql = "INSERT INTO ".$this->amis_db.".amis_scoring_rubric (srb_id, srb_seq, srb_name, srb_score, srb_ss_id)
				VALUES(?, ?, ?, ?, ?)";
		$this->db->query($sql, array($this->srb_id, $this->srb_seq, $this->srb_name, $this->srb_score, $this->srb_ss_id));
		$this->last_insert_id = $this->db->insert_id();
	}
	
	function update() {
		// if there is no primary key, please remove WHERE clause.
		$sql = "UPDATE ".$this->amis_db.".amis_scoring_rubric 
				SET	srb_seq=?, srb_name=?, srb_score=?, srb_ss_id=? 
				WHERE srb_id=?";	
		$this->db->query($sql, array($this->srb_seq, $this->srb_name, $this->srb_score, $this->srb_ss_id, $this->srb_id));	
	}
	
	function delete() {
		// if there is no primary key, please remove WHERE clause.
		$sql = "DELETE FROM ".$this->amis_db.".amis_scoring_rubric
				WHERE srb_id=?";
		$this->db->query($sql, array($this->srb_id));
	}
	
	function delete_srb_ss_id() {
		// if there is no primary key, please remove WHERE clause.
		$sql = "DELETE FROM ".$this->amis_db.".amis_scoring_rubric
				WHERE srb_ss_id=?";
		$this->db->query($sql, array($this->srb_ss_id));
	}
	function deleteBySs(){
		$sql = "DELETE FROM ".$this->amis_db.".amis_scoring_rubric
				WHERE srb_ss_id=?";
		$this->db->query($sql, array($this->srb_ss_id));
	}
	function get_by_key($withSetAttributeValue=FALSE) {	
		$sql = "SELECT * 
				FROM ".$this->amis_db.".amis_scoring_rubric 
				WHERE srb_ss_id=?";
		$query = $this->db->query($sql, array($this->srb_ss_id));
		if ( $withSetAttributeValue ) {
			$this->row2attribute( $query->row() );
		} else {
			return $query ;
		}
	}
	
}	 //=== end class Da_amis_scoring_rubric
?>