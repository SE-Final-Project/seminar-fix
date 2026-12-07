<?php
include_once("Amis_model.php");

class Da_pre_p4 extends Amis_model {
	
	public $pre4_id;
	public $pre4_p;
	public $pre4_1;
	
	public $last_insert_id;

	function __construct() {
		parent::__construct();
	}
	
	function insert() {
		// if there is no auto_increment field, please remove it
		$sql = "INSERT INTO ".$this->amis_db.".amis_pre_p4 (pre4_id,pre4_p,pre4_1)
				VALUES(?, ?, ?)";
		$this->db->query($sql, array($this->pre4_id, $this->pre4_p, $this->pre4_1));
		$this->last_insert_id = $this->db->insert_id();
	}
}	
?>