<?php 
	/*
		Description for Model : Command for ppm_parts_size
		Last Update By : Anupun Suwankornkij
		Last Update : 07/11/2558
	*/
?>

<?php
	include_once("Oppms_model.php");
	class Da_ppm_parts_size extends OPPMS_Model{
		public $pts_id;
		public $pts_size;
		public $pts_ptt_id;
		public $pts_lang_id;
		public $pts_rs_id;

		function __construct(){
			parent::__construct();
		}
	
	//###########################################################################
	/*
		Function Name : InsertPartSize
		Creator : Rakchon Noipathom
		Last Edit By :  Rakchon Noipathom
		Last Update : 08/11/2558 
		Role : Insert data part size
		References : -
		Variable : -
	*/
		function InsertPartSize(){
			$sql = "INSERT INTO ".$this->oppms->db.".ppm_parts_size (pts_size,pts_ptt_id,pts_lang_id,pts_rs_id) VALUES(?,?,?,?)";
			$this->oppms->query($sql,array($this->pts_size,$this->pts_ptt_id,$this->pts_lang_id,$this->pts_rs_id));
		}
	//###########################################################################
	
	//###########################################################################
	/*
		Function Name : DeletePartSize
		Creator : Rakchon Noipathom
		Last Edit By :  Rakchon Noipathom
		Last Update : 08/11/2558 
		Role : Delete data part size
		References : -
		Variable : -
	*/
		function DeletePartSize(){
			$sql = "DELETE FROM ".$this->oppms->db.".ppm_parts_size WHERE pts_lang_id = ?";
            $this->oppms->query($sql,array($this->pts_lang_id));
		}
	//###########################################################################
	
	//###########################################################################
	/*
		Function Name : DeletePartSizeByPartsTypeId
		Creator : Rakchon Noipathom
		Last Edit By :  Rakchon Noipathom
		Last Update : 08/11/2558 
		Role : Delete data part size
		References : -
		Variable : -
	*/
		function DeletePartSizeByPartsTypeId(){
			$sql = "DELETE FROM ".$this->oppms->db.".ppm_parts_size WHERE pts_ptt_id = ?";
            $this->oppms->query($sql,array($this->pts_ptt_id));
		}
	//###########################################################################
	
	//###########################################################################
	/*
		Function Name : DeletePartSizeByRealSizeId
		Creator : Rakchon Noipathom
		Last Edit By :  Rakchon Noipathom
		Last Update : 08/11/2558 
		Role : Delete data Real size
		References : -
		Variable : -
	*/
		function DeletePartSizeByRealSizeId(){
			$sql = "DELETE FROM ".$this->oppms->db.".ppm_parts_size WHERE pts_rs_id = ?";
            $this->oppms->query($sql,array($this->pts_rs_id));
		}
	//###########################################################################
	}

?>