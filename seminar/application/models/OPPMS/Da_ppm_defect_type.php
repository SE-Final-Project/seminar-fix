<?php
	/*
		Description for Model : da_defect_type
		Last Update By : Padon Mungsanti
		Last Update : 06/09/58
	*/
?>
<?php 
	include_once("Oppms_model.php");
	class Da_ppm_defect_type extends OPPMS_Model { 
		public $dft_id;
		public $dft_seq;
		public $dft_number;
		public $dft_name;
		public $dft_desc;
		//########################################################
		/*--------------------------------------
			Function Name : __construct
			Creator : Padon Mungsanti
			Last Edit By : Padon Mungsanti
			Last Update : 23/08/58
			Role : 
			References : -
			Variable : 
		---------------------------------------*/ 
		function __construct() {
			parent::__construct();
		}
		//########################################################
		
		//########################################################
		/*--------------------------------------
			Function Name : InsertDefectType
			Creator : Pharnuwat Phetampai
			Last Edit By : Padon Mungsanti
			Last Update : 06/09/58 
			Role : Insert defect type
			References : 1.Admin
			Variable : -
		---------------------------------------*/ 
		function InsertDefectType() {
			$sql = "INSERT INTO ".$this->oppms->database.".ppm_defect_type
			(dft_seq, dft_number, dft_name, dft_desc) VALUES (?,?,?,?)";
			$this->oppms->query($sql, array($this->dft_seq, $this->dft_number, $this->dft_name, $this->dft_desc));
			return $this->oppms->insert_id();
		}
		//########################################################

		//########################################################
		/*--------------------------------------
			Function Name : UpdateDefectType
			Creator : Padon Mungsanti
			Last Edit By : Padon Mungsanti
			Last Update : 06/09/58
			Role : Update type of defect
			References : 1.Admin
			Variable : -
		---------------------------------------*/ 
		function UpdateDefectType() {
			$sql = "UPDATE ".$this->oppms->database.".ppm_defect_type 
					SET dft_number = ?, dft_name = ?, dft_desc = ? 
					WHERE dft_id = ?";
			$this->oppms->query($sql, array($this->dft_number, $this->dft_name, $this->dft_desc, $this->dft_id));
		}
		//########################################################
		
		//########################################################
		/*--------------------------------------
			Function Name : DeleteDefectType
			Creator : Padon Mungsanti
			Last Edit By : Padon Mungsanti
			Last Update : 06/09/58
			Role : Delete type of defect
			References : 1.Admin
			Variable : -
		---------------------------------------*/ 
		function DeleteDefectType() {
			$sql = "DELETE FROM ".$this->oppms->database.".ppm_defect_type 
					WHERE dft_id = ?";
			$this->oppms->query($sql, array($this->dft_id));
		}
		//########################################################
		
		//########################################################
		/*--------------------------------------
			Function Name : GetDefectType
			Creator : Pharnuwat Phetampai
			Last Edit By : Pharnuwat Phetampai
			Last Update : 06/09/58
			Role : 
			References : 1.Admin
			Variable : -
		---------------------------------------*/ 
		function GetDefectType(){
			$sql = "SELECT * FROM ".$this->oppms->database.".ppm_defect_type 
					WHERE dft_id=(select max(dft_id) FROM ".$this->oppms_db.".ppm_defect_type)";
			return $this->oppms->query($sql,array());
		}
		//########################################################
	}
?>