<?php

include_once("Da_status.php");

/*
* index()
* 
* @author Siwakorn
* @Create Date 2560-9-28
*/
class M_status extends Da_status {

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
				FROM  ".$this->db_sms.".ses_status
				$orderBy";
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
* index()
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

/*
* index()
* 
* @author Siwakorn
* @Create Date 2560-9-28
*/
	function get_all_status($sort_ordery_by=""){
		$sql = "SELECT *
				FROM  ".$this->db_sms.".ses_status ";
		$query = $this->db_SMS->query($sql);
		return $query;
	}

	} // end class M_status
?>
