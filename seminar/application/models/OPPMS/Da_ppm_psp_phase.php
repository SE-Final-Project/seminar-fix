 <?php
	/*
		Description for Controller/Model/View :  Model เป็นการ เพิ่ม ลบ  แก้ไข ใน ตาราง ppm_psp_phase
		Last Update By : Rakchon Noipathom
		Last Update : 20/09/2558 
	*/
	
	include_once("Oppms_model.php");
	class Da_ppm_psp_phase extends OPPMS_Model {
		public $pphs_seq;
		public $pphs_pspt_id;
		public $pphs_phs_id;
	
		//########################################################
		/*--------------------------------------
			Funtion Name : InsertPspPhase
			Creater : Rakchon Noipathom
			Last Edit By : Rakchon Noipathom
			Last Update : 20/09/2558
			Role : Add phase php
			Referent : 1.Admin
			Variable : 
		---------------------------------------*/ 
		function InsertPspPhase(){
			$sql = 'INSERT INTO '.$this->oppms_db.'.ppm_psp_phase (pphs_seq,pphs_pspt_id,pphs_phs_id) VALUES (?,?,?)';
			$this->oppms->query($sql,array($this->pphs_seq,$this->pphs_pspt_id,$this->pphs_phs_id));	
		}
		//########################################################
		
		//########################################################
		/*--------------------------------------
			Funtion Name : DeletePspPhase
			Creater : Rakchon Noipathom
			Last Edit By : Rakchon Noipathom
			Last Update : 20/09/2558
			Role : Delete php type and phase in php type table
			Referent : 1.Admin
			Variable : 
		---------------------------------------*/ 
		function DeletePspPhase(){
			$sql = "DELETE FROM ".$this->oppms_db.".ppm_psp_phase WHERE pphs_pspt_id = ? ";	
			$this->oppms->query($sql,array($this->pphs_pspt_id));
		}
	}
?>