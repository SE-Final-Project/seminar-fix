<?php

include_once("Da_sequen_weight.php");

class M_sequen_weight extends Da_sequen_weight {		
	
	public $qt_id;
	public $qt_sa_id;
	public $qt_seq;
	public $qt_weight;
	public $sa_id;
	public $sa_seq;
	public $af_id;
	public $af_name;
	public $day_up;
	public $smdt_id;
	public $smdt_seq;
	public $smdt_sa_id;
	public $sqtmdt_qt_seq;
	public $sqtmdt_id;
	public $smdt_mdt_id;
	
	function getallQT() {
		$sql = "SELECT * FROM ".$this->amis_db.".amis_question 
		WHERE amis_question.qt_sa_id = ?
		ORDER BY qt_seq asc";
		//echo $sql;
		$query = $this->db->query($sql, array($this->qt_sa_id));
		return $query;
	}
	
	function getallSecAll() {
		$sql = "SELECT * FROM ".$this->amis_db.".amis_section_all
		LEFT JOIN ".$this->amis_db.".amis_assess_form ON amis_assess_form.af_id = amis_section_all.sa_af_id
		WHERE amis_section_all.sa_af_id = ?
		ORDER BY sa_seq asc";
		//echo $sql;
		$query = $this->db->query($sql, array($this->af_id));
		return $query;
	}
	function getFirstLayer($id) {
		$sql = "SELECT * FROM ".$this->amis_db.".amis_section_all
		LEFT JOIN ".$this->amis_db.".amis_assess_form ON amis_assess_form.af_id = amis_section_all.sa_af_id
		WHERE sa_id = ?
		ORDER BY sa_seq asc";
		//echo $sql;
		$query = $this->db->query($sql, array($id));
		return $query;
	}
	function getallSubSecAll() {
		$sql = "SELECT * FROM ".$this->amis_db.".amis_section_all
		LEFT JOIN ".$this->amis_db.".amis_assess_form ON amis_assess_form.af_id = amis_section_all.sa_af_id
		LEFT JOIN ".$this->amis_db.".amis_section_modelType ON amis_section_all.sa_id = amis_section_modelType.smdt_sa_id
		LEFT JOIN ".$this->amis_db.".amis_model_type ON amis_model_type.mdt_id = amis_section_modelType.smdt_mdt_id
		WHERE amis_section_modelType.smdt_sa_id = ?
		ORDER BY smdt_seq asc";
		//echo $sql;
		$query = $this->db->query($sql, array($this->sa_id));
		return $query;
	}
	function getallByAFandSA($type) {
		$cond = '';
		$cond.= ($type=='1')? " amis_section_radio" : '' ;
		$cond.= ($type=='2')? " amis_section_checkbox" : '' ;
		$cond.= ($type=='3')? " amis_section_range" : '' ;
		$cond.= ($type=='4')? " amis_section_text" : '' ;
		$sql = "SELECT * FROM ".$this->amis_db.".amis_section_modelType
				INNER JOIN ".$this->amis_db.".amis_section_all ON amis_section_modelType.smdt_sa_id = amis_section_all.sa_id
				INNER JOIN ".$this->amis_db.".$cond ON $cond.sqtmdt_smdt_id = amis_section_modelType.smdt_id
				INNER JOIN ".$this->amis_db.".amis_question ON $cond.sqtmdt_qt_id = amis_question.qt_id
				WHERE amis_section_modelType.smdt_id = ?
				AND amis_section_modelType.smdt_sa_id = ?
				ORDER BY sqtmdt_qt_seq asc";
		
		$query = $this->db->query($sql, array($this->smdt_id, $this->smdt_sa_id));
		//echo $this->db->last_query();
		return $query;
	}
	
	function updateSeqQT($type) {
		$cond = '';
		$cond.= ($type=='1')? " amis_section_radio" : '' ;
		$cond.= ($type=='2')? " amis_section_checkbox" : '' ;
		$cond.= ($type=='3')? " amis_section_range" : '' ;
		$cond.= ($type=='4')? " amis_section_text" : '' ;
		$sql = "UPDATE ".$this->amis_db.".$cond  
				SET sqtmdt_qt_seq=?
				WHERE sqtmdt_id=?";
		$this->db->query($sql, array($this->sqtmdt_qt_seq, $this->sqtmdt_id));	
		//echo $this->db->last_query(); die;
	}
	
	function updateSeqSecAll() {
		//echo $this->sa_seq."อิอิ". $this->sa_id;
		//die;
		// if there is no primary key, please remove WHERE clause.
		$sql = "UPDATE ".$this->amis_db.".amis_section_all  
				SET sa_seq= ?
				WHERE sa_id= ?";
		$this->db->query($sql, array($this->sa_seq, $this->sa_id));		
		
	}
	
	function updateSeqSubSecAll() {
		// if there is no primary key, please remove WHERE clause.
		$sql = "UPDATE ".$this->amis_db.".amis_section_modelType  
				SET smdt_seq=?
				WHERE smdt_id=?";
		$this->db->query($sql, array($this->smdt_seq, $this->smdt_id));		
	}
	
	function updateDay() {
		// if there is no primary key, please remove WHERE clause.
		$sql = "UPDATE ".$this->amis_db.".amis_assess_form  
				SET af_date=?
				WHERE af_id=?";
		$this->db->query($sql, array($this->day_up, $this->af_id));		
	}

}	 //=== end class M_sequen_weight
?>