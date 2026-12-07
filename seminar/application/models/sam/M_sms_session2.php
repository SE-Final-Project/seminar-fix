<?php

include_once("Da_sms_session.php");
	
	

class M_sms_session extends Da_sms_session {

	/*
	 * aOrderBy = array('fieldname' => 'ASC|DESC', ... )
	 */
	public  $ss_theme;

	function get_all_theme(){
		$sql = "SELECT gp_id,gp_master,gp_master_name FROM ".$this->db_sms.".".$this->config->item("prefix_db")."group
				";

		$query = $this->db_SMS->query($sql);
		return $query;
	} //new getgroup version
	
	function search_date($id){
		$sql = "SELECT * FROM ".$this->db_sms.".".$this->config->item("prefix_db")."session
				WHERE ss_date = '".$id."'
				";
		$query = $this->db_SMS->query($sql, array( $this->ss_date));
		return $query;
	}

	function str_search()
	{	
		$sql = "SELECT gp_id, gp_master FROM ".$this->db_sms.".".$this->config->item("prefix_db")."group
				WHERE gp_master_name = ?";
		$query = $this->db_SMS->query($sql,array($this->gp_master_name));
		return $query;
	}
	/*function get_theme_by_gp{
		$sql = "SELECT * FROM sms_group LEFT JOIN sms_theme ON sms_group.`gp_thm_id`=sms_theme.`thm_id`"
	}*/
	
	function count_session($sg_id){
		$sql = "SELECT COUNT(sg_ss_id) AS session FROM ".$this->db_sms.".".$this->config->item("prefix_db")."session_group
				WHERE sg_ss_id = '".$sg_id."' ";
		$query = $this->db_SMS->query($sql);
		//$query = $this->db_SMS->query($sql,array($this->ss_id));
		return $query;
	}

	function get_all_s(){
	
	$sql = "SELECT * 
				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."session 
				LEFT JOIN sms_session_group 
				ON sms_session.ss_id = sms_session_group.sg_ss_id 
				LEFT JOIN sms_group 
				ON sms_group.gp_id = sms_session_group.sg_gp_id
				LEFT JOIN sms_person 
				ON sms_person.ps_gp_id =  sms_group.gp_id
				LEFT JOIN sms_theme  
				ON sms_person.ps_thm_id = sms_theme.thm_id
				GROUP BY ss_date,gp_master_name ORDER BY sms_session.ss_date ASC
				";
		$query = $this->db_SMS->query($sql);
		return $query;
	}
	
	function get_all($aOrderBy=""){
		$orderBy = "";
		if ( is_array($aOrderBy) ) {
			$orderBy.= "ORDER BY ";
			foreach ($aOrderBy as $key => $value) {
				$orderBy.= "$key $value, ";
			}
			$orderBy = substr($orderBy, 0, strlen($orderBy)-2);
		}
		
	$sql = "SELECT *FROM ".$this->db_sms.".".$this->config->item("prefix_db")."session
			LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."session_group 
			ON sg_ss_id = ss_id		
			GROUP BY ss_date ORDER BY ss_date , ss_id ASC";
		$query = $this->db_SMS->query($sql);
		return $query;
		
	}
	
	function get_group()
	{
		$sql = "SELECT * FROM ".$this->db_sms.".".$this->config->item("prefix_db")."session_group 
				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."group 
				ON sg_gp_id = gp_id
				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."session
				ON sg_ss_id = ss_id
				WHERE ss_date = ? 
				";
		//$sql .=	"LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."sms_person ON ps_ss_id = ss_id";
		$query = $this->db_SMS->query($sql, array($this->ss_date));
		return $query;
	}

	function get_ss(){
		$sql = "SELECT * FROM sms_session
				";
		$query = $this->db_SMS->query($sql);
		return $query;
	}

	function get_person($gp){
		$temp = explode(",",$gp);

		$sql = "SELECT * FROM sms_person
				LEFT JOIN sms_group 
				ON ps_gp_id = gp_id"; 
				foreach($temp as $key => $value){
					$this->gp_master_name = $value;
					$gp_master = $this->str_search()->row()->gp_id;
					if($key == 0){
					$sql .=" WHERE (ps_gp_id = '".$gp_master."' ";
					}else{
					
					$sql .= "OR ps_gp_id = '".$gp_master."' ";
					}
				}
		$sql .= ")AND ps_ss_id = 0";
				
		$query = $this->db_SMS->query($sql);
		return $query;
	}
	
	 function get_all_session($date,$group ){
		$sql = "SELECT *
 				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."session ";
 		$sql .= "LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."session_group ON sg_ss_id = ss_id ";
 		$sql .= "LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."group ON sg_gp_id = gp_id ";
 		$sql .= "LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."person ON ps_gp_id = gp_id ";
 		$sql .= "LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."theme ON ps_thm_id = thm_id
 		WHERE ss_date = '".$date."' AND sg_gp_id = '".$group."' AND ps_seq != 0 ORDER BY ps_seq, ss_date, gp_id ASC" ;
 		$query = $this->db_SMS->query($sql);
 		return $query;
	 }

	 function get_all_person($group){
		$sql = "SELECT *
				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."person
				WHERE sg_gp_id = '".$group."' ORDER BY ps_id ASC" ;
		$query = $this->db_SMS->query($sql);
		return $query;
	 }

	 function get_all_mc($date){
		$sql = "SELECT *
		FROM ".$this->db_sms.".".$this->config->item("prefix_db")."session ";
		$sql .= "LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."mc ON mc_ss_id = ss_id ";
		$sql .= "LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."theme ON gp_thm_id = thm_id
		WHERE ss_date = '".$date."' ";
		$query = $this->db_SMS->query($sql);
		//echo $sql; die;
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
	function get_person_group(){
		$sql = "SELECT * FROM ".$this->db_sms.".".$this->config->item("prefix_db")."person 
				LEFT JOIN sms_group
				ON sms_person.ps_gp_id = sms_group.gp_id
				WHERE sms_person.ps_seq = 0 AND sms_person.ps_gp_id = sms_group.gp_id";	
		$query = $this->db_SMS->query($sql);		
		return $query;
	}
	
	function get_new_date($date){
		$sql ="SELECT * FROM ".$this->db_sms.".".$this->config->item("prefix_db")."session
			LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."session_group 
			ON sg_ss_id = ss_id
            LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."group 
			ON sg_gp_id = gp_id
            LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."person 
			ON ss_id = ps_ss_id
            WHERE ss_date = '".$date."'
            GROUP BY ps_id  
			ORDER BY ps_seq ASC";
		$query = $this->db_SMS->query($sql);		
		return $query;
	}
	// add your functions here
	function get_all_gp(){
		$sql = "SELECT * 
				FROM sms_group";
		$query = $this->db_SMS->query($sql);
		return $query;
	}
	
} // end class M_sms_session
?>
