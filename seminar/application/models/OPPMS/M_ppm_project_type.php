<?php
	/*
		Description for Controller/Model/View : Model command for ppm_language
		Last Update By : Pakkaphon Phongpadit
		Last Update : 23/08/2558
	*/
?>
<?php
	include_once('Da_ppm_project_type.php');
    class M_ppm_project_type extends Da_ppm_project_type{
		//########################################################
		/*--------------------------------------
			Function Name : __construct
			Creator : Pakkaphon Phongpadit
			Last Edit By : Pakkaphon Phongpadit
			Last Update : 23/08/2558
			Role : Get type of project
			References : 1.Project
			Variable : -
		---------------------------------------*/ 
		function GetProjectType(){
			$sql = "SELECT * FROM ".$this->oppms->database.".ppm_project_type";
			return $this->oppms->query($sql);	
		}
		//########################################################
	}