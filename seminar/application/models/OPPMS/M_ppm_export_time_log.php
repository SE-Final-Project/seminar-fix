<?php 
	/*
		Description for Controller/Model/View : Model for export plansum
		Last Update By : Pharnuwat Phetampai
		Last Update : 16/09/2558 
	*/
?>

<?php
	include_once('Oppms_model.php');
	class M_ppm_export_time_log extends OPPMS_Model {
		
		
		//########################################################
		/*--------------------------------------
			Function Name : ExportPdfPlanSum
			Creator : Pharnuwat Phetampai
			Last Edit By : bow
			Last Update : 5/11/2558
			Role : Get data for timelog pdf from ppm_time_log
			References : 1.Report
			Variable : - 
		---------------------------------------*/ 
		public function GetPdfTimeLog($timl_id){
			$sql = "SELECT timl_start,timl_stop,timl_interp,timl_delta,timl_desc,pgs_th,phs_name,pg_name 
            FROM ".$this->oppms->database.".ppm_time_log a 
			INNER JOIN  ".$this->oppms->database.".ppm_program b ON a.timl_pg_id=b.pg_id 
			INNER JOIN  ".$this->oppms->database.".ppm_phase c ON c.phs_id = a.timl_phs_id 
			INNER JOIN  ".$this->oppms->database.".ppm_program_status d ON b.pg_pgs_id = d.pgs_id 
			WHERE b.pg_id = $timl_id";
			return $this->oppms->query($sql,array());
	
		}	
		//########################################################
		
		
	}
?>