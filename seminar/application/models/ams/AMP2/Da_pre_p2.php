<?php
include_once("Amis_model.php");

class Da_pre_p2 extends Amis_model {
	
	public $pre2_id;
	public $pre2_p;
	public $pre2_1;
	public $pre2_2;
	public $pre2_3;
	public $pre2_4;
	
	public $last_insert_id;

	function __construct() {
		parent::__construct();
	}
	
	function insert() {
		// if there is no auto_increment field, please remove it
		$sql = "INSERT INTO ".$this->amis_db.".amis_pre_p2 (pre2_id,pre2_p,pre2_1,pre2_2,pre2_3,pre2_4)
				VALUES(?, ?, ?, ?, ?, ?)";
		$this->db->query($sql, array($this->pre2_id, $this->pre2_p, $this->pre2_1, $this->pre2_2, $this->pre2_3, $this->pre2_4));
		$this->last_insert_id = $this->db->insert_id();
	}
}	
?>