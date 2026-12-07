<?php
 /*SE seminar and assess management system
 * Create by: Ungkrit Jullawut
 * Date: 25-9-2016*/
include_once("Da_sms_journal_theme.php");

class M_sms_journal_theme extends Da_sms_journal_theme {
	
	function get_all($aOrderBy=""){
		$orderBy = "";
		if ( is_array($aOrderBy) ) {
			$orderBy.= "ORDER BY "; 
			foreach ($aOrderBy as $key => $value) {
				$orderBy.= "$key $value, ";
			}
			$orderBy = substr($orderBy, 0, strlen($orderBy)-2);
		}
		$sql = "SELECT * 
				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."journal_theme 
				$orderBy";
		$query = $this->db_SMS->query($sql);
		return $query;
	}
	
	
	
	function get_journal_theme(){
		$sql = "SELECT *
				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."journal_theme ";
		$query = $this->db_SMS->query($sql);
		return $query;
	}
}

?>