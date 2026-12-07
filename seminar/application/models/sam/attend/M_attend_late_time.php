<?php

include_once("Da_attend_late_time.php");

class M_attend_late_time extends Da_attend_late_time {

	/*
	 * aOrderBy = array('fieldname' => 'ASC|DESC', ... )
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
				FROM $this->dbname.attend_late_time 
				$orderBy";
		$query = $this->db->query($sql);
		return $query;
	}
	
	/*
	 * create array of pk field and value for generate select list in view, must edit PK_FIELD and FIELD_NAME manually
	 * the first line of select list is '-----เลือก-----' by default.
	 * if you do not need the first list of select list is '-----เลือก-----', please pass $optional parameter to other values. 
	 * you can delete this function if it not necessary.
	 */
	function get_options($optional='y') {
		$qry = $this->get_all();
		if ($optional=='y') $opt[''] = '-----เลือก-----';
		foreach ($qry->result() as $row) {
			$opt[$row->PK_FIELD] = $row->FIELD_NAME;
		}
		return $opt;
	}
	
	function get_late_time_by_date($date){
		$sql = "SELECT *
					FROM $this->dbname.attend_late_time
					WHERE alt_date = '$date'";
		$query = $this->db->query($sql);
		return $query;
	}
	
	function get_late_time_default(){
		$sql = "SELECT *
					FROM $this->dbname.attend_late_time
					WHERE alt_id = 1";
		$query = $this->db->query($sql);
		return $query;
	}
	// add your functions here

} // end class M_attend_late_time
?>