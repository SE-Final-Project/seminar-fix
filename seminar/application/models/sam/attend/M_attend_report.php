<?php
include_once("M_attend_school.php");
class M_attend_report extends M_attend_school {

	function summary_daily_class($start_date,$end_date,$std_acyear='',$std_year='',$std_group=''){
		$date_now = date('Y-m-d');
		HR_gendate_yeartype_date($date_now,3,$start_date_edu,$end_date_edu);
		list($year_edu,$month_edu,$day_edu) = explode('-',$start_date_edu);
		$where = "";
		// if($std_acyear != ""){
			// $where .= " AND sg_ac_year = '".$std_acyear."'";
		// }
		// if($std_year != ""){
			// $where .= " AND sg_sy_id = '".$std_year."'";
		// }
		// if($std_group != ""){
			// $where .= " AND sg_name = '".$std_group."'";
		// }
		$sql = "SELECT ps_year,date(asch_datetime) as 'asch_date'
						,count(asch_as_id) as num_student
						, sum( case when asch_as_id IN (1,2) then 1 else 0 end) as num_present
						, sum( case when asch_as_id = 2 then 1 else 0 end) as num_late
						, sum( case when asch_as_id = 3 then 1 else 0 end) as num_sick_leave
						, sum( case when asch_as_id = 4 then 1 else 0 end) as num_personal_leave
						, sum( case when asch_as_id = 5 then 1 else 0 end) as num_absent
					FROM 
					{$this->dbname}.sms_person
					LEFT JOIN {$this->dbname}.attend_school ON asch_std_id = ps_id 
						AND date(asch_datetime) BETWEEN '$start_date' AND '$end_date'
						#AND date(asch_datetime) BETWEEN '2019-12-03' AND '2019-12-12'
					LEFT JOIN {$this->dbname}.attend_status ON as_id = asch_as_id
					WHERE 1=1 AND ps_year = $year_edu
					GROUP BY date(asch_datetime) DESC	".$where;	
		// $sql = "SELECT sy_id, sg_name,sy_th as year, sg_name  as class
						// , count(sgs_std_id) as num_student
						// , sum( case when asch_as_id = 1 then 1 else 0 end) as num_present
						// , sum( case when asch_as_id = 2 then 1 else 0 end) as num_late
						// , sum( case when asch_as_id = 3 then 1 else 0 end) as num_sick_leave
						// , sum( case when asch_as_id = 4 then 1 else 0 end) as num_personal_leave
						// , sum( case when asch_as_id = 5 then 1 else 0 end) as num_absent
					// FROM {$this->dbname}.attend_school
					// LEFT JOIN {$this->dbname}.attend_finish_school ON fsch_std_id = asch_std_id 
						// AND date(asch_datetime) = date(fsch_datetime)
					// LEFT JOIN {$this->dbname}.attend_status ON as_id = asch_as_id
					// INNER JOIN {$this->dbname}.student ON asch_std_id = std_id
					// INNER JOIN {$this->dbname}.study_group_student ON sgs_std_id = asch_std_id
					// INNER JOIN {$this->dbname}.study_group ON sgs_sg_id = sg_id
					// INNER JOIN {$this->dbname}.study_year ON sy_id = sg_sy_id
					// INNER JOIN {$this->dbname}.rg_TermConfig 
						// ON date(asch_datetime) BETWEEN tmcFrDate AND tmcToDate 
						// AND sg_ac_year = tmcAcY AND sg_cur_id = tmcCurId AND sg_sy_id = tmcSyId
					// LEFT JOIN {$this->hr_dbname}.hr_prefix ON pf_id = std_pf_id
					// WHERE date(asch_datetime) BETWEEN '$start_date' AND '$end_date' 
						// ".$where."
					// group by sg_id
					// order by sy_id, sg_name";
				
		$query = $this->db->query($sql);
		return $query;
	} // summary_daily_class

