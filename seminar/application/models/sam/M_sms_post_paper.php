<?php

include_once("Da_sms_post_paper.php");

class M_sms_post_paper extends Da_sms_post_paper {

	/*
	 * aOrderBy = array('fieldname' => 'ASC|DESC', ... )
	 */
	function get_all($aOrderBy=""){
		$orderBy = "";
		if ( is_array($aOrderBy) ) {
			$orderBy.= "ORDER BY "; 
			foreach ($aOrderBy as $key => $value) {
				$orderBy.= "$key $value, ";
			}
			$orderBy = substr($orderBy, 0, strlen($orderBy)-2);
		}
		$sql = "SELECT * 
				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."post_paper 
				$orderBy";
		$query = $this->db_SMS->query($sql);
		return $query;
	}
		
	function get_paper()
	{
		$sql = "SELECT 
					sms_post_paper.pos_id, 
					sms_post_paper.pos_paper, 
					sms_post_paper.pos_summary,
					sms_post_paper.pos_presentation, 
					sms_post_paper.pos_type_presentation,
					sms_post_paper.pos_type_summary,
					sms_post_paper.pos_type_paper,
					sms_post_paper.pos_status, 
					sms_post_paper.pos_date_upload,
					sms_post_paper.pos_date_end,
					sms_person.ps_name,
					sms_person.ps_year,
					sms_pre_paper.pre_title
					
					
				FROM sms_post_paper

				LEFT JOIN sms_person
				on sms_post_paper.pos_ps_id = sms_person.ps_id 
				
				LEFT JOIN sms_pre_paper
				on sms_post_paper.pos_prep_id = sms_pre_paper.pre_index ;" ;
				
		$query = $this->db_SMS->query($sql);
		return $query;
		
	}
	
	/*
	 * create array of pk field and value for generate select list in view, must edit PK_FIELD and FIELD_NAME manually
	 * the first line of select list is '-----เลือก-----' by default.
	 * if you do not need the first list of select list is '-----เลือก-----', please pass $optional parameter to other values. 
	 * you can delete this function if it not necessary.
	 */
	function get_options($optional='y') {
		$qry = $this->get_all();
		if ($optional=='y') $opt[''] = '-----เลือก-----';
		foreach ($qry->result() as $row) {
			$opt[$row->PK_FIELD] = $row->FIELD_NAME;
		}
		return $opt;
	}
	
	// add your functions here

} // end class M_sms_post_paper
?>