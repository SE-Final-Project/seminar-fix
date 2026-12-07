<?php
	/*
		Description for Model : Command for ppm_program
		Last Update By :Nutchapon Lohitrut
		Last Update : 6/03/2560
	*/
?>
<?php 
include_once("Oppms_model.php");
class M_ppm_dashborad extends OPPMS_Model {
	
	public $pj_id;	
	public $pj_std_id;	
	public $pg_pj_id;	
	public $Phase_start;	
	public $Phase_stop;	
	public $pg_chw_id;	
	public $pj_grp_id;	
	
	//########################################################
		/*--------------------------------------
			Function Name : GetInfo
			Creator : Nutchapon Lohitrut
			Last Edit By : Nutchapon Lohitrut
			Last Update : 16/02/2560
			Role : 
			References : 1.
			Variable : -  
		---------------------------------------*/ 
		public function Get_info(){ 
			$sql = "SELECT pj_std_id,UsName,UsLogin,DATE(pj_date) AS date,pj_name FROM ".$this->oppms->database.".ppm_project INNER JOIN ums_oppmsdb.umuser ON pj_std_id = UsLogin 
			WHERE pj_std_id = ? AND pj_id = ?" ;
			return $this->oppms->query($sql,array($this->pj_std_id,$this->pj_id));
		}
	//########################################################
	
		public function Get_Time(){ 
			/*Actual Development Time*/
			$Actual_time = "TRUNCATE(TIME_TO_SEC(psp_time_a)/60,2) AS time_actual,TRUNCATE(TIME_TO_SEC(psp_time_e)/60,2) AS time_estimate";
			/*Actual Size */
			$Actual_size = "psp_loc_base,psp_loc_a,psp_loc_e";
			/*Composite Time Estimating Accuracy */
			//$Percent_Estimate_time = "TRUNCATE((TIME_TO_SEC(TIMEDIFF(psp_time_a,psp_time_e))/psp_time_e)*100,2)AS Percent_Estimate_Error_time";
			$Percent_Estimate_time = "IF (TRUNCATE((TIME_TO_SEC(TIMEDIFF(psp_time_a,psp_time_e))/psp_time_e)*100,2) is not NULL,TRUNCATE((TIME_TO_SEC(TIMEDIFF(psp_time_a,psp_time_e))/psp_time_e)*100,2),0) AS Percent_Estimate_Error_time";
			/*Composite Size Estimating Accuracy */
		    $Percent_Estimate_size = "IF( TRUNCATE(((psp_loc_a-psp_loc_e)/psp_loc_e)*100,2) is not NULL,TRUNCATE(((psp_loc_a-psp_loc_e)/psp_loc_e)*100,2),0)AS Percent_Estimate_Error_size";
			
			$sql = "SELECT pj_id,pj_std_id,pg_id,pg_name,psp_time_e,psp_time_a,".$Actual_time.",".$Actual_size.",".$Percent_Estimate_time.",".$Percent_Estimate_size."
					FROM ".$this->oppms->database.".ppm_program 
					INNER JOIN ".$this->oppms->database.".ppm_project ON pj_id = pg_pj_id
					INNER JOIN ppm_psp ON pg_id = psp_pg_id
					WHERE pj_id = ? and pj_std_id = ? and pg_pgs_id = 3" ;
			return $this->oppms->query($sql,array($this->pj_id,$this->pj_std_id));
		}
		
		
		//########################################################
		/*--------------------------------------
			Function Name : Get_time_summary
			Creator : Nutchapon Lohitrut
			Last Edit By : Nutchapon Lohitrut
			Last Update : 16/02/2560
			Role : 
			References : 1.
			Variable : -  
		---------------------------------------*/ 
		public function Get_time_summary(){ 
			$sql = "SELECT SUM(TIME_TO_SEC(sum_time)) AS time 
					FROM ".$this->oppms->database.".ppm_project 
					LEFT JOIN ppm_summary ON pj_id = sum_pj_id
					WHERE pj_id = ?
					GROUP BY sum_phs_id ";
			return $this->oppms->query($sql,array($this->pj_id));
		}
		//########################################################
		
