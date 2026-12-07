<?php
	/*
		Description for Model : Command for ppm_program
		Last Update By :Nutchapon Lohitrut
		Last Update : 6/03/2560
	*/
?>
<?php 
include_once("Oppms_model.php");
class M_ppm_summary_report extends OPPMS_Model {
	
	public $pj_id;	
	public $pj_std_id;	
	public $pg_pj_id;	
	public $Phase_start;	
	public $Phase_stop;	
	public $pg_chw_id;	
		//########################################################
		/*--------------------------------------
			Function Name : GetProgramById_Status
			Creator : Nutchapon Lohitrut
			Last Edit By : Nutchapon Lohitrut
			Last Update : 16/02/2560
			Role : Get data program follow id project and id user and complete
			References : 1.Program
			Variable : -  
		---------------------------------------*/ 
		public function GetProgramById_Status(){ 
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
					WHERE pg_pj_id = ? and pj_std_id = ? and pg_pgs_id = 3" ;
			return $this->oppms->query($sql,array($this->pg_pj_id,$this->session->userdata('UsLogin')));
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
			return $this->oppms->query($sql,array($this->pg_pj_id,$this->session->userdata('UsLogin')));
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
			return $this->oppms->query($sql,array($this->pg_pj_id,$this->session->userdata('UsLogin')));
		}
		//########################################################
		
		//########################################################
		/*--------------------------------------
			Function Name : Yield
			Creator : Nutchapon Lohitrut
			Last Edit By : Nutchapon Lohitrut
			Last Update : 06/03/2560
			Role : GetPercent Yield
			References : 1.Program
			Variable : -  
		---------------------------------------*/ 
		public function GetYield(){ 
			$sql = "SELECT 
						pj_id,pj_std_id,pg_id,pg_name,
						COALESCE (TRUNCATE((SUM(IF(dfl_inject_phs_id BETWEEN 1 AND 3 AND dfl_remove_phs_id BETWEEN 1 AND 3,1,0)) / COUNT(dfl_id) )*100,2),0) AS result
							FROM ".$this->oppms->database.".ppm_program
							INNER JOIN ".$this->oppms->database.".ppm_project ON pj_id = pg_pj_id
							INNER JOIN ".$this->oppms->database.".ppm_psp ON pg_id = psp_pg_id
							LEFT JOIN ".$this->oppms->database.".ppm_defect_log ON pg_id = dfl_pg_id
					WHERE pg_pj_id = ? and pj_std_id = ? and pg_pgs_id = 3
					GROUP BY pg_id" ;
			return $this->oppms->query($sql,array($this->pg_pj_id,$this->session->userdata('UsLogin')));
		}
		//########################################################
		
		//########################################################
		/*--------------------------------------
			Function Name : Yield
			Creator : Nutchapon Lohitrut
			Last Edit By : Nutchapon Lohitrut
			Last Update : 06/03/2560
			Role : GetPercent Yield
			References : 1.Program
			Variable : -  
		---------------------------------------*/ 
		public function GetYield_service(){ 
			$sql = "SELECT 
						pg_name AS name,
						COALESCE (TRUNCATE((SUM(IF(dfl_inject_phs_id BETWEEN ? AND ? AND dfl_remove_phs_id BETWEEN ? AND ?,1,0)) / COUNT(dfl_id) )*100,2),0) AS y
							FROM ".$this->oppms->database.".ppm_program
							INNER JOIN ".$this->oppms->database.".ppm_project ON pj_id = pg_pj_id
							INNER JOIN ".$this->oppms->database.".ppm_psp ON pg_id = psp_pg_id
							LEFT JOIN ".$this->oppms->database.".ppm_defect_log ON pg_id = dfl_pg_id
					WHERE pg_pj_id = ? and pj_std_id = ? and pg_pgs_id = 3
					GROUP BY pg_id" ;
			return $this->oppms->query($sql,array($this->Phase_start,$this->Phase_stop,$this->Phase_start,$this->Phase_stop,$this->pg_pj_id,$this->session->userdata('UsLogin')));
		}
		//########################################################
		
