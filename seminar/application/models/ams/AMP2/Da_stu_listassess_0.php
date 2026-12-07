<?php

include_once("amis_model.php");

class Da_stu_listassess_0 extends Amis_model {		
	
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
		$sql = "INSERT INTO ".$this->amis_db.".ami2sr_assessor (asr_dfp_id, asr_cur_id, asr_co_id, asr_tt_id, asr_prs_id, asr_std_id, asr_ag_id, asr_crs_id, asr_datetime)
				VALUES(?, ?, ?, ?, ?, ?, ?, ?, CURDATE())";
		
		$this->db->query($sql, array($this->asr_dfp_id, $this->asr_cur_id, $this->asr_co_id, $this->asr_tt_id, $this->asr_prs_id, $this->asr_std_id, $this->asr_ag_id, $this->asr_crs_id, $this->asr_datetime ));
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
	
}	 //=== end class Da_gen_modelrq
?>