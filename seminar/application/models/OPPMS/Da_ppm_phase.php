<?php
	/*
		Description for Model : Model สำหรับเพิ่ม แก้ไข ลบ ppm_phase
		Last Update By : Padon Mungsanti
		Last Update : 09/09/58
	*/
?>
<?php
	include_once("Oppms_model.php");
	class Da_ppm_phase extends OPPMS_Model{
		public $phs_id;
		public $phs_seq;
		public $phs_name;
		//########################################################
		/*--------------------------------------
			Funtion Name : __construct
			Creater : Padon Mungsanti
			Last Edit By : Padon Mungsanti
			Last Update : 09/09/58
			Role : constructor
			Referent : -
			Variable : -
		---------------------------------------*/ 
		function __construct() {
			parent::__construct();
		}
		//########################################################

		//########################################################
		/*--------------------------------------
			Funtion Name : InsertPhase
			Creater : Padon Mungsanti
			Last Edit By : Padon Mungsanti
			Last Update : 09/09/58
			Role : Add phase in ppm_phase table
			Referent : 1.Admin
			Variable : -
		---------------------------------------*/ 
		function InsertPhase(){
			$sql = "INSERT INTO ".$this->oppms_db.".ppm_phase (phs_seq, phs_name) VALUES (?,?)";
			$this->oppms->query($sql, array($this->phs_seq,$this->phs_name));
			return $this->oppms->insert_id();
		}
		//########################################################

		//########################################################
		/*--------------------------------------
			Funtion Name : UpdatePhase
			Creater : Padon Mungsanti
			Last Edit By : Padon Mungsanti
			Last Update : 09/09/58
			Role : Update phase in ppm_phase
			Referent : 1.Admin
			Variable : -
		---------------------------------------*/ 
		function UpdatePhase(){
			$sql = "UPDATE ".$this->oppms_db.".ppm_phase
					SET phs_seq = ?, phs_name = ?
					WHERE phs_id = ?";
			$this->oppms->query($sql, array($this->phs_seq, $this->phs_name, $this->phs_id));
		}
		//########################################################

		//########################################################
		/*--------------------------------------
			Funtion Name : DeletePhase
			Creater : Padon Mungsanti
			Last Edit By : Padon Mungsanti
			Last Update : 09/09/58
			Role : Delete phase in ppm_phase by phase id
			Referent : 1.Admin
			Variable : -
		---------------------------------------*/ 
		function DeletePhase(){
			$sql = "DELETE FROM ".$this->oppms_db.".ppm_phase WHERE phs_id = ?";
			$this->oppms->query($sql, array($this->phs_id));
		}
		//########################################################

	}
?>