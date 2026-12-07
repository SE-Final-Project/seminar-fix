<?php

include_once("Sms_model.php");

class Da_sms_evaluation extends Sms_model {		
	
	// PK is eva_id, eva_mea_id, eva_ps_id
	
	public $eva_id;
	public $eva_mea_id;
	public $eva_ps_id;
	public $eva_point;
	public $eva_percent;
	public $eva_datetime;

	public $last_insert_id;

	function __construct() {
		parent::__construct();
	}
	
	function insert() {
		// if there is no auto_increment field, please remove it
		$sql = "INSERT INTO ".$this->db_sms.".".$this->config->item("prefix_db")."evaluation (eva_id, eva_mea_id, eva_ps_id, eva_point, eva_percent, eva_datetime)
				VALUES(?, ?, ?, ?, ?, ?)";
		$this->db_SMS->query($sql, array($this->eva_id, $this->eva_mea_id, $this->eva_ps_id, $this->eva_point, $this->eva_percent, $this->eva_datetime));
		$this->last_insert_id = $this->db_SMS->insert_id();
	}
	
	function update() {
		// if there is no primary key, please remove WHERE clause.
		$sql = "UPDATE ".$this->db_sms.".".$this->config->item("prefix_db")."evaluation 
				SET	eva_point=?, eva_percent=?, eva_datetime=? 
				WHERE eva_id=?, eva_mea_id=?, eva_ps_id=?";	
		$this->db_SMS->query($sql, array($this->eva_point, $this->eva_percent, $this->eva_datetime, $this->eva_id, $this->eva_mea_id, $this->eva_ps_id));	
	}
	
	function delete() {
		// if there is no primary key, please remove WHERE clause.
		$sql = "DELETE FROM ".$this->db_sms.".".$this->config->item("prefix_db")."evaluation
				WHERE eva_id=?, eva_mea_id=?, eva_ps_id=?";
		$this->db_SMS->query($sql, array($this->eva_id, $this->eva_mea_id, $this->eva_ps_id));
	}
	
	/*
	 * You have to assign primary key value before call this function.
	 */
	function get_by_key($withSetAttributeValue=FALSE) {	
		$sql = "SELECT * 
				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."evaluation 
				WHERE eva_id=?, eva_mea_id=?, eva_ps_id=?";
		$query = $this->db_SMS->query($sql, array($this->eva_id, $this->eva_mea_id, $this->eva_ps_id));
		if ( $withSetAttributeValue ) {
			$this->row2attribute( $query->row() );
		} else {
			return $query ;
		}
	}
	
}	 //=== end class Da_sms_evaluation
?>
