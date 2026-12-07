<?php
	/*
		Description for Model : Command for ppm_program
		Last Update By : Adisorn Ponjaroenrat
		Last Update : 06/09/2558
	*/
?>
<?php
	include_once("Oppms_model.php");
	class Da_ppm_program extends OPPMS_Model {
		public $pg_id;
		public $pg_name;
		public $pg_date;
		public $pg_pj_id;
		public $pg_pgs_id;
		public $pg_pspt_id;
		public $tmp_id;
		public $pg_pg_id;
		public $pg_chw_id;
		public $pg_seq_id;

		//########################################################
		/*--------------------------------------
			Function Name : UpdateProgram
			Creator : Anupun Suwankornkij
			Last Edit By : Adisorn Ponjaroenrat
			Last Update : 03/09/2558
			Role : Edit data of program folow id program
			Referent : 1.Program
			Variable : -
		---------------------------------------*/
		function UpdateProgram(){
			$sql = "UPDATE ".$this->oppms->database.".ppm_program
					SET pg_name= ?
					WHERE pg_id = ? ";
			return $this->oppms->query($sql,array($this->pg_name,$this->pg_id));
		}
		//########################################################

		//########################################################
		/*--------------------------------------
			Function Name : UpdateStatusProgram
			Creator : Anupun Suwankornkij
			Last Edit By : Anupun Suwankornkij
			Last Update : 20/10/2558
			Role : For change status by program
			Referent : 1.Program
			Variable : -
		---------------------------------------*/
		function UpdateStatusProgram(){
			$sql = "UPDATE ".$this->oppms->database.".ppm_program
					SET pg_pgs_id= ?
					WHERE pg_id = ? ";
		return $this->oppms->query($sql,array($this->pg_pgs_id,$this->pg_id));
		}
		//########################################################

		//########################################################
		/*--------------------------------------
			Function Name : InsertProgram
			Creator : Adisorn Ponjaroenrat
			Last Edit By : Anupun Suwankornkij
			Last Update : 06/09/2558
			Role : Add data program into database ppm_program
			Referent : 1.Program
			Variable : -
		---------------------------------------*/
		function InsertProgram(){
			$sql = "INSERT INTO ".$this->oppms->database.".`ppm_program`(pg_name,pg_pj_id,pg_pspt_id,pg_pg_id,pg_chw_id)
					VALUES (?,?,?,?,?)";
			$this->oppms->query($sql,array($this->pg_name,$this->pg_pj_id,$this->pg_pspt_id,$this->pg_pg_id,$this->pg_chw_id));
			return $this->oppms->insert_id();//insert_id is function of ci return pk this function after insert
		}
		//########################################################
		
		//########################################################
		/*--------------------------------------
			Function Name : Update_chw_id
			Creator : Adisorn Ponjaroenrat
			Last Edit By : Anupun Suwankornkij
			Last Update : 06/09/2558
			Role : Add data program into database ppm_program
			Referent : 1.Program
			Variable : -
		---------------------------------------*/
		function Update_chw_id(){
			$sql = "UPDATE ".$this->oppms->database.".ppm_program
					SET pg_chw_id= ?
					WHERE pg_id = ? ";
			return $this->oppms->query($sql,array($this->pg_chw_id,$this->pg_id));
		}
		//########################################################

	}
?>
