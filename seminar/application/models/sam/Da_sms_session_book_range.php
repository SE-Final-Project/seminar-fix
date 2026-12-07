<?php

include_once("Sms_model.php");

/*
* Da_sms_session_book_range
* Base Data of Seminar_session_book
* @author Chanyapat Arponhirun
* @Create Date 2566-05-26
*/

class Da_sms_session_book_range extends Sms_model
{
    public $ssr_id;
    public $ssr_year;
    public $ssr_date_start;
    public $ssr_date_end;
    public $ssr_created_at;
    public $ssr_updated_at;
    public $last_insert_id;
    function __construct()
    {
        parent::__construct();
    }

    /*
	* insert
	* insert    data to database sesion_book_range
	* @input 	ssr_id, ssr_year, ssr_date_start, ssr_date_end, ssr_created_at
	* @output 	-
	* @author 	Chanyapat Arponhirun
	* @Create Date 	2566-05-29
	*/
    function insert()
    {
        $sql = "INSERT INTO " . $this->db_sms . "." . $this->config->item("prefix_db") . "session_book_range (ssr_id, ssr_year, ssr_date_start, ssr_date_end, ssr_created_at)
				VALUES(?, ?, ?, ?, ?)";
        $this->db_SMS->query($sql, array($this->ssr_id, $this->ssr_year, $this->ssr_date_start, $this->ssr_date_end, $this->ssr_created_at));
        $this->last_insert_id = $this->db_SMS->insert_id();
    }

    /*
	* update
	* update    data to database sesion_book_range
	* @input 	ssr_id, ssr_date_start, ssr_date_end, ssr_updated_at
	* @output 	-
	* @author 	Chanyapat Arponhirun
	* @Create Date 	2566-05-29
	*/
    function update()
    {
        $sql = "UPDATE " . $this->db_sms . "." . $this->config->item("prefix_db") . "session_book_range
				SET	ssr_date_start=?, ssr_date_end=?, ssr_updated_at=?
				WHERE ssr_id=?";
        $this->db_SMS->query($sql, array($this->ssr_date_start, $this->ssr_date_end, $this->ssr_updated_at, $this->ssr_id));
    }

    /*
	* delete
	* delete    data to database sesion_book_range
	* @input 	data id ssr_id from database sesion_book_range
	* @output 	-
	* @author 	Chanyapat Arponhirun
	* @Create Date 	2566-05-29
	*/
    function delete()
    {
        $sql = "DELETE FROM " . $this->db_sms . "." . $this->config->item("prefix_db") . "session_book_range
				WHERE ssr_id=?";
        $this->db_SMS->query($sql, array($this->ssr_id));
    }
}	 //=== end class Da_sms_session_book_range
