<?php

include_once("Da_textsection.php");

class M_TextSection extends Da_textsection {		
	
	function getAll() {
		$sql = "SELECT * FROM ".$this->ams_db.".amis_text_section ";
		$query = $this->db->query($sql);
		return $query;
	}
	
	
	
}	 //=== end class M_sequen_weight
?>