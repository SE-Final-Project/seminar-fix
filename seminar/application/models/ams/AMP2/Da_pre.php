<?php
include_once("Amis_model.php");

class Da_pre extends Amis_model {
	
	public $pres_id;
	public $pres_1;
	public $pres_2;
	public $pres_3;
	public $pres_4;
	public $pres_5;
	public $pres_t;
	
	public $last_insert_id;

	function __construct() {
		parent::__construct();
	}
	
	function insert() {
		// if there is no auto_increment field, please remove it
		$sql = "INSERT INTO ".$this->amis_db.".amis_pre (pres_id,pres_1,pres_2,pres_3,pres_4,pres_5,pres_t)
				VALUES(?, ?, ?, ?, ?, ?, ?)";
		$this->db->query($sql, array($this->pres_id, $this->pres_1, $this->pres_2, $this->pres_3, $this->pres_4, $this->pres_5, $this->pres_t));
		$this->last_insert_id = $this->db->insert_id();
	}
}	
?>