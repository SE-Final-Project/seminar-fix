<?php
include_once("Amis_model.php");

class Da_mc_p1 extends Amis_model {
	
	public $mc1_id;
	public $mc1_p;
	public $mc1_1;
	public $mc1_2;
	public $mc1_3;
	public $mc1_4;
	public $mc1_5;
	
	public $last_insert_id;

	function __construct() {
		parent::__construct();
	}
	
	function insert() {
		// if there is no auto_increment field, please remove it
		$sql = "INSERT INTO ".$this->amis_db.".amis_mc_p1 (mc1_id,mc1_p,mc1_1,mc1_2,mc1_3,mc1_4,mc1_5)
				VALUES(?, ?, ?, ?, ?, ?, ?)";
		$this->db->query($sql, array($this->mc1_id, $this->mc1_p, $this->mc1_1, $this->mc1_2, $this->mc1_3, $this->mc1_4, $this->mc1_5));
		$this->last_insert_id = $this->db->insert_id();
	}
}	
?>