		//########################################################
		/*--------------------------------------
			Function Name : Get_defect_summary
			Creator : Nutchapon Lohitrut
			Last Edit By : Nutchapon Lohitrut
			Last Update : 16/02/2560
			Role : 
			References : 1.
			Variable : -  
		---------------------------------------*/ 
		public function Get_defect_summary(){ 
			$sql = "SELECT 
						pj.pj_id,pj.pj_std_id,pj.pj_name,
						pg.pg_id,pg.pg_name,
						COUNT(CASE dfl.dfl_dft_id when 1 then 1 else NULL end) as d10,
						COUNT(CASE dfl.dfl_dft_id when 2 then 1 else NULL end) as d20,
						COUNT(CASE dfl.dfl_dft_id when 3 then 1 else NULL end) as d30,
						COUNT(CASE dfl.dfl_dft_id when 4 then 1 else NULL end) as d40,
						COUNT(CASE dfl.dfl_dft_id when 5 then 1 else NULL end) as d50,
						COUNT(CASE dfl.dfl_dft_id when 6 then 1 else NULL end) as d60,
						COUNT(CASE dfl.dfl_dft_id when 7 then 1 else NULL end) as d70,
						COUNT(CASE dfl.dfl_dft_id when 8 then 1 else NULL end) as d80,
						COUNT(CASE dfl.dfl_dft_id when 9 then 1 else NULL end) as d90,
						COUNT(CASE dfl.dfl_dft_id when 10 then 1 else NULL end) as d100
				
					FROM ppm_project AS pj
					
					LEFT JOIN ppm_program AS pg ON pj.pj_id = pg.pg_pj_id
					LEFT JOIN ppm_time_log AS timl ON timl.timl_pg_id = pg.pg_id
					LEFT JOIN ppm_defect_log AS dfl ON dfl.dfl_timl_id = timl.timl_id
					LEFT JOIN ppm_defect_type AS dft ON dft.dft_id = dfl.dfl_dft_id
					WHERE pj_id = ? AND dfl_status = 'Yes'
					GROUP BY pj.pj_id";
			return $this->oppms->query($sql,array($this->pj_id));
		}
		//########################################################	
		
