<?php 
	/*
			Description for Model : 
			Last Update By : Anupun Suwankornkij
			Last Update : 07/11/2558
	*/
?>

<?php
	include_once("Oppms_model.php");
	class Da_ppm_estimate extends OPPMS_Model{
		public $psp_id;
		public $psp_loc_base;
		public $psp_time_a;
		public $psp_loc_a;
		public $psp_addition_a;
		public $psp_reuse_a;
		public $psp_delete_a;
		public $psp_modify_a;
		public $psp_time_e;
		public $psp_loc_e;
		public $psp_addition_e;
		public $psp_reuse_e;
		public $psp_delete_e;
		public $psp_modify_e;				
		public $psp_pg_id;
		public $psp_parent_pg_id;
		public $psp_parent_level;

		function __construct(){
		parent::__construct();
		}

		//########################################################
		/*--------------------------------------
		Function Name : InsertEstimate
		Creator : Anupun Suwankornkij
		Last Edit By : Anupun Suwankornkij
		Last Update : 07/11/2558
		Role : Insert time estimate by program id program
		References : 1.Estimate
		Variable : -
		---------------------------------------*/ 
		function InsertEstimate(){
			$sql ="INSERT INTO ".$this->oppms_db.".ppm_psp(psp_time_e,psp_pg_id) 
				   VALUES (?,?)";
			$this->oppms->query($sql,array($this->psp_time_e,$this->psp_pg_id));
			return $this->oppms->insert_id();//insert_id is function of ci return pk this function after insert
		}
		//########################################################
		
		//########################################################
		/*--------------------------------------
		Function Name : UpdateEstimate
		Creator : Anupun Suwankornkij
		Last Edit By : Anupun Suwankornkij
		Last Update : 07/11/2558
		Role : Edit data of estimate by id program
		References : 1.Estimate
		Variable : -
		---------------------------------------*/ 
		function UpdateEstimate(){
			$sql = "UPDATE ".$this->oppms->database.".ppm_psp
					SET psp_loc_base = ? , psp_delete_e = ? , psp_addition_e = ? , 
					psp_modify_e = ? , psp_reuse_e = ? , psp_loc_e = ? 
					WHERE psp_pg_id = ? ";
			return $this->oppms->query($sql,array($this->psp_loc_base,$this->psp_delete_e,$this->psp_addition_e,$this->psp_modify_e,$this->psp_reuse_e,$this->psp_loc_e,$this->psp_pg_id));	
		}
		//########################################################
		
		//########################################################
		/*--------------------------------------
		Function Name : UpdateLOC
		Creator : Anupun Suwankornkij
		Last Edit By : Anupun Suwankornkij
		Last Update : 26/10/2558
		Role : Edit line of code Actual for estimate by id program
		References : 1.Estimate 
		Variable : -
		---------------------------------------*/ 
		function UpdateLOC(){
			$sql = "UPDATE ".$this->oppms->database.".ppm_psp
					SET psp_loc_a= ? 
					WHERE psp_pg_id = ? ";
			return $this->oppms->query($sql,array($this->psp_loc_a,$this->psp_pg_id));	
		}
		//########################################################
		
		//########################################################
		/*--------------------------------------
		Function Name : UpdateLOCTotalSize
		Creator : Anupun Suwankornkij
		Last Edit By : Anupun Suwankornkij
		Last Update : 26/10/2558
		Role : Edit total line of code Actual for estimate by id program
		References : 1.Estimate
		Variable : -
		---------------------------------------*/ 
		function UpdateLOCTotalSize(){
			$sql = "UPDATE ".$this->oppms->database.".ppm_psp
					SET psp_addition_a= ?, psp_modify_a= ?,  psp_delete_a= ?,  psp_reuse_a= ?
					WHERE psp_pg_id = ? ";
			$this->oppms->query($sql,array($this->psp_addition_a,$this->psp_modify_a,$this->psp_delete_a,$this->psp_reuse_a,$this->psp_pg_id));	
		}
		//########################################################
	}

?>