		//########################################################
		/*--------------------------------------
			Function Name : Compile Defect Density
			Creator : Nutchapon Lohitrut
			Last Edit By : Nutchapon Lohitrut
			Last Update : 06/03/2560
			Role : GetPercent Compile Defect Density
			References : 1.Program
			Variable : -  
		---------------------------------------*/ 
		public function GetCompileDefectDensity(){ 
			$sql = "SELECT pj_id,pj_std_id,pg_id,pg_name,
						COALESCE(TRUNCATE((SUM(IF(dfl_remove_phs_id = 4,1,0))/psp_loc_a)*1000,2),0) AS result
											FROM ".$this->oppms->database.".ppm_program
											INNER JOIN ".$this->oppms->database.".ppm_project ON pj_id = pg_pj_id
											INNER JOIN ".$this->oppms->database.".ppm_psp ON pg_id = psp_pg_id
											LEFT JOIN ".$this->oppms->database.".ppm_defect_log ON pg_id = dfl_pg_id
						WHERE pg_pj_id = ? and pj_std_id = ? and pg_pgs_id = 3 
						GROUP BY pg_id" ;
			return $this->oppms->query($sql,array($this->pg_pj_id,$this->session->userdata('UsLogin')));
		}
		//########################################################
		
		//########################################################
		/*--------------------------------------
			Function Name : Test Defect Density
			Creator : Nutchapon Lohitrut
			Last Edit By : Nutchapon Lohitrut
			Last Update : 06/03/2560
			Role : GetPercent Test Defect Density
			References : 1.Program
			Variable : -  
		---------------------------------------*/ 
		public function GetTestDefectDensity(){ 
			$sql = "SELECT pj_id,pj_std_id,pg_id,pg_name,
						COALESCE(TRUNCATE((SUM(IF(dfl_remove_phs_id = 5,1,0))/psp_loc_a)*1000,2),0) AS result
											FROM ".$this->oppms->database.".ppm_program
											INNER JOIN ".$this->oppms->database.".ppm_project ON pj_id = pg_pj_id
											INNER JOIN ".$this->oppms->database.".ppm_psp ON pg_id = psp_pg_id
											LEFT JOIN ".$this->oppms->database.".ppm_defect_log ON pg_id = dfl_pg_id
						WHERE pg_pj_id = ? and pj_std_id = ? and pg_pgs_id = 3 
						GROUP BY pg_id" ;
			return $this->oppms->query($sql,array($this->pg_pj_id,$this->session->userdata('UsLogin')));
		}
		//########################################################
		
		//########################################################
		/*--------------------------------------
			Function Name : GetAppraisaltoFailureRatio
			Creator : Nutchapon Lohitrut
			Last Edit By : Nutchapon Lohitrut
			Last Update : 06/03/2560
			Role : GetPercent Test Defect Density
			References : 1.Program
			Variable : -  
		---------------------------------------*/ 
		public function GetAppraisaltoFailureRatio(){ 
			$sql = "SELECT pj_id,pj_std_id,pg_id,pg_name,
						COALESCE(TRUNCATE((SUM(IF(timl_phs_id = 4,TIME_TO_SEC(timl_delta),0)) + SUM(IF(timl_phs_id = 5,TIME_TO_SEC(timl_delta),0)))/(SUM(IF(timl_phs_id = 7,TIME_TO_SEC(timl_delta),0)) + SUM(IF(timl_phs_id = 8,TIME_TO_SEC(timl_delta),0))),2),0) AS result
											FROM ppm_program
											INNER JOIN ppm_project ON pj_id = pg_pj_id
											INNER JOIN ppm_psp ON pg_id = psp_pg_id
											LEFT JOIN ppm_time_log ON pg_id = timl_pg_id
						WHERE pg_pj_id = ? and pj_std_id = ? and pg_pgs_id = 3 
						GROUP BY pg_id" ;
			return $this->oppms->query($sql,array($this->pg_pj_id,$this->session->userdata('UsLogin')));
		}
		//######################################################## 
		
		
}
?>