<?php

include_once("Da_textsection.php");

/*
 *M_TextSection
 *get all data
 *@author Atcharaya Sarasan
 *@date 2562-01-21
*/
class M_TextSection extends Da_textsection {		
	
	/*
	*get_all
	*get data from amis_db table
	*@input
	*@output
	*@author Atcharaya
	*@Create Date 2562-01-25
	*/
	function get_all() {
		$sql = "SELECT * FROM ".$this->amis_db.".amis_text_section ";
		$query = $this->db->query($sql);
		return $query;
	}

	/*
	*get_textsection_with_used
	*get amis_text_section, amis_assess_form.af_id data 
	*@input
	*@output
	*@author Atcharaya
	*@Create Date 2562-01-25
	*/
	function get_textsection_with_used() {
		$sql = "SELECT amis_text_section.*,amis_assess_form.af_id FROM ".$this->amis_db.".amis_text_section 
				LEFT JOIN ".$this->amis_db.".amis_assess_form ON af_ts_id = ts_id
				GROUP BY ts_id ORDER BY ts_id DESC";
		$query = $this->db->query($sql);
		return $query;
	}

	/*
	*get_options
	*get optiions
	*@input
	*@output
	*@author Atcharaya
	*@Create Date 2562-01-25
	*/
	function get_options($optional='y') {
		$query = $this->get_all();
		$opt = array();
		if($optional=='y') $opt[''] = '';
		foreach($query->result() as $row) {
			$opt[$row->ts_id] = $row->ts_name;
		}
		return $opt;
	}

	/*
	*get_by_key2
	*get data
	*@input
	*@output
	*@author Atcharaya
	*@Create Date 2562-01-25
	*/
	function get_by_key2($withSetAttributeValue=FALSE) {	
		$sql = "SELECT * 
				FROM ".$this->amis_db.".amis_text_section  
				WHERE ts_name=?";
		$query = $this->db->query($sql, array($this->ts_name));

		if ( $withSetAttributeValue ) {
			$this->row2attribute( $query->row() );
		} else {
			return $query ;
		}
	}	
}	 //=== end class M_sequen_weight
?>