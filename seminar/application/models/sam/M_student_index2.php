<?php
/*
* M_student_index2
* get data from database
* @author Pimsiri Tiposod
* @Create Date 2560-09-11
*/
include_once("Da_student_index2.php");
	class M_student_index2 extends Da_student_index2{


	public function __construct(){
		parent::__construct();
	}
 /*
* get_all
* get_all data form  database
* @input -
* @output -
* @author Pimsiri Tiposod
* @Create Date 2560-09-11
*/
		function get_all(){
			$sql= 	"SELECT * FROM ".$this->db_sms.".".$this->config->item("prefix_db")."person
					LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."flow 
					ON fw_id = ps_fw_id
					LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."comment 
					ON ps_id = cm_ps_id ";

			$query= $this->db_SMS->query($sql);
			return $query;
		}
		 /*
* search_student
* Search_student from database
* @input UsID
* @output The last insert 
* @author Pimsiri Tiposod
* @Create Date 2560-09-11
*/
		function search_student($UsID){
			$sql = "SELECT * FROM ".$this->db_sms.".".$this->config->item("prefix_db")."person 
					LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."group
				ON ps_gp_id = gp_id
				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."session
				ON ps_ss_id = ss_id
				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."session_group
				ON sg_ss_id = ss_id
				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."theme
				ON ps_thm_id = thm_id
				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."proceeding
				ON ps_id = pro_ps_id
				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."journal
				ON ps_id = jou_ps_id
				WHERE ps_person_id = '".$UsID."'
				ORDER BY pro_id DESC ,jou_id ASC 
				LIMIT 1";
			$query = $this->db_SMS->query($sql);
			return $query;
		}
	 /*
* get_alldata
* Get_alldata from database
* @input UsID
* @output The last insert 
* @author Pimsiri Tiposod
* @Create Date 2560-09-11
*/	
		function get_alldata($UsID){
			$sql = "SELECT * FROM ".$this->db_sms.".".$this->config->item("prefix_db")."person
				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."group
				ON ps_gp_id = gp_id
				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."session
				ON ps_ss_id = ss_id
				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."session_group
				ON sg_ss_id = ss_id
				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."theme
				ON ps_thm_id = thm_id
				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."proceeding
				ON ps_id = pro_ps_id
				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."journal
				ON ps_id = jou_ps_id
				
				WHERE ".$this->db_sms.".".$this->config->item("prefix_db")."person.ps_person_id= '".$UsID."' OR (".$this->db_sms.".".$this->config->item("prefix_db")."person.ps_person_id= '".$UsID."' AND ".$this->db_sms.".".$this->config->item("prefix_db")."journal.jou_active_status = 'Y') OR (".$this->db_sms.".".$this->config->item("prefix_db")."person.ps_person_id= '".$UsID."' AND ".$this->db_sms.".".$this->config->item("prefix_db")."proceeding.pro_active_status = 'Y')
				ORDER BY pro_id DESC ,jou_id ASC 
				LIMIT 1";
			$query = $this->db_SMS->query($sql);
			return $query;
		}
		/*
* get_status
* get_status of student from database
* @input UsID, status
* @output The last insert 
* @author Pimsiri Tiposod
* @Create Date 2560-09-11
*/	
	function get_status($UsID,$status){
			$sql = "SELECT * FROM ".$this->db_sms.".".$this->config->item("prefix_db")."person
				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."group
				ON ps_gp_id = gp_id
				
				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."session
				ON ps_ss_id = ss_id
				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."session_group 
				ON sg_ss_id = ss_id
				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."status
				ON ps_st_id = st_id
				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."theme
				ON gp_thm_id = thm_id
				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."pre_paper
				ON pre_ps_id = ps_id
				WHERE ".$this->db_sms.".".$this->config->item("prefix_db")."person.ps_person_id= '".$UsID."' AND pre_status = '".$status."'";
			$query = $this->db_SMS->query($sql);
			return $query;	
	} 
	/*function get_proceeding_doc($UsID){
		$sql = "SELECT * FROM ".$this->db_sms.".".$this->config->item("prefix_db")."person
				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."proceeding
				ON ps_id = pro_ps_id
				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."proceed_doc
				ON pro_id = pdo_pro_id
			$query = $this->db_SMS->query($sql);
			return $query; 
	}*/
	
}	
?>
