<?php

include_once("Da_attend_school.php");

class M_attend_school extends Da_attend_school {

	/*
	 * aOrderBy = array('fieldname' => 'ASC|DESC', ... )
	 */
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
				FROM $this->dbname.attend_school 
				$orderBy";
		$query = $this->db->query($sql);
		return $query;
	}
	
	/*
	 * create array of pk field and value for generate select list in view, must edit PK_FIELD and FIELD_NAME manually
	 * the first line of select list is '-----เลือก-----' by default.
	 * if you do not need the first list of select list is '-----เลือก-----', please pass $optional parameter to other values. 
	 * you can delete this function if it not necessary.
	 */
	function get_options($optional='y') {
		$qry = $this->get_all();
		if ($optional=='y') $opt[''] = '-----เลือก-----';
		foreach ($qry->result() as $row) {
			$opt[$row->PK_FIELD] = $row->FIELD_NAME;
		}
		return $opt;
	}
	
	function get_std_by_code($std_code){
		$sql = "SELECT *
				FROM $this->dbname.sms_person
				LEFT JOIN $this->dbname.sms_group
					on ps_gp_id = gp_id
				WHERE ps_code = '".$std_code."'";
		$query = $this->db->query($sql);
		return $query;
	}
	
	function get_attend_daily($ss_date){
		// $where = "";
		// if($std_id != ""){
			// $where .= " AND asch_std_id = '".$std_id."'";
		// }
		$sql = "SELECT *,date(asch_datetime) as asch_date,
						time(asch_datetime) as asch_time
				FROM $this->dbname.attend_school
				LEFT JOIN $this->dbname.attend_status ON as_id = asch_as_id
				LEFT JOIN $this->dbname.sms_person ON ps_id = asch_std_id
				LEFT JOIN $this->dbname.sms_group ON ps_gp_id = gp_id
				WHERE DATE(asch_datetime) = '$ss_date'
				ORDER BY ps_code ASC,date(asch_datetime) desc,time(asch_datetime) desc";
		$query = $this->db->query($sql);
		// echo $this->db->last_query();
		return $query;
	}	
	
	function get_attend_daily_present($start_date,$end_date,$std_id=""){
		$where = "";
		if($std_id != ""){
			$where .= " AND asch_std_id = '".$std_id."'";
		}
		$sql = "SELECT *,date(asch_datetime) as asch_date,
						time(asch_datetime) as asch_time,
						time(fsch_datetime) as fsch_time,
						date(fsch_datetime) as fsch_date
				FROM $this->dbname.attend_school
				LEFT JOIN $this->dbname.attend_finish_school ON fsch_std_id = asch_std_id 
					AND date(asch_datetime) = date(fsch_datetime)
				LEFT JOIN $this->dbname.attend_status ON as_id = asch_as_id
				LEFT JOIN $this->dbname.sms_person ON ps_id = asch_std_id
				LEFT JOIN $this->dbname.sms_group ON ps_gp_id = gp_id
				WHERE asch_datetime BETWEEN '".$start_date."' AND '".$end_date."' AND asch_as_id != 5 ".$where."
				ORDER BY date(asch_datetime) desc,time(asch_datetime) desc";
		$query = $this->db->query($sql);
		return $query;
	}
	
	function get_all_attend(){
		$sql = "SELECT *,date(asch_datetime) as asch_date,time(asch_datetime) as asch_time, 
					concat(pf_name_abbr,std_fname_th,' ',std_mname_th,' ',std_lname_th) as std_name_th,
					concat(pf_name_abbr_en,std_fname_en,' ',std_mname_en,' ',std_lname_en) as std_name_en
					FROM $this->dbname.attend_school
					LEFT JOIN $this->dbname.attend_status ON as_id = asch_as_id
					LEFT JOIN $this->dbname.student ON asch_std_id = std_id
					LEFT JOIN $this->dbname.study_year ON sy_id = std_sy_id
					#LEFT JOIN $this->hr_dbname.hr_prefix ON pf_id = std_pf_id
					ORDER BY asch_datetime";
		$query = $this->db->query($sql);
		return $query;
	}
	
	function get_all_std_year(){
		$sql = "SELECT * FROM $this->dbname.sms_person 
				";
		$query = $this->db->query($sql);
		return $query;
	}
	
	function get_std_year_by_std_acyear($ac_year){
		$sql = "SELECT sy_id,sy_th_abbr FROM $this->dbname.study_group 
				LEFT JOIN $this->dbname.study_year ON sg_sy_id = sy_id 
				WHERE sg_ac_year = $ac_year 
				ORDER BY sg_sequence";
		$query = $this->db->query($sql);
		return $query;
	}
	
	function get_std_group_by_std_year($sy_id){
		$sql = "SELECT * FROM $this->dbname.study_group
				WHERE sg_sy_id = $sy_id 
				ORDER BY sg_sequence";
		$query = $this->db->query($sql);
		return $query;
	}
	
	
	/* ใช้แสดงรายงานการเช็คชื่อ */
	function get_attend_std($start_date,$end_date,$std_acyear='',$std_year='',$std_group='',$asch_as_id=''){
		$date_now = date('Y-m-d');
		HR_gendate_yeartype_date($date_now,3,$start_date_edu,$end_date_edu);
		list($year_edu,$month_edu,$day_edu) = explode('-',$start_date_edu);
		
		// รายงาน
		$where = "";
		if($std_acyear != ""){
			$where .= " AND sg_ac_year = '".$std_acyear."'";
		}
		if($std_year != ""){
			$where .= " AND sg_sy_id = '".$std_year."'";
		}
		if($std_group != ""){
			$where .= " AND sg_name = '".$std_group."'";
		}
		if($asch_as_id != ""){
			$where .= " AND asch_as_id = '".$asch_as_id."'";
		}
		// $sql = "SELECT *,date(asch_datetime) as asch_date,
						// time(asch_datetime) as asch_time,
						// time(fsch_datetime) as fsch_time,
						// date(fsch_datetime) as fsch_date
					// FROM $this->dbname.attend_school
					// LEFT JOIN $this->dbname.attend_finish_school ON fsch_std_id = asch_std_id 
						// AND date(asch_datetime) = date(fsch_datetime)
					// LEFT JOIN $this->dbname.attend_status ON as_id = asch_as_id
					// INNER JOIN $this->dbname.sms_person ON asch_std_id = ps_id
					
					// WHERE date(asch_datetime) BETWEEN '$start_date' AND '$end_date' ".$where." ORDER BY date(asch_datetime) desc,time(asch_datetime) desc";
					
		$sql = " SELECT *,count(as_id) AS as_status
					FROM $this->dbname.sms_person
					LEFT JOIN $this->dbname.attend_school ON asch_std_id = ps_id
					LEFT JOIN $this->dbname.attend_status ON as_id = asch_as_id
					WHERE ps_year = $year_edu
					GROUP BY ps_id,as_id
					ORDER BY as_id ASC ,ps_code ASC";
		$query = $this->db->query($sql);
		return $query;
	}
	
	function get_all_ac_year(){
		$sql = "SELECT sg_id,sg_ac_year 
				FROM $this->dbname.study_group 
				GROUP BY sg_ac_year 
				ORDER BY sg_ac_year";
		$query = $this->db->query($sql);
		return $query;
	}
	
	/// ใช้
	function get_all_student(){
		$date_now = date('Y-m-d');
		HR_gendate_yeartype_date($date_now,3,$start_date,$end_date);
		list($year_edu,$month_edu,$day_edu) = explode('-',$start_date);
		
		$sql = "SELECT ps_id,ps_code
				
				FROM $this->dbname.sms_person
				WHERE ps_year = $year_edu
				ORDER BY ps_code";
		$query = $this->db->query($sql);
		// --	concat(std_code,' ',std_fname_th,' ',std_mname_th,' ',std_lname_th) as std_name_th
		return $query;
	}
	
	function get_attend_by_std_id($datetime){
		$sql = "SELECT *
				FROM $this->dbname.attend_school
				WHERE asch_std_id = ? AND date(asch_datetime) = '$datetime'";
		$query = $this->db->query($sql,array($this->asch_std_id));
		return $query;
	}
	
	
	function update_time_attend(){
		$sql = "UPDATE $this->dbname.attend_school 
				SET	asch_datetime =?,asch_as_id=?,asch_tran=?, asch_status=? 
				WHERE asch_id=?";	
		$this->db->query($sql, array($this->asch_datetime,$this->asch_as_id,$this->asch_tran,$this->asch_status, $this->asch_id));
	}
	
	function get_attend_today(){
		$sql = "SELECT *
				FROM $this->dbname.attend_school
				WHERE date(asch_datetime) = ? AND (asch_as_id = 1 OR asch_as_id = 2)";
		$query = $this->db->query($sql,array($this->asch_update_time));
		return $query;
	}
	
	function get_attend_today_status(){
		$sql = "SELECT *
				FROM $this->dbname.attend_school
				WHERE date(asch_datetime) = ? AND asch_as_id = 5";
		$query = $this->db->query($sql,array($this->asch_update_time));
		return $query;
	}
	
	
	
	//// ใช้
	function insert_all($date){
		$date_now = date('Y-m-d');
		HR_gendate_yeartype_date($date_now,3,$start_date,$end_date);
		list($year_edu,$month_edu,$day_edu) = explode('-',$start_date);
		
		$sql = "INSERT INTO $this->dbname.attend_school ( asch_std_id, asch_datetime, asch_as_id, asch_tran, asch_status)  
			SELECT ps_id, '".$date." 00:00:00', '5', '0', 'Y'
			FROM $this->dbname.sms_person 
			where ps_year = $year_edu
				and ps_id not in (
					select asch_std_id from $this->dbname.attend_school 
					where date(asch_datetime) = '".$date."' 
				)";
		$query = $this->db->query($sql);
	}
	
	
	function get_person_popup($date_ash){
		$date_now = date('Y-m-d');
		HR_gendate_yeartype_date($date_now,3,$start_date,$end_date);
		list($year_edu,$month_edu,$day_edu) = explode('-',$start_date);
		
		$sql = " SELECT *
					FROM $this->dbname.sms_person
					LEFT JOIN $this->dbname.attend_school ON asch_std_id = ps_id
					LEFT JOIN $this->dbname.attend_status ON as_id = asch_as_id
					WHERE ps_year = $year_edu AND date(asch_datetime) = '$date_ash'
					#GROUP BY ps_id,as_id
					ORDER BY as_id ASC ,ps_code ASC";
		$query = $this->db->query($sql);
		return $query;
	}
	
	
	function get_status_pop($date_ash){
		$date_now = date('Y-m-d');
		HR_gendate_yeartype_date($date_now,3,$start_date,$end_date);
		list($year_edu,$month_edu,$day_edu) = explode('-',$start_date);
		
		$sql = " SELECT *,count(as_id) AS as_status
					FROM $this->dbname.sms_person
					LEFT JOIN $this->dbname.attend_school ON asch_std_id = ps_id
					LEFT JOIN $this->dbname.attend_status ON as_id = asch_as_id
					WHERE ps_year = $year_edu AND date(asch_datetime) = '$date_ash'
					GROUP BY ps_id,as_id
					ORDER BY as_id ASC ,ps_code ASC";
		$query = $this->db->query($sql);
		return $query;
	}
	// add your functions here
	
	function get_attend_detail_by_date(){
		$sql = "SELECT *,DATE(asch_datetime) as DATE_ash
				FROM $this->dbname.attend_school
				LEFT JOIN $this->dbname.sms_person ON asch_std_id = ps_id
				where DATE(asch_datetime) = ?
				ORDER BY ps_code";
		$query = $this->db->query($sql,array($this->asch_datetime));
		// echo $this->db->last_query();
		return $query;
	}
	
	function update_status(){
		$sql = "UPDATE $this->dbname.attend_school 
				SET	asch_as_id=?
				WHERE asch_id=?";	
		$this->db->query($sql, array($this->asch_as_id,$this->asch_id));
	}
} // end class M_attend_school
?>