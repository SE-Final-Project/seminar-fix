<?php
include_once("Amis_model.php");

class Da_pre_p3 extends Amis_model {
	
	public $pre3_id;
	public $pre3_p;
	public $pre3_1;
	public $pre3_2;
	public $pre3_3;
	public $pre3_4;
	public $pre3_5;
	
	public $last_insert_id;

	function __construct() {
		parent::__construct();
	}
	
	function insert() {
		// if there is no auto_increment field, please remove it
		$sql = "INSERT INTO ".$this->amis_db.".amis_pre_p3 (pre3_id,pre3_p,pre3_1,pre3_2,pre3_3,pre3_4,pre3_5)
				VALUES(?, ?, ?, ?, ?, ?, ?)";
		$this->db->query($sql, array($this->pre3_id, $this->pre3_p, $this->pre3_1, $this->pre3_2, $this->pre3_3, $this->pre3_4, $this->pre3_5));
		$this->last_insert_id = $this->db->insert_id();
	}
}	
?>