<?php
	/*
		Description for Model : Model for
		Last Update By : Chotiros Buncharoen
		Last Update : 02/10/2558
	*/
?>
<?php
	include_once("Da_ppm_mainreport.php");
	class M_ppm_mainreport extends Da_ppm_mainreport {

		public $timl_pg_id;
		public $pg_id;
		//########################################################
		/*--------------------------------------
			Function Name : Selecttimeperphase
			Creator : Chotiros Buncharoen
			Last Update : 26/09/2558
			Role : Get data
			References : 1.Report
			Variable :
		---------------------------------------*/
		public function Selecttimeperphase($pg_id){
			$sql = "SELECT TIME_TO_SEC(sum_time) as timesec,phs_name
					FROM ".$this->oppms->database.".ppm_summary
					INNER JOIN ".$this->oppms->database.".ppm_phase ON sum_phs_id = phs_id
					WHERE sum_pg_id = ?";
		 	return $this->oppms->query($sql,array($pg_id));
		}

		//########################################################

		//########################################################
		/*--------------------------------------
			Function Name : GetEstimateByProgramId
			Creator : Anupun Suwankornkij
			Last Edit By : Pakkaphon Phongpadit
			Last Update : 01/10/2558
			Role : Get data
			References : 1.Report
			Variable :
		---------------------------------------*/
		public function GetEstimateByProgramId($pg_id){
			$sql = 	"SELECT TIME_TO_SEC(psp_time_e) as timeest
					 FROM ".$this->oppms->database.".ppm_psp
					 WHERE psp_pg_id = ?
					";
			return $this->oppms->query($sql,array($pg_id));
		}
		//########################################################

		//########################################################
		/*--------------------------------------
			Function Name : GetEstimateSize
			Creator : Chotiros Buncharoen
			Last Edit By : Pakkaphon Phongpadit
			Last Update : 01/10/2558
			Role : Get data
			References : 1.Report
			Variable :
		---------------------------------------*/
		function GetEstimateSize($pg_id){
			$sql = "SELECT psp_addition_a,psp_reuse_a,psp_delete_a,psp_modify_a,psp_addition_e,psp_reuse_e,psp_delete_e,psp_modify_e ,psp_loc_a,psp_loc_e,psp_loc_base
					FROM ".$this->oppms->database.".ppm_psp
					WHERE psp_pg_id = ?";
			return $this->oppms->query($sql,array($pg_id));
		}
		//########################################################

		//########################################################
		/*--------------------------------------
			Function Name : GetPartByProgramId
			Creator : Chotiros Buncharoen
			Last Edit By : Pakkaphon Phongpadit
			Last Update : 01/10/2558
			Role : Get data
			References : 1.Report
			Variable :
		---------------------------------------*/
		function GetPartByProgramId($pg_id){
			$sql = "SELECT pa_name,pa_size_e,pa_size_a
					FROM ".$this->oppms->database.".ppm_parts_additions
					INNER JOIN ".$this->oppms->database.".ppm_psp ON pa_psp_id = psp_id
					WHERE psp_pg_id = ?";
				return $this->oppms->query($sql,array($pg_id));
		}
		//########################################################

		//########################################################
		/*--------------------------------------
			Function Name : GetPartReuseByProgramId
			Creator : Chotiros Buncharoen
			Last Edit By : Pakkaphon Phongpadit
			Last Update : 01/10/2558
			Role : Get data
			References : 1.Report
			Variable :
		---------------------------------------*/
		function GetPartReuseByProgramId($pg_id){
			$sql = "SELECT rp_name,rp_size_e,rp_size_a
					FROM ".$this->oppms->database.".ppm_reused_parts
					INNER JOIN ".$this->oppms->database.".ppm_psp ON rp_psp_id = psp_id
					WHERE psp_pg_id = ?";
				return $this->oppms->query($sql,array($pg_id));
		}
		//########################################################

		//########################################################
		/*--------------------------------------
			Function Name : GetDeteilByProgramId
			Creator : Chotiros Buncharoen
			Last Edit By : Pakkaphon Phongpadit
			Last Update : 01/10/2558
			Role : Get data
			References : 1.Report
			Variable :
		---------------------------------------*/
		public function GetDeteilByProgramId($pg_id){
			$sql = "
					SELECT ppm_program.*,ppm_project.*
					,UsName,DATE_FORMAT(pg_date,'%Y-%m-%d') as date_start
					FROM ".$this->oppms->database.".ppm_program
					INNER JOIN ".$this->oppms->database.".ppm_project  ON pg_pj_id = pj_id
					INNER JOIN ums_tsp58_se.umuser ON pj_std_id = UsLogin
					WHERE pg_id = ?";
					 echo $sql;
			$result = $this->oppms->query($sql,array($pg_id));
			// echo gettype($result);
			var_dump($result);
			return $result;
		}
		//########################################################

		//########################################################
		/*--------------------------------------
			Function Name : GetTotalTimeByProgramId
			Creator : Chotiros Buncharoen
			Last Edit By : Pakkaphon Phongpadit
			Last Update : 01/10/2558
			Role : Get data
			References : 1.Report
			Variable :
		---------------------------------------*/
		public function GetTotalTimeByProgramId($pg_id){
			$sql = "SELECT SEC_TO_TIME(sum(TIME_TO_SEC(psp_time_a))) as total_time
					FROM ".$this->oppms->database.".ppm_psp
					WHERE psp_pg_id = ?
					";
			return $this->oppms->query($sql,array($pg_id));
		}
		//########################################################

		//########################################################
		/*--------------------------------------
			Function Name : GetTotalTimeEstimateByProgramId
			Creator : Chotiros Buncharoen
			Last Edit By : Pakkaphon Phongpadit
			Last Update : 01/10/2558
			Role : Get data
			References : 1.Report
			Variable :
		---------------------------------------*/
		public function GetTotalTimeEstimateByProgramId($pg_id){
			$sql = 	"SELECT SEC_TO_TIME(sum(TIME_TO_SEC(psp_time_e))) as total_time
					 FROM ".$this->oppms->database.".ppm_psp
					 WHERE psp_pg_id = ?
					";
			return $this->oppms->query($sql,array($pg_id));
		}
		//########################################################

		//########################################################
		/*--------------------------------------
			Function Name : GetTotalTimeEstimateByProgramId
			Creator : Pharnuwat Phetampai
			Last Edit By : Pharnuwat Phetampai
			Last Update : 02/12/2558
			Role : Get data
			References : 1.Report
			Variable :
		---------------------------------------*/
		public function GetSchedule($pg_id){
			$sql = 	"SELECT sch_date_start,sch_date_stop,sch_week,sch_ph,sch_cph,sch_ah_decimal,sch_cah,sch_pv,sch_cpv,sch_ev,sch_cev
					FROM ".$this->oppms->database.".ppm_schedule
					WHERE sch_pg_id = ?
					";
			return $this->oppms->query($sql,array($pg_id));
		}
		//########################################################

		//########################################################
		/*--------------------------------------
			Function Name : GetTotalTimeEstimateByProgramId
			Creator : Pharnuwat Phetampai
			Last Edit By : Pharnuwat Phetampai
			Last Update : 02/12/2558
			Role : Get data
			References : 1.Report
			Variable :
		---------------------------------------*/
		public function GetTask($pg_id){
			$sql = 	"SELECT task_name,task_week,task_ph,task_cph,task_ah_decimal,task_pv,task_cpv,task_ev,task_cev,task_aw,task_seq
					FROM ".$this->oppms->database.".ppm_task
					WHERE task_pg_id = ?
					";
			return $this->oppms->query($sql,array($pg_id));
		}
		//########################################################

		public function GetLocByProgramId($pg_id){
			$sql = "SELECT
										sum(ploc_blank) as loc_blank,
										sum(ploc_loc) as loc_code,
							            sum(ploc_comment) as loc_comment,
							            CONCAT(ploc_language,' (',sum(ploc_num_files),')') as loc_language
							FROM ".$this->oppms->database.".ppm_loc
							WHERE ploc_pg_id = ?
							GROUP BY ploc_language";
			return $this->oppms->query($sql,array($pg_id));
		}

	}
