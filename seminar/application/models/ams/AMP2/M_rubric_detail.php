<?php
	include_once("Da_rubric_detail.php");

	/*
	*M_rubric_detail
	*get data
	*@author Atcharaya
	*@Create Date 2562-02-28
	*/
	class M_rubric_detail extends Da_rubric_detail {
		
	/*
	*get_all
	*get all data
	*@input -
	*@output -
	*@author Atcharaya
	*Create date 2562-02-28
	*/
		function get_all() {
			$sql = "SELECT * FROM ".$this->amis_db.".amis_rubric_detail ";
			$query = $this->db->query($sql);
			return $query;
		}
	
	/*
	*get_by_rbd_id
	*get data
	*@input -
	*@output -
	*@author Atcharaya
	*Create date 2562-02-28
	*/
		function get_by_rbd_id($rbd_rb_id){
			$sql = "SELECT * FROM ".$this->amis_db.".amis_rubric_detail WHERE rbd_rb_id = ".$rbd_rb_id;
			$query = $this->db->query($sql);
			return $query;
		}
		
	}
?>