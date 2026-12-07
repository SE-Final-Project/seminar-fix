<?php
/*
* M_model
* get data from database
* @author Pimsiri Tiposod
* @Create Date 2560-11-21
*/
include_once("Da_model.php");

class M_model extends Da_model {
 /*
* get_all
* get all data form  database
* @input -
* @output data in database oder by md_id
* @author Pimsiri Tiposod
* @Create Date 2560-11-21, update Date 2562-01-28
*/
	function get_all(){
		$sql = "SELECT * FROM ".$this->amis_db.".amis_model ORDER BY md_id DESC";
		$query = $this->db->query($sql);
		return $query;
	}
	
 /*
* get_model_with_used
* -
* @input -
* @output -
* @author Pimsiri Tiposod
* @Create Date 2560-11-21, update Date 2562-01-28
*/
	function get_model_with_used(){
		$sql = "SELECT amis_model.*,amis_section_modelType.smdt_id 
				FROM ".$this->amis_db.".amis_model 
				LEFT JOIN ".$this->amis_db.".amis_section_modelType ON smdt_md_id = md_id
				GROUP BY md_id ORDER BY md_id DESC";
		$query = $this->db->query($sql);
		return $query;
	}
	/*
	function get_options($optional=true) {
		$qry = $this->getAll();
		$opt = array();
		if ($optional) $opt[''] = '';
		foreach ($qry->result() as $row) {
			$opt[$row->md_id] = $row->md_name;
		}
		return $opt;
	}
	*/
 /*
* get_option
* -
* @input -
* @output -
* @author Pimsiri Tiposod
* @Create Date 2560-11-21
*/	
	function get_option($optional='y'){
		$sql = "SELECT md_id,md_name FROM ".$this->amis_db.".`amis_model` GROUP BY `md_name` ";
		$query = $this->db->query($sql);
		
		$opt = array();
		if ($optional=='y') $opt[''] = '';
		foreach($query->result() as $row) {
				$opt[$row->md_id] = $row->md_name;
			}
		return $opt;
		

	}
 /*
* get_by_id
* -
* @input -
* @output -
* @author Pimsiri Tiposod
* @Create Date 2560-11-21
*/		
	function get_by_id($md_id){
			$sql = "SELECT * FROM ".$this->amis_db.".amis_model WHERE md_id = ".$md_id;
			$query = $this->db->query($sql);
			return $query;
		}
	
	// add your functions here

} // end class M_amis_model
?>