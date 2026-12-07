<?php

include_once("Amis_model.php");

class Da_model_type extends Amis_model {		
	
	// PK is MRQ_ID
	
	public $mdt_id;
	public $mdt_name;
	public $mdt_name_eng;
	public $mdt_config;

	
	public $last_insert_id;

	function __construct() {
		parent::__construct();
	}
	
	function insert() {
		// if there is no auto_increment field, please remove it
		$sql = "INSERT INTO ".$this->amis_db.".amis_model_type (mdt_id, mdt_name, mdt_name_eng, mdt_config)
				VALUES(?, ?, ?, ?)";
		$this->db->query($sql, array($this->mdt_id, $this->mdt_name, $this->mdt_name_eng, $this->mdt_config));
		$this->last_insert_id = $this->db->insert_id();
	}
	
	
	
	function update() {
		//echo "sdsadsadas";
		// if there is no primary key, please remove WHERE clause.
		$sql = "UPDATE ".$this->amis_db.".amis_model_type
				SET	mdt_name=?, mdt_name_eng=? , mdt_config=?
				WHERE mdt_id=?";	
		
		$this->db->query($sql, array($this->mdt_name, $this->mdt_name_eng, $this->mdt_config, $this->mdt_id));	
	}
	
	function delete() {
		// if there is no primary key, please remove WHERE clause.
		$sql = "DELETE FROM ".$this->amis_db.".amis_model_type
				WHERE mdt_id=?";
		$this->db->query($sql, array($this->mdt_id));
	}
	
	/*
	 * You have to assign primary key value before call this function.
	 */
	function get_by_key($withSetAttributeValue=FALSE) {	
		$sql = "SELECT * 
				FROM ".$this->amis_db.".amis_model_type
				WHERE mdt_id=?";
		$query = $this->db->query($sql, array($this->mdt_id));
		if ( $withSetAttributeValue ) {
			$this->row2attribute( $query->row() );
		} else {
			return $query ;
		}
	}
	
}	 //=== end class Da_gen_modelrq
?>