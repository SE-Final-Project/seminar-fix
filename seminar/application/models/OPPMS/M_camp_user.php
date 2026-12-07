<?php
	include_once('Oppms_model.php');
	class M_camp_user extends OPPMS_Model {
		public $br_id;
		public $br_name;
		public $UsID;
		public $UsPassword;
		public $UsLogin;




		function Get_User_Check(){
			$cmd = "SELECT UsID,UsName,UsLogin,UsPassword FROM umuser  ORDER BY UsID ASC";
			return $this->ums->query($cmd);
		}
		
		function Get_User_By_id(){
			$cmd = "SELECT UsID,UsName,UsLogin,UsPassword FROM umuser  WHERE UsLogin = ? ORDER BY UsID ASC";
			return $this->ums->query($cmd,array($this->UsLogin));
		}

		function Update_password(){
			$cmd = "UPDATE umuser SET UsPassword = ? WHERE UsID = ?";
			$this->ums->query($cmd,array($this->UsPassword,$this->UsID));

		}


		function get_apple(){
			$cmd ="SELECT tel_brand.br_id,COUNT(tel_receipt.rc_sr_id) AS item,tel_brand.br_name,SUM(tel_series.sr_price) AS price FROM ".$this->oppms->database.".tel_receipt LEFT JOIN ".$this->oppms->database.".tel_seller ON ".$this->oppms->database.".tel_receipt.rc_sl_id = tel_seller.sl_id LEFT JOIN tel_series ON tel_receipt.rc_sr_id=tel_series.sr_id LEFT JOIN tel_brand ON tel_series.sr_br_id = tel_brand.br_id WHERE tel_brand.br_name =?";
			return $this->oppms->query($cmd,array($this->br_name));
		}

		function get_seller(){
			$cmd = "SELECT tel_brand.br_name,tel_seller.sl_name AS sell
			FROM ".$this->oppms->database.".tel_receipt
			LEFT JOIN ".$this->oppms->database.".tel_seller ON ".$this->oppms->database.".tel_receipt.rc_sl_id = tel_seller.sl_id
			LEFT JOIN tel_series ON tel_receipt.rc_sr_id=tel_series.sr_id
			LEFT JOIN tel_brand ON tel_series.sr_br_id = tel_brand.br_id
			WHERE tel_brand.br_name =?";
			return $this->oppms->query($cmd,array($this->br_name));
		}



		function get_all(){
			$cmd = "SELECT tel_receipt.rc_id,tel_receipt.rc_date,tel_seller.sl_id,tel_seller.sl_name,tel_series.sr_id,tel_series.sr_name,tel_series.sr_price,tel_brand.br_name
				FROM tel_receipt LEFT JOIN tel_seller ON tel_receipt.rc_sl_id = tel_seller.sl_id
				LEFT JOIN tel_series ON tel_receipt.rc_sr_id=tel_series.sr_id
				LEFT JOIN tel_brand ON tel_series.sr_br_id = tel_brand.br_id";
			return $this->oppms->query($cmd);
		}

		public function GetUser() {
			$sql = "SELECT us_id,us_fname,us_lname,us_email,us_tel FROM ".$this->oppms->database.".camp_user";
			$rs = $this->oppms->query($sql);
			return $rs;

		}

		public function insertUser(){
			$sql = "INSERT INTO ".$this->oppms_db.".camp_user(us_fname,us_lname,us_email,us_tel) VALUE(?,?,?,?)";
			$this->oppms->query($sql,array($this->us_fname,$this->us_lname,$this->us_email,$this->us_tel));
		}

		public function DelUser(){
			$sql = "DELETE FROM ".$this->oppms_db.".camp_user WHERE us_id = ?";
			$this->oppms->query($sql,array($this->us_id));
		}
	}
?>
