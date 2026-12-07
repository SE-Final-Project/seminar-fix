<?php
/* Sms_model
 * Import extra data from CI_Model file
 * @author	Siwakorn, Wanichaya
 * @create Date 2562-01-21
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
	 *@input	-
	 *@output	Database data table
	 *@author	Siwakorn, Wanichaya
	 *@Create Date 2562-01-21
	 */
	function __construct() {
        parent::__construct();

		$this->db_UMS = $this->load->database("ums",TRUE);
		$this->db_ums = $this->config->item('ums_dbname');

		$this->db_SMS = $this->load->database("sam",TRUE);
		$this->db_sms = $this->config->item('sms_dbname');

		$this->smsdb = $this->db_sms.".".$this->config->item("prefix_db");
		$this->umsdb = $this->db_sms.".".$this->config->item('prefix_db');

	}

	/*
	 *row2attribute
	 *Extract data from database
	 *@input	-
	 *@output	Data table
	 *@author	Siwakorn, Wanichaya
	 *@Create Date 2562-01-21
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
