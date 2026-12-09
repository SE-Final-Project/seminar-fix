<?php
/*
* M_sms_journal
* Select jounal matching with user
* @input	type doc and data doc
* @output	-
* @author	Thud, Wanichaya
* @Edit Date 2562-01-17
*/
?>
<?php

include_once("Da_sms_journal.php");

class M_sms_journal extends Da_sms_journal {

	/*
	* get_article_id
	* Select jounal
	* @input	-
	* @output	Get artcle
	* @author	Thud, Wanichaya
	* @Create Date 2562-01-17
	*/
	function get_article_id($ps_id) {
		return $this->db_SMS->query("SELECT jou_id FROM ".$this->db_sms.".".$this->config->item("prefix_db")."journal WHERE jou_ps_id = '".$ps_id."' ORDER BY `sms_journal`.`jou_id` DESC LIMIT 1");
	}
	/*
	* has_recent_duplicate
	* true if this person already submitted a journal with the same title in the
	* last 10 seconds - used to drop an accidental double-submit (double-click or
	* network retry) instead of inserting the same topic twice
	* @author	security fix, double-post guard
	*/
	// best-effort double-click guard: SELECT-then-INSERT is not atomic, so two requests in the same instant can both pass. Use a unique key if this must be a hard guarantee.
	function has_recent_duplicate($ps_id, $title) {
		$sql = "SELECT jou_id FROM ".$this->db_sms.".".$this->config->item("prefix_db")."journal
				WHERE jou_ps_id = ? AND jou_title = ? AND jou_datetime >= ?
				LIMIT 1";
		return $this->db_SMS->query($sql, array($ps_id, $title, date('Y-m-d H:i:s', time() - 10)))->num_rows() > 0;
	}
	/*
	* get_source
	* Show data source
	* @input	-
	* @output	Get source from jounaltopic
	* @author	Thud, Wanichaya
	* @Create Date 2562-01-17
	*/
	function get_source(){
		$query = $this->db_SMS->query("SELECT jou_source,jou_title,jou_year,jou_intro,jou_index,jou_author FROM `sms_journal`");
		return $query;
	}
	/*
	* get_all
	* Show all data
	* @input	-
	* @output	Get all source from jounaltopic
	* @author	Thud, Wanichaya
	* @Create Date 2562-01-17
	*/
	function get_all($aOrderBy=""){
		$orderBy = "";
		if ( is_array($aOrderBy) ) {
			$orderBy.= "ORDER BY ";
			foreach ($aOrderBy as $key => $value) {
				$orderBy.= "$key $value, ";
			}
			$orderBy = substr($orderBy, 0, strlen($orderBy)-2);
		}#check value
		$sql = "SELECT *
				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."journal
				$orderBy";
		$query = $this->db_SMS->query($sql);
		return $query;
	}
	/*
	* get_all
	* Show all data
	* @input	-
	* @output	Get all source from jounaltopic
	* @author	Thud, Wanichaya
	* @Create Date 2562-01-17
	*/
		function get_all1(){
		$sql = "SELECT count(jou_year),jou_year,jou_id
				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."journal group by jou_year order by jou_id";
		$query = $this->db_SMS->query($sql);
		return $query;
	}
	/*
	* get_check
	* Show data from check
	* @input	-
	* @output	Get check jounal matching with student
	* @author	Thud, Wanichaya
	* @Create Date 2562-01-17
	*/
	function get_check(){
		$sql = "SELECT *
				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."journal
				JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."person
				ON ".$this->db_sms.".".$this->config->item("prefix_db")."journal.jou_ps_id = ".$this->db_sms.".".$this->config->item("prefix_db")."person.ps_id
				";
		$query = $this->db_SMS->query($sql);
		return $query;
	}
	/*
	* get_comment
	* Show data comment
	* @input	-
	* @output	Get comment from jounaltopic
	* @author	Thud, Wanichaya
	* @Create Date 2562-01-17
	*/
	function get_comment($pk, $usid){
	$sql = "SELECT *
				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."journal WHERE jou_ps_id=? AND jou_id=?";
		$query = $this->db_SMS->query($sql, array($usid, $pk));
		return $query;
	}

	/*
 	* get_options
	* Show data options
 	* @input	-
 	* @output	Get options from jounaltopic
 	* @author	Thud, Wanichaya
 	* @Create Date 2562-01-17
 	*/
	function get_options($optional='y') {
		$qry = $this->get_all();
		if ($optional=='y') $opt[''] = '-----?????-----';
		foreach ($qry->result() as $row) {
			$opt[$row->PK_FIELD] = $row->FIELD_NAME;
		}
		return $opt;
	}

	/*
	* delete_journal
	* Delete data of journal
	* @input	-
	* @output	Get source from jounaltopic
	* @author	Thud, Wanichaya
	* @Create Date 2562-01-17
	*/
	function delete_journal($journal_id) {
		// if there is no primary key, please remove WHERE clause.
		$sql = "DELETE FROM ".$this->db_sms.".".$this->config->item("prefix_db")."journal
				WHERE jou_id='".$journal_id."' ";
		$this->db_SMS->query($sql);
	}
	/*
	* update_comment_journal
	* Show data from comment journal
	* @input	-
	* @output	Add comment jounaltopic
	* @author	Thud, Wanichaya
	* @Create Date 2562-01-17
	*/
	function update_comment_journal($journal_id, $comment, $active) {
		// if there is no primary key, please remove WHERE clause.
		$sql = "UPDATE ".$this->db_sms.".".$this->config->item("prefix_db")."journal
			SET  jou_comment = '".$comment."' , jou_status = '".$active."'
				WHERE jou_id='".$journal_id."'  ";
		$this->db_SMS->query($sql);
	}

	/*
	* approve_jou
	* Show data from approve journal
	* @input	-
	* @output	Approve journal
	* @author	Thud, Wanichaya
	* @Create Date 2562-01-17
	*/
	function approve_jou($jou_ps,$jou_id){
		$sql = "UPDATE ".$this->config->item("prefix_db")."journal
						SET jou_status = 'Y' WHERE jou_id = \"".$jou_id."\" ";
		$this->db_SMS->query($sql);
	}
	
	/*
	* not_approve_jou
	* Show data not approve journal
	* @input	-
	* @output	Not approve journal
	* @author	Thud, Wanichaya
	* @Create Date 2562-01-17
	*/
	function not_approve_jou($jou_ps,$jou_id){
		$sql = "UPDATE ".$this->config->item("prefix_db")."journal
						SET jou_status = 'N' , jou_active_status = 'N' WHERE jou_id = \"".$jou_id."\" ";
						$this->db_SMS->query($sql);
	}
} // end class M_sms_journal
?>
