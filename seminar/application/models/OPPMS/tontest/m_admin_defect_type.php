<?php
include_once("da_admin_defect_type.php");
class M_admin_defect_type extends Da_admin_defect_type  {
	
	function __construct(){
		parent ::__construct();
	}
	
	function GetAllDefectType(){
		$sql = "SELECT dft_id, dft_seq, dft_number,dft_name,dft_desc 
				FROM ppm_defect_type ORDER BY dft_number";
		$query = $this->oppms->query($sql)->result_array();
		return $query;
	}
	
	function GetDefectType(){
		$sql = "SELECT * FROM ppm_defect_type 
					WHERE dft_id=(select max(dft_id) FROM ppm_defect_type)";
		return $this->oppms->query($sql,array());
	}
}
?>