<?php
/*
 * M_sms_pre_doc
 * Upload presentation file
 * @Author Khemjira Sirikeasaechon
 * @Create Date -
 * @Update Date 2560-01-21
*/
include_once("Da_sms_pre_doc.php");

class M_sms_pre_doc extends Da_sms_pre_doc {
/*
 * get_all
 * OrderBy data
 * @input pre_doc
 * @output data orderBy
 * @ Author Khemjira Sirikeasaechon
 * @Create Date -
 * @Update Date 2560-01-21
*/
	function get_all($aOrderBy=""){
		$orderBy = "";
		if ( is_array($aOrderBy) ) {
			$orderBy.= "ORDER BY ";
			foreach ($aOrderBy as $key => $value) {
				$orderBy.= "$key $value, ";
			}
			$orderBy = substr($orderBy, 0, strlen($orderBy)-2);
		}
		$sql = "SELECT *
						FROM ".$this->db_sms.".".$this->config->item("prefix_db")."pre_doc
						$orderBy";
		$query = $this->db_SMS->query($sql);
		return $query;
	}
/*
 * get_numdc
 * count jou_ps_id
 * @input jou_ps_id
 * @output number of  jou_ps_id
 * @Author Khemjira Sirikeasaechon
 * @Create Date -
 * @Update Date 2560-01-21
*/
	function get_numdc($ps_id){
		$sql = "SELECT COUNT(jou_ps_id) as numdoc FROM `sms_journal` WHERE jou_ps_id = '".$ps_id."' ";
		$query = $this->db_SMS->query($sql);
		return $query;
	}
/*
	* get_pptx_name
	* get ppt_name, ppt_type about sms_powerpoint
	* @input ppt_name, ppt_type
	* @output status Y of ppt_name, ppt_type
	* @Author Khemjira Sirikeasaechon
	* @Create Date -
  * @Update Date 2560-01-21
*/
	function get_pptx_name($ps_person_id){
		$sql = "SELECT ppt_name, ppt_type
						FROM $this->db_sms.sms_powerpoint
						LEFT JOIN $this->db_sms.sms_person ON ps_id = ppt_ps_id
						WHERE ps_person_id = ? AND ppt_active_status = 'Y'";
		$query = $this->db_SMS->query($sql, array($ps_person_id));
		return $query;
	}
/*
	* change_current_pptx_status_to_N
	* update about sms_powerpoint
	* @input ppt_name, ppt_type
	* @output status N of ppt_name, ppt_type
	* @Author Khemjira Sirikeasaechon
	* @Create Date -
  * @Update Date 2560-01-21
*/
	function change_current_pptx_status_to_N($ps_person_id){
		$sql = "UPDATE $this->db_sms.sms_powerpoint
						SET ppt_active_status = 'N'
						WHERE ppt_ps_id = (SELECT ps_id FROM $this->db_sms.sms_person WHERE ps_person_id = ?)";
		$query = $this->db_SMS->query($sql, array($ps_person_id));
		return $query;
	}

} // end class M_sms_pre_doc
?>
