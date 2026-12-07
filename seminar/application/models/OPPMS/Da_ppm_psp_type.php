<?php
	/*
	Description for Model : for insert delete and update value
	Last Update By : Rakchon Noipathom
	Last Update : 
	*/
	
	include_once('Oppms_model.php');
	class Da_ppm_psp_type extends OPPMS_Model {
		
		public $pspt_id;
		public $pspt_seq;
		public $pspt_name;
	
	//#######################################################################
        /*
        Funtion Name : InsertPsp
		Creater : Rakchon Noipathom
		Last Edit By :  
		Last Update : 13/09/2558 20.10
		Role : Insert new psp
		Referent : 1.Admin
		Variable : 
        */
		
		function InsertPsp(){
			$sql = 'INSERT INTO '.$this->oppms_db.'.ppm_psp_type (pspt_seq,pspt_name) VALUES (?,?)';
			$this->oppms->query($sql,array($this->pspt_seq,$this->pspt_name));
			return $this->oppms->insert_id();
		}
	//#######################################################################
	
	//#######################################################################
        /*
        Funtion Name : DeletePsp
		Creater : Rakchon Noipathom
		Last Edit By :  
		Last Update : 13/09/2558 20.14
		Role : Delete psp
		Referent : 1.Admin
		Variable : 
        */
		
		function DeletePsp(){
			$sql = "DELETE FROM ".$this->oppms_db.".ppm_psp_type WHERE pspt_id = ?";
			$this->oppms->query($sql,array($this->pspt_id));
		}
	//#######################################################################	
	
	//#######################################################################
        /*
        Funtion Name : UpdatePsp
		Creater : Rakchon Noipathom
		Last Edit By :  
		Last Update : 13/09/2558 20.16
		Role : Update psp
		Referent : 1.Admin
		Variable : 
        */
		
		function UpdatePsp(){
			$sql = "UPDATE ".$this->oppms_db.".ppm_psp_type SET pspt_name = ? WHERE pspt_id = ?";
			$this->oppms->query($sql,array($this->pspt_name,$this->pspt_id));
		}
	//#######################################################################
	
	}