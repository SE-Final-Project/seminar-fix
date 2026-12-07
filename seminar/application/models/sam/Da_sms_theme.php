<?php

include_once("Sms_model.php");

/*
* Da_sms_theme
* Base data of theme in seminar 
* @author Chatchai Nak-orn , Wachiraporn
* @Create Date 2560-10-18
* @Update Date 2562-01-16
*/
 
class Da_sms_theme extends Sms_model {

	// PK is thm_id

	public $thm_id;
	public $thm_title;
	public $thm_year;
	public $thm_active;
	public $thm_datetime;
	public $thm_name;
	public $last_insert_id;

	/*
	* __construct
	* Can use various methods of the parent class
	* @input -
	* @output -
	* @author Wachiraporn
	* @Update Date 2562-01-16
	*/
	function __construct() {
		parent::__construct();
	}//end __construct
	
	/* 
	* insert
	* insert data theme
	* @input thm_title, thm_year
	* @output -
	* @author chatchai nak-orn ,Wachiraporn
	* @Create Date 2560-09-18
	* @Update Date 2562-01-16
	*/
	function insert() {
		// if there is no auto_increment field, please remove it
		$sql = "INSERT INTO ".$this->db_sms.".".$this->config->item("prefix_db")."theme (thm_title, thm_year, thm_active)
				VALUES(?, ?,'N')";
		$this->db_SMS->query($sql, array($this->thm_title, $this->thm_year));
		$this->last_insert_id = $this->db_SMS->insert_id();
	}//end insert

	/* 
	* update
	* update data to data theme
	* @input thm_title
	* @output -
	* @author chatchai nak-orn ,Wachiraporn
	* @Create Date 2560-09-18
	* @Update Date 2562-01-16
	*/
	function update() {
		// if there is no primary key, please remove WHERE clause.
		$sql = "UPDATE ".$this->db_sms.".".$this->config->item("prefix_db")."theme
				SET	thm_title=?, thm_year=?,  thm_datetime=? , thm_active=?
				WHERE thm_id=?";	
		$this->db_SMS->query($sql, array($this->thm_title, $this->thm_year,  $this->thm_datetime, $this->thm_active, $this->thm_id ));
	}//end update


	/* 
	* delete
	* delete data to data theme
	* @input thm_title, thm_year
	* @output -
	* @author chatchai nak-orn ,Wachiraporn
	* @Create Date 2560-09-18
	* @Update Date 2562-01-16
	*/
	function delete() {
		//if there is no primary key, please remove WHERE clause.
		$sql = "DELETE FROM ".$this->db_sms.".".$this->config->item("prefix_db")."theme
				WHERE thm_id=?";
		$this->db_SMS->query($sql, array($this->thm_id));
	}//end delete

	/* 
	* get_by_key
	* select data to data theme
	* @input -
	* @output data id from database
	* @author chatchai nak-orn ,Wachiraporn
	* @Create Date 2560-09-18
	* @Update Date 2562-01-16
	*/ 
	function get_by_key($withSetAttributeValue=FALSE) {
		$sql = "SELECT *
				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."theme
				WHERE thm_id=?";
		$query = $this->db_SMS->query($sql, array($this->thm_id));
		if ( $withSetAttributeValue ) {
			$this->row2attribute( $query->row() );
		} else {
			return $query ;
		}
	}//end get_by_key

	/* 
	* get_theme
	* show data theme
	* @input -
	* @output data thm_title from database
	* @author chatchai nak-orn ,Wachiraporn
	* @Create Date 2560-09-18
	* @Update Date 2562-01-16
	*/	
		// function get_theme(){
		// 	$sql =" SELECT * FROM
		// 			".$this->db_sms.".".$this->config->item("prefix_db")."theme
		// 			WHERE thm_year= ? AND thm_title = ? ";
		// 	$query = $this->db_SMS->query($sql, array($this->thm_year, $this->thm_title));
		// 		return $query;
		// }//end get_theme

}	 //=== end class Da_sms_theme
?>
