<?php

include_once("Sms_model.php");

/*
* Da_sms_session
* Base Data of Seminar_session
* @author Palapol Hinsui, Chanyapat Arponhirun
* @Create Date 2560-09-17
* @Update  Date 2566-05-24
*/

class Da_sms_session extends Sms_model
{
	public $ss_id;
	public $sg_gp_id;
	public $sg_ss_id;
	public $ss_pre_num;
	public $ss_mc_num_fh;
	public $ss_mc_num_sh;
	public $ss_date;
	public $ss_year;
	public $ss_time;
	public $ss_quota_mc;
	public $ss_quota_seminar;
	public $ss_quota_group;
	public $ss_datetime;
	public $sg_id;
	public $last_insert_id;
	function __construct()
	{
		parent::__construct();
	}

	/*
	* insert
	* insert data Seminar 
	* @input 	data seminar year , date , name teacher
	* @output 	-
	* @author 	Palapol Hinsui, Kanthamanee Waenvised
	* @Create Date 	2560-09-17
	* @Update 	2562-01-18
	*/
	function insert()
	{
		$sql = "INSERT INTO " . $this->db_sms . "." . $this->config->item("prefix_db") . "session (ss_id, ss_date, ss_pre_num, ss_mc_num_fh, ss_mc_num_sh, ss_year, ss_datetime)
				VALUES(?, ?, ?, ?, ?, ?, ?)";
		$this->db_SMS->query($sql, array($this->ss_id, $this->ss_date, $this->ss_pre_num, $this->ss_mc_num_fh, $this->ss_mc_num_sh, $this->ss_year, $this->ss_datetime));
		$this->last_insert_id = $this->db_SMS->insert_id();
	}

	/*
	* update
	* update data to database sesion
	* @input 	data date , datetime
	* @output 	-
	* @author 	Palapol Hinsui, Kanthamanee Waenvised
	* @Create Date 	2560-09-17
	* @Update 	2562-01-18
	*/
	function update()
	{
		$sql = "UPDATE " . $this->db_sms . "." . $this->config->item("prefix_db") . "session
				SET	ss_date=?, ss_datetime=?, ss_pre_num=?, ss_mc_num_fh=?, ss_mc_num_sh=?
				WHERE ss_id=?";
		$this->db_SMS->query($sql, array($this->ss_date, $this->ss_datetime, $this->ss_pre_num, $this->ss_mc_num_fh, $this->ss_mc_num_sh, $this->ss_id));
	}

	/*
	* delete
	* delete data to database sesion
	* @input 	data id sg_id from database session
	* @output 	-
	* @author 	Palapol Hinsui, Kanthamanee Waenvised
	* @Create Date 	2560-09-17
	* @Update 	2562-01-18
	*/
	function delete()
	{
		$sql = "DELETE FROM " . $this->db_sms . "." . $this->config->item("prefix_db") . "session
				WHERE ss_id=?";
		$this->db_SMS->query($sql, array($this->ss_id));
	}

	/*
	* get_by_key
	* Select data id from database 
	* @input 	-
	* @output 	data id form database
	* @author 	Palapol Hinsui, Kanthamanee Waenvised
	* @Create Date 	2560-09-17
	* @Update 	2562-01-18
	*/
	function get_by_key($withSetAttributeValue = FALSE)
	{
		$sql = "SELECT *
				FROM " . $this->db_sms . "." . $this->config->item("prefix_db") . "session_group
				LEFT JOIN " . $this->db_sms . "." . $this->config->item("prefix_db") . "session
				ON ss_id = sg_ss_id
				LEFT JOIN " . $this->db_sms . "." . $this->config->item("prefix_db") . "group
				ON gp_id = sg_gp_id
				WHERE ss_id=? AND sg_gp_id=?";
		$query = $this->db_SMS->query($sql, array($this->ss_id, $this->sg_gp_id));
		if ($withSetAttributeValue) {
			$this->row2attribute($query->row());
		} else {
			return $query;
		}
	}
}	 //=== end class Da_sms_session
