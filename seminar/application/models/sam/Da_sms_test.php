<?php

include_once("Sms_model.php");

class Da_sms_professor extends Sms_model {

	// PK is prep_id, prep_index, prep_ps_id, prep_fw_id

	public $pre_id;
	public $pre_index;
	public $pre_title;
	public $pre_intro;
	public $pre_year;
	public $pre_status;
	public $pre_comment;
	public $pre_seq;
	public $pre_datetime;
	public $pre_ps_id;
	public $pre_fw_id;
	public $pre_source;

	public $last_insert_id;

	function __construct() {
		parent::__construct();
	}

	function insert() {
		// if there is no auto_increment field, please remove it
		$sql = "INSERT INTO ".$this->db_sms.".".$this->config->item("prefix_db")."pre_paper (pre_id, pre_index, pre_title, pre_intro,pre_year, pre_status, pre_comment, pre_seq, pre_datetime, pre_ps_id, pre_fw_id, pre_source)
				VALUES(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
		$this->db_SMS->query($sql, array($this->pre_id, $this->pre_index, $this->pre_title, $this->pre_intro, $this->pre_year, $this->pre_status, $this->pre_comment, $this->pre_seq, $this->pre_datetime, $this->pre_ps_id, $this->pre_fw_id, $this->pre_source));
		$this->last_insert_id = $this->db_SMS->insert_id();
	}
}	 //=== end class Da_sms_pre_paper
?>
