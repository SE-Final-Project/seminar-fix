<?php
include_once("oppms_model.php");
Class Da_admin_defect_type Extends OPPMs_model{
	public $dft_id;
	public $dft_seq;
	public $dft_number;
	public $dft_name;
	public $dft_desc;
	
	function __construct(){
		 parent:: __construct();
	}
	function InsertDefectType(){
		$sql = "INSERT INTO ppm_defect_type
			(dft_seq, dft_number, dft_name, dft_desc) VALUES (?,?,?,?)";
		$this->oppms->query($sql,array($this->dft_seq, $this->dft_number, $this->dft_name, $this->dft_desc));	
		return $this->oppms->insert_id();
	}
	
	function UpdateDefectType(){
		$sql = "UPDATE ppm_defect_type 
				SET dft_number = ?, dft_name = ?, dft_desc = ? 
				WHERE dft_id = ?";
		return $this->oppms->query($sql,array($this->dft_number, $this->dft_name, $this->dft_desc, $this->dft_id));
	}
	
	function DeleteDefectType(){
		$sql = "DELETE FROM ppm_defect_type 
				WHERE dft_id = ?";
		$this->oppms->query($sql,array($this->dft_id));
	}
}
?>