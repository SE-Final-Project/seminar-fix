<?php
include_once("Amis_model.php");

class Da_adv_p3 extends Amis_model {
	
	public $adp3_id;
	public $adp3_p;
	public $adp3_1;
	
	public $last_insert_id;

	function __construct() {
		parent::__construct();
	}
	
	function insert() {
		// if there is no auto_increment field, please remove it
		$sql = "INSERT INTO ".$this->amis_db.".amis_adv_p3 (adp3_id,adp3_p,adp3_1)
				VALUES(?, ?, ?)";
		$this->db->query($sql, array($this->adp3_id, $this->adp3_p, $this->adp3_1));
		$this->last_insert_id = $this->db->insert_id();
	}
}	
?>