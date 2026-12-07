<?php
	include_once("da_gen_model.php");

	class M_gen_model extends Da_gen_model {	
		function __construct() {
			parent::__construct();
		}
		
		function get_by_type($type){
			$sql = "SELECT * FROM ".$this->amis_db.".amis_model WHERE md_mdt_id = ".$type;
			$query = $this->db->query($sql);
			return $query;
		}
		
		function getData($md_id){
			$sql = "SELECT * FROM ".$this->amis_db.".amis_model WHERE md_id = ".$md_id;
			$query = $this->db->query($sql);
			return $query;
		}

		function getAll() {
			$sql = "SELECT * FROM ".$this->amis_db.".amis_model ";
			$query = $this->db->query($sql);
			return $query;
		}

		function get_options($optional='y') {
			$query = $this->getAll();
			if($optional=='y') $opt[''] = '';
			foreach($query->result() as $row) {
				$opt[$row->md_id] = $row->md_name;
			}
			return $opt;
		}

		function qryModel_rubricJoinModel() {
			$sql = "SELECT * FROM ".$this->amis_db.".amis_model INNER JOIN ".$this->amis_db.".amis_model_rubric ON md_id = mr_md_id";

			$query = $this->db->query($sql);

			return $query;
		}

	}

?>