<?php 
	/*
			Description for Model : Command for ppm_reused_parts
			Last Update By : Anupun Suwankornkij
			Last Update : 07/11/2558
	*/
?>

<?php
	include_once("Oppms_model.php");
	class Da_ppm_reused_parts extends OPPMS_Model{
		public $rp_id;
		public $rp_name;
		public $rp_size_e;
		public $rp_size_a;
		public $rp_psp_id;

		function __construct(){
			parent::__construct();
		}
		
		//########################################################
		/*--------------------------------------
			Funtion Name : InsertEstimateReused
			Creater : Anupun Suwankornkij
			Last Edit By : Anupun Suwankornkij
			Last Update : 07/11/2558
			Role : Insert reused estimate by id estimate
			Referent : 1.Estimate
			Variable : -
		---------------------------------------*/ 
		function InsertEstimateReused(){ 
			$sql = "INSERT INTO ".$this->oppms->database.".`ppm_reused_parts`(`rp_name`,`rp_size_e`,`rp_psp_id`) 
					VALUES (?,?,?)";
			return $this->oppms->query($sql,array($this->rp_name,$this->rp_size_e,$this->rp_psp_id));
		}
		//########################################################
		
		//########################################################
		/*--------------------------------------
			Funtion Name : UpdateEstimateReused
			Creater : Piyabut Normphachit
			Last Edit By : Piyabut Normphachit
			Last Update : 10/11/2558
			Role : Edit reused estimate by id reused estimate
			Referent : -
			Variable : -
		---------------------------------------*/ 
		function UpdateEstimateReused(){ 		
			$sql = "UPDATE ".$this->oppms->database.".`ppm_reused_parts` SET rp_size_a=?
					WHERE rp_id = ?";
			return $this->oppms->query($sql,array($this->rp_size_a,$this->rp_id));
		}
		//########################################################
		
		//########################################################
		/*--------------------------------------
			Funtion Name : InsertActualEstimateReuse
			Creater : Piyabut Normphachit
			Last Edit By : Piyabut Normphachit
			Last Update : 10/11/2558
			Role : Insert data reused estimate actual into database ppm_reused_parts
			Referent : -
			Variable : -
		---------------------------------------*/ 
		function InsertActualEstimateReuse(){ 
			$sql = "INSERT INTO ".$this->oppms->database.".`ppm_reused_parts`(`rp_name`,`rp_size_a`,`rp_psp_id`,rp_form_e) 
					VALUES (?,?,?,'N')";
			return $this->oppms->query($sql,array($this->rp_name,$this->rp_size_a,$this->rp_psp_id));
		}
		//########################################################
		
		//########################################################
		/*--------------------------------------
			Funtion Name : DeleteActualEstimateReuse
			Creater : Piyabut Normphachit
			Last Edit By : Piyabut Normphachit
			Last Update : 10/11/2558
			Role : Delete reused actual by id estimate 
			Referent : -
			Variable : -
		---------------------------------------*/ 
		function DeleteActualEstimateReuse(){ 
			$sql = "DELETE FROM ".$this->oppms->database.".ppm_reused_parts 
			WHERE rp_form_e='N' AND rp_psp_id=?";
			return $this->oppms->query($sql,array($this->rp_psp_id));
		}
		//########################################################		
		
	}

?>