<?php

include_once("da_gen_level.php");

class M_gen_level extends Da_gen_level {	
	function countLevel($md_id){
		$sql = "SELECT COUNT(mr_seq) AS seq FROM ".$this->amis_db.".amis_model_rubric WHERE mr_md_id = ".$md_id;
		$query = $this->db->query($sql)->result_array();
		return $query;
	}
	
	function getData($mr_md_id){
			$sql = "SELECT * FROM ".$this->amis_db.".amis_model_rubric WHERE mr_md_id = ".$mr_md_id;
			$query = $this->db->query($sql);
			return $query;
		}
}