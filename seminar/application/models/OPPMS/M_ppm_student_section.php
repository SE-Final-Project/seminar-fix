<?php
	/*
		Description for Controller/Model/View :
		Last Update By : Nutchapon Lohitrut
		Last Update : 20/09/2558 
	*/
?>
<?php 
	include_once("Da_ppm_student_section.php");
	class M_ppm_student_section extends Da_ppm_student_section {
		
		//########################################################
		/*--------------------------------------
			Funtion Name : GetYears
			Creater : Nutchapon Lohitrut
			Last Edit By : Nutchapon Lohitrut
			Last Update : 20/09/2558
			Role : 
			Referent : controller teacher/index
			Variable : $sql มีไว้เก็บคำสั่ง sql
		---------------------------------------*/ 
		public function GetSection(){
			$sql = "SELECT * FROM ".$this->oppms->database.".ppm_student_section";
			return $this->oppms->query($sql);
		}
	}
?>