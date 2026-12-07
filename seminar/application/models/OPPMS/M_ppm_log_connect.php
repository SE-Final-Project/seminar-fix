<?php
	/*
		Description for Controller/Model/View : Model for all command to get data from ppm_log_connect
		Last Update By : Pakkaphon Phongpadit
		Last Update : 28/08/2558 
	*/
?>
<?php 
	include_once("Da_ppm_log_connect.php");
	class M_ppm_log_connect extends Da_ppm_log_connect {
		
		//########################################################
		/*--------------------------------------
			Function Name : GetLogConnect
			Creator : Krittachai Seedaeng
			Last Edit By : Pakkaphon Phongpadit
			Last Update : 01/09/2558
			Role : Get log user connection from database
			References : 1. OPPMs_Controller 
			Variable : $sql - save command sql 
		---------------------------------------*/ 
		public function GetLogConnect(){
			$sql = "SELECT * FROM ".$this->oppms->database.".ppm_log_connect 
					ORDER BY logc_date DESC limit 6";
			return $this->oppms->query($sql,array());
		}
		//########################################################
		
	}