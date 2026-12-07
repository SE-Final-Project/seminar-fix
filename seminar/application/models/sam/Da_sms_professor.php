<?php
/*
* Da_sms_professor
* Base Data of professor
* @author	Palapol Hinsui, Wanichaya
* @Create Date 2562-01-21
*/
include_once("Sms_model.php");
class Da_sms_professor extends Sms_model {
	public $pre_status;
	public $pre_id;
	public $pre_comment;
	// PK is prep_id, prep_index, prep_ps_id, prep_fw_id
	function __construct(){
        parent::__construct();
    }
    /* 
	* update_status
	* Update data status
	* @input	data status form view  
	* @output	-
	* @author	Palapol Hinsui, Wanichaya
	* @Create Date 2562-01-21
	*/
	function update_status(){
		$sql = "UPDATE ".$this->db_sms.".".$this->config->item("prefix_db")."pre_paper SET pre_status = ?
				WHERE pre_id = ?
		";
		$this->db_SMS->query($sql, array( $this->pre_status,$this->pre_id));
	}
	/* 
	* update_comment
	* Update data comment
	* @input	data commet form view  
	* @output	-
	* @author	Palapol Hinsui, Wanichaya
	* @Create Date 2562-01-21
	*/
	function update_comment(){
		$sql = "UPDATE ".$this->db_sms.".".$this->config->item("prefix_db")."pre_paper SET pre_comment = ?
				WHERE pre_id = ?
		";
		$this->db_SMS->query($sql,array($this->pre_comment,$this->pre_id));
	}

}	 //end class Da_sms_professor
?>