<?php
/* SE seminar and assess management system
 * Create by: 
 * Date: 
 */
 
include_once("Da_sms_summary.php");
class M_sms_summary extends Da_sms_summary{

	public function __construct(){
		parent::__construct();
	}//end construc

	function get_name(){
		$sql = "SELECT * FROM ".$this->amis_db.".amis_text_section ";
		$query = $this->db->query($sql);
		return $query;
	}//end get_name

	function get_model(){
		$sql = "SELECT * FROM ".$this->amis_db.".amis_model"  ;
		$query = $this->db->query($sql);
		return $query;
	}//end function get_model

	function get_question(){
		$sql = "SELECT * FROM ".$this->amis_db.".amis_question"  ;
		$query = $this->db->query($sql);
		return $query;
		}//end get_explain
	function get_model_type(){
		$sql = "SELECT * FROM ".$this->amis_db.".amis_section_modelType
				INNER JOIN 	amis_model_type
				ON smdt_id = mdt_id";
		$query = $this->db->query($sql);
		return $query;
	}//`select model & modelType
	function get_student_ad(){
		$sql = "SELECT * FROM `amis_collegian` 
					LEFT JOIN amis_adviser
					ON adv_id = col_adv_id
					LEFT JOIN amis_adv_p1
					ON adv_1 = adp1_id
					LEFT JOIN amis_adv_p2
					ON adv_2 = adp2_id
					LEFT JOIN amis_adv_p3
					ON adv_3 = adp3_id
					WHERE col_ps_id = ? AND col_adv_id != ' '" ;
		$query = $this->db->query($sql, array($this->col_ps_id));
		return $query;
	}
	function get_student_pre(){
		
		$sql = "SELECT * FROM `amis_collegian` 
					LEFT JOIN amis_pre
					ON pres_id = col_pres_id
					LEFT JOIN amis_pre_p1
					ON pres_1 = pre1_id
					LEFT JOIN amis_pre_p2
					ON pres_2 = pre2_id
					LEFT JOIN amis_pre_p3
					ON pres_3 = pre3_id
                    LEFT JOIN amis_pre_p4
					ON pres_4 = pre4_id
                    LEFT JOIN amis_pre_p5
					ON pres_5 = pre5_id
					WHERE col_ps_id = ? AND pres_t = ?" ; 
		$query = $this->db->query($sql,array($this->col_ps_id,$this->pres_t));
		return $query;
	}
	function get_student_mc(){
		$sql = "SELECT * FROM `amis_collegian` 
					LEFT JOIN amis_mc
					ON mc_id = col_mc_id
					LEFT JOIN amis_mc_p1
					ON mc_1 = mc1_id
					LEFT JOIN amis_mc_p2
					ON mc_2 = mc2_id
					WHERE col_ps_id = ? AND mc_t = ? ";
		$query = $this->db->query($sql,array($this->col_ps_id,$this->mc_t));
		return $query;
	}
	function get_allstudent_ad(){
		$sql = "SELECT * FROM `amis_collegian` 
					LEFT JOIN amis_adviser
					ON adv_id = col_adv_id
					LEFT JOIN amis_adv_p1
					ON adv_1 = adp1_id
					LEFT JOIN amis_adv_p2
					ON adv_2 = adp2_id
					LEFT JOIN amis_adv_p3
					ON adv_3 = adp3_id
					LEFT JOIN tsp_samdb.sms_person
                    ON ps_id = col_ps_id
					WHERE col_adv_id != ' '
					ORDER BY ps_code" ;
		$query = $this->db->query($sql);
		return $query;
	}
	function get_allstudent_pre(){
		
		$sql = "SELECT * FROM `amis_collegian` 
					LEFT JOIN amis_pre
					ON pres_id = col_pres_id
					LEFT JOIN amis_pre_p1
					ON pres_1 = pre1_id
					LEFT JOIN amis_pre_p2
					ON pres_2 = pre2_id
					LEFT JOIN amis_pre_p3
					ON pres_3 = pre3_id
                    LEFT JOIN amis_pre_p4
					ON pres_4 = pre4_id
                    LEFT JOIN amis_pre_p5
					ON pres_5 = pre5_id
                    LEFT JOIN tsp_samdb.sms_person
                    ON ps_id = col_ps_id
					WHERE col_pres_id != ' ' 
                    ORDER BY ps_code" ; 
		$query = $this->db->query($sql);
		return $query;
	}
	
	function get_allstudent_mc(){
		$sql = "SELECT * FROM `amis_collegian` 
					LEFT JOIN amis_mc
					ON mc_id = col_mc_id
					LEFT JOIN amis_mc_p1
					ON mc_1 = mc1_id
					LEFT JOIN amis_mc_p2
					ON mc_2 = mc2_id
					LEFT JOIN tsp_samdb.sms_person
                    ON ps_id = col_ps_id
					WHERE col_mc_id != ' '
					ORDER BY ps_code
					" ; 
		$query = $this->db->query($sql);
		return $query;
		
	}
}//end class M_sms_summary
 
?>