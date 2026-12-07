<?php
	include_once("Da_rubric.php");

	/*
	*M_rubric
	*get data
	*@author Atcharaya
	*@Create Date 2562-02-27
	*/
	class M_rubric extends Da_rubric {	
		function __construct() {
			parent::__construct();
		}
		
	/*
	*get_all
	*get all data
	*@input -
	*@output -
	*@author Atcharaya
	*Create date 2562-02-27
	*/
		function get_all() {
			$sql = "SELECT * FROM ".$this->amis_db.".amis_rubric ORDER BY rb_id DESC";
			$query = $this->db->query($sql);
			return $query;
		}

	/*
	*get_rubric_with_used
	*get data
	*@input -
	*@output -
	*@author Atcharaya
	*Create date 2562-02-27
	*/
		function get_rubric_with_used(){
			$sql = "SELECT amis_rubric.*,amis_section_modelType.smdt_id ,amis_rubric_detail.*FROM ".$this->amis_db.".amis_rubric 
					LEFT JOIN ".$this->amis_db.".amis_rubric_detail ON rbd_rb_id = rb_id
					LEFT JOIN ".$this->amis_db.".amis_section_modelType ON smdt_rb_id = rb_id
					GROUP BY rb_id ORDER BY rb_id DESC";
			$query = $this->db->query($sql);
			return $query;
		}
		
	/*
	*get_by_id
	*get id data
	*@input rb_id
	*@output -
	*@author Atcharaya
	*Create date 2562-02-27
	*/	
		function get_by_id($rb_id){
			$sql = "SELECT * FROM ".$this->amis_db.".amis_rubric WHERE rb_id = ".$rb_id;
			$query = $this->db->query($sql);
			return $query;
		}

	/*
	*get_by_rbd_id
	*get data
	*@input -
	*@output -
	*@author Atcharaya
	*Create date 2562-02-27
	*/	
		function get_by_rbd_id(){
			$sql = "SELECT * FROM ".$this->amis_db.".amis_rubric_detail WHERE rbd_rb_id = ?";
			$query = $this->db->query($sql, array($this->rb_id));
			return $query;
		}


	/*
	*get_num
	*get data
	*@input -
	*@output -
	*@author Atcharaya
	*Create date 2562-02-27
	*/
		function get_num($rb_id){
			$sql = "SELECT ".$this->amis_db.".amis_rubric.rb_num FROM ".$this->amis_db.".amis_rubric WHERE rb_id = ".$rb_id;
			$query = $this->db->query($sql)->result_array();
			return $query;
		}
	
	/*
	*get_options
	*get data
	*@input -
	*@output -
	*@author Atcharaya
	*Create date 2562-02-27
	*/	
		function get_options($optional=true) {
			$query = $this->getAll();
			$opt = array();
			if($optional) $opt[''] = '';
			foreach($query->result() as $row) {
				$opt[$row->rb_id] = $row->rb_name." : ( ".$row->rb_max." ~ ".$row->rb_min." ) : ".$row->rb_num." เกณฑ์";
			}
			return $opt;
		}

	/*
	*qry_rubric_with_id
	*get data
	*@input -
	*@output -
	*@author Atcharaya
	*Create date 2562-02-28
	*/	
		function qry_rubric_with_id() {
			$sql = "SELECT amis_rubric.*, GROUP_CONCAT(rbd_name) AS rbdName, 
										GROUP_CONCAT(rbd_min) AS rbdMin,
										GROUP_CONCAT(rbd_max) AS rbdMax,
										GROUP_CONCAT(rbd_seq) AS rbdSeq
					FROM ".$this->amis_db.".amis_rubric 
					INNER JOIN ".$this->amis_db.".amis_rubric_detail ON rbd_rb_id = rb_id
						WHERE rb_id = ? 
					GROUP BY rb_id ORDER BY rbd_seq ASC";
			$query = $this->db->query($sql, array($this->rb_id));
			//echo $this->db->last_query();
			return $query;
		}

	/*
	*get_options_with_num
	*get data
	*@input -
	*@output -
	*@author Atcharaya
	*Create date 2562-02-28
	*/
		function get_options_with_num($optional=true){
			$sql = " SELECT * FROM ".$this->amis_db.".amis_rubric WHERE rb_num = ? ORDER BY rb_id DESC";
			$query = $this->db->query($sql,array($this->rb_num));
			//echo $this->db->last_query();
			$opt = array();
			if ($optional) $opt[''] = '';

			foreach ($query->result() as $row) {
				$opt[$row->rb_id] = $row->rb_name." :  ".$row->rb_num." เกณฑ์";
			}
			return $opt;
		}
		
		public $af_id;

	/*
	*get_better_point
	*get data
	*@input -
	*@output -
	*@author Atcharaya
	*Create date 2562-02-28
	*/
		function get_better_point(){
			$sql ="SELECT CAST(AVG(rb.rbd_min) AS DECIMAL(5,2)) as point
						FROM(SELECT * FROM ".$this->amis_db.".amis_section_modelType
						INNER JOIN ".$this->amis_db.".amis_rubric_detail ON `smdt_rb_id`= rbd_rb_id
						WHERE `smdt_mdt_id`=1 
						AND `smdt_af_id`= ?
						AND (rbd_name = 'ดี' or 
							rbd_name = 'มาก' or 
							rbd_name = 'สูง' or 
							rbd_name = 'เห็นด้วย' or 
							rbd_name = 'good' or 
							rbd_name = 'high')
						) as rb";
			$query = $this->db->query($sql, array($this->af_id));
			return $query;
		}
	}
?>