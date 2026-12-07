<?php 
include_once("amis_model.php");

class M_poppy_assess extends Amis_model{
	
	public function __construct(){
		parent::__construct();
	
		//$this->ums = $this->load->database('ums', TRUE);
	}
	function selectassess_form()
	{
		$sql = "SELECT amis_assess_form.af_id ,amis_assess_form.af_ts_id,
				amis_assess_form.af_name ,amis_assess_form.af_topic ,amis_assess_form.af_date 
				FROM amis_assess_form
				INNER JOIN amis_text_section ON amis_assess_form.af_ts_id = amis_assess_form.ts_id";
				
			
		$rs = $this->db->query($sql);
		return $rs;
	}
	function select_amis_text_section()
	{
		$sql = "SELECT * FROM amis_text_section";
		$rssection = $this->db->query($sql);
		return $rssection;
	}
	
	
}

?>