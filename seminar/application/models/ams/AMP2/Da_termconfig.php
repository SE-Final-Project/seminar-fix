<?php

include_once("amis_model.php");

class Da_termconfig extends Amis_model {		
	
	// PK is tmcCurId, tmcSyId, tmcAcY, tmcTmId
	
	public $tmcCurId;
	public $tmcSyId;
	public $tmcAcY;
	public $tmcTmId;
	public $tmcFrDate;
	public $tmcToDate;

	public $last_insert_id;

	function __construct() {
		parent::__construct();
	}
	
	function insert() {
		// if there is no auto_increment field, please remove it
		$sql = "INSERT INTO ".$this->eregis_db.".rg_TermConfig (tmcCurId, tmcSyId, tmcAcY, tmcTmId, tmcFrDate, tmcToDate)
				VALUES(?, ?, ?, ?, ?, ?)";
		$this->db->query($sql, array($this->tmcCurId, $this->tmcSyId, $this->tmcAcY, $this->tmcTmId, $this->tmcFrDate, $this->tmcToDate));
		$this->last_insert_id = $this->db->insert_id();
	}
	
	function update() {
		// if there is no primary key, please remove WHERE clause.
		$sql = "UPDATE ".$this->eregis_db.".rg_TermConfig 
				SET	tmcFrDate=?, tmcToDate=? 
				WHERE tmcCurId=?, tmcSyId=?, tmcAcY=?, tmcTmId=?";	
		$this->db->query($sql, array($this->tmcFrDate, $this->tmcToDate, $this->tmcCurId, $this->tmcSyId, $this->tmcAcY, $this->tmcTmId));	
	}
	
	function delete() {
		// if there is no primary key, please remove WHERE clause.
		$sql = "DELETE FROM ".$this->eregis_db.".rg_TermConfig
				WHERE tmcCurId=?, tmcSyId=?, tmcAcY=?, tmcTmId=?";
		$this->db->query($sql, array($this->tmcCurId, $this->tmcSyId, $this->tmcAcY, $this->tmcTmId));
	}
	
	/*
	 * You have to assign primary key value before call this function.
	 */
	function get_by_key($withSetAttributeValue=FALSE) {	
		$sql = "SELECT * 
				FROM ".$this->eregis_db.".rg_TermConfig 
				WHERE tmcCurId=?, tmcSyId=?, tmcAcY=?, tmcTmId=?";
		$query = $this->db->query($sql, array($this->tmcCurId, $this->tmcSyId, $this->tmcAcY, $this->tmcTmId));
		if ( $withSetAttributeValue ) {
			$this->row2attribute( $query->row() );
		} else {
			return $query ;
		}
	}
	
}	 //=== end class Da_rg_termconfig
?>