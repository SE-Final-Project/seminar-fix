<?php

include_once('c_sample.php');
	
	
	function delete($ts_id) {
	   $this->load->model('ams/m_textsection','st');
	   $this->st->ts_id = $ts_id;
	   $this->st->delete();
	   $this->text_section();
	
	}	   
	   
	
	
}	 //=== end class M_sequen_weight
?>