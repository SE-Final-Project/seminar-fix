<?php
	/*
		Description for Model : Model for command ppm_project
		Last Update By : Chotiros Buncharoen
		Last Update : 03/09/2558
	*/
?>
<?php 
	include_once("Oppms_model.php");
	class Da_ppm_project extends OPPMS_Model {
		public $pj_id;
		public $pj_grp_id;
		public $pj_name;
		public $pj_date;
		public $pj_pjt_id;
		public $pj_std_id;
		public $pj_pgt_id;
		
		//########################################################
		/*--------------------------------------
			Function Name :  InsertProject
			Creator : Pakkaphon Phongpadit
			Last Edit By : Chotiros Buncharoen
			Last Update : 03/09/2558
			Role : Insert data project to database ppm_project
			References : 1.Project
			Variable : -
		---------------------------------------*/ 
		function InsertProject(){
			$sql = "INSERT INTO ".$this->oppms->database.".ppm_project(pj_grp_id,pj_name, pj_pjt_id, pj_std_id,pj_pgt_id) 
					VALUE(?,?,?,?,?)";
			$this->oppms->query($sql,array($this->pj_grp_id,$this->pj_name,$this->pj_pjt_id,$this->session->userdata('UsLogin'),$this->pj_pgt_id));
			return $this->oppms->insert_id(); //insert_id is function of ci return pk this function after insert
		}
		//########################################################
		
		//########################################################
		/*--------------------------------------
			Function Name : UpdateProject
			Creator : Chotiros Buncharoen
			Last Update : 28/08/2558
			Role : Update name project
			References : 1.Project
			Variable : -
		---------------------------------------*/ 
		function UpdateProject(){
			echo $sql = "UPDATE ".$this->oppms->database.".ppm_project 
						SET pj_name = ?
						WHERE pj_id = ? AND pj_std_id = ?";
			$this->oppms->query($sql,array($this->pj_name,$this->pj_id,$this->session->userdata("UsLogin")));
		}
		//########################################################
		/*--------------------------------------
			Function Name : DeleteProject
			Creator : Chotiros Buncharoen
			Last Update : 28/08/2558
			Role : Delete project from database ppm_project
			References : 1.Project
			Variable : 
		---------------------------------------*/ 
		function DeleteProject(){
			$sql = " DELETE
					FROM ".$this->oppms->database.".ppm_project 
					WHERE pj_id = ? AND pj_std_id = ?";
			$this->oppms->query($sql,array($this->pj_id,$this->session->userdata("UsLogin")));

		}

	}
?>