 	function summary_daily($start_date,$end_date ,$sg_ac_year='',$sg_sy_id='',$sg_name=''){
		$where = "";
		$where_tmc = "";
		// if($sg_ac_year != ""){
			// $where .= " AND sg_ac_year = '".$sg_ac_year."'";
			// $where_tmc .= " AND tmcAcY = '".$sg_ac_year."'";
		// }
		// if($sg_sy_id != ""){
			// $where .= " AND sg_sy_id = '".$sg_sy_id."'";
			// $where_tmc .= " AND tmcSyId = '".$sg_sy_id."'";
		// }
		// if($sg_name != ""){
			// $where .= " AND sg_name = '".$sg_name."'"; 
		// }
		$sql = "
					select *
					from (
					SELECT  
						date(asch_datetime) as asch_date
						, count(distinct asch_std_id) as num_student
						, count( distinct case when asch_as_id IN (1,2) then asch_std_id  end) as num_present
						, count( distinct case when asch_as_id = 2 then asch_std_id end) as num_late
						, count( distinct case when asch_as_id = 3 then asch_std_id end) as num_sick_leave
						, count( distinct case when asch_as_id = 4 then asch_std_id end) as num_personal_leave
						, count( distinct case when asch_as_id = 5 then asch_std_id  end) as num_absent
					FROM {$this->dbname}.sms_person
					
					LEFT JOIN {$this->dbname}.attend_school ON asch_std_id = ps_id 
						AND date(asch_datetime) BETWEEN '{$start_date}' AND '{$end_date}'  
					LEFT JOIN {$this->dbname}.attend_status ON as_id = asch_as_id
					WHERE 1=1 
						".$where."
					group by asch_date having asch_date  IS NOT NULL
					) sq1 
					left join {$this->dbname}.attend_late_time on alt_date = asch_date
					order by asch_date";		
 
		$query = $this->db->query($sql);
		return $query;
	} // summary_daily_class

	// function get_all_stu_year(){
		// $date_now = date('Y-m-d');
		// HR_gendate_yeartype_date($date_now,3,$start_date_edu,$end_date_edu);
		// list($year_edu,$month_edu,$day_edu) = explode('-',$start_date_edu);
		// $sql = "SELECT * FROM {$this->dbname}.sms_person WHERE ps_year = $year_edu
				// ";
		// $query = $this->db->query($sql);
		// return $query;
	// }
	
	function insert_daily_absent($date_absent)
	{
		$sql = "
			INSERT INTO {$this->dbname}.attend_school (asch_std_id, asch_datetime, asch_as_id, asch_tran ) 
			SELECT sgs_std_id, '{$date_absent}', '5', '0'
			FROM 					
				(
					select tmcAcY, tmcCurId, tmcSyId
					from {$this->dbname}.rg_TermConfig 
					where  '{$date_absent}'  BETWEEN tmcFrDate AND tmcToDate  
					group by tmcAcY, tmcCurId, tmcSyId
				) tmc
			INNER JOIN {$this->dbname}.study_group 
					ON sg_ac_year = tmcAcY AND sg_cur_id = tmcCurId AND sg_sy_id = tmcSyId
			INNER JOIN {$this->dbname}.study_group_student ON sgs_sg_id = sg_id 
			LEFT JOIN {$this->dbname}.attend_school ON sgs_std_id = asch_std_id	
				and  date(asch_datetime) = '{$date_absent}'
			where  asch_id IS NULL ";
		$query = $this->db->query($sql);
		return $query;
	}
	
	//function summary_daily($start_date,$end_date ,$sg_ac_year='',$sg_sy_id='',$sg_name=''){
	function summary_report_by_std($start_date,$end_date ,$asch_std_id){
		
			$sql = "SELECT date(asch_datetime) as asch_date 
					, month(asch_datetime) as asch_month 
					, time(asch_datetime) as asch_time 
					, count(distinct asch_id) as num_student 
					, count( distinct case when asch_as_id IN (1,2) then asch_id end) as num_present 
					, count( distinct case when asch_as_id = 2 then asch_id end) as num_late 
					, count( distinct case when asch_as_id = 3 then asch_id end) as num_sick_leave 
					, count( distinct case when asch_as_id = 4 then asch_id end) as num_personal_leave 
					, count( distinct case when asch_as_id = 5 then asch_id end) as num_absent 
					FROM 
						( select tmcAcY, tmcCurId, tmcSyId from {$this->dbname}.rg_TermConfig where '{$start_date}' BETWEEN tmcFrDate AND tmcToDate OR '{$end_date}' BETWEEN tmcFrDate AND tmcToDate group by tmcAcY, tmcCurId, tmcSyId ) tmc
						 INNER JOIN {$this->dbname}.study_group ON sg_ac_year = tmcAcY AND sg_cur_id = tmcCurId AND sg_sy_id = tmcSyId 
						 INNER JOIN {$this->dbname}.study_group_student ON sgs_sg_id = sg_id 
						 INNER JOIN {$this->dbname}.study_year ON sy_id = sg_sy_id	
						 LEFT JOIN {$this->dbname}.attend_school ON asch_std_id = sgs_std_id AND date(asch_datetime) BETWEEN '{$start_date}' AND '{$end_date}' 
						 LEFT JOIN {$this->dbname}.attend_status ON as_id = asch_as_id 
						WHERE 1=1 AND sgs_std_id = {$asch_std_id}  
						group by month(asch_date) order by asch_date";
 
		$query = $this->db->query($sql);
		return $query;
	} // summary_daily_class
	
