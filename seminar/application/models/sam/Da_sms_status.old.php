<?php

include_once("Sms_model.php");

class Da_sms_status extends Sms_model {

	// PK is st_id, st_active, st_seq

	public $st_id;
	public $st_code;
	public $st_title;
	public $st_part;
	public $st_fw_id;
	public $st_active;
	public $st_seq;
	public $st_datetime;

	public $last_insert_id;

	function __construct() {
		parent::__construct();
	}

	function insert() {
		// if there is no auto_increment field, please remove it

		$sql = "INSERT INTO ".$this->db_sms.".".$this->config->item("prefix_db")."status ( `st_code`, `st_title`, `st_part`, `st_fw_id`, `st_active`)
				VALUES( ?, ?, ?, ?, 'Y')";
		$this->db_SMS->query($sql, array($this->st_code, $this->st_title, $this->st_part, $this->st_fw_id));
		//$this->db_SMS->last_query();
		$this->last_insert_id = $this->db_SMS->insert_id();
	}


	function update() {
		// if there is no primary key, please remove WHERE clause.
		$sql = "UPDATE ".$this->db_sms.".".$this->config->item("prefix_db")."status
				SET	st_code=?, st_title=?, st_part=? ,st_fw_id=?
				WHERE st_id=?";
		$this->db_SMS->query($sql, array($this->st_code, $this->st_title, $this->st_part, $this->st_fw_id, $this->st_id));
	}

	function delete_row(){ 			//ใช้เปลี่ยนสถานะการใช้งานเป็น 'N' แล้วให้หน้าแสดงตารางไม่แสดงค่าที่มี st_active = 'N' นะแจ๊ะ
		$sql = "UPDATE " .$this->db_sms.".".$this->config->item("prefix_db")."status
				SET st_active = 'N' WHERE st_id = ?";
		$this->db_SMS->query($sql, array($this->st_code, $this->st_title, $this->st_part, $this->st_fw_id));
	}
	function delete(){				// ลบ st_id ธรรมดา
		// if there is no primary key, please remove WHERE clause.
		$sql = "DELETE FROM ".$this->db_sms.".".$this->config->item("prefix_db")."status
				WHERE st_id=?";
		$this->db_SMS->query($sql, array($this->st_id));//$this->st_code, $this->st_title, $this->st_part, $this->st_fw_id));
	}

	/*
	 * You have to assign primary key value before call this function.
	 */
	function get_by_key($withSetAttributeValue=FALSE) {
		$sql = "SELECT *
				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."status
				WHERE st_id=? AND st_fw_id=? AND st_active=? AND st_seq=?";
		$query = $this->db_SMS->query($sql, array($this->st_id, $this->st_fw_id, $this->st_active, $this->st_seq));
		if ( $withSetAttributeValue ) {
			$this->row2attribute( $query->row() );
		} else {
			return $query ;
		}
	}

}	 //=== end class Da_sms_status
?>
