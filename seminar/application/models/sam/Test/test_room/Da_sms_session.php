<?php

include_once("Sms_model.php");

/*
* Da_sms_session
* Base Data of Seminar_session
* @author Palapol Hinsui
* @Create Date 2560-09-17
*/
class Da_sms_session extends Sms_model {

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
	public $sg_id;
	public $last_insert_id;
	function __construct() {
		parent::__construct();
	}

	// insert
	// 	insert data Seminar 
	// 	input : data seminar year , date , name teacher
	// 	output : -
	// 	author : Palapol Hinsui
	// 	date : 17/09/2560
	function insert() {
		// if there is no auto_increment field, please remove it
		$sql = "INSERT INTO ".$this->db_sms.".".$this->config->item("prefix_db")."session (ss_id, ss_date, ss_year,   ss_datetime)
				VALUES(?, ?, ?, ?)";	
		$this->db_SMS->query($sql, array($this->ss_id, $this->ss_date, $this->ss_year,$this->ss_datetime));
		$this->last_insert_id = $this->db_SMS->insert_id();
	}

	// insert_person
	// 	insert data person seminar 
	// 	input : data seminar person
	// 	output : -
	// 	author : Palapol Hinsui
	// 	date : 17/09/2560
	function insert_person($val,$value){
		$sql = "UPDATE ".$this->db_sms.".".$this->config->item("prefix_db")."person
				SET	ps_ss_id = '".$val."'
				WHERE ps_id = '".$value."' ";
		$this->db_SMS->query($sql, array($this->ps_gp_id));
	}

	// inserts
	// 	insert data to database sesion_group 
	// 	input : data id database session group
	// 	output : -
	// 	author : Palapol Hinsui
	// 	date : 17/09/2560
	function inserts() {
		$sql = "INSERT INTO ".$this->db_sms.".".$this->config->item("prefix_db")."session_group (sg_gp_id, sg_ss_id)
				VALUES(?, ?)";
		$this->db_SMS->query($sql, array($this->sg_gp_id, $this->sg_ss_id));
	}

	// update
	// 	update data to database sesion
	// 	input : data date , datetime
	// 	output : -
	// 	author : Palapol Hinsui
	// 	date : 17/09/2560
	function update() {
		// if there is no primary key, please remove WHERE clause.
		$sql = "UPDATE ".$this->db_sms.".".$this->config->item("prefix_db")."session
				SET	ss_date=?, ss_datetime=?
				WHERE ss_id=?";
		$this->db_SMS->query($sql, array($this->ss_date, $this->ss_datetime, $this->ss_id));
	}

	// del_ps
	// 	delete data to database sesion_group 
	// 	input : data id person from database session
	// 	output : -
	// 	author : Palapol Hinsui
	// 	date : 17/09/2560
	function del_ps(){
		$sql = "UPDATE ".$this->db_sms.".".$this->config->item("prefix_db")."person
				SET	ps_ss_id = 0
				WHERE ps_ss_id = ? ";
		$this->db_SMS->query($sql, array($this->ps_ss_id));
	}
	
	// delete_ss
	// 	delete data to database sesion_group 
	// 	input : data id sg_id from database session group
	// 	output : -
	// 	author : Palapol Hinsui
	// 	date : 17/09/2560
	function delete_ss() {
		// if there is no primary key, please remove WHERE clause.
		$sql = "DELETE FROM ".$this->db_sms.".".$this->config->item("prefix_db")."session_group
				WHERE sg_id=? ";
		$this->db_SMS->query($sql, array($this->sg_id));
	}
	
	// delete
	// 	delete data to database sesion
	// 	input : data id sg_id from database session
	// 	output : -
	// 	author : Palapol Hinsui
	// 	date : 17/09/2560
	function delete() {
		// if there is no primary key, please remove WHERE clause.
		$sql = "DELETE FROM ".$this->db_sms.".".$this->config->item("prefix_db")."session
				WHERE ss_id=?";
		$this->db_SMS->query($sql, array($this->ss_id));
	}
	// delete_mc
	// 	delete data to database sms_mc
	// 	input : data id ss_id from database session
	// 	output : -
	// 	author : Palapol Hinsui
	// 	date : 17/09/2560
	function delete_pp($ch_ss) {
		// if there is no primary key, please remove WHERE clause.
		$sql = "DELETE FROM ".$this->db_sms.".".$this->config->item("prefix_db")."postpone
				WHERE pp_ss_id = '".$ch_ss."'";
		$this->db_SMS->query($sql);
	}
	// delete_mc
	// 	delete data to database sms_mc
	// 	input : data id ss_id from database session
	// 	output : -
	// 	author : Palapol Hinsui
	// 	date : 17/09/2560
	function delete_mc($ch_ss) {
		// if there is no primary key, please remove WHERE clause.
		$sql = "DELETE FROM ".$this->db_sms.".".$this->config->item("prefix_db")."mc
				WHERE mc_ss_id = '".$ch_ss."'";
		$this->db_SMS->query($sql);
	}
	// update_group
	// 	update data to database sesion_group only group
	// 	input : data id sg_gp_id,sg_id from database session_group
	// 	output : -
	// 	author : Palapol Hinsui
	// 	date : 17/09/2560
	function update_group(){
		$sql = "UPDATE ".$this->db_sms.".".$this->config->item("prefix_db")."session_group
				SET	sg_gp_id=?
				WHERE sg_id=?";
		$this->db_SMS->query($sql, array($this->sg_gp_id, $this->sg_id));
	}

	// update_session
	// 	update data to database sesion_group only date
	// 	input : data id sg_ss_id,sg_id from database session_group
	// 	output : -
	// 	author : Palapol Hinsui
	// 	date : 17/09/2560
	function update_session(){
		$sql = "UPDATE ".$this->db_sms.".".$this->config->item("prefix_db")."session_group
				SET	sg_ss_id=?
				WHERE sg_id=?";
		$this->db_SMS->query($sql, array($this->sg_ss_id, $this->sg_id));
	}
	/*
	 * You have to assign primary key value before call this function.

	 */

	// get_by_key
	// 	Select data id from database 
	// 	input : -
	// 	output : data id form database
	// 	author : Palapol Hinsui
	// 	date : 17/09/2560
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

}	 //=== end class Da_sms_session
?>