		//########################################################
		/*--------------------------------------
			Function Name : GetProgramById_Time_compile
			Creator : Nutchapon Lohitrut
			Last Edit By : Nutchapon Lohitrut
			Last Update : 23/02/2560
			Role : GetPercent time compile in Program 
			References : 1.Program
			Variable : -  
		---------------------------------------*/ 
		public function GetProgramById_time_compile(){ 
			$sql = "SELECT pj_id,pj_std_id,pg_id,pg_name,
					SUM(TIME_TO_SEC(timl_delta)) AS compile_time,
					TRUNCATE(((SUM(TIME_TO_SEC(timl_delta))/TIME_TO_SEC(psp_time_a))*100),2) AS result
						FROM ".$this->oppms->database.".ppm_program
						INNER JOIN ".$this->oppms->database.".ppm_project ON pj_id = pg_pj_id
						INNER JOIN ".$this->oppms->database.".ppm_psp ON pg_id = psp_pg_id
						INNER JOIN ".$this->oppms->database.".ppm_time_log ON pg_id = timl_pg_id
					WHERE pg_pj_id = ? and pj_std_id = ? and pg_pgs_id = 3 and timl_phs_id = 4
					GROUP BY pg_id" ;
			return $this->oppms->query($sql,array($this->pj_id,$this->pj_std_id));
		}
		//########################################################
		
		
		//########################################################
		/*--------------------------------------
			Function Name : GetProgramById_Time_test
			Creator : Nutchapon Lohitrut
			Last Edit By : Nutchapon Lohitrut
			Last Update : 24/02/2560
			Role : GetPercent time test in Program 
			References : 1.Program
			Variable : -  
		---------------------------------------*/ 
		public function GetProgramById_time_test(){ 
			$sql = "SELECT pj_id,pj_std_id,pg_id,pg_name,
					SUM(TIME_TO_SEC(timl_delta)) AS test_time,
					TRUNCATE(((SUM(TIME_TO_SEC(timl_delta))/TIME_TO_SEC(psp_time_a))*100),2) AS result
						FROM ".$this->oppms->database.".ppm_program
						INNER JOIN ".$this->oppms->database.".ppm_project ON pj_id = pg_pj_id
						INNER JOIN ".$this->oppms->database.".ppm_psp ON pg_id = psp_pg_id
						INNER JOIN ".$this->oppms->database.".ppm_time_log ON pg_id = timl_pg_id
					WHERE pg_pj_id = ? and pj_std_id = ? and pg_pgs_id = 3 and timl_phs_id = 5
					GROUP BY pg_id" ;
			return $this->oppms->query($sql,array($this->pj_id,$this->pj_std_id));
		}
		//########################################################
		public function GetLocHour(){
			$sql = "SELECT pj_id,pj_std_id,pg_id,TRUNCATE(SUM(psp_loc_a)/(SUM(TIME_TO_SEC(psp_time_a))/3600),2) AS result,TRUNCATE(SUM(TIME_TO_SEC(psp_time_a))/60,2) AS Time_minute,TRUNCATE(SUM(TIME_TO_SEC(psp_time_e))/60,2) AS Time_minute_e,SUM(psp_loc_a) AS LOC_A,SUM(psp_loc_e) AS LOC_E
											FROM ppm_program
											INNER JOIN ppm_project ON pj_id = pg_pj_id
											INNER JOIN ppm_psp ON pg_id = psp_pg_id
						WHERE pg_pj_id = ? and pj_std_id = ? and pg_pgs_id = 3 ";
				return $this->oppms->query($sql,array($this->pj_id,$this->pj_std_id));
		}
		
		
		/*##########################################################################################QUERY ALL WITH GRP_ID #####################################################################################################################################################*/
		public function GetSummaryTimeActual(){
			$sql = "SELECT pg_id,pg_seq_id,pj_name,pg_name,
						AVG(TRUNCATE(TIME_TO_SEC(psp_time_a)/60,2)) AS time_actual_avg,
						MAX(TRUNCATE(TIME_TO_SEC(psp_time_a)/60,2)) AS time_actual_max,
						MIN(TRUNCATE(TIME_TO_SEC(psp_time_a)/60,2)) AS time_actual_min,
						TRUNCATE(AVG (IF (TRUNCATE((TIME_TO_SEC(TIMEDIFF(psp_time_a,psp_time_e))/psp_time_e)*100,2) is not NULL,TRUNCATE((TIME_TO_SEC(TIMEDIFF(psp_time_a,psp_time_e))/psp_time_e)*100,2),0)),2) AS Percent_Estimate_Error_time_AVG,
						MIN(IF (TRUNCATE((TIME_TO_SEC(TIMEDIFF(psp_time_a,psp_time_e))/psp_time_e)*100,2) is not NULL,TRUNCATE((TIME_TO_SEC(TIMEDIFF(psp_time_a,psp_time_e))/psp_time_e)*100,2),0)) AS Percent_Estimate_Error_time_min,
						MAX(IF (TRUNCATE((TIME_TO_SEC(TIMEDIFF(psp_time_a,psp_time_e))/psp_time_e)*100,2) is not NULL,TRUNCATE((TIME_TO_SEC(TIMEDIFF(psp_time_a,psp_time_e))/psp_time_e)*100,2),0)) AS Percent_Estimate_Error_time_max
						
						FROM ".$this->oppms->database.".ppm_project 
						INNER JOIN ".$this->oppms->database.".ppm_program ON pj_id = pg_pj_id
						INNER JOIN ".$this->oppms->database.".ppm_psp ON pg_id = psp_pg_id
						WHERE  pg_pgs_id = 3 AND pj_grp_id = ?
						GROUP BY pg_seq_id
						ORDER BY pg_id,pg_seq_id";
			return $this->oppms->query($sql,array($this->pj_grp_id));
		}
		
