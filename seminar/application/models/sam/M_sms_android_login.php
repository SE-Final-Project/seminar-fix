<?php

include_once("Da_sms_android_login.php");

class M_sms_android_login extends Da_sms_android_login {

	function get_login($id,$password){
		$sql = "SELECT *
				FROM $this->db_ums.umuser
				LEFT JOIN $this->db_ums.umwgroup ON UsWgID = WgID
				WHERE UsLogin = ? AND UsLogin = ?";
		$query = $this->db_SMS->query($sql,array($id,$password));
		return $query;
	} //new getgroup version
	//mean
	function get_topic($id){
		$sql = "SELECT thm_id,thm_title,gp_id,ps_id,ps_thm_id,ps_gp_id,ps_name,ps_code,pro_ps_id,pro_title,jou_ps_id,jou_title FROM `sms_person`
		left join sms_journal ON ps_id = jou_ps_id
		left join sms_proceeding ON ps_id = pro_ps_id
		left join sms_group on ps_gp_id = gp_id
		left join sms_theme on ps_thm_id = thm_id
		where  (jou_active_status ='Y' OR pro_active_status = 'Y') ";
		$query =  $this->db_SMS->query($sql,array($id));
		return $query;
	}
	//thud
	function get_theme($id){
		$sql =
		"SELECT gp_id,ps_id,ps_name,thm_id,thm_title FROM `sms_person`
		left join sms_journal ON ps_id = jou_ps_id
		left join sms_proceeding ON ps_id = pro_ps_id
		left join sms_group on ps_gp_id = gp_id
		left join sms_theme on ps_thm_id = thm_id
		";
		$query =  $this->db_SMS->query($sql,array($id));
		return $query;
	}

	function get_jame($id){
		$sql =
		"SELECT gp_id,ps_gp_id,thm_id,thm_title FROM `sms_person`
		left join sms_group on ps_gp_id = gp_id
		left join sms_theme on ps_thm_id = thm_id
		group by thm_title
		";
		$query =  $this->db_SMS->query($sql,array($id));
		return $query;
	}

	function get_person(){
		$sql =
		"SELECT * FROM `sms_person`";
		$query =  $this->db_SMS->query($sql);
		return $query;
	}
	function get_date_status(){
		$sql =
		"SELECT ss_id,ss_date,SUM(ps_ss_id)as num_nisit FROM `sms_session` INNER JOIN sms_person ON ps_ss_id = ss_id GROUP by ss_date";
		$query =  $this->db_SMS->query($sql);
		return $query;
	}
	function get_student_date($id){
		$sql =
		"SELECT ss_id,ss_date,ps_name 
		FROM `sms_session`
		INNER JOIN  sms_person ON ps_ss_id = ss_id 
		WHERE ss_id = ?";
		$query =  $this->db_SMS->query($sql,array($id));
		return $query;
	}
	function get_student_group($id){
		$sql =
		"SELECT gp_id,ps_id,ps_code,ps_name,ps_gp_id 
		FROM `sms_group` 
		INNER JOIN sms_person ON gp_id = ps_gp_id 
		WHERE gp_master = ?";
		$query =  $this->db_SMS->query($sql,array($id));
		return $query;
	}
	function get_theme_teacher($id){
		$sql =
		"SELECT thm_id,thm_title FROM `sms_group` 
		INNER JOIN sms_person ON ps_gp_id = gp_id 
		INNER JOIN sms_theme ON ps_thm_id = thm_id
		WHERE ? = gp_master
		GROUP BY thm_title";
		$query =  $this->db_SMS->query($sql,array($id));
		return $query;
	}
	function get_nisit_group_theme($id,$thm_id){
		$sql = 
		"SELECT ps_id,ps_name FROM `sms_group` 
		INNER JOIN sms_person ON ps_gp_id = gp_id 
		INNER JOIN sms_theme ON ps_thm_id = thm_id
		WHERE ? = gp_master AND ? = thm_id
		GROUP BY ps_name";
		$query =  $this->db_SMS->query($sql,array($id,$thm_id));
		return $query;
	}
	function get_show_data_nisit($id){
		$sql = 
		"SELECT thm_title,ss_date,ps_seq,ps_name,ps_code,gp_master_name FROM `sms_person` 
		INNER JOIN sms_session ON ss_id = ps_ss_id 
		INNER JOIN sms_theme ON ps_thm_id = thm_id
		INNER JOIN sms_group ON ps_gp_id = gp_id
		WHERE ps_id = ?";
		$query =  $this->db_SMS->query($sql,array($id));
		return $query;
	}
	function get_jou($id){
		$sql = 
		"SELECT jou_title FROM `sms_journal` WHERE ? = jou_ps_id";
		$query =  $this->db_SMS->query($sql,array($id));
		return $query;
	}
	function get_pro($id){
		$sql = 
		"SELECT pro_name FROM `sms_proceeding` WHERE ? = pro_ps_id";
		$query =  $this->db_SMS->query($sql,array($id));
		return $query;
	}

} // end class M_sms_session
?>
