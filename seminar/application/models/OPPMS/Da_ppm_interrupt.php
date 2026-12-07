<?php
/*
	Description for Model : Model for command database ppm_timelog_interrupt
	Last Update By : Pakkaphon Phongpadit
	Last Update : 
*/
?>
<?php 
	include_once('Oppms_model.php');
	class Da_ppm_interrupt extends OPPMS_Model {
		public $titp_seq;
		public $hour;
		public $min;
		public $titp_desc;
		public $titp_timl_id;
		
		//########################################################
		/*--------------------------------------
			Function Name : InsertInterrupt
			Creator : Pakkaphon Phongpadit
			Last Edit By : -
			Last Update : 16/09/2558
			Role : Insert interrupt time 
			References : 1.Timelog
			Variable : 
		---------------------------------------*/ 
		function InsertInterrupt(){
			$sql = "INSERT INTO ppm_timelog_interrupt(titp_seq,titp_time,titp_desc,titp_timl_id) VALUES(0,'$this->hour:$this->min:00',?,?)";
			$this->oppms->query($sql,array($this->titp_desc,$this->titp_timl_id));
		}
		//########################################################
	}