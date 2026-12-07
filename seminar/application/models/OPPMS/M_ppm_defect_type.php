<?php
	/*
		Description for Model :
		Last Update By : Pharnuwat Phetampai
		Last Update : 06/09/58
	*/
?>
<?php 
	include_once("Da_ppm_defect_type.php");
	class M_ppm_defect_type extends Da_ppm_defect_type { 
		//########################################################
			/*--------------------------------------
				Function Name : __construct
				Creator : Padon Mungsanti
				Last Edit By : Padon Mungsanti
				Last Update : 06/09/58
				Role : construct ของ class
				References : -
				Variable : -
			---------------------------------------*/ 
		function __construct() {
			parent::__construct();
		}
		//########################################################
		
		//########################################################
		/*--------------------------------------
			Function Name : GetAllDefectType
			Creator : Pharnuwat Phetampai
			Last Edit By : Pharnuwat Phetampai
			Last Update : 06/09/58
			Role : get type of defect
			References : 1.admin
			Variable : -
		---------------------------------------*/ 
		function GetAllDefectType() {
			
			$sql = "SELECT dft_id, dft_seq, dft_number,dft_name,dft_desc 
					FROM ".$this->oppms->database.".ppm_defect_type ORDER BY dft_number";
			$query = $this->oppms->query($sql)->result_array();
			return $query ;
		}
		//########################################################
			function GetAllDefectTypeNonResult() {
			
			$sql = "SELECT dft_id, dft_seq, dft_number,dft_name,dft_desc 
					FROM ".$this->oppms->database.".ppm_defect_type ORDER BY dft_number";
			$query = $this->oppms->query($sql);
			return $query ;
		}
		//########################################################
		/*--------------------------------------
			Function Name : GetAllSeq
			Creator : Padon Mungsanti
			Last Edit By : Padon Mungsanti
			Last Update : 06/09/58
			Role : ดึงจำนวนชนิดของข้อผิดพลาดทั้งหมดจากฐานข้อมูล
			References : 1.Admin
			Variable : -
		---------------------------------------*/ 
		function GetAllSeq(){
			$sql = 'SELECT COUNT(*) AS seq_all FROM '.$this->oppms_db.'.ppm_defect_type';
			$query = $this->oppms->query($sql , array());
			return $query;
		}
		//########################################################
		
		//########################################################
		/*--------------------------------------
			Function Name : GetDefectTypeById
			Creator : Padon Mungsanti
			Last Edit By : Padon Mungsanti
			Last Update : 06/09/58
			Role : ดึงชนิดของข้อผิดพลาดตามไอดี
			References : 1.Admin
			Variable : -
		---------------------------------------*/ 
		function GetDefectTypeById(){
			$sql = "SELECT * FROM ".$this->oppms->database.".ppm_defect_type 
					WHERE dft_id = ?";
			return $this->oppms->query($sql, array($this->dft_id));
		}
		//########################################################
	}
?>