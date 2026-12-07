<?php
/*
* Da_sms_coutry
* Base Data of country
* @author	Khemjira Sirikeasaechon
* @Create Date 2561-01-16
* @Update Date 2562-01-22
*/
include_once("Sms_model.php");

class Da_sms_country extends Sms_model {
	public $country_id;
	public $country_name;
	public $last_insert_id;
	function __construct() {
		parent::__construct();
	}
/*
	* insert
	* insert country
	* @input country_id,country_name
	* @output	Data of country
	* @author	Khemjira
	* @Create Date 2561-01-16
	* @Update Date 2562-01-22
*/
	function insert() {
		$sql = "INSERT INTO ".$this->db_sms.".".$this->config->item("prefix_db")."country (country_id, country_name)
				VALUES(?, ?)";
		$this->db_SMS->query($sql, array($this->country_id, $this->country_name,));
		$this->last_insert_id = $this->db_SMS->insert_id();
	}
/*
* update_status
* Update status country name
* @input country_name
* @output	-
* @author	Khemjira
* @Create Date 2561-01-16
* @Update Date 2562-01-22
*/
	function update() {
		$sql = "UPDATE ".$this->db_sms.".".$this->config->item("prefix_db")."country
				SET	country_name=?
				WHERE country_id=?, country_name=?";
		$this->db_SMS->query($sql, array($this->country_id, $this->country_name));
	}
/*
	* delete
	* Delete country
	* @input country_name
	* @output	-
	* @author	Khemjira
	* @Create Date 2561-01-16
	* @Update Date 2562-01-22
*/
	function delete() {
		$sql = "DELETE FROM ".$this->db_sms.".".$this->config->item("prefix_db")."country
				WHERE country_id=?, country_name=?";
		$this->db_SMS->query($sql, array($this->country_id, $this->country_name));
	}
}	 //end class Da_sms_coutry
?>
