<?php
/*Sms_model
 *Import extra data from CI_Model file
 *@author Siwakorn
 *@create Date 2560-8-17
 */
class Sms_model extends CI_Model {
	public $db_UMS;
	public $db_ums;

	public $db_SMS;
	public $db_sms;

	public $smsdb;
	public $umsdb;

	/*
	 *__construct
	 *Linking database
	 *@input -
	 *@output Database data table
	 *@author Siwakorn
	 *@Create Date 2560-8-17
	 */
	function __construct() {
        parent::__construct();

		$this->db_UMS = $this->load->database("ums",TRUE);
		$this->db_ums = $this->config->item('ums_se');

		$this->db_SMS = $this->load->database("sam",TRUE);
		$this->db_sms = $this->config->item('sms_dbname');

		$this->smsdb = $this->db_sms.".".$this->config->item("prefix_db");
		$this->umsdb = $this->db_sms.".".$this->config->item('prefix_db');

	}

	/*
	 *row2attribute
	 *Extract data from database
	 *@input -
	 *@output Data table
	 *@author Siwakorn
	 *@Create Date 2560-8-17
	 */
	function row2attribute($rw) {
		foreach ($rw as $key => $value) {
			if ( is_null($value) )
				eval("\$this->$key = NULL;");
			else
				eval("\$this->$key = '$value';");
		}
	}

}
?>
