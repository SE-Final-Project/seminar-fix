<?php

include_once("da_termconfig.php");

class M_termconfig extends Da_termconfig {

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
				FROM ".$this->eregis_db.".rg_TermConfig 
				$orderBy";
		$query = $this->db->query($sql);
		return $query;
	}
	
	function get_options($optional='y') {
		$qry = $this->qryyear();
		if ($optional=='y') $opt[''] = '';
		foreach ($qry->result() as $row) {
			$opt[$row->tmcAcY] = $row->tmcAcY; 
		}
		return $opt;
	}
	
		function get_optionstm($optional='y') {
		$qry = $this->qrytm();
		if ($optional=='y') $opt[''] = '';
		foreach ($qry->result() as $row) {
			$opt[$row->tmId] = $row->tmCode;
		}
		return $opt;
	}
	
	function qryyear(){
		$sql = "SELECT DISTINCT(tmcAcY) AS tmcAcY FROM ".$this->eregis_db.".rg_TermConfig ORDER BY tmcAcY DESC";
		$query = $this->db->query($sql);
		return $query;
	}
	
	function qrytm(){
		$sql = "SELECT * FROM ".$this->eregis_db.".rg_Term";
		$query = $this->db->query($sql);
		return $query;
	}
	
	// add your functions here

} // end class M_rg_termconfig
?>