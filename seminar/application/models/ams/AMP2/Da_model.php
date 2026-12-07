<?php
/*
* Da_model
* insert update and delete
* @author Pimsiri Tiposod
* @Create Date 2560-11-21
*/
include_once("Amis_model.php");

class Da_model extends Amis_model {

	// PK is md_id

	public $md_id;
	public $md_name;
	public $md_question_header;
	public $md_rubric_header;

	public $last_insert_id;

	function __construct() {
		parent::__construct();
	}
 /*
* getAll
* if there is no auto_increment field, please remove it.
* @input -
* @output -
* @author Pimsiri Tiposod
* @Create Date 2560-11-21
*/
	function insert() {
		// if there is no auto_increment field, please remove it.
		$sql = "INSERT INTO ".$this->amis_db.".amis_model (md_id, md_name, md_question_header, md_rubric_header)
				VALUES(?, ?, ?, ?)";
		$this->db->query($sql, array($this->md_id, $this->md_name, $this->md_question_header, $this->md_rubric_header));
		$this->last_insert_id = $this->db->insert_id();
	}
 /*
* update
* if there is no primary key, please remove WHERE clause.
* @input -
* @output -
* @author Pimsiri Tiposod
* @Create Date 2560-11-21
*/
	function update() {
		// if there is no primary key, please remove WHERE clause.
		$sql = "UPDATE ".$this->amis_db.".amis_model
				SET	md_name=?, md_question_header=?, md_rubric_header=?
				WHERE md_id=?";
		$this->db->query($sql, array($this->md_name, $this->md_question_header, $this->md_rubric_header, $this->md_id));
	}
 /*
* delete
* if there is no primary key, please remove WHERE clause.
* @input -
* @output -
* @author Pimsiri Tiposod
* @Create Date 2560-11-21
*/
	function delete() {
		// if there is no primary key, please remove WHERE clause.
		$sql = "DELETE FROM ".$this->amis_db.".amis_model
				WHERE md_id=?";
		$this->db->query($sql, array($this->md_id));
	}
 /*
* get_by_key
* assign primary key value before call this function.
* @input -
* @output -
* @author Pimsiri Tiposod
* @Create Date 2560-11-21
*/
	function get_by_key($withSetAttributeValue=FALSE) {
		$sql = "SELECT *
				FROM ".$this->amis_db.".amis_model
				WHERE md_id=?";
		$query = $this->db->query($sql, array($this->md_id));
		if ( $withSetAttributeValue ) {
			$this->row2attribute( $query->row() );
		} else {
			return $query ;
		}
	}

}	 //=== end class Da_amis_model
?>
