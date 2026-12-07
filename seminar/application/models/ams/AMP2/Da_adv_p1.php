<?php
include_once("Amis_model.php");

class Da_adv_p1 extends Amis_model {
	
	public $adp1_id;
	public $adp1_p;
	public $adp1_1;
	public $adp1_2;
	public $adp1_3;
	public $adp1_4;
	public $adp1_5;
	
	public $last_insert_id;

	function __construct() {
		parent::__construct();
	}
	
	function insert() {
		// if there is no auto_increment field, please remove it
		$sql = "INSERT INTO ".$this->amis_db.".amis_adv_p1 (adp1_id,adp1_p,adp1_1,adp1_2,adp1_3,adp1_4,adp1_5)
				VALUES(?, ?, ?, ?, ?, ?, ?)";
		$this->db->query($sql, array($this->adp1_id, $this->adp1_p, $this->adp1_1, $this->adp1_2, $this->adp1_3, $this->adp1_4, $this->adp1_5));
		$this->last_insert_id = $this->db->insert_id();
	}
}	
?>