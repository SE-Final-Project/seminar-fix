<?php

include_once("Da_section_scoring.php");

class M_section_scoring extends Da_section_scoring {

	function getAll() {
		$sql = "SELECT * FROM ".$this->amis_db.".amis_section_scoring ";
		$query = $this->db->query($sql);
		 $sql;
		return $query;
	}
	function getSsWithUsed(){
			$sql = "SELECT * FROM ".$this->amis_db.".amis_section_scoring 
					LEFT JOIN ".$this->amis_db.".amis_section_modelType ON smdt_ss_id = ss_id
					LEFT JOIN ".$this->amis_db.".amis_scoring_rubric ON ss_id = srb_ss_id
					GROUP BY ss_id ORDER BY ss_id DESC";
			$query = $this->db->query($sql);
			return $query;
		}
	
	function get_options($optional='y') {
		$qry = $this->getAll();
		if ($optional=='y') $opt[''] = '';
		foreach ($qry->result() as $row) {
			$opt[$row->ss_id] = $row->ss_name;
		}
		return $opt;
	}
	
	function getScoreWithSection(){
		$sql = " SELECT srb.* FROM ".$this->amis_db.".amis_scoring_rubric as srb
				INNER JOIN ".$this->amis_db.".amis_section_scoring as ss ON srb.srb_ss_id = ss.ss_id
				WHERE ss.ss_id = ?
				GROUP BY srb.srb_id ORDER BY srb.srb_seq ASC";
		$query = $this->db->query($sql,array($this->ss_id));
		
		return $query;
	}
	function get_optionsWithNumSrb($optional=true){
		$sql = " SELECT * FROM ".$this->amis_db.".amis_section_scoring WHERE ss_num_srb = ? ORDER BY ss_id DESC";
		$query = $this->db->query($sql,array($this->ss_num_srb));
		$opt = array();
		if ($optional) $opt[''] = '';

		foreach ($query->result() as $row) {
			$opt[$row->ss_id] = $row->ss_name." :  ".$row->ss_num_srb." คะแนน";
		}
		return $opt;
	}
	function qrySsWithSrb() {
		$sql = "SELECT *, GROUP_CONCAT(srb_name) AS ssName,
						GROUP_CONCAT(srb_score) AS ssScore,
						GROUP_CONCAT(srb_seq) AS ssSeq
			FROM ".$this->amis_db.".amis_section_scoring 
				INNER JOIN ".$this->amis_db.".amis_scoring_rubric ON srb_ss_id = ss_id
					WHERE ss_id = ? 
				GROUP BY ss_id ORDER BY srb_seq ASC";
		$query = $this->db->query($sql, array($this->ss_id));
		//echo $this->db->last_query();
		return $query;
	}
	function getscore() {
			$sql  ="SELECT * FROM ".$this->amis_db.".amis_section_scoring 
			INNER JOIN ".$this->amis_db.".amis_scoring_rubric 
   			ON ss_id = srb_ss_id
    		";
    	$query = $this->db->query($sql, array($this->ss_id));	
    	return $query;
	} 
} // end class M_amis_section_scoring
?>