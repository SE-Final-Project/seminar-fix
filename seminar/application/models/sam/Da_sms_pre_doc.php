<?php
/*
* Da_sms_pre_doc
* Base Data of pre_doc
* @author	Khemjira Sirikeasaechon
* @Create Date 2561-01-16
* @Update Date 2562-01-21
*/
include_once("Sms_model.php");

class Da_sms_pre_doc extends Sms_model {
	public $doc_id;
	public $doc_jou_id;
	public $doc_name;
	public $doc_type;
	public $doc_date;
	public $last_insert_id;
	function __construct() {
		parent::__construct();
	}
	/*
	 * insert
	 * insert data of document (pre doc)
	 * @input doc_id, doc_jou_id, doc_name, doc_type, doc_date
	 * @output -
	 * @author	 Khemjira Sirikeasaechon
	 * @Create Date 2561-01-16
	 * @Update Date 2562-01-21
	*/
	function insert() {
		$sql = "INSERT INTO ".$this->db_sms.".".$this->config->item("prefix_db")."pre_doc (doc_id, doc_jou_id, doc_name, doc_type, doc_date)
		VALUES(?, ?, ?, ?, ?)";
		$this->db_SMS->query($sql, array(
		$this->doc_id,
		$this->doc_jou_id,
		$this->doc_name,
		$this->doc_type,
		$this->doc_date
		)
		);
		$this->last_insert_id = $this->db_SMS->insert_id();
	}
}	 //end class Da_sms_pre_doc
?>
