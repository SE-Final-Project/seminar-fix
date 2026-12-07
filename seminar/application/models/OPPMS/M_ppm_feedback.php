<?php
	/*
		Description for Model : Model การจัดการ ppm_feedback
		Last Update By : Padon Mungsanti
		Last Update : 26/09/58
	*/
?>

<?php
	include_once("Da_ppm_feedback.php");
	class M_ppm_feedback extends Da_ppm_feedback{
		
		//########################################################
			/*--------------------------------------
				Funtion Name : __construct
				Creater : Padon Mungsanti
				Last Edit By : Padon Mungsanti
				Last Update : 26/09/58
				Role : constructor of class
				Referent : -
				Variable : -
			---------------------------------------*/ 
		function __construct() {
			parent::__construct();
		}
		//########################################################

		//########################################################
			/*--------------------------------------
				Funtion Name : GetAllFeedback
				Creater : Padon Mungsanti
				Last Edit By : Padon Mungsanti
				Last Update : 26/09/58
				Role : Get data from ppm_feedback
				Referent : 1.Admin
				Variable : -
			---------------------------------------*/ 
		function GetAllFeedback(){
			$sql = "SELECT * FROM ".$this->oppms_db.".ppm_feedback 
					INNER JOIN ".$this->oppms_db.".ppm_feedback_status ON fb_fbs_id = fbs_id 
					ORDER BY fb_date DESC";
			return $this->oppms->query($sql)->result_array();
		}
		//########################################################
		
		//########################################################
			/*--------------------------------------
				Funtion Name : GetFeedback
				Creater : Padon Mungsanti
				Last Edit By : Padon Mungsanti
				Last Update : 26/09/58
				Role : Get data from ppm_feedback
				Referent : 1.Admin
				Variable : -
			---------------------------------------*/ 
		function GetFeedback(){
			$sql = " SELECT * FROM ".$this->oppms_db.".ppm_feedback WHERE fb_id = ? ";
			return $this->oppms->query($sql,array($this->fb_id));
		}
		//########################################################
	}
?>