	function summary_std_report_by_class($start_date,$end_date,$sg_id){
	
		$sql = "SELECT  date(asch_datetime) as asch_date 
				, sgs_std_id
				,  month(asch_datetime) as asch_month 
				, time(asch_datetime) as asch_time 
				, count(distinct asch_id) as num_student 
				, count( distinct case when asch_as_id IN (1,2) then asch_id end) as num_present 
				, count( distinct case when asch_as_id = 2 then asch_id end) as num_late 
				, count( distinct case when asch_as_id = 3 then asch_id end) as num_sick_leave 
				, count( distinct case when asch_as_id = 4 then asch_id end) as num_personal_leave 
				, count( distinct case when asch_as_id = 5 then asch_id end) as num_absent 
				FROM 
					( select tmcAcY, tmcCurId, tmcSyId from rg_TermConfig where '{$start_date}' BETWEEN tmcFrDate AND tmcToDate OR '{$end_date}' BETWEEN tmcFrDate AND tmcToDate group by tmcAcY, tmcCurId, tmcSyId ) tmc
					 INNER JOIN study_group ON sg_ac_year = tmcAcY AND sg_cur_id = tmcCurId AND sg_sy_id = tmcSyId 
					 INNER JOIN study_group_student ON sgs_sg_id = sg_id 
					 INNER JOIN study_year ON sy_id = sg_sy_id	
					 LEFT JOIN attend_school ON asch_std_id = sgs_std_id AND date(asch_datetime) BETWEEN '{$start_date}' AND '{$end_date}'
					 LEFT JOIN attend_status ON as_id = asch_as_id 
					WHERE 1=1 AND sg_id = '{$sg_id}'
					group by sgs_std_id 
					order by sgs_std_id";
		$query = $this->db->query($sql);
		return $query;
	}// summary_std_report_by_class
	
	
	
	function get_report_test(){
		$sql = "SELECT ps_code,ps_name,date(asch_datetime) as 'date',as_th 
				FROM {$this->dbname}.attend_school 
				LEFT JOIN {$this->dbname}.sms_person on ps_id = asch_std_id
				LEFT JOIN {$this->dbname}.attend_status on asch_as_id = as_id
				WHERE date(asch_datetime) = CURDATE() #AND asch_as_id = 5
				ORDER BY as_id DESC";
		$query = $this->db->query($sql);
		return $query;
	}
	
	/* report excel */
	function get_all_stu_year(){
		$date_now = date('Y-m-d');
		HR_gendate_yeartype_date($date_now,3,$start_date_edu,$end_date_edu);
		list($year_edu,$month_edu,$day_edu) = explode('-',$start_date_edu);
		$sql = "SELECT * FROM {$this->dbname}.sms_person WHERE ps_year = $year_edu ORDER BY ps_code ASC
				";
		$query = $this->db->query($sql);
		return $query;
	}
	
	/* report excel */
	function get_date_year(){
		$date_now = date('Y-m-d');
		HR_gendate_yeartype_date($date_now,3,$start_date_edu,$end_date_edu);
		list($year_edu,$month_edu,$day_edu) = explode('-',$start_date_edu);
		$sql = "SELECT date(asch_datetime) AS stu_date_head 
					FROM {$this->dbname}.sms_person 
					LEFT JOIN {$this->dbname}.attend_school on ps_id = asch_std_id
					WHERE ps_year = $year_edu 
					GROUP BY date(asch_datetime)
					ORDER BY date(asch_datetime) ASC
				";
		$query = $this->db->query($sql);
		return $query;
	}
	
	/* report excel */
	function get_atten_report($ps_id){
		$date_now = date('Y-m-d');
		HR_gendate_yeartype_date($date_now,3,$start_date_edu,$end_date_edu);
		list($year_edu,$month_edu,$day_edu) = explode('-',$start_date_edu);
		$sql = "SELECT *,date(asch_datetime) AS stu_date
					FROM {$this->dbname}.sms_person
					LEFT JOIN {$this->dbname}.attend_school on ps_id = asch_std_id
					LEFT JOIN {$this->dbname}.attend_status on asch_as_id = as_id
					WHERE ps_year = $year_edu AND ps_id = $ps_id
					ORDER BY date(asch_datetime) ASC";
		$query = $this->db->query($sql);
		return $query;
	}
} // end class M_attend_report
?>