<?php

include_once("Da_sms_session_book_range.php");

/*
* M_sms_session_book_range
* Base Data of Seminar_session_book_range
* @author Chanyapat Arponhirun
* @Create Date 2566-05-26
*/
class M_sms_session_book_range extends Da_sms_session_book_range
{

	/* 
	* get_all_session_book_range
	* Show All data session_book_range
	* @input 	-
	* @output 	Show data session_book_range
	* @author 	Chanyapat Arponhirun
	* @Create Date 	2566-05-29
	*/
	function get_all_session_book_range()
	{
		$sql = "SELECT *
				FROM " . $this->db_sms . "." . $this->config->item("prefix_db") . "session_book_range ORDER BY ssr_year DESC";
		$query = $this->db_SMS->query($sql);
		return $query;
	}

	/* 
	* get_session_book_range_by_id
	* Show data session_book_range by ssr_id
	* @input 	ssr_id
	* @output 	Show data session_book_range
	* @author 	Chanyapat Arponhirun
	* @Create Date 	2566-07-19
	*/
	function get_session_book_range_by_id($ssr_id)
	{
		$sql = "SELECT *
				FROM " . $this->db_sms . "." . $this->config->item("prefix_db") . "session_book_range WHERE ssr_id = " . $ssr_id . " ORDER BY ssr_year DESC";
		$query = $this->db_SMS->query($sql);
		return $query;
	}

	/*
	* get_by_key
	* Select data id from database 
	* @input 	-
	* @output 	data id form database
	* @author 	Chanyapat Arponhirun
	* @Create Date 	2566-07-08
	*/
	function get_by_key($withSetAttributeValue = FALSE)
	{
		$sql = "SELECT *
				FROM " . $this->db_sms . "." . $this->config->item("prefix_db") . "session_book_range";
		$query = $this->db_SMS->query($sql, array($this->ssr_id));
		if ($withSetAttributeValue) {
			$this->row2attribute($query->row());
		} else {
			return $query;
		}
	}
} // end class M_sms_session_book_range
