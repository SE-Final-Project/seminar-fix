<?php

include_once("Da_sms_info_paper.php");

class M_sms_info_paper extends Da_sms_info_paper {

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
				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."info_paper 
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
	function get_options($optional='y') {
		$qry = $this->get_all();
		if ($optional=='y') $opt[''] = '-----เลือก-----';
		foreach ($qry->result() as $row) {
			$opt[$row->PK_FIELD] = $row->FIELD_NAME;
		}
		return $opt;
	}
	
	// add your functions here
	function delete_infopaper($pre_paper_id) {
		// if there is no primary key, please remove WHERE clause.
		$sql = "DELETE FROM ".$this->db_sms.".".$this->config->item("prefix_db")."info_paper
				WHERE ip_pre_id='".$pre_paper_id."' ";
		$this->db_SMS->query($sql);
	}

	function check_isbn_proceeding(){
		$sql = "SELECT * FROM "$this->sms_proceeding" ORDER BY "$this->sms_proceeding"."$this->pro_index""; 
	}
	function check_isbn_journal(){
		$sql = "SELECT * FROM "$this->sms_journal" ORDER BY "$this->sms_journal"."$this->jou_index" ";
	}

} // end class M_sms_info_paper
?>