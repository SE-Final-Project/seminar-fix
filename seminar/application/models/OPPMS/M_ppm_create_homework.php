<?php
	/*
		Description for Controller/Model/View :
		Last Update By : Anupun Suwankornkij
		Last Update : 08/09/2558 
	*/
?>
<?php 
	include_once("Da_ppm_create_homework.php");
	class M_ppm_create_homework extends Da_ppm_create_homework {
		public function GetListHomework(){
			$sql = "SELECT a.chw_name as name ,a.chw_date as creat_date ,a.chw_send as send_date ,b.pspt_name as type_psp,c.stdy_num as name_year FROM ".$this->oppms->database.".ppm_create_homework as a inner join ".$this->oppms->database.".ppm_psp_type as b on a.chw_pspt_id = b.pspt_id inner join ".$this->oppms->database.".ppm_student_year as c on a.chw_stdy_id = c.stdy_id";
			return $this->oppms->query($sql,array());

		}
	/* 	public function GetHomework(){
			$sql = "SELECT * FROM ".$this->oppms->database.".ppm_create_homework a 
					LEFT JOIN ".$this->oppms->database.".ppm_psp_type b ON a.chw_pspt_id = b.pspt_id 
					LEFT JOIN ".$this->oppms->database.".ppm_student_year c ON a.chw_stdy_id = c.stdy_id 
					LEFT JOIN ".$this->oppms->database.".ppm_student_section d ON a.chw_stdsc_id = d.stdsc_id
					LEFT JOIN ".$this->oppms->database.".ppm_teacher e ON a.chw_tech_id = e.tech_id";
			return $this->oppms->query($sql,array());
		} */
		
		
		public function GetHomework(){
			$sql = "SELECT * FROM ".$this->oppms->database.".ppm_create_homework";
			return $this->oppms->query($sql);
		}
		
	}
?>