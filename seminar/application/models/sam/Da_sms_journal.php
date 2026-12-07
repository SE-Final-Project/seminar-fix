<?php
/*
* Da_sms_jounal
* Insert jounal topic
* @input	type doc and data doc
* @output	-
* @author	Thud, Wanichaya
* @Create Date 2562-01-21
*/
?>
<?php

include_once("Sms_model.php");

class Da_sms_journal extends Sms_model {

	// PK is prep_id, prep_index, prep_ps_id, prep_fw_id
	public $jou_id;
	public $jou_index;
	public $jou_title;
	public $jou_intro;
	public $jou_year;
	public $jou_month;
	public $jou_vol;
	public $jou_datetime;
	public $jou_status;
	public $jou_ps_id;
	public $jou_fw_id;
	public $jou_source;
	public $last_insert_id;
	public $jou_active_status;

	function __construct() {
		parent::__construct();
	}

	/*
	* insert
	* Insert data
	* @input	form jounal topic
	* @output	-
	* @author	Thud, Wanichaya
	* @Create Date 2562-01-21
	*/
	function insert() {
		// if there is no auto_increment field, please remove it
		$sql = "INSERT INTO ".$this->db_sms.".".$this->config->item("prefix_db")."journal (jou_id, jou_index, jou_title, jou_intro, jou_month, jou_year, jou_vol, jou_datetime, jou_status, jou_ps_id, jou_fw_id, jou_source , jou_active_status)
				VALUES(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ? , ? )";
		$this->db_SMS->query($sql, array($this->jou_id, $this->jou_index, $this->jou_title, $this->jou_intro, $this->jou_month, $this->jou_year, $this->jou_vol, $this->jou_datetime, $this->jou_status, $this->jou_ps_id, $this->jou_fw_id, $this->jou_source,$this->jou_active_status));
		$this->last_insert_id = $this->db_SMS->insert_id();

	}

	/*
	* get_by_key
	* Insert keyword
	* @input	-
	* @output	Add keyword
	* @author	Thud, Wanichaya
	* @Create Date 2560-10-18
	*/

	function get_by_key($withSetAttributeValue=FALSE) {
		$sql = "SELECT *
				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."journal
				WHERE jou_id=?, jou_index=?, jou_ps_id=?, jou_fw_id=?";
		$query = $this->db_SMS->query($sql, array($this->jou_id, $this->jou_index, $this->jou_ps_id, $this->jou_fw_id));
		if ( $withSetAttributeValue ) {
			$this->row2attribute( $query->row() );
		} else {
			return $query ;
		}
	}

	/*
	* insert_active
	* Insert status
	* @input	-
	* @output 	Add status
	* @author 	Thud, Wanichaya
	* @Create Date 2562-01-21
	*/

	function insert_active($active){
		$sql = "UPDATE ".$this->config->item("prefix_db")."journal
						SET jou_active_status = 'Y' WHERE jou_index = \"".$active."\" ";
		$this->db_SMS->query($sql);
	}

	/*
	* insert_old_active
	* Update status
	* @input	-
	* @output	Change status
	* @author 	Thud, Wanichaya
	* @Create Date 2562-01-21
	*/
	function insert_old_active($old_active){
		$sql = "UPDATE ".$this->config->item("prefix_db")."journal
						SET jou_active_status = 'N' WHERE jou_index = \"".$old_active."\" ";
		$this->db_SMS->query($sql);
	}

	/*
	* delete_journal_topic
	* Get data delete
	* @input	-
	* @output	-
	* @author	Wanichaya
	* @Create Date 2562-01-21
	*/
	function delete_journal_topic($id_topic)
	{
		$sql = "DELETE  FROM ".$this->config->item("prefix_db")."journal WHERE jou_id = ".$id_topic;
		$sql_key = "DELETE  FROM ".$this->config->item("prefix_db")."journal_key WHERE jk_jou_id = ".$id_topic;
		$this->db_SMS->query($sql);
		$this->db_SMS->query($sql_key);
	}

}	 //=== end class Da_sms_pre_paper
?>
