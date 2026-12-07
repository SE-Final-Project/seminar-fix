<?php
/*
* Da_section_text
* Base Data of seminar section text
* @author	Wanichaya
* @Create Date 2562-02-17
*/
?>
<?php

include_once("Amis_model.php");

class Da_section_text extends Amis_model {		
	
	public $sqtmdt_id;
	public $sqtmdt_sa_id;
	public $sqtmdt_smdt_id;
	public $sqtmdt_qt_id;
	public $sqtmdt_qt_seq;
	public $sqtmdt_weight;
	public $sqtmdt_parent;
	public $sqtmdt_level;

	public $last_insert_id;

	function __construct() {
		parent::__construct();
	}
	
	/*
	* insert
	* Update section text
	* @input	-
	* @output	Show section text
	* @author	Wanichaya
	* @Create Date 2562-02-17
	*/
	function insert() {
		// if there is no auto_increment field, please remove it
		$sql = "INSERT INTO ".$this->amis_db.".amis_section_text (sqtmdt_id, sqtmdt_sa_id, sqtmdt_smdt_id, sqtmdt_qt_id, sqtmdt_qt_seq, sqtmdt_weight, sqtmdt_parent, sqtmdt_level)
				VALUES(?, ?, ?, ?, ?, ?, ?, ?)";
		$this->db->query($sql, array($this->sqtmdt_id, $this->sqtmdt_sa_id, $this->sqtmdt_smdt_id, $this->sqtmdt_qt_id, $this->sqtmdt_qt_seq, $this->sqtmdt_weight, $this->sqtmdt_parent, $this->sqtmdt_level));
		$this->last_insert_id = $this->db->insert_id();
	}
	
	/*function update() {
		// if there is no primary key, please remove WHERE clause.
		$sql = "UPDATE ".$this->amis_db.".amis_section_text 
				SET	sqtmdt_sa_id=?, sqtmdt_smdt_id=?, sqtmdt_qt_id=?, sqtmdt_qt_seq=?, sqtmdt_weight=?, sqtmdt_parent=?, sqtmdt_level=? 
				WHERE sqtmdt_id=?";	
		$this->db->query($sql, array($this->sqtmdt_sa_id, $this->sqtmdt_smdt_id, $this->sqtmdt_qt_id, $this->sqtmdt_qt_seq, $this->sqtmdt_weight, $this->sqtmdt_parent, $this->sqtmdt_level, $this->sqtmdt_id));	
	}*/
	
	/*
	* update
	* Update data section text
	* @input	Data section text form view
	* @output	-
	* @author	Wanichaya
	* @Create Date 2562-02-17
	*/
	function update() {
		// if there is no primary key, please remove WHERE clause.
		$sql = "UPDATE ".$this->amis_db.".amis_section_text 
				SET	sqtmdt_sa_id=?, sqtmdt_smdt_id=?, sqtmdt_qt_id=?, sqtmdt_qt_seq=?, sqtmdt_weight=?, sqtmdt_level=? 
				WHERE sqtmdt_id=?";	
		$this->db->query($sql, array($this->sqtmdt_sa_id, $this->sqtmdt_smdt_id, $this->sqtmdt_qt_id, $this->sqtmdt_qt_seq, $this->sqtmdt_weight, $this->sqtmdt_level, $this->sqtmdt_id));	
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
		$sql = "DELETE FROM ".$this->amis_db.".amis_section_text
				WHERE sqtmdt_id=?";
		$this->db->query($sql, array($this->sqtmdt_id));
	}
	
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
				FROM ".$this->amis_db.".amis_section_text 
				WHERE sqtmdt_id=?";
		$query = $this->db->query($sql, array($this->sqtmdt_id));
		if ( $withSetAttributeValue ) {
			$this->row2attribute( $query->row() );
		} else {
			return $query ;
		}
	}
	
}
?>