		public function GetSummarySizeActual(){
			$sql = "SELECT pg_id,pg_seq_id,pj_name,pg_name,
						MAX(psp_loc_a) AS loc_a_max,
						MIN(psp_loc_a) AS loc_a_min,
						TRUNCATE(AVG(psp_loc_a),2) AS loc_a_avg,
						
						MAX(IF( TRUNCATE(((psp_loc_a-psp_loc_e)/psp_loc_e)*100,2) is not NULL,TRUNCATE(((psp_loc_a-psp_loc_e)/psp_loc_e)*100,2),0)) AS Percent_Estimate_Error_size_max,
						MIN(IF( TRUNCATE(((psp_loc_a-psp_loc_e)/psp_loc_e)*100,2) is not NULL,TRUNCATE(((psp_loc_a-psp_loc_e)/psp_loc_e)*100,2),0)) AS Percent_Estimate_Error_size_min,
						AVG(IF( TRUNCATE(((psp_loc_a-psp_loc_e)/psp_loc_e)*100,2) is not NULL,TRUNCATE(((psp_loc_a-psp_loc_e)/psp_loc_e)*100,2),0)) AS Percent_Estimate_Error_size_avg
						
						FROM ".$this->oppms->database.".ppm_project 
						INNER JOIN ".$this->oppms->database.".ppm_program ON pj_id = pg_pj_id
						INNER JOIN ".$this->oppms->database.".ppm_psp ON pg_id = psp_pg_id
						WHERE  pg_pgs_id = 3 AND pj_grp_id = ?
						GROUP BY pg_seq_id
						ORDER BY pg_id,pg_seq_id";
			return $this->oppms->query($sql,array($this->pj_grp_id));
		}
		
		public function GetSummaryDefectActual(){
			$sql = "SELECT pg_id,pg_seq_id,pj_name,pg_name,
						COUNT(CASE dfl_dft_id when 1 then 1 else NULL end) as d10,
						COUNT(CASE dfl_dft_id when 2 then 1 else NULL end) as d20,
						COUNT(CASE dfl_dft_id when 3 then 1 else NULL end) as d30,
						COUNT(CASE dfl_dft_id when 4 then 1 else NULL end) as d40,
						COUNT(CASE dfl_dft_id when 5 then 1 else NULL end) as d50,
						COUNT(CASE dfl_dft_id when 6 then 1 else NULL end) as d60,
						COUNT(CASE dfl_dft_id when 7 then 1 else NULL end) as d70,
						COUNT(CASE dfl_dft_id when 8 then 1 else NULL end) as d80,
						COUNT(CASE dfl_dft_id when 9 then 1 else NULL end) as d90,
						COUNT(CASE dfl_dft_id when 10 then 1 else NULL end) as d100
						
						FROM ".$this->oppms->database.".ppm_project 
						INNER JOIN ".$this->oppms->database.".ppm_program ON pj_id = pg_pj_id
						INNER JOIN ".$this->oppms->database.".ppm_psp ON pg_id = psp_pg_id
						INNER JOIN ".$this->oppms->database.".ppm_time_log  ON timl_pg_id = pg_id
						INNER JOIN ".$this->oppms->database.".ppm_defect_log  ON dfl_timl_id = timl_id
						INNER JOIN ".$this->oppms->database.".ppm_defect_type  ON dft_id = dfl_dft_id
						WHERE  pg_pgs_id = 3 AND pj_grp_id = ?
						GROUP BY pg_seq_id
						ORDER BY pg_id,pg_seq_id";
			return $this->oppms->query($sql,array($this->pj_grp_id));
		}
		
