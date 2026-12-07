<?php
	/*
		Description for Controller/Model/View : Model for all command to get data from ppm_part_lang_type
		Last Update By : Rakchon Noipathom
		Last Update : 18/11/2558
	*/
?>
<?php 
	include_once("Oppms_model.php");
	class Da_ppm_part_lang_type extends OPPMS_Model {
		
		public $plt_id;
		public $plt_ptt_id;
		public $plt_lang_id;
		
		public function InsertPartLang(){
			$sql = "INSERT INTO ".$this->oppms_db.".ppm_part_lang_type (plt_ptt_id,plt_lang_id) VALUE(?,?)";
			$this->oppms->query($sql, array($this->plt_ptt_id,$this->plt_lang_id));
		}
		
		/*public function DeletePartLang(){
				$sql =	"DELETE FROM ".$this->oppms_db.".ppm_part_lang_type WHERE plt_ptt_id = ?";
				$this->oppms->query($sql, array($this->plt_ptt_id));
		}*/
		
		public function DeletePartLang(){
				$sql =	"DELETE a,b FROM ".$this->oppms_db.".ppm_part_lang_type as a 
						RIGHT JOIN ".$this->oppms_db.".ppm_parts_type as b ON a.plt_ptt_id=b.ptt_id 
						WHERE b.ptt_id = ?";
				$this->oppms->query($sql, array($this->ptt_id));
		}
	}
?>