<?php 
	/*
		Description for Model : Command for ppm_parts_type
		Last Update By : Rakchon Noipathom
		Last Update : 08/11/2558
	*/
?>

<?php
	include_once("Oppms_model.php");
	class Da_ppm_parts_type extends OPPMS_Model{
		public $ptt_id;
		public $ptt_name;
		
		function __construct(){
		parent::__construct();
		}
		
		//########################################################
		/*--------------------------------------
			Function Name : InsertPartType
			Creator : Rakchon Noipathom
			Last Edit By : -
			Last Update : 06/11/2558
			Role : Create PartType 
			References : 1.Admin
			Variable : -
		---------------------------------------*/ 
			public function InsertPartType(){
				$sql = "INSERT INTO ".$this->oppms_db.".ppm_parts_type (ptt_name) VALUES (?)";
				$this->oppms->query($sql,array($this->ptt_name));
				return $this->oppms->insert_id();//insert_id is function of ci return pk this function after insert
			}
		//########################################################
			
		//########################################################
		/*--------------------------------------
			Function Name : DeletePartType
			Creator : Rakchon Noipathom
			Last Edit By : -
			Last Update : 06/11/2558
			Role : Delete PartType By id 
			References : 1.Admin
			Variable : -
		---------------------------------------*/ 
			public function DeletePartType(){
				$sql = "DELETE FROM ".$this->oppms_db.".ppm_parts_type WHERE ptt_id = ?";
				$this->oppms->query($sql, array($this->ptt_id));
			}
		//########################################################
		
		//########################################################
		/*--------------------------------------
			Function Name : UpdatePartType
			Creator : Rakchon Noipathom
			Last Edit By : -
			Last Update : 07/11/2558
			Role : Update PartType By id
			References : 1.Admin
			Variable : -
		---------------------------------------*/ 
			public function UpdatePartType(){
				$sql = "UPDATE ".$this->oppms_db.".ppm_parts_type SET ptt_name = ? WHERE ptt_id = ?";
				$this->oppms->query($sql, array($this->ptt_name, $this->ptt_id));
			}
		//########################################################
	}

?>