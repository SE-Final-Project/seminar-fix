<?php
	/*
		Description for Controller/Model/View : Model command for ppm_project_program_type
		Last Update By : Chotiros Buncharoen
		Last Update : 03/09/2558
	*/
?>
<?php 
	include_once("Da_ppm_project_program_type.php");
	class M_ppm_project_program_type extends Da_ppm_project_program_type {
		//########################################################
		/*--------------------------------------
			Function Name : __construct
			Creator : Chotiros Buncharoen
			Last Edit By : -
			Last Update : 03/09/2558
			Role : Get type of project program type
			References : 1.Project
			Variable : -
		---------------------------------------*/ 
		public function GetProjectProgramType(){
			$sql = "SELECT * FROM ".$this->oppms->database.".ppm_project_program_type";
			return $this->oppms->query($sql,array());
		}
		//########################################################
	}
?>