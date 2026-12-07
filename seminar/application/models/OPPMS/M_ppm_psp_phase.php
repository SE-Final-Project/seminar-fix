<?php
	/*
		Description for Controller/Model/View :  Model command for database ppm_psp_phase
		Last Update By : Rakchon Noipathom
		Last Update : 20/09/2558 
	*/
	
	include_once('Da_ppm_psp_phase.php');
	class M_ppm_psp_phase extends Da_ppm_psp_phase{
	
	//########################################################
		/*--------------------------------------
			Funtion Name : GetPspPhase
			Creater : Rakchon Noipathom
			Last Edit By : Rakchon Noipathom
			Last Update : 22/09/2558
			Role : Get data phase by psp
			Referent : 1.Stopwatch
					   2.Admin
			Variable : 
		---------------------------------------*/ 
		function GetPspPhase(){
			$sql = "SELECT pphs_phs_id,phs_name FROM ".$this->oppms_db.".ppm_psp_phase 
					INNER JOIN ppm_phase ON pphs_phs_id = phs_id 
					WHERE pphs_pspt_id = ? ";
			return $this->oppms->query($sql,array($this->pphs_pspt_id));
		}
		
	}
	
?>