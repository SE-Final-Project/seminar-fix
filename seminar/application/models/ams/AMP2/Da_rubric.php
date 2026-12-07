<?php

include_once("Amis_model.php");

	/*
	*Da_rubric
	*insert, update, delete and get_by_key
	*@author Atcharaya
	*@Create Date 2562-03-5
	*/
class Da_rubric extends Amis_model {		
	
	// PK is MRQ_ID
	
	public $rb_id;
	public $rb_num;
	public $rb_name;
	public $rb_max;
	public $rb_min;

	public $last_insert_id;

	function __construct() {
		parent::__construct();
	}
	
	/*
	*insert
	*insert data
	*@input -
	*@output -
	*@author Atcharaya
	*Create date 2562-03-5
	*/
	function insert() {
		// if there is no auto_increment field, please remove it
		$sql = "INSERT INTO ".$this->amis_db.".amis_rubric (rb_id, rb_num, rb_name, rb_max, rb_min)
				VALUES(?, ?, ?, ?, ?)";
		
		$this->db->query($sql, array($this->rb_id, $this->rb_num, $this->rb_name, $this->rb_max, $this->rb_min));
		$this->last_insert_id = $this->db->insert_id();
	}
	
	
	/*
	*update
	*update data
	*@input -
	*@output -
	*@author Atcharaya
	*Create date 2562-03-5
	*/
	function update() {
		//echo "sdsadsadas";
		// if there is no primary key, please remove WHERE clause.
		$sql = "UPDATE ".$this->amis_db.".amis_rubric
				SET	rb_num=?, rb_name=?, rb_max=?, rb_min=?
				WHERE rb_id=?";	
		
		$this->db->query($sql, array($this->rb_num, $this->rb_name, $this->rb_max, $this->rb_min, $this->rb_id));
		$this->last_insert_id = $this->db->insert_id();
	}
	
	/*
	*delete
	*delete data
	*@input -
	*@output -
	*@author Atcharaya
	*Create date 2562-03-5
	*/
	function delete() {
		// if there is no primary key, please remove WHERE clause.
		$sql = "DELETE FROM ".$this->amis_db.".amis_rubric
				WHERE rb_id=?";
		$this->db->query($sql, array($this->rb_id));
	}
	
	/*
	 * You have to assign primary key value before call this function.
	 */
	
	/*
	*get_by_key
	*get_by_key data
	*@input -
	*@output -
	*@author Atcharaya
	*Create date 2562-03-5
	*/
	function get_by_key($withSetAttributeValue=FALSE) {	
		$sql = "SELECT * 
				FROM ".$this->amis_db.".amis_rubric
				WHERE rb_id=?";
		$query = $this->db->query($sql, array($this->rb_id));

		if ( $withSetAttributeValue ) {
			$this->row2attribute( $query->row() );
		} else {
			return $query ;
		}
	}
	
}	 //=== end class Da_gen_modelrq
?>