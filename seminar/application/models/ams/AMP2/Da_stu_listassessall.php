<?php

include_once("amis_model.php");

class Da_stu_listassessall extends Amis_model {		
	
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

	public $rs_qt_id;
	public $rs_sa_id;
	public $rs_asr_id;
	public $rs_score;

	public $rst_qt_id;
	public $rst_sa_id;
	public $rst_asr_id;
	public $rst_text;

	function __construct() {
		parent::__construct();
	}
	
	function insertAsr() {
		$sql = "INSERT INTO ".$this->amis_db.".ami2sr_assessor (asr_dfp_id, asr_cur_id, asr_co_id, asr_std_id, asr_ag_id, asr_crs_id, asr_datetime)
				VALUES(?, ?, ?, ?, ?, ?, CURDATE())";
		
		$this->db->query($sql, array($this->asr_dfp_id, $this->asr_cur_id, $this->asr_co_id, $this->asr_std_id, $this->asr_ag_id, $this->asr_crs_id, $this->asr_datetime ));
		$this->last_insert_id = $this->db->insert_id();
	}
	
	/*function insertRs() {
		$sql = "INSERT INTO ".$this->amis_db.".ami2sr_result (rs_qt_id, rs_sa_id, rs_asr_id, rs_score)
				VALUES(?, ?, ?, ?)";
		
		$this->db->query($sql, array($this->rs_qt_id, $this->rs_sa_id, $this->rs_asr_id, $this->rs_score));
	}

	function insertRst() {
		$sql = "INSERT INTO ".$this->amis_db.".ami2sr_result_text (rst_qt_id, rst_sa_id, rst_asr_id, rst_text)
				VALUES(?, ?, ?, ?)";
		
		$this->db->query($sql, array($this->rst_qt_id, $this->rst_sa_id, $this->rst_asr_id, $this->rst_text));
	}*/
	
	
	
}	 //=== end class Da_gen_modelrq
?>