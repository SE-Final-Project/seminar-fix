<?php
	/*
		Description for Controller/Model/View :
		Last Update By : Nutchapon Lohitrut
		Last Update : 06/09/2558 
	*/
?>
<?php 
	include_once("Oppms_model.php");
	class Da_ppm_create_homework extends OPPMS_Model {
		public $chw_id;
		public $chw_name;
		public $chw_detail;
		public $chw_file;
		public $chw_send;
		public $chw_date;
		public $chw_stdy_id;
		public $chw_stdsc_id;
		public $chw_tech_id;
		
		//########################################################
		/*--------------------------------------
			Funtion Name : insesthomework
			Creater : Nutchapon Lohitrut
			Last Edit By : Nutchapon Lohitrut
			Last Update : 16/09/2558
			Role : เพิ่มการบ้าน
			Referent : controller teacher/create_homework
			Variable : $sql มีไว้เก็บคำสั่ง sql
		---------------------------------------*/ 
		function InsertHomework(){
			$sql = "INSERT INTO ".$this->oppms->database.".ppm_create_homework(chw_name,chw_detail,chw_date) 
					VALUES (?,?,?)";
		return $this->oppms->query($sql,array($this->chw_name,$this->chw_detail,$this->chw_date));	
		}
	}
	
?>