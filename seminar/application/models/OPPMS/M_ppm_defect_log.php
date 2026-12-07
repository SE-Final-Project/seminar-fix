<?php
	/*
		Description for Controller/Model/View :
		Last Update By : Piyabut Normphachit
		Last Update : 08/09/2558 
	*/
?>
<?php 
	include_once('Da_ppm_defect_log.php');
	class M_ppm_defect_log extends Da_ppm_defect_log {
		//########################################################################################
        /*
        Funtion Name : GetAllDefectLog
		Creater : Piyabut Normphachit
		Last Edit By :  
		Last Update : 22/08/2558 18.40
		Role : Get data defect by program id
		Referent : 	1.Defectlog
					2.Report
		Variable : 
        */
		#------------------------------------------------------------------------------------------------	
		function GetAllDefectLog(){
            $sql = "SELECT dfl.*,dfh.*,dft.*,inj.phs_name as inject,rem.phs_name as remove ,SUM(TIME_TO_SEC(dfh.dfh_time)) as tim 
					FROM ".$this->oppms->database.".ppm_defect_log as dfl
						LEFT JOIN ".$this->oppms->database.".ppm_defect_history as dfh ON dfl.dfl_id = dfh.dfh_dfl_id
						LEFT JOIN ".$this->oppms->database.".ppm_defect_type as dft ON dfl.dfl_dft_id = dft.dft_id
						LEFT JOIN ".$this->oppms->database.".ppm_phase as inj ON dfl.dfl_inject_phs_id = inj.phs_id
						LEFT JOIN ".$this->oppms->database.".ppm_phase as rem ON dfl.dfl_remove_phs_id = rem.phs_id
						WHERE dfl.dfl_pg_id = ?
						GROUP BY dfl.dfl_id ";
			return $this->oppms->query($sql,array($this->dfl_pg_id));
		}
		//########################################################################################
		
		//########################################################################################
        /*
        Funtion Name : GetDefectLogCurrent
		Creater : Piyabut Normphachit
		Last Edit By :  
		Last Update : 22/08/2558 18.40
		Role : Get current defect by program id
		Referent : 1.Defectlog
		Variable : 
        */
		#------------------------------------------------------------------------------------------------	
		function GetDefectLogCurrent(){
			$sql = "SELECT * FROM ".$this->oppms->database.".ppm_defect_log
					INNER JOIN ".$this->oppms->database.".ppm_defect_history ON dfl_id = dfh_dfl_id
					WHERE dfl_pg_id = ? && dfh_status = 'No'";
			return $this->oppms->query($sql,array($this->dfl_pg_id));
		}
		//########################################################################################
	}
	
?>