<?php

include_once("Amis_model.php");

/*
 *Da_textsection
 * Update, Insert, Delete and get_by_key
 *@author Atcharaya Sarasan
 *@date 2562-01-21
*/
class Da_textsection extends Amis_model {		

	
	public $ts_id;
	public $ts_name;
	public $last_insert_id;

	function __construct() {
		parent::__construct();
	}
	
/*
 *insert
 *insert data
 *@input 
 *@output
 *@author Atcharaya Sarasan
 *@create date 2562-01-25
*/
	function insert() {
		// if there is no auto_increment field, please remove it
		$sql = "INSERT INTO ".$this->amis_db.".amis_text_section (ts_id,ts_name)
				VALUES(?, ?)";
		$this->db->query($sql, array($this->ts_id, $this->ts_name));
		$this->last_insert_id = $this->db->insert_id();
	}
	
/*
 *update
 *update data
 *@input 
 *@output
 *@author Atcharaya Sarasan
 *@create date 2562-01-25
*/
	function update() {
		// if there is no primary key, please remove WHERE clause.
		$sql = "UPDATE ".$this->amis_db.".amis_text_section  
				SET	ts_name=? WHERE ts_id=?";	
		$this->db->query($sql, array($this->ts_name, $this->ts_id));	
	}

/*
 *delete
 *delete data
 *@input 
 *@output
 *@author Atcharaya Sarasan
 *@create date 2562-01-25
*/	
	function delete() {
		// if there is no primary key, please remove WHERE clause.
		$sql = "DELETE FROM ".$this->amis_db.".amis_text_section 
				WHERE ts_id=?";
		$this->db->query($sql, array($this->ts_id));
	}
	
	/*
	 * You have to assign primary key value before call this function.
	 */

/*
 *get_by_key
 *get by key data
 *@input 
 *@output
 *@author Atcharaya Sarasan
 *@create date 2562-01-25
*/
	function get_by_key($withSetAttributeValue=FALSE) {	
		$sql = "SELECT * 
				FROM ".$this->amis_db.".amis_text_section  
				WHERE ts_id=?";
		$query = $this->db->query($sql, array($this->ts_id));
		if ( $withSetAttributeValue ) {
			$this->row2attribute( $query->row() );
		} else {
			return $query ;
		}
	}
	
}	 
?>