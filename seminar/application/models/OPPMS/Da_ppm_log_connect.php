<?php
	/*
		Description for Controller/Model/View : Model for all command to get data from ppm_log_connect
		Last Update By : Pakkaphon Phongpadit
		Last Update : 28/08/2558 
	*/
?>
<?php 
	include_once("Oppms_model.php");
	class Da_ppm_log_connect extends OPPMS_Model {
		public $logc_id;
		public $logc_UsName;
		public $logc_date;
		
		//########################################################
		/*--------------------------------------
			Function Name : InsertLogConnect
			Creator : Pakkaphon Phongpadit
			Last Edit By : -
			Last Update : 28/08/2558
			Role : Insert log user connection to database
			References : 1. Project
			Variable : $sql - save command sql 
		---------------------------------------*/ 
		function InsertLogConnect(){
			$sql = 	"INSERT INTO ".$this->oppms->database.".ppm_log_connect(logc_UsName) VALUE(?)";
			$this->oppms->query($sql,array($this->session->userdata('UsName')));
		}
		//########################################################
	}