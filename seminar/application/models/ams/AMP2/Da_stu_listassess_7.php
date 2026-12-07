<?php

include_once("amis_model.php");

class Da_stu_listassess_7 extends Amis_model {		
	
	// PK is MRQ_ID
	
	public $asr_dfp_id;
	public $asr_std_id;
	public $asr_ag_id;
	public $asr_cur_id;
	public $asr_co_id;
	public $asr_tt_id;
	public $asr_prs_id;
	public $asr_ssm_sy_id;
	public $asr_mep_id;
	public $asr_sep_id;
	public $asr_crs_id;

	public $asr_datetime;

	public $last_insert_id;

	public $rs_id;
	public $rs_sqtmdt_id;
	public $rs_smdt_id;
	public $rs_asr_id;
	public $rs_result;



	function __construct() {
		parent::__construct();
	}
	
	function insertAsr() {
		$sql = "INSERT INTO ".$this->amis_db.".ami2sr_assessor (asr_dfp_id, asr_cur_id, asr_co_id, asr_tt_id, asr_ssm_sy_id, asr_mep_id, asr_sep_id, asr_std_id, asr_ag_id, asr_crs_id, asr_datetime)
				VALUES(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, CURDATE())";
		
		$this->db->query($sql, array($this->asr_dfp_id, $this->asr_cur_id, $this->asr_co_id, $this->asr_tt_id, $this->asr_ssm_sy_id, $this->asr_mep_id, $this->asr_sep_id, $this->asr_std_id, $this->asr_ag_id, $this->asr_crs_id, $this->asr_datetime ));
		$this->last_insert_id = $this->db->insert_id();
	}
	function insertRadio(){
		$sql = "INSERT INTO ".$this->amis_db.".ami2sr_result_radio (rs_sqtmdt_id, rs_smdt_id, rs_asr_id, rs_result)
				VALUES(?, ?, ?, ?)"; 

		$this->db->query($sql, array($this->rs_sqtmdt_id, $this->rs_smdt_id, $this->rs_asr_id, $this->rs_result ));
	}

	function insertCheckbox(){
		$sql = "INSERT INTO ".$this->amis_db.".ami2sr_result_checkbox (rs_sqtmdt_id, rs_smdt_id, rs_asr_id, rs_result)
				VALUES(?, ?, ?, ?)"; 

		$this->db->query($sql, array($this->rs_sqtmdt_id, $this->rs_smdt_id, $this->rs_asr_id, $this->rs_result ));
	}

	function insertRange(){
		$sql = "INSERT INTO ".$this->amis_db.".ami2sr_result_range (rs_sqtmdt_id, rs_smdt_id, rs_asr_id, rs_result)
				VALUES(?, ?, ?, ?)"; 

		$this->db->query($sql, array($this->rs_sqtmdt_id, $this->rs_smdt_id, $this->rs_asr_id, $this->rs_result ));
	}


	function insertText(){
		$sql = "INSERT INTO ".$this->amis_db.".ami2sr_result_text (rs_sqtmdt_id, rs_smdt_id, rs_asr_id, rs_result)
				VALUES(?, ?, ?, ?)"; 
				
		$this->db->query($sql, array($this->rs_sqtmdt_id, $this->rs_smdt_id, $this->rs_asr_id, $this->rs_result ));
	}
	/*
	function insertRadio(){
		$sql = "INSERT INTO ".$this->amis_db.".ami2sr_result_radio (rs_sqtmdt_id, rs_smdt_id, rs_asr_id, rs_result)
				VALUES(?, ?, ?, ?)"; 

		$this->db->query($sql, array($this->rs_sqtmdt_id, $this->rs_smdt_id, $this->rs_asr_id, $this->rs_result));
	}

	function insertCheckbox(){
		$sql = "INSERT INTO ".$this->amis_db.".ami2sr_result_checkbox (rs_sqtmdt_id, rs_smdt_id, rs_asr_id, rs_result)
				VALUES(?, ?, ?, ?)"; 

		$this->db->query($sql, array($this->rs_sqtmdt_id, $this->rs_smdt_id, $this->rs_asr_id, $this->rs_result));
	}

	function insertRange(){
		$sql = "INSERT INTO ".$this->amis_db.".ami2sr_result_range (rs_sqtmdt_id, rs_smdt_id, rs_asr_id, rs_result)
				VALUES(?, ?, ?, ?)"; 

		$this->db->query($sql, array($this->rs_sqtmdt_id, $this->rs_smdt_id, $this->rs_asr_id, $this->rs_result));
	}

	function insertText(){
		$sql = "INSERT INTO ".$this->amis_db.".ami2sr_result_text (rs_sqtmdt_id, rs_smdt_id, rs_asr_id, rs_result)
				VALUES(?, ?, ?, ?)"; 
				
		$this->db->query($sql, array($this->rs_sqtmdt_id, $this->rs_smdt_id, $this->rs_asr_id, $this->rs_result));
	}
	
	function insertRs() {
		$sql = "INSERT INTO ".$this->amis_db.".ami2sr_result (rs_qt_id, rs_sa_id, rs_asr_id, rs_score)
				VALUES(?, ?, ?, ?)";
		
		$this->db->query($sql, array($this->rs_qt_id, $this->rs_sa_id, $this->rs_asr_id, $this->rs_score));
	}

	function insertRst() {
		$sql = "INSERT INTO ".$this->amis_db.".ami2sr_result_text (rst_qt_id, rst_sa_id, rst_asr_id, rst_text)
				VALUES(?, ?, ?, ?)";
		
		$this->db->query($sql, array($this->rst_qt_id, $this->rst_sa_id, $this->rst_asr_id, $this->rst_text));
	}
	*/
	/*function update() {
		//echo "sdsadsadas";
		// if there is no primary key, please remove WHERE clause.
		$sql = "UPDATE pi_amisNewdb.amis_rubric
				SET	rb_num=?, rb_name=?, rb_max=?, rb_min=?, rb_confirm=?
				WHERE rb_id=?";	
		
		$this->db->query($sql, array($this->rb_num, $this->rb_name, $this->rb_max, $this->rb_min, $this->rb_confirm, $this->rb_id));	
	}
	
	function delete() {
		// if there is no primary key, please remove WHERE clause.
		$sql = "DELETE FROM pi_amisNewdb.amis_rubric
				WHERE rb_id=?";
		$this->db->query($sql, array($this->rb_id));
	}
	
	
	function get_by_key($withSetAttributeValue=FALSE) {	
		$sql = "SELECT * 
				FROM pi_amisNewdb.amis_rubric
				WHERE rb_id=?";
		$query = $this->db->query($sql, array($this->rb_id));
		if ( $withSetAttributeValue ) {
			$this->row2attribute( $query->row() );
		} else {
			return $query ;
		}
	}*/
	
}	 //=== end class Da_gen_modelrq
?>