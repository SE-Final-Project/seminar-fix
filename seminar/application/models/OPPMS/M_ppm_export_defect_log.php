<?php 
	/*
		Description for Controller/Model/View : 
		Last Update By : Pharnuwat Phetampai
		Last Update : 16/09/2558 
	*/
?>

<?php
	include_once('Oppms_model.php');
	class M_ppm_export_defect_log extends OPPMS_Model {
		
		//########################################################
		/*--------------------------------------
			Funtion Name : ExportPdfPlanSum
			Creater : Pharnuwat Phetampai
			Last Edit By : bow
			Last Update : 5/11/2558
			Role : 
			Referent : 1.Report
			Variable : - 
		---------------------------------------*/ 
		public function GetAllName($pg_id){
			$sql = "SELECT * FROM ".$this->oppms->database.".ppm_program a 
					INNER JOIN ".$this->oppms->database.".ppm_project b ON a.pg_pj_id = b.pj_id 
					INNER JOIN ".$this->oppms->database.".ppm_project_language c ON b.pj_id = c.pl_pj_id 
					INNER JOIN ".$this->oppms->database.".ppm_language d ON c.pl_lang_id = d.lang_id 
					WHERE a.pg_id = 1 
					GROUP BY a.pg_id= $pg_id";
			return $this->oppms->query($sql,array());
		}
		//########################################################
        
		//########################################################
		/*--------------------------------------
			Funtion Name : ExportPdfPlanSum
			Creater : Pharnuwat Phetampai
			Last Edit By : bow
			Last Update : 5/11/2558
			Role :
			Referent : 1.Report
			Variable : - 
		---------------------------------------*/ 
        public function GetUmuser($pg_id){
            $sql = "SELECT * FROM ".$this->oppms->database.".ppm_program a 
                    INNER JOIN ".$this->oppms->database.".ppm_project b ON a.pg_pj_id = b.pj_id 
                    INNER JOIN ".$this->oppms->database.".ppm_project_language c ON b.pj_id = c.pl_pj_id
                    INNER JOIN ".$this->oppms->database.".ppm_language d ON c.pl_lang_id = d.lang_id 
                    INNER JOIN ".$this->ums->database.".umuser e ON b.pj_std_id = e.UsPsCode
                    WHERE a.pg_id =$pg_id";
            return $this->oppms->query($sql,array());
	   }
	   //########################################################
	   
    }
?>