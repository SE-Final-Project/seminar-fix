<?php
include_once("Amis_model.php");

class Da_col extends Amis_model {
	
	public $col_id;
	public $col_ps_id;
	public $col_adv_id;
	public $col_pres_id;
	public $col_mc_id;
	public $col_status;
	
	public $last_insert_id;

	function __construct() {
		parent::__construct();
	}
	
	function insert() {
		// if there is no auto_increment field, please remove it
		$sql = "INSERT INTO ".$this->amis_db.".amis_collegian (col_id,col_ps_id,col_adv_id,col_pres_id,col_mc_id,col_status)
				VALUES(?, ?, ?, ?, ?, ?)";
		$this->db->query($sql, array($this->col_id, $this->col_ps_id, $this->col_adv_id, $this->col_pres_id, $this->col_mc_id, $this->col_status));
		$this->last_insert_id = $this->db->insert_id();
	}
}	
?>