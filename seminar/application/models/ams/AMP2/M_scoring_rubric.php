<?php

include_once("Da_scoring_rubric.php");

class M_Scoring_rubric extends Da_Scoring_rubric {
	
	function getAll($aOrderBy=""){
		$orderBy = "";
		if ( is_array($aOrderBy) ) {
			$orderBy.= "ORDER BY "; 
			foreach ($aOrderBy as $key => $value) {
				$orderBy.= "$key $value, ";
			}
			$orderBy = substr($orderBy, 0, strlen($orderBy)-2);
		}
		$sql = "SELECT * 
				FROM ".$this->amis_db.".amis_scoring_rubric 
				$orderBy";
		$query = $this->db->query($sql);
		return $query;
	}

	function get_options($optional='y') {
		$qry = $this->getAll();
		$opt = array();
		if ($optional=='y') $opt[''] = '-----เลือก-----';
		foreach ($qry->result() as $row) {
			$opt[$row->PK_FIELD] = $row->FIELD_NAME;
		}
		return $opt;
	}
	function get_detail(){
		$sql = "SELECT * 
				FROM ".$this->amis_db.".amis_scoring_rubric
				LEFT JOIN ".$this->amis_db.".amis_section_scoring
				ON srb_ss_id = ss_id
				WHERE `srb_ss_id` = ? ";
		$query = $this->db->query($sql, array($this->srb_ss_id));
		return $query;
	}

} // end class M_amis_scoring_rubric
?>