<?php 
	/*
		Description for Model : Model for command database ppm_time_log
		Last Update By : Anupun Suwankornkij
		Last Update : 17/09/2558 
	*/
?>
<?php 
	include_once("Da_ppm_time_log.php");
	class M_ppm_time_log extends Da_ppm_time_log {
		
		//########################################################
		/*--------------------------------------
			Function Name : GetTimelogByProgramId
			Creator : Anupun Suwankornkij
			Last Edit By : Pakkaphon Phongpadit
			Last Update : 22/09/2558
			Role : Get data time log of program by program id 
			References : 1.Stopwatch
			Variable : 
		---------------------------------------*/ 
		public function GetTimelogByProgramId(){ 
			$sql = "SELECT  date_format(timl_start,'%d-%m-%Y') as day_start,date_format(timl_stop,'%d-%m-%Y') as day_stop,
							date_format(timl_start,'%H:%i:%s') as time_start,date_format(timl_stop,'%H:%i:%s') as time_stop,
							date_format(timl_delta,'%H:%i:%s') as delta_time,timl_desc,
							date_format(timl_interp,'%H:%i:%s') as afk_time,phs_name,TIME_TO_SEC(timl_delta) as second,
							timl_status,timl_start,timl_stop,timl_id,TIME_TO_SEC(timl_interp) as afk_second
					FROM ".$this->oppms->database.".ppm_time_log
					INNER JOIN ppm_phase ON timl_phs_id = phs_id
					WHERE timl_pg_id = ? 
					ORDER BY timl_id";
			return $this->oppms->query($sql,array($this->timl_pg_id));
		}
		//########################################################
		
	}