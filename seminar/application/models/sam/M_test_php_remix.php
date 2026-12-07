<?php
include_once("Da_sms_session.php");
	/**
	*
	*/
	class M_test_php_remix extends Da_sms_session
	{

		function get_all_person(){
			// $sql = "SELECT *
			// 	FROM ".$this->db_sms.".".$this->config->item("prefix_db")."person
			// 	JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."theme
			// 	ON ps_thm_id = thm_id
			// 	JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."group
			// 	ON ps_gp_id = gp_id
			// 	WHERE ps_code LIKE '56%'
			// 	ORDER BY ps_thm_id";
				$sql = "SELECT ps_code,ps_name,thm_title
				FROM `sms_person` JOIN sms_theme WHERE ps_thm_id=thm_id";
			$query = $this->db_SMS->query($sql);

		return $query;
		}
	}
?>
