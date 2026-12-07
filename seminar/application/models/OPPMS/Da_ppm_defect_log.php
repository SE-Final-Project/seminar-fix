<?php
/*
	Description for Model : da_template_config for insert update delete
	Last Update By : Piyabut Normphachit
	Last Update : 
*/
?>
<?php 
	include_once('Oppms_model.php');
	class Da_ppm_defect_log extends OPPMS_Model {
		public $dfl_id;
		public $dfl_status;
		public $dfl_desc;
		public $dfl_time;
		public $dfl_seq;
		public $dfl_num_def;
		public $dfl_inject_phs_id;
		public $dfl_remove_phs_id;
		public $dfl_timl_id;
		public $dfl_dfl_id;
		public $dfl_dft_id;
		public $dfl_pg_id;
		
		//########################################################################################
        /*
        Function Name : InsertDefectlog
		Creator : Piyabut Normphachit
		Last Edit By :  
		Last Update : 22/08/2558
		Role : Insert defectlog
		References : 1.Defectlog
		Variable : 
        */
		#------------------------------------------------------------------------------------------------	
		function InsertDefectlog(){
			$sql = "INSERT INTO ".$this->oppms->database.".ppm_defect_log(dfl_seq,dfl_timl_id,dfl_dfl_id,dfl_pg_id) 
					VALUES (?,?,?,?)";
			$this->oppms->query($sql,array($this->dfl_seq,$this->dfl_timl_id,$this->dfl_dfl_id,$this->dfl_pg_id));
			return $this->oppms->insert_id(); // insert_id is function of ci return pk this function after insert
		}
		#------------------------------------------------------------------------------------------------
		//########################################################################################
		
		//########################################################################################
        /*
        Function Name : UpdateDefectlog
		Creator : Piyabut Normphachit
		Last Edit By :  
		Last Update : 22/08/2558 18.40
		Role : Update defect for complete
		References : 1.Defectlog 
		Variable : 
        */
		function UpdateDefectlog(){
			$sql = "UPDATE ".$this->oppms->database.".ppm_defect_log SET dfl_status = 'Yes', dfl_time = ? ,
					dfl_num_def = ?,dfl_inject_phs_id = ?,dfl_remove_phs_id = ? ,dfl_dft_id = ? WHERE dfl_id = ?";
			return $this->oppms->query($sql,array($this->dfl_time,$this->dfl_num_def,$this->dfl_inject_phs_id,$this->dfl_remove_phs_id,$this->dfl_dft_id,$this->dfl_id));
		}
		//########################################################################################
		
		//########################################################################################
        /*
        Function Name : UpdateDescByDflId
		Creator : Piyabut Normphachit
		Last Edit By :  
		Last Update : 22/08/2558 18.40
		Role : Update description defect
		References : 1.Defectlog
		Variable : 
        */
		#------------------------------------------------------------------------------------------------	
		function UpdateDescByDflId(){
				$sql = "UPDATE ".$this->oppms->database.".ppm_defect_log SET dfl_desc = ? WHERE dfl_id = ?";
			return $this->oppms->query($sql,array($this->dfl_desc,$this->dfl_id));
		}
		#------------------------------------------------------------------------------------------------	
		//########################################################################################
	}
?>