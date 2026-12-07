<?php
include_once("Amis_model.php");

class Da_adviser extends Amis_model {
	
	public $adv_id;
	public $adv_1;
	public $adv_2;
	public $adv_3;
	public $adv_t;
	
	public $last_insert_id;

	function __construct() {
		parent::__construct();
	}
	
	function insert() {
		// if there is no auto_increment field, please remove it
		$sql = "INSERT INTO ".$this->amis_db.".amis_adviser (adv_id,adv_1,adv_2,adv_3,adv_t)
				VALUES(?, ?, ?, ?, ?)";
		$this->db->query($sql, array($this->adv_id, $this->adv_1, $this->adv_2, $this->adv_3, $this->adv_t));
		$this->last_insert_id = $this->db->insert_id();
	}
}	
?>