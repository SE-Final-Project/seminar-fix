<?php
include_once("da_poppy_assess.php");
class M_assess_form_pp extends Da_assess_form_pp{
	
	function__construct(){
		parent::construct();
	}
	public function select(){
		$sql="SELECT *FORM amis_assess_form";
		$rs = $this->db->query($sql);
		return $rs;
		
	}//select
	
	
}
?>
