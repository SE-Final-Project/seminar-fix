<?php
	/*
		Description for Model : Model for command ppm_project
		Last Update By : Chotiros Buncharoen
		Last Update : 03/09/2558
	*/
?>
<?php 
	include_once("Oppms_model.php");
	class Da_ppm_group extends OPPMS_Model {
		public $grp_id;
		public $grp_name;
		
	
		
		
		//########################################################
		/*--------------------------------------
			Function Name : InsertGroup
			Creator : Pakkaphon Phongpadit
			Last Edit By : Pakkaphon Phongpadit
			Last Update : 27/08/2558
			Role : Insert data to database ppm_project_language
			References : 1.Project
			Variable : -
		---------------------------------------*/ 
		function InsertGroup(){
			$sql = "INSERT INTO ".$this->oppms_db.".ppm_group(grp_name) VALUE(?)";
			$this->oppms->query($sql,array($this->grp_name));
		}
		
		//########################################################
		/*--------------------------------------
			Function Name : UpdateGroup 
			Creator : Mongkon Niyomrattana
			Last Edit By :  
			Last Update : 22/08/2558
			Role : 
			References : 1.Admin
			Variable : 
		---------------------------------------*/
		function UpdateGroup(){
			$sql = "UPDATE ".$this->oppms_db.".ppm_group 
					SET grp_name=? WHERE grp_id = ?";
			$this->oppms->query($sql,array($this->grp_name,$this->grp_id));
		}
		//########################################################
		
		//########################################################
		/*--------------------------------------
			Function Name : DeleteGroup 
			Creator : Mongkon Niyomrattana
			Last Edit By :  
			Last Update : 22/08/2558
			Role : 1.Admin
			References : 
			Variable : 
		---------------------------------------*/
		function DeleteGroup(){
			$sql = "DELETE FROM ".$this->oppms_db.".ppm_group 
					WHERE grp_id = ?";
			$this->oppms->query($sql,array($this->grp_id));		
		}
		//########################################################	
	}
?>