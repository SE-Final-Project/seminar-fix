<?php 
	/*
		Description for Model : Command for ppm_real_size
		Last Update By : Anupun Suwankornkij
		Last Update : 05/11/2558
	*/
?>

<?php
	include_once("Oppms_model.php");
	class Da_ppm_real_size extends OPPMS_Model{
		public $rs_id;
		public $rs_name;
		
		function __construct(){
			parent::__construct();
		}
		//########################################################
		/*--------------------------------------
			Function Name : InsertRealSize
			Creator : Padon Mungsanti
			Last Edit By : -
			Last Update : 05/11/2558
			Role : Insert real size into database ppm_real_size
			References : 1.Admin
			Variable : -
		---------------------------------------*/ 	
		function InsertRealSize(){
			$sql = "INSERT INTO ".$this->oppms_db.".ppm_real_size(rs_name) VALUES (?)";
			$this->oppms->query($sql, array($this->rs_name));
			return $this->oppms->insert_id();
		}
		//########################################################
		
		//########################################################
		/*--------------------------------------
			Function Name : UpdateRealSize
			Creator : Padon Mungsanti
			Last Edit By : -
			Last Update : 05/11/2558
			Role : Get all data real size
			References : 1.Admin
			Variable : -
		---------------------------------------*/ 
		function UpdateRealSize(){
			$sql = "UPDATE ".$this->oppms_db.".ppm_real_size
					SET rs_name = ?
					WHERE rs_id = ?";
			$this->oppms->query($sql, array($this->rs_name, $this->rs_id));
		}
		//########################################################
		
		//########################################################
		/*--------------------------------------
			Function Name : DeleteRealSize
			Creator : Padon Mungsanti
			Last Edit By : -
			Last Update : 05/11/2558
			Role : Delete real size by id real size
			References : 1.Admin
			Variable : -
		---------------------------------------*/ 
		function DeleteRealSize(){
			$sql = "DELETE FROM ".$this->oppms_db.".ppm_real_size WHERE rs_id = ?";
			$this->oppms->query($sql, array($this->rs_id));
		}
		//########################################################
		
		
		
	}

?>