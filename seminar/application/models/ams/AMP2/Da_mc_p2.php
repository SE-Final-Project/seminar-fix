<?php
include_once("Amis_model.php");

class Da_mc_p2 extends Amis_model {
	
	public $mc2_id;
	public $mc2_p;
	public $mc2_1;
	
	public $last_insert_id;

	function __construct() {
		parent::__construct();
	}
	
	function insert() {
		// if there is no auto_increment field, please remove it
		$sql = "INSERT INTO ".$this->amis_db.".amis_mc_p2 (mc2_id,mc2_p,mc2_1)
				VALUES(?, ?, ?)";
		$this->db->query($sql, array($this->mc2_id, $this->mc2_p, $this->mc2_1));
		$this->last_insert_id = $this->db->insert_id();
	}
}	
?>