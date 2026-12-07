<?php

include_once("Sms_model.php");

class Da_sms_author extends Sms_model {

	public $aut_id;
	public $aut_fname;
	public $aut_mname;
	public $aut_lname;
	public $aut_jou_id;

	function __construct() {
		parent::__construct();
	}

	function add_author(){
		$sql = "INSERT INTO ".$this->db_sms.".".$this->config->item("prefix_db")."author (aut_id, aut_fname, aut_mname, aut_lname, aut_jou_id) VALUES (?, ?, ?, ?, ?)";
		$query = $this->db_SMS->query($sql, array($this->aut_id, $this->aut_fname, $this->aut_mname, $this->aut_lname, $this->aut_jou_id,));
		return $query;
	}
	function get_by_key($withSetAttributeValue=FALSE) {
		$sql = "SELECT *
				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."author
				WHERE aut_id=?, aut_fname=?, aut_mname=?, aut_lname=?, aut_jou_id=?";
		$query = $this->db_SMS->query($sql, array($this->aut_id, $this->aut_fname, $this->aut_mname, $this->aut_lname, $this->aut_jou_id));
		if ( $withSetAttributeValue ) {
			$this->row2attribute( $query->row() );
		} else {
			return $query ;
		}
	}

}
?>
