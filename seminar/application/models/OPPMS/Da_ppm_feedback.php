<?php
	/*
		Description for Model : Model สำหรับการจัดการ ppm_feedback
		Last Update By : Padon Mungsanti
		Last Update : 26/09/58
	*/
?>

<?php
	include_once("Oppms_model.php");
	class Da_ppm_feedback extends OPPMS_Model{
		public $fb_id;
		public $fb_name;
		public $fb_date;
		public $fb_desc;
		public $fb_solution;
		public $fb_fbs_id;
		
		//########################################################
		/*--------------------------------------
			Funtion Name : __construct
			Creater : Padon Mungsanti
			Last Edit By : Padon Mungsanti
			Last Update : 26/09/58
			Role : constructor
			Referent : -
			Variable : -
		---------------------------------------*/ 
		function __construct() {
			parent::__construct();
		}
		//########################################################

		//########################################################
		/*--------------------------------------
			Funtion Name : UpdateAdminFeedback
			Creater : Padon Mungsanti
			Last Edit By : Padon Mungsanti
			Last Update : 26/09/58
			Role : Edit feedback
			Referent : 1.Admin
			Variable : -
		---------------------------------------*/ 
			function UpdateAdminFeedback() {
				$sql = "UPDATE ".$this->oppms_db.".ppm_feedback
						SET fb_solution = ?, fb_fbs_id = ?
						WHERE fb_id = ?";
				$this->oppms->query($sql,array($this->fb_solution,$this->fb_fbs_id,$this->fb_id));		
			}
		//########################################################
		
		//########################################################
		/*--------------------------------------
			Funtion Name : InsertUserFeedback
			Creater : Rakchon Noipathom
			Last Edit By : Rakchon Noipatho,
			Last Update : 26/09/58
			Role : Add problem of user
			Referent : 1.Admin
			Variable : -
		---------------------------------------*/ 
			function InsertUserFeedback(){
				$sql = "INSERT INTO ".$this->oppms_db.".ppm_feedback (fb_name,fb_date,fb_desc,fb_fbs_id) VALUES (?,?,?,?) ";
				$this->oppms->query($sql,array($this->fb_name,$this->fb_date,$this->fb_desc,$this->fb_fbs_id));
			}
		//########################################################
		
	}
?>