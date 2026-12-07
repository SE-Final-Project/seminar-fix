<?php
	/*
			Description for Model : Command for ppm_parts_additions
			Last Update By : Anupun Suwankornkij
			Last Update : 07/11/2558
	*/
?>

<?php
	include_once("Oppms_model.php");
	class Da_ppm_parts_additions extends OPPMS_Model{
		public $pa_id;
		public $pa_name;
		public $pa_size_e;
		public $pa_size_a;
		public $pa_item_e;
		public $pa_nrs;
		public $pa_pts_id;
		public $pa_psp_id;
		public $pts_lang_id;
		public $pts_ptt_id;
		public $pts_rs_id;

		function __construct(){
			parent::__construct();
		}

		//########################################################
		/*--------------------------------------
			Function Name : InsertEstimatePart
			Creator : Adisorn Ponjaroenrat
			Last Edit By : Anupun Suwankornkij
			Last Update : 07/11/2558
			Role : Insert estimate part additions into database ppm_parts_additions
			References : 1.Estimate
			Variable : -
		---------------------------------------*/
		function InsertEstimateAdd(){
			$sql = "INSERT INTO ".$this->oppms->database.".`ppm_parts_additions`(`pa_name`,`pa_size_e`,`pa_item_e`,`pa_nrs`,`pa_psp_id`)
					VALUES (?,?,?,?,?)";
			return $this->oppms->query($sql,array($this->pa_name,$this->pa_size_e,$this->pa_item_e,$this->pa_nrs,$this->pa_psp_id));
		}
		//########################################################

		//########################################################
		/*--------------------------------------
			Function Name : UpdateEstimatePart
			Creator : Piyabut Normphachit
			Last Edit By : Piyabut Normphachit
			Last Update : 09/11/2558
			Role : Edit parts additions by id part additions
			References : -
			Variable : -
		---------------------------------------*/
		function UpdateEstimatePart(){
			$sql = "UPDATE ".$this->oppms->database.".`ppm_parts_additions` SET pa_size_a=?,pa_item_a=?
					WHERE pa_id = ?";
			return $this->oppms->query($sql,array($this->pa_size_a,$this->pa_item_a,$this->pa_id));
		}
		//########################################################

		//########################################################
		/*--------------------------------------
			Function Name : InsertActualEstimateAdd
			Creator : Piyabut Normphachit
			Last Edit By : Piyabut Normphachit
			Last Update : 09/11/2558
			Role : Insert Actual of estimate into database ppm_parts_additions
			References : -
			Variable : -
		---------------------------------------*/
		function InsertActualEstimateAdd(){
			$sql = "INSERT INTO ".$this->oppms->database.".`ppm_parts_additions`(`pa_name`,`pa_size_a`,`pa_item_a`,`pa_psp_id`,pa_form_e)
					VALUES (?,?,?,?,'N')";
			return $this->oppms->query($sql,array($this->pa_name,$this->pa_size_a,$this->pa_item_a,$this->pa_psp_id));
		}
		//########################################################

		//########################################################
		/*--------------------------------------
			Function Name : DeleteActualEstimateAdd
			Creator : Piyabut Normphachit
			Last Edit By : Piyabut Normphachit
			Last Update : 09/11/2558
			Role : Delete Actual of estimate by id estimate
			References : -
			Variable : -
		---------------------------------------*/
		function DeleteActualEstimateAdd(){
			$sql = "DELETE FROM ".$this->oppms->database.".ppm_parts_additions
			WHERE pa_form_e='N' AND pa_psp_id=?";
			return $this->oppms->query($sql,array($this->pa_psp_id));
		}
		//########################################################

	}

?>
