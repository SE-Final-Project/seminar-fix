<?php
/*
	Description for Model : da_template_config for insert update delete
	Last Update By : Piyabut Normphachit
	Last Update : 
*/
?>
<?php 
	include_once('Oppms_model.php');
	class Da_ppm_defect_history extends OPPMS_Model {
		public $dfh_id;
		public $dfh_seq;
		public $dfh_start;
		public $dfh_stop;
		public $dfh_time;
		public $dfh_dfl_id;
	
	//###########################################################################
    /*
        Funtion Name : InsertDefectHistory
		Creater : Piyabut Normphachit
		Last Edit By :  
		Last Update : 30/09/2558 14.28
		Role : Insert new defect_history for new Defect record (start time defect)
		Referent : - 
		Variable : 
    */
        
		function InsertDefectHistory(){
			$sql = "INSERT INTO ".$this->oppms->database.".ppm_defect_history(dfh_seq,dfh_start,dfh_dfl_id) 
					VALUES (?,now(),?)";
			$this->oppms->query($sql,array($this->dfh_seq,$this->dfh_dfl_id));
			return $this->oppms->insert_id();//insert_id is function of ci return pk this function after insert
		} // dfh_seq , dfh_dfl_id
		
		
	//###########################################################################
	
	//###########################################################################
    /*
        Funtion Name : UpdateDefectHistory
		Creater : Piyabut Normphachit
		Last Edit By :  
		Last Update : 30/09/2558 14.28
		Role : Update to full data of defect_history by defect_history_id (stop time defect)
		Referent : - 
		Variable : 
    */
        
		function UpdateDefectHistory(){
			$sql = "UPDATE ".$this->oppms->database.".ppm_defect_history 
					SET dfh_stop = now(),dfh_time = TIMEDIFF(now(),dfh_start),dfh_status = 'Yes'
					WHERE dfh_id = ? ";
			$this->oppms->query($sql,array($this->dfh_id));	
		} // dfh_id
	//###########################################################################
	}
?>