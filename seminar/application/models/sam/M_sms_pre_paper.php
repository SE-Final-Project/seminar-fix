<?php
/*
 * M_sms_pre_paper
 * Base data of paper in seminar
 * @Author Ungkrit Jullawut,Khemjira Sirikeasaechon
 * @Create Date 2559-09-25
 * @Update Date 2562-01-23
*/
 /*SE seminar and assess management system
 * Create by: Ungkrit Jullawut
 * Date: 25-9-2559*/
include_once("Da_sms_pre_paper.php");

class M_sms_pre_paper extends Da_sms_pre_paper {
	/*
	* get_article_id
	* get ps_id
	* @input ps_id
	* @output data of ps_id
	* @author Khemjira
	* @Create Date -
	* @Update Date 2562-01-23
	*/
	function get_article_id($ps_id) {
		return $this->db_SMS->query("SELECT pre_id FROM ".$this->db_sms.".".$this->config->item("prefix_db")."pre_paper WHERE pre_ps_id = '".$ps_id."' ORDER BY `sms_pre_paper`.`pre_id` DESC LIMIT 1");
	}
	/*
	* get_source
	* get data of pre_paper
	* @input -
	* @output data of pre_paper
	* @author Khemjira
	* @Create Date -
	* @Update Date 2562-01-23
	*/
	function get_source(){
		$query = $this->db_SMS->query("SELECT pre_source,pre_title,pre_year,pre_intro,pre_index,pre_author FROM `sms_pre_paper`");
		return $query;
	}
	/*
	* get_all
	* OrderBy pre_paper
	* @input data of pre_paper
	* @output Orderby pre_paper
	* @author Khemjira
	* @Create Date -
	* @Update Date 2562-01-23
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
				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."pre_paper
				$orderBy";
		$query = $this->db_SMS->query($sql);
		return $query;
	}
	/*
	* get_all1
	* Count pre_year
	* @input pre_year,pre_id
	* @output Data of pre_year
	* @author Khemjira
	* @Create Date -
	* @Update Date 2562-01-23
	*/
		function get_all1(){
		$sql = "SELECT count(pre_year),pre_year,pre_id
				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."pre_paper group by pre_year order by pre_id";
		$query = $this->db_SMS->query($sql);
		return $query;
	}
	/*
	* get_check
	* Check paper from ps_id
	* @input pre_year,pre_id
	* @output Data of paper by person id
	* @author Khemjira
	* @Create Date -
	* @Update Date 2562-01-23
	*/
	function get_check(){
		$sql = "SELECT *
				FROM ".$this->db_sms.".sms_pre_paper
				JOIN ".$this->db_sms.".sms_person
				ON sms_pre_paper.pre_ps_id = sms_person.ps_id
				";
		$query = $this->db_SMS->query($sql);
		return $query;
	}
	/*
	* get_comment
	* Check paper from ps_id
	* @input pre_year,pre_id
	* @output Data of paper by person id
	* @author Khemjira
	* @Create Date -
	* @Update Date 2562-01-23
	*/
	function get_comment($pk, $usid){
	$sql = "SELECT *
				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."pre_paper WHERE pre_ps_id=? AND pre_id=?";
		$query = $this->db_SMS->query($sql, array($usid, $pk));
		return $query;
	}
	/*
	* get_options
	* get option
	* @input optional='y'
	* @output Data of country
	* @author Khemjira
	* @Create Date -
	* @Update Date 2562-01-23
	*/
	function get_options($optional='y') {
		$qry = $this->get_all();
		if ($optional=='y') $opt[''] = '-----เลือก-----';
		foreach ($qry->result() as $row) {
			$opt[$row->PK_FIELD] = $row->FIELD_NAME;
		}
		return $opt;
	}
/*
	* delete_pre_paper
	* Delete paper
	* @input pre_paper_id
	* @output -
	* @author Khemjira
	* @Create Date -
	* @Update Date 2562-01-23
*/
	function delete_pre_paper($pre_paper_id) {
		$sql = "DELETE FROM ".$this->db_sms.".".$this->config->item("prefix_db")."pre_paper
				WHERE pre_id='".$pre_paper_id."' ";
		$this->db_SMS->query($sql);
	}
/*
	* update_comment_pre_paper
	* Update data of pre_comment,pre_status
	* @input $pre_paper_id, $comment, $active
	* @output -
	* @author Khemjira
	* @Create Date -
	* @Update Date 2562-01-23
*/
	function update_comment_pre_paper($pre_paper_id, $comment, $active) {
		$sql = "UPDATE ".$this->db_sms.".".$this->config->item("prefix_db")."pre_paper
			SET  pre_comment = '".$comment."' , pre_status = '".$active."'
				WHERE pre_id='".$pre_paper_id."'  ";
		$this->db_SMS->query($sql);
	}

} // end class M_sms_pre_paper
?>
