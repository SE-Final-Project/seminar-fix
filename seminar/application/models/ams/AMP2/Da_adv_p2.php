<?php
include_once("Amis_model.php");

class Da_adv_p2 extends Amis_model {
	
	public $adp2_id;
	public $adp2_p;
	public $adp2_1;
	public $adp2_2;
	public $adp2_3;
	public $adp2_4;
	public $adp2_5;
	public $adp2_6;
	public $adp2_7;
	public $adp2_8;
	public $adp2_9;
	public $adp2_10;
	
	public $last_insert_id;

	function __construct() {
		parent::__construct();
	}
	
	function insert() {
		// if there is no auto_increment field, please remove it
		$sql = "INSERT INTO ".$this->amis_db.".amis_adv_p2 (adp2_id,adp2_p,adp2_1,adp2_2,adp2_3,adp2_4,adp2_5,adp2_6,adp2_7,adp2_8,adp2_9,adp2_10)
				VALUES(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
		$this->db->query($sql, array($this->adp2_id, $this->adp2_p, $this->adp2_1, $this->adp2_2, $this->adp2_3, $this->adp2_4, $this->adp2_5, $this->adp2_6, $this->adp2_7, $this->adp2_8, $this->adp2_9, $this->adp2_10));
		$this->last_insert_id = $this->db->insert_id();
	}
}	
?>