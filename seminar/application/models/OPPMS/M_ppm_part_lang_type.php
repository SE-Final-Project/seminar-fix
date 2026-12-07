<?php 
	/*
		Description for Controller/Model/View : Model for database ppm_part_lang_type
		Last Update By : Rakchon Noipathom
		Last Update : 18/11/2558 
	*/
?>
<?php 
	include_once("Da_ppm_part_lang_type.php");
	class M_ppm_part_lang_type extends Da_ppm_part_lang_type {
		
		public function get_lang_IDtype(){
			$sql = "SELECT * 
			FROM ".$this->oppms->database.".ppm_part_lang_type AS a 
			RIGHT JOIN ".$this->oppms->database.".ppm_parts_type AS b ON a.plt_ptt_id = b.ptt_id
			GROUP BY b.ptt_name";
			return  $this->oppms->query($sql,array());
		}
		
		public function GetPartLangByIdLanguage(){
			$sql = "SELECT pt.ptt_id,pt.ptt_name 
					FROM ".$this->oppms->database.".ppm_part_lang_type pl 
					INNER JOIN ".$this->oppms->database.".ppm_parts_type pt ON pt.ptt_id = pl.plt_ptt_id 
					WHERE pl.plt_lang_id = ?";
			return $this->oppms->query($sql,array($this->plt_lang_id));
		}
		
		public function GetLanguageByPartType(){
			$sql = "SELECT plt_ptt_id, lang_name 
					FROM ".$this->oppms->database.".ppm_part_lang_type 
					INNER JOIN ".$this->oppms->database.".ppm_language 
					ON ppm_language.lang_id=ppm_part_lang_type.plt_lang_id";
			return $this->oppms->query($sql, array());
		}
	}
?>