		public function GetTimeCompile_avg(){
			$sql = "SELECT pg_id,pg_seq_id,pj_name,pg_name,
						TRUNCATE(AVG(result),2) AS Time_compile_avg,
						TRUNCATE(MAX(result),2) AS Time_compile_max,
						TRUNCATE(MIN(result),2) AS Time_compile_min
						FROM
						(
							SELECT pg_id,pg_seq_id,pj_name,pg_name,
						
								SUM(TIME_TO_SEC(timl_delta)) AS compile_time,
								TIME_TO_SEC(psp_time_a) AS time_a,
								
								SUM((TIME_TO_SEC(timl_delta))/TIME_TO_SEC(psp_time_a))*100 AS result
								
									FROM ppm_project 
									INNER JOIN ppm_program ON pj_id = pg_pj_id
									INNER JOIN ppm_psp ON pg_id = psp_pg_id
									INNER JOIN ppm_time_log ON pg_id = timl_pg_id
									WHERE  pg_pgs_id = 3 AND pj_grp_id = ? AND  timl_phs_id = 4 
									GROUP BY pg_seq_id,pj_std_id
									ORDER BY pj_std_id,pg_id,pg_seq_id
						)inner_query
					GROUP BY inner_query.pg_seq_id";
			return $this->oppms->query($sql,array($this->pj_grp_id));	
		}
		
		public function GetTimeTest_avg(){
			$sql = "SELECT pg_id,pg_seq_id,pj_name,pg_name,
						TRUNCATE(AVG(result),2) AS Time_test_avg,
						TRUNCATE(MAX(result),2) AS Time_test_max,
						TRUNCATE(MIN(result),2) AS Time_test_min
						FROM
						(
							SELECT pg_id,pg_seq_id,pj_name,pg_name,
						
								SUM(TIME_TO_SEC(timl_delta)) AS compile_time,
								TIME_TO_SEC(psp_time_a) AS time_a,
								
								SUM((TIME_TO_SEC(timl_delta))/TIME_TO_SEC(psp_time_a))*100 AS result
								
									FROM ppm_project 
									INNER JOIN ppm_program ON pj_id = pg_pj_id
									INNER JOIN ppm_psp ON pg_id = psp_pg_id
									INNER JOIN ppm_time_log ON pg_id = timl_pg_id
									WHERE  pg_pgs_id = 3 AND pj_grp_id = ? AND  timl_phs_id = 5 
									GROUP BY pg_seq_id,pj_std_id
									ORDER BY pj_std_id,pg_id,pg_seq_id
						)inner_query
					GROUP BY inner_query.pg_seq_id";
			return $this->oppms->query($sql,array($this->pj_grp_id));	
		}
		
		public function GetAppraisaltoFailureRatio(){
			$sql = "SELECT pg_seq_id,pj_name,pg_name,
						TRUNCATE(AVG(result),2) AS ras_avg,
						TRUNCATE(MAX(result),2) AS ras_max,
						TRUNCATE(MIN(result),2) AS ras_min
						FROM
						(
								SELECT pj_id,pj_std_id,pg_id,pg_name,pg_seq_id,pj_name,
											COALESCE(TRUNCATE((SUM(IF(timl_phs_id = 4,TIME_TO_SEC(timl_delta),0)) + SUM(IF(timl_phs_id = 5,TIME_TO_SEC(timl_delta),0)))/(SUM(IF(timl_phs_id = 7,TIME_TO_SEC(timl_delta),0)) + SUM(IF(timl_phs_id = 8,TIME_TO_SEC(timl_delta),0))),2),0) AS result
																FROM ppm_program
																INNER JOIN ppm_project ON pj_id = pg_pj_id
																INNER JOIN ppm_psp ON pg_id = psp_pg_id
																LEFT JOIN ppm_time_log ON pg_id = timl_pg_id
											WHERE pg_pgs_id = 3 AND pj_grp_id = ?  
											GROUP BY pg_id
											ORDER BY pj_std_id,pg_seq_id
						)inner_query
						GROUP BY inner_query.pg_seq_id";
			return $this->oppms->query($sql,array($this->pj_grp_id));			
		}
	
	
}
?>