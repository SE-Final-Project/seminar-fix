<?php
	/*
		Description for Controller/Model/View :
		Last Update By : Pharnuwat Phetampai
		Last Update : 02/11/2558 
	*/
?>
<?php 
	include_once('Oppms_model.php');
	class M_ppm_report_es extends OPPMS_Model {
	
		public function getEstimateSize(){
			$sql = "SELECT psp_addition_a,psp_reuse_a,psp_delete_a,psp_modify_a,psp_addition_e,psp_reuse_e,psp_delete_e,psp_modify_e ,psp_loc_a,psp_loc_e,rp_size_a,rp_size_e,rp_name,pa_name,pa_size_a,pa_size_e,pa_item_a,pa_item_e
					FROM ".$this->oppms->database.".ppm_psp a
					INNER JOIN ".$this->oppms->database.".ppm_parts_additions b ON a.psp_id=b.pa_psp_id
					INNER JOIN ".$this->oppms->database.".ppm_reused_parts d ON a.psp_id=d.rp_psp_id
					WHERE psp_id";
		return $this->oppms->query($sql,array());
		}
		
		
		}
	}
?>
		