<?php
/*
* Da_import_student
* Import student 
* @author Ungkrit ,Siwakorn ,Wachiraporn
* @Create Date 2559-09-25
* @Update Date 2562-02-15
*/
include_once("Sms_model.php");

class Da_sms_person extends Sms_model {

	// PK is ps_id, ps_st_id, ps_fw_id, ps_gp_id

	public $ps_id;
	public $ps_person_id;
	public $ps_code;
	public $ps_name;
	public $ps_time;
	public $ps_seq;
	public $ps_st_id;
	public $ps_fw_id;
	public $ps_gp_id;
	public $ps_year;
	public $ps_grade;
	public $ps_status;
	public $ps_ref;
	public $ps_datetime;

	public $ps_thm_id;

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
	* insert data student
	* @input person
	* @output -
	* @author Siwakorn ,Wachiraporn
	* @Create Date 2560-09-05
	* @Update Date 2562-02-15
	*/
	function insert() {
		// if there is no auto_increment field, please remove it
		$sql = "INSERT INTO ".$this->db_sms.".".$this->config->item("prefix_db")."person (ps_id, ps_person_id, ps_code, ps_name, ps_time, ps_seq, ps_st_id, ps_fw_id, ps_gp_id,ps_year, ps_grade, ps_status, ps_ref)
				VALUES(?, ?, ?, ?, ?, ?, ?,?, ?, ?, ?, ?, ?)";
		$this->db_SMS->query($sql, array($this->ps_id, $this->ps_person_id, $this->ps_code, $this->ps_name, $this->ps_time, $this->ps_seq, $this->ps_st_id, $this->ps_fw_id, $this->ps_gp_id,$this->ps_year ,$this->ps_grade, $this->ps_status, $this->ps_ref));
		$this->last_insert_id = $this->db_SMS->insert_id();
	}// end  insert

	/* 
	* update
	* update data student
	* @input ps_thm_id
	* @output -
	* @author Siwakorn ,Wachiraporn
	* @Create Date 2560-09-05
	* @Update Date 2562-02-15
	*/
	function update() {
		// if there is no primary key, please remove WHERE clause.
		$sql = "UPDATE ".$this->db_sms.".".$this->config->item("prefix_db")."person
				SET	ps_thm_id=?
				WHERE ps_id=?";
		$this->db_SMS->query($sql, array($this->ps_thm_id, $this->ps_id));
		//echo $this->db_SMS->last_query();die;
	}// end update

	/* 
	* delete
	* delete data student
	* @input ps_id
	* @output -
	* @author Siwakorn ,Wachiraporn
	* @Create Date 2560-09-05
	* @Update Date 2562-02-15
	*/
	function delete() {
		// if there is no primary key, please remove WHERE clause.
		$sql = "DELETE FROM ".$this->db_sms.".".$this->config->item("prefix_db")."person
				WHERE ps_id=?";
		$this->db_SMS->query($sql, array($this->ps_id));
	}// end  delete

	/* 
	* get_by_key
	* select data to data student
	* @input -
	* @output data id from database
	* @author Siwakorn ,Wachiraporn
	* @Create Date 2560-09-05
	* @Update Date 2562-02-15
	*/ 
	function get_by_key($withSetAttributeValue=FALSE) {
		$sql = "SELECT *
				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."person
				WHERE ps_id=?";
		$query = $this->db_SMS->query($sql, array($this->ps_id));
		if ( $withSetAttributeValue ) {
			$this->row2attribute( $query->row() );
		} //if check
		else {
			return $query ;
		}//else
	}// end  get_by_key


}	 //=== end class Da_sms_person
?>
