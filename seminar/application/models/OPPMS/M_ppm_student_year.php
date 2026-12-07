<?php
	/*
		Description for Controller/Model/View :
		Last Update By : Nutchapon Lohitrut
		Last Update : 08/09/2558 
	*/
?>
<?php 
	include_once("Da_ppm_student_year.php");
	class M_ppm_student_year extends Da_ppm_student_year {
		
		//########################################################
		/*--------------------------------------
			Funtion Name : GetYears
			Creater : Nutchapon Lohitrut
			Last Edit By : Nutchapon Lohitrut
			Last Update : 19/09/2558
			Role : 
			Referent : controller teacher/index
			Variable : $sql มีไว้เก็บคำสั่ง sql
		---------------------------------------*/ 
		public function GetYears(){
			$sql = "SELECT * FROM ".$this->oppms->database.".ppm_student_year";
			return $this->oppms->query($sql);
		}
	}
?>