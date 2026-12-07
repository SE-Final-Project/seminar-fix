<?php

include_once("Amis_model.php");

	/*
	*Da_rubric_detail
	*insert, update, delete and get_by_key
	*@author Atcharaya
	*@Create Date 2562-03-5
	*/
class Da_rubric_detail extends Amis_model {		
	public $rbd_id;
	public $rbd_seq;
	public $rbd_name;
	public $rbd_max;
	public $rbd_min;
	public $rbd_rb_id;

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
		$sql = "INSERT INTO ".$this->amis_db.".amis_rubric_detail (rbd_id, rbd_seq, rbd_name, rbd_max, rbd_min, rbd_rb_id)
				VALUES(?, ?, ?, ?, ?, ?)";
		$this->db->query($sql, array($this->rbd_id, $this->rbd_seq, $this->rbd_name, $this->rbd_max, $this->rbd_min, $this->rbd_rb_id));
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
		$sql = "UPDATE ".$this->amis_db.".amis_rubric_detail
				SET	rbd_seq=?, rbd_name=?, rbd_max=?, rbd_min=?, rbd_rb_id=?
				WHERE rbd_id=?";	
		
		$this->db->query($sql, array($this->rbd_seq, $this->rbd_name, $this->rbd_max, $this->rbd_min, $this->rbd_rb_id, $this->rbd_id));	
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
		$sql = "DELETE FROM ".$this->amis_db.".amis_rubric_detail
				WHERE rbd_id=?";
		$this->db->query($sql, array($this->rbd_id));
	}

	/*
	*deleteByRb
	*deleteByRb data
	*@input -
	*@output -
	*@author Atcharaya
	*Create date 2562-03-5
	*/
	function deleteByRb(){
		$sql = "DELETE FROM ".$this->amis_db.".amis_rubric_detail
				WHERE rbd_rb_id=?";
		$this->db->query($sql, array($this->rbd_rb_id));
	}

	/*
	*get_by_key
	*get_by_key data
	*@input -
	*@output -
	*@author Atcharaya
	*Create date 2562-03-5
	*/
	function get_by_key() {	
		$sql = "SELECT * 
				FROM ".$this->amis_db.".amis_rubric_detail
				WHERE rbd_id=?";
		$query = $this->db->query($sql, array($this->rbd_id));
			return $query ;
	}
	
}	 //=== end class Da_gen_modelrq
?>