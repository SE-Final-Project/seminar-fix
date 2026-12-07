<?php

  include_once("Da_doc_post.php");

  class M_doc_post extends Da_doc_post {

    function get_all() {
      $sql = "SELECT * FROM ".$this->db_SMS.".ses_doc_post";
      $query = $this->db_SMS->query($sql);
  		return $query;
    }
	function get_numpp($ps_id){
		$sql = "SELECT COUNT(ppt_ps_id) as mos FROM `sms_powerpoint` WHERE ppt_ps_id = '".$ps_id."' ";
		$query = $this->db_SMS->query($sql);
		 
		return $query;
	}
  } // end class M_doc_post
?>