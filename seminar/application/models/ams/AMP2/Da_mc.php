<?php
include_once("Amis_model.php");

class Da_mc extends Amis_model {
	
	public $mc_id;
	public $mc_1;
	public $mc_2;
	public $mc_t;
	
	public $last_insert_id;

	function __construct() {
		parent::__construct();
	}
	
	function insert() {
		// if there is no auto_increment field, please remove it
		$sql = "INSERT INTO ".$this->amis_db.".amis_mc (mc_id,mc_1,mc_2,mc_t)
				VALUES(?, ?, ?, ?)";
		$this->db->query($sql, array($this->mc_id, $this->mc_1, $this->mc_2, $this->mc_t));
		$this->last_insert_id = $this->db->insert_id();
	}
}	
?>