<?php
	/*
		Description for Model : Model สำหรับ SELECT ตาราง ppm_phase
		Last Update By : Padon Mungsanti
		Last Update : 09/09/58
	*/
?>
<?php
	include_once("Da_ppm_phase.php");
	class M_ppm_phase extends Da_ppm_phase{
		//########################################################
			/*--------------------------------------
				Funtion Name : __construct
				Creater : Padon Mungsanti
				Last Edit By : Padon Mungsanti
				Last Update : 09/09/58
				Role : constructor ของ class
				Referent : -
				Variable : -
			---------------------------------------*/ 
		function __construct() {
			parent::__construct();
		}
		//########################################################

	//########################################################
	/*--------------------------------------
		Funtion Name : GetAllPhase
		Creater : Padon Mungsanti
		Last Edit By : Padon Mungsanti
		Last Update : 09/09/58
		Role : Get all phase of ppm_phase
		Referent : 1.Admin
		Variable : -
	---------------------------------------*/ 
		function GetAllPhase(){
			$sql = "SELECT * FROM ".$this->oppms_db.".ppm_phase";
			return $this->oppms->query($sql)->result_array();
		}
	//########################################################

	//########################################################
	/*--------------------------------------
		Funtion Name : GetAllPhase
		Creater : Padon Mungsanti
		Last Edit By : Padon Mungsanti
		Last Update : 09/09/58
		Role : Get all phase of ppm_phase
		Referent : 1.Admin
		Variable : -
	---------------------------------------*/ 
		function GetAllPhase_name(){
			$sql = "SELECT * FROM ".$this->oppms_db.".ppm_phase";
			return $this->oppms->query($sql);
		}
	//########################################################
	//########################################################
	/*--------------------------------------
		Funtion Name : GetPhaseById
		Creater : Padon Mungsanti
		Last Edit By : Padon Mungsanti
		Last Update : 09/09/58
		Role : ดึงเฟสจาก ppm_phase โดยใช้ไอดี
		Referent : -
		Variable : -
	---------------------------------------*/ 
		function GetPhaseById(){
			$sql = "SELECT phs_name FROM ".$this->oppms_db.".ppm_phase
					WHERE phs_id = ?";
			return $this->oppms->query($sql, array($this->phs_id));
		}
	//########################################################

	//########################################################
	/*--------------------------------------
		Funtion Name : GetSeqPhase
		Creater : Padon Mungsanti
		Last Edit By : Padon Mungsanti
		Last Update : 09/09/58
		Role : นับเฟสทั้งหมดจาก ppm_phase
		Referent : -
		Variable : -
	---------------------------------------*/ 
		function GetSeqPhase(){
			$sql = "SELECT COUNT(*) AS seq_phase FROM ".$this->oppms_db.".ppm_phase";
			return $this->oppms->query($sql, array());
		}
	//########################################################

	}
?>