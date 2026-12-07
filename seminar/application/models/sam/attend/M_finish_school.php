<?php

include_once("Da_finish_school.php");

class M_finish_school extends Da_finish_school {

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
				FROM $this->dbname.attend_finish_school 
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
		$sql = "SELECT *,concat(pf_name_abbr,std_fname_th,' ',std_mname_th,' ',std_lname_th) as std_name_th,
				concat(pf_name_abbr_en,std_fname_en,' ',std_mname_en,' ',std_lname_en) as std_name_en
				FROM $this->dbname.student
				LEFT JOIN $this->dbname.study_year ON std_sy_id = sy_id
				LEFT JOIN $this->hr_dbname.hr_prefix ON pf_id = std_pf_id
				WHERE std_code = '".$std_code."'";
		$query = $this->db->query($sql);
		return $query;
	}
	
	function get_finish_daily($start_date,$end_date){
		$sql = "SELECT *,date(fsch_datetime) as fsch_date,
						time(fsch_datetime) as fsch_time
				
				FROM $this->dbname.attend_finish_school
				LEFT JOIN $this->dbname.attend_status ON as_id = fsch_as_id
				LEFT JOIN $this->dbname.sms_person ON ps_id = fsch_std_id
				LEFT JOIN $this->dbname.sms_group ON ps_gp_id = gp_id
				WHERE fsch_datetime BETWEEN '".$start_date."' AND '".$end_date."'
				ORDER BY fsch_datetime desc";
		$query = $this->db->query($sql);
		return $query;
	}
	
	function get_all_finish(){
		$sql = "SELECT *,date(fsch_datetime) as fsch_date,time(fsch_datetime) as fsch_time, 
					concat(pf_name_abbr,std_fname_th,' ',std_mname_th,' ',std_lname_th) as std_name_th,
					concat(pf_name_abbr_en,std_fname_en,' ',std_mname_en,' ',std_lname_en) as std_name_en
					FROM $this->dbname.attend_finish_school
					LEFT JOIN $this->dbname.student ON fsch_std_id = std_id
					LEFT JOIN $this->dbname.study_year ON sy_id = std_sy_id
					LEFT JOIN $this->hr_dbname.hr_prefix ON pf_id = std_pf_id
					ORDER BY fsch_datetime";
		$query = $this->db->query($sql);
		return $query;
	}
	
	function get_all_std_year(){
		$sql = "SELECT * FROM $this->dbname.study_year 
				ORDER BY sy_elv_id";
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
	
	function get_finish_std($start_date,$end_date,$std_acyear,$std_year,$std_group){
		$where = "";
		if($std_acyear != ""){
			$where = " AND sg_ac_year = '".$std_acyear."'";
		}
		if($std_year != ""){
			$where = " AND sg_sy_id = '".$std_year."'";
		}
		if($std_group != ""){
			$where = " AND sg_name = '".$std_group."'";
		}
		$sql = "SELECT *,date(fsch_datetime) as fsch_date,time(fsch_datetime) as fsch_time, 
					concat(pf_name_abbr,std_fname_th,' ',std_mname_th,' ',std_lname_th) as std_name_th,
					concat(pf_name_abbr_en,std_fname_en,' ',std_mname_en,' ',std_lname_en) as std_name_en
					FROM $this->dbname.attend_finish_school
					INNER JOIN $this->dbname.student ON fsch_std_id = std_id
					INNER JOIN $this->dbname.study_group_student ON sgs_std_id = fsch_std_id
					INNER JOIN $this->dbname.study_group ON sgs_sg_id = sg_id
					INNER JOIN $this->dbname.study_year ON sy_id = sg_sy_id
					INNER JOIN $this->dbname.rg_TermConfig ON date(fsch_datetime) BETWEEN tmcFrDate AND tmcToDate 
						AND sg_ac_year = tmcAcY AND sg_cur_id = tmcCurId AND sg_sy_id = tmcSyId
					LEFT JOIN $this->hr_dbname.hr_prefix ON pf_id = std_pf_id
					WHERE date(fsch_datetime) BETWEEN '$start_date' AND '$end_date' ".$where." ORDER BY fsch_datetime desc";
		$query = $this->db->query($sql);
		return $query;
	}
	
	function get_all_ac_year(){
		$sql = "SELECT sg_id,sg_ac_year FROM $this->dbname.study_group 
				GROUP BY sg_ac_year 
				ORDER BY sg_ac_year";
		$query = $this->db->query($sql);
		return $query;
	}
	
	//ใช้
	function get_all_student(){
		$date_now = date('Y-m-d');
		HR_gendate_yeartype_date($date_now,3,$start_date,$end_date);
		list($year_edu,$month_edu,$day_edu) = explode('-',$start_date);
		
		$sql = "SELECT *
				FROM $this->dbname.sms_person
				WHERE ps_year = $year_edu
				ORDER BY ps_code";
		$query = $this->db->query($sql);
		// --	concat(std_code,' ',std_fname_th,' ',std_mname_th,' ',std_lname_th) as std_name_th
		return $query;
	}
	
	function get_finish_by_std_id($datetime){
		$sql = "SELECT *
				FROM $this->dbname.attend_finish_school
				WHERE fsch_std_id = ? AND date(fsch_datetime) = '$datetime'";
		$query = $this->db->query($sql,array($this->fsch_std_id));
		return $query;
	}
	
	function update_time_finish(){
		$sql = "UPDATE $this->dbname.attend_finish_school 
				SET	fsch_datetime =?,fsch_as_id=?,fsch_tran=?, fsch_status=? 
				WHERE fsch_id=?";	
		$this->db->query($sql, array($this->fsch_datetime,$this->fsch_as_id,$this->fsch_tran,$this->fsch_status, $this->fsch_id));
	}
	
	
	// add your functions here

} // end class M_attend_finish_school
?>