<?php

include_once("Da_umuser3.php");
class M_umuser3 extends Da_umuser3 {
	function __construct() {
		parent::__construct();
	}
	public $UsName;
	function get_name(){
		$sql = "SELECT UsName FROM ums_semdb.umuser";
		$query = $this->db_UMS->query($sql);
		return $query;
		}
/* 	function get_umuser_name(){
		$sql = "SELECT *
				FROM ".$this->ums_dbname.".".$this->config->item("prefix_db")."country ";
		$query = $this->ums_dbname->query($sql);
		return $query;
	} */
		

		
}
?>