<?php
	include_once("Da_model_type.php");

	class M_model_type extends Da_model_type {	
		function __construct() {
			parent::__construct();
		}
		function getAll() {
			$sql = "SELECT * FROM ".$this->amis_db.".amis_model_type ORDER BY mdt_id ASC";
			$query = $this->db->query($sql);
			return $query;
		}
		
		function get_options($optional=true) {
			$query = $this->getAll();
			$opt = array();
			if($optional) $opt[''] = '';
			foreach($query->result() as $row) {
				$opt[$row->mdt_id] = $row->mdt_name;
			}
			return $opt;
		}
	}

?>