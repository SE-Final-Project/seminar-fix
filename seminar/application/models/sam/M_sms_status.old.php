<?php

include_once("Da_sms_status.php");

/*
* M_sms_status
* 
* @author Siwakorn
* @Create Date 2560-9-28
*/
class M_sms_status extends Da_sms_status {

/*
* aOrderBy = array('fieldname' => 'ASC|DESC', ... )
*/

/*
* get_all
* 
* @author Siwakorn
* @Create Date 2560-9-28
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
				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."status ";
		$sql .= "LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."flow
				ON fw_id = st_fw_id WHERE st_active = 'Y' "; // Set only activated value to output on view.
		$query = $this->db_SMS->query($sql);
		return $query;
	}

/*
* get_flow()
* 
* @author Siwakorn
* @Create Date 2560-9-28
*/
	function get_flow(){
		$sql = "SELECT *
				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."flow";
		$query = $this->db_SMS->query($sql);
		return $query;
	}

	/*
	* create array of pk field and value for generate select list in view, must edit PK_FIELD and FIELD_NAME manually
	* the first line of select list is '-----เลือก-----' by default.
	* if you do not need the first list of select list is '-----เลือก-----', please pass $optional parameter to other values.
	* you can delete this function if it not necessary.
	*/
/*
* get_options
* 
* @author Siwakorn
* @Create Date 2560-9-28
*/
	function get_options($optional='y') {
		$qry = $this->get_all();
		if ($optional=='y') $opt[''] = '-----เลือก-----';
		foreach ($qry->result() as $row) {
			$opt[$row->PK_FIELD] = $row->FIELD_NAME;
		}
		return $opt;
	}

	// add your functions here

} // end class M_sms_status
?>
