<?php

include_once("Sms_model.php");

class Da_test_upload2 extends Sms_model {		
	
	// PK is pop_id, pop_prep_id
	
	public $pos_id;
	public $pos_paper;
	public $pos_summary;
	public $pos_presentation;
	public $pos_npaper;
	public $pos_nsummary;
	public $pos_npresentation;
	public $pos_type_presentation;
	public $pos_type_summary;
	public $pos_type_paper;
	public $pos_status;
	public $pos_date_upload;
	public $pos_date_end;
	public $pos_ps_id;
	public $pos_prep_id;

	public $last_insert_id;

	function __construct() {
		parent::__construct();
	}
	
	function insert() {
		// if there is no auto_increment field, please remove it
		$sql = "INSERT INTO ".$this->db_sms.".".$this->config->item("prefix_db")."post_paper (pos_id,pos_presentation,pos_npresentation,pos_type_presentation)
				VALUES(?, ?, ?, ?)";
		$this->db_SMS->query($sql, array($this->pos_id,$this->pos_presentation,$this->pos_npresentation,
		$this->pos_type_presentation));
		$this->last_insert_id = $this->db_SMS->insert_id();
	}

	/*
	 * You have to assign primary key value before call this function.
	 */
	function get_by_key($withSetAttributeValue=FALSE) {	
		$sql = "SELECT * 
				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."post_paper 
				WHERE pos_id=?";
		$query = $this->db_SMS->query($sql, array($this->pos_id));
		if ( $withSetAttributeValue ) {
			$this->row2attribute( $query->row() );
		} else {
			return $query ;
		}
	}
}	 //=== end class Da_sms_post_paper
?>