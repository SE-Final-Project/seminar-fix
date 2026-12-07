<?php
/*
* Da_ami2sr_defind_period
* Base Data of seminar assess form
* @author	Wanichaya
* @Create Date 2562-02-17
*/
?>
<?php

include_once("Amis_model.php");

class Da_assess_form extends Amis_model {		

	
	public $af_id;
	public $af_name;
	public $af_topic;
	public $af_detail;
	public $af_explains;
	public $af_date;
	public $af_confirm;
	public $af_show;
	public $af_ts_id;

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
		$sql = "INSERT INTO ".$this->amis_db.".amis_assess_form (af_id,af_name,af_topic,af_detail,af_explains,af_date,af_confirm,af_show,af_ts_id)
				VALUES(?, ?, ?, ?, ?, ?, ?, ?, ?)";
		$this->db->query($sql, array($this->af_id, $this->af_name, $this->af_topic, $this->af_detail, $this->af_explains, $this->af_date, $this->af_confirm, $this->af_show, $this->af_ts_id));
		$this->last_insert_id = $this->db->insert_id();
	}
	
	/*
	* update
	* Update data assess form
	* @input	Data assess form form view
	* @output	-
	* @author	Wanichaya
	* @Create Date 2562-02-17
	*/
	function update() {
		// if there is no primary key, please remove WHERE clause.
		$sql = "UPDATE ".$this->amis_db.".amis_assess_form  
				SET	af_name=?,af_topic=?,af_detail=?,af_explains=?,af_date=?,af_confirm=?,af_show=?,af_ts_id=?  WHERE af_id=?";	
		$this->db->query($sql, array($this->af_name, $this->af_topic, $this->af_detail, $this->af_explains, $this->af_date, $this->af_confirm,$this->af_show, $this->af_ts_id, $this->af_id));	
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
		$sql = "DELETE FROM ".$this->amis_db.".amis_assess_form 
				WHERE af_id=?";
		$this->db->query($sql, array($this->af_id));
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
	function get_by_key() {	
		$sql = "SELECT * 
				FROM ".$this->amis_db.".amis_assess_form  
				WHERE af_id=?";
		$query = $this->db->query($sql, array($this->af_id));
		return $query ;
		
	}
	
}	 
?>