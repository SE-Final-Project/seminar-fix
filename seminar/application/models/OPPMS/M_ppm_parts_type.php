<?php 
	/*
		Description for Model : Command for ppm_parts_type
		Last Update By : Rakchon Noipathom
		Last Update : 08/11/2558
	*/
?>
<?php 
	include_once("Da_ppm_parts_type.php");
	class M_ppm_parts_type extends Da_ppm_parts_type{
		//########################################################
		/*--------------------------------------
			Function Name : GetAllPartType
			Creator : Anupun Suwankornkij
			Last Edit By : -
			Last Update : 05/11/2558
			Role : Get all data part type
			References : 1.Estimate
						 2.Admin
			Variable : -
		---------------------------------------*/ 
		public function GetAllPartType(){ 
			$sql = 	"SELECT * FROM ".$this->oppms->database.".ppm_parts_type";
			return $this->oppms->query($sql,array());
		}
		//########################################################
		
	} 
?>