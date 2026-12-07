<?php
	/*
		Description for Controller/Model/View : Model command for ppm_language
		Last Update By : Pakkaphon Phongpadit
		Last Update : 23/08/2558
	*/
?>
<?php 
	include_once('Da_ppm_language.php');
    class M_ppm_language extends Da_ppm_language{
    //###################################################################
        /*
        Function Name : GetLanguageByOrderName
		Creator : Piyapan Nansathid
		Last Edit By :  Piyabut Normphachit
		Last Update : 10/11/2558
		Role : Get name sort by name 
		References : - 1.Project
					 - 2.Admin 
		Variable : $sql = sql use query data name
        */
        public function GetLanguageByOrderName(){
            $sql = "SELECT * FROM ".$this->oppms->database.".ppm_language 
					ORDER BY lang_name ASC";
            return $this->oppms->query($sql,array());
        }
	//###################################################################
	
    //###################################################################
        /*
        Function Name : GetLanguageByLastUpdate
		Creator : Unknown
		Last Edit By :  Unknown
		Last Update : Unknown
		Role : Unknown
		References : 1.Admin
		Variable : Unknown
        */
        public function GetLanguageByLastUpdate(){
			$sql = "SELECT * FROM ".$this->oppms->database.".ppm_language 
					WHERE lang_id = (SELECT max(lang_id) FROM ".$this->oppms->database.".ppm_language)";
			return $this->oppms->query($sql,array());
		}
			
	//###################################################################
        /*
        Function Name : GetLanguageById
		Creator : Rakchon Noipathom
		Last Edit By :  Piyabut Normphachit
		Last Update : 10/11/2558
		Role : get data by lang_id 
		References : 1.Admin
		Variable : 
        */
		public function GetLanguageById(){
			$sql = "SELECT * FROM ".$this->oppms->database.".ppm_language 
					WHERE lang_id = ?";
			return $this->oppms->query($sql,array($this->lang_id));
		}
	//###################################################################
       
    }
?>