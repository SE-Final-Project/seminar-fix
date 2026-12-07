<?php

include_once("Da_sms_pro_doc.php");

class M_sms_pro_doc extends Da_sms_pro_doc {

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
				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."proceed_doc
				$orderBy";
		$query = $this->db_SMS->query($sql);
		return $query;
	}
	
	function get_numdc($ps_id){
		$sql = "SELECT COUNT(pro_ps_id) as mos FROM `sms_proceeding` WHERE pro_ps_id = '".$ps_id."' ";
		$query = $this->db_SMS->query($sql);
		 
		return $query;
	}
	
} // end class M_sms_post_paper
?>