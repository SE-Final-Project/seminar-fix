<?php
include_once("Amis_model.php");

class Da_pre_p5 extends Amis_model {
	
	public $pre5_id;
	public $pre5_p;
	public $pre5_1;
	
	public $last_insert_id;

	function __construct() {
		parent::__construct();
	}
	
	function insert() {
		// if there is no auto_increment field, please remove it
		$sql = "INSERT INTO ".$this->amis_db.".amis_pre_p5 (pre5_id,pre5_p,pre5_1)
				VALUES(?, ?, ?)";
		$this->db->query($sql, array($this->pre5_id, $this->pre5_p, $this->pre5_1));
		$this->last_insert_id = $this->db->insert_id();
	}
}	
?>