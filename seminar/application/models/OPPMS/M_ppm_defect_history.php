<?php
	/*
		Description for Controller/Model/View :
		Last Update By : Piyabut Normphachit
		Last Update : 08/09/2558 
	*/
?>
<?php 	
	include_once('Da_ppm_defect_history.php');
	class M_ppm_defect_history extends Da_ppm_defect_history {

	//###########################################################################
    /*
        Funtion Name : GetAllTimeByDflId
		Creater : Piyabut Normphachit
		Last Edit By :  
		Last Update : 30/09/2558 14.30
		Role : Get SUM of time by defect_log_id
		Referent : - 
		Variable : 
    */
        function GetAllTimeByDflId(){
			$sql = "SELECT SUM(dfh_time) AS sum_time FROM ".$this->oppms->database.".ppm_defect_history 
					WHERE dfh_dfl_id = ?";
			$this->oppms->query($sql,array($this->dfh_dfl_id));	
		} // dfh_id
	//###########################################################################
		
	}
?>