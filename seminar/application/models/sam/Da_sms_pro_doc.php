<?php

include_once("Sms_model.php");

class Da_sms_pro_doc extends Sms_model {		
	

	
	public $pdo_id;
	public $pdo_pro_id;
	public $pdo_name;
	public $pdo_type;
	public $pdo_date;
	//public $pos_date_end;


	public $last_insert_id;

	function __construct() {
		parent::__construct();
	}
	
	function insert() {
		// if there is no auto_increment field, please remove it
		$sql = "INSERT INTO ".$this->db_sms.".".$this->config->item("prefix_db")."proceed_doc (pdo_id, pdo_pro_id, pdo_name, pdo_type, pdo_date)
		VALUES(?, ?, ?, ?, ?)";
		
		// ??????????????????????????????????????????
		$this->db_SMS->query($sql, array(
		$this->pdo_id, 
		$this->pdo_pro_id, 
		$this->pdo_name, 
		$this->pdo_type,
		$this->pdo_date
		)
		);
		
		// ?????????????????? insert ????????????
		$this->last_insert_id = $this->db_SMS->insert_id();
	}
	

	
}	 //=== end class Da_sms_post_paper
?>