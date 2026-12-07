<?php

include_once("da_question.php");

class M_Question_mou extends Da_question {
	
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
				FROM ".$this->amis_db.".amis_question 
				$orderBy";
		$query = $this->db->query($sql);
		return $query;
	}
	
	function get_options($optional='y') {
		$qry = $this->getAll();
		$opt = array();
		if ($optional=='y') $opt[''] = '';
		foreach ($qry->result() as $row) {
			$opt[$row->qt_id] = $row->qt_detail;
		}
		return $opt;
	}
	
	function getListByWord() {
		$this->qt_detail = '%'.$this->qt_detail.'%';
		$sql = "SELECT * FROM ".$this->amis_db.".amis_question WHERE qt_detail LIKE ? GROUP BY qt_detail ORDER BY qt_detail ASC";
		$query = $this->db->query($sql,array($this->qt_detail));
		
		$opt = array();
		foreach ($query->result() as $row) {
			$opt[$row->qt_id."-".$row->qt_negative] = $row->qt_detail;
		}
		return $opt;
	}
	function qryQtUsed(){
		$sql = "SELECT qt.*, IF(qt_negative=0,'เชิงบวก','เชิงลบ') AS qt_neg, 
					IF(ISNULL(rd.sqtmdt_qt_id) AND ISNULL(cb.sqtmdt_qt_id) AND 
						ISNULL(rg.sqtmdt_qt_id) AND ISNULL(txt.sqtmdt_qt_id),
						TRUE, FALSE
					) AS used
				FROM ".$this->amis_db.".amis_question AS qt
				LEFT JOIN ".$this->amis_db.".amis_section_radio AS rd ON rd.sqtmdt_qt_id = qt_id
				LEFT JOIN ".$this->amis_db.".amis_section_checkbox AS cb ON cb.sqtmdt_qt_id = qt_id
				LEFT JOIN ".$this->amis_db.".amis_section_range AS rg ON rg.sqtmdt_qt_id = qt_id
				LEFT JOIN ".$this->amis_db.".amis_section_text AS txt ON txt.sqtmdt_qt_id = qt_id
				GROUP BY qt_id ORDER BY qt_id DESC";
		$query = $this->db->query($sql);
		return $query;
	}
	
	function getshowQueation(){
		$sql = "SELECT * FROM `amis_question` WHERE 1";
		
	}
	function editQueation($detail,$id,$negative){
		$sql = "UPDATE `se_ams`.`amis_question` 
				SET `qt_detail` = ".$detail.", `qt_negative` = ".$negative." WHERE `amis_question`.`qt_id` = ".$id;
		
	}
	
	
} // end class M_amis_question
?>