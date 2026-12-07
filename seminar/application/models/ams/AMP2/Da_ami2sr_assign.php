<?php

include_once("Amis_model.php");

/*
* Da_ami2sr_assign
* Base Data of samninar person
* @author Atcharaya
* @Create Date 2562-03-8
*/
class Da_ami2sr_assign extends Amis_model {		
	
	// PK is 
	
	public $ag_id;
	public $ag_dfp_id;
	public $ag_cur_id;
	public $ag_co_id;
	public $ag_tt_id;
	public $ag_prs_id;
	public $ag_ssm_sy_id;
	public $ag_mep_id;
	public $ag_sep_id;
	public $ag_crs_id;

	public $last_insert_id;

	function __construct() {
		parent::__construct();
	}

	/*
	* insert
	* Get insert data
	* @input -
	* @output Show insert data
	* @author Atcharaya
	* @Create Date 2562-03-13
	*/	
	function insert() {
		// if there is no auto_increment field, please remove it
		$sql = "INSERT INTO ".$this->amis_db.".ami2sr_assign (ag_id, ag_dfp_id, ag_cur_id, ag_co_id, ag_tt_id, ag_prs_id, ag_ssm_sy_id, ag_mep_id, ag_sep_id,ag_crs_id)
				VALUES(?, ?, ?, ?, ?, ?, ?, ?, ?,?)";
		$this->db->query($sql, array($this->ag_id, $this->ag_dfp_id, $this->ag_cur_id, $this->ag_co_id, $this->ag_tt_id, $this->ag_prs_id, $this->ag_ssm_sy_id, $this->ag_mep_id, $this->ag_sep_id, $this->ag_crs_id));
		$this->last_insert_id = $this->db->insert_id();
	}
	
	/*
	* update
	* Get update data
	* @input -
	* @output Show update data
	* @author Atcharaya
	* @Create Date 2562-03-13
	*/
	function update() {
		$sql = "UPDATE ".$this->amis_db.".ami2sr_assign 
				SET	ag_id=?, ag_dfp_id=?, ag_cur_id=?, ag_co_id=?, ag_tt_id=?, ag_prs_id=?, ag_ssm_sy_id=?, ag_mep_id=?, ag_sep_id=? 
				WHERE ";	
		$this->db->query($sql, array($this->ag_id, $this->ag_dfp_id, $this->ag_cur_id, $this->ag_co_id, $this->ag_tt_id, $this->ag_prs_id, $this->ag_ssm_sy_id, $this->ag_mep_id, $this->ag_sep_id));	
	}
	
	/*
	* delete
	* Get delete data
	* @input -
	* @output Show delete data
	* @author Atcharaya
	* @Create Date 2562-03-13
	*/
	function delete() {
		$sql = "DELETE FROM ".$this->amis_db.".ami2sr_assign
				WHERE ag_dfp_id = ?";
		$this->db->query($sql, array($this->ag_dfp_id));
	}


	function deleteByDfpAndCo() {
		$sql = "DELETE FROM ".$this->amis_db.".ami2sr_assign
				WHERE ag_dfp_id = ? AND ag_co_id = ? ";
		$this->db->query($sql, array($this->ag_dfp_id, $this->ag_co_id));
		//echo $this->db->last_query();
	}

	/*
	* get_by_key
	* Get key data
	* @input -
	* @output -
	* @author Atcharaya
	* @Create Date 2562-03-13
	*/
	function get_by_key($withSetAttributeValue=FALSE) {	
		$sql = "SELECT * 
				FROM ".$this->amis_db.".ami2sr_assign 
				WHERE ";
		$query = $this->db->query($sql, array());
		if ( $withSetAttributeValue ) {
			$this->row2attribute( $query->row() );
		} else {
			return $query ;
		}
	}
	
}	 //=== end class Da_ami2sr_assign
?>