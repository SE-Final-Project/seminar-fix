<?php
/*
* Da_section_all
* Base Data of seminar section all
* @author	Wanichaya
* @Create Date 2562-02-17
*/
?>
<?php

include_once("Amis_model.php");

class Da_section_all extends Amis_model {		

	
	public $sa_id;
	public $sa_seq;
	public $sa_topic;
	public $sa_explains;
	public $sa_weight;
	public $sa_af_id;

	public $last_insert_id;

	function __construct() {
		parent::__construct();
	}
	
	/*
	* insert
	* Update section all
	* @input	-
	* @output	Show section all
	* @author	Wanichaya
	* @Create Date 2562-02-17
	*/
	function insert() {
		// if there is no auto_increment field, please remove it
		$sql = "INSERT INTO ".$this->amis_db.".amis_section_all (sa_id,sa_seq,sa_topic,sa_explains,sa_weight,sa_af_id)
				VALUES(?, ?, ?, ?, ?, ?)";
		$this->db->query($sql, array($this->sa_id, $this->sa_seq, $this->sa_topic, $this->sa_explains, $this->sa_weight, $this->sa_af_id));
		$this->last_insert_id = $this->db->insert_id();
	}
	
	/*
	* update
	* Update data section all
	* @input	Data section all form view
	* @output	-
	* @author	Wanichaya
	* @Create Date 2562-02-17
	*/
	function update() {
		// if there is no primary key, please remove WHERE clause.
		$sql = "UPDATE ".$this->amis_db.".amis_section_all  
				SET	sa_seq=?, sa_topic=?, sa_explains=?, sa_weight=? WHERE sa_id=?";	
		$this->db->query($sql, array($this->sa_seq, $this->sa_topic, $this->sa_explains, $this->sa_weight, $this->sa_id));	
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
		$sql = "DELETE FROM ".$this->amis_db.".amis_section_all 
				WHERE sa_id=?";
		$this->db->query($sql, array($this->sa_id));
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
				FROM ".$this->amis_db.".amis_section_all  
				WHERE sa_id=?";
		$query = $this->db->query($sql, array($this->sa_id));
		return $query ;
		
	}
	
}	 
?>