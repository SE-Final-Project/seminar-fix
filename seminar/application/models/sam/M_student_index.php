<?php
include_once("Da_student_index.php");
	class M_student_index extends Da_student_index{
			
		function get_ps(){
			$sql= "SELECT * FROM ".$this->db_sms.".".$this->config->item("prefix_db")."person ";
			$sql .= "LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."group ON gp_id = ps_gp_id";
			$sql .= "LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."theme ON thm_id = ps_thm_id ";
			$query= $this->db_SMS->query($sql);
			return $query;
		}
		
	}
?>