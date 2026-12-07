<?php
	/*
		Description for Model : Command for ppm_summary
		Last Update By : Pakkaphon Phongpadit
		Last Update : 23/08/2558
	*/
	include_once('Da_ppm_summary.php');
    class M_ppm_summary extends Da_ppm_summary {
		//########################################################
		/*--------------------------------------
		Function Name : SelectSummaryByPg_id
		Creator : Pakkaphon Phongpadit
		Last Edit By : Mongkon Niyomrattana
		Last Update : -
		Role : Get data summary by id program
		References : 1.Program
		Variable : -
		---------------------------------------*/ 
		function SelectSummaryByPg_id(){
		$sql ="	SELECT pj_id,pg_id,phs_id,SEC_TO_TIME(coalesce(sum(TIME_TO_SEC(timl_delta)),0)) as total 
				FROM ".$this->oppms->database.".ppm_program
				INNER JOIN ".$this->oppms->database.".ppm_project ON pg_pj_id = pj_id
				INNER JOIN ".$this->oppms->database.".ppm_psp_phase ON pphs_pspt_id = pg_pspt_id
				INNER JOIN ".$this->oppms->database.".ppm_phase ON pphs_phs_id = phs_id
				LEFT JOIN ".$this->oppms->database.".ppm_time_log ON pg_id = timl_pg_id AND pphs_phs_id = timl_phs_id
				WHERE pg_id = ?
				GROUP BY phs_id";
		return $this->oppms->query($sql,array($this->sum_pg_id));
		}
		//#######################################################################

		//########################################################
		/*--------------------------------------
		Function Name : SelectCountByPg_id
		Creator : Pakkaphon Phongpadit
		Last Edit By : Mongkon Niyomrattana
		Last Update : -
		Role : Get count for summary by id program
		References : 1.Program
		Variable : -
		---------------------------------------*/ 
		function SelectCountByPg_id(){
		$sql ="	SELECT pj_id,pg_id,phs_id,phs_name,count(inj.dfl_inject_phs_id) as num_inject,count(rem.dfl_remove_phs_id) as num_remove
				FROM ".$this->oppms->database.".ppm_program
				INNER JOIN ".$this->oppms->database.".ppm_project ON pg_pj_id = pj_id
				INNER JOIN ".$this->oppms->database.".ppm_psp_phase ON pphs_pspt_id = pg_pspt_id
				INNER JOIN ".$this->oppms->database.".ppm_phase ON pphs_phs_id = phs_id
				LEFT JOIN ".$this->oppms->database.".ppm_defect_log as inj ON phs_id = inj.dfl_inject_phs_id AND pg_id = inj.dfl_pg_id
				LEFT JOIN ".$this->oppms->database.".ppm_defect_log as rem ON  phs_id = rem.dfl_remove_phs_id AND pg_id = rem.dfl_pg_id
				WHERE pg_id = ?
				GROUP BY phs_id";
			return $this->oppms->query($sql,array($this->sum_pg_id));
		}
		//#######################################################################
		
		//########################################################
		/*--------------------------------------
		Function Name : GetBeforeProgramByProgramId
		Creator : Pakkaphon Phongpadit
		Last Edit By : -
		Last Update : -
		Role : Get before Program 1 row by id program
		References : 1.Program
		Variable : -
		---------------------------------------*/ 
		function GetBeforeProgramByProgramId(){
			$sql = "SELECT pg_id FROM ".$this->oppms->database.".ppm_program
					WHERE pg_pj_id = ? AND pg_id < ?
					ORDER BY pg_id DESC
					LIMIT 1";
			return $this->oppms->query($sql,array($this->sum_pj_id,$this->sum_pg_id));	
		}
		//########################################################
		
		//########################################################
		/*--------------------------------------
		Function Name : GetBeforeSummaryByProgramId
		Creator : Pakkaphon Phongpadit
		Last Edit By : -
		Last Update : -
		Role : Get before summary by id program
		References : 1.Program
		Variable : -
		---------------------------------------*/ 
		function GetBeforeSummaryByProgramId($pg_id){
			$sql = "SELECT * FROM ".$this->oppms->database.".ppm_summary WHERE sum_pg_id = ?";
			return $this->oppms->query($sql,array($pg_id));	
		}
		//########################################################
		
		function GetSummaryByProgramId($pg_id){
			$sql = "SELECT * , TIME_TO_SEC(sum_time_todate) as time_todate FROM ".$this->oppms->database.".ppm_summary
					INNER JOIN ".$this->oppms->database.".ppm_phase ON sum_phs_id = phs_id
					WHERE sum_pg_id = ?";
			return $this->oppms->query($sql,array($pg_id));	
		}

		function GetTotalTodateByProgramId($pg_id){
			$sql = "SELECT SUM(TIME_TO_SEC(sum_time_todate)) as time_todate,SEC_TO_TIME(SUM(TIME_TO_SEC(sum_time_todate))) as text_time_todate 
					,SUM(sum_inject_todate) as total_inject,SUM(sum_remove_todate) as total_remove
					,SUM(sum_inject) as inject,SUM(sum_remove) as remove
					FROM ".$this->oppms->database.".ppm_summary
					WHERE sum_pg_id = ?";
			return $this->oppms->query($sql,array($pg_id));	
		}

		
		function GettimeestimateByProgramId($pg_id){
			$sql = "SELECT psp_time_e,psp_time_a,TIME_TO_SEC(psp_time_e) as time_e FROM ".$this->oppms->database.".ppm_psp
					WHERE psp_pg_id = ?";
			return $this->oppms->query($sql,array($pg_id));	
		}
	}
	
?>