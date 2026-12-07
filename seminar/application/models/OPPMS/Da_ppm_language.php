<?php        /*
			Description for Controller/Model/View : da_ppms_language for insert update delete
			Last Update By : Pakkaphon Phongpadit
			Last Update : 23/08/2558
		*/
?>
<?php 
	include_once('Oppms_model.php');
	
	class Da_ppm_language extends OPPMS_Model {
		public $lang_id;
		public $lang_name;
	
		//########################################################
		/*--------------------------------------
			Function Name : InsertsLang 
			Creator : Mongkon Niyomrattana
			Last Edit By :  
			Last Update : 22/08/2558
			Role : Insert language table 
			References : 1.Admin
			Variable : 
		---------------------------------------*/
		function InsertsLang(){
			$sql = "INSERT INTO ".$this->oppms_db.".ppm_language(lang_name) VALUE(?)";
			$this->oppms->query($sql,array($this->lang_name));
		}
		//########################################################
		
		
		//########################################################
		/*--------------------------------------
			Function Name : UpdateLang 
			Creator : Mongkon Niyomrattana
			Last Edit By :  
			Last Update : 22/08/2558
			Role : 
			References : 1.Admin
			Variable : 
		---------------------------------------*/
		function UpdateLang(){
			$sql = "UPDATE ".$this->oppms_db.".ppm_language 
					SET lang_name=? WHERE lang_id = ?";
			$this->oppms->query($sql,array($this->lang_name,$this->lang_id));
		}
		//########################################################
		
		//########################################################
		/*--------------------------------------
			Function Name : DeleteLang 
			Creator : Mongkon Niyomrattana
			Last Edit By :  
			Last Update : 22/08/2558
			Role : 1.Admin
			References : 
			Variable : 
		---------------------------------------*/
		function Deletelang(){
			$sql = "DELETE FROM ".$this->oppms_db.".ppm_language 
					WHERE lang_id = ?";
			$this->oppms->query($sql,array($this->lang_id));		
		}
		//########################################################
	}
?>