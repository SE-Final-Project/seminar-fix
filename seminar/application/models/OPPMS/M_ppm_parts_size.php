<?php 
	/*
		Description for Model : Command for ppm_parts_size
		Last Update By : Rakchon Noipathom
		Last Update : 08/11/2558 
	*/
?>

<?php 
	include_once("Da_ppm_parts_size.php");
	class M_ppm_parts_size extends Da_ppm_parts_size{
		//########################################################
		/*--------------------------------------
		Function Name : GetAllPartsSize
		Creator : Anupun Suwankornkij
		Last Edit By : Anupun Suwankornkij
		Last Update : 05/11/2558
		Role : Get all parts size
		References : 1.Estimate
		Variable : -
		---------------------------------------*/ 
		function GetAllPartsSize(){
			$sql = "SELECT *
					FROM ".$this->oppms->database.".ppm_parts_size";
			return $this->oppms->query($sql,array());	
		}			
		//########################################################
		
		//########################################################
		/*--------------------------------------
		Function Name : GetPartsSizeByLangId
		Creator : Rakchon Noipathom
		Last Edit By : Rakchon Noipathom
		Last Update : 08/11/2558
		Role : Get parts size by id language
		References : 1.Admin
		Variable : -
		---------------------------------------*/ 
			function GetPartsSizeByLangId(){
				$sql = "SELECT * FROM ".$this->oppms->database.".ppm_parts_size WHERE pts_lang_id = ?";
				return $this->oppms->query($sql,array($this->pts_lang_id));
			}
		//########################################################
		
		
	}

?>