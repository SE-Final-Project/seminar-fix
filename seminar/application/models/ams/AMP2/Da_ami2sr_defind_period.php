<?php
/*
* Da_ami2sr_defind_period
* Base Data of seminar person
* @author	Wanichaya
* @Create Date 2562-02-17
*/
?>
<?php

include_once("Amis_model.php");

class Da_ami2sr_defind_period extends Amis_model {

	// PK is dfp_id

	public $dfp_id;
	public $dfp_date_start;
	public $dfp_date_end;
	public $dfp_date_close;
	public $dfp_year;
	public $dfp_tm_id;
	public $dfp_flag;
	public $dfp_flag2;
	public $dfp_number;
	public $dfp_edition;
	public $dfp_date_enforce;

	public $dfp_pre_assess;
	public $dfp_af_id;
	public $dfp_tc_id;

	public $last_insert_id;

	function __construct() {
		parent::__construct();
	}

	/*
	* insert
	* Update defind period
	* @input	-
	* @output	Show defind period
	* @author	Wanichaya
	* @Create Date 2562-02-17
	*/
	function insert() {
		// if there is no auto_increment field, please remove it
		$sql = "INSERT INTO ".$this->amis_db.".ami2sr_defind_period (dfp_id, dfp_date_start, dfp_date_end, dfp_date_close, dfp_year, dfp_tm_id, dfp_flag, dfp_pre_assess, dfp_af_id, dfp_flag2 , dfp_tc_id , dfp_number , dfp_edition , dfp_date_enforce)
				VALUES(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
		$this->db->query($sql, array($this->dfp_id, $this->dfp_date_start, $this->dfp_date_end, $this->dfp_date_close, $this->dfp_year, $this->dfp_tm_id, $this->dfp_flag, $this->dfp_pre_assess, $this->dfp_af_id, $this->dfp_flag2, $this->dfp_tc_id, $this->dfp_number, $this->dfp_edition, $this->dfp_date_enforce));
		$this->last_insert_id = $this->db->insert_id();
	}

	/*
	* update
	* Update data defind period
	* @input	Data defind period form view
	* @output	-
	* @author	Wanichaya
	* @Create Date 2562-02-17
	*/
	function update() {
		// if there is no primary key, please remove WHERE clause.
		$sql = "UPDATE ".$this->amis_db.".ami2sr_defind_period
				SET	dfp_date_start=?, dfp_date_end=?, dfp_date_close=?, dfp_year=?, dfp_tm_id=?, dfp_flag=?, dfp_pre_assess=?, dfp_af_id=?,dfp_flag2=?,dfp_tc_id=?,dfp_number=?,dfp_edition=?,dfp_date_enforce=?
				WHERE dfp_id=?";
		$this->db->query($sql, array($this->dfp_date_start, $this->dfp_date_end, $this->dfp_date_close, $this->dfp_year, $this->dfp_tm_id, $this->dfp_flag, $this->dfp_pre_assess, $this->dfp_af_id, $this->dfp_id, $this->dfp_flag2, $this->dfp_tc_id, $this->dfp_number, $this->dfp_edition, $this->dfp_date_enforce));
	}
	
	/*
	* update2
	* Update data defind period2
	* @input	Data defind period form view
	* @output	-
	* @author	Wanichaya
	* @Create Date 2562-02-17
	*/
	function update2() {
		// if there is no primary key, please remove WHERE clause.
		$sql = "UPDATE ".$this->amis_db.".ami2sr_defind_period
				SET	dfp_date_close=? WHERE dfp_id=?";
		$this->db->query($sql, array($this->dfp_date_close, $this->dfp_id));
		//echo $this->db->last_query();
	}

	/*
	* delete
	* Get data delete
	* @input	-
	* @output	-
	* @author	Wanichaya
	* @Create Date 2562-02-17
	*/
	function delete() {
		// if there is no primary key, please remove WHERE clause.
		$sql = "DELETE FROM ".$this->amis_db.".ami2sr_defind_period
				WHERE dfp_id=?";
		$this->db->query($sql, array($this->dfp_id));
		//echo $this->db->last_query();
	}

	/*
	 * You have to assign primary key value before call this function.
	*/
	 
	/*
	* get_by_key
	* You have to assign primary key value before call this function.
	* @input	-
	* @output	Data table
	* @author	Wanichaya
	* @Create Date 2562-02-17
	*/
	function get_by_key($withSetAttributeValue=FALSE) {
		$sql = "SELECT *
				FROM ".$this->amis_db.".ami2sr_defind_period
				WHERE dfp_id=?";
		$query = $this->db->query($sql, array($this->dfp_id));
		if ( $withSetAttributeValue ) {
			$this->row2attribute( $query->row() );
		} else {
			return $query ;
		}
	}

}	 //=== end class Da_ami2sr_defind_period
?>
