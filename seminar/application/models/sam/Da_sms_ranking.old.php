<?php

include_once("Sms_model.php");

class Da_sms_ranking extends Sms_model {

	// PK is ss_id, ss_gp_id

	public $ss_id;
	public $sg_gp_id;
	public $sg_ss_id;
	public $ss_date;
	public $ss_year;
	public $ss_time;
	public $ss_quota_mc;
	public $ss_quota_seminar;
	public $ss_quota_group;
	public $ss_datetime;
	public $last_insert_id;
	public $rank_ps_id;
	public $rank_status;
	public $rank_seq;
	public $rank_ss_id;

	function __construct() {
		parent::__construct();
	}

	function insert_person(){
		$sql = "INSERT INTO `sms_rank`(`rank_ps_id`, `rank_seq`, `rank_status`, `rank_ss_id`) VALUES (?,?,?,?)";
		$query = $this->db_SMS->query($sql, array($this->rank_ps_id,$this->rank_seq,$this->rank_status,$this->rank_ss_id));	
		return $query;
	}
	
	function update_d($ps_id,$seq) {
		// if there is no primary key, please remove WHERE clause.
		$sql = "UPDATE ".$this->db_sms.".".$this->config->item("prefix_db")."person
				SET	ps_seq = '".$seq."'
				WHERE ps_id = '".$ps_id."' ";
		$this->db_SMS->query($sql);
	}

	function update_session($ps_id,$ss) {
		// if there is no primary key, please remove WHERE clause.
		$sql = "UPDATE ".$this->db_sms.".".$this->config->item("prefix_db")."person
				SET	ps_ss_id = '".$ss."'
				WHERE ps_id = '".$ps_id."' ";
		$this->db_SMS->query($sql);
	}

	function update_seq($ps_id,$seq) {
		// if there is no primary key, please remove WHERE clause.
		$sql = "UPDATE ".$this->db_sms.".".$this->config->item("prefix_db")."rank
				SET	rank_seq = '".$seq."'
				WHERE rank_ps_id = '".$ps_id."' ";
		$this->db_SMS->query($sql);
	}

	/*
	 * You have to assign primary key value before call this function.
	 */
	function get_by_key($withSetAttributeValue=FALSE) {
		$sql = "SELECT *
				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."session_group
				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."session
				ON ss_id = sg_ss_id
				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."group
				ON gp_id = sg_gp_id
				WHERE ss_id=? AND sg_gp_id=?";
		$query = $this->db_SMS->query($sql, array($this->ss_id, $this->sg_gp_id));
		if ( $withSetAttributeValue ) {
			$this->row2attribute( $query->row() );
		} else {
			return $query ;
		}
	}

	function delete_person($ps_gp) {
		// if there is no primary key, please remove WHERE clause.
		$sql = "UPDATE ".$this->db_sms.".".$this->config->item("prefix_db")."person
				SET	ps_seq = 0
				WHERE ps_id = '".$ps_gp."' ";
		$this->db_SMS->query($sql, array($this->ps_seq));
	}

	function delete_seq($ps_gp) {
		// if there is no primary key, please remove WHERE clause.
		$sql = "UPDATE ".$this->db_sms.".".$this->config->item("prefix_db")."rank
				SET	rank_status = 'C'
				WHERE rank_ps_id = '".$ps_gp."' ";
		$this->db_SMS->query($sql, array($this->ps_seq));
	}

	function postpone_seq($ps_gp) {
		// if there is no primary key, please remove WHERE clause.
		$sql = "UPDATE ".$this->db_sms.".".$this->config->item("prefix_db")."rank
				SET	rank_status = 'P'
				WHERE rank_ps_id = '".$ps_gp."' ";
		$this->db_SMS->query($sql, array($this->ps_seq));
	}

}	 //=== end class Da_sms_session
?>
