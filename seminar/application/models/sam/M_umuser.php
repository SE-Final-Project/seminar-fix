<?php

include_once("Da_umuser3.php");
class M_umuser3 extends Da_umuser3  {
	function __construct() {
		parent::__construct();
		echo "string";
	}
	
	function get_name(){
		$sql = "SELECT * FROM ".$this->ums_semdb.".umuser";
		$query = $this->db_UMS->query($sql);
		return $query;
		}
		

		
}
?>