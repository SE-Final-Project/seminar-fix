<?php
	/*
	Description for Model : for get value
	Last Update By : Rakchon Noipathom
	Last Update : 
	*/
	
	include_once('Da_ppm_psp_type.php');
	class M_ppm_psp_type extends Da_ppm_psp_type{
		
		//#######################################################################
        /*
        Funtion Name : GetAllPsp
		Creater : Rakchon Noipathom
		Last Edit By :  
		Last Update : 13/09/2558 19.17
		Role : Get all psp
		Referent : 1.Admin
		Variable : 
        */
			function GetAllPsp(){
				$sql = 'SELECT * FROM '.$this->oppms_db.'.ppm_psp_type ORDER BY pspt_name';
				return $this->oppms->query($sql,array());
			}
		//#######################################################################
		
		//#######################################################################
        /*
        Funtion Name : GetPspById
		Creater : -
		Last Edit By :  
		Last Update : -
		Role : -
		Referent : 1.Admin
		Variable : 
        */
		function GetPspById(){
			$sql = 'SELECT * FROM '.$this->oppms_db.'.ppm_psp_type WHERE pspt_id = ?';
			return $this->oppms->query($sql,array($this->pspt_id));
		}
		//#######################################################################
	}
?>