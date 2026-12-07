<?php
	/*
		Description for Controller/Model/View : Model สำหรับตาราง Da_ppm_send_homework
		Last Update By : Adisorn Ponjaroenrat
		Last Update : 20/09/2558 
	*/
?>
<?php
	include_once("Da_ppm_send_homework.php");
	class M_ppm_send_homework extends Da_ppm_send_homework {
		
		//########################################################
		/*--------------------------------------
			Funtion Name : 
			Creater : Adisorn Ponjaroenrat
			Last Edit By : Adisorn Ponjaroenrat
			Last Update : 20/09/2558
			Role : 
			Referent : controller c_sendhw/ShowSentHomework
			Variable : $sql มีไว้เก็บคำสั่ง sql
		---------------------------------------*/ 
		public function GatAll(){ 
			$sql = "";
			return $this->oppms->query($sql,array());
		}
		//########################################################
?>