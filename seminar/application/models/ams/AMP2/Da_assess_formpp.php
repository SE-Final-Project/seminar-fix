<?php
require_once('amis_model.php');
class Da_assess_formpp extends Amis_model{ //model หลัก
	
	var $af_topic;
	var $af_name;
	var $af_detail;
	var $af_explains;
	var $af_date;
	var $af_ts_id;
	var $af_confirm =0;
	var $af_show=0;
	

	function __construct() {
		parent::__construct();
		
	} // __construct

	public function insert(){
			$sql = "INSERT INTO 'amis_assess_form'( 'af_name','af_topic','af_detail','af_explains','af_date','af_confirm','af_show','af_ts_id')
            VALUES (?,?,?,?,?,?,?,?)";
			$this->db->query($sql,array($this->af_name,$this->af_topic,$this->af_detail,$this->af_explains,$this->af_date,$this->af_confirm,$this->af_show,$this->af_ts_id));
	} //Add_data
	/*
	public function delete(){
			$sql = "DELETE FROM `hds_contact_type` WHERE ctt_id=?";
			$this->db->query($sql,array($this->id));
	}//Delete_data

	public function update(){
			$sql = "UPDATE `hds_contact_type` SET `ctt_name`=? WHERE ctt_id= ?";
			$this->db->query($sql,array($this->editname,$this->editid));
	}//Update_data
*/
}

?>