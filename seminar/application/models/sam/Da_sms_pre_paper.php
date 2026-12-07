<?php
/*
* Da_sms_pre_paper
* Base Data of pre_paper
* @author	Ungkrit Jullawut,Khemjira Sirikeasaechon
* @Create Date 2559-01-16
* @Update Date 2562-01-21
*/
include_once("Sms_model.php");
class Da_sms_pre_paper extends Sms_model {
	// PK is prep_id, prep_index, prep_ps_id, prep_fw_id
	public $pre_id;
	public $pre_index;
	public $pre_title;
	public $pre_intro;
	public $pre_author;
	public $pre_year;
	public $pre_month;
	public $pre_vol;
	public $pre_status;
	public $pre_comment;
	public $pre_seq;
	public $pre_datetime;
	public $pre_ps_id;
	public $pre_fw_id;
	public $pre_source;
	public $pre_datatime;
	public $last_insert_id;

	function __construct() {
		parent::__construct();
	}
/*
	* insert data
	* insert country
	* @input country_id,country_name
	* @output	Data of country
	* @author	Khemjira
	* @Create Date 2561-01-16
	* @Update Date 2562-01-21
*/
	function insert_data(){
		$sql = "INSERT INTO `sms_pre_paper`(`pre_ps_id`, `pre_title`, `pre_source`, `pre_index`, `pre_year`, `pre_author`, `pre_intro`,pre_fw_id,pre_month,pre_status) VALUES (?,?,?,?,?,?,?,4,?,'Y')";
		$query = $this->db_SMS->query($sql, array($this->pre_ps_id,$this->pre_title,$this->pre_source,$this->pre_index,$this->pre_year,$this->pre_author,$this->pre_intro,$this->pre_month));
		return $query;
	}

	function insert() {
		// if there is no auto_increment field, please remove it
		$sql = "INSERT INTO ".$this->db_sms.".".$this->config->item("prefix_db")."pre_paper (pre_id, pre_index, pre_title, pre_intro, pre_author, pre_month, pre_year, pre_vol, pre_status, pre_comment, pre_seq, pre_datetime, pre_ps_id, pre_fw_id, pre_source)
				VALUES(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
		$this->db_SMS->query($sql, array($this->pre_id, $this->pre_index, $this->pre_title, $this->pre_intro, $this->pre_author, $this->pre_month, $this->pre_year, $this->pre_vol, $this->pre_status, $this->pre_comment, $this->pre_seq, $this->pre_datetime, $this->pre_ps_id, $this->pre_fw_id, $this->pre_source));
		$this->last_insert_id = $this->db_SMS->insert_id();

	}
}	 // end class Da_sms_pre_paper
?>
