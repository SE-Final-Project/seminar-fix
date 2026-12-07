<?php
	/*
		Description for Model : Command for ppm_project_language
		Last Update By : Pakkaphon Phongpadit
		Last Update : 27/08/2558
	*/
?>
<?php
	include_once("Da_ppm_project_language.php");
	class M_ppm_project_language extends Da_ppm_project_language {
		//########################################################
		/*--------------------------------------
			Function Name : tool
			Creator : Pakkaphon Phongpadit
			Last Edit By : -
			Last Update : 22/09/2558
			Role : Get landguage by project id
			References : 	1.Stopwatch
						2.Report
						3.Estimate
			Variable : -
		---------------------------------------*/
		function GetAllLanguageByProjectId(){
			$sql =  "SELECT lang_id,lang_name
					 FROM ".$this->oppms->database.".ppm_project_language
					 INNER JOIN ".$this->oppms->database.".ppm_language ON pl_lang_id = lang_id
					 WHERE pl_pj_id = ?
					";
			return $this->oppms->query($sql,array($this->pl_pj_id));
		}

		function GetAllLanguage(){
			$sql =  "SELECT lang_id,lang_name
					 FROM ".$this->oppms->database.".ppm_language
					";
			return $this->oppms->query($sql);
		}

	}
