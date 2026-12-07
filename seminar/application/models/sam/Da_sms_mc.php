<?php
/* SE seminar and assess management system
 * Create by: Tidarak Srimek
 * Date: 8-9-2016
 */
include_once("Sms_model.php");

class Da_sms_mc extends Sms_model {

	// PK is mc_id, mc_ps_id, mc_st_id, mc_ss_id

	public $mc_id;
	public $mc_ps_id;
	public $mc_date;
	public $mc_st_id;
	public $mc_ss_id;
	public $mc_status;
	public $mc_dur;
	public $mc_replace;
	public $mc_datetime;
	public $ss_date;
	public $ss_id;
	public $last_insert_id;

	function __construct() {
		parent::__construct();
	}

 	function insert() {
		// if there is no auto_increment field, please remove it
		$sql = "INSERT INTO ".$this->db_sms.".".$this->config->item("prefix_db")."mc (`mc_date`, `mc_ps_id`,  `mc_ss_id`,  `mc_dur`)
				VALUES(?, ?, ?, ?)";
		$this->db_SMS->query($sql, array($this->mc_date,$this->mc_ps_id,  $this->mc_ss_id,  $this->mc_dur));
		$this->last_insert_id = $this->db_SMS->insert_id();
	} 

	function update() {
		// if there is no primary key, please remove WHERE clause.
		$sql = "UPDATE ".$this->db_sms.".".$this->config->item("prefix_db")."mc
				SET	mc_status=?, mc_replace=?, mc_datetime=?
				WHERE mc_id=?, mc_ps_id=?, mc_st_id=?, mc_ss_id=?";
		$this->db_SMS->query($sql, array($this->mc_status, $this->mc_replace, $this->mc_datetime, $this->mc_id, $this->mc_ps_id, $this->mc_st_id, $this->mc_ss_id));
	}

	function delete() {
		// if there is no primary key, please remove WHERE clause.
		$sql = "DELETE FROM ".$this->db_sms.".".$this->config->item("prefix_db")."mc
				WHERE mc_id=?";
		$this->db_SMS->query($sql, array($this->mc_id));
	}

	/*
	 * You have to assign primary key value before call this function.
	 */
	function get_by_key($withSetAttributeValue=FALSE) {
		$sql = "SELECT *
				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."mc
				WHERE mc_id=?, mc_ps_id=?, mc_st_id=?, mc_ss_id=?";
		$query = $this->db_SMS->query($sql, array($this->mc_id, $this->mc_ps_id, $this->mc_st_id, $this->mc_ss_id));
		if ( $withSetAttributeValue ) {
			$this->row2attribute( $query->row() );
		} else {
			return $query ;
		}
	}
	
	

}	 //=== end class Da_sms_mc
?>
