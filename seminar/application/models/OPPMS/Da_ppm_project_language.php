<?php
	/*
		Description for Controller/Model/View : Model for command ppm_project_language
		Last Update By : Pakkaphon Phongpadit
		Last Update : 27/08/2558 
	*/
?>
<?php 
	include_once("Oppms_model.php");
	class Da_ppm_project_language extends OPPMS_Model {		
		public $pl_lang_id;
		public $pl_pj_id;
		
		//########################################################
		/*--------------------------------------
			Function Name : InsertProjectLanguage
			Creator : Pakkaphon Phongpadit
			Last Edit By : Pakkaphon Phongpadit
			Last Update : 27/08/2558
			Role : Insert data to database ppm_project_language
			References : 1.Project
			Variable : -
		---------------------------------------*/ 
		function InsertProjectLanguage(){
			$sql = "INSERT INTO ".$this->oppms->database.".ppm_project_language(pl_lang_id,pl_pj_id)
				   VALUE(?,?)";
			$this->oppms->query($sql,array($this->pl_lang_id,$this->pl_pj_id));
		}
	}	
?>