<?php
/* 
* M_sms_status
* Base status
* @author Wachiraporn
* @Update Date 2562-01-16
*/
include_once("Da_sms_status.php");

class M_sms_status extends Da_sms_status {

	/*
	* get_status_and_flow_by_person
	* @input -
	* @output Show status
	* @author Wachiraporn
	* @Update Date 2562-01-16
	*/
	function get_status_and_flow_by_person($ps_id_or_ps_code, $type){
		if ($type == 'ps_id') {
			$sql = "SELECT *
							FROM ".$this->db_sms.".".$this->config->item("prefix_db")."person
							LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."status ON ps_st_id = st_id
							LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."flow ON fw_id = st_fw_id
							WHERE ps_id = ?";
		} else if ($type == 'ps_code') {
			$sql = "SELECT *
							FROM ".$this->db_sms.".".$this->config->item("prefix_db")."person
							LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."status ON ps_st_id = st_id
							LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."flow ON fw_id = st_fw_id
							WHERE ps_code = ?";
		}
		$query = $this->db_SMS->query($sql, array($ps_id_or_ps_code));
		return $query;
	}//end get_status_and_flow_by_person

	/*
	* go_next_status_by_person
	* @input -
	* @output Show status
	* @author Wachiraporn
	* @Update Date 2562-01-16
	*/
	function go_next_status_by_person($ps_id_or_ps_code, $type){
		$current = get_status_and_flow_by_person($ps_id_or_ps_code, $type);
		$sql = "UPDATE ".$this->db_sms.".".$this->config->item("prefix_db")."person
						SET ps_st_id = ?
						WHERE ps_id = ?";
		$this->db_SMS->query($sql, array($current->row()->st_id_next, $current->row()->ps_id));
	}//end go_next_status_by_person

	/*
	* go_back_status_type1_by_person
	* @input -
	* @output Show status
	* @author Wachiraporn
	* @Update Date 2562-01-16
	*/
	function go_back_status_type1_by_person($ps_id_or_ps_code, $type){
		$current = get_status_and_flow_by_person($ps_id_or_ps_code, $type);
		$sql = "UPDATE ".$this->db_sms.".".$this->config->item("prefix_db")."person
						SET ps_st_id = ?
						WHERE ps_id = ?";
		$this->db_SMS->query($sql, array($current->row()->st_id_back_type1, $current->row()->ps_id));
	}//end go_back_status_type1_by_person

	/*
	* go_back_status_type2_by_person
	* @input -
	* @output Show status
	* @author Wachiraporn
	* @Update Date 2562-01-16
	*/
	function go_back_status_type2_by_person($ps_id_or_ps_code, $type){
		$current = get_status_and_flow_by_person($ps_id_or_ps_code, $type);
		$sql = "UPDATE ".$this->db_sms.".".$this->config->item("prefix_db")."person
						SET ps_st_id = ?
						WHERE ps_id = ?";
		$this->db_SMS->query($sql, array($current->row()->st_id_back_type2, $current->row()->ps_id));
	}//end go_back_status_type2_by_person

	/*
	* get_all
	* @input -
	* @output Show status
	* @author Wachiraporn
	* @Update Date 2562-01-16
	*/
	function get_all(){
		$sql = "SELECT *
						FROM ".$this->db_sms.".".$this->config->item("prefix_db")."status
						LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."flow ON fw_id = st_fw_id
						WHERE st_active = 'Y' ";
		$query = $this->db_SMS->query($sql);
		return $query;
	}//end get_all
} // end class M_sms_status
?>
