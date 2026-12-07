<?php
/*
* Da_section_modeltype
* Base Data of section modeltype
* @author	Wanichaya
* @Create Date 2562-02-17
*/
?>
<?php

include_once("Amis_model.php");

class Da_Section_modeltype extends Amis_model {		
	
	public $smdt_id;
	public $smdt_sa_id;
	public $smdt_mdt_id;
	public $smdt_seq;
	public $smdt_formation;
	public $smdt_md_id;
	public $smdt_rb_id;
	public $smdt_ss_id;
	public $smdt_af_id;

	public $last_insert_id;

	function __construct() {
		parent::__construct();
	}
	
	/*
	* insert
	* Update section modelType
	* @input	-
	* @output	Show section modelType
	* @author	Wanichaya
	* @Create Date 2562-02-17
	*/
	function insert() {
		// if there is no auto_increment field, please remove it
		$sql = "INSERT INTO ".$this->amis_db.".amis_section_modelType (smdt_id, smdt_sa_id, smdt_mdt_id, smdt_seq, smdt_formation, smdt_md_id, smdt_rb_id, smdt_ss_id, smdt_af_id)
				VALUES(?, ?, ?, ?, ?, ?, ?, ?, ?)";
		$this->db->query($sql, array($this->smdt_id, $this->smdt_sa_id, $this->smdt_mdt_id, $this->smdt_seq, $this->smdt_formation, $this->smdt_md_id, $this->smdt_rb_id, $this->smdt_ss_id, $this->smdt_af_id));
		$this->last_insert_id = $this->db->insert_id();
	}
	
	/*
	* update
	* Update data section modelType 
	* @input	Data section modelType form view
	* @output	-
	* @author	Wanichaya
	* @Create Date 2562-02-17
	*/
	function update() {
		// if there is no primary key, please remove WHERE clause.
		$sql = "UPDATE ".$this->amis_db.".amis_section_modelType 
				SET	smdt_sa_id=?, smdt_mdt_id=?, smdt_seq=?, smdt_formation=?, smdt_md_id=?, smdt_rb_id=?, smdt_ss_id=? 
				WHERE smdt_id=?";	
		$this->db->query($sql, array($this->smdt_sa_id, $this->smdt_mdt_id, $this->smdt_seq, $this->smdt_formation, $this->smdt_md_id, $this->smdt_rb_id, $this->smdt_ss_id, $this->smdt_id));	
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
		$sql = "DELETE FROM ".$this->amis_db.".amis_section_modelType
				WHERE smdt_id=?";
		$this->db->query($sql, array($this->smdt_id));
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
		$sql = "SELECT * FROM ".$this->amis_db.".amis_section_modelType 
				INNER JOIN ".$this->amis_db.".amis_model_type ON mdt_id = smdt_mdt_id 
				WHERE smdt_id=?";
		$query = $this->db->query($sql, array($this->smdt_id));
		if ( $withSetAttributeValue ) {
			$this->row2attribute( $query->row() );
		} else {
			return $query ;
		}
	}
	
}	 //=== end class Da_amis_section_modeltype
?>