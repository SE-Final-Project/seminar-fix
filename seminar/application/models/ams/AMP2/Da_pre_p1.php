<?php
include_once("Amis_model.php");

class Da_pre_p1 extends Amis_model {
	
	public $pre1_id;
	public $pre1_p;
	public $pre1_1;
	public $pre1_2;
	
	public $last_insert_id;

	function __construct() {
		parent::__construct();
	}
	
	function insert() {
		// if there is no auto_increment field, please remove it
		$sql = "INSERT INTO ".$this->amis_db.".amis_pre_p1 (pre1_id,pre1_p,pre1_1,pre1_2)
				VALUES(?, ?, ?, ?)";
		$this->db->query($sql, array($this->pre1_id, $this->pre1_p, $this->pre1_1, $this->pre1_2));
		$this->last_insert_id = $this->db->insert_id();
	}
}	
?>