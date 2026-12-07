<?php 
	/*
		Description for Model : Command for ppm_real_size
		Last Update By : Anupun Suwankornkij
		Last Update : 07/11/2558
	*/

?>
<?php 
	include_once("Da_ppm_real_size.php");
	class M_ppm_real_size extends Da_ppm_real_size{
		//########################################################
		/*--------------------------------------
			Function Name : GetAllRealSize
			Creator : Anupun Suwankornkij
			Last Edit By : -
			Last Update : 05/11/2558
			Role : Get all data real size
			References : 1.Estimate
						 2.Admin
			Variable : -
		---------------------------------------*/ 
		public function GetAllRealSize(){ 
			$sql = 	"SELECT * FROM ".$this->oppms_db.".ppm_real_size";
			return $this->oppms->query($sql, array());
		}
		//########################################################
		
		//########################################################
		/*--------------------------------------
			Function Name : GetRelSizeByReusedId
			Creator : Anupun Suwankornkij
			Last Edit By : -
			Last Update : 07/11/2558
			Role : Get data real size by id reused
			References : -
			Variable : -
		---------------------------------------*/ 
		public function GetRelSizeByReusedId(){ 
			$sql = 	"SELECT * FROM ".$this->oppms_db.".ppm_real_size
					WHERE pts_rs_id = ?";
			return $this->oppms->query($sql, array($this->pts_rs_id));
		}
		//########################################################
		
	} 
?>