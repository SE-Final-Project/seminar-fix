<?php 
	/*
		Description for Model : Model for command database ppm_psp ppm_parts_additions ppm_reused_parts
		Last Update By : Anupun Suwankornkij
		Last Update : 07/11/2558 
	*/
?>

<?php 
	include_once("Da_ppm_estimate.php");
	class M_ppm_estimate extends Da_ppm_estimate{
		//########################################################
		/*--------------------------------------
		Function Name : GetEstimateByProgram
		Creator : Anupun Suwankornkij
		Last Edit By : Anupun Suwankornkij
		Last Update : 05/11/2558
		Role : Get data psp_id by program id
		References : 1.Stopwatch
				   2.Estimate
		Variable : -
		---------------------------------------*/ 
		function GetEstimateByProgram(){
			$sql = "SELECT *
					FROM ".$this->oppms->database.".ppm_psp
					WHERE psp_pg_id = ?";
			return $this->oppms->query($sql,array($this->psp_pg_id));	
		}
		//########################################################
		
		//########################################################
		/*--------------------------------------
		Function Name : GetPartEstimateByPgId
		Creator : Piyabut Normphachit
		Last Edit By : Piyabut Normphachit
		Last Update : 08/11/2558
		Role : Get Part_estimate by id program for get data value part estimate
		References : 1.Estimate
		Variable : -
		---------------------------------------*/ 
		function GetPartEstimateByPgId(){
			$sql = "SELECT *
					FROM ".$this->oppms->database.".ppm_psp a 
					INNER JOIN ".$this->oppms->database.".ppm_parts_additions b ON a.psp_id = b.pa_psp_id
					WHERE a.psp_pg_id = ?";
			return $this->oppms->query($sql,array($this->psp_pg_id));	
		}
		//########################################################
		
		//########################################################
		/*--------------------------------------
		Function Name : GetReusePartEstimateByPgId
		Creator : Piyabut Normphachit
		Last Edit By : Piyabut Normphachit
		Last Update : 08/11/2558
		Role : Get data value Reuse part estimate by id program
		References : 1.Estimate
		Variable : -
		---------------------------------------*/ 
		function GetReusePartEstimateByPgId(){
			$sql = "SELECT *
					FROM ".$this->oppms->database.".ppm_psp a 
					INNER JOIN ".$this->oppms->database.".ppm_reused_parts b ON a.psp_id = b.rp_psp_id
					WHERE a.psp_pg_id = ?";
			return $this->oppms->query($sql,array($this->psp_pg_id));	
		}
		//########################################################
	}

?>