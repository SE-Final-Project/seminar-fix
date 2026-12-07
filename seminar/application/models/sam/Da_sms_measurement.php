<?php
/*
* Da_sms_criteria
* Base data of criteria in seminar 
* @author Siwakorn ,Wachiraporn
* @Create Date 2560-09-05
* @Update Date 2562-02-15
*/
include_once("Sms_model.php");

class Da_sms_measurement extends Sms_model {

	// PK is mea_id

	public $mea_id;
	public $mea_title;
	public $mea_maxpoint;
	public $mea_percent;
	public $mea_year;
	public $mea_datetime;
	public $last_insert_id;

	/*
	* __construct
	* Can use various methods of the parent class
	* @input -
	* @output -
	* @author Wachiraporn
	* @Update Date 2562-02-15
	*/
	function __construct() {
		parent::__construct();
	}// end __construct

	/* 
	* insert
	* insert data criteria
	* @input mea_id, mea_title, mea_maxpoint, mea_percent, mea_year
	* @output -
	* @author Siwakorn ,Wachiraporn
	* @Create Date 2560-09-05
	* @Update Date 2562-02-15
	*/
	function insert() {
		// if there is no auto_increment field, please remove it
		//$sql = "INSERT INTO ".$this->db_sms.".".$this->config->item("prefix_db")."measurement (mea_id, mea_title, mea_maxpoint, mea_percent, mea_year, mea_datetime)
				//VALUES(?, ?, ?, ?, ?, ?)";
		$sql = "INSERT INTO ".$this->db_sms.".".$this->config->item("prefix_db")."measurement (mea_id, mea_title, mea_maxpoint, mea_percent, mea_year)
				VALUES(?, ?, ?, ?, ?)";
		//$this->db_SMS->query($sql, array($this->mea_id, $this->mea_title,$this->mea_maxpoint, $this->mea_percent, $this->mea_year, $this->mea_datetime));
		$this->db_SMS->query($sql, array($this->mea_id, $this->mea_title,$this->mea_maxpoint, $this->mea_percent, $this->mea_year));
		$this->last_insert_id = $this->db_SMS->insert_id();
	}// end insert

	/* 
	* update
	* update data to data criteria
	* @input mea_title, mea_maxpoint, mea_percent, mea_year
	* @output -
	* @author Siwakorn ,Wachiraporn
	* @Create Date 2560-09-05
	* @Update Date 2562-02-15
	*/
	function update() {
		// if there is no primary key, please remove WHERE clause.
		/*$sql = "UPDATE ".$this->db_sms.".".$this->config->item("prefix_db")."measurement
				SET	mea_title=?, mea_maxpoint=?, mea_percent=?, mea_year=?, mea_datetime=?
				WHERE mea_id=?";
		$this->db_SMS->query($sql, array($this->mea_title, $this->mea_maxpoint, $this->mea_percent, $this->mea_year, $this->mea_datetime, $this->mea_id));*/
		$sql = "UPDATE ".$this->db_sms.".".$this->config->item("prefix_db")."measurement
				SET	mea_title=?, mea_maxpoint=?, mea_percent=?, mea_year=?
				WHERE mea_id=?";
		$this->db_SMS->query($sql, array($this->mea_title, $this->mea_maxpoint, $this->mea_percent, $this->mea_year,$this->mea_id));
	}// end update

	/* 
	* delete
	* delete data to data criteria
	* @input mea_id, mea_title, mea_maxpoint, mea_percent, mea_year
	* @output -
	* @author Siwakorn ,Wachiraporn
	* @Create Date 2560-09-05
	* @Update Date 2562-02-15
	*/
	function delete() {
		// if there is no primary key, please remove WHERE clause.
		$sql = "DELETE FROM ".$this->db_sms.".".$this->config->item("prefix_db")."measurement
				WHERE mea_id=?";
		$this->db_SMS->query($sql, array($this->mea_id));
	}// end delete

	/* 
	* get_by_key
	* select data to data criteria
	* @input -
	* @output data id from database
	* @author Siwakorn ,Wachiraporn
	* @Create Date 2560-09-05
	* @Update Date 2562-02-15
	*/ 
	function get_by_key($withSetAttributeValue=FALSE) {
		$sql = "SELECT *
				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."measurement
				WHERE mea_id=?";
		$query = $this->db_SMS->query($sql, array($this->mea_id));
		if ( $withSetAttributeValue ) {
			$this->row2attribute( $query->row() );
		} else {
			return $query ;
		}
	}// end get_by_key


}	 //=== end class Da_sms_measurement
?>
